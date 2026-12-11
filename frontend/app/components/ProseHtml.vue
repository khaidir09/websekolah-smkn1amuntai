<script setup lang="ts">
/**
 * Satu-satunya tempat `v-html` di portal. Isinya HTML dari API yang sudah dibersihkan
 * server (`App\Support\PublicHtml`, profil purifier `rich`). Jangan pakai untuk field lain.
 */
defineProps<{ html: string | null | undefined }>()
</script>

<template>
  <!-- eslint-disable-next-line vue/no-v-html -->
  <div v-if="html" class="prose-html" v-html="html" />
</template>
