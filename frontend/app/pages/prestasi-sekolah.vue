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
    <div class="container-page section-pad">
      <div v-if="data.data.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <figure v-for="item in data.data" :key="item.id" class="card flex flex-col">
          <div class="aspect-[3/2] overflow-hidden bg-surface-subtle">
            <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="480" height="320" class="size-full object-cover" loading="lazy">
            <div v-else class="flex size-full items-center justify-center bg-brand-50 text-brand-700/40" aria-hidden="true">
              <svg class="size-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
              </svg>
            </div>
          </div>
          <figcaption class="flex flex-1 flex-col p-5">
            <p class="text-base font-bold leading-snug text-ink">{{ item.name }}</p>
            <p class="mt-2 text-sm text-ink-muted tabular-nums">Tingkat {{ item.tingkat }}, Tahun {{ item.year }}</p>
          </figcaption>
        </figure>
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
