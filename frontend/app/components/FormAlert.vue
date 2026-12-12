<script setup lang="ts">
withDefaults(defineProps<{ type?: 'error' | 'success' | 'info' }>(), { type: 'info' })
</script>

<template>
  <div
    class="flex items-start gap-3 rounded-(--radius-card) border px-4 py-3 text-sm leading-relaxed"
    :class="{
      'border-red-200 bg-red-50 text-red-800': type === 'error',
      'border-emerald-200 bg-emerald-50 text-emerald-900': type === 'success',
      'border-brand-200 bg-brand-50 text-brand-900': type === 'info',
    }"
    :role="type === 'error' ? 'alert' : 'status'"
  >
    <svg
      v-if="type === 'error'"
      class="mt-0.5 size-5 shrink-0 text-red-700"
      viewBox="0 0 20 20"
      fill="currentColor"
      aria-hidden="true"
    >
      <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
    </svg>
    <svg
      v-else-if="type === 'success'"
      class="mt-0.5 size-5 shrink-0 text-emerald-700"
      viewBox="0 0 20 20"
      fill="currentColor"
      aria-hidden="true"
    >
      <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
    </svg>
    <svg
      v-else
      class="mt-0.5 size-5 shrink-0 text-brand-700"
      viewBox="0 0 20 20"
      fill="currentColor"
      aria-hidden="true"
    >
      <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" />
    </svg>
    <div class="min-w-0 flex-1">
      <slot />
    </div>
  </div>
</template>
