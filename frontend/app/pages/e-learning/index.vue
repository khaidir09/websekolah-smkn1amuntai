<script setup lang="ts">
import type { Course, Paginated } from '~/types/api'

/** Urutan dan judul kategori sama dengan halaman lama. Kategori lain ditampilkan di belakang. */
const KNOWN = [
  ['Muatan Nasional', 'A. Muatan Nasional'],
  ['Muatan Kewilayahan', 'B. Muatan Kewilayahan'],
  ['Muatan Peminatan Kejuruan', 'C. Muatan Kejuruan'],
  ['Kompetensi Keahlian', 'C3. Kompetensi Keahlian'],
] as const

const { data } = await useApiOrFail<Paginated<Course>>('/courses', undefined, { query: { per_page: 50 } })
const { data: more } = await useApi<Paginated<Course>>('/courses', { query: { per_page: 50, page: 2 }, immediate: data.value.meta.last_page > 1 })

const groups = computed(() => {
  const courses = [...data.value.data, ...(data.value.meta.last_page > 1 ? more.value?.data ?? [] : [])]
  const byCategory = new Map<string, Course[]>()
  for (const c of courses) {
    const key = c.category ?? 'Lainnya'
    byCategory.set(key, [...(byCategory.get(key) ?? []), c])
  }
  const known = KNOWN.map(([key, title]) => ({ key, title, items: byCategory.get(key) ?? [] }))
  const others = [...byCategory.entries()].filter(([key]) => !KNOWN.some(([k]) => k === key)).map(([key, items]) => ({ key, title: key, items }))
  return [...known, ...others].filter(g => g.items.length)
})

usePageSeo({ title: 'E-Learning', description: 'Materi pembelajaran daring (e-learning) SMK Negeri 1 Amuntai per mata pelajaran.' })
</script>

<template>
  <div>
    <PageHeader title="E-Learning" subtitle="Masuk dengan akun siswa untuk membuka materi." />
    <div class="container-page section-pad">
      <div v-if="groups.length" class="grid items-start gap-6 md:grid-cols-2 lg:grid-cols-3">
        <section v-for="group in groups" :key="group.key" class="card">
          <h2 class="bg-brand-800 px-5 py-3.5 text-base font-bold text-white">{{ group.title }}</h2>
          <ul class="divide-y divide-border">
            <li v-for="course in group.items" :key="course.id">
              <NuxtLink
                :to="`/e-learning/${course.id}`"
                class="group flex min-h-11 items-center justify-between gap-2 px-5 py-2.5 text-sm font-medium text-ink-secondary transition-colors hover:bg-brand-50 hover:text-brand-700 focus-visible:outline-offset-[-2px]"
              >
                <span>{{ course.name }}</span>
                <svg class="size-4 shrink-0 text-ink-muted transition-colors group-hover:text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                </svg>
              </NuxtLink>
            </li>
          </ul>
        </section>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
