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

## Catatan

- `v-html` hanya ada di `ProseHtml.vue`; isinya HTML yang sudah dibersihkan API.
- Halaman `/login`, `/e-learning/{id}`, `/download` dibuat di Fase 6. Sampai saat itu tautannya menampilkan 404.
- Peringatan `pnpm audit` (`tar`, `minimatch`) berasal dari dependensi build nitropack, tidak ikut di `.output`.
