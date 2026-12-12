# Runbook Peralihan ke Stack Baru (Fase 7)

Dokumen ini mengatur peralihan dari aplikasi Laravel 8 lama (branch `master`) ke backend Laravel 13 + Filament dan portal Nuxt 4. Panduan menyiapkan server ada di [README.md](README.md). Dokumen ini membahas **urutan kerja** dan **titik keputusan**.

Host setelah peralihan:

| Host | Isi |
|---|---|
| `www.smkn1amuntai.sch.id` | Portal Nuxt (publik + akun siswa/TAS), ditambah `/storage/*` untuk gambar konten lama |
| `api.smkn1amuntai.sch.id` | API `/api/v1`, panel `/admin` (admin + OSIS) dan `/guru`, `/storage/*` |
| `smkn1amuntai.sch.id` | 301 ke `www` |

Skema database tetap. Migrasi baru hanya **menambah** tabel (peran, sesi, cache, antrean) dan memindahkan FK dari `backupusers` ke `users`. Karena itu aplikasi lama tetap bisa berjalan di atas database yang sudah dimigrasi, dan rollback cukup dengan mengembalikan DNS/Nginx.

---

## 1. Data yang harus dicek (paling lambat H-7)

Jalankan `docs/deploy/pra-peralihan.sql` di produksi (semuanya SELECT), lalu kirim hasilnya ke pengembang.

| Blok | Kenapa | Tindakan kalau bermasalah |
|---|---|---|
| [1] Hash password | Hash non-bcrypt membuat login gagal (dianggap password salah). Cost hash menentukan cost hash tiruan di `AuthenticateUser`. | Hash aneh → akun itu diaktifkan ulang lewat "Kirim tautan aktivasi" di panel. Cost ≠ 10 → sesuaikan hash tiruan. |
| [2] Wali kelas | Ada dua sumber: `class_rooms.users_id` (dashboard siswa) dan `users.class_rooms_id` + peran `wali_kelas` (otorisasi panel `/guru`). | **Keputusan pengguna**: sumber mana yang benar. Baris yang muncul di query ketiga adalah kelas yang tidak sinkron. Perbaiki datanya sebelum peralihan. |
| [3] Distribusi peran | Dibandingkan dengan output `roles:migrate-legacy --dry-run`. | Selisih → jangan lanjut, periksa `LegacyRoleMapper`. |
| [4] Baris terhapus | Model baru tidak memakai SoftDeletes untuk 4 tabel ini, jadi baris yang sudah "dihapus" bisa tampil lagi. | Hapus permanen baris itu, atau tambahkan SoftDeletes ke modelnya. |
| [5] Video non-YouTube | Tidak dirender di portal baru. | Ganti dengan URL `https://www.youtube.com/embed/...` lewat panel. |
| [6] Tautan file materi | `/storage/assets/{elearning,download}/` ditolak Nginx (404) setelah peralihan. | Ganti tautan di konten itu dengan halaman `/download` atau `/e-learning/{id}`. |
| [7] Duplikat wilayah | Tabel wilayah tidak punya primary key. | Hapus duplikat. |
| [8] Tabel `migrations` | Menentukan migrasi mana yang sudah tercatat. | Lihat langkah 4.3. |
| [9] Email ganda | Login memakai email. Duplikat membuat salah satu akun tidak bisa login. | Ubah email salah satu akun. |

## 2. Prasyarat (H-7 s.d. H-2)

- [ ] VPS siap sesuai [README.md](README.md): paket terpasang, firewall, unit systemd, timer backup.
- [ ] DNS: TTL record `@`, `www`, `api` diturunkan ke 300 detik paling lambat H-2.
- [ ] Sertifikat: SAN `smkn1amuntai.sch.id`, `www.`, `api.` (dan subdomain staging).
- [ ] SMTP produksi tersedia (email aktivasi dan reset password). Uji kirim dari VPS.
- [ ] Cloudflare Turnstile: buat site key untuk `www.smkn1amuntai.sch.id`.
- [ ] Sentry: buat dua proyek (Laravel dan Nuxt), isi DSN di env.
- [ ] Repo memakai CI `.github/workflows/ci.yml` dan semua job hijau di commit yang akan di-deploy.
- [ ] Uji file Office asli dari sekolah (.doc/.docx/.xls/.xlsx dari Word, Excel, LibreOffice) lewat upload di panel. `UploadRules::document()` menolak OOXML yang urutan zip-nya tidak standar.

## 3. Dry-run di staging (H-3)

Staging memakai subdomain yang cookie-nya terpisah dari produksi: `www.staging.smkn1amuntai.sch.id` dan `api.staging.smkn1amuntai.sch.id`, dengan `SESSION_DOMAIN=.staging.smkn1amuntai.sch.id`.

1. Ambil snapshot produksi: `mariadb-dump --single-transaction --routines --triggers smkn1amuntai | gzip > snapshot.sql.gz` dan `tar czf storage.tgz -C <app lama>/storage/app public`.
2. Pulihkan ke database staging dan `storage/app/public` staging.
3. Jalankan langkah 4.3–4.6 di bawah persis seperti di produksi, dan catat waktunya.
4. Jalankan checklist pasca-peralihan (bagian 5) di staging.
5. Tambahan khusus staging:
   - Lighthouse (mobile) di beranda, detail berita, tenaga pendidik: SEO ≥ 95.
   - Buka 10 berita dan informasi lama acak: gambar tampil, tidak ada embed rusak, slug lama 301 ke slug kanonik.
   - Login lintas subdomain di HTTPS asli: cookie `XSRF-TOKEN` terbaca di `www`, sesi berlanjut ke `/guru` dan `/admin` di host API.
   - Akses `/docs/api` dari luar daftar IP: harus 403.
6. Dry-run dinyatakan lulus kalau semua langkah berjalan tanpa error dan semua checklist tercentang. Kalau ada perbaikan kode, ulangi dry-run.

## 4. Hari H

Pilih jam sepi (mis. Sabtu malam). Perkiraan downtime 30–60 menit. Umumkan sehari sebelumnya.

### 4.1 Bekukan aplikasi lama
```bash
cd <app lama> && php artisan down
```

### 4.2 Backup terakhir
```bash
mariadb-dump --single-transaction --routines --triggers smkn1amuntai | gzip > /var/backups/smkn1amuntai/pra-peralihan.sql.gz
tar czf /var/backups/smkn1amuntai/pra-peralihan-storage.tgz -C <app lama>/storage/app public
```
Kalau VPS baru berbeda dari server lama, pulihkan dump dan `storage/app/public` ke VPS baru sekarang.

### 4.3 Migrasi (dengan `--path`, satu per satu)
Isi tabel `migrations` produksi tidak sama dengan daftar migrasi di repo, jadi **jangan** jalankan `php artisan migrate` tanpa `--path`.

```bash
cd /var/www/smkn1amuntai/current
php artisan migrate --force --path=database/migrations/2026_12_11_000000_repoint_user_foreign_keys_to_users.php
php artisan migrate --force --path=database/migrations/2026_12_12_000000_create_framework_tables.php
php artisan migrate --force --path=database/migrations/2026_12_12_100000_create_permission_tables.php
```

- Migrasi repoint FK berhenti sebelum mengubah skema kalau ada data yatim, dan aman dijalankan ulang.
- **Jangan pernah `migrate:rollback` di produksi.** `down()` di `create_framework_tables` men-drop tabel walaupun tabel itu sudah ada sebelumnya.

### 4.4 Peran
```bash
php artisan roles:migrate-legacy --dry-run
```
Bandingkan hasilnya dengan blok [3] pra-peralihan. Distribusi terakhir yang diketahui: `admin` 4, `guru` 67, `tas` 19, `osis` 1, `siswa` 1, tanpa peran 1. Kalau cocok:
```bash
php artisan roles:migrate-legacy
php artisan permission:cache-reset
```

### 4.5 Konfigurasi dan cache
```bash
php artisan app:production-check     # harus "Semua pemeriksaan wajib lolos"
php artisan optimize
sudo systemctl restart smkn1amuntai-nuxt smkn1amuntai-queue
```

### 4.6 Arahkan trafik
1. Aktifkan vhost baru (`deploy/nginx/smkn1amuntai.conf`), lalu `nginx -t && systemctl reload nginx`.
2. Kalau VPS baru: ubah record DNS `@`, `www`, `api` ke IP VPS.
3. Tunggu TTL (≤ 5 menit), lalu jalankan checklist bagian 5.

## 5. Checklist pasca-peralihan

- [ ] `https://smkn1amuntai.sch.id` → 301 ke `https://www.smkn1amuntai.sch.id`.
- [ ] SSL valid di ketiga host (cek di ssllabs.com, target A).
- [ ] `https://api.smkn1amuntai.sch.id/up` → 200.
- [ ] Login **admin** di `/login` → diarahkan ke `/admin`.
- [ ] Login **OSIS** → `/admin`, hanya menu Berita & Informasi.
- [ ] Login **guru wali kelas** → `/guru`, menu Siswa Kelas hanya berisi kelasnya.
- [ ] Login **TAS** → `/TAS/akun-saya`.
- [ ] Login **siswa** (akun lama, password lama) → `/siswa/dashboard`.
- [ ] Lupa password: email masuk dalam 1 menit (artinya antrean berjalan). Tautan membuka `/reset-password` di `www`.
- [ ] Publikasikan 1 berita dari panel: tampil di beranda `www` ≤ 60 detik, dan preview WhatsApp menampilkan judul dan gambar.
- [ ] `https://www.smkn1amuntai.sch.id/sitemap.xml` memuat berita baru.
- [ ] Kirim form saran (Turnstile tampil, data masuk ke panel).
- [ ] Gambar berita lama tampil (path `/storage/assets/...` di `www`).
- [ ] `https://www.smkn1amuntai.sch.id/storage/assets/elearning/<file lama>` → 404. Unduh file yang sama lewat halaman e-learning saat login → berhasil.
- [ ] `https://www.smkn1amuntai.sch.id/api/_purge` dari luar → 403/404.
- [ ] Sentry Laravel: `php artisan sentry:test` muncul di dashboard. Sentry Nuxt: lihat catatan di bagian 7.
- [ ] `systemctl list-timers | grep smkn1amuntai`: timer backup dan scheduler aktif. Besok pagi cek folder backup terisi.

## 6. Rollback

Lakukan rollback kalau login atau halaman publik gagal dan tidak bisa diperbaiki dalam 30 menit.

1. Kembalikan vhost Nginx (atau DNS) ke aplikasi lama, lalu `php artisan up` di aplikasi lama.
2. Database **tidak perlu** dikembalikan. Tabel tambahan tidak dibaca aplikasi lama, dan FK yang dipindah ke `users` justru sesuai aplikasi lama. Hash password yang di-rehash ke cost 12 tetap diterima bcrypt Laravel 8.
3. Konten yang dibuat di panel baru selama jendela peralihan tetap ada di DB dan terbaca aplikasi lama.
4. Kalau database rusak, pulihkan `pra-peralihan.sql.gz` (data sejak peralihan akan hilang).

## 7. Setelah peralihan (minggu pertama)

- Pantau Sentry dan `storage/logs/laravel.log` setiap hari.
- Pantau `failed_jobs` (`php artisan queue:failed`).
- Uji pemulihan backup sekali ke database terpisah (`deploy/scripts/restore.sh`).
- Arsipkan branch `master` lama (mis. tag `legacy-laravel8`), lalu jadikan branch baru sebagai `master`.
- Sentry untuk Nuxt (`@sentry/nuxt`) belum dipasang. Tambahkan setelah DSN tersedia.
