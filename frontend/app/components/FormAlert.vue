<script setup lang="ts">
withDefaults(defineProps<{ type?: 'error' | 'success' | 'info' }>(), { type: 'info' })
</script>

<template>
  <div
    class="rounded-lg p-3 text-sm"
    :class="{ 'bg-red-50 text-red-800': type === 'error', 'bg-green-50 text-green-800': type === 'success', 'bg-brand-50 text-brand-900': type === 'info' }"
    :role="type === 'error' ? 'alert' : 'status'"
  >
    <slot />
  </div>
</template>
