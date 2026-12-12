<script setup lang="ts">
import type { Facility, Paginated } from '~/types/api'

const { data } = await useApiOrFail<Paginated<Facility>>('/facilities', undefined, { query: { per_page: 50 } })
const items = computed(() => data.value.data)
usePageSeo({ title: 'Sarana & Prasarana Sekolah', description: 'Fasilitas dan sarana prasarana pembelajaran di SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Sarana & Prasarana Sekolah" />
    <div class="container-page section-pad">
      <div v-if="items.length" class="divide-y divide-border">
        <section v-for="facility in items" :id="facility.slug || undefined" :key="facility.id" class="py-10 first:pt-0 last:pb-0">
          <h2 class="mb-3 text-xl font-bold text-brand-800">{{ facility.name }}</h2>
          <div class="max-w-prose">
            <ProseHtml :html="facility.description" />
          </div>
          <div v-if="facility.galleries.length" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <img
              v-for="(g, i) in facility.galleries"
              :key="g.id"
              :src="g.photo_url || ''"
              :alt="`${facility.name} ${i + 1}`"
              width="480"
              height="320"
              class="aspect-[3/2] w-full rounded-(--radius-card) border border-border bg-surface-subtle object-cover"
              loading="lazy"
            >
          </div>
        </section>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
