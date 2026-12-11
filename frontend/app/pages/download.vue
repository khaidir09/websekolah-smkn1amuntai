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
    <h1 class="text-2xl font-bold text-brand-700">Download</h1>
    <p v-if="status === 'pending' && !data" class="text-slate-500" role="status">Memuat…</p>
    <FormAlert v-else-if="error" type="error">
      Daftar unduhan tidak bisa dimuat. <button type="button" class="underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="data">
      <EmptyState v-if="!data.data.length" message="Belum ada file untuk diunduh." />
      <ul v-else class="grid gap-3 sm:grid-cols-2">
        <li v-for="item in data.data" :key="item.id">
          <a :href="item.file_url" class="card flex items-center gap-4 p-4 hover:border-brand-700">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold text-brand-700 uppercase">{{ item.extension ?? 'file' }}</span>
            <span class="min-w-0">
              <span class="block font-medium break-words">{{ item.name }}</span>
              <span class="block text-xs text-slate-500">{{ formatDate(item.published_at) }}</span>
            </span>
          </a>
        </li>
      </ul>
      <AppPagination :meta="data.meta" />
    </template>
  </div>
</template>
