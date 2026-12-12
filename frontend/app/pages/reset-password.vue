<script setup lang="ts">
useAccountPage('Buat Password Baru')

const route = useRoute()
const { request } = useAuth()
const token = computed(() => (typeof route.query.token === 'string' ? route.query.token : ''))
const email = computed(() => (typeof route.query.email === 'string' ? route.query.email : ''))

const form = reactive({ password: '', password_confirmation: '' })
const errors = ref<Record<string, string[]>>({})
const message = ref('')
const sending = ref(false)

async function submit() {
  sending.value = true
  errors.value = {}
  message.value = ''
  try {
    await request('/auth/reset-password', { method: 'POST', body: { token: token.value, email: email.value, ...form } })
    await navigateTo({ path: '/login', query: { reset: '1' } })
  }
  catch (error) {
    const err = error as { statusCode?: number, data?: { errors?: Record<string, string[]> } }
    if (err.statusCode === 422) {
      errors.value = err.data?.errors ?? {}
      // Token salah/kedaluwarsa dilaporkan Fortify di kolom email.
      if (errors.value.email) message.value = `${errors.value.email[0]} Minta tautan baru di halaman lupa password.`
    }
    else {
      message.value = errorMessage(error)
    }
  }
  finally {
    form.password = ''
    form.password_confirmation = ''
    sending.value = false
  }
}
</script>

<template>
  <AuthCard title="Buat Password Baru" :subtitle="email ? `Untuk akun ${email}` : undefined">
    <FormAlert v-if="!token || !email" type="error">
      Tautan tidak lengkap. Buka lagi tautan dari email, atau <NuxtLink to="/lupa-password" class="font-medium underline">minta tautan baru</NuxtLink>.
    </FormAlert>
    <template v-else>
      <FormAlert v-if="message" type="error" class="mb-4">
        {{ message }} <NuxtLink to="/lupa-password" class="font-medium underline">Minta tautan baru</NuxtLink>
      </FormAlert>
      <form class="space-y-5" novalidate @submit.prevent="submit">
        <input type="email" name="email" :value="email" autocomplete="username" class="hidden" readonly>
        <div>
          <label for="reset-password" class="mb-1.5 block text-sm font-medium text-ink">Password baru</label>
          <input id="reset-password" v-model="form.password" type="password" name="password" required minlength="8" autocomplete="new-password" class="input" :aria-invalid="!!errors.password" aria-describedby="reset-password-hint">
          <p id="reset-password-hint" class="mt-1.5 text-sm" :class="errors.password ? 'text-red-700' : 'text-ink-muted'">{{ errors.password?.[0] ?? 'Minimal 8 karakter.' }}</p>
        </div>
        <div>
          <label for="reset-password-confirm" class="mb-1.5 block text-sm font-medium text-ink">Ulangi password baru</label>
          <input id="reset-password-confirm" v-model="form.password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
        </div>
        <button type="submit" class="btn-primary w-full" :disabled="sending">{{ sending ? 'Menyimpan…' : 'Simpan password' }}</button>
      </form>
    </template>
  </AuthCard>
</template>
