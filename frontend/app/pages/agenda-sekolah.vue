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
    <div class="container-page section-pad">
      <div v-if="data.data.length" class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        <article v-for="item in data.data" :key="item.id" class="card border-t-[3px] border-t-accent-500 p-5">
          <h2 class="mb-3 text-base font-bold leading-snug text-ink sm:text-lg">{{ item.name }}</h2>
          <dl class="space-y-1.5 text-sm text-ink-secondary">
            <div v-if="item.date" class="flex gap-3">
              <dt class="w-16 shrink-0 text-ink-muted">Tanggal</dt>
              <dd class="font-medium text-ink tabular-nums">{{ formatCalendarDate(item.date) }}</dd>
            </div>
            <div v-if="item.time" class="flex gap-3">
              <dt class="w-16 shrink-0 text-ink-muted">Waktu</dt>
              <dd class="tabular-nums">{{ item.time }}</dd>
            </div>
            <div v-if="item.location" class="flex gap-3">
              <dt class="w-16 shrink-0 text-ink-muted">Tempat</dt>
              <dd>{{ item.location }}</dd>
            </div>
          </dl>
        </article>
      </div>
      <EmptyState v-else />
      <AppPagination :meta="data.meta" />
    </div>
  </div>
</template>
