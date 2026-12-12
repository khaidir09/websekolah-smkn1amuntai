# Modernisasi Tech Stack SMKN 1 Amuntai — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Memisahkan aplikasi dari monolit Laravel 8 / Blade / Bootstrap+jQuery+Vue 2 menjadi backend Laravel modern (API + panel Filament) dan frontend Nuxt (portal publik + akun siswa/TAS), setelah lebih dulu menambal celah keamanan yang sedang aktif di produksi.

**Architecture:** Dua aplikasi dalam satu repo.
- **`/` (Laravel):** API JSON `/api/v1/*` (Sanctum, cookie SPA), panel Filament `/admin` (admin + OSIS) dan `/guru` (guru/wali kelas), peran lewat spatie/laravel-permission + Policies.
- **`frontend/` (Nuxt 4, SSR):** semua URL publik dengan pola lama, dan area akun `/siswa/*` dan `/TAS/*` yang memanggil API.

Keduanya berada di bawah satu domain induk sekolah agar cookie Sanctum bisa dibagi. Skema database tetap.

**Tech Stack (target):**
- Backend: PHP 8.3+, Laravel 13, Sanctum, Fortify (mode headless), spatie/laravel-permission, Filament 5, Scramble (OpenAPI), Pest, Sentry Laravel 4.
- Frontend: Nuxt 4 (Vue 3, TypeScript), Tailwind CSS 4, `nuxt-auth-sanctum`, `@nuxtjs/sitemap`, Vitest, Playwright, `@sentry/nuxt`.

*Versi berasal dari laporan Antigravity (Des 2026). Kunci ulang versinya saat tiap fase dimulai.*

**Spec:** Keputusan pengguna (2026-12-10): **Opsi C**, ditambah laporan opsi Antigravity yang ringkasannya ada di bawah. Nuxt dipilih, bukan Next.js, karena proyek ini sudah memakai Vue dan template Vue paling dekat dengan Blade. Kalau mau Next.js, Fase 5–6 cukup diganti ke padanan React-nya.

## Opsi yang Dipertimbangkan

| Opsi | Stack | Effort (1 dev) | Hosting | SEO | Catatan |
|---|---|---|---|---|---|
| A | Laravel 13 + Livewire 4 + Filament 5 + Tailwind 4 + Vite | M, 5–7 minggu | Shared hosting / VPS 1 GB | Sangat baik (SSR Blade) | Sekitar 60% kode domain tetap dipakai. SDM sekolah cukup paham PHP. |
| B | Laravel 13 + Inertia 3 + Vue 3/React | L, 9–13 minggu | VPS 2 GB jika pakai SSR | Sedang, jadi baik kalau ada daemon Node SSR | 149 view harus ditulis ulang |
| **C (dipilih)** | Laravel API (Sanctum) + Nuxt 4/Next 16 + Filament | L–XL, 12–16 minggu | 2 layanan / VPS 2–4 GB | Sangat baik | Berlebihan untuk app ±5.000 LOC |
| D | Rewrite Next.js 16 + Payload/Drizzle | XL, 16–22 minggu | VPS Node + object storage | Sangat baik | Risiko migrasi data dan hash password paling tinggi |

Pengguna memilih **C**. Risiko yang dicatat Antigravity untuk opsi ini, dan jawaban rencana ini:
- *Dua aplikasi dan dua pipeline deploy* → satu repo, satu workflow CI dengan dua job (Fase 7).
- *Auth lintas domain* → API dan frontend di bawah domain induk yang sama, memakai cookie SPA Sanctum, bukan token (Fase 2).
- *Konten basi karena cache SSR* → `routeRules` SWR yang pendek, ditambah webhook purge saat Filament menyimpan konten (Fase 5).
- *Pemelihara harus paham PHP dan JS* → panel admin dan guru tetap di PHP (Filament). Nuxt hanya memegang tampilan publik dan akun siswa/TAS.

## Global Constraints

- Pola URL publik tidak boleh berubah: `/berita-sekolah/{id}/{slug}`, `/informasi-sekolah/{id}/{slug}`, `/program-keahlian/{id}/{slug}`, `/galeri-video/{id}/{slug}`, dan semua URL profil di `routes/web.php:75-98`.
- Data produksi (tabel `users` dan semua tabel konten) serta file di `storage/app/public/assets/*` harus utuh. Akun lama tetap bisa login dengan password lama.
- Hosting target: satu VPS (≥ 2 GB RAM). Nginx → PHP-FPM untuk `api.<domain>` dan `admin.<domain>` (Laravel + Filament), dan Node (systemd) untuk `www.<domain>` (Nuxt SSR). Ketiganya di bawah domain induk sekolah yang sama. `<domain>` = `smkn1amuntai.sch.id` (dikonfirmasi pengguna 2026-12-10).
- Kontrak API: semua endpoint di bawah `/api/v1`, respons lewat Laravel API Resources, list memakai pagination `{data, links, meta}`, error validasi memakai format bawaan Laravel 422. Kontrak didokumentasikan oleh Scramble di `/docs/api`.
- Auth frontend: cookie SPA Sanctum (`SANCTUM_STATEFUL_DOMAINS=www.<domain>`, `SESSION_DOMAIN=.<domain>`), bukan token di localStorage.
- Nama peran yang ada sekarang: `users.is_admin` (bool), `users.status` ∈ {`Siswa`, `Guru`, `TAS`, `OSIS`}. Wali kelas adalah guru yang `class_rooms_id`-nya menunjuk ke kelas yang dibinanya (`User::classroom()` belongsTo `class_rooms_id`).
- Bahasa UI: Indonesia.

## Review Focus

1. **Siswa/guru/TAS mengirim field terlarang saat update profil sendiri** (`status`, `class_rooms_id`, `is_admin`, `email_verified_at`). Field ini harus diabaikan. Diuji di Task 3.
2. **Pengunjung anonim membuka URL panel** (`/admin/*`, `/guru/*`, `/TAS/*`, `/siswa/*`). Harus diarahkan ke `/login`, bukan dapat 200 atau 500. Diuji di Task 2. Di stack baru, test yang sama ditulis ulang untuk `/api/v1/me/*` (harus 401) dan middleware Nuxt (harus redirect ke `/login`) di Fase 6.
3. **Guru membuka atau mengubah data milik guru atau kelas lain** lewat ID di URL. Harus dapat 403 atau 404. Diuji di Task 4.
4. **Parameter `{redirect}` di route foto profil/akun diisi nama route sembarang.** Harus 404, bukan redirect ke route itu. Diuji di Task 3.
5. **Upload file non-gambar (`.php`, `.svg`, >2 MB) ke galeri atau foto profil.** Harus ditolak validasi. Diuji di Task 5.

---

## Peta Fase

Fase 0 ditulis rinci di bawah karena bisa dikerjakan langsung, tidak bergantung pada pilihan stack, dan menutup celah yang aktif di produksi. Fase 1–7 masing-masing akan punya rencana rinci sendiri setelah fase sebelumnya selesai.

Selama Fase 1–5, aplikasi Blade lama tetap melayani pengguna. Peralihan dilakukan sekali di Fase 7, sehingga tidak ada masa ketika dua versi UI hidup bersamaan di produksi.

| Fase | Isi | Deliverable yang bisa diverifikasi |
|---|---|---|
| **0** | Lingkungan test, baseline skema, hotfix keamanan di Laravel 8 | Task 1–6 di bawah; semua test hijau; bisa di-deploy ke produksi lama |
| 1 ✅ | Backend Laravel 13 dari skeleton baru: porting model, migrasi, dan seeder; hapus `laravel/ui`, `breeze`, `doctrine/dbal`, `fideloper/proxy`, `fruitcake/laravel-cors`, `facade/ignition`, `fzaninotto/faker`, `yajra/datatables`; Sentry 4; perbaiki FK wilayah di `User` (`origin_provinces_id` dkk.); pasang Sanctum dan Scramble | `composer audit` bersih; test Fase 0 yang masih relevan (factory, slug, upload) hijau; `/docs/api` terbuka |
| 2 ✅ | Auth & peran: Fortify headless (login, reset password sebagai aktivasi akun, verifikasi email sebagai endpoint JSON; tanpa registrasi mandiri, keputusan 2026-12-11), cookie SPA Sanctum, spatie/laravel-permission dengan peran `admin`, `osis`, `guru`, `wali_kelas`, `tas`, `siswa`, command `roles:migrate-legacy` dari `is_admin`/`status`, Policies untuk tiap model | Jumlah akun per peran di salinan DB produksi = distribusi lama; `AuthorizationMatrixTest` hijau; akun lama bisa login lewat `POST /api/v1/auth/login` dengan password lama |
| 3 ✅ | Panel Filament `/admin` (semua Resource + Settings page untuk konten tunggal; OSIS hanya Berita & Informasi) dan `/guru` (e-learning milik sendiri, siswa kelas binaan); RichEditor + purifier; upload dengan validasi MIME/ukuran; hook `saved`/`deleted` memanggil `ContentChanged` event | Test Filament CRUD + otorisasi per peran; skenario Task 3–5 Fase 0 lulus di panel baru |
| 4 ✅ | API publik read-only `/api/v1`: `home`, `news`, `informations`, `agendas`, `achievements`, `competencies`, `facilities`, `videos`, `teachers`, `staff`, `pages/{sambutan,sejarah,visi-misi,tata-tertib,lambang,kalender,struktur,akreditasi}`, `regions/*`; `POST /api/v1/suggestions` dengan rate limit + Turnstile; query `HomeController` diganti `latest()->limit()` + satu query agregat ber-cache | Contract test per endpoint (struktur JSON + 404 untuk ID/slug salah); `home` ≤ 8 query; spesifikasi OpenAPI dari Scramble di-commit |
| 5 ✅ | `frontend/` Nuxt 4 portal publik: semua URL publik lama di-port 1:1, `useSeoMeta` per halaman (title, description, OG image, canonical), JSON-LD `EducationalOrganization`/`NewsArticle`, sitemap, `routeRules` SWR 60 detik + endpoint `/api/_purge` yang dipanggil listener `ContentChanged` | Playwright: setiap URL di daftar lama → 200 dan `<title>` sesuai konten; Lighthouse SEO ≥ 95; preview WhatsApp/Facebook menampilkan judul dan gambar berita; konten baru tampil ≤ 60 detik setelah disimpan di Filament |
| 6 ✅ | Area akun Nuxt: `/login`, `/reset-password`, `/verifikasi-email`, `/siswa/{dashboard,akun-saya,informasi-pribadi,foto-profil}`, `/TAS/{akun-saya,foto-profil}`, `/e-learning/{id}`, `/download`; API `/api/v1/me`, `/me/profile`, `/me/personal-info`, `/me/avatar` dengan whitelist field dari Task 3 Fase 0; dropdown wilayah bertingkat | API: 401 untuk tamu, field terlarang diabaikan (test Task 3 di-port); Playwright: siswa menyimpan informasi pribadi di viewport 375 px |
| 7 🟡 | Deploy & peralihan: VPS (Nginx + PHP-FPM + Node/systemd), CI GitHub Actions dengan job `backend` (Pint, Larastan, Pest) dan `frontend` (lint, Vitest, build, Playwright), backup terjadwal, security headers, dokumentasi serah terima, dry-run di staging dengan snapshot produksi; peralihan = deploy branch backend baru menggantikan `master` (view Blade dan route lama sudah tidak ada di branch baru sejak Fase 1), migrasi `2026_12_11_*` dan `2026_12_12_*` dijalankan dengan `--path` | CI hijau; dry-run tanpa error; checklist pasca-peralihan: login 5 peran, publikasi 1 berita, sitemap, SSL, Sentry di kedua aplikasi |

Pengganti paket: `yajra/datatables` → Filament Tables; `azishapidin/indoregion` → tanpa paket: tabel `provinces`/`regencies`/`districts` dan ID BPS yang ada tetap dipakai, data seed disimpan di `database/data/regions/` (keputusan Fase 1); CKEditor CDN → Filament RichEditor + purifier; Livewire 2 + Bootstrap + jQuery + Vue 2 → Nuxt 4 + Tailwind 4; Mix → dihapus; PHPUnit 9 → Pest.

---

## Fase 0 — Hotfix Keamanan & Baseline (Laravel 8)

**Prasyarat dari pengguna:** dump **skema saja** dari DB produksi, misalnya `mysqldump --no-data --routines smkn1amuntai > schema.sql`. Repo hanya berisi 13 migrasi (wilayah + ALTER `users` + `class_rooms`). Tabel inti seperti `users`, `news`, `informations`, `elearnings` dan lainnya tidak punya migrasi. Tanpa dump ini, test tidak bisa membuat database.

### Task 1: Lingkungan test (PHP 8.1 + MySQL 8) dan baseline skema

**Files:**
- Create: `docker-compose.test.yml` (service `app` image `php:8.1-cli` + ekstensi `pdo_mysql`, `gd`, `zip`; service `db` image `mysql:8.0`, database `smkn1_test`)
- Create: `database/schema/mysql-schema.dump` (dari dump produksi; hapus baris `migrations` lalu isi ulang dengan nama ke-13 migrasi yang ada agar `migrate` tidak menjalankannya lagi)
- Modify: `phpunit.xml` (`DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_DATABASE=smkn1_test`)
- Modify: `database/factories/UserFactory.php` (tambah default `status => 'Siswa'`, `is_admin => false`, dan state `admin()`, `osis()`, `guru(?int $classRoomId = null)`, `tas()`, `siswa(?int $classRoomId = null)`)
- Modify: `tests/TestCase.php` (pakai `RefreshDatabase` di test yang butuh DB)

**Interfaces:**
- Produces: perintah test `docker/test.sh php artisan test`, disebut **`TEST`** di task berikutnya. Juga state factory `User::factory()->admin()|osis()|guru($kelasId)|tas()|siswa($kelasId)`.

- [ ] **Step 1:** Jalankan `docker compose -f docker-compose.test.yml run --rm app composer install`. Expected: `vendor/` terpasang tanpa error platform. (Diganti: `docker/test.sh composer install`; lihat ruling Task 1 di ledger.)
- [ ] **Step 2:** Jalankan **`TEST`**. Expected: 5 test Auth bawaan Breeze dan 2 `ExampleTest` jalan. Catat yang gagal sebagai baseline di pesan commit. Jangan diperbaiki di task ini kecuali gagalnya karena skema.
- [ ] **Step 3:** Tambah `tests/Feature/Security/FactorySmokeTest.php` dengan `test_role_states_persist`: buat satu user per state, lalu assert `status` = `'Guru'`/`'TAS'`/`'OSIS'`/`'Siswa'`, `is_admin` = true hanya untuk `admin()`, dan `guru($k)->class_rooms_id === $k`. Jalankan **`TEST`**, expected PASS.
- [ ] **Step 4:** Commit: `test: add MySQL test environment, schema baseline, role factory states`

### Task 2: Kunci akses route panel

**Files:**
- Modify: `routes/web.php:110` dan `:127` → `middleware(['auth', 'ensureUserRole:admin'])`
- Modify: `routes/web.php:171-172` → pindahkan kedua `Route::resource` ke dalam grup `/guru` di `:174`. **Nama route dan URI tetap sama** (`elearning.*`, `siswa-kelas.*`, `/guru/elearning`, `/guru/siswa-kelas`). Caranya: daftarkan resource tanpa prefix ganda, misalnya `Route::resource('elearning', …)` di dalam grup ber-prefix `guru`.
- Modify: `routes/web.php:174,181,188` → tambahkan `auth` di depan middleware peran
- Modify: `app/Http/Middleware/EnsureUserRole.php:20` → jika `$user === null`, `abort(403)` (lapis kedua; normalnya `auth` sudah me-redirect)
- Test: `tests/Feature/Security/RouteAccessTest.php`

**Interfaces:**
- Consumes: **`TEST`**, factory states (Task 1)

- [ ] **Step 1: Tulis test yang gagal.** Buat `test_guest_is_redirected_to_login` dengan data provider berisi URI `/admin`, `/admin/berita`, `/admin/user`, `/admin/sarana`, `/guru/elearning`, `/guru/siswa-kelas`, `/guru/akun-saya`, `/TAS/akun-saya`, `/siswa/dashboard`. Assert `assertRedirect('/login')`. Buat juga `test_siswa_gets_403_on_admin_and_guru`: siswa terverifikasi membuka `/admin/user` dan `/guru/elearning`, lalu assert 403 atau redirect ke `/`, sesuai perilaku middleware status yang ada (`EnsureGuruStatus` me-redirect ke `/`, jadi assert `assertRedirect('/')` untuk `/guru/*`).
- [ ] **Step 2:** Jalankan **`TEST` --filter RouteAccessTest**. Expected: FAIL. `/guru/elearning` mengembalikan 200 dan `/admin/user` mengembalikan 500.
- [ ] **Step 3:** Ubah route dan middleware sesuai daftar Files.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS. Jalankan juga `php artisan route:list --name=elearning`: nama dan URI tidak berubah.
- [ ] **Step 5:** Commit: `fix(security): require auth on admin, guru, TAS, siswa route groups`

### Task 3: Hentikan mass-assignment pada update profil sendiri

Enam controller (`{Guru,Siswa,TAS}/DashboardAkunSayaController@update`, `{Guru,Siswa,TAS}/DashboardFotoProfilController@update`, ditambah `Siswa/DashboardInformasiPribadiController@update`) memanggil `Auth::user()->update($request->all())`. Akibatnya siswa bisa mengirim `status=OSIS` lalu masuk `/admin/berita`, dan guru bisa mengubah `class_rooms_id` sendiri untuk membuka data kelas lain. `$fillable` di `User` **tidak** diubah, karena admin (`DashboardUserController:77`) dan registrasi memang butuh field itu.

**Files:**
- Create: `app/Http/Requests/Profile/UpdateOwnAccountRequest.php`, `UpdateOwnPhotoRequest.php`, `UpdateStudentPersonalInfoRequest.php`
- Modify: ketujuh method `update` di atas → `$item->update($request->validated())`. Password di-hash hanya jika diisi.
- Modify: route `POST …/{redirect}` → tambahkan `->where('redirect', '<regex nama route yang sah>')`. Nama yang sah adalah route GET halaman asal: `dashboard-akun-saya`, `dashboard-foto-profil`, `tas-akun-saya`, `tas-foto-profil`, `siswa-akun-saya`, `siswa-informasi-pribadi`, `siswa-foto-profil`. Cocokkan dengan nilai yang benar-benar dikirim view; cek dengan `grep -rn "akun-saya-update\|foto-profil-update\|informasi-pribadi-update" resources/views`.
- Test: `tests/Feature/Security/SelfProfileUpdateTest.php`

**Interfaces:**
- Produces: `UpdateOwnAccountRequest::rules(): array`, `UpdateOwnPhotoRequest::rules(): array`, `UpdateStudentPersonalInfoRequest::rules(): array`. Whitelist field = nama `<input>` di view masing-masing (`pages/{guru,siswa,tas}/akun-saya.blade.php`, `foto-profil.blade.php`, `pages/siswa/informasi-pribadi.blade.php`), **dikurangi** `status`, `is_admin`, `class_rooms_id`, `email_verified_at`, `remember_token`. Aturan yang ditetapkan: `nisn` `digits:10`; `nik`, `father_nik`, `mother_nik` `nullable|digits:16`; `password` `nullable|min:8|confirmed` jika form punya konfirmasi (kalau tidak ada, cukup `nullable|min:8`); `photo` `required|image|mimes:jpg,jpeg,png,webp|max:2048`.

- [ ] **Step 1: Tulis test yang gagal**:
  - `test_siswa_cannot_escalate_status_via_personal_info`: siswa POST `route('siswa-informasi-pribadi-update', 'siswa-informasi-pribadi')` dengan `status=OSIS`, `class_rooms_id=999`, `religion=Islam`. Assert `fresh()->status === 'Siswa'`, `class_rooms_id` tidak berubah, `religion === 'Islam'`.
  - `test_siswa_cannot_escalate_via_akun_saya` dan `test_tas_cannot_escalate_via_akun_saya`: kirim `status=OSIS` ke route update masing-masing, lalu assert status tidak berubah.
  - `test_guru_cannot_change_own_class_room`: guru dengan `class_rooms_id=$k1` mengirim `class_rooms_id=$k2`, lalu assert tetap `$k1`.
  - `test_photo_update_rejects_redirect_to_arbitrary_route`: POST ke `/siswa/foto-profil/admin-dashboard`, lalu assert 404.
  - `test_osis_escalated_siswa_cannot_open_admin_berita`: jalankan skenario eskalasi, lalu GET `/admin/berita` → 403.
- [ ] **Step 2:** Jalankan **`TEST` --filter SelfProfileUpdateTest**. Expected: FAIL pada assertion status dan kelas.
- [ ] **Step 3:** Implementasikan tiga FormRequest, ubah tujuh method, dan tambahkan constraint `{redirect}`.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: semua PASS, termasuk Task 2.
- [ ] **Step 5:** Commit: `fix(security): whitelist self-editable profile fields, constrain redirect param`

### Task 4: Kepemilikan e-learning dan batas kelas wali kelas

**Files:**
- Modify: `app/Http/Controllers/Guru/DashboardElearningController.php`. `edit`/`update`/`destroy` memakai `Elearning::where('users_id', Auth::id())->findOrFail($id)`. `update` memakai `$request->only(['judul_materi','courses_id','class','competencies_id'])` ditambah `document` jika ada file baru (validasi `file|mimes:pdf,doc,docx,ppt,pptx|max:10240`). `destroy` menghapus record dan file `document` dari disk `public`. Perbaiki juga `editColumn('created_at')`: tampilkan `$item->created_at->format('d-m-Y')`, bukan `date('d-m-Y')`.
- Modify: `app/Http/Controllers/Guru/DashboardSiswaController.php`. `show`/`edit` memakai `User::where('status','Siswa')->where('class_rooms_id', Auth::user()->class_rooms_id)->findOrFail($id)`. Guru tanpa `class_rooms_id` → `abort(403)`. Daftarkan resource ini dengan `->only(['index','show','edit'])`, karena method lain tidak ada di controller. Jika view `edit` mem-POST ke `update`, tambahkan `'update'` ke `only` dan implementasikan dengan whitelist dari `UpdateStudentPersonalInfoRequest` (Task 3).
- Test: `tests/Feature/Security/GuruScopeTest.php`

**Interfaces:**
- Consumes: `UpdateStudentPersonalInfoRequest` (Task 3), factory `guru($k)`, `siswa($k)` (Task 1)

- [ ] **Step 1: Tulis test yang gagal**: `test_guru_cannot_edit_other_guru_elearning` (GET edit → 404, PUT update → 404, record tidak berubah); `test_guru_can_delete_own_elearning` (DELETE → redirect, record hilang, `Storage::disk('public')->assertMissing($path)`); `test_wali_kelas_cannot_view_student_of_other_class` (`siswa($k2)` dibuka oleh `guru($k1)` → 404); `test_wali_kelas_can_view_own_student` → 200.
- [ ] **Step 2:** Jalankan **`TEST` --filter GuruScopeTest**. Expected: FAIL.
- [ ] **Step 3:** Implementasikan perubahan sesuai daftar Files.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Commit: `fix(security): scope guru e-learning and class students to owner`

### Task 5: Hapus galeri lewat DELETE dan validasi upload

**Files:**
- Modify: `routes/web.php:153,167` → `Route::delete('sarana/gallery/{id}', …)` dan `Route::delete('kompetensi/gallery/{id}', …)` dengan nama route yang sama (`dashboard-sarana-gallery-delete`, `dashboard-kompetensi-gallery-delete`)
- Modify: view pemanggilnya (`grep -rn "gallery-delete" resources/views`): ganti `<a href>` dengan `<form method="POST">@csrf @method('DELETE')` plus `onsubmit="return confirm('Hapus gambar?')"`
- Modify: `Admin/DashboardSaranaController@uploadGallery`, `@deleteGallery`, `Admin/DashboardKompetensiController@uploadGambar`, `@deleteGambar`. Upload divalidasi `required|image|mimes:jpg,jpeg,png,webp|max:2048`. Delete juga menghapus file fisik dari disk `public`.
- Test: `tests/Feature/Security/GalleryTest.php`

- [ ] **Step 1: Tulis test yang gagal**: `test_gallery_delete_via_get_is_not_allowed` (GET `/admin/sarana/gallery/delete/1` → 404/405); `test_admin_deletes_gallery_image_via_delete` (record dan file hilang); `test_gallery_upload_rejects_php_and_svg` (`UploadedFile::fake()->create('x.php')` dan `create('x.svg', 10, 'image/svg+xml')` → `assertSessionHasErrors`, tidak ada record baru); `test_gallery_upload_rejects_over_2mb`.
- [ ] **Step 2:** Jalankan **`TEST` --filter GalleryTest**. Expected: FAIL.
- [ ] **Step 3:** Implementasikan perubahan sesuai daftar Files.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Commit: `fix(security): delete gallery images via DELETE, validate uploads`

### Task 6: Bersihkan auth ganda dan bug slug berita

**Files:**
- Modify: `routes/web.php:198` → hapus `Auth::routes(['verify' => true]);`
- Modify: `app/Http/Controllers/Admin/DashboardBeritaController.php:131` → `Str::slug($request->title)`
- Test: `tests/Feature/Security/AuthRoutesTest.php`, `tests/Feature/Admin/BeritaSlugTest.php`

- [ ] **Step 1: Tulis test yang gagal**: `test_no_route_points_to_missing_controller`: iterasi `Route::getRoutes()`, untuk setiap action `Controller@method`, assert `class_exists` dan `method_exists`. `test_berita_update_slug_follows_title`: admin update berita dengan `title='Juara LKS 2026'`, lalu assert `slug === 'juara-lks-2026'`.
- [ ] **Step 2:** Jalankan **`TEST`**. Expected: FAIL. Test pertama menyebut `Auth\LoginController` dan kawan-kawan, test kedua slug-nya kosong.
- [ ] **Step 3:** Terapkan dua perubahan di atas. Cek bahwa `verification.notice`, `password.request`, `login`, `logout` masih ada dan berasal dari `routes/auth.php`.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: semua test Fase 0 PASS.
- [ ] **Step 5:** Commit: `fix: remove duplicate laravel/ui auth routes, fix berita slug source`

**Selesai Fase 0:** deploy ke produksi lama. Lalu tulis plan rinci Fase 1. Skenario di `tests/Feature/Security/*` menjadi daftar kasus yang wajib di-port ke panel Filament (Fase 3) dan API `/me` (Fase 6).

---

## Status Fase 7 (bagian repo selesai 2026-12-11; peralihan menunggu)

Rincian ada di `2026-12-11-fase-7-deploy.md`, branch `feat/fase-7-deploy`. Sebagian pekerjaan (artefak deploy dan CI) didelegasikan ke Antigravity lalu direview. Hasil: Pest 323, Larastan level 5 dengan 0 error, dan Pint bersih.

Tindak lanjut fase sebelumnya yang sudah ditutup: TrustProxies (Fase 2/4), throttle forgot/reset password (Fase 2), email reset diantrekan (Fase 2), Nginx menolak `/storage/assets/{elearning,download}/` (Fase 6), dan cache `/_nuxt` + `gzip_static` + blokir `/api/_purge` (Fase 5). `AuthenticateSession` sudah aktif lewat middleware stateful Sanctum.

Masih terbuka, dan hampir semuanya butuh data atau akses dari pengguna: hasil `docs/deploy/pra-peralihan.sql` (hash, wali kelas, baris terhapus, video, tautan file), cost hash tiruan, uji file Office asli, dry-run staging, `@sentry/nuxt`, Lighthouse dengan data asli, dan optimasi gambar upload.

## Status Fase 6 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-6-area-akun.md`, branch `feat/fase-6-akun`. Hasil: Pest 311, Vitest 32, Playwright 67 lolos; `nuxt typecheck` dan Pint bersih; smoke test curl terhadap Laravel asli untuk alur cookie/CSRF Sanctum.

Keputusan pengguna (2026-12-11):
- **Informasi pribadi siswa hanya baca.** Tidak ada form edit dan tidak ada dropdown wilayah, karena data akan disinkron dari API sistem lain. Siswa/TAS hanya bisa mengubah email (wajib password saat ini, lalu verifikasi ulang), password, dan foto profil. Endpoint `regions/*` (Fase 4) belum dipakai frontend.
- Reset password yang berhasil sekaligus memverifikasi email (sudah ada di Fase 2). Area siswa, e-learning, dan download tetap mewajibkan email terverifikasi. `/siswa/akun-saya` dan `/TAS/akun-saya` tidak mewajibkannya, supaya email yang salah bisa diperbaiki.
- E-learning dan download terbuka untuk semua akun login yang terverifikasi, termasuk guru dan TAS.

Keputusan teknis:
- API akun: `GET/PUT /me/profile`, `POST /me/avatar`, `GET /me/personal-info` (siswa + terverifikasi), `GET /courses/{id}/elearnings`, `GET /downloads`, dan `GET /{elearnings,downloads}/{id}/file` (stream, hanya path di bawah `assets/`). Semua respons `/me/*` memakai `Cache-Control: no-store, private`.
- Tanpa `nuxt-auth-sanctum`. Halaman akun dirender hanya di klien, dan composable `useAuth()` menangani CSRF, login, logout, serta redirect ke login saat sesi habis.
- Guru/wali kelas/admin/OSIS yang login di `/login` diarahkan ke panel Filament (`/guru`, `/admin`). Sesi berlaku di panel karena cookie memakai domain induk.
- Dashboard siswa membaca wali kelas dari `class_rooms.users_id`, sama dengan halaman lama. Keputusan sumber kebenaran wali kelas (Fase 2/3) masih ditunggu.

Catatan untuk Fase 7:
- **File materi dan unduhan masih bisa diakses publik lewat `/storage/assets/elearning/*` dan `/storage/assets/download/*`** (URL lama dan nama file acak). Setelah peralihan, tolak dua path itu di Nginx (`location ^~ /storage/assets/elearning/ { return 404; }`, sama untuk `download`) supaya file hanya bisa diambil lewat endpoint API yang wajib login. Cek dulu apakah ada tautan lama ke file itu di konten berita/informasi.
- Env Nuxt baru: `NUXT_PUBLIC_BACKEND_URL` (mis. `https://api.smkn1amuntai.sch.id`). Env Laravel yang wajib benar: `SESSION_DOMAIN=.smkn1amuntai.sch.id`, `SANCTUM_STATEFUL_DOMAINS=www.smkn1amuntai.sch.id`, `CORS_ALLOWED_ORIGINS=https://www.smkn1amuntai.sch.id`, `FRONTEND_URL=https://www.smkn1amuntai.sch.id`, `SESSION_SECURE_COOKIE=true`.
- Uji login lintas subdomain di staging dengan HTTPS asli, termasuk cookie `XSRF-TOKEN` yang harus terbaca di `www`. Uji juga perpindahan sesi ke panel `/guru` dan `/admin`.
- Test Fase 5 `form saran mengirim data ke API` membaca entri terakhir log mock bersama, sehingga bisa gagal kalau dijalankan dengan `--repeat-each`. Untuk CI biasa aman.
- Throttle: `PUT /me/profile` 6/menit, `POST /me/avatar` 10/menit. Throttle `forgot-password`/`reset-password` masih menjadi catatan Fase 2.

## Status Fase 5 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-5-nuxt-portal.md`, branch `feat/fase-5-nuxt`. Aplikasi Nuxt 4.7 di `frontend/` (Tailwind 4, @nuxtjs/sitemap). Hasil: Vitest 10 lolos, Playwright 41 lolos (desktop + mobile, terhadap build produksi dan mock API), `nuxt typecheck` bersih, Pest 269 lolos. Lighthouse (mobile, server lokal): SEO 100 di beranda, detail berita, tenaga pendidik, dan saran; aksesibilitas 98–100; performa 82–84 tanpa kompresi HTTP.

Keputusan yang diambil di fase ini:
- Alamat dan nomor HP guru/TAS tidak dikirim API dan tidak ditampilkan (dikonfirmasi pengguna).
- Purge menghapus **seluruh** cache halaman Nitro, bukan per path. Situs kecil, jadi pemetaan tabel → path tidak sepadan dengan risikonya. Laravel memanggilnya lewat `defer()` sekali per request; kegagalan hanya dicatat di log.
- `User` memicu `ContentChanged('users')` dan `EmployeeStats::forget()` saat dibuat, dihapus, dipulihkan, atau saat kolom publiknya berubah (`User::PUBLIC_COLUMNS`). Event spatie diaktifkan (`permission.events_enabled`) agar perubahan peran juga memicunya.
- Daftar berita/informasi/prestasi/agenda memakai paginasi `?page=` (bisa dirayapi), bukan "muat lebih banyak" Livewire. Pencarian guru/TAS memakai `?search=`.
- Grafik doughnut Chart.js diganti bar CSS; carousel Owl/Bootstrap diganti scroll-snap. Tidak ada library UI.
- Embed YouTube selalu lewat `youtube-nocookie.com`, dan hanya URL `/embed/` https yang dirender.
- Gambar statis lama dikonversi ke WebP (kalender 2,6 MB → 400 KB). Gambar konten dari API belum dioptimasi (lihat Fase 7).

Catatan untuk fase berikutnya:
- Fase 6: halaman publik di-cache SWR, jadi status login di navbar harus dirender di sisi klien (`<ClientOnly>`). Halaman akun (`/login`, `/siswa/**`, `/TAS/**`, `/e-learning/*`, `/download`) wajib `swr: false` / `ssr: false` di `routeRules`. Ganti catch-all `[...slug].vue` kalau mengganggu.
- Fase 7: Nginx `gzip`/`brotli` untuk respons Node dan `gzip_static on` untuk `/_nuxt/` (build sudah membuat `.gz`/`.br`). Cache panjang (`immutable`) untuk `/_nuxt/*`. Env Nuxt: `NUXT_API_BASE` (internal), `NUXT_PUBLIC_API_BASE`, `NUXT_SITE_URL`, `NUXT_PURGE_TOKEN`, `NUXT_PUBLIC_TURNSTILE_SITE_KEY`; env Laravel: `FRONTEND_PURGE_URL` (alamat internal Node), `FRONTEND_PURGE_TOKEN`. Pastikan `/api/_purge` tidak bisa diakses dari luar atau minimal token panjang acak.
- Fase 7: CI job `frontend` = `pnpm install --frozen-lockfile`, `pnpm typecheck`, `pnpm test`, `pnpm build`, Playwright (image `mcr.microsoft.com/playwright`, lihat `frontend/run-e2e.sh`). Lighthouse ulang di staging dengan data asli.
- Fase 7: uji sekali dengan API Laravel asli + snapshot produksi. E2E Fase 5 memakai mock API yang mengikuti kontrak; perbedaan data lama (slug kosong, foto hilang, embed bukan YouTube) baru terlihat di sana.
- Gambar upload (banner, berita) dikirim ukuran asli. Pertimbangkan konversi/thumbnail saat upload di Filament.

## Status Fase 4 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-4-api-publik.md`, branch `feat/fase-4-api-publik`. Hasil: 263 test lolos, `composer audit` bersih, spesifikasi OpenAPI di `docs/api/openapi.json` (ekspor ulang dengan `php artisan scramble:export --path=docs/api/openapi.json` setiap kali kontrak berubah).

Keputusan yang diambil di fase ini:
- **Data pribadi pegawai tidak dipublikasikan.** Halaman guru/TAS lama menampilkan alamat dan nomor HP. `teachers`/`staff` kini hanya mengirim nama, NIP, status kepegawaian, dan foto. **Dikonfirmasi pengguna 2026-12-11.**
- Guru/TAS ditentukan dari peran spatie, bukan `users.status`. Statistik pegawai di beranda memakai satu query agregat yang di-cache 10 menit (`EmployeeStats`); `status_pegawai` kosong masuk ke `Lainnya`.
- HTML dibersihkan saat output (`PublicHtml`), jadi konten lama di DB aman tanpa command sekali jalan. Catatan Fase 3 soal `content:purify` tidak diperlukan lagi.
- Halaman `akreditasi`, `lambang`, `kalender` tidak punya endpoint (statis, pindah ke Nuxt).
- Detail memakai `{id}`; API tidak memeriksa slug. Nuxt yang mengarahkan (301) ke slug kanonik.
- `POST /suggestions`: 3/menit dan 20/hari per IP, ditambah Cloudflare Turnstile (`TURNSTILE_SECRET_KEY`; kosong = dilewati). `phone_number` kini wajib karena kolomnya NOT NULL (form lama error 500 kalau kosong).

Catatan untuk fase berikutnya:
- Fase 5: Nuxt memasang widget Turnstile (`TURNSTILE_SITE_KEY`) dan mengirim `turnstile_token`. Redirect 301 ke slug kanonik untuk berita, informasi, program keahlian (`Str::slug(name)`), dan galeri video. Isi halaman statis lama diambil dari `master` (`resources/views/pages/{akreditasi,lambang,kalender}.blade.php`).
- Fase 5: purge cache Nuxt untuk `/` juga perlu saat akun guru/TAS berubah (lihat catatan Fase 3 tentang `User`). Panggil juga `EmployeeStats::forget()` di sana.
- Fase 7: **TrustProxies wajib** sebelum peralihan. Tanpa itu semua pengunjung di belakang proxy berbagi satu bucket throttle, sehingga form saran terkunci untuk semua orang setelah 3 kiriman per menit. Isi `TURNSTILE_SECRET_KEY` di produksi.
- Fase 7: `video_items`, `courses`, `competency_galleries`, `facility_galleries` punya kolom `deleted_at`, tetapi modelnya (dulu dan sekarang) tidak memakai SoftDeletes. Cek `SELECT COUNT(*) FROM <tabel> WHERE deleted_at IS NOT NULL` di produksi; kalau ada isinya, baris itu kini tampil di API publik.
- Fase 7: purifier dijalankan per request untuk kolom HTML. Pastikan `storage/app/purifier` writable dan cache SWR Nuxt aktif agar beban tetap kecil.

## Status Fase 3 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-3-panel-filament.md`, branch `feat/fase-3-panel`. Filament 5.12 dengan panel `admin` (admin + OSIS) dan `guru`. Hasil: 223 test lolos, `composer audit` bersih. Sesuai keputusan sinkronisasi data, panel tidak menyediakan form data pribadi siswa/pegawai. Admin hanya mengelola akun (nama, email, NIP/NISN, peran, kelas, dan tautan aktivasi).

Keputusan yang diambil di fase ini:
- Login panel memakai halaman login Filament. Hash lama ditangani provider `legacy-eloquent` (`App\Auth\LegacyAwareUserProvider`), jadi aturannya sama dengan login API.
- File lama dihapus saat diganti atau saat record dihapus, termasuk soft delete, karena panel tidak menyediakan restore.
- `video_items.videos` dipakai sebagai `src` iframe, jadi kini hanya URL embed YouTube yang diterima.
- Halaman `dashboard-lambang` dan `dashboard-kalender` lama tidak di-port karena isinya statis (pindah ke Fase 5).

Catatan untuk fase berikutnya:
- Fase 4: HTML lama di DB belum disanitasi, karena cast `PurifiedHtml` hanya bekerja saat data disimpan. ✅ Diselesaikan di Fase 4 dengan sanitasi saat output.
- Fase 4/7: cek data video lama dengan `SELECT id, videos FROM video_items WHERE videos NOT LIKE 'https://www.youtube.com/embed/%'`. Baris seperti ini gagal validasi saat diedit di panel.
- Fase 5: `User` tidak memicu `ContentChanged`, padahal halaman tenaga pendidik/administrasi publik membaca tabel `users`. Tambahkan pemicu saat listener purge dibuat.
- `UploadRules::document()`: file OOXML yang entri zip pertamanya `_rels/.rels` (bukan `[Content_Types].xml`) terdeteksi sebagai `application/zip` dan ditolak. File dari Word/Excel/LibreOffice dengan urutan standar lolos (diuji). Uji dengan beberapa file asli dari sekolah sebelum peralihan.
- Wali kelas masih punya dua sumber: `class_rooms.users_id` (diedit di menu Kelas) dan `users.class_rooms_id` + peran `wali_kelas` (diedit di menu Pengguna, dipakai untuk otorisasi). Keputusan pengguna dari Fase 2 masih ditunggu.
- Fase 7: purifier menulis cache di `storage/app/purifier`, jadi pastikan direktori itu writable. Jalankan `php artisan filament:assets` saat deploy (sudah ada di `post-autoload-dump`). Rencana induk menyebut `admin.<domain>`; panel kini memakai path `/admin` dan `/guru`, jadi atur `->domain()` di PanelProvider kalau host terpisah tetap dipakai.

## Status Fase 2 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-2-auth-peran.md`, branch `feat/fase-2-auth`. Keputusan pengguna: login tetap lokal, registrasi mandiri dihapus, sinkronisasi API sistem lain dikerjakan terpisah.

Langkah peralihan di produksi (Fase 7):
1. Jalankan migrasi `2026_12_12_100000_create_permission_tables` dengan `--path`.
2. Jalankan `php artisan roles:migrate-legacy --dry-run`, lalu bandingkan hasilnya dengan tabel distribusi di rencana Fase 2 (`admin` 4, `guru` 67, `tas` 19, `osis` 1, `siswa` 1, tanpa peran 1).
3. Kalau cocok, jalankan tanpa `--dry-run`.

Query produksi yang masih ditunggu (wajib sebelum peralihan):
- `SELECT LEFT(password,7), COUNT(*) FROM users GROUP BY 1;` untuk memastikan semua bentuk hash password tertangani dan melihat cost-nya.
- `SELECT COUNT(*) FROM users WHERE status='Guru' AND class_rooms_id IS NOT NULL;` dan `SELECT COUNT(*) FROM class_rooms WHERE users_id IS NOT NULL;`. Kalau angkanya berbeda, pengguna memutuskan mana yang jadi sumber kebenaran wali kelas.

Catatan untuk fase berikutnya:
- Fase 6: frontend Nuxt harus menyediakan route `/reset-password` dan `/verifikasi-email` (URL di email mengarah ke sana lewat `FRONTEND_URL`). Middleware `verified` lama (area siswa, e-learning, download) harus diputuskan ulang, karena siswa kini mengaktifkan akun lewat reset password.
- Pekerjaan sinkronisasi data siswa/pegawai: isi `status` dan `class_rooms_id` dengan `forceFill` (bukan mass assignment), lalu tambahkan peran dasar lewat `LegacyRoleMapper::rolesFor`.
- Route Fortify `password.confirm` aktif tetapi tidak dipakai; nonaktifkan atau pakai.
- Reset password hanya merotasi `remember_token`, sesi aktif lain tidak dihancurkan. Pertimbangkan `AuthenticateSession` di Fase 7.
- Pertimbangkan mengantrekan email reset di Fase 7 (selisih waktu respons email terdaftar dan tidak terdaftar). Pasang juga throttle route untuk `forgot-password` dan `reset-password`, karena `limiters` Fortify tidak punya key untuk keduanya.
- Fase 7: set `SESSION_SECURE_COOKIE=true` dan atur TrustProxies. Key limiter login memakai `$request->ip()`, jadi tanpa TrustProxies semua pengguna di belakang proxy berbagi satu bucket.
- Fase 7: tinjau ulang cost hash tiruan di `AuthenticateUser` (kini 10) setelah hasil query hash produksi masuk, agar waktunya tetap sama dengan akun lama.

## Status Fase 1 (selesai 2026-12-11)

Rincian ada di `2026-12-11-fase-1-backend-laravel-13.md`, branch `feat/fase-1-backend`. Aplikasi lama (controller, Blade, Livewire) tidak dibawa ke branch ini; rujukannya ada di `master`.

Skenario test Fase 0 yang menunggu di-port (sumber: `tests/Feature/Security/*` di branch `fix/fase-0-keamanan`):
- `RouteAccessTest`, `AuthRoutesTest` → Fase 2 (auth) dan Fase 6 (`/api/v1/me/*` → 401, middleware Nuxt).
- `GalleryTest`, `GuruScopeTest`, `ReviewFixesTest` → Fase 3 (panel Filament). Aturan upload sudah tersedia di `App\Support\UploadRules`.
- `SelfProfileUpdateTest`, `PersonalInfoLimitsTest` → Fase 6. Perlu ditinjau ulang, karena data siswa dan pegawai akan disinkron dari API sistem lain.

Temuan Fase 1 yang perlu ditindaklanjuti:
- Tabel wilayah di produksi tidak punya primary key. Cek duplikat `id` di data produksi sebelum membuat API `regions/*` di Fase 4.
- Sebelum login dialihkan ke backend baru (Fase 2): cek apakah ada hash password non-bcrypt atau `$2a$` di produksi dengan `SELECT LEFT(password,4), COUNT(*) FROM users GROUP BY 1`. Hash seperti itu membuat login error 500.
- Fase 2: kolom `status` dan `class_rooms_id` masih bisa diisi lewat mass assignment di `User`. Field peran harus diisi dengan `forceFill` atau whitelist. Tabel `personal_access_tokens` belum ada, jadi request ber-header Bearer ke route `auth:sanctum` akan error 500. Buat tabelnya atau tolak bearer.
- Fase 3: uji `UploadRules::document()` dengan file Office asli (.doc/.xlsx dari Excel atau LibreOffice), karena bisa terdeteksi sebagai zip. Tentukan disk default (`FILESYSTEM_DISK`; upload lama ada di disk `public` pada `assets/*`). Hapus `photo` dari `$fillable` `Competency` (kolomnya tidak ada). Set `serve => false` untuk disk `local`, karena route `storage/{path}` GET/PUT tidak dipakai.
- Fase 4: kolom wilayah di `users` bertipe int, sedangkan kode wilayah bertipe char. Perbandingan ini membuat index tidak terpakai. Pertimbangkan cast ke string di query API `regions/*`.
- Fase 7: `SESSION_SECURE_COOKIE=true`. Nginx tidak boleh mengeksekusi PHP di `storage/`. Batasi `/docs/api` juga di staging. Verifikasi isi tabel `migrations` dan `DB_CONNECTION=mariadb` saat dry-run. `down()` di `create_framework_tables` meng-drop tabel walaupun sudah ada sebelumnya, jadi jangan rollback di produksi.
- Migrasi `2026_12_11_000000_repoint_user_foreign_keys_to_users` di branch ini sudah dibuat aman: berhenti sebelum DDL apa pun kalau ada data yatim, dan bisa dijalankan ulang. Versi di `fix/fase-0-keamanan` masih versi lama. Kalau Fase 0 di-deploy lebih dulu, bawa juga perbaikan ini ke sana.
