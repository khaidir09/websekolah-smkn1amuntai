<script setup lang="ts">
import type { VideoCategory } from '~/types/api'

const { data } = await useApiOrFail<{ data: VideoCategory[] }>('/videos')
const items = computed(() => data.value.data)
usePageSeo({ title: 'Galeri Video', description: 'Kumpulan video kegiatan dan profil SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Galeri Video" />
    <div class="container-page py-12">
      <div v-if="items.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NuxtLink
          v-for="item in items"
          :key="item.id"
          :to="`/galeri-video/${item.id}/${canonicalSlug(item.slug, item.name)}`"
          class="card flex items-center gap-4 p-5 hover:border-brand-700"
        >
          <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-accent-500 text-xl text-ink" aria-hidden="true">▶</span>
          <span>
            <span class="block font-bold">{{ item.name }}</span>
            <span v-if="item.videos_count !== undefined" class="text-sm text-slate-500">{{ item.videos_count }} video</span>
          </span>
        </NuxtLink>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
