<script setup lang="ts">
import type { News } from '~/types/api'

const props = defineProps<{ item: News }>()
const to = computed(() => `/berita-sekolah/${props.item.id}/${canonicalSlug(props.item.slug, props.item.title)}`)
</script>

<template>
  <article class="card-interactive group relative flex flex-col">
    <div class="aspect-[16/10] overflow-hidden bg-surface-subtle">
      <img
        v-if="item.photo_url"
        :src="item.photo_url"
        alt=""
        width="640"
        height="400"
        class="size-full object-cover transition-transform duration-300 group-hover:scale-105"
        loading="lazy"
      >
      <div v-else class="flex size-full items-center justify-center bg-brand-50 text-brand-700/40" aria-hidden="true">
        <svg class="size-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5" />
        </svg>
      </div>
    </div>
    <div class="flex flex-1 flex-col p-5">
      <time v-if="item.created_at" :datetime="item.created_at" class="text-xs font-medium text-accent-700">
        {{ formatDate(item.created_at) }}
      </time>
      <h2 class="mt-1.5 text-base font-bold leading-snug text-ink">
        <NuxtLink
          :to="to"
          class="transition-colors group-hover:text-brand-700 after:absolute after:inset-0 focus-visible:outline-none focus-visible:after:rounded-(--radius-card) focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-brand-700"
        >
          {{ item.title }}
        </NuxtLink>
      </h2>
      <p v-if="item.excerpt" class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink-muted">{{ item.excerpt }}</p>
    </div>
  </article>
</template>
