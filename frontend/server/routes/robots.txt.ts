/** robots.txt dengan alamat sitemap dari NUXT_SITE_URL (staging tidak menunjuk sitemap produksi). */
export default defineEventHandler((event) => {
  const site = getSiteConfig(event)
  const indexable = site.indexable !== false
  setResponseHeader(event, 'Content-Type', 'text/plain; charset=utf-8')
  return [
    'User-agent: *',
    indexable ? 'Disallow: /api/' : 'Disallow: /',
    ...(indexable ? ['Disallow: /login', 'Disallow: /siswa/', 'Disallow: /TAS/'] : []),
    '',
    `Sitemap: ${site.url.replace(/\/$/, '')}/sitemap.xml`,
    '',
  ].join('\n')
})
