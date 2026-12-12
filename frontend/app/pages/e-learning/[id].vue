<script setup lang="ts">
import type { Course, ElearningItem, Paginated } from '~/types/api'

definePageMeta({ layout: 'account', middleware: 'auth' })

const route = useRoute()
const { request } = useAuth()
const id = computed(() => String(route.params.id))
const page = computed(() => pageFromQuery(route.query.page))

const { data, status, error, refresh } = await useAsyncData(
  () => `elearnings-${id.value}-${page.value}`,
  () => request<Paginated<ElearningItem> & { course: Course }>(`/courses/${encodeURIComponent(id.value)}/elearnings`, { query: { page: page.value } }),
  { server: false, watch: [page] },
)

watch(error, (e) => {
  if (e?.statusCode === 404) showError({ statusCode: 404, statusMessage: 'Mata pelajaran tidak ditemukan' })
}, { immediate: true })

useAccountPage(() => (data.value ? `E-Learning ${data.value.course.name}` : 'E-Learning'))
</script>

<template>
  <div class="space-y-6">
    <div>
      <NuxtLink to="/e-learning" class="back-link">‹ Semua mata pelajaran</NuxtLink>
      <h1 class="page-heading mt-1">{{ data?.course.name ?? 'E-Learning' }}</h1>
    </div>
    <LoadingState v-if="status === 'pending' && !data" label="Memuat daftar materi…" />
    <FormAlert v-else-if="error" type="error">
      Materi tidak bisa dimuat. <button type="button" class="font-medium underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="data">
      <EmptyState v-if="!data.data.length" message="Belum ada materi untuk mata pelajaran ini." />
      <template v-else>
        <!-- Desktop: tabel -->
        <div class="card hidden overflow-x-auto md:block">
          <table class="w-full text-left text-sm">
            <thead class="bg-brand-800 text-white">
              <tr>
                <th scope="col" class="px-4 py-3.5 font-semibold">Judul Materi</th>
                <th scope="col" class="px-4 py-3.5 font-semibold">Guru</th>
                <th scope="col" class="px-4 py-3.5 font-semibold">Kelas</th>
                <th scope="col" class="px-4 py-3.5 font-semibold">Jurusan</th>
                <th scope="col" class="px-4 py-3.5 font-semibold">Tanggal</th>
                <th scope="col" class="px-4 py-3.5"><span class="sr-only">Aksi</span></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border bg-surface">
              <tr v-for="item in data.data" :key="item.id" class="transition-colors hover:bg-brand-50/40">
                <td class="px-4 py-3 font-medium text-ink">{{ item.title }}</td>
                <td class="px-4 py-3 text-ink-secondary">{{ item.teacher ?? '-' }}</td>
                <td class="px-4 py-3 text-ink-secondary">{{ item.class ?? '-' }}</td>
                <td class="px-4 py-3 text-ink-secondary">{{ item.competency ?? '-' }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-ink-muted tabular-nums">{{ formatDate(item.published_at) }}</td>
                <td class="px-4 py-2.5 text-right"><a :href="item.file_url" class="btn-outline px-3.5">Unduh</a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Mobile: kartu -->
        <ul class="space-y-3 md:hidden">
          <li v-for="item in data.data" :key="item.id" class="card p-4">
            <p class="font-semibold text-ink">{{ item.title }}</p>
            <p class="mt-1 text-sm text-ink-secondary">{{ item.teacher ?? '-' }} · Kelas {{ item.class ?? '-' }} · {{ item.competency ?? '-' }}</p>
            <p class="mt-1 text-xs text-ink-muted tabular-nums">{{ formatDate(item.published_at) }}</p>
            <a :href="item.file_url" class="btn-outline mt-3 w-full">Unduh</a>
          </li>
        </ul>
        <AppPagination :meta="data.meta" />
      </template>
    </template>
  </div>
</template>
