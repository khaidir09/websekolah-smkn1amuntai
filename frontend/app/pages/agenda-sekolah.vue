<script setup lang="ts">
import type { Agenda, Paginated } from '~/types/api'

const route = useRoute()
const page = computed(() => pageFromQuery(route.query.page))
const { data } = await useApiOrFail<Paginated<Agenda>>('/agendas', undefined, { query: { page } })
usePageSeo(() => ({
  title: page.value > 1 ? `Agenda Sekolah — Halaman ${page.value}` : 'Agenda Sekolah',
  description: 'Jadwal kegiatan dan agenda SMK Negeri 1 Amuntai.',
}))
</script>

<template>
  <div>
    <PageHeader title="Agenda Sekolah" />
    <div class="container-page py-12">
      <div v-if="data.data.length" class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        <article v-for="item in data.data" :key="item.id" class="card p-5">
          <h2 class="mb-3 font-bold">{{ item.name }}</h2>
          <dl class="space-y-1 text-sm text-slate-700">
            <div v-if="item.date" class="flex gap-2"><dt class="w-16 shrink-0 text-slate-500">Tanggal</dt><dd>{{ formatCalendarDate(item.date) }}</dd></div>
            <div v-if="item.time" class="flex gap-2"><dt class="w-16 shrink-0 text-slate-500">Waktu</dt><dd>{{ item.time }}</dd></div>
            <div v-if="item.location" class="flex gap-2"><dt class="w-16 shrink-0 text-slate-500">Tempat</dt><dd>{{ item.location }}</dd></div>
          </dl>
        </article>
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
