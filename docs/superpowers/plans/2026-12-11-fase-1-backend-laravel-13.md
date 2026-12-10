# Fase 1 — Backend Laravel 13 — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mengganti isi repo di branch ini dengan skeleton Laravel 13 yang hanya membawa lapisan data (model, skema, factory, seeder) dari aplikasi lama, plus fondasi API (`/api/v1`, Sanctum SPA, Scramble, Sentry 4), tanpa paket lama yang usang.

**Architecture:** Branch `feat/fase-1-backend` (worktree `../smkn1amuntai-fase1`, bercabang dari `fix/fase-0-keamanan`) berisi aplikasi baru. Produksi tetap menjalankan aplikasi Laravel 8 dari `master` sampai peralihan di Fase 7. Controller, view Blade, komponen Livewire, dan route lama **tidak** dibawa ke branch ini. Kalau perlu jadi rujukan di Fase 3–6, baca dari `master` (`git show master:resources/views/...`). Skema database berasal dari dump produksi (`database/schema/`), bukan dari migrasi. Migrasi baru hanya menambah apa yang belum ada.

**Tech Stack:** PHP 8.4 (test runner), `laravel/laravel` ^13 (framework ^13.17), `laravel/sanctum` ^4, `dedoc/scramble` ^0.13, `sentry/sentry-laravel` ^4, Pest (`pestphp/pest` + `pestphp/pest-plugin-laravel`, versi mayor terbaru yang cocok dengan PHPUnit bawaan skeleton), MariaDB 12.3.

**Spec:** `docs/superpowers/plans/2026-12-10-modernisasi-stack.md`, baris Fase 1 di "Peta Fase" dan catatan "Pengganti paket".

## Global Constraints

- Semua constraint global di spec berlaku. Yang paling relevan untuk fase ini: data produksi dan tabel `users` harus utuh, akun lama tetap bisa login dengan password lama, dan pola URL publik tidak berubah. Kolom `slug` harus tetap sama untuk baris yang judulnya tidak diubah.
- Kontrak API: semua endpoint di bawah `/api/v1`. Dokumentasi dari Scramble ada di `/docs/api`.
- Auth frontend: cookie SPA Sanctum (`SANCTUM_STATEFUL_DOMAINS=www.<domain>`, `SESSION_DOMAIN=.<domain>`), bukan token. `<domain>` = `smkn1amuntai.sch.id`.
- Paket berikut **tidak boleh** ada di `composer.json`: `laravel/ui`, `laravel/breeze`, `doctrine/dbal`, `fideloper/proxy`, `fruitcake/laravel-cors`, `facade/ignition`, `fzaninotto/faker`, `yajra/laravel-datatables-oracle`, `azishapidin/indoregion`, `livewire/livewire` (Livewire nanti masuk lewat Filament di Fase 3).
- `composer audit` harus bersih (exit 0) di akhir fase.
- Skema: tidak ada migrasi yang mengubah atau menghapus kolom tabel konten maupun `users`. Migrasi baru wajib aman dijalankan di DB produksi yang tabelnya sudah ada (guard `Schema::hasTable`).
- Data wilayah: **tetap memakai tabel `provinces`/`regencies`/`districts` dan ID BPS yang sudah ada** (keputusan Fase 1, lihat Task 2). Tidak memakai `laravolt/indonesia` atau `creasi/laravel-nusa`.
- Tidak boleh ada kredensial asli di seeder. `UserSeeder`/`UserTableSeeder` lama berisi email guru asli dan password `gurusmkn1`, jadi tidak di-port.
- Bahasa pesan validasi dan UI: Indonesia.

**`TEST`** = `docker/test.sh vendor/bin/pest`, dijalankan dari root worktree (`--filter <Nama>` untuk satu test).

## Catatan ke Depan: Sumber Data Siswa & Pegawai

Data user **siswa** dan **pegawai** (guru, TAS) nantinya diambil dari API sistem lain milik pengguna, yang datanya sudah lengkap (dicatat 2026-12-11). Detail API (endpoint, autentikasi, field, dan kunci pencocokan seperti NISN, NIP, atau email) belum ada.

Dampaknya ke fase ini: model `User` dan kolom-kolomnya di-port apa adanya, tanpa form, validasi, atau factory baru untuk data pribadi selain yang dibutuhkan test. Dampaknya ke fase berikutnya, yang harus diputuskan sebelum plannya ditulis:
- Fase 2: akun dibuat lewat sinkronisasi (misalnya command atau job `users:sync`), bukan registrasi mandiri siswa.
- Fase 3: Resource siswa/guru di Filament kemungkinan read-only untuk field yang berasal dari sistem lain.
- Fase 6: halaman informasi pribadi dan dropdown wilayah bisa jadi tampilan saja, tanpa form edit.

## Review Focus

1. **Hash bcrypt lama (`$2y$10$…`) tetap valid setelah cast `password => 'hashed'`.** Menyimpan ulang user tanpa mengubah password tidak boleh meng-hash ulang hash-nya, dan `Auth::attempt` dengan password lama harus berhasil. Diuji di Task 2.
2. **ID wilayah di `users` bertipe `int`, sedangkan di tabel wilayah `char`.** Relasi biasa maupun eager-load (`User::with('originDistrict')`) harus menemukan baris `districts.id = '6308010'` dari nilai int `6308010`. Diuji di Task 2.
3. **Baris produksi yang slug-nya tidak sama dengan `Str::slug(title)`** (misalnya slug kosong akibat bug lama di update informasi, atau slug yang diketik tangan). Kalau hanya `description` yang diubah, slug tidak boleh berubah, karena URL lama harus tetap hidup. Diuji di Task 3.
4. **File berekstensi `.jpg` yang isinya PHP.** Harus ditolak oleh aturan upload gambar karena MIME dibaca dari isi file, bukan dari nama. Diuji di Task 4.
5. **`/docs/api` di environment `production` dibuka tamu.** Harus 403, karena dokumentasi tidak boleh terbuka di produksi sebelum ada login admin (Fase 2). Diuji di Task 5.

---

## Struktur File (hasil akhir fase)

| Path | Tanggung jawab |
|---|---|
| `docker/test.Dockerfile`, `docker/test.sh` | Runner PHP 8.4 + MariaDB 12.3 sementara |
| `database/schema/mariadb-schema.dump` | Skema produksi (hasil `git mv` dari `mysql-schema.dump`) |
| `database/migrations/2026_12_11_000000_repoint_user_foreign_keys_to_users.php` | Dibawa dari Fase 0 apa adanya |
| `database/migrations/2026_12_12_000000_create_framework_tables.php` | `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` (dengan guard) |
| `app/Models/*.php` | 27 model lama di-port (tanpa `About` dan `Village`) |
| `app/Models/Concerns/HasSlug.php` | Slug otomatis dari kolom sumber |
| `app/Support/UploadRules.php` | Aturan validasi upload yang dipakai ulang Filament dan API |
| `database/factories/*Factory.php` | `User` (dengan state peran), `ClassRoom`, `Competency`, `News`, `Information` |
| `database/data/regions/{provinces,regencies,districts}.csv` | Data wilayah (MIT, dari IndoRegion 3.0) |
| `database/seeders/{DatabaseSeeder,RegionSeeder}.php` | Seeder untuk dev |
| `routes/api.php` | `GET /api/v1` |
| `tests/Feature/**`, `tests/Pest.php` | Test Pest |

Yang dihapus dari branch ini: `app/Http/Controllers/**`, `app/Http/Livewire/**`, `app/Http/Requests/**`, `app/Http/Middleware/**` lama, `app/Helpers/Common.php`, `resources/views/**`, `resources/js|sass`, `webpack.mix.js`, `tailwind.config.js`, `package*.json`, `public/` selain milik skeleton, `routes/{web,auth,channels}.php` lama, dan semua test Fase 0 yang menguji controller (`RouteAccessTest`, `GalleryTest`, `GuruScopeTest`, `PersonalInfoLimitsTest`, `SelfProfileUpdateTest`, `ReviewFixesTest`, `AuthRoutesTest`, `tests/Feature/Auth/*`). Skenario test itu di-port di Fase 3 dan 6 sesuai spec.

---

### Task 1: Skeleton Laravel 13, runner test, dan baseline skema

**Files:**
- Replace: seluruh isi repo dengan `laravel/laravel` ^13, **kecuali** `docs/`, `docker/`, `database/schema/`, `database/migrations/2026_12_11_000000_repoint_user_foreign_keys_to_users.php`, `app/Models/`, `database/factories/UserFactory.php`, `tests/Feature/Security/{UserForeignKeysTest,FactorySmokeTest}.php`, `tests/Feature/Admin/BeritaSlugTest.php`, `LICENSE`, `README.md`. Untuk sementara simpan semuanya ke `/tmp/fase1-keep/`, lalu kembalikan ke tempatnya di Task 2–4.
- Modify: `docker/test.Dockerfile` → `FROM php:8.4-cli` (Debian trixie, repo normal, bukan archive). Paket: `git unzip libzip-dev libpng-dev libjpeg62-turbo-dev libwebp-dev libicu-dev mariadb-client`. Ekstensi: `pdo_mysql zip gd intl` (`intl` dibutuhkan Filament di Fase 3).
- Modify: `docker/test.sh` → tag image `smkn1-test-php:8.4-<sha>`, ganti env `DB_CONNECTION=mariadb`, dan sesuaikan komentar.
- Rename: `database/schema/mysql-schema.dump` → `database/schema/mariadb-schema.dump` (`git mv`)
- Delete: migrasi default skeleton (`0001_01_01_00000{0,1,2}_*`) dan 13 migrasi lama 2017/2022, karena isinya sudah ada di dump dan sudah tercatat di tabel `migrations` produksi.
- Create: `database/migrations/2026_12_12_000000_create_framework_tables.php`
- Modify: `phpunit.xml` → `DB_CONNECTION=mariadb`, `DB_DATABASE=smkn1_test`, hapus `DB_DATABASE=:memory:`. `SESSION_DRIVER=array`, `CACHE_STORE=array`.
- Modify: `config/auth.php` → `passwords.users.table` = `env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_resets')`. Tabel produksi bernama `password_resets`, bukan `password_reset_tokens`.
- Modify: `.env.example` → `APP_NAME="SMKN 1 Amuntai"`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `DB_CONNECTION=mariadb`, `SESSION_DRIVER=database`, `SESSION_DOMAIN=.smkn1amuntai.sch.id`, `SANCTUM_STATEFUL_DOMAINS=www.smkn1amuntai.sch.id`, `SENTRY_LARAVEL_DSN=`
- Test: `tests/Feature/SchemaBaselineTest.php`, `tests/Feature/Security/UserForeignKeysTest.php` (di-port ke Pest)

**Interfaces:**
- Produces: **`TEST`** berjalan di PHP 8.4. `RefreshDatabase` memuat `mariadb-schema.dump`, lalu menjalankan dua migrasi 2026. Semua task berikutnya memakai `uses(RefreshDatabase::class)->in('Feature')` dari `tests/Pest.php`.

- [ ] **Step 1:** Buat skeleton: `docker run --rm -v /tmp:/out composer:2 create-project laravel/laravel:^13 /out/skel13 --no-scripts`. Pindahkan file yang dipertahankan ke `/tmp/fase1-keep/`, `git rm -r` sisanya, salin isi `/tmp/skel13` ke root, lalu kembalikan `docs/ docker/ database/schema/` dan migrasi repoint. Ubah Dockerfile dan `test.sh` seperti di atas. Pasang Pest: `docker/test.sh composer require --dev pestphp/pest pestphp/pest-plugin-laravel -W`, lalu `docker/test.sh vendor/bin/pest --init`. `tests/Pest.php` memakai `pest()->extend(Tests\TestCase::class)->use(RefreshDatabase::class)->in('Feature')`.
- [ ] **Step 2: Tulis test yang gagal** di `tests/Feature/SchemaBaselineTest.php`:

```php
it('loads the production schema and framework tables', function () {
    foreach (['users', 'news', 'information', 'class_rooms', 'provinces', 'password_resets', 'failed_jobs',
              'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches'] as $t) {
        expect(Schema::hasTable($t))->toBeTrue("tabel {$t} tidak ada");
    }
});

it('framework tables migration is a no-op when tables already exist', function () {
    $m = require database_path('migrations/2026_12_12_000000_create_framework_tables.php');
    $m->up(); // tabel sudah dibuat oleh RefreshDatabase, jadi harus lolos tanpa exception
    expect(Schema::hasTable('sessions'))->toBeTrue();
});
```

Port `UserForeignKeysTest` ke Pest dengan dua `it()`, assertion persis sama dengan versi Fase 0.
- [ ] **Step 3:** Jalankan **`TEST`**. Expected: FAIL, tabel `sessions` tidak ada.
- [ ] **Step 4:** Tulis `create_framework_tables`: buat `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` dengan definisi kolom yang sama dengan migrasi default skeleton yang dihapus. Setiap `Schema::create` dibungkus `if (! Schema::hasTable(...))`. `down()` meng-drop kelima tabel itu.
- [ ] **Step 5:** Jalankan **`TEST`**. Expected: PASS. Kalau pemuatan dump gagal karena binary client, pastikan `mariadb-client` di image menyediakan `mysql`/`mariadb` sesuai yang dipanggil `MariaDbSchemaState`.
- [ ] **Step 6:** Commit: `chore: replace app with Laravel 13 skeleton, PHP 8.4 test runner, schema baseline`

---

### Task 2: Port model, wilayah tanpa IndoRegion, dan perbaikan relasi

**Files:**
- Create/Modify: `app/Models/*.php`. Ambil dari `/tmp/fase1-keep/app/Models` (27 file). **Jangan** port `About` (tabel `abouts` tidak ada di produksi) dan `Village` (tidak dipakai, dan kolom `users` berhenti di tingkat kecamatan).
- Test: `tests/Feature/Models/RelationsTest.php`, `tests/Feature/Models/LegacyPasswordTest.php`

**Interfaces:**
- Produces (dipakai Fase 2–6):
  - `User`: relasi `competency()`, `classroom()`, `originProvince()`, `originRegency()`, `originDistrict()`, `parentProvince()`, `parentRegency()`, `parentDistrict()`, `nowProvince()`, `nowRegency()`, `nowDistrict()` (semuanya `BelongsTo`). Relasi lama `province()/regency()/district()` yang menunjuk ke kolom yang tidak ada (`provinces_id` dkk.) dihapus. `parentprovince()` dkk. berganti nama menjadi camelCase.
  - `Province::regencies(): HasMany`, `Regency::province(): BelongsTo`, `Regency::districts(): HasMany`, `District::regency(): BelongsTo`. Ketiganya `$incrementing = false`, `$keyType = 'string'`, `$timestamps = false`.
  - `Course::elearnings(): HasMany` (foreign key `courses_id`). `Elearning::user(): BelongsTo` dan `Organization::user(): BelongsTo` (foreign key `users_id`). Ketiganya dibetulkan dari kode lama.

Aturan port untuk semua model: sintaks PHP 8.4 dengan return type pada relasi, `casts()` method, tidak ada komentar boilerplate, dan `$fillable` tetap sama dengan versi lama. `User`: `casts()` = `email_verified_at => 'datetime'`, `password => 'hashed'`, `birth_date|father_birth_date|mother_birth_date => 'date'`, `is_admin => 'boolean'`. `User` tetap `implements MustVerifyEmail` dan memakai `SoftDeletes`.

- [ ] **Step 1: Tulis test yang gagal**. Data wilayah dibuat inline di test (dump tidak berisi baris wilayah): province `63` 'KALIMANTAN SELATAN', regency `6308` 'KABUPATEN HULU SUNGAI UTARA', district `6308010` 'DANAU PANGGANG'.

```php
it('resolves int region ids on users to char region rows', function () {
    seedHsuRegion(); // helper di tests/Pest.php, dipakai lagi di Task 6
    $u = User::factory()->create([
        'origin_provinces_id' => 63, 'origin_regencies_id' => 6308, 'origin_districts_id' => 6308010,
        'now_districts_id' => 6308010, 'parent_districts_id' => 6308010,
    ]);
    expect($u->originProvince->name)->toBe('KALIMANTAN SELATAN')
        ->and($u->originRegency->name)->toBe('KABUPATEN HULU SUNGAI UTARA')
        ->and($u->originDistrict->name)->toBe('DANAU PANGGANG')
        ->and($u->nowDistrict->id)->toBe('6308010')
        ->and($u->parentDistrict->regency->province->id)->toBe('63');
    expect(User::with('originDistrict')->find($u->id)->originDistrict?->name)->toBe('DANAU PANGGANG');
});

it('fixes legacy inverted relations', function () {
    // Course->elearnings memakai courses_id; Elearning->user dan Organization->user memakai belongsTo lewat users_id
    // assert: $course->elearnings->pluck('id') berisi elearning; $elearning->user->is($guru); $org->user->is($guru)
});
```

`LegacyPasswordTest`:

```php
it('accepts a legacy bcrypt cost-10 hash and does not rehash it on save', function () {
    $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // "password"
    DB::table('users')->insert(['name' => 'Lama', 'email' => 'lama@example.test', 'password' => $hash,
        'status' => 'Siswa', 'is_admin' => 0, 'created_at' => now(), 'updated_at' => now()]);
    $u = User::where('email', 'lama@example.test')->first();
    $u->update(['name' => 'Lama Diubah']);
    expect($u->fresh()->getAuthPassword())->toBe($hash)
        ->and(Auth::attempt(['email' => 'lama@example.test', 'password' => 'password']))->toBeTrue();
});
```

- [ ] **Step 2:** Jalankan **`TEST`**. Expected: FAIL, karena model belum ada atau `originProvince` belum terdefinisi.
- [ ] **Step 3:** Port model sesuai aturan di atas. Jangan turunkan `BCRYPT_ROUNDS` agar test lolos. Hash cost 10 harus diterima apa adanya (rehash ke cost 12 saat login adalah urusan Fase 2).
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Commit: `feat(models): port models to Laravel 13, fix region and inverted relations`

---

### Task 3: Slug otomatis di model

**Files:**
- Create: `app/Models/Concerns/HasSlug.php`
- Modify: `News`, `Information` (sumber `title`), `Facility`, `VideoCategory` (sumber `name`)
- Test: `tests/Feature/Models/SlugTest.php` (menggantikan `tests/Feature/Admin/BeritaSlugTest.php`, yang dihapus)

**Interfaces:**
- Produces: trait `HasSlug`, dengan model mendeklarasikan `protected string $slugFrom = 'title';`. Di event `saving`: kalau model baru, atau kolom `$slugFrom` berubah (`isDirty`), maka `slug = Str::slug($this->{$this->slugFrom})`. Selain itu `slug` tidak disentuh. Slug tidak dibuat unik, karena URL publik memakai `{id}/{slug}` dan id yang menentukan baris. Filament (Fase 3) tidak perlu mengisi `slug`.

- [ ] **Step 1: Tulis test yang gagal**:

```php
it('sets slug from title on create and on title change', function () {
    $n = News::create(['title' => 'Lama', 'description' => 'isi', 'photo' => 'assets/berita/a.jpg', 'link_facebook' => '-']);
    expect($n->slug)->toBe('lama');
    $n->update(['title' => 'Juara LKS 2026']);
    expect($n->fresh()->slug)->toBe('juara-lks-2026');
});

it('keeps an existing slug when only the body changes', function () {
    DB::table('information')->insert(['title' => 'Ujian Tahap 2', 'slug' => '', 'description' => 'a',
        'document' => 'x.pdf', 'created_at' => now(), 'updated_at' => now()]);
    $i = Information::first();
    $i->update(['description' => 'b']);
    expect($i->fresh()->slug)->toBe('');
});

it('slugs facilities and video categories from name', function () {
    expect(Facility::create(['name' => 'Lab Komputer & Jaringan', 'description' => '-'])->slug)
        ->toBe('lab-komputer-jaringan');
    expect(VideoCategory::create(['name' => 'Profil Sekolah'])->slug)->toBe('profil-sekolah');
});
```

Kolom di atas sudah dicocokkan dengan dump. Tabel `facilities` tidak punya kolom `photo`, jadi hapus `photo` dari `$fillable` `Facility` saat port di Task 2.
- [ ] **Step 2:** Jalankan **`TEST --filter SlugTest`**. Expected: FAIL, slug kosong atau error NOT NULL.
- [ ] **Step 3:** Implementasikan trait dan pasang di keempat model.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Commit: `feat(models): derive slug in model instead of controllers`

---

### Task 4: Aturan upload yang dipakai ulang

**Files:**
- Create: `app/Support/UploadRules.php`, `lang/id/validation.php` (salin dari `laravel-lang/lang` atau tulis pesan untuk `image`, `mimes`, `max.file`, `file`, `required`. Cukup itu)
- Test: `tests/Feature/Support/UploadRulesTest.php`

**Interfaces:**
- Produces (Filament di Fase 3, API `/me/avatar` di Fase 6):
  - `UploadRules::image(int $maxKb = 2048): array` → `['image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"]`. Default 2048 untuk galeri dan foto profil. Foto berita memanggil `image(5120)`, mengikuti `BeritaRequest` lama.
  - `UploadRules::document(): array` → `['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240']`. Dipakai untuk e-learning dan tata tertib.
  - `UploadRules::attachment(): array` → `['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,png,jpeg,jpg,zip,rar', 'max:10240']`. Dipakai untuk informasi dan download.
  - Semua tanpa `required`/`nullable`, jadi pemanggil yang menambahkan. Nilai mimes berasal dari `app/Http/Requests/Admin/*` dan `Guru/DashboardElearningController` di Fase 0. `InformasiRequest`, `DownloadRequest`, dan `TataTertibRequest` lama tidak punya batas ukuran. Batas 10240 KB disamakan dengan e-learning (keputusan Fase 1).

- [ ] **Step 1: Tulis test yang gagal** dengan dataset Pest:

```php
$check = fn (UploadedFile $f, array $rules) => Validator::make(['f' => $f], ['f' => ['required', ...$rules]])->passes();

it('rejects non-images for image uploads', function (UploadedFile $f) use ($check) {
    expect($check($f, UploadRules::image()))->toBeFalse();
})->with([
    'php'           => fn () => UploadedFile::fake()->create('x.php', 1, 'application/x-php'),
    'svg'           => fn () => UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml'),
    'php as jpg'    => fn () => UploadedFile::fake()->createWithContent('x.jpg', "<?php system('id');"),
    'over 2 MB'     => fn () => UploadedFile::fake()->image('big.jpg')->size(2049),
]);

it('allows a larger limit for news photos', function () use ($check) {
    $f = fn () => UploadedFile::fake()->image('b.jpg')->size(4000);
    expect($check($f(), UploadRules::image(5120)))->toBeTrue()
        ->and($check($f(), UploadRules::image()))->toBeFalse();
});

it('accepts jpg, png and webp images', function (string $name) use ($check) {
    expect($check(UploadedFile::fake()->image($name), UploadRules::image()))->toBeTrue();
})->with(['a.jpg', 'a.png', 'a.webp']);

it('rejects executables in documents and attachments', function () use ($check) {
    $php = UploadedFile::fake()->create('x.php', 1, 'application/x-php');
    expect($check($php, UploadRules::document()))->toBeFalse()
        ->and($check($php, UploadRules::attachment()))->toBeFalse()
        ->and($check(UploadedFile::fake()->create('a.pdf', 100, 'application/pdf'), UploadRules::document()))->toBeTrue();
});

it('reports errors in Indonesian', function () {
    $v = Validator::make(['f' => UploadedFile::fake()->create('x.php', 1)], ['f' => UploadRules::image()]);
    expect($v->errors()->first('f'))->toContain('gambar');
});
```

- [ ] **Step 2:** Jalankan **`TEST --filter UploadRulesTest`**. Expected: FAIL, class tidak ada.
- [ ] **Step 3:** Implementasikan `UploadRules` dan `lang/id/validation.php` (`'image' => ':attribute harus berupa gambar.'` dan seterusnya). Kalau `webp` fake tidak didukung GD di image, tambahkan `libwebp` ke Dockerfile (sudah ada di Task 1).
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Commit: `feat: reusable upload validation rules`

---

### Task 5: Fondasi API: `/api/v1`, Sanctum SPA, Scramble, Sentry 4

**Files:**
- Modify: `bootstrap/app.php` → `withRouting(web: ..., api: __DIR__.'/../routes/api.php', apiPrefix: 'api/v1', commands: ..., health: '/up')`, `->withMiddleware(fn ($m) => $m->statefulApi())`, `->withExceptions(fn ($e) => \Sentry\Laravel\Integration::handles($e))`
- Create: `routes/api.php`, dan `config/sanctum.php` / `config/scramble.php` / `config/sentry.php` (vendor:publish)
- Modify: `app/Providers/AppServiceProvider.php` → `Gate::define('viewApiDocs', fn (?User $user = null) => ! app()->isProduction() || (bool) $user?->is_admin)`
- Modify: `routes/web.php` → hanya route bawaan skeleton (welcome boleh dihapus, ganti dengan `Route::redirect('/', '/docs/api')` hanya di non-production; di production `/` → 404, karena Nuxt yang melayani `www`)
- Test: `tests/Feature/Api/FoundationTest.php`

**Interfaces:**
- Produces: `GET /api/v1` → `200 {"name": "SMKN 1 Amuntai", "version": "v1"}` (nama route `api.v1.index`). Prefix `api/v1` dan middleware `statefulApi` dipakai semua endpoint Fase 4/6. `config('scramble.api_path') === 'api/v1'`, `info.description` dalam bahasa Indonesia.
- Composer: `laravel/sanctum` ^4, `dedoc/scramble` ^0.13, `sentry/sentry-laravel` ^4. **Tidak** mempublikasikan migrasi `personal_access_tokens` (cookie SPA tidak memakai token).

- [ ] **Step 1: Tulis test yang gagal**:

```php
it('serves the v1 index', fn () => $this->getJson('/api/v1')->assertOk()
    ->assertExactJson(['name' => 'SMKN 1 Amuntai', 'version' => 'v1']));

it('issues the sanctum csrf cookie', fn () => $this->get('/sanctum/csrf-cookie')
    ->assertNoContent()->assertCookie('XSRF-TOKEN'));

it('treats the www frontend as stateful', fn () => expect(config('sanctum.stateful'))
    ->toContain('www.smkn1amuntai.sch.id'));

it('shows api docs outside production', function () {
    $this->get('/docs/api')->assertOk();
    expect($this->getJson('/docs/api.json')->assertOk()->json('paths'))->toHaveKey('/');
});

it('hides api docs from guests in production', function () {
    app()->detectEnvironment(fn () => 'production');
    $this->get('/docs/api')->assertForbidden();
});
```

Untuk test `stateful`, set `SANCTUM_STATEFUL_DOMAINS=www.smkn1amuntai.sch.id` di `phpunit.xml`. Test ini memastikan konfigurasi membaca env, bukan memakai default localhost. Kunci path di `api.json` mengikuti cara Scramble memotong `api_path`. Sesuaikan ke `'/'` atau `''` dengan melihat output nyata, dan dokumentasikan nilainya di Interfaces Fase 4.
- [ ] **Step 2:** Jalankan **`TEST --filter FoundationTest`**. Expected: FAIL, 404.
- [ ] **Step 3:** `docker/test.sh composer require laravel/sanctum dedoc/scramble sentry/sentry-laravel`, publish config, lalu ubah `bootstrap/app.php`, `routes/api.php`, gate, dan `config/scramble.php` sesuai Interfaces.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: PASS.
- [ ] **Step 5:** Jalankan `docker/test.sh composer audit`. Expected: exit 0, "No security vulnerability advisories found". Jalankan `docker/test.sh composer show --direct`. Expected: tidak ada satu pun paket dari daftar terlarang di Global Constraints.
- [ ] **Step 6:** Commit: `feat(api): v1 prefix, Sanctum SPA cookies, Scramble docs, Sentry 4`

---

### Task 6: Factory dan seeder untuk dev

**Files:**
- Modify: `database/factories/UserFactory.php`. Port dari Fase 0: `definition()` dengan `fake()`, password `'password'` (biarkan cast `hashed` yang meng-hash), `status => 'Siswa'`, `is_admin => false`. State: `admin()`, `osis()`, `guru(?int $classRoomId = null)`, `tas()`, `siswa(?int $classRoomId = null)`, `unverified()`.
- Create: `database/factories/{ClassRoom,Competency,News,Information}Factory.php`, dan trait `HasFactory` di model terkait
- Create: `database/data/regions/{provinces,regencies,districts}.csv` (salin dari `vendor/azishapidin/indoregion/src/data/csv/` di worktree Fase 0; tambahkan `database/data/regions/LICENSE` berisi lisensi MIT IndoRegion)
- Create: `database/seeders/RegionSeeder.php`. Modify: `database/seeders/DatabaseSeeder.php`
- Delete: `IndoRegion*Seeder.php`, `UserSeeder.php`, `UserTableSeeder.php`, `TotalStudentTableSeeder.php`
- Test: `tests/Feature/Security/FactorySmokeTest.php` (port ke Pest, memakai `ClassRoom::factory()`), `tests/Feature/Seeders/SeederTest.php`

**Interfaces:**
- Consumes: model dari Task 2. `seedHsuRegion()` di `tests/Pest.php` dari Task 2.
- Produces (dipakai `roles:migrate-legacy` dan test otorisasi di Fase 2): state factory di atas. `RegionSeeder` meng-upsert (`DB::table()->upsert` per chunk 1000) 34 provinsi, 514 kabupaten/kota, dan 7215 kecamatan, jadi aman dijalankan berulang. `DatabaseSeeder` memanggil `RegionSeeder`. Kalau `app()->isLocal()`, ia juga membuat `admin@smkn1amuntai.test` (admin), `guru@…`, `siswa@…`, `tas@…`, `osis@….test`, semua dengan password `password`.

- [ ] **Step 1: Tulis test yang gagal**:

```php
it('seeds regions idempotently', function () {
    $this->seed(RegionSeeder::class);
    $this->seed(RegionSeeder::class);
    expect(Province::count())->toBe(34)
        ->and(Regency::count())->toBe(514)
        ->and(District::count())->toBe(7215)
        ->and(Regency::find('6308')->name)->toBe('KABUPATEN HULU SUNGAI UTARA');
});

it('creates no user accounts outside local', function () {
    $this->seed(DatabaseSeeder::class); // APP_ENV=testing
    expect(User::count())->toBe(0);
});
```

Port `FactorySmokeTest` dengan assertion yang sama seperti versi Fase 0, ditambah `expect(Hash::check('password', User::factory()->create()->password))->toBeTrue()`.
- [ ] **Step 2:** Jalankan **`TEST`**. Expected: FAIL, `RegionSeeder` atau factory belum ada.
- [ ] **Step 3:** Implementasikan factory, CSV, dan seeder.
- [ ] **Step 4:** Jalankan **`TEST`**. Expected: semua test fase ini PASS.
- [ ] **Step 5:** Commit: `feat(db): factories with role states, region seeder from bundled CSV`

---

### Task 7: Dokumentasi dan penutupan fase

**Files:**
- Modify: `README.md`. Ganti isinya dengan: prasyarat (Docker), cara menjalankan test (**`TEST`**), cara setup dev lokal (`.env`, muat `database/schema/mariadb-schema.dump` dengan `php artisan migrate`, lalu `db:seed`), dan catatan bahwa produksi masih memakai `master`.
- Modify: `docs/superpowers/plans/2026-12-10-modernisasi-stack.md`:
  - Baris Fase 1: tandai selesai dan rujuk plan ini.
  - Catatan "Pengganti paket": wilayah → tetap memakai tabel dan ID BPS yang ada, tanpa paket (keputusan Fase 1).
  - Baris Fase 7: "hapus semua view Blade publik dan route `web.php` lama" → sudah tidak ada di branch baru sejak Fase 1. Peralihan Fase 7 = deploy branch baru menggantikan `master`, ditambah migrasi `2026_12_11_*` dan `2026_12_12_*` dengan `--path`.
  - Daftar skenario test Fase 0 yang menunggu port: `RouteAccessTest`, `GalleryTest`, `GuruScopeTest`, `PersonalInfoLimitsTest`, `SelfProfileUpdateTest`, `ReviewFixesTest`, `AuthRoutesTest` → Fase 2/3/6.

- [ ] **Step 1:** Jalankan **`TEST`**, `docker/test.sh composer audit`, dan `docker/test.sh php artisan route:list --except-vendor`. Expected: semua hijau, audit bersih, dan route hanya `api/v1`, `up`, serta `/` (non-production).
- [ ] **Step 2:** Perbarui kedua dokumen.
- [ ] **Step 3:** Commit: `docs: fase 1 selesai, setup dev dan status migrasi`
