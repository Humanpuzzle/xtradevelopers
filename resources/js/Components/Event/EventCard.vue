<script setup>
import { computed, onMounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const { event } = defineProps({
    'event': {
        type: Object,
        required: true,
    }
})

const page = usePage()

const isFull = computed(() =>
  event.event_registrations_count >= event.limit
)

const isLoggedIn = computed(() =>
  !!page.props.auth?.user
)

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
        <div> {{ event.event_registrations_count }} / {{ event.limit }} fő </div>
        <div class="mt-1"> {{ new Date(event.starts_at).toLocaleString('hu-HU') }} </div>
    </div>
    <div class="mt-4 text-sm text-gray-400">
        <button
            v-if="event.is_registered && isLoggedIn"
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

        <Link
            v-else-if="isLoggedIn && !isFull"
            method="post"
            :href="route('events.register', event.id)"
            as="button"
            class="w-full rounded bg-indigo-600 hover:bg-indigo-700 py-2 text-sm font-semibold text-white transition"
        >
            Jelentkezem
        </Link>
    </div>
  </div>
</template>
