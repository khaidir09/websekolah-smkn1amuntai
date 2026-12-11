<script setup lang="ts">
withDefaults(defineProps<{ name: string, avatarUrl: string | null, caption?: string | null, detail?: string | null, eager?: boolean, heading?: 'h2' | 'h3' }>(), { heading: 'h2' })
</script>

<template>
  <div class="card flex flex-col items-center p-5 text-center">
    <img
      :src="avatarUrl || '/images/avatar-default.webp'"
      :alt="`Foto ${name}`"
      width="112"
      height="112"
      class="size-28 rounded-full bg-slate-100 object-cover"
      :loading="eager ? 'eager' : 'lazy'"
    >
    <p v-if="caption" class="mt-4 text-sm font-medium text-accent-700">{{ caption }}</p>
    <component :is="heading" class="mt-1 font-bold text-ink">{{ name }}</component>
    <p v-if="detail" class="mt-1 text-sm text-slate-500">{{ detail }}</p>
  </div>
</template>
