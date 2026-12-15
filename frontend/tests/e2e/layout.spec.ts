import { expect, test } from '@playwright/test'

test('menu navigasi membuka dropdown dan berpindah halaman', async ({ page, isMobile }) => {
  await page.goto('/')
  if (isMobile) await page.getByRole('button', { name: 'Buka menu' }).click()
  await page.getByRole('button', { name: 'Publikasi' }).click()
  await page.getByRole('link', { name: 'Berita Sekolah' }).first().click()
  await expect(page).toHaveURL(/\/berita-sekolah$/)
  await expect(page.getByRole('heading', { level: 1, name: 'Berita Sekolah' })).toBeVisible()
  await page.getByRole('link', { name: 'Siswa SMKN 1 Amuntai Juara LKS Provinsi' }).click()
  await expect(page).toHaveURL(/\/berita-sekolah\/1\/siswa-smkn-1-amuntai-juara-lks-provinsi$/)
  await expect(page.getByText('Isi lengkap berita nomor 1.')).toBeVisible()
})

test('tidak ada scroll horizontal', async ({ page }) => {
  for (const path of ['/', '/berita-sekolah', '/tenaga-pendidik', '/jam-kalender-sekolah']) {
    await page.goto(path)
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)
    expect(overflow, path).toBeLessThanOrEqual(0)
  }
})

test('fokus keyboard pada kartu berita dan informasi terlihat tidak terpotong', async ({ page }) => {
  for (const [path, linkName] of [
    ['/berita-sekolah', 'Siswa SMKN 1 Amuntai Juara LKS Provinsi'],
    ['/informasi-sekolah', 'Pengumuman Libur Semester Ganjil'],
  ] as const) {
    await page.goto(path)
    const link = page.getByRole('link', { name: linkName })
    const card = link.locator('xpath=ancestor::article[1]')

    // Tekan Tab sampai tautan di dalam kartu mendapat fokus keyboard (:focus-visible).
    for (let i = 0; i < 20; i++) {
      await page.keyboard.press('Tab')
      if (await link.evaluate(el => document.activeElement === el)) break
    }

    await expect(link).toBeFocused()
    const focusInfo = await card.evaluate((article) => {
      const style = getComputedStyle(article)
      // Outline pada elemen sendiri tidak pernah dipotong oleh overflow: hidden milik elemen itu sendiri;
      // pastikan juga tidak ada leluhur dengan overflow hidden/clip yang memotong outline kartu.
      let clippedByAncestor = false
      let parent = article.parentElement
      while (parent && parent !== document.body) {
        const ps = getComputedStyle(parent)
        if (ps.overflow === 'hidden' || ps.overflow === 'clip') {
          clippedByAncestor = true
          break
        }
        parent = parent.parentElement
      }
      return {
        outlineStyle: style.outlineStyle,
        outlineWidth: Number.parseFloat(style.outlineWidth),
        clippedByAncestor,
      }
    })
    expect(focusInfo.outlineStyle, path).not.toBe('none')
    expect(focusInfo.outlineWidth, path).toBeGreaterThanOrEqual(2)
    expect(focusInfo.clippedByAncestor, path).toBe(false)
  }
})
