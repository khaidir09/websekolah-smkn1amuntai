<script setup lang="ts">
import type { Item, News } from '~/types/api'

definePageMeta({ validate: route => isNumericId(route.params.id) })

const route = useRoute()
const site = useSiteConfig()
const { data } = await useApiOrFail<Item<News>>(`/news/${route.params.id}`, 'Berita tidak ditemukan')
const news = computed(() => data.value.data)
const slug = canonicalSlug(news.value.slug, news.value.title)
await useCanonicalSlug('/berita-sekolah', news.value.id, slug)

usePageSeo(() => ({
  title: news.value.title,
  description: news.value.excerpt,
  image: news.value.photo_url,
  type: 'article',
  publishedAt: news.value.created_at,
  modifiedAt: news.value.updated_at,
}))

const siteUrl = site.url.replace(/\/$/, '')
useHead({
  script: [{
    type: 'application/ld+json',
    key: 'ld-article',
    innerHTML: () => JSON.stringify({
      '@context': 'https://schema.org',
      '@type': 'NewsArticle',
      'headline': news.value.title.slice(0, 110),
      'description': news.value.excerpt,
      'image': news.value.photo_url ? [news.value.photo_url] : [`${siteUrl}/images/og-default.png`],
      'datePublished': news.value.created_at ?? undefined,
      'dateModified': news.value.updated_at ?? news.value.created_at ?? undefined,
      'mainEntityOfPage': `${siteUrl}/berita-sekolah/${news.value.id}/${slug}`,
      'author': { '@type': 'Organization', 'name': school.name, 'url': `${siteUrl}/` },
      'publisher': { '@id': `${siteUrl}/#organization` },
    }),
  }],
})
</script>

<template>
  <article>
    <PageHeader :title="news.title">
      <time v-if="news.created_at" :datetime="news.created_at" class="mt-2.5 block text-sm text-brand-100">{{ formatDate(news.created_at) }}</time>
    </PageHeader>
    <div class="container-page section-pad max-w-3xl">
      <img
        v-if="news.photo_url"
        :src="news.photo_url"
        :alt="news.title"
        width="960"
        height="600"
        class="mb-8 aspect-[16/10] w-full rounded-(--radius-media) border border-border bg-surface-subtle object-cover shadow-(--shadow-card)"
        fetchpriority="high"
      >
      <ProseHtml :html="news.description" />
      <a v-if="news.link_facebook" :href="news.link_facebook" target="_blank" rel="noopener" class="btn-outline mt-8">Lihat di Facebook</a>
      <div class="mt-10 border-t border-border pt-6">
        <NuxtLink to="/berita-sekolah" class="back-link">‹ Kembali ke Berita Sekolah</NuxtLink>
      </div>
    </div>
  </article>
</template>
