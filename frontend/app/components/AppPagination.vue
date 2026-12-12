<script setup lang="ts">
const props = defineProps<{ meta: { current_page: number, last_page: number } }>()
const route = useRoute()

const pages = computed(() => {
  const { current_page: current, last_page: last } = props.meta
  const set = new Set([1, last, current - 1, current, current + 1].filter(p => p >= 1 && p <= last))
  return [...set].sort((a, b) => a - b)
})
const linkTo = (page: number) => ({ path: route.path, query: { ...route.query, page: page > 1 ? String(page) : undefined } })
</script>

<template>
  <nav v-if="meta.last_page > 1" class="mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Halaman">
    <NuxtLink v-if="meta.current_page > 1" :to="linkTo(meta.current_page - 1)" class="pg" rel="prev">‹ Sebelumnya</NuxtLink>
    <template v-for="(page, i) in pages" :key="page">
      <span v-if="i > 0 && page - pages[i - 1]! > 1" class="px-1 text-slate-400">…</span>
      <NuxtLink :to="linkTo(page)" class="pg" :class="{ 'pg-active': page === meta.current_page }" :aria-current="page === meta.current_page ? 'page' : undefined">{{ page }}</NuxtLink>
    </template>
    <NuxtLink v-if="meta.current_page < meta.last_page" :to="linkTo(meta.current_page + 1)" class="pg" rel="next">Berikutnya ›</NuxtLink>
  </nav>
</template>

<style scoped>
@reference '~/assets/css/main.css';
.pg { @apply min-w-10 rounded-lg border border-slate-300 px-3 py-2 text-center text-sm hover:border-brand-700 hover:text-brand-700; }
.pg-active { @apply border-brand-700 bg-brand-700 text-white hover:text-white; }
</style>
