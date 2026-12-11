<script setup lang="ts">
/** Rincian jumlah per kategori sebagai bar horizontal (pengganti doughnut Chart.js lama). */
const props = defineProps<{ title: string, total: number, rows: Array<{ label: string, value: number }> }>()
const max = computed(() => Math.max(1, ...props.rows.map(r => r.value)))
</script>

<template>
  <div class="card p-6">
    <h3 class="text-center text-lg font-bold">{{ title }}</h3>
    <p class="mb-5 text-center text-4xl font-bold text-brand-700">{{ total }}</p>
    <dl class="space-y-3">
      <div v-for="row in rows" :key="row.label" class="grid grid-cols-[1fr_auto] gap-y-1 text-sm">
        <dt>{{ row.label }}</dt>
        <dd class="font-bold text-accent-700">{{ row.value }}</dd>
        <dd class="col-span-2 h-2 rounded-full bg-slate-100" aria-hidden="true">
          <div class="h-2 rounded-full bg-accent-500" :style="{ width: `${(row.value / max) * 100}%` }" />
        </dd>
      </div>
    </dl>
  </div>
</template>
