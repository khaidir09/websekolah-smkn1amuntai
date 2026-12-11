/**
 * Mock auth/akun untuk Playwright: cookie sesi + XSRF seperti Sanctum.
 * Setiap sesi punya salinan akun sendiri, jadi test paralel tidak saling mengganggu.
 */
import { randomUUID } from 'node:crypto'

const PASSWORD = 'password'
const IMG = '/storage/assets/user/avatar.png'

const classRoom = { id: 7, name: 'XII TKJ 1', competency: 'Teknik Komputer dan Jaringan', homeroom_teacher: 'Bu Wali' }
const accounts = {
  'siswa@example.test': { id: 1, name: 'Siti Siswa', status: 'Siswa', roles: ['siswa'], class_room_id: 7, email_verified: true, nisn: '0012345678', nip: null, class_room: classRoom },
  'baru@example.test': { id: 2, name: 'Budi Baru', status: 'Siswa', roles: ['siswa'], class_room_id: 7, email_verified: false, nisn: '0099999999', nip: null, class_room: classRoom },
  'tas@example.test': { id: 3, name: 'Tono TAS', status: 'TAS', roles: ['tas'], class_room_id: null, email_verified: true, nisn: null, nip: '19870101', class_room: null },
  'guru@example.test': { id: 4, name: 'Gita Guru', status: 'Guru', roles: ['guru'], class_room_id: null, email_verified: true, nisn: null, nip: '19800101', class_room: null },
}

const personalInfo = {
  editable: false,
  student: { name: 'Siti Siswa', nisn: '0012345678', nik: '6308000000000001', gender: 'Perempuan', religion: 'Islam', birth_place: 'Amuntai', birth_date: '2008-05-17', phone_number: '081234567890', kip_owner: 'Tidak' },
  origin_address: { address: 'Jl. Negara Dipa No. 1', province: 'KALIMANTAN SELATAN', regency: 'KABUPATEN HULU SUNGAI UTARA', district: 'AMUNTAI TENGAH', postal_code: '71419' },
  parent_address: { address: 'Jl. Negara Dipa No. 1', province: 'KALIMANTAN SELATAN', regency: 'KABUPATEN HULU SUNGAI UTARA', district: 'AMUNTAI TENGAH', postal_code: '71419' },
  current_address: { address: null, province: null, regency: null, district: null, postal_code: null },
  father: { name: 'Ahmad Ayah', nik: null, birth_date: null, education: 'SMA', job: 'Petani', income: '< 2 juta', phone_number: null, email: null },
  mother: { name: 'Aminah Ibu', nik: null, birth_date: null, education: 'SMP', job: 'Ibu Rumah Tangga', income: null, phone_number: null, email: null },
}

const elearnings = Array.from({ length: 23 }, (_, i) => ({
  id: i + 1, title: `Materi Desain ${i + 1}`, teacher: 'Gita Guru', class: 'XI', competency: 'Multimedia',
  published_at: '2026-12-01T08:00:00+08:00',
}))
const downloads = [
  { id: 1, name: 'Formulir PIP 2026', extension: 'pdf', published_at: '2026-12-02T08:00:00+08:00' },
  { id: 2, name: 'Jadwal Ujian Semester', extension: 'xlsx', published_at: '2026-11-20T08:00:00+08:00' },
]

const sessions = new Map() // id → { email, user }

function cookies(req) {
  return Object.fromEntries((req.headers.cookie ?? '').split(/;\s*/).filter(Boolean).map(c => {
    const i = c.indexOf('=')
    return [c.slice(0, i), decodeURIComponent(c.slice(i + 1))]
  }))
}

async function readBody(req) {
  const chunks = []
  for await (const chunk of req) chunks.push(chunk)
  const raw = Buffer.concat(chunks)
  if ((req.headers['content-type'] ?? '').includes('application/json')) return JSON.parse(raw.toString() || '{}')
  return { raw }
}

export function createAccountHandler({ send, paginate, prefix, origin }) {
  const me = s => ({ data: { ...s.user, email: s.email, avatar_url: s.user.avatar_url ?? null } })
  const fileBase = `${origin}${prefix}`

  return async function handle(req, res, url) {
    const c = cookies(req)
    const session = sessions.get(c.mock_session)
    const path = url.pathname.startsWith(prefix) ? url.pathname.slice(prefix.length) : url.pathname
    const method = req.method

    if (url.pathname === '/sanctum/csrf-cookie') {
      return send(res, 204, null, { 'Set-Cookie': `XSRF-TOKEN=${randomUUID()}; Path=/; SameSite=Lax` })
    }
    const known = /^\/(auth\/|me($|\/)|courses\/\d+\/elearnings|downloads|elearnings\/\d+\/file)/.test(path)
    if (!known) return false

    // CSRF seperti Sanctum: request yang mengubah data wajib membawa X-XSRF-TOKEN = cookie XSRF-TOKEN.
    if (method !== 'GET' && (!c['XSRF-TOKEN'] || req.headers['x-xsrf-token'] !== c['XSRF-TOKEN'])) {
      return send(res, 419, { message: 'CSRF token mismatch.' })
    }

    const body = method === 'GET' ? {} : await readBody(req)

    if (method === 'POST' && path === '/auth/login') {
      const account = accounts[String(body.email ?? '').toLowerCase()]
      if (!account || body.password !== PASSWORD) return send(res, 422, { message: 'Email atau password salah.', errors: { email: ['Email atau password salah.'] } })
      const id = randomUUID()
      sessions.set(id, { email: String(body.email).toLowerCase(), user: structuredClone(account) })
      return send(res, 200, { two_factor: false }, { 'Set-Cookie': `mock_session=${id}; Path=/; HttpOnly; SameSite=Lax` })
    }
    if (method === 'POST' && path === '/auth/forgot-password') {
      if (!body.email) return send(res, 422, { message: 'x', errors: { email: ['Kolom email wajib diisi.'] } })
      return send(res, 200, { message: 'Jika email terdaftar, kami telah mengirim tautan untuk membuat password.' })
    }
    if (method === 'POST' && path === '/auth/reset-password') {
      if (body.token !== 'token-valid') return send(res, 422, { message: 'x', errors: { email: ['Token reset password tidak valid.'] } })
      if (String(body.password ?? '').length < 8) return send(res, 422, { message: 'x', errors: { password: ['Password minimal 8 karakter.'] } })
      return send(res, 200, { message: 'Password Anda telah direset.' })
    }

    if (!session) return send(res, 401, { message: 'Unauthenticated.' })

    if (method === 'POST' && path === '/auth/logout') {
      sessions.delete(c.mock_session)
      return send(res, 204, null, { 'Set-Cookie': 'mock_session=; Path=/; Max-Age=0' })
    }
    if (method === 'POST' && path === '/auth/email/verification-notification') return send(res, 202, null)
    if (method === 'GET' && /^\/auth\/email\/verify\/\d+\/\w+$/.test(path)) {
      if (url.searchParams.get('signature') !== 'ok') return send(res, 403, { message: 'Invalid signature.' })
      session.user.email_verified = true
      return send(res, 204, null)
    }
    if (method === 'PUT' && path === '/auth/user/password') {
      if (body.current_password !== PASSWORD) return send(res, 422, { message: 'x', errors: { current_password: ['Password saat ini salah.'] } })
      if (body.password !== body.password_confirmation) return send(res, 422, { message: 'x', errors: { password: ['Konfirmasi password tidak cocok.'] } })
      return send(res, 200, null)
    }

    if (method === 'GET' && (path === '/me' || path === '/me/profile')) return send(res, 200, me(session))
    if (method === 'PUT' && path === '/me/profile') {
      if (body.current_password !== PASSWORD) return send(res, 422, { message: 'x', errors: { current_password: ['Password saat ini salah.'] } })
      const email = String(body.email ?? '').trim().toLowerCase()
      if (!email.includes('@')) return send(res, 422, { message: 'x', errors: { email: ['Format email tidak valid.'] } })
      if (email !== session.email) {
        session.email = email
        session.user.email_verified = false
      }
      return send(res, 200, me(session))
    }
    if (method === 'POST' && path === '/me/avatar') {
      session.user.avatar_url = `${origin}${IMG}`
      return send(res, 200, me(session))
    }
    if (method === 'GET' && path === '/me/personal-info') {
      if (!session.user.roles.includes('siswa')) return send(res, 403, { message: 'Halaman ini khusus siswa.' })
      if (!session.user.email_verified) return send(res, 403, { message: 'Your email address is not verified.' })
      return send(res, 200, { data: personalInfo })
    }

    if (!session.user.email_verified) return send(res, 403, { message: 'Your email address is not verified.' })
    const course = /^\/courses\/(\d+)\/elearnings$/.exec(path)
    if (method === 'GET' && course) {
      if (+course[1] !== 3) return send(res, 404, { message: 'Not Found' })
      const rows = elearnings.map(e => ({ ...e, file_url: `${fileBase}/elearnings/${e.id}/file` }))
      return send(res, 200, { ...paginate(rows, url, 20), course: { id: 3, name: 'Desain Grafis', category: 'Kompetensi Keahlian' } })
    }
    if (method === 'GET' && path === '/downloads') {
      return send(res, 200, paginate(downloads.map(d => ({ ...d, file_url: `${fileBase}/downloads/${d.id}/file` })), url, 20))
    }
    return send(res, 404, { message: 'Not Found' })
  }
}
