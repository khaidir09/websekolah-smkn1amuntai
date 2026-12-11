import type { UseFetchOptions } from 'nuxt/app'

/** Base URL API: alamat internal saat SSR, alamat publik di browser. */
export function useApiBase(): string {
  const config = useRuntimeConfig()
  return import.meta.server ? config.apiBase : config.public.apiBase
}

/** `useFetch` ke API Laravel `/api/v1`. */
export function useApi<T>(path: string | (() => string), options: UseFetchOptions<T> = {}) {
  return useFetch(path, {
    baseURL: useApiBase(),
    headers: { Accept: 'application/json' },
    ...options,
  } as UseFetchOptions<T>)
}

/**
 * Ambil data wajib halaman. API 404 → halaman 404; galat lain → 503,
 * supaya SWR tidak menyimpan halaman kosong.
 */
export async function useApiOrFail<T>(path: string | (() => string), notFoundMessage = 'Halaman tidak ditemukan', options: UseFetchOptions<T> = {}) {
  const result = await useApi<T>(path, options)
  const error = result.error.value
  if (error) {
    const status = error.statusCode === 404 ? 404 : 503
    throw createError({
      statusCode: status,
      statusMessage: status === 404 ? notFoundMessage : 'Layanan sedang tidak tersedia',
      // 404 tidak dianggap fatal supaya log server tidak penuh stack trace dari crawler.
      fatal: status !== 404,
    })
  }
  return result as typeof result & { data: Ref<T> }
}
