<script setup lang="ts">
/** Cloudflare Turnstile (mode explicit). Hanya dipasang kalau site key diisi. */
interface TurnstileApi {
  render: (el: HTMLElement, options: Record<string, unknown>) => string
  reset: (id?: string) => void
  remove: (id: string) => void
}
declare global {
  interface Window { turnstile?: TurnstileApi, onTurnstileLoad?: () => void }
}

const props = defineProps<{ siteKey: string }>()
const token = defineModel<string>({ default: '' })
const el = ref<HTMLElement | null>(null)
let widgetId: string | undefined

useHead({
  script: [{ src: 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad', async: true, defer: true, key: 'turnstile' }],
})

function render() {
  if (!el.value || !window.turnstile || widgetId) return
  widgetId = window.turnstile.render(el.value, {
    'sitekey': props.siteKey,
    'language': 'id',
    'callback': (t: string) => (token.value = t),
    'expired-callback': () => (token.value = ''),
    'error-callback': () => (token.value = ''),
  })
}

defineExpose({
  reset() {
    token.value = ''
    if (widgetId) window.turnstile?.reset(widgetId)
  },
})

onMounted(() => {
  if (window.turnstile) render()
  else window.onTurnstileLoad = render
})
onBeforeUnmount(() => {
  if (widgetId) window.turnstile?.remove(widgetId)
})
</script>

<template>
  <div ref="el" class="min-h-16" />
</template>
