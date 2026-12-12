# Fase 3 — Panel Filament `/admin` dan `/guru` — Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Semua fitur dashboard admin, OSIS, dan guru di aplikasi lama (`master`, `app/Http/Controllers/{Admin,Guru}`) tersedia di panel Filament 5 di atas backend Laravel 13. Otorisasi memakai Policy dari Fase 2. Upload tervalidasi, HTML dari RichEditor disanitasi, dan setiap perubahan konten publik memicu event `ContentChanged`.

**Architecture:** Branch `feat/fase-3-panel` (worktree `../smkn1amuntai-fase3`, bercabang dari `feat/fase-2-auth`).
- Panel `admin` (path `/admin`, untuk peran `admin` dan `osis`) memuat Resource di `app/Filament/Admin`. OSIS hanya melihat Berita dan Informasi, karena Policy lain hanya untuk admin.
- Panel `guru` (path `/guru`, untuk peran `guru`) memuat Resource di `app/Filament/Guru`: e-learning milik sendiri, dan siswa kelas binaan (read-only, hanya untuk `wali_kelas`).
- Login panel memakai halaman login Filament dengan guard `web`. Hash lama (`$2a$`/`$2b$`, non-bcrypt) ditangani `LegacyAwareUserProvider` (driver `legacy-eloquent`), sehingga Fortify dan Filament memakai aturan yang sama.
- File tetap di disk `public` dengan direktori lama `assets/*`. File lama dihapus saat diganti atau saat record dihapus (trait `CleansUpFiles`).
- Kolom HTML dibersihkan oleh cast `PurifiedHtml` (mews/purifier) saat diisi, jadi data dari panel maupun API sama-sama aman.
- Trait `DispatchesContentChanged` pada model konten publik memicu `App\Events\ContentChanged` saat `saved`/`deleted`. Listener purge cache Nuxt dibuat di Fase 5.

**Tech Stack:** Filament 5.12, mews/purifier 3.4, Laravel 13, spatie/laravel-permission 8, Pest 4 + Livewire testing, MariaDB 12.3.

**Spec:** baris Fase 3 di `2026-12-10-modernisasi-stack.md`, ditambah catatan Fase 3 di "Status Fase 1", dan keputusan pada memori "sumber data siswa & pegawai": data pribadi siswa/pegawai akan disinkron dari API sistem lain. Karena itu panel **tidak** menyediakan form data pribadi (biodata, orang tua, wilayah). Admin hanya mengelola akun: nama, email, peran, kelas, dan tautan aktivasi.

## Global Constraints

- Skema database tidak berubah; Fase 3 tidak menambah migrasi.
- Kode baru tidak membaca `is_admin`/`status` untuk otorisasi. `status` dan `class_rooms_id` hanya ditulis lewat `forceFill`.
- Upload memakai `App\Support\UploadRules` dan direktori lama: `assets/berita`, `assets/banner`, `assets/prestasi`, `assets/ekstrakurikuler`, `assets/download`, `assets/informasi`, `assets/about`, `assets/facility`, `assets/competency`, `assets/elearning`. SVG dan PHP ditolak.
- UI berbahasa Indonesia (locale `id`, label Resource dalam Bahasa Indonesia).
- Halaman statis lama (`dashboard-lambang`, `dashboard-kalender`) tidak di-port; isinya statis dan pindah ke frontend di Fase 5.

**`TEST`** = `docker/test.sh vendor/bin/pest`.

## Review Focus

1. **OSIS membuka Resource selain Berita/Informasi** lewat URL langsung → 403. Diuji di `PanelAuthorizationTest`.
2. **Guru membuka, mengubah, atau menghapus e-learning milik guru lain** lewat `/guru/elearnings/{id}/edit` → 404 (query di-scope), dan `users_id` di form diabaikan. Diuji di `GuruElearningTest`.
3. **Wali kelas melihat siswa kelas lain**, atau guru tanpa kelas membuka menu siswa kelas → 404/403. Diuji di `GuruSiswaKelasTest`.
4. **Upload SVG berisi `<script>`, file `.php`, atau gambar > 2 MB** ke Berita, galeri Sarana/Kompetensi → error validasi, tidak ada file tersimpan. Diuji di `UploadValidationTest`.
5. **HTML berbahaya di RichEditor** (`<script>`, `onerror=`, `javascript:`) → dibuang sebelum disimpan. Diuji di `PurifiedHtmlTest`.
6. **Akun dengan hash `$2a$` login ke panel** → berhasil dan di-rehash; hash md5 → gagal login tanpa 500. Diuji di `PanelLoginTest`.

---

### Task 1: Fondasi panel, akses per peran, dan login hash lama
- [x] `LegacyAwareUserProvider` + driver `legacy-eloquent` di `config/auth.php`.
- [x] Panel `admin` dan `guru`; `User implements FilamentUser` (`canAccessPanel`). Locale `id`, warna, brand "SMKN 1 Amuntai".
- [x] Test: tamu diarahkan ke `/admin/login`; siswa/TAS 403 di kedua panel; OSIS boleh `/admin`; guru boleh `/guru` tetapi tidak `/admin`; login `$2a$` dan md5.

### Task 2: Infrastruktur konten
- [x] Cast `App\Casts\PurifiedHtml` + `config/purifier.php` (izinkan heading, list, tabel, link http/https, gambar).
- [x] Event `ContentChanged(string $type, int $id, string $action)` + trait `DispatchesContentChanged`.
- [x] Trait `CleansUpFiles` (`$fileColumns`): hapus file lama saat diganti dan saat record dihapus.
- [x] Hapus `photo` dari `$fillable` `Competency`. Set `serve => false` pada disk `local`.

### Task 3: Resource editorial (Berita, Informasi) — admin + OSIS
### Task 4: Resource konten admin
Banner, Agenda, Prestasi, Sejarah, Ekstrakurikuler, Mata Pelajaran, Unduhan, Kelas, Struktur Organisasi, Kategori + Video, Saran (lihat/hapus saja), Sarana (+ galeri), Program Keahlian (+ galeri).
### Task 5: Halaman pengaturan konten tunggal
Sambutan Kepala Sekolah (`speeches`), Visi Misi (`visions`), Statistik Siswa (`total_students`), Tata Tertib (`rules`). Mengedit baris pertama, atau membuatnya kalau belum ada.
### Task 6: Pengguna (admin)
Daftar dengan filter peran; buat akun minimal (nama, email, peran, kelas); ubah nama/email/peran/kelas; aksi "Kirim tautan aktivasi"; tidak bisa menghapus diri sendiri.
### Task 7: Panel guru
E-learning milik sendiri (`users_id` dari sesi) dan Siswa Kelas (read-only, wali kelas). Admin melihat semua e-learning di panel admin.
### Task 8: Dashboard, `composer audit`, Pint, catat status di rencana induk

Selesai 2026-12-11: 223 test lolos. Port test Fase 0: `GalleryTest` → `ContentResourcesTest`, `GuruScopeTest` → `GuruPanelTest`, `ReviewFixesTest` → `EditorialResourceTest` + `GuruPanelTest` (foto profil). Status dan tindak lanjut ada di rencana induk, bagian "Status Fase 3".
