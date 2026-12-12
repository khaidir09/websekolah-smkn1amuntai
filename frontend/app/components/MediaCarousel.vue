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
      <button
        type="button"
        class="absolute top-1/2 left-2 z-10 inline-flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-border bg-surface/95 text-brand-700 shadow-md transition-colors hover:bg-brand-50 sm:left-3"
        aria-label="Sebelumnya"
        @click="scroll(-1)"
      >
        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" />
        </svg>
      </button>
      <button
        type="button"
        class="absolute top-1/2 right-2 z-10 inline-flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-border bg-surface/95 text-brand-700 shadow-md transition-colors hover:bg-brand-50 sm:right-3"
        aria-label="Berikutnya"
        @click="scroll(1)"
      >
        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
        </svg>
      </button>
    </template>
  </div>
</template>
