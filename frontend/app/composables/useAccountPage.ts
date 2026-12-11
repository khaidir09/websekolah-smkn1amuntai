/** Judul halaman akun + noindex (header X-Robots-Tag juga dipasang di routeRules). */
export function useAccountPage(title: string | (() => string)) {
  useHead({ title, meta: [{ name: 'robots', content: 'noindex, nofollow' }] })
}
