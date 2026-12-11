<script setup lang="ts">
import type { Item, TataTertib } from '~/types/api'

const { data } = await useApiOrFail<Item<TataTertib | null>>('/pages/tata-tertib')
const page = computed(() => data.value.data)
usePageSeo({ title: 'Tata Tertib Sekolah', description: 'Dokumen tata tertib siswa SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Tata Tertib Sekolah" />
    <div class="container-page py-12">
      <template v-if="page?.document_url">
        <div class="mb-4 text-center">
          <a :href="page.document_url" target="_blank" rel="noopener" class="btn-primary">Unduh Dokumen Tata Tertib</a>
        </div>
        <iframe :src="page.document_url" title="Dokumen tata tertib sekolah" class="h-[80vh] w-full rounded-xl border border-slate-200" loading="lazy" />
      </template>
      <EmptyState v-else />
    </div>
  </div>
</template>
