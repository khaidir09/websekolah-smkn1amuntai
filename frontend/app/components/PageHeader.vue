<script setup lang="ts">
defineProps<{ title: string, subtitle?: string }>()
</script>

<template>
  <div class="bg-gradient-to-r from-brand-800 to-brand-600 py-10 text-center text-white">
    <div class="container-page">
      <h1 class="text-2xl font-bold sm:text-3xl">{{ title }}</h1>
      <p v-if="subtitle" class="mt-2 text-sm text-brand-100">{{ subtitle }}</p>
      <slot />
    </div>
  </div>
</template>
