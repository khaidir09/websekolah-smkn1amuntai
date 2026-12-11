<script setup lang="ts">
import type { History } from '~/types/api'

const { data } = await useApiOrFail<{ data: History[] }>('/pages/sejarah')
const items = computed(() => data.value.data)
usePageSeo(() => ({ title: 'Sejarah Sekolah', description: stripHtml(items.value[0]?.description) || 'Sejarah perjalanan SMK Negeri 1 Amuntai dari tahun ke tahun.' }))
</script>

<template>
  <div>
    <PageHeader title="Sejarah Sekolah" />
    <div class="container-page max-w-3xl py-12">
      <div v-if="items.length" class="space-y-3">
        <details v-for="(item, i) in items" :key="item.id" class="card group" :open="i === 0">
          <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 text-lg font-bold text-brand-700">
            {{ item.year }}
            <span class="text-accent-700 transition-transform group-open:rotate-180" aria-hidden="true">▾</span>
          </summary>
          <div class="border-t border-slate-100 px-5 py-4">
            <ProseHtml :html="item.description" />
          </div>
        </details>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
