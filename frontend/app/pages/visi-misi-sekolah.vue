<script setup lang="ts">
import type { Item, VisiMisi } from '~/types/api'

const { data } = await useApiOrFail<Item<VisiMisi | null>>('/pages/visi-misi')
const page = computed(() => data.value.data)
usePageSeo(() => ({ title: 'Visi Misi Sekolah', description: stripHtml(page.value?.visi) || 'Visi, misi, tujuan, dan sasaran SMK Negeri 1 Amuntai.' }))
</script>

<template>
  <div>
    <PageHeader title="Visi Misi & Tujuan Sasaran Sekolah" />
    <div v-if="page" class="container-page max-w-4xl space-y-12 py-12">
      <div class="grid items-center gap-8 md:grid-cols-[1fr_2fr]">
        <img src="/images/visi.webp" alt="" width="359" height="374" class="mx-auto w-48 md:w-full">
        <div class="space-y-6">
          <section>
            <h2 class="mb-2 text-xl font-bold text-brand-700">Visi</h2>
            <ProseHtml :html="page.visi" />
          </section>
          <section>
            <h2 class="mb-2 text-xl font-bold text-brand-700">Misi</h2>
            <ProseHtml :html="page.misi" />
          </section>
        </div>
      </div>
      <div class="grid items-center gap-8 md:grid-cols-[1fr_2fr]">
        <img src="/images/tujuan.webp" alt="" width="359" height="245" class="mx-auto w-48 md:w-full" loading="lazy">
        <div class="space-y-6">
          <section>
            <h2 class="mb-2 text-xl font-bold text-brand-700">Tujuan</h2>
            <ProseHtml :html="page.tujuan" />
          </section>
          <section>
            <h2 class="mb-2 text-xl font-bold text-brand-700">Sasaran</h2>
            <ProseHtml :html="page.sasaran" />
          </section>
        </div>
      </div>
    </div>
    <EmptyState v-else />
  </div>
</template>
