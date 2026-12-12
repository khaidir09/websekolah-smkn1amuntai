<script setup lang="ts">
withDefaults(defineProps<{ name: string, avatarUrl: string | null, caption?: string | null, detail?: string | null, eager?: boolean, heading?: 'h2' | 'h3' }>(), { heading: 'h2' })
</script>

<template>
  <div class="card flex flex-col items-center p-5 text-center sm:p-6">
    <img
      :src="avatarUrl || '/images/avatar-default.webp'"
      :alt="`Foto ${name}`"
      width="112"
      height="112"
      class="size-24 rounded-full bg-surface-subtle object-cover ring-3 ring-brand-100 sm:size-28"
      :loading="eager ? 'eager' : 'lazy'"
    >
    <p v-if="caption" class="mt-4 text-xs font-semibold text-accent-700 sm:text-sm">{{ caption }}</p>
    <component :is="heading" class="mt-1.5 text-base font-bold leading-snug text-ink">{{ name }}</component>
    <p v-if="detail" class="mt-1.5 text-sm text-ink-muted tabular-nums">{{ detail }}</p>
  </div>
</template>
