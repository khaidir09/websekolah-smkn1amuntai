import type { Profile } from '~/types/api'

/** `GET /me/profile` untuk halaman akun (klien saja). */
export function useProfile() {
  const { request } = useAuth()
  return useAsyncData('me-profile', async () => (await request<{ data: Profile }>('/me/profile')).data, { server: false })
}
