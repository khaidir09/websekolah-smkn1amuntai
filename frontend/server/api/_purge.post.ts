import { timingSafeEqual } from 'node:crypto'

/** Prefix kunci cache Nitro: halaman (`routeRules` swr) dan handler ber-cache (sitemap). */
const PREFIXES = ['nitro:routes', 'nitro:handlers']

function sameSecret(given: string, expected: string): boolean {
  const a = Buffer.from(given)
  const b = Buffer.from(expected)
  return a.length === b.length && timingSafeEqual(a, b)
}

/**
 * Dipanggil Laravel (listener PurgeFrontendCache) setiap kali konten publik berubah.
 * Menghapus seluruh cache halaman; situs ini kecil, jadi lebih aman daripada memetakan tabel ke path.
 */
export default defineEventHandler(async (event) => {
  const { purgeToken } = useRuntimeConfig(event)
  const given = getHeader(event, 'x-purge-token') ?? ''
  if (!purgeToken || !sameSecret(given, purgeToken)) {
    throw createError({ statusCode: 401, statusMessage: 'Unauthorized' })
  }

  const storage = useStorage('cache')
  const keys = (await Promise.all(PREFIXES.map(p => storage.getKeys(p)))).flat()
  await Promise.all(keys.map(key => storage.removeItem(key)))

  setResponseHeader(event, 'Cache-Control', 'no-store')
  return { purged: keys.length }
})
