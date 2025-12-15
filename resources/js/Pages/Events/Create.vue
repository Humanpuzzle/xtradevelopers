<script setup>
import AppNav from '@/Layouts/AppNav.vue'
import { Head, useForm, router, usePage } from '@inertiajs/vue3'
import { useToast } from 'vue-toastification'

const toast = useToast()
const page = usePage()
const authUser = page.props.auth.user

const form = useForm({
  name: '',
  description: '',
  limit: 1,
  starts_at: '',
  image: null,
})

function submit() {
  router.post(
    route('events.store'),
    form,
    {
      forceFormData: true,
      onSuccess: () => {},
      onError: () => {
        toast.error('Hiba történt a létrehozás során')
      },
    }
  )
}
</script>

<template>
  <Head title="Esemény létrehozása" />

  <div class="min-h-full">
    <AppNav :authUser="authUser" />

    <header class="bg-gray-800">
      <div class="max-w-7xl mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold text-white">
          Új esemény létrehozása
        </h1>
      </div>
    </header>

    <main class="max-w-3xl mx-auto p-4">
      <form @submit.prevent="submit" class="space-y-4">

        <div>
            <label class="block mb-1 font-medium text-white">Kép</label>
            <input
                type="file"
                accept="image/*"
                @change="e => form.image = e.target.files[0]"
                class="w-full text-white"
            />
            <p class="text-sm text-gray-400 mt-1">
                Opcionális, max 3MB
            </p>
        </div>

        <div>
          <label class="block mb-1 text-white">Név</label>
          <input v-model="form.name" type="text" class="w-full border px-3 py-2 rounded" />
          <div v-if="form.errors.name" class="text-red-500 text-sm">
            {{ form.errors.name }}
          </div>
        </div>

        <div>
          <label class="block mb-1 text-white">Leírás</label>
          <textarea v-model="form.description" class="w-full border px-3 py-2 rounded"></textarea>
        </div>

        <div>
          <label class="block mb-1 text-white">Résztvevők limitje</label>
          <input v-model="form.limit" type="number" min="1" class="w-full border px-3 py-2 rounded" />
        </div>

        <div>
          <label class="block mb-1 text-white">Kezdés időpontja</label>
          <input
            v-model="form.starts_at"
            type="datetime-local"
            class="w-full border px-3 py-2 rounded"
          />
        </div>

        <button
          type="submit"
          class="bg-blue-600 text-white px-4 py-2 rounded"
          :disabled="form.processing"
        >
          Létrehozás
        </button>

      </form>
    </main>
  </div>
</template>
