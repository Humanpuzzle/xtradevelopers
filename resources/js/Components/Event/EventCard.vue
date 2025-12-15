<script setup>
import { computed, onMounted, ref  } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import { useToast } from "vue-toastification";

const { event } = defineProps({
    'event': {
        type: Object,
        required: true,
    }
});

const page = usePage()
const toast = useToast()

const hasRegistered = ref(event.is_registered)
const registrationsCount = ref(event.event_registrations_count)
const limit = event.limit

const isFull = computed(() => registrationsCount.value >= limit)
const isLoggedIn = computed(() => !!page.props.auth?.user)

const register = async () => {
    try {
        const { data } = await axios.post(route('events.register', event.id));
        toast.success(data.success);

        // frissítjük a gomb állapotot
        hasRegistered.value = data.event.is_registered;
        registrationsCount.value = data.event.event_registrations_count;
    } catch (err) {
        toast.error(err.response?.data?.error || 'Hiba történt');
    }
}

onMounted(() => {
  console.log(event)
})

</script>

<template>
  <div class="rounded-lg bg-gray-800 p-5 shadow">
    <img
      class="mb-3 h-40 w-full rounded object-cover"
      :src="event.image_path ?? '/images/placeholder.jpg'"
      alt=""
    />

    <h3 class="text-lg font-semibold text-white"> {{ event.name }} </h3>
    <p class="mt-2 text-sm text-gray-400 line-clamp-3"> {{ event.description }} </p>

    <div class="mt-4 text-sm text-gray-400">
        <div> {{ registrationsCount }} / {{ event.limit }} fő </div>
        <div class="mt-1"> {{ new Date(event.starts_at).toLocaleString('hu-HU') }} </div>
    </div>
    <div class="mt-4 text-sm text-gray-400">
        <button
            v-if="hasRegistered && isLoggedIn"
            disabled
            class="w-full rounded bg-gray-600 py-2 text-sm text-gray-300 cursor-not-allowed"
        >
            Már jelentkeztél
        </button>

        <button
            v-else-if="isFull"
            disabled
            class="w-full rounded bg-red-600/50 py-2 text-sm text-white cursor-not-allowed"
        >
            Betelt
        </button>

        <button
            v-else-if="isLoggedIn && !isFull"
            @click="register"
            as="button"
            class="w-full rounded bg-indigo-600 hover:bg-indigo-700 py-2 text-sm font-semibold text-white transition"
        >
            Jelentkezem
        </button>
    </div>
  </div>
</template>
