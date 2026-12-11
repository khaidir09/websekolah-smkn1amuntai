import type { SitemapUrlInput } from '#sitemap/types'

interface Row { id: number, title?: string, name?: string, slug?: string | null, updated_at?: string | null, created_at?: string | null }
interface Page { data: Row[], meta?: { last_page: number } }


/** URL dinamis untuk sitemap: semua berita, informasi, program keahlian, dan kategori video. */
export default defineSitemapEventHandler(async (event) => {
  const { apiBase } = useRuntimeConfig(event)
  const get = (path: string, query: Record<string, number> = {}) =>
    $fetch<Page>(path, { baseURL: apiBase, query, headers: { Accept: 'application/json' }, timeout: 10_000 })

  async function all(path: string): Promise<Row[]> {
    const first = await get(path, { per_page: 50 })
    const last = Math.min(first.meta?.last_page ?? 1, 200)
    const rest = await Promise.all(Array.from({ length: last - 1 }, (_, i) => get(path, { per_page: 50, page: i + 2 })))
    return [first, ...rest].flatMap(p => p.data)
  }

  const [news, informations, competencies, videos] = await Promise.all([
    all('/news'), all('/informations'), get('/competencies').then(p => p.data), get('/videos').then(p => p.data),
  ])

  const entry = (base: string, r: Row): SitemapUrlInput => ({
    loc: `${base}/${r.id}/${canonicalSlug(r.slug, r.title ?? r.name)}`,
    lastmod: r.updated_at ?? r.created_at ?? undefined,
  })

  return [
    ...news.map(r => entry('/berita-sekolah', r)),
    ...informations.map(r => entry('/informasi-sekolah', r)),
    ...competencies.map(r => entry('/program-keahlian', r)),
    ...videos.map(r => entry('/galeri-video', r)),
  ]
})
