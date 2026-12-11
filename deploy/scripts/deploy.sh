#!/usr/bin/env bash
# Skrip deploy bergaya direktori rilis (/var/www/smkn1amuntai/{releases,shared,current})
# untuk backend Laravel 13 dan frontend Nuxt 4 SMKN 1 Amuntai.
#
# Pemakaian:
#   deploy.sh <git-ref> [--migrate]
#   deploy.sh --rollback [nama-rilis]
#
# Catatan migrasi:
#   `php artisan migrate --force` HANYA dijalankan apabila flag `--migrate` diberikan.
#   Untuk peralihan pertama (cutover dari Laravel 8 lama), migrasi tertentu harus
#   dijalankan secara manual dengan `--path` sesuai panduan di docs/deploy/peralihan.md.

set -euo pipefail

BASE_DIR="${BASE_DIR:-/var/www/smkn1amuntai}"
REPO_DIR="${REPO_DIR:-${BASE_DIR}/repo}"
RELEASES_DIR="${RELEASES_DIR:-${BASE_DIR}/releases}"
SHARED_DIR="${SHARED_DIR:-${BASE_DIR}/shared}"
CURRENT_LINK="${CURRENT_LINK:-${BASE_DIR}/current}"
REPO_URL="${REPO_URL:-}"
DEPLOY_USER="${DEPLOY_USER:-smkn1}"
KEEP_RELEASES="${KEEP_RELEASES:-5}"

PHP_FPM_SERVICE="${PHP_FPM_SERVICE:-php8.4-fpm}"
NUXT_SERVICE="${NUXT_SERVICE:-smkn1amuntai-nuxt}"

RUN_MIGRATE=false
DO_ROLLBACK=false
TARGET_REF=""
ROLLBACK_TARGET=""
CREATED_RELEASE_DIR=""
SWITCHED=false

log() {
    printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$*"
}

die() {
    printf '[GALAT] %s\n' "$*" >&2
    exit 1
}

usage() {
    cat <<'EOF'
Pemakaian:
  deploy.sh <git-ref> [--migrate]    Deploy rilis baru dari branch/tag/commit Git
  deploy.sh --rollback [rilis]       Kembalikan symlink `current` ke rilis sebelumnya
  deploy.sh -h | --help              Tampilkan bantuan ini

Variabel lingkungan opsional:
  BASE_DIR        Direktori akar aplikasi (bawaan: /var/www/smkn1amuntai)
  REPO_URL        URL repositori Git (wajib hanya saat inisialisasi pertama)
  DEPLOY_USER     Pengguna aplikasi pemilik berkas (bawaan: smkn1)
  KEEP_RELEASES   Jumlah rilis terakhir yang dipertahankan (bawaan: 5)
EOF
}

run_as_app() {
    if [[ "${EUID}" -eq 0 ]]; then
        runuser -u "${DEPLOY_USER}" -- "$@"
    else
        "$@"
    fi
}

run_systemctl() {
    if [[ "${EUID}" -eq 0 ]]; then
        systemctl "$@"
    else
        sudo systemctl "$@"
    fi
}

cleanup_on_error() {
    local exit_code=$?
    if [[ "${exit_code}" -ne 0 && "${SWITCHED}" == false && -n "${CREATED_RELEASE_DIR}" && -d "${CREATED_RELEASE_DIR}" ]]; then
        log "Deploy gagal sebelum pergantian rilis. Menghapus direktori rilis tidak lengkap: ${CREATED_RELEASE_DIR}"
        rm -rf "${CREATED_RELEASE_DIR}"
    fi
}
trap cleanup_on_error EXIT

parse_args() {
    if [[ "$#" -eq 0 ]]; then
        usage
        exit 1
    fi

    while [[ "$#" -gt 0 ]]; do
        case "$1" in
            --migrate)
                RUN_MIGRATE=true
                shift
                ;;
            --rollback)
                DO_ROLLBACK=true
                shift
                if [[ "$#" -gt 0 && "$1" != --* ]]; then
                    ROLLBACK_TARGET="$1"
                    shift
                fi
                ;;
            -h|--help)
                usage
                exit 0
                ;;
            --*)
                die "Opsi tidak dikenal: $1"
                ;;
            *)
                if [[ -n "${TARGET_REF}" ]]; then
                    die "Argumen berlebih: $1 (ref sudah ditentukan: ${TARGET_REF})"
                fi
                TARGET_REF="$1"
                shift
                ;;
        esac
    done

    if [[ "${DO_ROLLBACK}" == true && -n "${TARGET_REF}" ]]; then
        die "Opsi --rollback tidak dapat digabung dengan argumen <git-ref>."
    fi
    if [[ "${DO_ROLLBACK}" == false && -z "${TARGET_REF}" ]]; then
        die "Harap tentukan branch, tag, atau commit Git yang akan dideploy."
    fi
}

# Ganti symlink `current` secara atomik: buat symlink sementara lalu rename(2) menimpanya.
switch_current() {
    run_as_app ln -sfn "$1" "${CURRENT_LINK}.tmp"
    run_as_app mv -Tf "${CURRENT_LINK}.tmp" "${CURRENT_LINK}"
}

reload_services() {
    log "Memuat ulang ${PHP_FPM_SERVICE}..."
    run_systemctl reload "${PHP_FPM_SERVICE}"

    log "Memulai ulang ${NUXT_SERVICE}..."
    run_systemctl restart "${NUXT_SERVICE}"

    log "Mengirim sinyal restart halus ke worker antrean Laravel..."
    run_as_app php "${CURRENT_LINK}/artisan" queue:restart
}

do_rollback() {
    [[ -d "${RELEASES_DIR}" ]] || die "Direktori rilis tidak ditemukan: ${RELEASES_DIR}"

    local current_real=""
    if [[ -L "${CURRENT_LINK}" ]]; then
        current_real="$(readlink -f "${CURRENT_LINK}")"
    fi

    local target_dir=""
    if [[ -n "${ROLLBACK_TARGET}" ]]; then
        target_dir="${RELEASES_DIR}/${ROLLBACK_TARGET}"
        [[ -d "${target_dir}" ]] || die "Rilis tujuan rollback tidak ditemukan: ${target_dir}"
    else
        # Pilih rilis terbaru yang bukan rilis aktif saat ini
        local candidate
        while IFS= read -r candidate; do
            [[ -n "${candidate}" ]] || continue
            local candidate_real
            candidate_real="$(readlink -f "${RELEASES_DIR}/${candidate}")"
            if [[ "${candidate_real}" != "${current_real}" ]]; then
                target_dir="${RELEASES_DIR}/${candidate}"
                break
            fi
        done < <(find "${RELEASES_DIR}" -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | sort -r)
    fi

    [[ -n "${target_dir}" ]] || die "Tidak ada rilis sebelumnya untuk rollback."

    log "Melakukan rollback symlink current -> ${target_dir}"
    switch_current "${target_dir}"
    SWITCHED=true

    reload_services
    log "Rollback selesai. Rilis aktif sekarang: $(basename "${target_dir}")"
}

prune_old_releases() {
    local current_real
    current_real="$(readlink -f "${CURRENT_LINK}")"

    local -a releases=()
    local name
    while IFS= read -r name; do
        [[ -n "${name}" ]] && releases+=("${name}")
    done < <(find "${RELEASES_DIR}" -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | sort -r)

    local count="${#releases[@]}"
    if [[ "${count}" -le "${KEEP_RELEASES}" ]]; then
        return 0
    fi

    local i
    for (( i = KEEP_RELEASES; i < count; i++ )); do
        local old_dir="${RELEASES_DIR}/${releases[$i]}"
        local old_real
        old_real="$(readlink -f "${old_dir}")"
        if [[ "${old_real}" == "${current_real}" ]]; then
            continue
        fi
        log "Menghapus rilis lama: ${old_dir}"
        rm -rf "${old_dir}"
    done
}

do_deploy() {
    # Pastikan direktori dan berkas shared sudah disiapkan
    [[ -f "${SHARED_DIR}/.env" ]] || die "Berkas env produksi tidak ditemukan: ${SHARED_DIR}/.env"
    [[ -d "${SHARED_DIR}/storage" ]] || die "Direktori shared storage tidak ditemukan: ${SHARED_DIR}/storage"

    run_as_app mkdir -p "${RELEASES_DIR}"

    # Siapkan atau perbarui repositori bare lokal
    if [[ ! -d "${REPO_DIR}" ]]; then
        [[ -n "${REPO_URL}" ]] || die "Direktori repositori ${REPO_DIR} belum ada; atur variabel REPO_URL untuk kloning pertama."
        log "Mengkloning repositori bare ke ${REPO_DIR}..."
        run_as_app git clone --mirror "${REPO_URL}" "${REPO_DIR}"
    else
        log "Mengambil pembaruan Git dari origin..."
        run_as_app git --git-dir="${REPO_DIR}" fetch --prune --tags origin
    fi

    # Selesaikan ref Git menjadi commit SHA pasti
    local commit_sha
    if commit_sha="$(run_as_app git --git-dir="${REPO_DIR}" rev-parse --verify "${TARGET_REF}^{commit}" 2>/dev/null)"; then
        :
    elif commit_sha="$(run_as_app git --git-dir="${REPO_DIR}" rev-parse --verify "refs/heads/${TARGET_REF}^{commit}" 2>/dev/null)"; then
        :
    elif commit_sha="$(run_as_app git --git-dir="${REPO_DIR}" rev-parse --verify "refs/tags/${TARGET_REF}^{commit}" 2>/dev/null)"; then
        :
    else
        die "Ref Git tidak ditemukan: ${TARGET_REF}"
    fi

    local release_id
    release_id="$(date '+%Y%m%d%H%M%S')"
    local release_dir="${RELEASES_DIR}/${release_id}"
    while [[ -e "${release_dir}" ]]; do
        sleep 1
        release_id="$(date '+%Y%m%d%H%M%S')"
        release_dir="${RELEASES_DIR}/${release_id}"
    done

    CREATED_RELEASE_DIR="${release_dir}"
    log "Mengekstrak rilis ${release_id} (${TARGET_REF} @ ${commit_sha:0:12}) ke ${release_dir}..."
    run_as_app mkdir -p "${release_dir}"
    run_as_app bash -c 'git --git-dir="$1" archive "$2" | tar -x -C "$3"' _ "${REPO_DIR}" "${commit_sha}" "${release_dir}"
    run_as_app bash -c 'printf "%s %s\n" "$1" "$2" > "$3/.release-commit"' _ "${commit_sha}" "${TARGET_REF}" "${release_dir}"

    # Tautkan .env dan direktori storage bersama
    log "Menautkan shared .env dan storage..."
    run_as_app ln -sfn "${SHARED_DIR}/.env" "${release_dir}/.env"
    rm -rf "${release_dir}/storage"
    run_as_app ln -sfn "${SHARED_DIR}/storage" "${release_dir}/storage"

    # Pastikan direktori cache bootstrap, views (untuk view:cache), dan purifier tersedia
    run_as_app mkdir -p "${release_dir}/bootstrap/cache" "${release_dir}/resources/views" "${SHARED_DIR}/storage/app/purifier"

    # Pasang dependensi PHP produksi
    log "Menjalankan composer install (--no-dev --optimize-autoloader)..."
    run_as_app composer install \
        --working-dir="${release_dir}" \
        --no-dev \
        --optimize-autoloader \
        --no-interaction \
        --prefer-dist

    # Jalankan migrasi basis data HANYA bila flag --migrate diberikan.
    # Catatan: peralihan pertama dari Laravel 8 menjalankan migrasi tertentu
    # dengan --path secara manual; lihat docs/deploy/peralihan.md.
    if [[ "${RUN_MIGRATE}" == true ]]; then
        log "Menjalankan migrasi basis data (php artisan migrate --force)..."
        run_as_app php "${release_dir}/artisan" migrate --force --no-interaction
    else
        log "Melewati migrasi basis data (sertakan --migrate untuk menjalankannya)."
    fi

    # Publikasi aset Filament, tautan storage (idempoten), dan optimasi cache Laravel
    log "Memublikasikan aset Filament dan membangun cache Laravel..."
    run_as_app php "${release_dir}/artisan" filament:assets --no-interaction
    if [[ ! -L "${release_dir}/public/storage" ]]; then
        run_as_app php "${release_dir}/artisan" storage:link --no-interaction
    fi
    run_as_app php "${release_dir}/artisan" optimize --no-interaction

    # Build frontend Nuxt 4 produksi
    log "Memasang dependensi dan membangun frontend Nuxt 4..."
    run_as_app bash -c 'cd "$1" && pnpm install --frozen-lockfile && pnpm build' _ "${release_dir}/frontend"

    # Pergantian symlink current secara atomik
    log "Mengalihkan symlink aktif current -> ${release_dir}"
    switch_current "${release_dir}"
    SWITCHED=true

    # Muat ulang layanan
    reload_services

    # Bersihkan rilis lama, sisakan KEEP_RELEASES terakhir
    prune_old_releases

    log "Deploy selesai. Rilis aktif: ${release_id} (${commit_sha:0:12})"
}

main() {
    parse_args "$@"
    if [[ "${DO_ROLLBACK}" == true ]]; then
        do_rollback
    else
        do_deploy
    fi
}

main "$@"
