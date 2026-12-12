<script setup lang="ts">
useAccountPage('Masuk')

const route = useRoute()
const { login, fetchUser } = useAuth()
const backend = useBackendUrl()

const form = reactive({ email: '', password: '', remember: false })
const errors = ref<Record<string, string[]>>({})
const message = ref('')
const sending = ref(false)

const notice = computed(() => {
  if (route.query.reset) return 'Password berhasil disimpan. Silakan masuk dengan password baru.'
  return ''
})

async function go(user: Parameters<typeof homeFor>[0]) {
  const target = safeRedirect(route.query.redirect) ?? homeFor(user, backend)
  await navigateTo(target, { external: isExternal(target), replace: true })
}

// Sudah login → langsung ke halaman tujuan.
onMounted(async () => {
  const user = await fetchUser(true).catch(() => null)
  if (user) await go(user)
})

async function submit() {
  sending.value = true
  errors.value = {}
  message.value = ''
  try {
    await go(await login({ ...form, email: form.email.trim() }))
  }
  catch (error) {
    const err = error as { statusCode?: number, data?: { errors?: Record<string, string[]> } }
    if (err.statusCode === 422) errors.value = err.data?.errors ?? {}
    else message.value = errorMessage(error, 'Tidak bisa masuk saat ini. Silakan coba beberapa saat lagi.')
  }
  finally {
    form.password = ''
    sending.value = false
  }
}
</script>

<template>
  <AuthCard title="Masuk" subtitle="Masuk dengan akun siswa, guru, atau tenaga administrasi.">
    <FormAlert v-if="notice" type="success" class="mb-4">{{ notice }}</FormAlert>
    <FormAlert v-if="message" type="error" class="mb-4">{{ message }}</FormAlert>
    <form class="space-y-5" novalidate @submit.prevent="submit">
      <div>
        <label for="login-email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
        <input id="login-email" v-model="form.email" type="email" name="email" required autocomplete="username" inputmode="email" class="input" :aria-invalid="!!errors.email" aria-describedby="login-email-err">
        <p v-if="errors.email" id="login-email-err" class="mt-1.5 text-sm text-red-700">{{ errors.email[0] }}</p>
      </div>
      <div>
        <label for="login-password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
        <input id="login-password" v-model="form.password" type="password" name="password" required autocomplete="current-password" class="input" :aria-invalid="!!errors.password" aria-describedby="login-password-err">
        <p v-if="errors.password" id="login-password-err" class="mt-1.5 text-sm text-red-700">{{ errors.password[0] }}</p>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
        <label class="inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-ink-secondary">
          <input v-model="form.remember" type="checkbox" name="remember" class="size-4.5 rounded accent-brand-700">
          <span>Ingat saya</span>
        </label>
        <NuxtLink to="/lupa-password" class="inline-flex min-h-11 items-center font-medium text-brand-700 underline hover:text-brand-800">
          Lupa password?
        </NuxtLink>
      </div>
      <button type="submit" class="btn-primary w-full" :disabled="sending">{{ sending ? 'Memproses…' : 'Masuk' }}</button>
    </form>
    <p class="mt-6 border-t border-border pt-5 text-sm leading-relaxed text-ink-muted">
      Siswa baru atau belum punya password? <NuxtLink to="/lupa-password" class="font-medium text-brand-700 underline hover:text-brand-800">Aktifkan akun</NuxtLink> dengan email yang terdaftar di sekolah.
    </p>
  </AuthCard>
</template>
