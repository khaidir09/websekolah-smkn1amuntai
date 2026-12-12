<script setup lang="ts">
import type { Item, TataTertib } from '~/types/api'

const { data } = await useApiOrFail<Item<TataTertib | null>>('/pages/tata-tertib')
const page = computed(() => data.value.data)
usePageSeo({ title: 'Tata Tertib Sekolah', description: 'Dokumen tata tertib siswa SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Tata Tertib Sekolah" />
    <div class="container-page section-pad">
      <template v-if="page?.document_url">
        <div class="mb-6 text-center">
          <a :href="page.document_url" target="_blank" rel="noopener" class="btn-primary">Unduh Dokumen Tata Tertib</a>
        </div>
        <div class="overflow-hidden rounded-(--radius-card) border border-border bg-surface-subtle shadow-(--shadow-card)">
          <iframe :src="page.document_url" title="Dokumen tata tertib sekolah" class="h-[75vh] w-full border-0 sm:h-[80vh]" loading="lazy" />
        </div>
      </template>
      <EmptyState v-else />
    </div>
  </div>
</template>
