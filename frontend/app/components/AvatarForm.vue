<script setup lang="ts">
import type { Profile } from '~/types/api'

const MAX_BYTES = 2 * 1024 * 1024
const TYPES = ['image/jpeg', 'image/png', 'image/webp']

const { request, user, setUser } = useAuth()
const file = ref<File | null>(null)
const preview = ref<string | null>(null)
const message = ref<{ type: 'error' | 'success', text: string } | null>(null)
const saving = ref(false)

function onChange(event: Event) {
  message.value = null
  const picked = (event.target as HTMLInputElement).files?.[0] ?? null
  if (preview.value) URL.revokeObjectURL(preview.value)
  preview.value = null
  file.value = null
  if (!picked) return
  if (!TYPES.includes(picked.type)) {
    message.value = { type: 'error', text: 'Foto harus berformat JPG, PNG, atau WebP.' }
    return
  }
  if (picked.size > MAX_BYTES) {
    message.value = { type: 'error', text: 'Ukuran foto maksimal 2 MB.' }
    return
  }
  file.value = picked
  preview.value = URL.createObjectURL(picked)
}

async function save() {
  if (!file.value) return
  saving.value = true
  message.value = null
  try {
    const body = new FormData()
    body.append('photo', file.value)
    const res = await request<{ data: Profile }>('/me/avatar', { method: 'POST', body })
    setUser(res.data)
    message.value = { type: 'success', text: 'Foto profil berhasil diganti.' }
    file.value = null
    if (preview.value) URL.revokeObjectURL(preview.value)
    preview.value = null
  }
  catch (e) {
    message.value = { type: 'error', text: errorMessage(e, 'Foto belum tersimpan. Silakan coba lagi.') }
  }
  finally {
    saving.value = false
  }
}

onBeforeUnmount(() => {
  if (preview.value) URL.revokeObjectURL(preview.value)
})
</script>

<template>
  <div class="space-y-6">
    <h1 class="text-2xl font-bold text-brand-700">Foto Profil</h1>
    <section class="card p-5 sm:p-6">
      <div class="flex flex-col items-center gap-6 sm:flex-row sm:items-start">
        <img
          :src="preview ?? user?.avatar_url ?? '/images/avatar-default.webp'"
          alt="Foto profil"
          width="160"
          height="160"
          class="size-40 shrink-0 rounded-full border border-slate-200 bg-slate-100 object-cover"
          data-testid="avatar-preview"
        >
        <form class="w-full space-y-4" @submit.prevent="save">
          <FormAlert v-if="message" :type="message.type">{{ message.text }}</FormAlert>
          <div>
            <label for="avatar-file" class="mb-1 block text-sm font-medium">Pilih foto</label>
            <input id="avatar-file" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-brand-700" aria-describedby="avatar-hint" @change="onChange">
            <p id="avatar-hint" class="mt-1 text-sm text-slate-500">JPG, PNG, atau WebP, maksimal 2 MB.</p>
          </div>
          <button type="submit" class="btn-primary w-full sm:w-auto" :disabled="!file || saving">{{ saving ? 'Mengunggah…' : 'Simpan foto' }}</button>
        </form>
      </div>
    </section>
  </div>
</template>
