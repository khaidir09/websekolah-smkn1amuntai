<script setup lang="ts">
defineProps<{ title: string, subtitle?: string }>()
</script>

<template>
  <div class="bg-slate-50 px-4 py-10 sm:py-16">
    <div class="card mx-auto w-full max-w-md p-6 sm:p-8">
      <h1 class="text-2xl font-bold text-brand-700">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1 text-sm text-slate-600">{{ subtitle }}</p>
      <div class="mt-6">
        <slot />
      </div>
    </div>
  </div>
</template>
