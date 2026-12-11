<script setup lang="ts">
const props = defineProps<{ url: string | null | undefined, title: string }>()
const src = computed(() => safeYoutubeEmbed(props.url))
</script>

<template>
  <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-100">
    <iframe
      v-if="src"
      :src="src"
      :title="title"
      class="size-full border-0"
      loading="lazy"
      allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen
      referrerpolicy="strict-origin-when-cross-origin"
    />
    <p v-else class="flex size-full items-center justify-center p-4 text-center text-sm text-slate-500">Video tidak tersedia.</p>
  </div>
</template>
