const TIME_ZONE = 'Asia/Makassar'

const dateFmt = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric', timeZone: TIME_ZONE })
const dateOnlyFmt = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' })

/** Tanggal ISO dari API → "11 Desember 2026" (WITA, sama di server dan browser). */
export function formatDate(value: string | null | undefined): string {
  if (!value) return ''
  const date = new Date(value)
  return Number.isNaN(date.getTime()) ? value : dateFmt.format(date)
}

/** Tanggal kalender tanpa jam ("2026-12-11") → "Jumat, 11 Desember 2026". Format lain dikembalikan apa adanya. */
export function formatCalendarDate(value: string | null | undefined): string {
  if (!value) return ''
  const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value.trim())
  if (!match) return value
  return dateOnlyFmt.format(new Date(Date.UTC(Number(match[1]), Number(match[2]) - 1, Number(match[3]))))
}

/** Hanya URL embed YouTube yang boleh jadi `src` iframe; selalu lewat youtube-nocookie (tanpa cookie pihak ketiga). */
export function safeYoutubeEmbed(url: string | null | undefined): string | null {
  if (!url) return null
  try {
    const parsed = new URL(url)
    const okHost = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com'].includes(parsed.hostname)
    if (parsed.protocol !== 'https:' || !okHost || !parsed.pathname.startsWith('/embed/')) return null
    parsed.hostname = 'www.youtube-nocookie.com'
    return parsed.toString()
  }
  catch {
    return null
  }
}

/** Nomor WhatsApp lokal ("0812…") → tautan wa.me internasional. */
export function whatsappLink(phone: string | null | undefined): string | null {
  const digits = (phone ?? '').replace(/\D/g, '')
  if (digits.length < 6) return null
  return `https://wa.me/${digits.startsWith('0') ? `62${digits.slice(1)}` : digits}`
}

/** `?page=` dari query → bilangan bulat ≥ 1. */
export function pageFromQuery(value: unknown): number {
  const n = Number.parseInt(String(Array.isArray(value) ? value[0] : value ?? '1'), 10)
  return Number.isFinite(n) && n > 0 ? Math.min(n, 10_000) : 1
}

/** Potong teks polos untuk meta description. */
export function truncate(text: string | null | undefined, max = 160): string {
  const clean = (text ?? '').replace(/\s+/g, ' ').trim()
  return clean.length <= max ? clean : `${clean.slice(0, max - 1).trimEnd()}…`
}

/** Ekstrak teks polos dari HTML (meta description). */
export function stripHtml(html: string | null | undefined): string {
  return (html ?? '').replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/\s+/g, ' ').trim()
}
