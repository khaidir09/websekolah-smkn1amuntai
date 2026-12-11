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
      <NuxtLink to="/e-learning" class="text-sm text-brand-700 underline">‹ Semua mata pelajaran</NuxtLink>
      <h1 class="mt-2 text-2xl font-bold text-brand-700">{{ data?.course.name ?? 'E-Learning' }}</h1>
    </div>
    <p v-if="status === 'pending' && !data" class="text-slate-500" role="status">Memuat…</p>
    <FormAlert v-else-if="error" type="error">
      Materi tidak bisa dimuat. <button type="button" class="underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="data">
      <EmptyState v-if="!data.data.length" message="Belum ada materi untuk mata pelajaran ini." />
      <template v-else>
        <!-- Desktop: tabel -->
        <div class="card hidden md:block">
          <table class="w-full text-left text-sm">
            <thead class="bg-accent-500 text-ink">
              <tr>
                <th scope="col" class="px-4 py-3">Judul Materi</th>
                <th scope="col" class="px-4 py-3">Guru</th>
                <th scope="col" class="px-4 py-3">Kelas</th>
                <th scope="col" class="px-4 py-3">Jurusan</th>
                <th scope="col" class="px-4 py-3">Tanggal</th>
                <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="item in data.data" :key="item.id">
                <td class="px-4 py-3 font-medium">{{ item.title }}</td>
                <td class="px-4 py-3">{{ item.teacher ?? '-' }}</td>
                <td class="px-4 py-3">{{ item.class ?? '-' }}</td>
                <td class="px-4 py-3">{{ item.competency ?? '-' }}</td>
                <td class="px-4 py-3 whitespace-nowrap">{{ formatDate(item.published_at) }}</td>
                <td class="px-4 py-3 text-right"><a :href="item.file_url" class="btn-outline px-3 py-1.5">Unduh</a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Mobile: kartu -->
        <ul class="space-y-3 md:hidden">
          <li v-for="item in data.data" :key="item.id" class="card p-4">
            <p class="font-medium">{{ item.title }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ item.teacher ?? '-' }} · Kelas {{ item.class ?? '-' }} · {{ item.competency ?? '-' }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ formatDate(item.published_at) }}</p>
            <a :href="item.file_url" class="btn-outline mt-3 w-full">Unduh</a>
          </li>
        </ul>
        <AppPagination :meta="data.meta" />
      </template>
    </template>
  </div>
</template>
