<script setup lang="ts">
import type { Profile } from '~/types/api'

/** Ganti email (wajib password saat ini, lalu verifikasi ulang) dan ganti password. */
const { request, setUser } = useAuth()
const { data: profile, status, error, refresh } = await useProfile()

const emailForm = reactive({ email: '', current_password: '' })
const emailErrors = ref<Record<string, string[]>>({})
const emailMessage = ref<{ type: 'error' | 'success', text: string } | null>(null)
const savingEmail = ref(false)

watch(profile, (p) => {
  if (p) emailForm.email = p.email
}, { immediate: true })

async function saveEmail() {
  savingEmail.value = true
  emailErrors.value = {}
  emailMessage.value = null
  const before = profile.value?.email
  try {
    const res = await request<{ data: Profile }>('/me/profile', { method: 'PUT', body: { ...emailForm } })
    profile.value = res.data
    setUser(res.data)
    emailMessage.value = {
      type: 'success',
      text: res.data.email !== before ? `Email disimpan. Kami mengirim tautan verifikasi ke ${res.data.email}.` : 'Tidak ada perubahan email.',
    }
  }
  catch (e) {
    const err = e as { statusCode?: number, data?: { errors?: Record<string, string[]> } }
    if (err.statusCode === 422) emailErrors.value = err.data?.errors ?? {}
    else emailMessage.value = { type: 'error', text: errorMessage(e) }
  }
  finally {
    emailForm.current_password = ''
    savingEmail.value = false
  }
}

const pwForm = reactive({ current_password: '', password: '', password_confirmation: '' })
const pwErrors = ref<Record<string, string[]>>({})
const pwMessage = ref<{ type: 'error' | 'success', text: string } | null>(null)
const savingPw = ref(false)

async function savePassword() {
  savingPw.value = true
  pwErrors.value = {}
  pwMessage.value = null
  try {
    await request('/auth/user/password', { method: 'PUT', body: { ...pwForm } })
    pwMessage.value = { type: 'success', text: 'Password berhasil diganti.' }
  }
  catch (e) {
    const err = e as { statusCode?: number, data?: { errors?: Record<string, string[]> } }
    if (err.statusCode === 422) pwErrors.value = err.data?.errors ?? {}
    else pwMessage.value = { type: 'error', text: errorMessage(e) }
  }
  finally {
    Object.assign(pwForm, { current_password: '', password: '', password_confirmation: '' })
    savingPw.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <h1 class="page-heading">Akun Saya</h1>
    <LoadingState v-if="status === 'pending'" label="Memuat data akun…" />
    <FormAlert v-else-if="error" type="error">
      Data akun tidak bisa dimuat. <button type="button" class="font-medium underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="profile">
      <section class="card p-5 sm:p-6">
        <h2 class="text-base font-bold text-ink sm:text-lg">Data akun</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
          <div>
            <dt class="text-ink-muted">Nama</dt>
            <dd class="mt-0.5 font-semibold text-ink">{{ profile.name }}</dd>
          </div>
          <div v-if="profile.nisn || hasRole(profile, 'siswa')">
            <dt class="text-ink-muted">NISN</dt>
            <dd class="mt-0.5 font-semibold text-ink tabular-nums">{{ profile.nisn || '-' }}</dd>
          </div>
          <div v-if="profile.nip">
            <dt class="text-ink-muted">NIP</dt>
            <dd class="mt-0.5 font-semibold text-ink tabular-nums">{{ profile.nip }}</dd>
          </div>
        </dl>
        <p class="mt-4 border-t border-border pt-3 text-xs leading-relaxed text-ink-muted">
          Nama dan nomor induk dikelola sekolah. Hubungi tata usaha bila ada kesalahan.
        </p>
      </section>

      <section class="card p-5 sm:p-6">
        <h2 class="text-base font-bold text-ink sm:text-lg">Email</h2>
        <p v-if="!profile.email_verified" class="mt-2 rounded-(--radius-control) bg-accent-100 px-3 py-2 text-sm text-accent-700">
          Email belum terverifikasi. <NuxtLink to="/verifikasi-email" class="font-medium underline">Kirim tautan verifikasi</NuxtLink>
        </p>
        <FormAlert v-if="emailMessage" :type="emailMessage.type" class="mt-4">{{ emailMessage.text }}</FormAlert>
        <form class="mt-4 space-y-4" novalidate @submit.prevent="saveEmail">
          <div>
            <label for="akun-email" class="mb-1.5 block text-sm font-medium text-ink">Alamat email</label>
            <input id="akun-email" v-model="emailForm.email" type="email" name="email" required autocomplete="email" inputmode="email" class="input" :aria-invalid="!!emailErrors.email" aria-describedby="akun-email-err">
            <p v-if="emailErrors.email" id="akun-email-err" class="mt-1.5 text-sm text-red-700">{{ emailErrors.email[0] }}</p>
          </div>
          <div>
            <label for="akun-email-pw" class="mb-1.5 block text-sm font-medium text-ink">Password saat ini</label>
            <input id="akun-email-pw" v-model="emailForm.current_password" type="password" name="current_password" required autocomplete="current-password" class="input" :aria-invalid="!!emailErrors.current_password" aria-describedby="akun-email-pw-err">
            <p v-if="emailErrors.current_password" id="akun-email-pw-err" class="mt-1.5 text-sm text-red-700">{{ emailErrors.current_password[0] }}</p>
          </div>
          <button type="submit" class="btn-primary w-full sm:w-auto" :disabled="savingEmail">{{ savingEmail ? 'Menyimpan…' : 'Simpan email' }}</button>
        </form>
      </section>

      <section class="card p-5 sm:p-6">
        <h2 class="text-base font-bold text-ink sm:text-lg">Ganti password</h2>
        <FormAlert v-if="pwMessage" :type="pwMessage.type" class="mt-4">{{ pwMessage.text }}</FormAlert>
        <form class="mt-4 space-y-4" novalidate @submit.prevent="savePassword">
          <input type="email" name="username" :value="profile.email" autocomplete="username" class="hidden" readonly>
          <div>
            <label for="pw-current" class="mb-1.5 block text-sm font-medium text-ink">Password saat ini</label>
            <input id="pw-current" v-model="pwForm.current_password" type="password" name="current_password" required autocomplete="current-password" class="input" :aria-invalid="!!pwErrors.current_password" aria-describedby="pw-current-err">
            <p v-if="pwErrors.current_password" id="pw-current-err" class="mt-1.5 text-sm text-red-700">{{ pwErrors.current_password[0] }}</p>
          </div>
          <div>
            <label for="pw-new" class="mb-1.5 block text-sm font-medium text-ink">Password baru</label>
            <input id="pw-new" v-model="pwForm.password" type="password" name="password" required minlength="8" autocomplete="new-password" class="input" :aria-invalid="!!pwErrors.password" aria-describedby="pw-new-hint">
            <p id="pw-new-hint" class="mt-1.5 text-sm" :class="pwErrors.password ? 'text-red-700' : 'text-ink-muted'">{{ pwErrors.password?.[0] ?? 'Minimal 8 karakter.' }}</p>
          </div>
          <div>
            <label for="pw-confirm" class="mb-1.5 block text-sm font-medium text-ink">Ulangi password baru</label>
            <input id="pw-confirm" v-model="pwForm.password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
          </div>
          <button type="submit" class="btn-primary w-full sm:w-auto" :disabled="savingPw">{{ savingPw ? 'Menyimpan…' : 'Ganti password' }}</button>
        </form>
      </section>
    </template>
  </div>
</template>
