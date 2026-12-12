import type { Role } from '~/types/api'

declare module '#app' {
  interface PageMeta {
    /** Peran yang boleh membuka halaman. Kosong = semua akun login. */
    roles?: Role[]
    /** Wajib email terverifikasi (default true). */
    verified?: boolean
  }
}

/** Halaman akun: tamu → /login, peran salah → halaman awal perannya, email belum terverifikasi → /verifikasi-email. */
export default defineNuxtRouteMiddleware(async (to) => {
  const { fetchUser } = useAuth()
  let user
  try {
    user = await fetchUser(true)
  }
  catch {
    throw createError({ statusCode: 503, statusMessage: 'Layanan sedang tidak tersedia', fatal: true })
  }

  if (!user) return navigateTo({ path: '/login', query: { redirect: to.fullPath } })

  const roles = to.meta.roles
  if (roles?.length && !hasRole(user, ...roles)) {
    const home = homeFor(user, useBackendUrl())
    return home === to.path ? undefined : navigateTo(home, { external: isExternal(home), replace: true })
  }

  if (to.meta.verified !== false && !user.email_verified && to.path !== '/verifikasi-email') {
    return navigateTo({ path: '/verifikasi-email', query: { redirect: to.fullPath } })
  }
})
