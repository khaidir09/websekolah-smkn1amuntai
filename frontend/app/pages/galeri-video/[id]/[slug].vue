<script setup lang="ts">
import type { Item, VideoCategory } from '~/types/api'

definePageMeta({ validate: route => isNumericId(route.params.id) })

const route = useRoute()
const { data } = await useApiOrFail<Item<VideoCategory>>(`/videos/${route.params.id}`, 'Galeri video tidak ditemukan')
const category = computed(() => data.value.data)
await useCanonicalSlug('/galeri-video', category.value.id, canonicalSlug(category.value.slug, category.value.name))
usePageSeo(() => ({ title: `Galeri Video ${category.value.name}`, description: `Video ${category.value.name} SMK Negeri 1 Amuntai.` }))
</script>

<template>
  <div>
    <PageHeader :title="category.name" subtitle="Galeri Video" />
    <div class="container-page section-pad">
      <div v-if="category.videos?.length" class="grid gap-6 lg:grid-cols-2">
        <figure v-for="video in category.videos" :key="video.id" class="card">
          <YoutubeEmbed :url="video.embed_url" :title="video.name" />
          <figcaption class="p-4 text-base font-medium text-ink">{{ video.name }}</figcaption>
        </figure>
      </div>
      <EmptyState v-else message="Belum ada video di kategori ini." />
      <div class="mt-10 border-t border-border pt-6">
        <NuxtLink to="/galeri-video" class="back-link">‹ Kembali ke Galeri Video</NuxtLink>
      </div>
    </div>
  </div>
</template>
