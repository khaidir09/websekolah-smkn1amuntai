interface PageSeo {
  title: string
  description?: string | null
  image?: string | null
  type?: 'website' | 'article'
  publishedAt?: string | null
  modifiedAt?: string | null
}

/** Meta SEO dan sosial satu halaman, termasuk canonical absolut. */
export function usePageSeo(seo: PageSeo | (() => PageSeo)) {
  const site = useSiteConfig()
  const route = useRoute()
  const resolve = () => (typeof seo === 'function' ? seo() : seo)

  const canonical = computed(() => {
    const page = pageFromQuery(route.query.page)
    const base = `${site.url.replace(/\/$/, '')}${route.path === '/' ? '/' : route.path}`
    return page > 1 ? `${base}?page=${page}` : base
  })
  const image = computed(() => {
    const img = resolve().image
    if (!img) return `${site.url.replace(/\/$/, '')}/images/og-default.png`
    return img.startsWith('http') ? img : `${site.url.replace(/\/$/, '')}${img.startsWith('/') ? '' : '/'}${img}`
  })
  const description = computed(() => truncate(resolve().description || site.description))

  useHead({ link: [{ rel: 'canonical', href: canonical }] })
  useSeoMeta({
    title: () => resolve().title,
    description,
    ogTitle: () => resolve().title,
    ogDescription: description,
    ogType: () => resolve().type ?? 'website',
    ogUrl: canonical,
    ogImage: image,
    ogSiteName: site.name,
    ogLocale: 'id_ID',
    twitterCard: 'summary_large_image',
    articlePublishedTime: () => resolve().publishedAt ?? undefined,
    articleModifiedTime: () => resolve().modifiedAt ?? undefined,
  })
}
