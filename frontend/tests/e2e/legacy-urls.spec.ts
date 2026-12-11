import { expect, test } from '@playwright/test'

const SUFFIX = ' — SMK Negeri 1 Amuntai'

/** Semua URL publik lama (master routes/web.php) → 200 dengan <title> sesuai konten. */
const pages: Array<[string, string]> = [
  ['/', 'SMK Negeri 1 Amuntai'],
  ['/sambutan-kepala-sekolah', `Sambutan Kepala Sekolah${SUFFIX}`],
  ['/tata-tertib-sekolah', `Tata Tertib Sekolah${SUFFIX}`],
  ['/sejarah-sekolah', `Sejarah Sekolah${SUFFIX}`],
  ['/akreditasi-sekolah', `Akreditasi Sekolah${SUFFIX}`],
  ['/visi-misi-sekolah', `Visi Misi Sekolah${SUFFIX}`],
  ['/program-keahlian', `Program Keahlian${SUFFIX}`],
  ['/program-keahlian/1/desain-komunikasi-visual', `Desain Komunikasi Visual${SUFFIX}`],
  ['/lambang-lagu-sekolah', `Lambang & Lagu Mars Sekolah${SUFFIX}`],
  ['/jam-kalender-sekolah', `Jam Sekolah & Kalender Akademik${SUFFIX}`],
  ['/sarana-prasarana-sekolah', `Sarana & Prasarana Sekolah${SUFFIX}`],
  ['/prestasi-sekolah', `Prestasi Sekolah${SUFFIX}`],
  ['/tenaga-pendidik', `Tenaga Pendidik${SUFFIX}`],
  ['/tenaga-administrasi', `Tenaga Administrasi Sekolah${SUFFIX}`],
  ['/struktur-organisasi-sekolah', `Struktur Organisasi Sekolah${SUFFIX}`],
  ['/e-learning', `E-Learning${SUFFIX}`],
  ['/informasi-sekolah', `Informasi Sekolah${SUFFIX}`],
  ['/informasi-sekolah/1/pengumuman-libur-semester-ganjil', `Pengumuman Libur Semester Ganjil${SUFFIX}`],
  ['/berita-sekolah', `Berita Sekolah${SUFFIX}`],
  ['/berita-sekolah/1/siswa-smkn-1-amuntai-juara-lks-provinsi', `Siswa SMKN 1 Amuntai Juara LKS Provinsi${SUFFIX}`],
  ['/agenda-sekolah', `Agenda Sekolah${SUFFIX}`],
  ['/galeri-video', `Galeri Video${SUFFIX}`],
  ['/galeri-video/1/profil-sekolah', `Galeri Video Profil Sekolah${SUFFIX}`],
  ['/saran', `Keluhan & Saran${SUFFIX}`],
]

for (const [path, title] of pages) {
  test(`${path} → 200 dan judul benar`, async ({ page }) => {
    const response = await page.goto(path)
    expect(response?.status()).toBe(200)
    await expect(page).toHaveTitle(title)
    await expect(page.locator('h1')).toHaveCount(1)
    await expect(page.locator('link[rel="canonical"]')).toHaveAttribute('href', `https://www.smkn1amuntai.sch.id${path}`)
  })
}

test('slug salah dialihkan 301 ke slug kanonik', async ({ request }) => {
  const cases: Array<[string, string]> = [
    ['/berita-sekolah/1/judul-lama', '/berita-sekolah/1/siswa-smkn-1-amuntai-juara-lks-provinsi'],
    ['/informasi-sekolah/1/apa-saja', '/informasi-sekolah/1/pengumuman-libur-semester-ganjil'],
    ['/program-keahlian/1/multimedia', '/program-keahlian/1/desain-komunikasi-visual'],
    ['/galeri-video/1/lama', '/galeri-video/1/profil-sekolah'],
  ]
  for (const [from, to] of cases) {
    const res = await request.get(from, { maxRedirects: 0, headers: { Accept: 'text/html' } })
    expect(res.status(), from).toBe(301)
    expect(new URL(res.headers().location!, 'http://x').pathname, from).toBe(to)
  }
})

test('ID tidak ada atau bukan angka → 404', async ({ request }) => {
  for (const path of ['/berita-sekolah/999/x', '/berita-sekolah/abc/x', '/informasi-sekolah/999/x', '/program-keahlian/999/x', '/galeri-video/999/x', '/halaman-tidak-ada']) {
    const res = await request.get(path, { headers: { Accept: 'text/html' } })
    expect(res.status(), path).toBe(404)
    expect(await res.text(), path).toContain('noindex')
  }
})
