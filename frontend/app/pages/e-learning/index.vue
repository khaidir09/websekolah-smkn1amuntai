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
    <div class="container-page py-12">
      <div v-if="groups.length" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <section v-for="group in groups" :key="group.key" class="card">
          <h2 class="bg-brand-700 px-5 py-3 font-bold text-white">{{ group.title }}</h2>
          <ul class="divide-y divide-slate-100">
            <li v-for="course in group.items" :key="course.id">
              <NuxtLink :to="`/e-learning/${course.id}`" class="block px-5 py-2.5 text-sm hover:bg-brand-50 hover:text-brand-700">{{ course.name }}</NuxtLink>
            </li>
          </ul>
        </section>
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
