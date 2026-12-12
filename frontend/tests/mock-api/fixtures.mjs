/** Data tiruan berbentuk sama dengan API Laravel /api/v1 (docs/api/openapi.json). */
const ts = (d) => `2026-${d}T02:00:00.000000Z`
const API_ORIGIN = `http://localhost:${process.env.MOCK_API_PORT ?? 8787}`
export const IMG = `${API_ORIGIN}/storage/assets/sample.png`

export const news = Array.from({ length: 8 }, (_, i) => {
  const id = i + 1
  return {
    id,
    title: id === 1 ? 'Siswa SMKN 1 Amuntai Juara LKS Provinsi' : `Berita Sekolah Nomor ${id}`,
    slug: id === 1 ? 'siswa-smkn-1-amuntai-juara-lks-provinsi' : `berita-sekolah-nomor-${id}`,
    excerpt: `Ringkasan berita nomor ${id}.`,
    photo_url: IMG,
    description: `<p>Isi lengkap berita nomor ${id}.</p>`,
    link_facebook: null,
    created_at: ts(`12-${String(10 - i).padStart(2, '0')}`),
    updated_at: ts(`12-${String(10 - i).padStart(2, '0')}`),
  }
})

export const informations = Array.from({ length: 3 }, (_, i) => ({
  id: i + 1,
  title: i === 0 ? 'Pengumuman Libur Semester Ganjil' : `Informasi Nomor ${i + 1}`,
  slug: i === 0 ? null : `informasi-nomor-${i + 1}`,
  excerpt: `Ringkasan informasi ${i + 1}.`,
  document_url: null,
  description: `<p>Isi informasi ${i + 1}.</p>`,
  created_at: ts('12-01'),
  updated_at: ts('12-01'),
}))

export const competencies = [
  { id: 1, name: 'Desain Komunikasi Visual', slug: 'desain-komunikasi-visual', description: '<p>DKV mempelajari desain grafis.</p>', muatan: '<ul><li>Desain grafis</li></ul>', prospek: '<p>Desainer</p>', galleries: [{ id: 1, photo_url: IMG }], teachers: [{ id: 10, name: 'Budi Guru', avatar_url: null }] },
  { id: 2, name: 'Teknik Jaringan Komputer dan Telekomunikasi', slug: 'teknik-jaringan-komputer-dan-telekomunikasi', description: '<p>TJKT.</p>', muatan: null, prospek: null, galleries: [], teachers: [] },
]

export const videoCategories = [{ id: 1, name: 'Profil Sekolah', slug: 'profil-sekolah', videos_count: 1, videos: [{ id: 1, name: 'Video Profil', embed_url: 'https://www.youtube.com/embed/W4TqLSwGhtQ' }] }]

const employees = (prefix, n) => Array.from({ length: n }, (_, i) => ({ id: 100 + i, name: `${prefix} ${String.fromCharCode(65 + i)}`, nip: i % 2 ? null : `19800101200${i}`, status_pegawai: i % 2 ? 'PPPK' : 'PNS', avatar_url: null }))
export const teachers = employees('Guru', 12)
export const staff = employees('Staf', 3)

export const achievements = [{ id: 1, name: 'Juara 1 LKS Web Technologies', tingkat: 'Provinsi', year: '2026', photo_url: IMG }]
export const agendas = [{ id: 1, name: 'Ujian Akhir Semester', date: '2026-12-14', time: '07.30 - 12.00', location: 'Ruang Kelas' }]
export const facilities = [{ id: 1, name: 'Laboratorium Komputer', slug: 'laboratorium-komputer', description: '<p>3 lab komputer.</p>', galleries: [{ id: 1, photo_url: IMG }] }]
export const extracurriculars = [{ id: 1, name: 'Pramuka', mentor: 'Pak Andi', phone: '081234567890', photo_url: IMG }]
export const courses = [
  { id: 1, name: 'Pendidikan Agama', category: 'Muatan Nasional' },
  { id: 2, name: 'Bahasa Banjar', category: 'Muatan Kewilayahan' },
  { id: 3, name: 'Desain Grafis', category: 'Kompetensi Keahlian' },
]
export const banners = [{ id: 1, title: 'PPDB 2027', url: null, photo_url: IMG }]

export const pages = {
  sambutan: { sambutan: '<p>Assalamualaikum, selamat datang di website SMK Negeri 1 Amuntai.</p>', photo_url: IMG, updated_at: ts('11-01') },
  'visi-misi': { visi: '<p>Menjadi SMK unggul.</p>', misi: '<ol><li>Misi satu</li></ol>', tujuan: '<p>Tujuan.</p>', sasaran: '<p>Sasaran.</p>', updated_at: ts('11-01') },
  'tata-tertib': { document_url: `${API_ORIGIN}/storage/assets/tata-tertib.pdf`, updated_at: ts('11-01') },
  sejarah: [{ id: 1, year: '1965', description: '<p>Sekolah berdiri.</p>' }],
  struktur: [{ id: 1, jabatan: 'Kepala Sekolah', person: { id: 1, name: 'Kepala Sekolah Contoh', avatar_url: null } }],
}

export const home = {
  banners,
  competencies: competencies.map(({ id, name, slug, muatan, prospek }) => ({ id, name, slug, muatan, prospek, cover_photo_url: IMG })),
  extracurriculars,
  informations: informations.map(({ description, ...rest }) => rest),
  news: news.slice(0, 3).map(({ description, link_facebook, ...rest }) => rest),
  achievements,
  students: {
    total: 18,
    updated_at: '2026-12-12T11:36:52+08:00',
    grades: ['X', 'XI', 'XII'].map(grade => ({ grade, total: 6, majors: ['DKV', 'TJKT', 'MPLB', 'AKT', 'Tek. Farmasi', 'Bisnis Digital'].map(label => ({ label, total: 1 })) })),
  },
  employees: {
    guru: { total: 12, by_status: { PNS: 6, PPPK: 6, 'Kontrak Provinsi': 0, 'Honor Sekolah': 0 } },
    tas: { total: 3, by_status: { PNS: 2, PPPK: 1, 'Kontrak Provinsi': 0, 'Honor Sekolah': 0 } },
  },
}
