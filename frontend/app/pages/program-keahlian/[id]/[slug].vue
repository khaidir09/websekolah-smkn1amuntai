<script setup lang="ts">
import type { Competency, Item } from '~/types/api'

definePageMeta({ validate: route => isNumericId(route.params.id) })

const route = useRoute()
const { data } = await useApiOrFail<Item<Competency>>(`/competencies/${route.params.id}`, 'Program keahlian tidak ditemukan')
const item = computed(() => data.value.data)
await useCanonicalSlug('/program-keahlian', item.value.id, item.value.slug)
usePageSeo(() => ({
  title: item.value.name,
  description: stripHtml(item.value.description) || `Program keahlian ${item.value.name} di SMK Negeri 1 Amuntai.`,
  image: item.value.galleries?.[0]?.photo_url,
}))
</script>

<template>
  <div>
    <PageHeader :title="item.name" subtitle="Program Keahlian" />
    <div class="container-page section-pad">
      <div v-if="item.galleries?.length" class="mb-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <img
          v-for="(g, i) in item.galleries"
          :key="g.id"
          :src="g.photo_url || ''"
          :alt="`${item.name} ${i + 1}`"
          width="480"
          height="320"
          class="aspect-[3/2] w-full rounded-(--radius-card) border border-border bg-surface-subtle object-cover"
          :loading="i < 3 ? 'eager' : 'lazy'"
        >
      </div>
      <div class="mx-auto max-w-3xl space-y-8">
        <ProseHtml :html="item.description" />
        <section v-if="item.muatan" class="border-t border-border pt-6">
          <h2 class="mb-3 text-xl font-bold text-brand-800">Muatan Keahlian</h2>
          <ProseHtml :html="item.muatan" />
        </section>
        <section v-if="item.prospek" class="border-t border-border pt-6">
          <h2 class="mb-3 text-xl font-bold text-brand-800">Prospek Pekerjaan</h2>
          <ProseHtml :html="item.prospek" />
        </section>
      </div>
      <section v-if="item.teachers?.length" class="mt-14 border-t border-border pt-12">
        <h2 class="section-title">Guru Produktif {{ item.name }}</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          <PersonCard v-for="t in item.teachers" :key="t.id" :name="t.name" :avatar-url="t.avatar_url" heading="h3" />
        </div>
      </section>
      <div class="mt-10 border-t border-border pt-6">
        <NuxtLink to="/program-keahlian" class="back-link">‹ Kembali ke Program Keahlian</NuxtLink>
      </div>
    </div>
  </div>
</template>
