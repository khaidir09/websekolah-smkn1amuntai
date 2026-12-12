<script setup lang="ts" generic="T extends { id: number }">
/** Carousel scroll-snap tanpa library. Slot `item` merender satu slide. */
const props = withDefaults(defineProps<{ items: T[], label: string, itemClass?: string, autoplay?: number }>(), {
  itemClass: 'w-full',
  autoplay: 0,
})
const track = ref<HTMLElement | null>(null)
let timer: ReturnType<typeof setInterval> | undefined

function scroll(direction: 1 | -1) {
  const el = track.value
  if (!el) return
  const atEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4
  if (direction === 1 && atEnd) el.scrollTo({ left: 0, behavior: 'smooth' })
  else el.scrollBy({ left: direction * el.clientWidth * 0.9, behavior: 'smooth' })
}

function stop() {
  if (timer) clearInterval(timer)
  timer = undefined
}
onMounted(() => {
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  if (props.autoplay > 0 && props.items.length > 1 && !reduced) timer = setInterval(() => scroll(1), props.autoplay)
})
onBeforeUnmount(stop)
</script>

<template>
  <div class="relative" role="region" :aria-label="label" aria-roledescription="carousel" @mouseenter="stop" @focusin="stop">
    <div ref="track" class="scrollbar-none flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth">
      <div v-for="(item, index) in items" :key="item.id" class="shrink-0 snap-start" :class="itemClass" role="group" :aria-label="`${index + 1} dari ${items.length}`">
        <slot name="item" :item="item" :index="index" />
      </div>
    </div>
    <template v-if="items.length > 1">
      <button type="button" class="carousel-btn left-2" aria-label="Sebelumnya" @click="scroll(-1)">‹</button>
      <button type="button" class="carousel-btn right-2" aria-label="Berikutnya" @click="scroll(1)">›</button>
    </template>
  </div>
</template>

<style scoped>
@reference '~/assets/css/main.css';
.carousel-btn { @apply absolute top-1/2 z-10 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-brand-700 shadow hover:bg-white; }
</style>
