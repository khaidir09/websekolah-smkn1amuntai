<script setup lang="ts">
import type { Information, Paginated } from '~/types/api'

const route = useRoute()
const page = computed(() => pageFromQuery(route.query.page))
const { data } = await useApiOrFail<Paginated<Information>>('/informations', undefined, { query: { page } })
usePageSeo(() => ({
  title: page.value > 1 ? `Informasi Sekolah — Halaman ${page.value}` : 'Informasi Sekolah',
  description: 'Pengumuman dan informasi resmi terbaru dari SMK Negeri 1 Amuntai.',
}))
</script>

<template>
  <div>
    <PageHeader title="Informasi Sekolah" />
    <div class="container-page section-pad max-w-4xl">
      <div v-if="data.data.length" class="space-y-4">
        <InformationItem v-for="item in data.data" :key="item.id" :item="item" />
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
