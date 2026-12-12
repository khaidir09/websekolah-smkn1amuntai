# Fase 4 — API Publik Read-only `/api/v1` — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Semua data yang dibaca halaman publik lama (`master`: `HomeController`, controller halaman publik, komponen Livewire `Berita`/`Informations`/`Achievements`/`TeacherData`/`TenagaAdministrasi`, `API\LocationController`, `SaranController@store`) tersedia sebagai API JSON read-only di `/api/v1`, siap dipakai Nuxt di Fase 5.

**Architecture:** Branch `feat/fase-4-api-publik` (worktree `../smkn1amuntai-fase4`, bercabang dari `feat/fase-3-panel`).
- Controller tipis di `app/Http/Controllers/Api/Public`, keluaran lewat API Resource di `app/Http/Resources/Public`. List memakai pagination Laravel (`{data, links, meta}`) dengan `?per_page=` (dibatasi 1–50).
- Path file dikirim sebagai URL absolut disk `public` (`*_url`), bukan path mentah.
- HTML dibersihkan **saat output** dengan profil purifier `rich` (`App\Support\PublicHtml`). Konten lama di DB belum pernah lewat cast `PurifiedHtml`, jadi API tidak boleh mempercayainya. Tidak perlu command sekali jalan.
- `home` memakai `latest()->limit()` per bagian, ditambah satu query agregat pegawai (peran × `status_pegawai`) yang di-cache 10 menit.
- `POST /suggestions`: throttle `suggestions` (3/menit dan 20/hari per IP) + Cloudflare Turnstile (`services.turnstile.secret`; kalau secret kosong, pemeriksaan dilewati, sehingga dev lokal tetap jalan; di produksi wajib diisi).
- Spesifikasi OpenAPI diekspor Scramble ke `docs/api/openapi.json` dan di-commit.

**Tech Stack:** Laravel 13, Scramble 0.13, mews/purifier, Pest 4, MariaDB 12.3.

## Global Constraints

- Skema DB tidak berubah, tanpa migrasi baru.
- Guru dan TAS ditentukan dari peran spatie (`guru`, `tas`), bukan `users.status`.
- **Data pribadi pegawai tidak dipublikasikan.** Halaman lama menampilkan `address` dan `phone_number` guru/TAS. API hanya mengirim `name`, `nip`, `status_pegawai`, `avatar_url` (UU PDP No. 27/2022). Keputusan ini bisa dibuka lagi oleh pengguna.
- Halaman statis lama (`akreditasi`, `lambang`, `kalender`) tidak punya data DB, jadi tidak dibuatkan endpoint. Isinya dipindah ke Nuxt di Fase 5.
- Detail berita/informasi/program keahlian/video memakai `{id}`. Slug ikut dikirim; Nuxt mengarahkan (301) ke slug kanonik di Fase 5. ID bukan angka atau tidak ada → 404 JSON.

**`TEST`** = `docker/test.sh vendor/bin/pest`.

## Review Focus

1. **Field pribadi user bocor** (`email`, `phone_number`, `address`, `nik`, data orang tua) di `teachers`, `staff`, `competencies/{id}`, `pages/struktur`. Diuji dengan `assertJsonMissingPath` / daftar key persis.
2. **HTML lama berisi `<script>` / `onerror=`** dikirim apa adanya. Diuji dengan menulis HTML berbahaya langsung lewat query builder (melewati cast).
3. **Konten soft-deleted** muncul di list atau detail → harus tidak muncul / 404.
4. **Spam saran**: request ke-4 dalam semenit → 429; token Turnstile salah → 422; field `id`/`deleted_at` tidak bisa diisi.
5. **`home` ≤ 8 query** dan statistik pegawai sesuai peran.

---

### Task 1: Fondasi
- [x] `PublicHtml::clean()`, `PublicFile::url()`, trait `PaginatesRequests` (`per_page` 1–50).
- [x] Route group publik di `routes/api.php`.

### Task 2: Editorial — `news`, `news/{id}`, `informations`, `informations/{id}`
List: `id, title, slug, excerpt (plain text 160), photo_url/document_url, created_at`. Detail: ditambah `description` (bersih), `link_facebook`.

### Task 3: Konten list — `agendas`, `achievements`, `facilities`, `videos`, `videos/{id}`, `courses`, `extracurriculars`
### Task 4: Program keahlian — `competencies`, `competencies/{id}` (galeri + guru produktif: nama & avatar saja)
### Task 5: Pegawai — `teachers`, `staff` (`?search=`, 10/halaman, urut nama)
### Task 6: Halaman — `pages/sambutan`, `pages/sejarah`, `pages/visi-misi`, `pages/tata-tertib`, `pages/struktur`
### Task 7: `home` (≤ 8 query, statistik pegawai ber-cache)
### Task 8: Wilayah — `regions/provinces`, `regions/provinces/{id}/regencies`, `regions/regencies/{id}/districts`
Tabel tanpa PK: `DISTINCT id, name`, urut nama, parameter divalidasi sebagai digit.
### Task 9: `POST suggestions` (throttle + Turnstile)
### Task 10: Ekspor OpenAPI, Pint, `composer audit`, catat status di rencana induk
