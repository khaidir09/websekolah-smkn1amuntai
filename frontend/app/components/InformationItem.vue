<script setup lang="ts">
import type { Information } from '~/types/api'

const props = defineProps<{ item: Information }>()
const to = computed(() => `/informasi-sekolah/${props.item.id}/${canonicalSlug(props.item.slug, props.item.title)}`)
</script>

<template>
  <article class="card-interactive group relative border-l-4 border-l-brand-700 p-5">
    <time v-if="item.created_at" :datetime="item.created_at" class="text-xs font-medium text-accent-700">
      {{ formatDate(item.created_at) }}
    </time>
    <h2 class="mt-1 text-base font-bold leading-snug text-ink sm:text-lg">
      <NuxtLink
        :to="to"
        class="transition-colors group-hover:text-brand-700 after:absolute after:inset-0 focus-visible:outline-none focus-visible:after:rounded-(--radius-card) focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-brand-700"
      >
        {{ item.title }}
      </NuxtLink>
    </h2>
    <p v-if="item.excerpt" class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-muted">{{ item.excerpt }}</p>
  </article>
</template>
