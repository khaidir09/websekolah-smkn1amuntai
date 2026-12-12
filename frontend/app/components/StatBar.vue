<script setup lang="ts">
/** Rincian jumlah per kategori sebagai bar horizontal (pengganti doughnut Chart.js lama). */
const props = defineProps<{ title: string, total: number, rows: Array<{ label: string, value: number }> }>()
const max = computed(() => Math.max(1, ...props.rows.map(r => r.value)))
</script>

<template>
  <div class="card p-6">
    <h3 class="text-center text-base font-bold text-ink sm:text-lg">{{ title }}</h3>
    <p class="mt-1 mb-5 text-center text-4xl font-bold tracking-tight text-brand-700 tabular-nums">{{ total }}</p>
    <dl class="space-y-3">
      <div v-for="row in rows" :key="row.label" class="grid grid-cols-[1fr_auto] gap-y-1.5 text-sm">
        <dt class="text-ink-secondary">{{ row.label }}</dt>
        <dd class="font-bold text-accent-700 tabular-nums">{{ row.value }}</dd>
        <dd class="col-span-2 h-2 overflow-hidden rounded-full bg-surface-subtle" aria-hidden="true">
          <div class="h-full rounded-full bg-accent-500 transition-[width] duration-300" :style="{ width: `${(row.value / max) * 100}%` }" />
        </dd>
      </div>
    </dl>
  </div>
</template>
