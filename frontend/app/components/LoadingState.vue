<script setup lang="ts">
withDefaults(defineProps<{ label?: string }>(), { label: 'Memuat data…' })
</script>

<template>
  <div class="card flex items-center gap-3 p-5 text-sm text-ink-muted" role="status">
    <span class="size-5 shrink-0 animate-spin rounded-full border-2 border-brand-200 border-t-brand-700" aria-hidden="true" />
    <span>{{ label }}</span>
  </div>
</template>
