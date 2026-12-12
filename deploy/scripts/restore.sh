#!/usr/bin/env bash
# Skrip pemulihan (restore) basis data MariaDB dan storage publik SMKN 1 Amuntai
# dari direktori cadangan harian yang dibuat oleh deploy/scripts/backup.sh.
#
# Pemakaian:
#   sudo restore.sh <YYYY-MM-DD | /path/ke/direktori-cadangan> [--db-only | --storage-only]
#
# Skrip ini WAJIB meminta konfirmasi interaktif sebelum menimpa data produksi.

set -euo pipefail

BACKUP_ROOT="${BACKUP_ROOT:-/var/backups/smkn1amuntai}"
MYSQL_CNF="${MYSQL_CNF:-/etc/smkn1amuntai/backup.cnf}"
DB_NAME="${DB_NAME:-smkn1amuntai}"
BASE_DIR="${BASE_DIR:-/var/www/smkn1amuntai}"
CURRENT_LINK="${CURRENT_LINK:-${BASE_DIR}/current}"
STORAGE_PUBLIC_DIR="${STORAGE_PUBLIC_DIR:-${BASE_DIR}/shared/storage/app/public}"
DEPLOY_USER="${DEPLOY_USER:-smkn1}"

PHP_FPM_SERVICE="${PHP_FPM_SERVICE:-php8.4-fpm}"
NUXT_SERVICE="${NUXT_SERVICE:-smkn1amuntai-nuxt}"
QUEUE_SERVICE="${QUEUE_SERVICE:-smkn1amuntai-queue}"

RESTORE_DB=true
RESTORE_STORAGE=true
TARGET_ARG=""
MAINTENANCE_ENABLED=false
QUEUE_STOPPED=false

log() {
    printf '[%s] %s\n' "$(TZ=Asia/Makassar date '+%Y-%m-%d %H:%M:%S %Z')" "$*"
}

die() {
    printf '[GALAT] %s\n' "$*" >&2
    exit 1
}

usage() {
    cat <<'EOF'
Pemakaian:
  sudo restore.sh <YYYY-MM-DD | path-direktori> [--db-only | --storage-only]

Opsi:
  --db-only        Hanya pulihkan basis data MariaDB (database.sql.gz)
  --storage-only   Hanya pulihkan berkas unggahan (storage-public.tar.gz)
  -h, --help       Tampilkan bantuan ini

Contoh:
  sudo restore.sh 2026-12-11
  sudo restore.sh /var/backups/smkn1amuntai/2026-12-11 --db-only
EOF
}

run_as_app() {
    if [[ "${EUID}" -eq 0 ]]; then
        runuser -u "${DEPLOY_USER}" -- "$@"
    else
        "$@"
    fi
}

cleanup() {
    if [[ "${QUEUE_STOPPED}" == true ]]; then
        log "Menyalakan kembali ${QUEUE_SERVICE}..."
        systemctl start "${QUEUE_SERVICE}" || true
    fi
    if [[ "${MAINTENANCE_ENABLED}" == true && -f "${CURRENT_LINK}/artisan" ]]; then
        log "Menonaktifkan mode pemeliharaan Laravel..."
        run_as_app php "${CURRENT_LINK}/artisan" up || true
    fi
}
trap cleanup EXIT

parse_args() {
    if [[ "$#" -eq 0 ]]; then
        usage
        exit 1
    fi

    while [[ "$#" -gt 0 ]]; do
        case "$1" in
            --db-only)
                RESTORE_DB=true
                RESTORE_STORAGE=false
                shift
                ;;
            --storage-only)
                RESTORE_DB=false
                RESTORE_STORAGE=true
                shift
                ;;
            -h|--help)
                usage
                exit 0
                ;;
            --*)
                die "Opsi tidak dikenal: $1"
                ;;
            *)
                if [[ -n "${TARGET_ARG}" ]]; then
                    die "Argumen berlebih: $1"
                fi
                TARGET_ARG="$1"
                shift
                ;;
        esac
    done

    [[ -n "${TARGET_ARG}" ]] || die "Harap tentukan tanggal (YYYY-MM-DD) atau path direktori cadangan."
}

main() {
    parse_args "$@"

    if [[ "${EUID}" -ne 0 ]]; then
        die "Jalankan skrip pemulihan ini sebagai root (mis. dengan sudo)."
    fi

    local backup_dir
    if [[ -d "${TARGET_ARG}" ]]; then
        backup_dir="${TARGET_ARG}"
    else
        backup_dir="${BACKUP_ROOT}/${TARGET_ARG}"
    fi
    [[ -d "${backup_dir}" ]] || die "Direktori cadangan tidak ditemukan: ${backup_dir}"

    local db_file="${backup_dir}/database.sql.gz"
    local storage_file="${backup_dir}/storage-public.tar.gz"
    local checksum_file="${backup_dir}/SHA256SUMS"

    if [[ "${RESTORE_DB}" == true ]]; then
        [[ -f "${db_file}" ]] || die "Berkas dump basis data tidak ditemukan: ${db_file}"
        [[ -f "${MYSQL_CNF}" ]] || die "Berkas kredensial MariaDB tidak ditemukan: ${MYSQL_CNF}"
    fi
    if [[ "${RESTORE_STORAGE}" == true ]]; then
        [[ -f "${storage_file}" ]] || die "Berkas arsip storage tidak ditemukan: ${storage_file}"
    fi

    # Verifikasi integritas cadangan bila SHA256SUMS tersedia
    if [[ -f "${checksum_file}" ]]; then
        log "Memverifikasi checksum SHA-256 cadangan..."
        (
            cd "${backup_dir}"
            sha256sum -c SHA256SUMS
        )
    else
        log "PERINGATAN: SHA256SUMS tidak ditemukan di ${backup_dir}; verifikasi checksum dilewati."
    fi

    # Tampilkan ringkasan dan minta konfirmasi eksplisit
    local label
    label="$(basename "${backup_dir}")"
    cat <<EOF

========================================================================
PERINGATAN: PEMULIHAN DATA PRODUKSI SMKN 1 AMUNTAI
========================================================================
Sumber cadangan   : ${backup_dir}
Pulihkan DB       : ${RESTORE_DB} (basis data: ${DB_NAME})
Pulihkan Storage  : ${RESTORE_STORAGE} (tujuan: ${STORAGE_PUBLIC_DIR})
========================================================================
Tindakan ini akan MENIMPA data yang sedang berjalan di produksi.
EOF

    if [[ ! -t 0 ]]; then
        die "Konfirmasi interaktif diperlukan; jalankan skrip dari terminal."
    fi

    local confirm=""
    printf 'Ketik "PULIHKAN %s" untuk melanjutkan: ' "${label}"
    read -r confirm
    if [[ "${confirm}" != "PULIHKAN ${label}" ]]; then
        die "Konfirmasi tidak cocok. Pemulihan dibatalkan."
    fi

    # Aktifkan mode pemeliharaan dan hentikan worker antrean sementara
    if [[ -f "${CURRENT_LINK}/artisan" ]]; then
        log "Mengaktifkan mode pemeliharaan Laravel..."
        run_as_app php "${CURRENT_LINK}/artisan" down --retry=60 || true
        MAINTENANCE_ENABLED=true
    fi

    if systemctl is-active --quiet "${QUEUE_SERVICE}"; then
        log "Menghentikan ${QUEUE_SERVICE} sementara..."
        systemctl stop "${QUEUE_SERVICE}"
        QUEUE_STOPPED=true
    fi

    # 1. Pulihkan basis data MariaDB/MySQL
    if [[ "${RESTORE_DB}" == true ]]; then
        local db_bin=""
        if command -v mariadb >/dev/null 2>&1; then
            db_bin="mariadb"
        elif command -v mysql >/dev/null 2>&1; then
            db_bin="mysql"
        else
            die "Perintah 'mariadb' maupun 'mysql' tidak ditemukan."
        fi

        log "Memulihkan basis data '${DB_NAME}' (${db_bin}) dari ${db_file}..."
        {
            printf '%s\n' '/*!80400 SET SESSION restrict_fk_on_non_standard_key = OFF; */'
            gunzip -c "${db_file}"
        } | "${db_bin}" --defaults-extra-file="${MYSQL_CNF}" "${DB_NAME}"
        log "Pemulihan basis data selesai."
    fi

    # 2. Pulihkan direktori storage/app/public dengan cadangan darurat sebelum menimpa
    if [[ "${RESTORE_STORAGE}" == true ]]; then
        local parent_dir
        parent_dir="$(dirname "${STORAGE_PUBLIC_DIR}")"
        local pre_backup="${parent_dir}/public.pre-restore-$(date '+%Y%m%d%H%M%S')"
        local staging_dir="${parent_dir}/public.restoring-$$"

        mkdir -p "${staging_dir}"
        log "Mengekstrak ${storage_file} ke direktori sementara..."
        tar -xzf "${storage_file}" -C "${staging_dir}"
        chown -R "${DEPLOY_USER}:${DEPLOY_USER}" "${staging_dir}"

        if [[ -d "${STORAGE_PUBLIC_DIR}" ]]; then
            log "Menyimpan kondisi storage sebelumnya ke ${pre_backup}..."
            mv "${STORAGE_PUBLIC_DIR}" "${pre_backup}"
        fi
        mv "${staging_dir}" "${STORAGE_PUBLIC_DIR}"
        log "Pemulihan storage publik selesai. Hapus ${pre_backup} setelah diverifikasi."
    fi

    # Bersihkan cache aplikasi dan mulai ulang layanan
    if [[ -f "${CURRENT_LINK}/artisan" ]]; then
        log "Membersihkan dan membangun ulang cache Laravel..."
        run_as_app php "${CURRENT_LINK}/artisan" optimize:clear --no-interaction
        run_as_app php "${CURRENT_LINK}/artisan" optimize --no-interaction
    fi

    log "Memuat ulang ${PHP_FPM_SERVICE} dan memulai ulang ${NUXT_SERVICE}..."
    systemctl reload "${PHP_FPM_SERVICE}"
    systemctl restart "${NUXT_SERVICE}"

    # cleanup trap akan menyalakan queue worker dan menonaktifkan mode pemeliharaan
    log "Pemulihan selesai."
}

main "$@"
