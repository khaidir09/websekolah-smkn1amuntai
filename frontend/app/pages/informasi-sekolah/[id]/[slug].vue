<script setup lang="ts">
import type { Information, Item } from '~/types/api'

definePageMeta({ validate: route => isNumericId(route.params.id) })

const route = useRoute()
const { data } = await useApiOrFail<Item<Information>>(`/informations/${route.params.id}`, 'Informasi tidak ditemukan')
const info = computed(() => data.value.data)
await useCanonicalSlug('/informasi-sekolah', info.value.id, canonicalSlug(info.value.slug, info.value.title))

usePageSeo(() => ({
  title: info.value.title,
  description: info.value.excerpt,
  type: 'article',
  publishedAt: info.value.created_at,
  modifiedAt: info.value.updated_at,
}))
</script>

<template>
  <div>
    <PageHeader :title="info.title">
      <time v-if="info.created_at" :datetime="info.created_at" class="mt-2.5 block text-sm text-brand-100">{{ formatDate(info.created_at) }}</time>
    </PageHeader>
    <article class="container-page section-pad max-w-3xl">
      <ProseHtml :html="info.description" />
      <div v-if="info.document_url" class="mt-8">
        <a :href="info.document_url" target="_blank" rel="noopener" class="btn-primary">Unduh Lampiran</a>
      </div>
      <div class="mt-10 border-t border-border pt-6">
        <NuxtLink to="/informasi-sekolah" class="back-link">‹ Kembali ke Informasi Sekolah</NuxtLink>
      </div>
    </article>
  </div>
</template>
