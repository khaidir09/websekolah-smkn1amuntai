<script setup lang="ts">
defineProps<{ title: string, subtitle?: string }>()
</script>

<template>
  <div class="bg-linear-to-r from-brand-900 via-brand-800 to-brand-700 py-10 text-center text-white sm:py-12">
    <div class="container-page">
      <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl lg:text-[2.125rem] lg:leading-tight">{{ title }}</h1>
        <p v-if="subtitle" class="mt-2.5 text-sm text-brand-100 sm:text-base">{{ subtitle }}</p>
        <slot />
        <div class="mx-auto mt-4 h-1 w-12 rounded-full bg-accent-500" aria-hidden="true" />
      </div>
    </div>
  </div>
</template>
