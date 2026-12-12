import type { Me, Role } from '~/types/api'

/**
 * Nilai `?redirect=` yang aman: hanya path relatif di situs ini.
 * Menolak `//host`, `/\host`, URL absolut, dan karakter kontrol (open redirect).
 */
export function safeRedirect(value: unknown): string | null {
  const raw = Array.isArray(value) ? value[0] : value
  if (typeof raw !== 'string' || raw.length > 2000) return null
  if (!raw.startsWith('/') || raw.startsWith('//') || raw.startsWith('/\\')) return null
  // eslint-disable-next-line no-control-regex
  if (/[\u0000-\u001F\u007F\\]/.test(raw)) return null
  if (raw === '/login' || raw.startsWith('/login?')) return null
  return raw
}

export function hasRole(user: Pick<Me, 'roles'> | null | undefined, ...roles: Role[]): boolean {
  return !!user && roles.some(role => user.roles.includes(role))
}

/** Halaman awal setelah login. Guru/admin/OSIS diarahkan ke panel Filament di backend (URL absolut). */
export function homeFor(user: Pick<Me, 'roles'>, backendUrl: string): string {
  const backend = backendUrl.replace(/\/$/, '')
  if (hasRole(user, 'siswa')) return '/siswa/dashboard'
  if (hasRole(user, 'tas')) return '/TAS/akun-saya'
  if (hasRole(user, 'admin', 'osis')) return `${backend}/admin`
  if (hasRole(user, 'guru', 'wali_kelas')) return `${backend}/guru`
  return '/'
}

/** Halaman akun saya sesuai peran (untuk tautan ganti email). */
export function accountPathFor(user: Pick<Me, 'roles'>): string | null {
  if (hasRole(user, 'siswa')) return '/siswa/akun-saya'
  if (hasRole(user, 'tas')) return '/TAS/akun-saya'
  return null
}

export const isExternal = (url: string) => /^https?:\/\//.test(url)

/** Origin backend: `NUXT_PUBLIC_BACKEND_URL`, atau origin dari `apiBase`. */
export function backendOrigin(backendUrl: string, apiBase: string): string {
  if (backendUrl) return backendUrl.replace(/\/$/, '')
  return new URL(apiBase).origin
}

/**
 * URL verifikasi dari email hanya boleh menuju endpoint verifikasi di backend sendiri,
 * karena request-nya membawa cookie sesi.
 */
export function isVerificationUrl(url: unknown, apiBase: string): url is string {
  if (typeof url !== 'string') return false
  try {
    const target = new URL(url)
    const api = new URL(apiBase)
    return target.origin === api.origin && target.pathname.startsWith(`${api.pathname.replace(/\/$/, '')}/auth/email/verify/`)
  }
  catch {
    return false
  }
}

/** Ambil pesan error pertama dari error $fetch. */
export function errorMessage(error: unknown, fallback = 'Terjadi kesalahan. Silakan coba lagi.'): string {
  const err = error as { statusCode?: number, data?: { message?: string, errors?: Record<string, string[]> } }
  if (err?.statusCode === 429) return 'Terlalu banyak percobaan. Silakan tunggu sebentar lalu coba lagi.'
  if (err?.statusCode === 419) return 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'
  const first = err?.data?.errors ? Object.values(err.data.errors)[0]?.[0] : undefined
  return first ?? (err?.statusCode && err.statusCode < 500 ? err.data?.message : undefined) ?? fallback
}
