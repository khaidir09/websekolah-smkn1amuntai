<script setup lang="ts">
import type { Item, Sambutan } from '~/types/api'

const { data } = await useApiOrFail<Item<Sambutan | null>>('/pages/sambutan')
const page = computed(() => data.value.data)
usePageSeo(() => ({ title: 'Sambutan Kepala Sekolah', description: stripHtml(page.value?.sambutan), image: page.value?.photo_url }))
</script>

<template>
  <div>
    <PageHeader title="Sambutan Kepala Sekolah" />
    <div class="container-page grid gap-10 py-12 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
      <img v-if="page?.photo_url" :src="page.photo_url" alt="Kepala SMK Negeri 1 Amuntai" width="480" height="600" class="mx-auto w-full max-w-md rounded-2xl bg-slate-100 object-cover">
      <ProseHtml v-if="page?.sambutan" :html="page.sambutan" />
      <EmptyState v-else />
    </div>
  </div>
</template>
