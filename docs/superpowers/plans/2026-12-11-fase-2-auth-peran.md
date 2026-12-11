# Fase 2 — Auth & Peran — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Akun lama bisa login ke backend baru dengan password lama lewat endpoint JSON (cookie SPA Sanctum). Otorisasi berpindah dari `is_admin`/`status` ke peran spatie (`admin`, `osis`, `guru`, `wali_kelas`, `tas`, `siswa`) dengan Policy untuk tiap model.

**Architecture:** Branch `feat/fase-2-auth` (worktree `../smkn1amuntai-fase2`, bercabang dari `feat/fase-1-backend`). Fortify berjalan headless (`views => false`) di prefix `api/v1/auth` dengan middleware `web`, jadi sesi dan CSRF memakai cookie yang sama dengan Sanctum. Peran disimpan di tabel spatie. Kolom `is_admin`/`status` tetap ada (skema tidak boleh berubah), tapi sejak fase ini hanya dibaca oleh `LegacyRoleMapper`. Fortify tidak menyediakan registrasi. Akun dibuat lewat sinkronisasi atau admin, dan siswa mengaktifkan akun lewat alur lupa password.

**Tech Stack:** Laravel 13, `laravel/fortify` ^1.45, `spatie/laravel-permission` ^8.6, Sanctum 4, Pest 4, MariaDB 12.3.

**Spec:** `docs/superpowers/plans/2026-12-10-modernisasi-stack.md` (baris Fase 2 di "Peta Fase", dan catatan Fase 2 di "Status Fase 1"), ditambah keputusan pengguna pada 2026-12-11:
- Login tetap lokal dengan password di tabel `users`. Sistem lain hanya memasok data profil, bukan SSO.
- Registrasi siswa mandiri dihapus dan diganti alur aktivasi lewat lupa password.
- Sinkronisasi dari API sistem lain dikerjakan terpisah nanti, karena detail API belum ada.
- Peran `siswa`/`guru`/`tas` diturunkan dari `users.status`. Peran `admin`/`osis`/`wali_kelas` diatur lokal.

Distribusi akun di produksi (`SELECT status, is_admin, COUNT(*) FROM users GROUP BY 1,2`, 2026-12-11):

| status | is_admin | jumlah |
|---|---|---|
| NULL | 0 | 1 |
| Admin | 1 | 3 |
| Guru | 0 | 66 |
| Guru | 1 | 1 |
| OSIS | 0 | 1 |
| Siswa | 0 | 1 |
| TAS | 0 | 19 |

Hasil yang diharapkan dari `roles:migrate-legacy` di produksi: `admin` 4, `guru` 67, `tas` 19, `osis` 1, `siswa` 1, tanpa peran 1. Jumlah `wali_kelas` belum diketahui (lihat "Data produksi yang masih ditunggu").

## Global Constraints

- Semua constraint global di spec berlaku, terutama: akun lama tetap bisa login dengan password lama, data `users` harus utuh, semua endpoint di bawah `/api/v1`, dan auth frontend memakai cookie SPA Sanctum (bukan token). `<domain>` = `smkn1amuntai.sch.id`.
- Skema: tidak ada perubahan kolom `users` maupun tabel konten. Migrasi baru wajib diberi guard `Schema::hasTable` dan diberi nama `2026_12_12_*`, agar ikut pola `--path` saat peralihan di Fase 7.
- Kode baru tidak boleh membaca `is_admin` atau `status` untuk otorisasi. Keduanya hanya dibaca oleh `App\Auth\LegacyRoleMapper`.
- Tidak ada endpoint registrasi. Tidak ada personal access token (Bearer).
- URL di email (reset password, verifikasi) mengarah ke frontend `config('app.frontend_url')` (env `FRONTEND_URL`, default `https://www.smkn1amuntai.sch.id`).
- Pesan untuk pengguna dalam Bahasa Indonesia (`lang/id/*`, `lang/id.json`).
- `composer audit` harus bersih di akhir fase.

**`TEST`** = `docker/test.sh vendor/bin/pest`, dijalankan dari root worktree (`--filter <Nama>` untuk satu test).

## Review Focus

1. **Hash password lama yang tidak standar** (`$2a$`/`$2b$` dari library lama, atau hash non-bcrypt seperti md5). `$2a$` harus tetap bisa login lalu di-rehash ke `$2y$`. Hash non-bcrypt harus ditolak dengan 422, bukan 500. Diuji di Task 3.
2. **Nilai `status` dengan huruf besar/kecil atau spasi berbeda** (`guru`, `TAS `). Kolom `varchar` di MariaDB bersifat case-insensitive saat dibandingkan, sedangkan PHP tidak. Mapping harus tetap benar. Diuji di Task 1.
3. **`roles:migrate-legacy` dijalankan ulang setelah admin mengubah peran secara manual.** Peran tambahan tidak boleh hilang, dan tidak boleh ada baris ganda di `model_has_roles`. Diuji di Task 1.
4. **Lupa password dengan email yang tidak terdaftar.** Respons harus sama dengan email terdaftar, supaya daftar akun tidak bisa ditebak. Diuji di Task 4.
5. **Request ber-header `Authorization: Bearer …` atau tanpa sesi ke endpoint terlindungi.** Harus 401, bukan 500 (tabel `personal_access_tokens` memang tidak ada). Diuji di Task 3.

## Data produksi yang masih ditunggu

Hasil query ini tidak menghambat pengerjaan, tapi wajib dicek sebelum peralihan di Fase 7:
- `SELECT LEFT(password,7), COUNT(*) FROM users GROUP BY 1;` untuk memastikan Review Focus 1 sudah mencakup semua bentuk hash dan melihat cost-nya.
- `SELECT COUNT(*) FROM users WHERE status='Guru' AND class_rooms_id IS NOT NULL;` dan `SELECT COUNT(*) FROM class_rooms WHERE users_id IS NOT NULL;`. Fase 0 menentukan wali kelas dari `users.class_rooms_id`, padahal `class_rooms.users_id` juga ada. Kalau kedua angka berbeda, pengguna harus memutuskan mana yang jadi sumber kebenaran.

---

### Task 1: Peran spatie, pemetaan legacy, dan `roles:migrate-legacy`

**Files:**
- Modify: `composer.json`, `app/Models/User.php`, `database/factories/UserFactory.php`, `app/Providers/AppServiceProvider.php` (gate `viewApiDocs`)
- Create: `config/permission.php` (hasil publish), `database/migrations/2026_12_12_100000_create_permission_tables.php`, `app/Enums/Role.php`, `app/Auth/LegacyRoleMapper.php`, `app/Console/Commands/MigrateLegacyRoles.php`, `database/seeders/RoleSeeder.php`
- Test: `tests/Unit/LegacyRoleMapperTest.php`, `tests/Feature/Auth/MigrateLegacyRolesTest.php`, `tests/Feature/Models/UserMassAssignmentTest.php`, `tests/Feature/Api/FoundationTest.php` (tambah kasus)

**Interfaces:**
- Produces:
  - `enum App\Enums\Role: string` dengan case `Admin='admin'`, `Osis='osis'`, `Guru='guru'`, `WaliKelas='wali_kelas'`, `Tas='tas'`, `Siswa='siswa'`, dan `static ensureExist(): void` (`findOrCreate` semua case dengan guard `web`).
  - `App\Auth\LegacyRoleMapper::rolesFor(User $user): list<Role>`
  - `User` memakai trait `Spatie\Permission\Traits\HasRoles`.
  - Setiap `User::factory()->create()` mendapat peran hasil `rolesFor` (hook `afterCreating`). State baru: `waliKelas(int $classRoomId)` = guru dengan `class_rooms_id`.
  - Command `roles:migrate-legacy {--dry-run}`.

- [ ] **Step 1: Pasang paket.** Jalankan `docker/test.sh composer require spatie/laravel-permission:^8.6`, lalu publish config dan migrasinya. Ganti nama file migrasi menjadi `2026_12_12_100000_create_permission_tables.php`, dan bungkus setiap `Schema::create` dengan `if (! Schema::hasTable(...))`. `down()` tetap meng-drop tabel spatie (tabel-tabel ini baru, bukan tabel produksi lama). Jangan buat tabel permission tambahan di luar bawaan paket.

- [ ] **Step 2: Tulis test mapper yang gagal** (`tests/Unit/LegacyRoleMapperTest.php`, pakai `new User` + `forceFill`, tanpa DB):

```php
it('maps legacy columns to roles', function (?string $status, bool $isAdmin, ?int $classRoom, array $expected) {
    $user = (new User)->forceFill(['status' => $status, 'is_admin' => $isAdmin, 'class_rooms_id' => $classRoom]);
    expect(array_map(fn (Role $r) => $r->value, LegacyRoleMapper::rolesFor($user)))->toEqualCanonicalizing($expected);
})->with([
    'admin murni'        => ['Admin', true, null, ['admin']],
    'guru admin'         => ['Guru', true, null, ['admin', 'guru']],
    'guru'               => ['Guru', false, null, ['guru']],
    'wali kelas'         => ['Guru', false, 7, ['guru', 'wali_kelas']],
    'tas'                => ['TAS', false, null, ['tas']],
    'osis'               => ['OSIS', false, null, ['osis']],
    'siswa ber-kelas'    => ['Siswa', false, 7, ['siswa']],
    'status null'        => [null, false, null, []],
    'status Admin tanpa is_admin' => ['Admin', false, null, []],
    'huruf kecil/spasi'  => [' guru ', false, null, ['guru']],
    'TAS kecil'          => ['tas', false, null, ['tas']],
]);
```

- [ ] **Step 3:** Jalankan `TEST --filter LegacyRoleMapperTest` dan pastikan FAIL (class tidak ada).

- [ ] **Step 4: Implementasikan `Role` dan `LegacyRoleMapper`.** Status dibandingkan setelah `trim` + `strtolower`. Admin hanya berasal dari `is_admin`. `wali_kelas` = status Guru + `class_rooms_id` tidak null.

- [ ] **Step 5:** Jalankan `TEST --filter LegacyRoleMapperTest` dan pastikan PASS.

- [ ] **Step 6: Tulis test command yang gagal** (`tests/Feature/Auth/MigrateLegacyRolesTest.php`). Helper `seedProductionDistribution()` membuat 92 user lewat `DB::table('users')->insert` (tanpa peran) sesuai tabel distribusi di atas. Dari 66 Guru non-admin, 5 diberi `class_rooms_id` dari `ClassRoom::factory()`.

```php
it('assigns roles matching the legacy distribution', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy')->assertSuccessful()
        ->expectsOutputToContain('Tanpa peran: 1');

    expect(roleCounts())->toBe(['admin' => 4, 'guru' => 67, 'osis' => 1, 'siswa' => 1, 'tas' => 19, 'wali_kelas' => 5]);
});

it('is idempotent and keeps manually added roles', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy');
    $tas = User::where('status', 'TAS')->first();
    $tas->assignRole(Role::Osis);

    $this->artisan('roles:migrate-legacy')->assertSuccessful();

    expect(DB::table('model_has_roles')->count())->toBe(4 + 67 + 1 + 1 + 19 + 5 + 1)
        ->and($tas->fresh()->hasRole(Role::Osis))->toBeTrue();
});

it('changes nothing on dry run', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy', ['--dry-run' => true])->assertSuccessful()
        ->expectsOutputToContain('guru');
    expect(DB::table('model_has_roles')->count())->toBe(0);
});

it('includes soft-deleted users', function () {
    $u = User::factory()->tas()->create();
    DB::table('model_has_roles')->delete();
    $u->delete();
    $this->artisan('roles:migrate-legacy');
    expect(User::withTrashed()->find($u->id)->hasRole(Role::Tas))->toBeTrue();
});
```

`roleCounts()` menghitung `model_has_roles` join `roles`, dikelompokkan per nama dan diurutkan per kunci.

- [ ] **Step 7:** Jalankan `TEST --filter MigrateLegacyRolesTest` dan pastikan FAIL.

- [ ] **Step 8: Implementasikan command.** Command memanggil `Role::ensureExist()`, lalu memproses `User::withTrashed()->lazyById()`. Untuk tiap user, peran dari `rolesFor` yang belum dimiliki ditambahkan lewat `assignRole` (sifatnya aditif, tidak pernah `syncRoles`). Dengan `--dry-run`, tidak ada yang ditulis, tapi jumlah tetap dihitung dari hasil mapper. Output berupa tabel `Peran | Jumlah akun`, baris `Tanpa peran: N`, dan tabel `id | email | status` untuk user tanpa peran. `RoleSeeder::run()` hanya memanggil `Role::ensureExist()` dan didaftarkan di `DatabaseSeeder`.

- [ ] **Step 9:** Jalankan `TEST --filter MigrateLegacyRolesTest` dan pastikan PASS.

- [ ] **Step 10: Tulis test mass assignment yang gagal** (`tests/Feature/Models/UserMassAssignmentTest.php`):

```php
it('ignores role columns on mass assignment', function () {
    $u = User::factory()->siswa()->create();
    $u->update(['status' => 'Guru', 'class_rooms_id' => ClassRoom::factory()->create()->id, 'is_admin' => true, 'email_verified_at' => null]);
    $fresh = $u->fresh();
    expect($fresh->status)->toBe('Siswa')->and($fresh->class_rooms_id)->toBeNull()
        ->and($fresh->is_admin)->toBeFalse()->and($fresh->email_verified_at)->not->toBeNull();
});
```

Di `FoundationTest`, tambahkan: di production, user dengan peran `admin` membuka `/docs/api` → 200, sedangkan user `is_admin=1` tanpa peran → 403.

- [ ] **Step 11:** Hapus `status` dan `class_rooms_id` dari `$fillable` `User`, tambahkan `HasRoles`, hook factory, dan state `waliKelas`. Ubah gate `viewApiDocs` menjadi `$user?->hasRole(Role::Admin)`. Lalu jalankan seluruh `TEST` dan pastikan semua PASS (test Fase 1 yang membuat user lewat factory tetap lolos).

- [ ] **Step 12: Commit**

```bash
git add -A && git commit -m "feat(auth): spatie roles mapped from legacy is_admin/status with roles:migrate-legacy"
```

---

### Task 2: Policy per model dan `AuthorizationMatrixTest`

**Files:**
- Create: `app/Policies/AdminOnlyPolicy.php`, `app/Policies/EditorialPolicy.php`, `app/Policies/ElearningPolicy.php`, `app/Policies/DownloadPolicy.php`, `app/Policies/UserPolicy.php`
- Modify: `app/Providers/AppServiceProvider.php` (`Gate::policy` untuk model yang memakai policy generik)
- Test: `tests/Feature/Auth/AuthorizationMatrixTest.php`

**Interfaces:**
- Consumes: `Role`, `HasRoles`, dan state factory dari Task 1.
- Produces (dipakai Filament di Fase 3 dan API di Fase 4/6): ability standar `viewAny`, `view`, `create`, `update`, `delete`, `restore`, `forceDelete` untuk setiap model di `app/Models` kecuali `Province`/`Regency`/`District`. Ada juga ability `UserPolicy::manageRoles(User $actor, User $target): bool`.

Aturan, diturunkan dari middleware lama di `fix/fase-0-keamanan:routes/web.php` dan `GuruScopeTest`:

| Policy | Model | Aturan |
|---|---|---|
| `AdminOnlyPolicy` | Achievement, Agenda, Banner, ClassRoom, Competency, CompetencyGallery, Course, Extracurricular, Facility, FacilityGallery, History, Organization, Rule, Speech, Suggestion, TotalStudent, VideoCategory, VideoItem, Vision | semua ability: admin |
| `EditorialPolicy` | News, Information | semua ability: admin atau osis |
| `DownloadPolicy` (extends AdminOnly) | Download | `viewAny`/`view`: user login mana pun; sisanya admin |
| `ElearningPolicy` | Elearning | `viewAny`/`view`: user login mana pun; `create`: admin atau guru; `update`/`delete`: admin, atau guru yang `users_id`-nya sama dengan id-nya |
| `UserPolicy` | User | `viewAny`: admin atau wali_kelas (query dibatasi di Fase 3); `view`: admin, diri sendiri, atau wali_kelas jika target ber-peran siswa dengan `class_rooms_id` sama; `update`: admin atau diri sendiri (whitelist field di Fase 6); `delete`: admin dan target bukan dirinya; `manageRoles`: admin |

- [ ] **Step 1: Tulis test yang gagal.** Bagian pertama memastikan setiap model punya policy:

```php
it('has a policy for every managed model', function () {
    $missing = collect(File::files(app_path('Models')))
        ->map(fn ($f) => 'App\\Models\\'.$f->getFilenameWithoutExtension())
        ->reject(fn ($c) => in_array(class_basename($c), ['Province', 'Regency', 'District']))
        ->filter(fn ($c) => Gate::getPolicyFor($c) === null)->values()->all();
    expect($missing)->toBe([]);
});
```

Bagian kedua adalah matriks dataset Pest `[aktor, ability, target, expected]`. Aktor dibuat lewat factory: `admin`, `osis`, `guru`, `wali` (waliKelas kelas A), `tas`, `siswa`, `tanpa_peran` (status null). Baris minimum:
- admin: `create` News/Agenda/User/Elearning → true; `delete` dirinya sendiri → false; `manageRoles` → true.
- osis: `create`/`update`/`delete` News dan Information → true; `create` Agenda → false; `viewAny` User → false.
- guru: `create` Elearning → true; `update`/`delete` Elearning milik sendiri → true; milik guru lain → false; `create` News → false; `viewAny` User → false.
- wali: `view` siswa kelas A → true; `view` siswa kelas B → false; `view` guru lain di kelas A → false; `update` siswa kelas A → false.
- tas: `create` Elearning → false; `view`/`update` dirinya → true; `view` user lain → false.
- siswa: `view` Elearning dan Download → true; `create` Elearning → false; `view` siswa lain sekelas → false.
- tanpa_peran: `view` Elearning → true; `create` apa pun → false.
- Untuk tiap model `AdminOnlyPolicy`: admin `update` → true, osis `update` → false (pakai dataset dari daftar model di tabel).

- [ ] **Step 2:** Jalankan `TEST --filter AuthorizationMatrixTest` dan pastikan FAIL.

- [ ] **Step 3:** Implementasikan kelima policy dan daftarkan `Gate::policy` untuk model generik. Pengecekan peran selalu lewat `hasRole(Role::…)`, tidak pernah lewat `status`/`is_admin`.

- [ ] **Step 4:** Jalankan seluruh `TEST` dan pastikan PASS.

- [ ] **Step 5: Commit**

```bash
git add -A && git commit -m "feat(auth): policies for every model with authorization matrix test"
```

---

### Task 3: Login headless (Fortify), `GET /api/v1/me`, dan penolakan Bearer

**Files:**
- Modify: `composer.json`, `bootstrap/providers.php`, `routes/api.php`, `app/Providers/AppServiceProvider.php`, `.env.example` (`FRONTEND_URL`), `config/app.php` (`frontend_url`)
- Create: `config/fortify.php`, `app/Providers/FortifyServiceProvider.php`, `app/Actions/Fortify/AuthenticateUser.php`, `app/Http/Controllers/Api/MeController.php`, `app/Http/Resources/MeResource.php`, `lang/id/auth.php`
- Test: `tests/Feature/Auth/LoginTest.php`, `tests/Feature/Auth/AuthRoutesTest.php`

**Interfaces:**
- Consumes: `Role`, `HasRoles` dari Task 1.
- Produces (dipakai Nuxt di Fase 6):
  - `POST /api/v1/auth/login` `{email, password, remember?}` → 200 / 422 / 429
  - `POST /api/v1/auth/logout` → 204
  - `GET /api/v1/me` (`auth:sanctum`) → `{data: {id, name, email, status, roles: string[], class_room_id, avatar_url, email_verified}}`, atau 401
  - `App\Actions\Fortify\AuthenticateUser::__invoke(Request $request): ?User`

Konfigurasi Fortify: `views => false`, `prefix => 'api/v1/auth'`, `middleware => ['web']`, `home => env('FRONTEND_URL')`, `features => [resetPasswords(), emailVerification(), updatePasswords()]`. Tanpa `registration()`, tanpa `updateProfileInformation()` (Fase 6), dan tanpa 2FA. Limiter `login`: 5 per menit per `strtolower(email)|ip`.

- [ ] **Step 1: Pasang paket.** Jalankan `docker/test.sh composer require laravel/fortify:^1.45` dan `php artisan fortify:install`. Hapus action yang tidak dipakai (`CreateNewUser`, `UpdateUserProfileInformation`) beserta migrasi 2FA yang ikut ter-publish, karena 2FA tidak dipakai dan skema `users` tidak boleh berubah.

- [ ] **Step 2: Tulis test yang gagal** (`tests/Feature/Auth/LoginTest.php`):

```php
it('logs in a legacy account with its old password', function () {
    $u = User::factory()->guru()->create(['password' => 'rahasia123']);
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'rahasia123'])->assertOk();
    $this->getJson('/api/v1/me')->assertOk()
        ->assertJsonPath('data.email', $u->email)->assertJsonPath('data.roles', ['guru']);
});

it('rejects a wrong password with 422 in Indonesian', function () {
    $u = User::factory()->create();
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])
        ->assertStatus(422)->assertJsonPath('errors.email.0', __('auth.failed'));
    expect(__('auth.failed'))->toContain('tidak');
});

it('upgrades a cost-10 hash on login', function () { /* insert $2y$10$ hash "password", rounds=12, login → 200, hash mulai $2y$12$ */ });

it('accepts a $2a$ hash and rehashes it to $2y$', function () {
    $hash = '$2a$'.substr(password_hash('password', PASSWORD_BCRYPT, ['cost' => 10]), 4);
    // insert user dengan $hash → login 200 → password tersimpan mulai '$2y$'
});

it('rejects an unsupported hash with 422, not 500', function () {
    // insert user dengan password = md5('password') → login 422; Log::shouldReceive('warning')->once()
});

it('does not log in a soft-deleted user', function () { /* 422 */ });

it('throttles after five failed attempts', function () { /* 5x salah → 422, ke-6 → 429 */ });

it('logs out', function () { /* login, POST logout → 204, GET /me → 401 */ });

it('returns 401 for guests and bearer tokens on /me', function () {
    $this->getJson('/api/v1/me')->assertUnauthorized();
    $this->withToken('1|abcdef')->getJson('/api/v1/me')->assertUnauthorized();
});
```

`tests/Feature/Auth/AuthRoutesTest.php` adalah port dari Fase 0:
- Semua route yang memakai controller harus menunjuk ke class/method yang ada.
- Route bernama `login`, `logout`, `password.email`, `password.update`, `verification.verify`, `verification.send`, `user-password.update` ada, dan URI-nya diawali `api/v1/auth/`.
- `register` tidak ada, dan `POST /api/v1/auth/register` → 404.

- [ ] **Step 3:** Jalankan `TEST --filter "LoginTest|AuthRoutesTest"` dan pastikan FAIL.

- [ ] **Step 4: Implementasikan.**
  - `AuthenticateUser` mencari user lewat email. Hash berawalan `$2a$`/`$2b$` dicek dengan `password_verify`. Hash lain dicek dengan `Hash::check`, dan `RuntimeException` ditangkap → `Log::warning('Hash password tidak dikenali', ['user_id' => …])` lalu `null`. Kalau cocok dan (`Hash::needsRehash` atau hash bukan `$2y$`), password disimpan ulang dalam bentuk plaintext agar di-hash oleh cast.
  - Daftarkan `AuthenticateUser` lewat `Fortify::authenticateUsing`.
  - `Sanctum::getAccessTokenFromRequestUsing(fn () => null)` di `AppServiceProvider`.
  - `MeController` adalah invokable, mengembalikan `MeResource`. `avatar_url` = `Storage::disk('public')->url($avatar)` atau `null`.
  - Isi `lang/id/auth.php` dengan `failed`, `password`, dan `throttle` dalam Bahasa Indonesia.

- [ ] **Step 5:** Jalankan seluruh `TEST` dan pastikan PASS.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat(auth): headless Fortify login with legacy hash handling and /api/v1/me"
```

---

### Task 4: Lupa/reset password (aktivasi akun), verifikasi email, dan ganti password

**Files:**
- Modify: `app/Providers/FortifyServiceProvider.php`, `config/auth.php` (`passwords.users.table` = env `AUTH_PASSWORD_RESET_TOKEN_TABLE`, default `password_resets`), `.env.example`
- Create: `app/Actions/Fortify/ResetUserPassword.php`, `app/Actions/Fortify/UpdateUserPassword.php`, `app/Actions/Fortify/PasswordValidationRules.php`, `app/Http/Responses/PasswordResetLinkResponse.php`, `lang/id/passwords.php`, `lang/id.json`
- Test: `tests/Feature/Auth/PasswordResetTest.php`, `tests/Feature/Auth/EmailVerificationTest.php`, `tests/Feature/Auth/UpdatePasswordTest.php`

**Interfaces:**
- Consumes: konfigurasi Fortify dan `app.frontend_url` dari Task 3.
- Produces (dipakai Nuxt di Fase 6):
  - `POST /api/v1/auth/forgot-password` `{email}` → selalu 200 `{message}`
  - `POST /api/v1/auth/reset-password` `{token, email, password, password_confirmation}` → 200 / 422
  - `POST /api/v1/auth/email/verification-notification` → 202
  - `GET /api/v1/auth/email/verify/{id}/{hash}?expires&signature` → 204
  - `PUT /api/v1/auth/user/password` `{current_password, password, password_confirmation}` → 200 / 422
  - Link di email: `{FRONTEND_URL}/reset-password?token=…&email=…` dan `{FRONTEND_URL}/verifikasi-email?url=<URL API bertanda tangan, di-urlencode>`

Tabel `password_resets` produksi (`email`, `token`, `created_at`, tanpa primary key) dipakai apa adanya, tanpa tabel baru. Aturan password baru: `Password::min(8)`.

- [ ] **Step 1: Tulis test yang gagal.**

`PasswordResetTest`:
- `sends a reset link pointing to the frontend`: `Notification::fake()`, lalu POST forgot-password → 200, `ResetPassword` terkirim, dan `toMail()->actionUrl` diawali `https://www.smkn1amuntai.sch.id/reset-password?token=`.
- `answers unknown emails exactly like known ones`: respons JSON untuk email terdaftar dan tidak terdaftar identik (status dan body), dan tidak ada notifikasi untuk email tidak terdaftar.
- `resets the password, verifies the email, and stores the token in password_resets`: user `unverified()` → forgot (token ada di tabel `password_resets`) → reset dengan token dari notifikasi → 200, login dengan password baru 200, password lama 422, `email_verified_at` tidak null.
- `rejects an invalid token`: 422 dengan `errors.email`.

`EmailVerificationTest`:
- `sends a verification link that wraps the signed API url`: link diawali `{FRONTEND_URL}/verifikasi-email?url=`, dan nilai `url` setelah di-decode diawali `http://localhost/api/v1/auth/email/verify/`.
- `verifies via the signed url`: actingAs pemilik → GET url hasil decode dengan `Accept: application/json` → 204, `hasVerifiedEmail()` bernilai true.
- `rejects another user`: actingAs user lain → 403.

`UpdatePasswordTest`:
- Password lama salah → 422 `errors.current_password`.
- Password lama benar → 200, lalu password baru bisa dipakai login.

- [ ] **Step 2:** Jalankan `TEST --filter "PasswordResetTest|EmailVerificationTest|UpdatePasswordTest"` dan pastikan FAIL.

- [ ] **Step 3: Implementasikan.**
  - `ResetPassword::createUrlUsing` dan `VerifyEmail::createUrlUsing` di `FortifyServiceProvider`. URL API bertanda tangan dibuat dengan `URL::temporarySignedRoute('verification.verify', now()->addMinutes(config('auth.verification.expire', 60)), ['id' => …, 'hash' => sha1($email)])`.
  - `ResetUserPassword` menyimpan password lalu mengisi `email_verified_at` kalau masih null (lewat `forceFill`).
  - Bind kontrak `FailedPasswordResetLinkRequestResponse` dan `SuccessfulPasswordResetLinkRequestResponse` ke `PasswordResetLinkResponse`, yang selalu mengembalikan 200 `{message: __('passwords.sent_generic')}`.
  - Terjemahkan `lang/id/passwords.php`, dan string notifikasi bawaan (`Reset Password Notification`, `Verify Email Address`, dan seterusnya) di `lang/id.json`.

- [ ] **Step 4:** Jalankan seluruh `TEST` dan pastikan PASS.

- [ ] **Step 5: Commit**

```bash
git add -A && git commit -m "feat(auth): password reset as account activation, email verification and password change via JSON"
```

---

### Task 5: Penutupan fase

**Files:**
- Modify: `docs/superpowers/plans/2026-12-10-modernisasi-stack.md` (baris Fase 2 diberi ✅ dan bagian "Status Fase 2"), `README.md` (endpoint auth, `roles:migrate-legacy`, env `FRONTEND_URL`)

- [ ] **Step 1:** Jalankan `docker/test.sh composer audit` (exit 0), `docker/test.sh vendor/bin/pint --test` (bersih), dan seluruh `TEST` (semua PASS). Catat jumlah test-nya.

- [ ] **Step 2:** Pastikan tidak ada kode yang membaca `is_admin`/`status` di luar mapper. Jalankan `grep -rnE "is_admin|->status\b|'status'" app/ | grep -v LegacyRoleMapper`. Hasil yang boleh tersisa hanya cast `is_admin` di `User`.

- [ ] **Step 3:** Isi "Status Fase 2" di rencana induk dengan:
  - Langkah peralihan: jalankan migrasi `2026_12_12_100000_*` dengan `--path`, lalu `roles:migrate-legacy --dry-run`, bandingkan hasilnya dengan tabel distribusi, lalu jalankan tanpa `--dry-run`.
  - Dua query di "Data produksi yang masih ditunggu".
  - Catatan untuk Fase 6: route Nuxt `/reset-password` dan `/verifikasi-email`, dan bahwa middleware `verified` lama (siswa, e-learning, download) harus diputuskan ulang.
  - Catatan untuk pekerjaan sinkronisasi: memakai `forceFill` untuk `status`/`class_rooms_id`, lalu menambah peran dasar lewat `LegacyRoleMapper::rolesFor`.

- [ ] **Step 4: Commit**

```bash
git add -A && git commit -m "docs: fase 2 selesai"
```
