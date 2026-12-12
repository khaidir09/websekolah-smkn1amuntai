# Panduan Deployment & Operasional VPS — SMKN 1 Amuntai

Panduan ini ditujukan bagi operator/sysadmin untuk menyiapkan server produksi tunggal, melakukan deployment rutin, rollback, serta pencadangan dan pemulihan website **SMKN 1 Amuntai** (Laravel 13 + Nuxt 4 SSR).

> Untuk langkah migrasi data dan peralihan pertama dari website Laravel 8 lama ke arsitektur baru ini, ikuti [Panduan Peralihan (Cutover)](./peralihan.md).

---

## 1. Spesifikasi & Arsitektur Target

- **OS**: Ubuntu 24.04 LTS (minimal 2 GB RAM, 2 vCPU disarankan).
- **Zona waktu**: `Asia/Makassar` (WITA / UTC+8).
- **Domain**:
  - `smkn1amuntai.sch.id` (apex) → redirect permanen `301` ke `https://www.smkn1amuntai.sch.id`.
  - `www.smkn1amuntai.sch.id` → Nuxt 4 SSR (Nitro di `127.0.0.1:3000`) + berkas statis `/_nuxt/` dan `/storage/`.
  - `api.smkn1amuntai.sch.id` → Laravel 13 via PHP 8.4-FPM (API `/api/v1/*`, panel Filament `/admin` dan `/guru`, health check `/up`, dokumentasi `/docs/api` terbatas IP).
- **Layanan dalam satu VPS**: Nginx, PHP 8.4-FPM (pool terdedikasi), Node.js 22 (systemd), MariaDB (lokal `127.0.0.1`), Laravel Queue Worker & Scheduler (systemd), serta pencadangan harian (systemd timer).

---

## 2. Penyediaan Server (Provisioning)

### 2.1 Pembaruan Sistem & Zona Waktu

```bash
sudo apt-get update && sudo apt-get upgrade -y
sudo apt-get install -y ca-certificates curl gnupg git unzip software-properties-common acl ufw
sudo timedatectl set-timezone Asia/Makassar
```

### 2.2 Nginx, PHP 8.4-FPM, dan Ekstensi Wajib

Ubuntu 24.04 menyediakan PHP 8.3 secara bawaan, sehingga PHP 8.4 dipasang dari PPA Ondřej Surý:

```bash
sudo add-apt-repository -y ppa:ondrej/php
sudo apt-get update
sudo apt-get install -y \
  nginx \
  php8.4-fpm \
  php8.4-cli \
  php8.4-mysql \
  php8.4-gd \
  php8.4-intl \
  php8.4-zip \
  php8.4-mbstring \
  php8.4-xml \
  php8.4-curl \
  php8.4-bcmath \
  php8.4-opcache
```

### 2.3 Composer

```bash
curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
rm -f /tmp/composer-setup.php
composer --version
```

### 2.4 Node.js 22 (NodeSource) & pnpm (Corepack)

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt-get install -y nodejs
sudo corepack enable
sudo corepack prepare pnpm@12 --activate
node -v && pnpm -v
```

### 2.5 MariaDB

Pasang MariaDB Server (disarankan MariaDB 12.3 dari repositori resmi MariaDB agar selaras dengan lingkungan CI/pengujian, atau `mariadb-server` dari repositori Ubuntu):

```bash
sudo apt-get install -y mariadb-server mariadb-client
sudo mariadb-secure-installation
```

Pastikan MariaDB **hanya mendengarkan antarmuka loopback** (`127.0.0.1`) di `/etc/mysql/mariadb.conf.d/50-server.cnf`:

```ini
[mysqld]
bind-address = 127.0.0.1
```

Muat ulang MariaDB lalu buat basis data serta akun aplikasi dan akun pencadangan:

```bash
sudo systemctl restart mariadb
sudo mariadb <<'SQL'
CREATE DATABASE smkn1amuntai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'smkn1amuntai'@'127.0.0.1' IDENTIFIED BY 'GANTI_SANDI_APLIKASI_YANG_KUAT';
GRANT ALL PRIVILEGES ON smkn1amuntai.* TO 'smkn1amuntai'@'127.0.0.1';

CREATE USER 'smkn1_backup'@'127.0.0.1' IDENTIFIED BY 'GANTI_SANDI_BACKUP_YANG_KUAT';
GRANT SELECT, LOCK TABLES, SHOW VIEW, TRIGGER, EVENT, PROCESS ON *.* TO 'smkn1_backup'@'127.0.0.1';
GRANT SELECT ON smkn1amuntai.* TO 'smkn1_backup'@'127.0.0.1';

FLUSH PRIVILEGES;
SQL
```

### 2.6 Certbot & Firewall (UFW)

```bash
sudo apt-get install -y certbot
# Opsional: pasang rclone bila ingin menyalin cadangan ke penyimpanan off-site
# sudo apt-get install -y rclone
```

Aktifkan firewall UFW dan **hanya buka port 22 (SSH), 80 (HTTP), dan 443 (HTTPS)**. Port MariaDB (3306) dan Nuxt (3000) tidak boleh terbuka ke internet:

```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status verbose
```

---

## 3. Pengguna Aplikasi & Struktur Direktori

Aplikasi dijalankan di bawah akun sistem terdedikasi `smkn1`. Akun `www-data` (Nginx) ditambahkan ke grup `smkn1` agar dapat membaca berkas statis dan `/storage/` tanpa diberi akses ke `.env`.

```bash
sudo useradd --system --create-home --home-dir /home/smkn1 --shell /bin/bash smkn1
sudo usermod -aG smkn1 www-data

# Struktur direktori rilis
sudo mkdir -p /var/www/smkn1amuntai/{releases,shared/storage/{app/public,app/private,app/purifier,framework/{cache/data,sessions,views},logs}}
sudo chown -R smkn1:smkn1 /var/www/smkn1amuntai
sudo chmod 750 /var/www/smkn1amuntai
sudo chmod -R 755 /var/www/smkn1amuntai/shared/storage/app/public

# Direktori konfigurasi rahasia, cadangan, dan tantangan ACME certbot
sudo mkdir -p /etc/smkn1amuntai /var/backups/smkn1amuntai /var/www/certbot
sudo chown root:smkn1 /etc/smkn1amuntai
sudo chmod 750 /etc/smkn1amuntai
sudo chmod 700 /var/backups/smkn1amuntai
sudo chown www-data:www-data /var/www/certbot
```

Ringkasan tata letak direktori di VPS:

```text
/var/www/smkn1amuntai/
├── repo/                       # Bare/mirror Git lokal (dikelola deploy.sh)
├── releases/
│   ├── 20261211180000/         # Rilis terpisah (5 rilis terakhir disimpan)
│   └── ...
├── shared/
│   ├── .env                    # Konfigurasi produksi backend (0600, smkn1:smkn1)
│   └── storage/                # Storage Laravel persisten lintas rilis
└── current -> releases/<id>    # Symlink aktif yang diganti secara atomik

/etc/smkn1amuntai/
├── frontend.env                # Variabel lingkungan Nuxt SSR (0640, root:smkn1)
├── backup.cnf                  # Kredensial MariaDB untuk backup/restore (0600, root:root)
└── backup.env                  # Opsional: RCLONE_REMOTE untuk off-site (0600, root:root)

/var/backups/smkn1amuntai/
└── YYYY-MM-DD/
    ├── database.sql.gz
    ├── storage-public.tar.gz
    └── SHA256SUMS
```

---

## 4. Menyiapkan Berkas Lingkungan & Kredensial

### 4.1 `.env` Backend

Salin templat `deploy/env/backend.env.production.example` ke `/var/www/smkn1amuntai/shared/.env`:

```bash
sudo cp deploy/env/backend.env.production.example /var/www/smkn1amuntai/shared/.env
sudo chown smkn1:smkn1 /var/www/smkn1amuntai/shared/.env
sudo chmod 600 /var/www/smkn1amuntai/shared/.env
```

Isi seluruh nilai rahasia yang kosong:
- `APP_KEY`: hasilkan dengan `php artisan key:generate --show` setelah rilis pertama diekstrak (atau `echo "base64:$(openssl rand -base64 32)"`).
- `DB_PASSWORD`: kata sandi akun `smkn1amuntai` MariaDB.
- `MAIL_*`: kredensial server SMTP sekolah/penyedia email.
- `FRONTEND_PURGE_TOKEN`: hasilkan token acak 64 karakter hex dengan `openssl rand -hex 32`.
- `TURNSTILE_SITE_KEY` & `TURNSTILE_SECRET_KEY`: kunci Cloudflare Turnstile produksi.
- `SENTRY_LARAVEL_DSN`: DSN proyek Sentry (opsional; kosongkan bila belum digunakan).

### 4.2 `frontend.env` Frontend

Salin templat `deploy/env/frontend.env.production.example` ke `/etc/smkn1amuntai/frontend.env`:

```bash
sudo cp deploy/env/frontend.env.production.example /etc/smkn1amuntai/frontend.env
sudo chown root:smkn1 /etc/smkn1amuntai/frontend.env
sudo chmod 640 /etc/smkn1amuntai/frontend.env
```

Pastikan:
- `NUXT_PURGE_TOKEN` bernilai **sama persis** dengan `FRONTEND_PURGE_TOKEN` di `.env` backend.
- `NUXT_PUBLIC_TURNSTILE_SITE_KEY` sama dengan `TURNSTILE_SITE_KEY` di `.env` backend.

### 4.3 Kredensial Pencadangan (`/etc/smkn1amuntai/backup.cnf`)

```bash
sudo tee /etc/smkn1amuntai/backup.cnf >/dev/null <<'EOF'
[client]
host=127.0.0.1
port=3306
user=smkn1_backup
password=GANTI_SANDI_BACKUP_YANG_KUAT
EOF
sudo chown root:root /etc/smkn1amuntai/backup.cnf
sudo chmod 600 /etc/smkn1amuntai/backup.cnf
```

*(Opsional)* Untuk menyalin cadangan harian ke penyimpanan off-site via `rclone`, siapkan remote dengan `sudo rclone config` lalu buat `/etc/smkn1amuntai/backup.env`:

```bash
sudo tee /etc/smkn1amuntai/backup.env >/dev/null <<'EOF'
RCLONE_REMOTE=gdrive:smkn1amuntai-backup
EOF
sudo chmod 600 /etc/smkn1amuntai/backup.env
```

---

## 5. Instalasi Pertama, Sertifikat TLS, dan Aktivasi Layanan

### 5.1 Deploy Rilis Pertama

Jika akun `smkn1` menarik kode dari repositori privat via SSH, siapkan deploy key SSH di `/home/smkn1/.ssh/` terlebih dahulu. Setelah itu jalankan deploy pertama (tanpa `--migrate` bila sedang melakukan peralihan dari basis data Laravel 8 — lihat [peralihan.md](./peralihan.md)):

```bash
sudo REPO_URL="git@github.com:ORG/smkn1amuntai.git" \
  bash /path/ke/deploy/scripts/deploy.sh master
```

*(Pada instalasi pertama sebelum layanan Nginx/PHP-FPM/Nuxt dikonfigurasi, perintah `systemctl restart smkn1amuntai-nuxt` di akhir skrip akan gagal jika unit systemd belum dipasang. Pasang konfigurasi pool PHP-FPM dan unit systemd di langkah 5.2–5.4 terlebih dahulu, atau jalankan ulang `deploy.sh` setelah unit aktif.)*

### 5.2 Pool PHP-FPM 8.4

```bash
sudo cp /var/www/smkn1amuntai/current/deploy/php-fpm/smkn1amuntai.conf /etc/php/8.4/fpm/pool.d/smkn1amuntai.conf
sudo php-fpm8.4 -t
sudo systemctl enable --now php8.4-fpm
sudo systemctl reload php8.4-fpm
```

### 5.3 Sertifikat TLS Let's Encrypt (SAN Tunggal) & Nginx

Sebelum mengaktifkan vhost HTTPS di Nginx, pastikan DNS `A`/`AAAA` untuk ketiga hostname (`smkn1amuntai.sch.id`, `www.smkn1amuntai.sch.id`, `api.smkn1amuntai.sch.id`) sudah mengarah ke IP VPS ini.

Terbitkan satu sertifikat SAN untuk ketiga domain (saat Nginx belum memakai port 80, gunakan `--standalone`; untuk perpanjangan otomatis berikutnya atau bila port 80 sudah dilayani Nginx dengan blok `/.well-known/acme-challenge/`, gunakan `--webroot -w /var/www/certbot`):

```bash
# Penerbitan pertama (hentikan Nginx sementara jika sudah berjalan)
sudo systemctl stop nginx
sudo certbot certonly --standalone \
  --cert-name smkn1amuntai.sch.id \
  -d smkn1amuntai.sch.id \
  -d www.smkn1amuntai.sch.id \
  -d api.smkn1amuntai.sch.id \
  --agree-tos --email admin@smkn1amuntai.sch.id --non-interactive
```

Setelah sertifikat terbit di `/etc/letsencrypt/live/smkn1amuntai.sch.id/`, pasang snippet keamanan dan konfigurasi Nginx:

```bash
sudo cp /var/www/smkn1amuntai/current/deploy/nginx/snippets/security-headers.conf \
  /etc/nginx/snippets/smkn1amuntai-security-headers.conf
sudo cp /var/www/smkn1amuntai/current/deploy/nginx/smkn1amuntai.conf \
  /etc/nginx/sites-available/smkn1amuntai.conf
sudo ln -sfn /etc/nginx/sites-available/smkn1amuntai.conf \
  /etc/nginx/sites-enabled/smkn1amuntai.conf
sudo rm -f /etc/nginx/sites-enabled/default

sudo nginx -t
sudo systemctl enable --now nginx
sudo systemctl reload nginx
```

Ubah metode perpanjangan certbot ke `webroot` agar perpanjangan otomatis tidak memutus layanan Nginx, dan tambahkan hook reload Nginx:

```bash
sudo certbot renew --webroot -w /var/www/certbot --deploy-hook "systemctl reload nginx" --dry-run
```

Jika uji coba berhasil, simpan konfigurasi hook di `/etc/letsencrypt/renewal-hooks/deploy/reload-nginx.sh` (izin `chmod +x`):

```bash
sudo tee /etc/letsencrypt/renewal-hooks/deploy/reload-nginx.sh >/dev/null <<'EOF'
#!/usr/bin/env bash
systemctl reload nginx
EOF
sudo chmod +x /etc/letsencrypt/renewal-hooks/deploy/reload-nginx.sh
```

> **Catatan `/docs/api`**: Secara bawaan Nginx menolak semua akses eksternal ke `https://api.smkn1amuntai.sch.id/docs/api`. Jika tim pengembang perlu membuka dokumentasi OpenAPI dari IP kantor/VPN, tambahkan baris `allow <IP>;` di blok `location ^~ /docs/api` pada `/etc/nginx/sites-available/smkn1amuntai.conf` lalu jalankan `sudo nginx -t && sudo systemctl reload nginx`.

### 5.4 Mengaktifkan Unit & Timer systemd

Salin seluruh unit systemd dari repositori dan aktifkan layanan beserta timernya:

```bash
sudo cp /var/www/smkn1amuntai/current/deploy/systemd/smkn1amuntai-*.service /etc/systemd/system/
sudo cp /var/www/smkn1amuntai/current/deploy/systemd/smkn1amuntai-*.timer /etc/systemd/system/

sudo systemctl daemon-reload
sudo systemctl enable --now smkn1amuntai-nuxt.service
sudo systemctl enable --now smkn1amuntai-queue.service
sudo systemctl enable --now smkn1amuntai-scheduler.timer
sudo systemctl enable --now smkn1amuntai-backup.timer

# Periksa status seluruh layanan dan jadwal timer
sudo systemctl status smkn1amuntai-nuxt smkn1amuntai-queue --no-pager
sudo systemctl list-timers 'smkn1amuntai-*' --no-pager
```

---

## 6. Operasional Harian

### 6.1 Deploy Rilis Baru

Gunakan skrip `deploy/scripts/deploy.sh` untuk memublikasikan branch, tag, atau commit tertentu:

```bash
# Deploy tanpa menjalankan migrasi basis data
sudo /var/www/smkn1amuntai/current/deploy/scripts/deploy.sh master

# Deploy beserta migrasi basis data (untuk rilis rutin pasca-peralihan)
sudo /var/www/smkn1amuntai/current/deploy/scripts/deploy.sh v1.2.0 --migrate
```

Ringkasan tahapan yang dilakukan `deploy.sh`:
1. `git fetch` pada repositori bare lokal lalu mengekstrak commit ke `/var/www/smkn1amuntai/releases/<timestamp>`.
2. Menautkan `shared/.env` dan `shared/storage`.
3. Menjalankan `composer install --no-dev --optimize-autoloader`.
4. Menjalankan `php artisan migrate --force` **hanya jika** `--migrate` diberikan.
5. Menjalankan `php artisan filament:assets`, `php artisan storage:link` (idempoten), dan `php artisan optimize`.
6. Menjalankan `pnpm install --frozen-lockfile && pnpm build` di direktori `frontend/`.
7. Mengalihkan symlink `current` secara atomik (`ln -sfn`), me-reload `php8.4-fpm`, me-restart `smkn1amuntai-nuxt`, dan memanggil `php artisan queue:restart`.
8. Menghapus rilis lama sambil mempertahankan 5 rilis terakhir.

### 6.2 Rollback ke Rilis Sebelumnya

Apabila rilis terbaru bermasalah (dan tidak ada perubahan skema DB yang merusak):

```bash
# Kembalikan ke rilis tepat sebelumnya secara otomatis
sudo /var/www/smkn1amuntai/current/deploy/scripts/deploy.sh --rollback

# Atau tentukan ID direktori rilis secara eksplisit
ls -1 /var/www/smkn1amuntai/releases
sudo /var/www/smkn1amuntai/current/deploy/scripts/deploy.sh --rollback 20261210153000
```

### 6.3 Pencadangan Manual & Jadwal Otomatis

`smkn1amuntai-backup.timer` menjalankan `deploy/scripts/backup.sh` setiap hari pukul **02:00 WITA (`Asia/Makassar`)** dan menyimpan 14 salinan harian terakhir di `/var/backups/smkn1amuntai/YYYY-MM-DD/`.

Untuk menjalankan pencadangan manual sewaktu-waktu (mis. sebelum rilis besar):

```bash
sudo systemctl start smkn1amuntai-backup.service
sudo journalctl -u smkn1amuntai-backup.service -n 30 --no-pager
```

### 6.4 Pemulihan (Restore) dari Cadangan

Skrip `restore.sh` memverifikasi `SHA256SUMS`, meminta konfirmasi interaktif eksplisit, mengaktifkan mode pemeliharaan Laravel, menghentikan queue worker sementara, memulihkan data, lalu menyalakan layanan kembali:

```bash
# Lihat daftar tanggal cadangan yang tersedia
sudo ls -la /var/backups/smkn1amuntai/

# Pulihkan basis data DAN storage publik
sudo /var/www/smkn1amuntai/current/deploy/scripts/restore.sh 2026-12-11

# Pulihkan hanya basis data
sudo /var/www/smkn1amuntai/current/deploy/scripts/restore.sh 2026-12-11 --db-only

# Pulihkan hanya berkas storage publik
sudo /var/www/smkn1amuntai/current/deploy/scripts/restore.sh 2026-12-11 --storage-only
```

> Saat memulihkan storage, kondisi `storage/app/public` sebelumnya dipindahkan sementara ke `shared/storage/app/public.pre-restore-<timestamp>`. Hapus direktori cadangan darurat tersebut setelah memastikan pemulihan berjalan baik.

---

## 7. Lokasi Log & Pemecahan Masalah

| Komponen | Lokasi Log / Perintah |
| --- | --- |
| Nginx (portal `www`) | `/var/log/nginx/smkn1amuntai-www.access.log` & `.error.log` |
| Nginx (API & Filament) | `/var/log/nginx/smkn1amuntai-api.access.log` & `.error.log` |
| PHP 8.4-FPM (error & slowlog) | `/var/log/php8.4-fpm-smkn1amuntai.log` & `/var/log/php8.4-fpm-smkn1amuntai-slow.log` |
| Aplikasi Laravel | `/var/www/smkn1amuntai/shared/storage/logs/laravel-YYYY-MM-DD.log` |
| Nuxt 4 SSR | `sudo journalctl -u smkn1amuntai-nuxt -f` |
| Queue Worker | `sudo journalctl -u smkn1amuntai-queue -f` |
| Scheduler | `sudo journalctl -u smkn1amuntai-scheduler -n 50` |
| Backup Harian | `sudo journalctl -u smkn1amuntai-backup -n 50` |
| MariaDB | `sudo journalctl -u mariadb -n 50` |

---

## 8. Daftar Periksa Verifikasi Pasca-Deploy

Jalankan pemeriksaan cepat berikut setiap kali instalasi awal atau pembaruan besar selesai:

```bash
# 1. Health check backend & redirect apex
curl -sSI https://smkn1amuntai.sch.id/ | head -n 5          # Harus 301 -> https://www.smkn1amuntai.sch.id/
curl -sS  https://api.smkn1amuntai.sch.id/up                 # Harus HTTP 200

# 2. Portal SSR utama
curl -sSI https://www.smkn1amuntai.sch.id/ | head -n 15      # Harus HTTP 200 + header keamanan

# 3. Jalur terlarang harus ditolak (404 / 403)
curl -sSo /dev/null -w "%{http_code}\n" -X POST https://www.smkn1amuntai.sch.id/api/_purge                # Harus 404
curl -sSo /dev/null -w "%{http_code}\n" https://www.smkn1amuntai.sch.id/storage/assets/elearning/test.pdf # Harus 404
curl -sSo /dev/null -w "%{http_code}\n" https://api.smkn1amuntai.sch.id/storage/assets/download/test.pdf  # Harus 404
curl -sSo /dev/null -w "%{http_code}\n" https://api.smkn1amuntai.sch.id/docs/api                          # Harus 403 dari IP eksternal
```
