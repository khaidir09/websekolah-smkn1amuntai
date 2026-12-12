<script setup lang="ts">
useAccountPage('Lupa Password / Aktivasi Akun')

const { request } = useAuth()
const email = ref('')
const errors = ref<Record<string, string[]>>({})
const message = ref('')
const sent = ref('')
const sending = ref(false)

async function submit() {
  sending.value = true
  errors.value = {}
  message.value = ''
  try {
    const res = await request<{ message: string }>('/auth/forgot-password', { method: 'POST', body: { email: email.value.trim() } })
    sent.value = res.message
  }
  catch (error) {
    const err = error as { statusCode?: number, data?: { errors?: Record<string, string[]> } }
    if (err.statusCode === 422) errors.value = err.data?.errors ?? {}
    else message.value = errorMessage(error)
  }
  finally {
    sending.value = false
  }
}
</script>

<template>
  <AuthCard title="Lupa Password / Aktivasi Akun" subtitle="Masukkan email yang terdaftar di sekolah. Kami akan mengirim tautan untuk membuat password baru.">
    <FormAlert v-if="sent" type="success">{{ sent }}</FormAlert>
    <template v-else>
      <FormAlert v-if="message" type="error" class="mb-4">{{ message }}</FormAlert>
      <form class="space-y-5" novalidate @submit.prevent="submit">
        <div>
          <label for="forgot-email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
          <input id="forgot-email" v-model="email" type="email" name="email" required autocomplete="email" inputmode="email" class="input" :aria-invalid="!!errors.email" aria-describedby="forgot-email-err">
          <p v-if="errors.email" id="forgot-email-err" class="mt-1.5 text-sm text-red-700">{{ errors.email[0] }}</p>
        </div>
        <button type="submit" class="btn-primary w-full" :disabled="sending">{{ sending ? 'Mengirim…' : 'Kirim tautan' }}</button>
      </form>
    </template>
    <div class="mt-6 border-t border-border pt-4">
      <NuxtLink to="/login" class="back-link">‹ Kembali ke halaman masuk</NuxtLink>
    </div>
  </AuthCard>
</template>
