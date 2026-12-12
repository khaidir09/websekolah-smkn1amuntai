<script setup lang="ts">
import type { Item, Sambutan } from '~/types/api'

const { data } = await useApiOrFail<Item<Sambutan | null>>('/pages/sambutan')
const page = computed(() => data.value.data)
usePageSeo(() => ({ title: 'Sambutan Kepala Sekolah', description: stripHtml(page.value?.sambutan), image: page.value?.photo_url }))
</script>

<template>
  <div>
    <PageHeader title="Sambutan Kepala Sekolah" />
    <div class="container-page section-pad">
      <div v-if="page?.sambutan" class="grid items-start gap-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-12">
        <figure v-if="page.photo_url" class="mx-auto w-full max-w-sm">
          <img
            :src="page.photo_url"
            alt="Kepala SMK Negeri 1 Amuntai"
            width="480"
            height="600"
            class="aspect-[4/5] w-full rounded-(--radius-media) border border-border bg-surface-subtle object-cover shadow-(--shadow-card)"
          >
        </figure>
        <div class="max-w-prose">
          <ProseHtml :html="page.sambutan" />
        </div>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
