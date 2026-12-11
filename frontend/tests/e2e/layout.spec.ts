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
