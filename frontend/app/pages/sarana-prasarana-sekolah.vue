<script setup lang="ts">
import type { Facility, Paginated } from '~/types/api'

const { data } = await useApiOrFail<Paginated<Facility>>('/facilities', undefined, { query: { per_page: 50 } })
const items = computed(() => data.value.data)
usePageSeo({ title: 'Sarana & Prasarana Sekolah', description: 'Fasilitas dan sarana prasarana pembelajaran di SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Sarana & Prasarana Sekolah" />
    <div class="container-page space-y-14 py-12">
      <section v-for="facility in items" :id="facility.slug || undefined" :key="facility.id">
        <h2 class="mb-3 text-xl font-bold text-brand-700">{{ facility.name }}</h2>
        <ProseHtml :html="facility.description" />
        <div v-if="facility.galleries.length" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
          <img v-for="g in facility.galleries" :key="g.id" :src="g.photo_url || ''" :alt="facility.name" width="480" height="320" class="aspect-[3/2] w-full rounded-xl bg-slate-100 object-cover" loading="lazy">
        </div>
      </section>
      <EmptyState v-if="!items.length" />
    </div>
  </div>
</template>
