import { expect, test, type Page } from '@playwright/test'

const API = 'http://localhost:8788/api/v1'

async function login(page: Page, email: string, redirect?: string) {
  await page.goto(redirect ? `/login?redirect=${encodeURIComponent(redirect)}` : '/login')
  await page.getByLabel('Email').fill(email)
  await page.getByLabel('Password').fill('password')
  await page.getByRole('button', { name: 'Masuk' }).click()
}

test.describe('tamu', () => {
  for (const path of ['/siswa/dashboard', '/siswa/informasi-pribadi', '/TAS/akun-saya', '/e-learning/3', '/download']) {
    test(`${path} → /login`, async ({ page }) => {
      await page.goto(path)
      await expect(page).toHaveURL(/\/login\?/)
      expect(new URL(page.url()).searchParams.get('redirect')).toBe(path)
      await expect(page.getByRole('heading', { name: 'Masuk' })).toBeVisible()
    })
  }

  test('halaman akun tidak di-cache dan tidak diindeks', async ({ request }) => {
    const res = await request.get('/siswa/dashboard')
    expect(res.headers()['cache-control']).toBe('no-store')
    expect(res.headers()['x-robots-tag']).toContain('noindex')
  })

  test('API /me menolak tamu dengan 401', async ({ request }) => {
    expect((await request.get(`${API}/me/profile`)).status()).toBe(401)
  })

  test('navbar publik menampilkan tombol Masuk tanpa memanggil /me', async ({ page }) => {
    const calls: string[] = []
    page.on('request', r => r.url().includes('/api/v1/me') && calls.push(r.url()))
    await page.goto('/')
    await expect(page.getByRole('link', { name: 'Masuk' })).toBeVisible()
    expect(calls).toEqual([])
  })
})

test('login salah menampilkan galat', async ({ page }) => {
  await page.goto('/login')
  await page.getByLabel('Email').fill('siswa@example.test')
  await page.getByLabel('Password').fill('salah')
  await page.getByRole('button', { name: 'Masuk' }).click()
  await expect(page.getByText('Email atau password salah.')).toBeVisible()
})

test('siswa login → dashboard, navbar berubah, logout', async ({ page }) => {
  await login(page, 'siswa@example.test')
  await expect(page).toHaveURL(/\/siswa\/dashboard$/)
  await expect(page.getByRole('heading', { name: 'Dashboard Siswa' })).toBeVisible()
  await expect(page.getByText('XII TKJ 1')).toBeVisible()
  await expect(page.getByText('Bu Wali')).toBeVisible()

  await page.goto('/')
  await expect(page.getByRole('link', { name: 'Akun Saya' })).toBeVisible()

  await page.goto('/siswa/dashboard')
  await page.getByRole('button', { name: 'Keluar' }).click()
  await expect(page).toHaveURL(/\/login$/)
  await page.goto('/siswa/dashboard')
  await expect(page).toHaveURL(/\/login\?redirect=/)
})

test('redirect setelah login hanya ke path lokal', async ({ page }) => {
  await login(page, 'siswa@example.test', '//evil.test/x')
  await expect(page).toHaveURL(/localhost:3210\/siswa\/dashboard$/)
})

test('redirect setelah login kembali ke halaman asal', async ({ page }) => {
  await page.goto('/download')
  await expect(page).toHaveURL(/\/login\?redirect=/)
  await page.getByLabel('Email').fill('siswa@example.test')
  await page.getByLabel('Password').fill('password')
  await page.getByRole('button', { name: 'Masuk' }).click()
  await expect(page).toHaveURL(/\/download$/)
  await expect(page.getByText('Formulir PIP 2026')).toBeVisible()
  await expect(page.getByRole('link', { name: /Formulir PIP 2026/ })).toHaveAttribute('href', `${API}/downloads/1/file`)
})

test('TAS tidak bisa membuka halaman siswa', async ({ page }) => {
  await login(page, 'tas@example.test')
  await expect(page).toHaveURL(/\/TAS\/akun-saya$/)
  await page.goto('/siswa/informasi-pribadi')
  await expect(page).toHaveURL(/\/TAS\/akun-saya$/)
  await expect(page.getByText('19870101')).toBeVisible()
})

test('guru diarahkan ke panel guru', async ({ page }) => {
  await page.route('http://localhost:8788/guru', route => route.fulfill({ status: 200, body: 'panel guru' }))
  await login(page, 'guru@example.test')
  await expect(page).toHaveURL('http://localhost:8788/guru')
})

test('siswa belum terverifikasi diarahkan ke verifikasi email dan bisa kirim ulang', async ({ page }) => {
  await login(page, 'baru@example.test')
  await expect(page).toHaveURL(/\/verifikasi-email\?redirect=/)
  await page.getByRole('button', { name: 'Kirim ulang tautan verifikasi' }).click()
  await expect(page.getByText('Tautan verifikasi baru sudah dikirim')).toBeVisible()
  // Akun saya tetap bisa dibuka untuk memperbaiki email.
  await page.getByRole('link', { name: 'Ganti email di Akun Saya' }).click()
  await expect(page.getByRole('heading', { name: 'Akun Saya' })).toBeVisible()
})

test('tautan verifikasi dari email memverifikasi akun', async ({ page }) => {
  await login(page, 'baru@example.test')
  await expect(page).toHaveURL(/\/verifikasi-email/)
  await page.goto(`/verifikasi-email?url=${encodeURIComponent(`${API}/auth/email/verify/2/abc?expires=1&signature=ok`)}`)
  await expect(page.getByText('sudah terverifikasi')).toBeVisible()
  await page.getByRole('link', { name: 'Lanjutkan' }).click()
  await expect(page).toHaveURL(/\/siswa\/dashboard$/)
})

test('tautan verifikasi ke host lain ditolak', async ({ page }) => {
  await login(page, 'baru@example.test')
  await expect(page).toHaveURL(/\/verifikasi-email/)
  await page.goto(`/verifikasi-email?url=${encodeURIComponent('https://evil.test/api/v1/auth/email/verify/2/abc')}`)
  await expect(page.getByText('tidak valid atau sudah kedaluwarsa')).toBeVisible()
})

test('reset password lalu kembali ke login', async ({ page }) => {
  await page.goto('/reset-password?token=token-valid&email=siswa%40example.test')
  await page.getByLabel('Password baru', { exact: true }).fill('rahasia-baru-1')
  await page.getByLabel('Ulangi password baru').fill('rahasia-baru-1')
  await page.getByRole('button', { name: 'Simpan password' }).click()
  await expect(page).toHaveURL(/\/login\?reset=1/)
  await expect(page.getByText('Password berhasil disimpan')).toBeVisible()
})

test('reset password dengan token salah', async ({ page }) => {
  await page.goto('/reset-password?token=salah&email=siswa%40example.test')
  await page.getByLabel('Password baru', { exact: true }).fill('rahasia-baru-1')
  await page.getByLabel('Ulangi password baru').fill('rahasia-baru-1')
  await page.getByRole('button', { name: 'Simpan password' }).click()
  await expect(page.getByRole('alert')).toContainText('Token reset password tidak valid')
})

test('lupa password menampilkan pesan generik', async ({ page }) => {
  await page.goto('/lupa-password')
  await page.getByLabel('Email').fill('siapa@example.test')
  await page.getByRole('button', { name: 'Kirim tautan' }).click()
  await expect(page.getByRole('status')).toContainText('Jika email terdaftar')
})

test('e-learning: daftar materi dengan paginasi dan 404', async ({ page }) => {
  await login(page, 'siswa@example.test')
  await expect(page).toHaveURL(/dashboard/)
  await page.goto('/e-learning/3')
  await expect(page.getByRole('heading', { name: 'Desain Grafis' })).toBeVisible()
  await expect(page.getByRole('cell', { name: 'Materi Desain 1', exact: true })).toBeVisible()
  await page.getByRole('link', { name: '2', exact: true }).click()
  await expect(page).toHaveURL(/page=2/)
  await expect(page.getByRole('cell', { name: 'Materi Desain 21' })).toBeVisible()

  await page.goto('/e-learning/99')
  await expect(page.getByRole('heading', { name: 'Halaman tidak ditemukan' })).toBeVisible()
})

test('halaman publik e-learning tetap SSR dan bisa diindeks', async ({ request }) => {
  const res = await request.get('/e-learning')
  expect(res.status()).toBe(200)
  expect(res.headers()['x-robots-tag']).toBeUndefined()
  expect(await res.text()).toContain('Desain Grafis')
})

test.describe('mobile 375 px', () => {
  test.use({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true })

  test('siswa membuka informasi pribadi (hanya baca) dan menyimpan akun saya', async ({ page }) => {
    await login(page, 'siswa@example.test')
    await expect(page).toHaveURL(/dashboard/)

    await page.getByRole('link', { name: 'Informasi Pribadi' }).click()
    await expect(page.getByRole('heading', { name: 'Data Peserta Didik' })).toBeVisible()
    await expect(page.getByText('6308000000000001')).toBeVisible()
    await expect(page.getByText('KABUPATEN HULU SUNGAI UTARA').first()).toBeVisible()
    await expect(page.getByText('Ahmad Ayah')).toBeVisible()
    await expect(page.locator('main input, main select, main textarea')).toHaveCount(0)
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(375)

    await page.getByRole('link', { name: 'Akun Saya' }).click()
    await expect(page.getByLabel('Alamat email')).toHaveValue('siswa@example.test')
    await page.getByLabel('Alamat email').fill('siti.baru@example.test')
    await page.locator('#akun-email-pw').fill('salah')
    await page.getByRole('button', { name: 'Simpan email' }).click()
    await expect(page.getByText('Password saat ini salah.')).toBeVisible()

    await page.locator('#akun-email-pw').fill('password')
    await page.getByRole('button', { name: 'Simpan email' }).click()
    await expect(page.getByRole('status').filter({ hasText: 'Email disimpan' })).toContainText('siti.baru@example.test')
    await expect(page.getByText('Email belum terverifikasi')).toBeVisible()
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(375)
  })

  test('siswa mengganti password dan foto profil', async ({ page }) => {
    await login(page, 'siswa@example.test')
    await expect(page).toHaveURL(/dashboard/)
    await page.goto('/siswa/akun-saya')
    await page.locator('#pw-current').fill('password')
    await page.locator('#pw-new').fill('rahasia-baru-1')
    await page.locator('#pw-confirm').fill('rahasia-baru-1')
    await page.getByRole('button', { name: 'Ganti password' }).click()
    await expect(page.getByText('Password berhasil diganti.')).toBeVisible()

    await page.goto('/siswa/foto-profil')
    await page.getByLabel('Pilih foto').setInputFiles({ name: 'a.svg', mimeType: 'image/svg+xml', buffer: Buffer.from('<svg/>') })
    await expect(page.getByText('Foto harus berformat JPG, PNG, atau WebP.')).toBeVisible()
    await expect(page.getByRole('button', { name: 'Simpan foto' })).toBeDisabled()

    const png = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=', 'base64')
    await page.getByLabel('Pilih foto').setInputFiles({ name: 'a.png', mimeType: 'image/png', buffer: png })
    await page.getByRole('button', { name: 'Simpan foto' }).click()
    await expect(page.getByText('Foto profil berhasil diganti.')).toBeVisible()
    await expect(page.getByTestId('avatar-preview')).toHaveAttribute('src', /storage\/assets\/user\/avatar\.png/)
  })

  test('e-learning tampil sebagai kartu di mobile', async ({ page }) => {
    await login(page, 'siswa@example.test')
    await expect(page).toHaveURL(/dashboard/)
    await page.goto('/e-learning/3')
    await expect(page.getByRole('table')).toBeHidden()
    await expect(page.getByRole('listitem').getByText('Materi Desain 1', { exact: true })).toBeVisible()
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(375)
  })
})

test('sesi habis di halaman akun → kembali ke login', async ({ page, context }) => {
  await login(page, 'siswa@example.test')
  await expect(page).toHaveURL(/dashboard/)
  await context.clearCookies({ name: 'mock_session' })
  await page.getByRole('link', { name: 'Informasi Pribadi' }).click()
  await expect(page).toHaveURL(/\/login\?redirect=%2Fsiswa%2Finformasi-pribadi|\/login\?redirect=\/siswa\/informasi-pribadi/)
})
