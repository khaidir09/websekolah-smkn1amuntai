<script setup lang="ts">
import type { History } from '~/types/api'

const { data } = await useApiOrFail<{ data: History[] }>('/pages/sejarah')
const items = computed(() => data.value.data)
usePageSeo(() => ({ title: 'Sejarah Sekolah', description: stripHtml(items.value[0]?.description) || 'Sejarah perjalanan SMK Negeri 1 Amuntai dari tahun ke tahun.' }))
</script>

<template>
  <div>
    <PageHeader title="Sejarah Sekolah" />
    <div class="container-page section-pad max-w-3xl">
      <div v-if="items.length" class="space-y-3">
        <details v-for="(item, i) in items" :key="item.id" class="card group" :open="i === 0">
          <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-lg font-bold text-brand-800 transition-colors hover:bg-brand-50/50 focus-visible:outline-offset-[-3px]">
            <span class="tabular-nums">{{ item.year }}</span>
            <svg class="size-5 shrink-0 text-accent-700 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
            </svg>
          </summary>
          <div class="border-t border-border px-5 py-4">
            <ProseHtml :html="item.description" />
          </div>
        </details>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
