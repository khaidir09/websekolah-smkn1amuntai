# Fase 6 — Area Akun Nuxt — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Siswa dan TAS bisa login, mengaktifkan akun, mengelola akun dan foto profil, serta membuka e-learning dan download dari portal Nuxt. Semua lewat API `/api/v1/me/*` yang memakai cookie SPA Sanctum.

**Architecture:** Branch `feat/fase-6-akun` (worktree `../smkn1amuntai-fase6`, bercabang dari `feat/fase-5-nuxt`).
- Laravel: route `auth:sanctum` di `/api/v1/me/*`, ditambah `auth:sanctum` + `verified` untuk `/api/v1/courses/{id}/elearnings`, `/api/v1/downloads`, dan endpoint file `/api/v1/elearnings/{id}/file` serta `/api/v1/downloads/{id}/file`.
- Nuxt: halaman akun dirender hanya di klien (`ssr: false`, tanpa SWR, `noindex`). Composable `useAuth()` memanggil API langsung dari browser dengan `credentials: 'include'` dan header `X-XSRF-TOKEN` (cookie `XSRF-TOKEN` dari `/sanctum/csrf-cookie`). Tidak memakai modul `nuxt-auth-sanctum`, karena tidak ada SSR terautentikasi sehingga modul itu tidak diperlukan.
- Navbar publik tetap di-cache SWR. Tombol Masuk/Akun dirender di `<ClientOnly>`. `/me` hanya dipanggil kalau ada cookie penanda `smkn1_session_hint` (dipasang saat login, dihapus saat logout atau saat respons 401), supaya pengunjung anonim tidak memicu request tambahan.
- Setelah login, pengguna diarahkan sesuai peran: siswa → `/siswa/dashboard`, TAS → `/TAS/akun-saya`, guru/wali kelas → panel `/guru`, admin/OSIS → panel `/admin` di backend. Sesi berlaku di panel karena cookie memakai domain induk.

**Keputusan pengguna (2026-12-11):**
- Data pribadi siswa **read-only**. Tidak ada form edit dan tidak ada dropdown wilayah, karena data akan disinkron dari API sistem lain. Yang bisa diubah sendiri hanya email, password, dan foto profil.
- Reset password yang berhasil sekaligus mengisi `email_verified_at` (sudah ada di Fase 2). Area siswa, e-learning, dan download tetap mewajibkan email terverifikasi.
- E-learning dan download terbuka untuk semua akun login yang terverifikasi, termasuk guru dan TAS (sama dengan aplikasi lama).

## Global Constraints

- Field terlarang (`status`, `class_rooms_id`, `is_admin`, `email_verified_at`, `name`, `nisn`, `nip`, peran) tidak bisa diubah lewat endpoint `/me/*`. Test Task 3 Fase 0 di-port.
- Ganti email wajib menyertakan password saat ini, mengosongkan `email_verified_at`, dan mengirim ulang email verifikasi.
- Respons `/me/*` memakai `Cache-Control: no-store, private`.
- Parameter `?redirect=` di `/login` hanya menerima path relatif (`/…`, bukan `//…` atau URL absolut).
- **`FE`** = `cd frontend && pnpm`. **`TEST`** = `docker/test.sh vendor/bin/pest`.

## Review Focus

1. Tamu → `/api/v1/me/*` 401; Nuxt `/siswa/*`, `/TAS/*`, `/e-learning/{id}`, `/download` → redirect ke `/login?redirect=…`.
2. Field terlarang di `PUT /me/profile` diabaikan; ganti email tanpa password saat ini → 422.
3. Upload avatar `.php`, `.svg`, atau >2 MB → 422. File lama terhapus saat diganti.
4. Peran salah: TAS membuka `/siswa/*` atau `GET /me/personal-info` → 403 di API dan redirect di Nuxt.
5. Open redirect: `/login?redirect=//evil.test` diabaikan.

---

### Task 1: API akun (`/me/profile`, `/me/personal-info`, `/me/avatar`)
- [x] Pest: 401 tamu; profil siswa berisi kelas, program keahlian, wali kelas; `PUT /me/profile` mengubah email (dengan `current_password`) dan mengabaikan field terlarang; personal-info siswa saja (403 untuk TAS/guru), dengan nama wilayah; avatar valid/tidak valid; `no-store`.
- [x] Implementasi controller, FormRequest, Resource.

### Task 2: API e-learning & download (verified)
- [x] Pest: 401 tamu, 403 belum terverifikasi, 200 terverifikasi (siswa, guru, TAS); paginasi; 404 course tidak ada; endpoint file men-stream dari disk `public` dan 404 kalau file hilang.
- [x] Implementasi, ekspor ulang OpenAPI.

### Task 3: Fondasi auth Nuxt
- [x] `useAuth()` (csrf, login, logout, fetchUser, cookie penanda), `apiFetch` klien, util `safeRedirect` dan `homeFor(user)` (Vitest).
- [x] Middleware rute `auth`, meta `roles` dan `verified`. `routeRules` `ssr: false` + `X-Robots-Tag: noindex` untuk halaman akun.
- [x] Navbar: `<ClientOnly>` Masuk/Akun Saya.

### Task 4: Halaman auth
- [x] `/login`, `/lupa-password`, `/reset-password`, `/verifikasi-email` (verifikasi via URL bertanda tangan dan kirim ulang).

### Task 5: Halaman akun siswa & TAS
- [x] Layout `account` (sidebar per peran, mobile-friendly).
- [x] `/siswa/dashboard`, `/siswa/akun-saya`, `/siswa/informasi-pribadi` (read-only), `/siswa/foto-profil`, `/TAS/akun-saya`, `/TAS/foto-profil`.

### Task 6: E-learning detail & download
- [x] `/e-learning/{id}` (tabel di desktop, kartu di mobile, paginasi) dan `/download`.

### Task 7: Playwright
- [x] Mock API: auth dengan cookie, `/me/*`, e-learning, download.
- [x] Skenario: tamu diarahkan ke login; login siswa → dashboard; siswa membuka informasi pribadi dan menyimpan akun saya di viewport 375 px; TAS tidak bisa membuka `/siswa/*`; open redirect ditolak; e-learning dan download tampil.

### Task 8: Typecheck, build, seluruh test, catat status di rencana induk

Semua task selesai 2026-12-11. Hasil: Pest 311 lolos, Vitest 32 lolos, Playwright 67 lolos (spec akun stabil setelah 3× ulang), `nuxt typecheck` bersih, Pint bersih. Selain itu, smoke test curl terhadap Laravel asli (MariaDB, `php artisan serve`) memverifikasi alur CSRF cookie → login → `/me/profile` → PUT tanpa XSRF (419) → ganti email → download 403 (belum terverifikasi) → logout → 401.

Perbedaan dari rencana awal:
- Ada halaman tambahan `/lupa-password` (juga dipakai untuk aktivasi akun siswa baru).
- `e-learning.vue` dipindah ke `e-learning/index.vue` supaya `/e-learning/:id` bukan rute anak.
- File materi dan unduhan di-stream lewat `/api/v1/{elearnings,downloads}/{id}/file` (wajib login dan terverifikasi), bukan lewat URL `/storage/...` publik.
- Pesan bawaan framework untuk JSON (`Unauthenticated.`, `Your email address is not verified.`) diterjemahkan lewat `lang/id.json`.
