<script setup lang="ts">
import type { Achievement, Paginated } from '~/types/api'

const route = useRoute()
const page = computed(() => pageFromQuery(route.query.page))
const { data } = await useApiOrFail<Paginated<Achievement>>('/achievements', undefined, { query: { page } })
usePageSeo(() => ({
  title: page.value > 1 ? `Prestasi Sekolah — Halaman ${page.value}` : 'Prestasi Sekolah',
  description: 'Daftar prestasi siswa dan sekolah SMK Negeri 1 Amuntai di tingkat kabupaten, provinsi, dan nasional.',
}))
</script>

<template>
  <div>
    <PageHeader title="Prestasi Sekolah" />
    <div class="container-page py-12">
      <div v-if="data.data.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <figure v-for="item in data.data" :key="item.id" class="card">
          <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="480" height="320" class="aspect-[3/2] w-full bg-slate-100 object-cover" loading="lazy">
          <figcaption class="p-4">
            <p class="font-bold">{{ item.name }}</p>
            <p class="mt-1 text-sm text-slate-600">Tingkat {{ item.tingkat }}, Tahun {{ item.year }}</p>
          </figcaption>
        </figure>
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
