<script setup>
import AppNav from '@/Layouts/AppNav.vue'
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3'
import { useToast } from 'vue-toastification'

const props = defineProps({ event: Object, })
const toast = useToast()
const page = usePage()
const authUser = page.props.auth.user

function formatForInput(datetime) {
    const d = new Date(datetime)
    const pad = n => n.toString().padStart(2, '0')
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`
}

const form = useForm({
    name: props.event.name,
    description: props.event.description,
    limit: props.event.limit,
    starts_at: formatForInput(props.event.starts_at),
    image: null,
})


function submit() {
  router.post(
    route('events.update', props.event.id),
    {
      _method: 'put',
      ...form,
    },
    {
      forceFormData: true,
      onError: () => {
        toast.error('Hiba történt mentés közben')
      },
    }
  )
}

function destroy() {
  if (!confirm('Biztosan törlöd az eseményt?')) return

  form.delete(route('events.destroy', props.event.id), {
    onSuccess: () => {},
    onError: () => {
      toast.error('Hiba történt törlés közben')
    },
  })
}

</script>
<template>
    <Head title="Mini Események" />
    <div class="min-h-full">
        <AppNav :authUser="authUser" :canLogin="true" :canRegister="true" />

        <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold tracking-tight text-white">Mini Events - szerkesztés</h1>
            </div>
        </header>

        <main>
            <div class="max-w-3xl mx-auto p-4">
                <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block mb-1 font-medium text-white">Kép</label>

                    <input
                        type="file"
                        accept="image/*"
                        @change="e => form.image = e.target.files[0]"
                        class="w-full border rounded px-3 py-2 bg-white"
                    />

                    <p class="text-sm text-gray-400 mt-1">
                        Opcionális, max 3MB
                    </p>

                    <img
                        v-if="props.event.image_path"
                        :src="`/storage/${props.event.image_path}`"
                        class="mt-3 h-40 w-full object-cover rounded"
                    />
                </div>

                <div>
                    <label class="block mb-1 font-medium text-white">Név</label>
                    <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" />
                </div>

                <div>
                    <label class="block mb-1 font-medium text-white">Leírás</label>
                    <textarea v-model="form.description" class="w-full border rounded px-3 py-2" ></textarea>
                </div>

                <div>
                    <label class="block mb-1 font-medium text-white">Résztvevők limitje</label>
                    <input v-model="form.limit" type="number" class="w-full border rounded px-3 py-2" />
                </div>

                <div>
                    <label class="block mb-1 font-medium text-white">Kezdés időpontja</label>
                    <input v-model="form.starts_at" type="datetime-local" class="w-full border rounded px-3 py-2" />
                </div>

                <div class="flex space-x-4">
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded"
                        :disabled="form.processing">
                    Mentés
                    </button>

                    <button
                        type="button"
                        class="bg-red-600 text-white px-4 py-2 rounded"
                        @click="destroy"
                        :disabled="form.processing">
                    Esemény törlése
                    </button>
                </div>
                </form>
            </div>
        </main>
    </div>
</template>
