<script setup lang="ts">
defineProps<{ title: string, subtitle?: string }>()
</script>

<template>
  <div class="flex flex-1 items-center justify-center bg-surface-subtle px-4 py-10 sm:py-16">
    <div class="card mx-auto w-full max-w-md border-t-4 border-t-brand-700 p-6 sm:p-8">
      <h1 class="text-2xl font-bold tracking-tight text-brand-800">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ subtitle }}</p>
      <div class="mt-6">
        <slot />
      </div>
    </div>
  </div>
</template>
