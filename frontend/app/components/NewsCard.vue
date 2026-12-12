<script setup lang="ts">
import type { News } from '~/types/api'

const props = defineProps<{ item: News }>()
const to = computed(() => `/berita-sekolah/${props.item.id}/${canonicalSlug(props.item.slug, props.item.title)}`)
</script>

<template>
  <article class="card group flex flex-col">
    <NuxtLink :to="to" class="block aspect-[16/10] overflow-hidden bg-slate-100" tabindex="-1" aria-hidden="true">
      <img v-if="item.photo_url" :src="item.photo_url" alt="" width="640" height="400" class="size-full object-cover transition-transform group-hover:scale-105" loading="lazy">
    </NuxtLink>
    <div class="flex flex-1 flex-col p-5">
      <time v-if="item.created_at" :datetime="item.created_at" class="text-xs text-accent-700">{{ formatDate(item.created_at) }}</time>
      <h2 class="mt-2 font-bold leading-snug">
        <NuxtLink :to="to" class="hover:text-brand-700">{{ item.title }}</NuxtLink>
      </h2>
      <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ item.excerpt }}</p>
    </div>
  </article>
</template>
