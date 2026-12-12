import { describe, expect, it } from 'vitest'
import { formatCalendarDate, formatDate, pageFromQuery, safeYoutubeEmbed, stripHtml, truncate, whatsappLink } from '~/utils/format'
import { groupStudents } from '~/utils/students'
import { isActivePath } from '~/utils/navigation'
import { canonicalSlug, slugify } from '../../shared/utils/slug'

describe('slugify', () => {
  it('meniru Str::slug Laravel', () => {
    expect(slugify('Siswa SMKN 1 Amuntai Juara LKS Provinsi!')).toBe('siswa-smkn-1-amuntai-juara-lks-provinsi')
    expect(slugify('  Lambang & Lagu — Mars  ')).toBe('lambang-lagu-mars')
    expect(slugify('Café déjà vu')).toBe('cafe-deja-vu')
    expect(slugify('email@sekolah')).toBe('email-at-sekolah')
  })

  it('canonicalSlug memakai slug API, lalu judul, lalu "detail"', () => {
    expect(canonicalSlug('slug-db', 'Judul Lain')).toBe('slug-db')
    expect(canonicalSlug(null, 'Judul Berita')).toBe('judul-berita')
    expect(canonicalSlug('  ', '!!!')).toBe('detail')
  })
})

describe('format', () => {
  it('formatDate memakai WITA dan bahasa Indonesia', () => {
    expect(formatDate('2026-12-10T17:30:00Z')).toBe('11 Desember 2026')
    expect(formatDate(null)).toBe('')
    expect(formatDate('bukan tanggal')).toBe('bukan tanggal')
  })

  it('formatCalendarDate tidak bergeser zona waktu', () => {
    expect(formatCalendarDate('2026-12-14')).toBe('Senin, 14 Desember 2026')
    expect(formatCalendarDate('14 Desember')).toBe('14 Desember')
  })

  it('safeYoutubeEmbed hanya menerima URL embed YouTube https', () => {
    expect(safeYoutubeEmbed('https://www.youtube.com/embed/abc?start=5')).toBe('https://www.youtube-nocookie.com/embed/abc?start=5')
    expect(safeYoutubeEmbed('https://www.youtube-nocookie.com/embed/abc')).toBe('https://www.youtube-nocookie.com/embed/abc')
    expect(safeYoutubeEmbed('http://www.youtube.com/embed/abc')).toBeNull()
    expect(safeYoutubeEmbed('https://evil.example/embed/abc')).toBeNull()
    expect(safeYoutubeEmbed('javascript:alert(1)')).toBeNull()
    expect(safeYoutubeEmbed('https://www.youtube.com/watch?v=abc')).toBeNull()
  })

  it('whatsappLink mengubah 08xx menjadi 628xx', () => {
    expect(whatsappLink('0812-3456-7890')).toBe('https://wa.me/6281234567890')
    expect(whatsappLink('+62 812 345')).toBe('https://wa.me/62812345')
    expect(whatsappLink('-')).toBeNull()
  })

  it('pageFromQuery selalu bilangan bulat positif', () => {
    expect(pageFromQuery('3')).toBe(3)
    expect(pageFromQuery(['2', '5'])).toBe(2)
    expect(pageFromQuery('-1')).toBe(1)
    expect(pageFromQuery('abc')).toBe(1)
    expect(pageFromQuery(undefined)).toBe(1)
    expect(pageFromQuery('999999999')).toBe(10000)
  })

  it('stripHtml dan truncate untuk meta description', () => {
    expect(stripHtml('<p>Halo&nbsp;<b>dunia</b></p>')).toBe('Halo dunia')
    expect(truncate('a'.repeat(200), 10)).toBe(`${'a'.repeat(9)}…`)
    expect(truncate('pendek')).toBe('pendek')
  })
})

describe('groupStudents', () => {
  it('menjumlah per tingkat dengan label lama', () => {
    const grades = groupStudents({ x_mm: 30, x_tkj: 20, xi_mm: 5, xii_fkk: 7 })
    expect(grades.map(g => [g.title, g.total])).toEqual([['Kelas X', 50], ['Kelas XI', 5], ['Kelas XII', 7]])
    expect(grades[0]!.rows[0]).toEqual({ label: 'DKV', value: 30 })
    expect(grades[1]!.rows[0]).toEqual({ label: 'Multimedia', value: 5 })
  })
})

describe('isActivePath', () => {
  it('mencocokkan halaman dan turunannya', () => {
    expect(isActivePath('/berita-sekolah/1/a', '/berita-sekolah')).toBe(true)
    expect(isActivePath('/berita-sekolahx', '/berita-sekolah')).toBe(false)
    expect(isActivePath('/', '/')).toBe(true)
    expect(isActivePath('/saran', '/')).toBe(false)
  })
})
