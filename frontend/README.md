# Portal publik SMK Negeri 1 Amuntai (Nuxt 4)

SSR untuk semua URL publik lama. Data diambil dari API Laravel `/api/v1` (lihat `../docs/api/openapi.json`).

## Perintah

```bash
pnpm install
cp .env.example .env            # isi NUXT_API_BASE dll.
pnpm dev                        # http://localhost:3000
pnpm mock-api                   # API tiruan di :8787 kalau Laravel tidak jalan
pnpm test                       # Vitest (util)
pnpm build && pnpm test:e2e     # Playwright di Docker terhadap build + mock API
pnpm typecheck
```

## Cache

- Halaman publik memakai `routeRules` `swr: 60` (cache Nitro di memori, LRU 1000 entri).
- Laravel memanggil `POST /api/_purge` dengan header `X-Purge-Token` setiap kali konten atau akun
  pegawai berubah (`FRONTEND_PURGE_URL`/`FRONTEND_PURGE_TOKEN` di Laravel = `NUXT_PURGE_TOKEN` di sini).
  Satu proses Node saja; kalau nanti dijalankan beberapa instance, ganti storage `cache` ke Redis.

## Area akun (Fase 6)

- Halaman `/login`, `/lupa-password`, `/reset-password`, `/verifikasi-email`, `/siswa/**`, `/TAS/**`,
  `/e-learning/:id`, `/download` dirender hanya di browser (`ssr: false`), dengan header `Cache-Control: no-store`
  dan `X-Robots-Tag: noindex`. Jangan memakai pola `/e-learning/*` di `routeRules`, karena pola itu juga cocok dengan `/e-learning`.
- `useAuth()` memanggil API langsung dari browser dengan cookie sesi Sanctum dan header `X-XSRF-TOKEN`.
  Syaratnya: frontend dan API berada di domain induk yang sama (`SESSION_DOMAIN=.smkn1amuntai.sch.id`,
  `SANCTUM_STATEFUL_DOMAINS=www.smkn1amuntai.sch.id`, `CORS_ALLOWED_ORIGINS=https://www.smkn1amuntai.sch.id`).
- Navbar hanya memanggil `/me` kalau ada cookie penanda `smkn1_session_hint` (bukan rahasia).
- Guru, wali kelas, admin, dan OSIS diarahkan ke panel Filament (`NUXT_PUBLIC_BACKEND_URL` + `/guru` atau `/admin`).
- Mock API (`tests/mock-api/account.mjs`) meniru cookie sesi dan CSRF Sanctum. Akun uji: `siswa@`, `baru@` (belum terverifikasi),
  `tas@`, `guru@example.test`, semuanya dengan password `password`.

## Catatan

- `v-html` hanya ada di `ProseHtml.vue`; isinya HTML yang sudah dibersihkan API.
- Peringatan `pnpm audit` (`tar`, `minimatch`) berasal dari dependensi build nitropack, tidak ikut di `.output`.
