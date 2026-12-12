# Fase 5 — Nuxt 4 Portal Publik — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Semua URL publik lama (`master`: `routes/web.php:75-101`) dilayani Nuxt 4 dengan SSR, SEO per halaman, sitemap, cache SWR 60 detik, dan purge cache saat konten disimpan di Filament.

**Architecture:** Branch `feat/fase-5-nuxt` (worktree `../smkn1amuntai-fase5`, bercabang dari `feat/fase-4-api-publik`).
- Aplikasi Nuxt di `frontend/` dalam repo yang sama (Nuxt 4.7, Tailwind 4 via `@tailwindcss/vite`, `@nuxtjs/sitemap`). Tanpa UI kit dan tanpa library carousel/chart: carousel memakai CSS scroll-snap, statistik pegawai memakai bar CSS.
- Data diambil lewat composable `useApi()` (`useFetch` + `runtimeConfig`). Saat SSR memakai `NUXT_API_BASE` (alamat internal, misalnya `http://127.0.0.1:8000/api/v1`), di browser memakai `NUXT_PUBLIC_API_BASE` (`https://api.<domain>/api/v1`, CORS sudah diizinkan di Laravel).
- Detail memakai `{id}`. Kalau slug di URL beda dengan slug kanonik dari API, Nuxt mengarahkan dengan 301. ID tidak ada → halaman 404 Nuxt (status 404).
- `routeRules`: semua halaman publik `swr: 60`. Endpoint `POST /api/_purge` (header `X-Purge-Token` = `NUXT_PURGE_TOKEN`) menghapus seluruh cache route Nitro. Situs kecil, jadi hapus semua lebih aman daripada memetakan tabel → path.
- Laravel: listener `PurgeFrontendCache` untuk `ContentChanged` memanggil `services.frontend.purge_url` dengan token, timeout 2 detik, error hanya dicatat di log. `User` memicu `ContentChanged('users', …)` dan `EmployeeStats::forget()` saat kolom publik berubah (`name`, `nip`, `status_pegawai`, `avatar`, `deleted_at`).
- SEO: `useSeoMeta` per halaman (title, description, `og:image`, `og:type`), canonical lewat `useHead`, JSON-LD `EducationalOrganization` di layout dan `NewsArticle` di detail berita. `robots.txt` dan `sitemap.xml` (URL statis + semua berita, informasi, program keahlian, kategori video dari API).
- Form saran memakai Cloudflare Turnstile kalau `NUXT_PUBLIC_TURNSTILE_SITE_KEY` diisi.

**Tech Stack:** Nuxt 4.7, Vue 3, Tailwind 4.3, @nuxtjs/sitemap 9, Vitest, Playwright 1.66, Laravel 13 (listener), Pest 4.

## Global Constraints

- Pola URL lama tidak berubah (lihat daftar di Task 8).
- Data pribadi pegawai tidak tampil. **Dikonfirmasi pengguna 2026-12-11:** alamat dan nomor HP guru/TAS tidak dikirim API dan tidak ditampilkan.
- HTML dari API sudah dibersihkan server (`PublicHtml`), jadi boleh dirender dengan `v-html`. Tidak ada `v-html` untuk field lain.
- `/e-learning/{id}`, `/download`, `/login` milik Fase 6. Tautannya tetap ada di Fase 5.
- Bahasa UI: Indonesia. Warna lama dipertahankan: biru `#004fb3`, oranye `#ffa600`, teks `#181818`.

**`FE`** = `cd frontend && pnpm`. **`TEST`** = `docker/test.sh vendor/bin/pest`.

## Review Focus

1. **URL lama** → 200 dan `<title>` sesuai konten; slug salah → 301 ke slug kanonik; ID salah → 404 (bukan 500).
2. **Purge**: token salah/kosong → 401, purge tidak jalan. Listener Laravel tidak membuat penyimpanan di Filament gagal walaupun Nuxt mati.
3. **XSS**: tidak ada `v-html` selain field HTML yang sudah dibersihkan API.
4. **Meta sosial**: detail berita punya `og:title`, `og:image` absolut, dan `og:type=article`.

---

### Task 1: Scaffold `frontend/`
Nuxt 4, Tailwind 4, font Ubuntu self-host, aset gambar lama dari `master:public/images`, `runtimeConfig`, `useApi`, util tanggal/slug (Vitest).
### Task 2: Layout
Navbar (dropdown Tentang Sekolah / Publikasi, menu mobile), footer, `PageHeader`, halaman error 404/500, JSON-LD organisasi.
### Task 3: Beranda
Banner, informasi, berita, prestasi, ekstrakurikuler, video profil, program keahlian (tab), statistik siswa dan pegawai, CTA saran.
### Task 4: Profil sekolah
`sambutan`, `sejarah`, `akreditasi` (statis), `visi-misi`, `lambang-lagu` (statis), `jam-kalender` (statis), `sarana`, `prestasi`, `struktur`, `tata-tertib`, `tenaga-pendidik`, `tenaga-administrasi` (cari + paginasi lewat query string).
### Task 5: Publikasi
`informasi-sekolah` (+detail), `berita-sekolah` (+detail, `NewsArticle`), `agenda-sekolah`, `galeri-video` (+detail), `program-keahlian` (+detail), `e-learning` (daftar mapel per kategori), `saran` (form + Turnstile).
### Task 6: Cache & purge
`routeRules` SWR 60, `POST /api/_purge`, listener Laravel + pemicu `User` (Pest).
### Task 7: Sitemap & robots
### Task 8: Playwright terhadap mock API
Mock API (`frontend/tests/mock-api`) dengan fixture sesuai kontrak `docs/api/openapi.json`. Setiap URL lama → 200 + `<title>`; slug salah → 301; ID salah → 404; meta OG berita; form saran.
### Task 9: Typecheck, build, Lighthouse SEO, catat status di rencana induk

Semua task selesai 2026-12-11. Lint ESLint tidak dipasang (cukup `nuxt typecheck` strict); bisa ditambah di Fase 7 bersama CI.
