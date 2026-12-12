<script setup lang="ts">
import type { Information } from '~/types/api'

const props = defineProps<{ item: Information }>()
const to = computed(() => `/informasi-sekolah/${props.item.id}/${canonicalSlug(props.item.slug, props.item.title)}`)
</script>

<template>
  <article class="card p-5">
    <time v-if="item.created_at" :datetime="item.created_at" class="text-xs text-accent-700">{{ formatDate(item.created_at) }}</time>
    <h2 class="mt-1 font-bold leading-snug">
      <NuxtLink :to="to" class="hover:text-brand-700">{{ item.title }}</NuxtLink>
    </h2>
    <p v-if="item.excerpt" class="mt-2 line-clamp-2 text-sm text-slate-600">{{ item.excerpt }}</p>
  </article>
</template>
