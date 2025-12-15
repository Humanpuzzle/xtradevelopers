<script setup>
import EventCard from './EventCard.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  events: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <div>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
      <EventCard
        v-for="event in events.data"
        :key="event.id"
        :event="event"
      />
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex flex-wrap justify-center gap-2">
        <Link
            v-for="(link, index) in events.links"
            :key="index"
            :href="link.url || '#'"
            v-html="link.label"
            class="rounded px-3 py-1 text-sm"
            :class="{
                'text-gray-200': link,
                'bg-indigo-600 text-white': link.active,
                'text-gray-400 pointer-events-none': !link.url,
            }"
        />
    </div>
  </div>
</template>
