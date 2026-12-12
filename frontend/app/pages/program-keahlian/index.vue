<script setup lang="ts">
import type { Competency } from '~/types/api'

const { data } = await useApiOrFail<{ data: Competency[] }>('/competencies')
const items = computed(() => data.value.data)
usePageSeo({ title: 'Program Keahlian', description: 'Program keahlian (jurusan) yang tersedia di SMK Negeri 1 Amuntai beserta prospek kerjanya.' })
</script>

<template>
  <div>
    <PageHeader title="Program Keahlian SMK Negeri 1 Amuntai" />
    <div class="container-page section-pad">
      <div v-if="items.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NuxtLink v-for="item in items" :key="item.id" :to="`/program-keahlian/${item.id}/${item.slug}`" class="card-interactive group flex flex-col">
          <div class="aspect-[3/2] overflow-hidden bg-surface-subtle">
            <img
              v-if="item.galleries?.[0]?.photo_url"
              :src="item.galleries[0].photo_url"
              :alt="item.name"
              width="480"
              height="320"
              class="size-full object-cover transition-transform duration-300 group-hover:scale-105"
              loading="lazy"
            >
            <div v-else class="flex size-full items-center justify-center bg-brand-50 text-brand-700/40" aria-hidden="true">
              <svg class="size-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
              </svg>
            </div>
          </div>
          <div class="flex flex-1 flex-col p-5">
            <h2 class="text-base font-bold leading-snug text-ink transition-colors group-hover:text-brand-700">{{ item.name }}</h2>
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink-muted">{{ truncate(stripHtml(item.description), 180) }}</p>
          </div>
        </NuxtLink>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
