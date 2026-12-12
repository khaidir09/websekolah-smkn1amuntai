<script setup lang="ts">
import type { News, Paginated } from '~/types/api'

const route = useRoute()
const page = computed(() => pageFromQuery(route.query.page))
const { data } = await useApiOrFail<Paginated<News>>('/news', undefined, { query: { page } })
usePageSeo(() => ({
  title: page.value > 1 ? `Berita Sekolah — Halaman ${page.value}` : 'Berita Sekolah',
  description: 'Berita kegiatan, prestasi, dan peristiwa terbaru di SMK Negeri 1 Amuntai.',
}))
</script>

<template>
  <div>
    <PageHeader title="Berita Sekolah" />
    <div class="container-page section-pad">
      <div v-if="data.data.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NewsCard v-for="item in data.data" :key="item.id" :item="item" />
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
