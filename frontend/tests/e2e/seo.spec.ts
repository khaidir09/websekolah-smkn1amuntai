import { expect, test } from '@playwright/test'

test('detail berita punya meta sosial dan JSON-LD NewsArticle', async ({ request }) => {
  const html = await (await request.get('/berita-sekolah/1/siswa-smkn-1-amuntai-juara-lks-provinsi', { headers: { Accept: 'text/html' } })).text()
  expect(html).toContain('<meta property="og:title" content="Siswa SMKN 1 Amuntai Juara LKS Provinsi">')
  expect(html).toContain('<meta property="og:type" content="article">')
  expect(html).toMatch(/<meta property="og:image" content="https?:\/\/[^"]+">/)
  expect(html).toContain('<meta name="twitter:card" content="summary_large_image">')
  const ld = [...html.matchAll(/<script type="application\/ld\+json"[^>]*>(.*?)<\/script>/g)].map(m => JSON.parse(m[1]!))
  expect(ld.map(x => x['@type'])).toEqual(expect.arrayContaining(['EducationalOrganization', 'NewsArticle']))
})

test('halaman tanpa gambar memakai og-default absolut', async ({ request }) => {
  const html = await (await request.get('/visi-misi-sekolah', { headers: { Accept: 'text/html' } })).text()
  expect(html).toContain('<meta property="og:image" content="https://www.smkn1amuntai.sch.id/images/og-default.png">')
  expect(html).toMatch(/<html\s+lang="id"/)
})

test('sitemap berisi halaman statis dan konten dinamis', async ({ request }) => {
  const res = await request.get('/sitemap.xml')
  expect(res.status()).toBe(200)
  const xml = await res.text()
  for (const loc of [
    'https://www.smkn1amuntai.sch.id/',
    'https://www.smkn1amuntai.sch.id/tenaga-pendidik',
    'https://www.smkn1amuntai.sch.id/berita-sekolah/8/berita-sekolah-nomor-8',
    'https://www.smkn1amuntai.sch.id/informasi-sekolah/1/pengumuman-libur-semester-ganjil',
    'https://www.smkn1amuntai.sch.id/program-keahlian/2/teknik-jaringan-komputer-dan-telekomunikasi',
    'https://www.smkn1amuntai.sch.id/galeri-video/1/profil-sekolah',
  ]) expect(xml, loc).toContain(`<loc>${loc}</loc>`)
  expect(xml).not.toContain('/api/')
  expect(xml).not.toContain('halaman-tidak-ada')
})

test('robots.txt menunjuk sitemap situs', async ({ request }) => {
  const text = await (await request.get('/robots.txt')).text()
  expect(text).toContain('Sitemap: https://www.smkn1amuntai.sch.id/sitemap.xml')
  expect(text).toContain('Disallow: /api/')
})

test('halaman publik memakai cache SWR', async ({ request }) => {
  const res = await request.get('/berita-sekolah', { headers: { Accept: 'text/html' } })
  expect(res.headers()['cache-control']).toContain('s-maxage=60')
})

test('purge cache butuh token yang benar', async ({ request }) => {
  expect((await request.post('/api/_purge')).status()).toBe(401)
  expect((await request.post('/api/_purge', { headers: { 'X-Purge-Token': 'salah' } })).status()).toBe(401)
  await request.get('/agenda-sekolah', { headers: { Accept: 'text/html' } })
  const ok = await request.post('/api/_purge', { headers: { 'X-Purge-Token': 'token-e2e' } })
  expect(ok.status()).toBe(200)
  expect((await ok.json()).purged).toBeGreaterThanOrEqual(0)
})
