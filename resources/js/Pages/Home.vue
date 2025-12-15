<script setup>
import AppNav from '@/Layouts/AppNav.vue'
import { Head, useForm, usePage, Link } from '@inertiajs/vue3'
import EventList from '@/Components/Event/EventList.vue'
import { useToast } from 'vue-toastification'
import {computed, watch } from 'vue'

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    events: Object,
});

const form = useForm({})

const userNavigation = [
  { name: 'Bejelentkezés', href: route('login') },
  { name: 'Regisztráció', href: route('register') }
]

const toast = useToast()
const page = usePage()
const authUser = page.props.auth.user
const isLoggedIn = computed(() => !!page.props.auth?.user)

watch(
  () => page.props.flash,
  flash => {
    if (flash?.success) toast.success(flash.success)
    if (flash?.error) toast.error(flash.error)
  },
  { immediate: true }
)

</script>

<template>
    <Head title="Mini Események" />
    <div class="min-h-full">
        <AppNav :authUser="authUser" :canLogin="true" :canRegister="true" />

        <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 flex">
                <h1 class="text-3xl font-bold tracking-tight text-white flex-auto">Mini Events</h1>
                <Link
                    v-if="authUser"
                    :href="route('events.create')"
                    class="rounded bg-green-700 p-2 text-sm hover:bg-green-600 text-gray-300 cursor-pointer flex-none"
                    title="Uj esemény létrehozása"
                >
                    Új esemény létrehozása
                </Link>
            </div>
        </header>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <EventList :events="events" />
            </div>
        </main>
    </div>
</template>
