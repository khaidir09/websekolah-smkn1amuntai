#!/usr/bin/env bash
# Skrip pencadangan harian SMKN 1 Amuntai:
#   1. Dump basis data MariaDB terkompresi gzip (--single-transaction --routines --triggers)
#   2. Arsip tar.gz dari direktori shared storage/app/public
#   3. Berkas checksum SHA256SUMS untuk verifikasi integritas saat pemulihan
#   4. Retensi 14 salinan harian terakhir
#   5. Opsional: salin ke penyimpanan off-site via rclone jika RCLONE_REMOTE diatur
#
# Kredensial MariaDB dibaca dari /etc/smkn1amuntai/backup.cnf (izin 0600, milik root:root).

set -euo pipefail

BACKUP_ROOT="${BACKUP_ROOT:-/var/backups/smkn1amuntai}"
MYSQL_CNF="${MYSQL_CNF:-/etc/smkn1amuntai/backup.cnf}"
DB_NAME="${DB_NAME:-smkn1amuntai}"
STORAGE_PUBLIC_DIR="${STORAGE_PUBLIC_DIR:-/var/www/smkn1amuntai/shared/storage/app/public}"
RETENTION_DAYS="${RETENTION_DAYS:-14}"
RCLONE_REMOTE="${RCLONE_REMOTE:-}"

# Gunakan tanggal zona waktu WITA (Asia/Makassar) agar konsisten dengan jadwal timer
BACKUP_DATE="$(TZ=Asia/Makassar date '+%Y-%m-%d')"
BACKUP_DIR="${BACKUP_ROOT}/${BACKUP_DATE}"

log() {
    printf '[%s] %s\n' "$(TZ=Asia/Makassar date '+%Y-%m-%d %H:%M:%S %Z')" "$*"
}

die() {
    printf '[GALAT] %s\n' "$*" >&2
    exit 1
}

main() {
    umask 077

    [[ -f "${MYSQL_CNF}" ]] || die "Berkas kredensial MariaDB tidak ditemukan: ${MYSQL_CNF}"
    [[ -d "${STORAGE_PUBLIC_DIR}" ]] || die "Direktori storage publik tidak ditemukan: ${STORAGE_PUBLIC_DIR}"

    # Peringatkan jika berkas kredensial dapat dibaca oleh selain pemiliknya
    local cnf_perm
    cnf_perm="$(stat -c '%a' "${MYSQL_CNF}")"
    if [[ "${cnf_perm}" != "600" && "${cnf_perm}" != "400" ]]; then
        log "PERINGATAN: Izin ${MYSQL_CNF} adalah ${cnf_perm}; disarankan 600 (chmod 600 ${MYSQL_CNF})."
    fi

    mkdir -p "${BACKUP_DIR}"

    # 1. Dump basis data MariaDB/MySQL
    local dump_bin=""
    if command -v mariadb-dump >/dev/null 2>&1; then
        dump_bin="mariadb-dump"
    elif command -v mysqldump >/dev/null 2>&1; then
        dump_bin="mysqldump"
    else
        die "Perintah 'mariadb-dump' maupun 'mysqldump' tidak ditemukan."
    fi

    local db_tmp="${BACKUP_DIR}/database.sql.gz.tmp"
    local db_file="${BACKUP_DIR}/database.sql.gz"
    log "Membuat cadangan basis data '${DB_NAME}' (${dump_bin}) ke ${db_file}..."
    "${dump_bin}" \
        --defaults-extra-file="${MYSQL_CNF}" \
        --single-transaction \
        --routines \
        --triggers \
        --quick \
        --hex-blob \
        "${DB_NAME}" | gzip -c > "${db_tmp}"
    mv -f "${db_tmp}" "${db_file}"

    # 2. Arsipkan storage/app/public
    local storage_tmp="${BACKUP_DIR}/storage-public.tar.gz.tmp"
    local storage_file="${BACKUP_DIR}/storage-public.tar.gz"
    log "Mengarsipkan storage publik (${STORAGE_PUBLIC_DIR}) ke ${storage_file}..."
    tar -czf "${storage_tmp}" -C "${STORAGE_PUBLIC_DIR}" .
    mv -f "${storage_tmp}" "${storage_file}"

    # 3. Buat daftar checksum SHA-256
    log "Menghasilkan checksum SHA256SUMS..."
    (
        cd "${BACKUP_DIR}"
        sha256sum database.sql.gz storage-public.tar.gz > SHA256SUMS
    )

    # 4. Salin ke remote off-site via rclone apabila RCLONE_REMOTE diisi
    if [[ -n "${RCLONE_REMOTE}" ]]; then
        if ! command -v rclone >/dev/null 2>&1; then
            die "RCLONE_REMOTE diatur (${RCLONE_REMOTE}), tetapi perintah 'rclone' tidak terpasang."
        fi
        local remote_dest="${RCLONE_REMOTE%/}/${BACKUP_DATE}"
        log "Menyalin cadangan ke off-site (${remote_dest})..."
        rclone copy "${BACKUP_DIR}" "${remote_dest}" --stats-one-line
    fi

    # 5. Terapkan retensi harian (pertahankan RETENTION_DAYS direktori tanggal terbaru)
    local -a all_dirs=()
    local d
    while IFS= read -r d; do
        [[ -n "${d}" ]] && all_dirs+=("${d}")
    done < <(find "${BACKUP_ROOT}" -mindepth 1 -maxdepth 1 -type d -regextype posix-extended -regex '.*/[0-9]{4}-[0-9]{2}-[0-9]{2}' -printf '%f\n' | sort -r)

    local total="${#all_dirs[@]}"
    if [[ "${total}" -gt "${RETENTION_DAYS}" ]]; then
        local i
        for (( i = RETENTION_DAYS; i < total; i++ )); do
            local expired="${BACKUP_ROOT}/${all_dirs[$i]}"
            log "Menghapus cadangan kedaluwarsa (> ${RETENTION_DAYS} harian): ${expired}"
            rm -rf "${expired}"
        done
    fi

    log "Pencadangan selesai: ${BACKUP_DIR}"
}

main "$@"
