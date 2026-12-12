<script setup lang="ts">
import type { DownloadItem, Paginated } from '~/types/api'

definePageMeta({ layout: 'account', middleware: 'auth' })
useAccountPage('Download')

const route = useRoute()
const { request } = useAuth()
const page = computed(() => pageFromQuery(route.query.page))

const { data, status, error, refresh } = await useAsyncData(
  () => `downloads-${page.value}`,
  () => request<Paginated<DownloadItem>>('/downloads', { query: { page: page.value } }),
  { server: false, watch: [page] },
)
</script>

<template>
  <div class="space-y-6">
    <h1 class="page-heading">Download</h1>
    <LoadingState v-if="status === 'pending' && !data" label="Memuat daftar unduhan…" />
    <FormAlert v-else-if="error" type="error">
      Daftar unduhan tidak bisa dimuat. <button type="button" class="font-medium underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="data">
      <EmptyState v-if="!data.data.length" message="Belum ada file untuk diunduh." />
      <ul v-else class="grid gap-4 sm:grid-cols-2">
        <li v-for="item in data.data" :key="item.id">
          <a :href="item.file_url" class="card-interactive group flex min-h-20 items-center gap-4 p-4">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-(--radius-control) bg-brand-50 text-xs font-bold text-brand-700 uppercase">
              {{ item.extension ?? 'file' }}
            </span>
            <span class="min-w-0 flex-1">
              <span class="block font-semibold break-words text-ink transition-colors group-hover:text-brand-700">{{ item.name }}</span>
              <span class="mt-0.5 block text-xs text-ink-muted tabular-nums">{{ formatDate(item.published_at) }}</span>
            </span>
            <svg class="size-5 shrink-0 text-ink-muted transition-colors group-hover:text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path d="M10.75 2.75a.75.75 0 0 0-1.5 0v8.614L6.295 8.235a.75.75 0 1 0-1.09 1.03l4.25 4.5a.75.75 0 0 0 1.09 0l4.25-4.5a.75.75 0 0 0-1.09-1.03l-2.955 3.129V2.75Z" />
              <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
            </svg>
          </a>
        </li>
      </ul>
      <AppPagination :meta="data.meta" />
    </template>
  </div>
</template>
