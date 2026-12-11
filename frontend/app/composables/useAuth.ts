import type { FetchOptions } from 'ofetch'
import type { Me } from '~/types/api'

/** Penanda (bukan rahasia) bahwa browser ini pernah login, supaya pengunjung anonim tidak memanggil /me. */
const HINT_COOKIE = 'smkn1_session_hint'
const MUTATING = new Set(['POST', 'PUT', 'PATCH', 'DELETE'])

function readCookie(name: string): string | null {
  if (import.meta.server) return null
  const match = document.cookie.split('; ').find(row => row.startsWith(`${name}=`))
  return match ? decodeURIComponent(match.slice(name.length + 1)) : null
}

export function useBackendUrl(): string {
  const config = useRuntimeConfig()
  return backendOrigin(config.public.backendUrl, config.public.apiBase)
}

/**
 * Fetch ke API dari browser dengan cookie sesi Sanctum dan header X-XSRF-TOKEN.
 * Hanya dipakai di halaman yang dirender di klien (halaman akun `ssr: false`).
 */
export function useApiClient() {
  const config = useRuntimeConfig()
  const backend = useBackendUrl()
  const hint = useCookie(HINT_COOKIE, { path: '/', sameSite: 'lax', maxAge: 60 * 60 * 24 * 30 })
  const user = useState<Me | null>('auth-user', () => null)
  const router = useRouter()

  async function csrf() {
    await $fetch('/sanctum/csrf-cookie', { baseURL: backend, credentials: 'include' })
  }

  /** Request tanpa penanganan 401 (dipakai fetchUser; middleware yang memutuskan redirect). */
  async function send<T>(path: string, options: FetchOptions<'json'> = {}, retried = false): Promise<T> {
    const method = (options.method ?? 'GET').toUpperCase()
    if (MUTATING.has(method) && !readCookie('XSRF-TOKEN')) await csrf()
    const token = readCookie('XSRF-TOKEN')
    try {
      return await $fetch<T>(path, {
        baseURL: config.public.apiBase,
        credentials: 'include',
        ...options,
        method: method as FetchOptions['method'],
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(token ? { 'X-XSRF-TOKEN': token } : {}),
          ...(options.headers as Record<string, string> | undefined),
        },
      } as never)
    }
    catch (error) {
      const status = (error as { statusCode?: number }).statusCode
      if (status === 401) {
        user.value = null
        hint.value = null
      }
      // Token CSRF kedaluwarsa (419): ambil ulang sekali lalu ulangi request.
      if (status === 419 && !retried) {
        await csrf()
        return send<T>(path, options, true)
      }
      throw error
    }
  }

  /** Request biasa. Sesi habis (401) di halaman akun → ke /login lalu kembali ke halaman ini. */
  async function request<T>(path: string, options: FetchOptions<'json'> = {}): Promise<T> {
    try {
      return await send<T>(path, options)
    }
    catch (error) {
      const current = router.currentRoute.value
      if ((error as { statusCode?: number }).statusCode === 401 && current.meta.middleware === 'auth') {
        await router.replace({ path: '/login', query: { redirect: current.fullPath } })
      }
      throw error
    }
  }

  return { request, send, csrf, hint, user }
}

export function useAuth() {
  const { request, send, csrf, hint, user } = useApiClient()
  const loaded = useState<boolean>('auth-loaded', () => false)

  /**
   * Muat akun. `force` selalu memanggil /me (halaman akun); tanpa `force`, /me hanya dipanggil
   * kalau cookie penanda ada (navbar halaman publik).
   */
  async function fetchUser(force = false): Promise<Me | null> {
    if (loaded.value && (user.value || !force)) return user.value
    if (!force && !hint.value) {
      loaded.value = true
      return null
    }
    try {
      user.value = (await send<{ data: Me }>('/me')).data
      hint.value = '1'
    }
    catch (error) {
      user.value = null
      if ((error as { statusCode?: number }).statusCode !== 401) throw error
    }
    loaded.value = true
    return user.value
  }

  async function login(payload: { email: string, password: string, remember: boolean }): Promise<Me> {
    await csrf()
    await send('/auth/login', { method: 'POST', body: payload })
    loaded.value = false
    const me = await fetchUser(true)
    if (!me) throw new Error('Login gagal')
    return me
  }

  async function logout() {
    try {
      await send('/auth/logout', { method: 'POST' })
    }
    finally {
      user.value = null
      hint.value = null
      loaded.value = true
    }
  }

  function setUser(me: Me | null) {
    user.value = me
    loaded.value = true
  }

  return { user, loaded, fetchUser, login, logout, setUser, request }
}
