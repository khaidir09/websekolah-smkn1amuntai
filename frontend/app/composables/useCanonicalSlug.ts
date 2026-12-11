/**
 * Kalau slug di URL berbeda dengan slug kanonik, alihkan permanen (301) ke URL kanonik.
 * URL lama tetap bekerja walaupun judul berubah atau slug dibuat dengan aturan lain.
 */
export async function useCanonicalSlug(base: string, id: number | string, slug: string) {
  const route = useRoute()
  if (route.params.slug !== slug) {
    await navigateTo({ path: `${base}/${id}/${slug}`, query: route.query }, { redirectCode: 301, replace: true })
  }
}

/** Validasi `[id]` di route: hanya angka. Selain itu Nuxt merender 404. */
export function isNumericId(value: unknown): boolean {
  return typeof value === 'string' && /^\d{1,10}$/.test(value)
}
