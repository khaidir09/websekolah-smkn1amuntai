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
    <NuxtLink
      v-if="meta.current_page > 1"
      :to="linkTo(meta.current_page - 1)"
      class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-(--radius-control) border border-border bg-surface px-3.5 py-2 text-sm font-medium text-ink-secondary transition-colors hover:border-brand-700 hover:bg-brand-50 hover:text-brand-700"
      rel="prev"
    >
      ‹ Sebelumnya
    </NuxtLink>
    <template v-for="(page, i) in pages" :key="page">
      <span v-if="i > 0 && page - pages[i - 1]! > 1" class="inline-flex min-h-11 items-center px-1.5 text-sm text-ink-muted" aria-hidden="true">…</span>
      <NuxtLink
        :to="linkTo(page)"
        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-(--radius-control) border px-3.5 py-2 text-center text-sm font-medium tabular-nums transition-colors"
        :class="page === meta.current_page
          ? 'focus-on-dark border-brand-700 bg-brand-700 text-white'
          : 'border-border bg-surface text-ink-secondary hover:border-brand-700 hover:bg-brand-50 hover:text-brand-700'"
        :aria-current="page === meta.current_page ? 'page' : undefined"
      >
        {{ page }}
      </NuxtLink>
    </template>
    <NuxtLink
      v-if="meta.current_page < meta.last_page"
      :to="linkTo(meta.current_page + 1)"
      class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-(--radius-control) border border-border bg-surface px-3.5 py-2 text-sm font-medium text-ink-secondary transition-colors hover:border-brand-700 hover:bg-brand-50 hover:text-brand-700"
      rel="next"
    >
      Berikutnya ›
    </NuxtLink>
  </nav>
</template>
