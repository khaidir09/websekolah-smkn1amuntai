# SMKN 1 Amuntai — Backend

Backend Laravel 13 untuk situs SMKN 1 Amuntai: API JSON `/api/v1` (cookie SPA Sanctum) dan, mulai Fase 3, panel Filament. Portal publik dan akun siswa/TAS akan dibuat dengan Nuxt di `frontend/` (Fase 5–6).

> **Produksi masih memakai aplikasi Laravel 8 di branch `master`.** Branch ini baru menggantikannya saat peralihan di Fase 7. Rencana: `docs/superpowers/plans/2026-12-10-modernisasi-stack.md`.

## Prasyarat

Cukup Docker. Test dijalankan di container PHP 8.4 dengan MariaDB 12.3 sementara, versi yang sama dengan produksi.

## Menjalankan test

```bash
docker/test.sh composer install
docker/test.sh vendor/bin/pest                      # semua test
docker/test.sh vendor/bin/pest --filter SlugTest    # satu test
```

## Skema database

Skema berasal dari dump produksi di `database/schema/mariadb-schema.dump`, bukan dari migrasi. `php artisan migrate` di DB kosong memuat dump itu, lalu menjalankan migrasi baru:

- `2026_12_11_000000_repoint_user_foreign_keys_to_users` mengalihkan FK dari `backupusers` ke `users`.
- `2026_12_12_000000_create_framework_tables` membuat `sessions`, `cache`, `cache_locks`, `jobs`, dan `job_batches` jika belum ada.

Di produksi, jalankan kedua migrasi itu dengan `--path`, karena isi tabel `migrations` di produksi belum diperiksa.

## Setup dev lokal

```bash
cp .env.example .env          # isi DB_*; untuk lokal, kosongkan SESSION_DOMAIN
php artisan key:generate
php artisan migrate           # memuat dump produksi + migrasi baru
php artisan db:seed           # wilayah, dan akun demo per peran jika APP_ENV=local
```

Akun demo (password `password`): `admin@`, `guru@`, `siswa@`, `tas@`, `osis@smkn1amuntai.test`.

Dokumentasi API ada di `/docs/api`. Di produksi, halaman ini hanya terbuka untuk admin.
