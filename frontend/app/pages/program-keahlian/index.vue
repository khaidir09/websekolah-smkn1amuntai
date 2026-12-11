<script setup lang="ts">
import type { Competency } from '~/types/api'

const { data } = await useApiOrFail<{ data: Competency[] }>('/competencies')
const items = computed(() => data.value.data)
usePageSeo({ title: 'Program Keahlian', description: 'Program keahlian (jurusan) yang tersedia di SMK Negeri 1 Amuntai beserta prospek kerjanya.' })
</script>

<template>
  <div>
    <PageHeader title="Program Keahlian SMK Negeri 1 Amuntai" />
    <div class="container-page py-12">
      <div v-if="items.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NuxtLink v-for="item in items" :key="item.id" :to="`/program-keahlian/${item.id}/${item.slug}`" class="card group block">
          <img v-if="item.galleries?.[0]?.photo_url" :src="item.galleries[0].photo_url" :alt="item.name" width="480" height="320" class="aspect-[3/2] w-full bg-slate-100 object-cover transition-transform group-hover:scale-105" loading="lazy">
          <div class="p-5">
            <h2 class="font-bold group-hover:text-brand-700">{{ item.name }}</h2>
            <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ truncate(stripHtml(item.description), 180) }}</p>
          </div>
        </NuxtLink>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
