/**
 * Mock API /api/v1 untuk Playwright dan pengembangan tanpa Laravel.
 * Jalankan: node tests/mock-api/server.mjs (port MOCK_API_PORT, default 8787).
 * GET /__requests mengembalikan log request (untuk memeriksa body POST /suggestions).
 */
import { createServer } from 'node:http'
import { createAccountHandler } from './account.mjs'
import * as f from './fixtures.mjs'

const PORT = Number(process.env.MOCK_API_PORT ?? 8787)
const PREFIX = '/api/v1'
const log = []
let counter = 0
const PNG = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=', 'base64')

function paginate(rows, url, defaultPer) {
  const per = Math.min(Math.max(Number(url.searchParams.get('per_page') ?? defaultPer), 1), 50)
  const page = Math.max(Number(url.searchParams.get('page') ?? 1), 1)
  const last = Math.max(Math.ceil(rows.length / per), 1)
  const data = rows.slice((page - 1) * per, page * per)
  return {
    data,
    links: { first: null, last: null, prev: null, next: null },
    meta: { current_page: page, last_page: last, per_page: per, total: rows.length, from: data.length ? (page - 1) * per + 1 : null, to: data.length ? (page - 1) * per + data.length : null },
  }
}

const list = ({ description, link_facebook, ...rest }) => rest

const routes = [
  [/^\/home$/, () => ({ data: f.home })],
  [/^\/news$/, (u) => paginate(f.news.map(list), u, 6)],
  [/^\/news\/(\d+)$/, (u, [id]) => f.news.find(n => n.id === +id) && { data: f.news.find(n => n.id === +id) }],
  [/^\/informations$/, (u) => paginate(f.informations.map(list), u, 10)],
  [/^\/informations\/(\d+)$/, (u, [id]) => f.informations.find(n => n.id === +id) && { data: f.informations.find(n => n.id === +id) }],
  [/^\/agendas$/, (u) => paginate(f.agendas, u, 20)],
  [/^\/achievements$/, (u) => paginate(f.achievements, u, 9)],
  [/^\/facilities$/, (u) => paginate(f.facilities, u, 20)],
  [/^\/extracurriculars$/, (u) => paginate(f.extracurriculars, u, 20)],
  [/^\/courses$/, (u) => paginate(f.courses, u, 50)],
  [/^\/competencies$/, () => ({ data: f.competencies.map(({ teachers, ...c }) => c) })],
  [/^\/competencies\/(\d+)$/, (u, [id]) => f.competencies.find(c => c.id === +id) && { data: f.competencies.find(c => c.id === +id) }],
  [/^\/videos$/, () => ({ data: f.videoCategories.map(({ videos, ...c }) => c) })],
  [/^\/videos\/(\d+)$/, (u, [id]) => f.videoCategories.find(c => c.id === +id) && { data: f.videoCategories.find(c => c.id === +id) }],
  [/^\/teachers$/, (u) => paginate(f.teachers.filter(t => t.name.toLowerCase().includes((u.searchParams.get('search') ?? '').toLowerCase())), u, 10)],
  [/^\/staff$/, (u) => paginate(f.staff.filter(t => t.name.toLowerCase().includes((u.searchParams.get('search') ?? '').toLowerCase())), u, 10)],
  [/^\/pages\/(sambutan|visi-misi|tata-tertib|sejarah|struktur)$/, (u, [name]) => ({ data: f.pages[name] })],
]

function send(res, status, body, headers = {}) {
  if (status === 204) {
    res.writeHead(status, headers)
    return res.end()
  }
  res.writeHead(status, { 'Content-Type': 'application/json', ...headers })
  res.end(JSON.stringify(body))
}

const account = createAccountHandler({ send, paginate, prefix: PREFIX, origin: `http://localhost:${PORT}` })

createServer(async (req, res) => {
  const url = new URL(req.url, `http://localhost:${PORT}`)
  // CORS dengan kredensial (cookie), seperti config/cors.php: origin dipantulkan, bukan '*'.
  res.setHeader('Access-Control-Allow-Origin', req.headers.origin ?? '*')
  res.setHeader('Access-Control-Allow-Credentials', 'true')
  res.setHeader('Vary', 'Origin')
  if (req.method === 'OPTIONS') {
    return send(res, 204, null, {
      'Access-Control-Allow-Methods': 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
      'Access-Control-Allow-Headers': req.headers['access-control-request-headers'] ?? '*',
    })
  }
  if (await account(req, res, url) !== false) return
  if (url.pathname.startsWith('/storage/')) {
    res.writeHead(200, { 'Content-Type': 'image/png' })
    return res.end(PNG)
  }
  if (url.pathname === '/__requests') return send(res, 200, log)
  counter++
  if (!url.pathname.startsWith(PREFIX)) return send(res, 404, { message: 'Not Found' })
  const path = url.pathname.slice(PREFIX.length) || '/'

  if (req.method === 'POST' && path === '/suggestions') {
    let raw = ''
    for await (const chunk of req) raw += chunk
    const body = JSON.parse(raw || '{}')
    log.push({ path, body })
    const errors = {}
    for (const field of ['name', 'phone_number', 'saran']) if (!body[field]) errors[field] = [`Kolom ${field} wajib diisi.`]
    if (Object.keys(errors).length) return send(res, 422, { message: 'Invalid', errors })
    return send(res, 201, { message: 'Terima kasih, saran Anda sudah kami terima.' })
  }

  if (req.method === 'GET') {
    for (const [pattern, handler] of routes) {
      const match = pattern.exec(path)
      if (match) {
        const body = handler(url, match.slice(1))
        return body ? send(res, 200, body) : send(res, 404, { message: 'Not Found' })
      }
    }
  }
  return send(res, 404, { message: 'Not Found' })
}).listen(PORT, () => console.log(`mock api on http://localhost:${PORT}${PREFIX}`))
