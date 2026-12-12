<script setup lang="ts">
import type { VideoCategory } from '~/types/api'

const { data } = await useApiOrFail<{ data: VideoCategory[] }>('/videos')
const items = computed(() => data.value.data)
usePageSeo({ title: 'Galeri Video', description: 'Kumpulan video kegiatan dan profil SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Galeri Video" />
    <div class="container-page section-pad">
      <div v-if="items.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NuxtLink
          v-for="item in items"
          :key="item.id"
          :to="`/galeri-video/${item.id}/${canonicalSlug(item.slug, item.name)}`"
          class="card-interactive group flex min-h-20 items-center gap-4 p-5"
        >
          <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-accent-500 text-ink transition-colors group-hover:bg-accent-400" aria-hidden="true">
            <svg class="ml-0.5 size-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M6.3 2.84A1.5 1.5 0 0 0 4 4.11v11.78a1.5 1.5 0 0 0 2.3 1.27l9.344-5.891a1.5 1.5 0 0 0 0-2.538L6.3 2.841Z" />
            </svg>
          </span>
          <span class="min-w-0">
            <span class="block font-bold text-ink transition-colors group-hover:text-brand-700">{{ item.name }}</span>
            <span v-if="item.videos_count !== undefined" class="mt-0.5 block text-sm text-ink-muted tabular-nums">{{ item.videos_count }} video</span>
          </span>
        </NuxtLink>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
