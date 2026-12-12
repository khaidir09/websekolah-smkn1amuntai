<script setup lang="ts">
import type { Me } from '~/types/api'

definePageMeta({ middleware: 'auth', verified: false })
useAccountPage('Verifikasi Email')

const route = useRoute()
const config = useRuntimeConfig()
const { user, request, setUser } = useAuth()
const backend = useBackendUrl()

const state = ref<'idle' | 'verifying' | 'verified' | 'invalid'>('idle')
const sending = ref(false)
const message = ref('')
const sent = ref(false)

const accountPath = computed(() => (user.value ? accountPathFor(user.value) : null))
const next = computed(() => safeRedirect(route.query.redirect) ?? (user.value ? homeFor(user.value, backend) : '/'))

async function refreshUser() {
  setUser((await request<{ data: Me }>('/me')).data)
}

onMounted(async () => {
  const url = route.query.url
  if (url === undefined) return
  if (!isVerificationUrl(url, config.public.apiBase)) {
    state.value = 'invalid'
    return
  }
  state.value = 'verifying'
  try {
    await request(url)
    await refreshUser()
    state.value = 'verified'
  }
  catch {
    state.value = 'invalid'
  }
})

async function resend() {
  sending.value = true
  message.value = ''
  try {
    await request('/auth/email/verification-notification', { method: 'POST' })
    sent.value = true
  }
  catch (error) {
    message.value = errorMessage(error)
  }
  finally {
    sending.value = false
  }
}
</script>

<template>
  <AuthCard title="Verifikasi Email">
    <LoadingState v-if="state === 'verifying'" label="Memverifikasi email…" />
    <template v-else-if="user?.email_verified">
      <FormAlert type="success">Email {{ user.email }} sudah terverifikasi.</FormAlert>
      <a v-if="isExternal(next)" :href="next" class="btn-primary mt-6 w-full">Lanjutkan</a>
      <NuxtLink v-else :to="next" class="btn-primary mt-6 w-full">Lanjutkan</NuxtLink>
    </template>
    <template v-else-if="user">
      <FormAlert v-if="state === 'invalid'" type="error" class="mb-4">Tautan verifikasi tidak valid atau sudah kedaluwarsa. Kirim ulang tautan di bawah.</FormAlert>
      <p class="text-sm leading-relaxed text-ink-secondary">
        Halaman ini memerlukan email yang sudah diverifikasi. Buka tautan verifikasi yang kami kirim ke
        <strong class="text-ink">{{ user.email }}</strong>.
      </p>
      <FormAlert v-if="sent" type="success" class="mt-4">Tautan verifikasi baru sudah dikirim. Periksa juga folder spam.</FormAlert>
      <FormAlert v-if="message" type="error" class="mt-4">{{ message }}</FormAlert>
      <button type="button" class="btn-primary mt-6 w-full" :disabled="sending" @click="resend">{{ sending ? 'Mengirim…' : 'Kirim ulang tautan verifikasi' }}</button>
      <p v-if="accountPath" class="mt-5 border-t border-border pt-4 text-sm text-ink-muted">
        Email salah? <NuxtLink :to="accountPath" class="font-medium text-brand-700 underline hover:text-brand-800">Ganti email di Akun Saya</NuxtLink>.
      </p>
    </template>
  </AuthCard>
</template>
