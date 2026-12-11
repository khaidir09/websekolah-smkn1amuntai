import { expect, test } from '@playwright/test'

test('pencarian guru memakai query string dan paginasi', async ({ page }) => {
  await page.goto('/tenaga-pendidik')
  await expect(page.getByRole('heading', { name: 'Guru A' })).toBeVisible()
  await expect(page.getByRole('link', { name: '2', exact: true })).toBeVisible()
  await page.getByLabel('Cari nama guru').fill('Guru K')
  await page.getByRole('button', { name: 'Cari' }).click()
  await expect(page).toHaveURL(/search=Guru\+K|search=Guru%20K/)
  await expect(page.getByRole('heading', { name: 'Guru K' })).toBeVisible()
  await expect(page.getByRole('heading', { name: 'Guru A' })).toHaveCount(0)
})

test('data pribadi pegawai tidak tampil', async ({ page }) => {
  await page.goto('/tenaga-pendidik')
  const text = await page.locator('main').innerText()
  expect(text).not.toMatch(/alamat|no\.? ?hp|telepon/i)
})

test('form saran mengirim data ke API', async ({ page, request }) => {
  await page.goto('/saran')
  await page.getByLabel('Nama').fill('Orang Tua Siswa')
  await page.getByLabel('Tidak bersedia mencantumkan nomor').check()
  await page.getByLabel('Keluhan / Saran').fill('Mohon perbaiki kanopi parkiran.')
  await page.getByRole('button', { name: 'Kirim' }).click()
  await expect(page.getByRole('status')).toContainText('saran Anda sudah kami terima')
  const log = await (await request.get('http://localhost:8788/__requests')).json() as Array<{ body: Record<string, string> }>
  expect(log.at(-1)!.body).toMatchObject({ name: 'Orang Tua Siswa', phone_number: 'Tidak ada', saran: 'Mohon perbaiki kanopi parkiran.' })
})

test('form saran menampilkan galat validasi 422', async ({ page }) => {
  await page.goto('/saran')
  await page.getByLabel('Nama').fill('Tanpa Isi')
  await page.getByLabel('Nomor HP / WA').fill('08123456789')
  await page.getByRole('button', { name: 'Kirim' }).click()
  await expect(page.getByRole('alert')).toContainText('Periksa kembali')
  await expect(page.getByText('Kolom saran wajib diisi.')).toBeVisible()
})

test('tab program keahlian di beranda', async ({ page }) => {
  await page.goto('/')
  const tab = page.getByRole('tab', { name: 'Teknik Jaringan Komputer dan Telekomunikasi' })
  await tab.click()
  await expect(tab).toHaveAttribute('aria-selected', 'true')
  await expect(page.locator('#panel-kompetensi-2')).toBeVisible()
  await expect(page.locator('#panel-kompetensi-1')).toBeHidden()
})
