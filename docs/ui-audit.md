# Audit & Perbaikan UI Frontend Publik (Nuxt 4)

Audit dilakukan terhadap seluruh halaman publik dan area akun di `frontend/app` pada lebar **mobile (375px)**, **tablet (768px)**, dan **desktop (1280px)** menggunakan mock API (`pnpm mock-api`) dan Playwright, lalu diperbaiki dengan pendekatan sistem desain (token CSS Tailwind 4 + komponen bersama) sambil mempertahankan identitas visual SMK Negeri 1 Amuntai (biru `#004fb3`/`#002e69`, emas `#ffa600`, font Ubuntu, logo resmi).

---

## 1. Masalah yang Ditemukan & Perbaikan per Komponen

| Komponen / File | Masalah yang Ditemukan | Perbaikan yang Diterapkan |
| --- | --- | --- |
| `app/assets/css/main.css` | Token `@theme` minim (tanpa token teks muted, permukaan, border, radius, bayangan); `.btn` & `.input` tinggi 38–40px (< 44px) dan tanpa gaya `:disabled` / `aria-invalid`; `:focus-visible` memakai biru `#004fb3` yang tidak terlihat di latar gelap; `.prose-html` tanpa scroll tabel mobile dan skala heading datar; belum ada dukungan `prefers-reduced-motion`. | Menambah token semantik `@theme` (`--color-ink-secondary`, `--color-ink-muted: #475569` >= 6.9:1 di `brand-50`, `--color-accent-700: #855300` >= 5.8:1, `--color-surface`, `--color-surface-subtle`, `--color-border`, radius & bayangan bertinta biru); utility `section-pad`, `page-heading`, `card-interactive` (dengan fokus `:has(:focus-visible)` di elemen kartu agar tidak terpotong `overflow-hidden`), `back-link`, `focus-on-dark`; `.btn`/`.input` `min-h-11` (44px) + `:disabled` + `aria-[invalid=true]`; `.prose-html` tabel `overflow-x-auto` & hierarki heading; aturan global `prefers-reduced-motion`. |
| `AppHeader.vue` & `AccountButton.vue` | Bug spesifisitas Tailwind 4: `.nav-link` di `<style scoped>` memakai `@apply block` sehingga menimpa `flex` pada tombol dropdown (*Tentang Sekolah*, *Publikasi*), menyebabkan ikon panah turun ke baris kedua di desktop dan label rata tengah di mobile; dropdown *Tentang Sekolah* (13 item) terlalu panjang 1 kolom di layar 768–800px; tombol hamburger `40×40px` (< 44px); *skip link* kurang kontras. | Menghapus `.nav-link` scoped yang konflik; semua item nav sejajar satu baris (`flex min-h-11 items-center`); dropdown *Tentang Sekolah* menjadi 2 kolom di desktop; drawer mobile dikelompokkan dalam kontainer `bg-surface-subtle` dengan target sentuh >= 44px; tombol menu `44×44px` dengan label dinamis `Buka menu`/`Tutup menu`; *skip link* kontras tinggi (`bg-brand-800 text-white`); aksen emas 3px di tepi atas header. |
| `AppFooter.vue` | `mt-16` memunculkan pita putih 64px di atas footer pada halaman autentikasi dan celah berlebih di akhir halaman; iframe peta tidak berbingkai (tampak seperti ruang kosong gelap saat lambat memuat); logo disembunyikan di mobile/tablet; ikon media sosial `40×40px`; fokus keyboard biru gelap tak terlihat di atas `bg-brand-900`. | Menghapus `mt-16`; menambah border aksen emas 4px; menampilkan logo di seluruh viewport; membungkus peta dalam bingkai ber-header (`Lokasi Sekolah`); memperbesar target sentuh media sosial ke `44×44px`; menerapkan `focus-on-dark` (`outline-accent-400`) pada seluruh tautan footer. |
| `PageHeader.vue` | Gradien `from-brand-800 to-brand-600` menghasilkan kontras `text-brand-100` di batas AA (4.65:1); tanpa pengikat identitas visual sekolah. | Gradien diperdalam (`from-brand-900 via-brand-800 to-brand-700`, kontras > 6.5:1), padding responsif (`py-10 sm:py-12`), judul terpusat `max-w-3xl`, dan aksen garis emas. |
| `NewsCard.vue` | Gambar kosong menampilkan kotak abu-abu polos; tautan judul terlalu kecil (21px) dan ada tautan gambar duplikat; saat fokus dipindahkan ke `::after inset-0` dengan `outline-offset-2`, outline terpotong `overflow-hidden` kartu. | Menggunakan `card-interactive` dengan `has-[:focus-visible]:outline-2` pada `<article>` (tidak terpotong `overflow-hidden`), stretched link tunggal pada judul (`after:absolute after:inset-0 focus-visible:outline-none`), ikon fallback saat `photo_url` kosong, dan teks `text-ink-muted`. |
| `InformationItem.vue` | Tautan judul sempit (21px) tanpa umpan balik hover kartu; outline `::after` terpotong `overflow-hidden` pada iterasi pertama. | Menggunakan `card-interactive` + aksen kiri biru (`border-l-4 border-l-brand-700`), stretched link dengan fokus tidak terpotong pada `<article>`, dan teks `text-ink-muted`. |
| `PersonCard.vue` | Detail NIP/status memakai `text-slate-500` (kontras rendah di atas permukaan terang/biru muda) dan tanpa `tabular-nums`. | Menggunakan `text-ink-muted tabular-nums`, bingkai cincin halus `ring-3 ring-brand-100` pada foto profil, serta skala tipografi konsisten. (Kartu statis non-interaktif, tidak ada tautan terpotong.) |
| `StatBar.vue` | Angka tidak memakai `tabular-nums`; kontras label kurang konsisten dengan token halaman. | Menambah `tabular-nums`, `text-ink-secondary`, `text-accent-700` baru, dan track progress `bg-surface-subtle`. |
| `AppPagination.vue` | Target sentuh tombol halaman `40×38px` (< 44px); tombol aktif biru memakai outline fokus biru. | Menaikkan ukuran minimal ke `min-h-11 min-w-11` (`>= 44×44px`), `tabular-nums`, dan `focus-on-dark` untuk halaman aktif. |
| `MediaCarousel.vue` | Tombol navigasi `40×40px` (< 44px) memakai karakter `‹`/`›` yang kurang presisi secara optik. | Tombol diperbesar ke `size-11` (`44×44px`) dengan ikon panah SVG terpusat dan border konsisten. |
| `EmptyState.vue` | Teks `text-slate-500` kontras rendah dan berdiri polos tanpa pembatas visual. | Diberi permukaan lembut berbingkai putus-putus (`border-dashed bg-surface-subtle`), `text-ink-muted`, dan slot opsional untuk tombol aksi. |
| `FormAlert.vue` | Hanya kotak warna datar tanpa border atau ikon status sehingga sulit dipindai cepat. | Menambah border semantik (`red-200`, `emerald-200`, `brand-200`) dan ikon status SVG (`aria-hidden="true"`). |
| `AuthCard.vue` | Tidak mengisi tinggi layar (`flex-1`) sehingga menyisakan pita putih sebelum footer. | Diubah menjadi `flex flex-1 items-center justify-center bg-surface-subtle` dengan aksen biru atas pada kartu. |
| `LoadingState.vue` *(baru)* | Halaman akun hanya menampilkan teks polos `Memuat…` yang tidak seragam. | Komponen ringan `role="status"` dengan spinner yang menghormati `prefers-reduced-motion`, dipakai di seluruh halaman akun. |
| `EmployeeDirectory.vue` | Input pencarian & tombol `Cari` 40px; saat hasil pencarian kosong tidak ada tombol reset cepat. | Memakai `.input`/`.btn-primary` `min-h-11` (44px) dan tombol aksi *Tampilkan semua* di dalam `EmptyState`. |
| `AccountSettings.vue` & `AvatarForm.vue` | Loading polos `Memuat…`; label `text-slate-500`; pesan galat `text-red-600`; input file tanpa batas area yang jelas; tombol disabled tampak seperti aktif. | Memakai `LoadingState`, `text-ink-muted`, `text-red-700`, badge peringatan verifikasi `bg-accent-100`, area unggah berbingkai `min-h-11`, serta tombol `.btn-primary` dengan state `:disabled`. |
| `YoutubeEmbed.vue` | Tanpa border konsisten dan pesan fallback memakai `text-slate-500`. | Menambah `border-border`, `rounded-(--radius-media)`, dan `text-ink-muted`. |
| `layouts/default.vue`, `layouts/account.vue`, `error.vue` | `<main>` di `default.vue` belum `flex flex-col` untuk `AuthCard`; tab menu akun mobile hanya 36px dan tanpa batas kontras; sidebar desktop mengambang tanpa kartu; `error.vue` terlalu polos. | `default.vue` `<main class="flex flex-1 flex-col">`; `account.vue` memakai pill mobile `min-h-11` berborder + sidebar kartu di desktop; `error.vue` memakai kartu terpusat beraksen biru. |

---

## 2. Masalah yang Ditemukan & Perbaikan per Halaman

| Halaman | Masalah yang Ditemukan | Perbaikan yang Diterapkan |
| --- | --- | --- |
| `/` ([index.vue](file:///home/khaidir/projects/smkn1amuntai-task-1/frontend/app/pages/index.vue)) | **Overflow horizontal 25px di mobile 375px** akibat `img-saran.svg` (`max-w-sm` tanpa `w-full`, ukuran atribut `480×360` vs intrinsik `333×305`); tautan Informasi Terbaru & tab Program Keahlian hanya 36px; label `PEMBINA` memakai ALL-CAPS & `text-slate-500`; judul *Punya Keluhan atau Saran?* tidak seragam dengan `section-title`; tautan banner carousel berpotensi terpotong `overflow-x-auto`. | Menambah `w-full` & atribut `333×305` (overflow -> 0px); baris Informasi Terbaru memakai `card-interactive min-h-14`; tab Program Keahlian `min-h-11` + panel dibungkus `.card`; menghapus ALL-CAPS `Pembina` & menaikkan kontras; menyelaraskan heading/copy bagian Saran; fokus tautan banner memakai `focus-visible:outline-offset-[-3px]`. |
| `/sambutan-kepala-sekolah` | Foto berpotensi melar mengikuti tinggi kolom teks; teks tidak dibatasi panjang baris. | Grid `items-start`, foto proporsional `aspect-[4/5]` berbingkai, prose dibatasi `max-w-prose`. |
| `/sejarah-sekolah` | `<details>` memakai karakter mentah `▾`, tanpa hover, dan fokus `<summary>` terpotong `overflow-hidden` kartu. | Ikon chevron SVG konsisten, `min-h-14` + hover halus, dan `focus-visible:outline-offset-[-3px]` pada `<summary>`. |
| `/akreditasi-sekolah` | Gambar sertifikat tanpa pembatas bingkai/lebar maksimum. | Dibatasi `max-w-4xl` dengan `border-border` dan `shadow-(--shadow-card)`. |
| `/visi-misi-sekolah` | Dua blok (Visi-Misi & Tujuan-Sasaran) tanpa pemisah visual jelas; state kosong tidak berada di dalam `container-page`. | Pemisah `border-t border-border`, heading `text-brand-800`, `EmptyState` di dalam `container-page section-pad`. |
| `/lambang-lagu-sekolah` | Lambang mengambang polos di latar putih; bait lagu tanpa penanda struktur visual. | Lambang dibingkai dalam kartu `bg-surface-subtle`, lirik diberi aksen garis emas kiri (`border-l-4 border-accent-500`). |
| `/jam-kalender-sekolah` | Tabel tidak dibungkus `.card`, memakai header oranye terang (`bg-accent-500`), tanpa `tabular-nums`; gambar kalender tanpa bingkai. | Tabel dibungkus `.card` dengan header institusional `bg-brand-800 text-white`, zebra `even:bg-surface-subtle`, `tabular-nums`, dan kalender berbingkai. |
| `/sarana-prasarana-sekolah` | Antar fasilitas hanya dipisah jarak tanpa garis pemisah; `alt` foto identik semua. | Pemisah `divide-y divide-border`, `max-w-prose`, foto berborder dengan `alt` bernomor (`${facility.name} ${i + 1}`). |
| `/prestasi-sekolah` | Kartu tanpa fallback bila `photo_url` kosong; metadata tanpa `tabular-nums`. | `card flex flex-col`, fallback ikon piala saat foto kosong, `text-ink-muted tabular-nums`. |
| `/struktur-organisasi-sekolah`, `/tenaga-pendidik`, `/tenaga-administrasi` | Spasi halaman belum memakai utility bersama; kontras detail pegawai dan target sentuh pencarian/paginasi rendah. | Diseragamkan via `section-pad`, `PersonCard`, `EmployeeDirectory`, dan `AppPagination`. |
| `/tata-tertib-sekolah` | Iframe PDF hanya border tipis tanpa latar lembut. | Dibungkus kontainer berbingkai `bg-surface-subtle shadow-(--shadow-card)`. |
| `/program-keahlian` & `/program-keahlian/[id]/[slug]` | Kartu tanpa foto (mis. TJKT) membuat tinggi kartu di grid tidak sejajar; detail tanpa tautan kembali. | Frame media `aspect-[3/2]` seragam dengan ikon fallback bila foto kosong; kartu `card-interactive` (tautan langsung, fokus tidak terpotong); pemisah seksi & `.back-link` di halaman detail. |
| `/berita-sekolah` & `/berita-sekolah/[id]/[slug]` | Spasi belum memakai `section-pad`; tautan *Kembali* hanya 18px; foto detail tanpa bingkai/rasio tetap. | `section-pad`, `NewsCard` diperbarui, foto detail `aspect-[16/10]` berbingkai, `.back-link` (`min-h-11`). |
| `/informasi-sekolah` & `/informasi-sekolah/[id]/[slug]` | Tautan *Kembali* hanya 20px; kartu daftar memakai `InformationItem` lama. | `section-pad`, `InformationItem` diperbarui, `.back-link` (`min-h-11`). |
| `/agenda-sekolah` | Label `Tanggal`/`Waktu`/`Tempat` memakai `text-slate-500` dan kartu kurang menonjol secara visual. | Aksen emas atas pada kartu, `text-ink-muted`, nilai tanggal/waktu `tabular-nums`. |
| `/galeri-video` & `/galeri-video/[id]/[slug]` | Ikon play memakai glif Unicode `▶` yang tidak simetris; hitungan video `text-slate-500`; tautan *Kembali* 20px. | Ikon play SVG terpusat secara optik, `card-interactive min-h-20` (tautan langsung, fokus tidak terpotong), `text-ink-muted tabular-nums`, `.back-link`. |
| `/e-learning` & `/e-learning/[id]` | Tautan mata pelajaran 40px di dalam kartu `overflow-hidden` sehingga fokus keyboard terpotong tepi; tabel materi desktop memakai header oranye terang; loading polos `Memuat…`. | Tautan `min-h-11` dengan chevron SVG dan `focus-visible:outline-offset-[-2px]`; header tabel `bg-brand-800 text-white` + hover baris + `tabular-nums`; `LoadingState` & `.back-link`. |
| `/saran` | Alert dibuat manual (tidak memakai `FormAlert`); kolom kiri kosong di bawah paragraf; checkbox target sentuh kecil; pesan galat `text-red-600`. | Menggunakan `FormAlert`, menambah kartu ringkasan *Kontak Sekolah* di kolom kiri, label checkbox `min-h-11` + `accent-brand-700`, galat `text-red-700`. |
| `/login`, `/lupa-password`, `/reset-password`, `/verifikasi-email` | Celah putih di atas footer (dari `AuthCard` + `AppFooter`); checkbox & tautan *Lupa password?* terlalu rapat/kecil; `text-red-600`/`text-slate-500`; verifikasi memakai teks polos. | Menutup celah footer via `AuthCard` `flex-1`; target sentuh `min-h-11` pada checkbox & tautan aksi; `text-red-700`/`text-ink-muted`; `LoadingState` saat memverifikasi email. |
| `/download`, `/siswa/dashboard`, `/siswa/informasi-pribadi`, `/siswa/akun-saya`, `/siswa/foto-profil`, `/TAS/*` | Loading polos `Memuat…`; label `text-slate-500`; kartu aksi tanpa penanda panah/unduh; mobile nav akun 36px. | Menggunakan `LoadingState`, `page-heading`, `text-ink-muted tabular-nums`, `card-interactive` dengan ikon unduh/chevron, dan layout `account.vue` terbaru. |

---

## 3. Yang Sengaja Tidak Disentuh & Alasannya

- **Backend Laravel & panel admin Filament**: di luar ruang lingkup perbaikan (fokus frontend publik Nuxt di `frontend/app`).
- **Kontrak API, rute, middleware auth, SEO meta (`usePageSeo`), JSON-LD, `sitemap.xml`, `routeRules` SWR**: dipertahankan utuh agar kompatibilitas URL lama, cache, dan SEO tidak berubah.
- **Dependensi paket (`frontend/package.json`) & aset gambar/logo sekolah (`frontend/public/images`)**: tidak menambah library ikon/UI pihak ketiga agar bundle tetap ringan dan identitas sekolah asli tetap terjaga.
- **Tautan teks inline di paragraf dan daftar tautan footer**: sengaja tidak dipaksa setinggi 44px penuh (footer memakai `min-h-9`) agar tidak memecah ritme baca paragraf atau membuat tinggi footer terlalu panjang di mobile.

---

## 4. Verifikasi & Path Screenshot

- `pnpm typecheck`: lulus
- `pnpm test` (Vitest): 32/32 lulus
- `pnpm build`: lulus
- `pnpm test:e2e` (Playwright Docker): seluruh tes lulus, termasuk tes fokus keyboard kartu berita & informasi di `frontend/tests/e2e/layout.spec.ts`
- Screenshot sebelum & sesudah tersimpan di direktori artefak sesi:
  - Sebelum: `/home/khaidir/.gemini/antigravity-cli/brain/9e73d6b1-d7de-42e5-a127-2eb0349c0bf5/screenshots/before/`
  - Sesudah: `/home/khaidir/.gemini/antigravity-cli/brain/9e73d6b1-d7de-42e5-a127-2eb0349c0bf5/screenshots/after/`
  - Fokus keyboard kartu (NewsCard & InformationItem): `/home/khaidir/.gemini/antigravity-cli/brain/9e73d6b1-d7de-42e5-a127-2eb0349c0bf5/screenshots/after/focus-news-card.png` dan `focus-info-card.png`
