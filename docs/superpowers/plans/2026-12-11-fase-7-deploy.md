# Fase 7 — Deploy & Peralihan

Branch `feat/fase-7-deploy` (bercabang dari `feat/fase-6-akun`). Fase ini dibagi dua bagian: yang bisa dikerjakan di repo (selesai) dan yang hanya bisa dikerjakan di server bersama pengguna (menunggu).

## A. Di repo (selesai 2026-12-11)

| Task | Isi | Pengerja |
|---|---|---|
| 1 | Larastan level 5 (`phpstan.neon`), 0 error. Generic relasi di semua model; `role()` di closure Filament diganti `scopes(['role' => ...])`; `@property` Carbon untuk tanggal lahir di `User` | Claude |
| 2 | `config/trustedproxy.php` (`TRUSTED_PROXIES`) | Claude |
| 3 | Throttle `forgot-password`, `reset-password`, `user/password` (limiter `password-reset`: 5/menit + 30/jam per IP), dipasang setelah route Fortify terdaftar (aman untuk `route:cache`) | Claude |
| 4 | Email reset password dan verifikasi lewat antrean (`App\Notifications\Auth\Queued*`), sehingga tidak ada selisih waktu SMTP antara email terdaftar dan tidak terdaftar | Claude |
| 5 | Scheduler: `auth:clear-resets`, `queue:prune-failed` | Claude |
| 6 | `php artisan app:production-check`: memeriksa env produksi (cookie, CORS, proxy, antrean, email, Turnstile, token purge, symlink storage, direktori writable) | Claude |
| 7 | Runbook `docs/deploy/peralihan.md` dan query `docs/deploy/pra-peralihan.sql` (divalidasi terhadap skema produksi) | Claude |
| 8 | Nginx (`deploy/nginx`), PHP-FPM pool, systemd (Nuxt, queue, scheduler, backup), `deploy.sh` (rilis + rollback), `backup.sh`/`restore.sh`, template env produksi, panduan operator `docs/deploy/README.md` | Antigravity, direview Claude |
| 9 | CI GitHub Actions `.github/workflows/ci.yml`: job `backend` (audit, Pint, Larastan, Pest di MariaDB 12.3) dan `frontend` (typecheck, Vitest, build, Playwright) | Antigravity, direview Claude |

Koreksi saat review: fastcgi di host API tidak lagi meneruskan `X-Forwarded-*` dari klien; pergantian symlink `current` dibuat atomik (`ln` + `mv -T`).

Hasil: Pest 323 lolos, Larastan 0 error, Pint bersih, `nginx -t` lolos (docker `nginx:stable`, cert sementara), `bash -n` untuk semua skrip, `systemd-analyze verify` tanpa galat direktif.

## B. Di server (menunggu pengguna)

Urutannya ada di `docs/deploy/peralihan.md`:
1. Hasil `pra-peralihan.sql` dari produksi, termasuk keputusan sumber kebenaran wali kelas.
2. Akses VPS, SMTP, site key Turnstile, DSN Sentry.
3. Dry-run di staging dengan snapshot produksi.
4. Hari H dan checklist pasca-peralihan.

Belum dikerjakan: `@sentry/nuxt` (menunggu DSN), konversi/thumbnail gambar upload, dan push branch ini untuk menjalankan CI pertama kali.
