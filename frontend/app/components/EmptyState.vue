<script setup lang="ts">
withDefaults(defineProps<{ message?: string }>(), { message: 'Belum ada data.' })
</script>

<template>
  <div class="flex flex-col items-center gap-4 rounded-(--radius-card) border border-dashed border-border bg-surface-subtle px-6 py-12 text-center">
    <img src="/images/kosong.svg" alt="" width="200" height="160" class="h-36 w-auto sm:h-40" loading="lazy">
    <p class="max-w-sm text-sm leading-relaxed text-ink-muted sm:text-base">{{ message }}</p>
    <slot />
  </div>
</template>
