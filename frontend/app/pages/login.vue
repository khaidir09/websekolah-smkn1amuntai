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
        <label for="login-email" class="mb-1 block text-sm font-medium">Email</label>
        <input id="login-email" v-model="form.email" type="email" name="email" required autocomplete="username" inputmode="email" class="input" :aria-invalid="!!errors.email" aria-describedby="login-email-err">
        <p v-if="errors.email" id="login-email-err" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
      </div>
      <div>
        <label for="login-password" class="mb-1 block text-sm font-medium">Password</label>
        <input id="login-password" v-model="form.password" type="password" name="password" required autocomplete="current-password" class="input" :aria-invalid="!!errors.password" aria-describedby="login-password-err">
        <p v-if="errors.password" id="login-password-err" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
        <label class="flex items-center gap-2">
          <input v-model="form.remember" type="checkbox" name="remember" class="size-4">
          Ingat saya
        </label>
        <NuxtLink to="/lupa-password" class="text-brand-700 underline">Lupa password?</NuxtLink>
      </div>
      <button type="submit" class="btn-primary w-full" :disabled="sending">{{ sending ? 'Memproses…' : 'Masuk' }}</button>
    </form>
    <p class="mt-6 text-sm text-slate-600">
      Siswa baru atau belum punya password? <NuxtLink to="/lupa-password" class="text-brand-700 underline">Aktifkan akun</NuxtLink> dengan email yang terdaftar di sekolah.
    </p>
  </AuthCard>
</template>
