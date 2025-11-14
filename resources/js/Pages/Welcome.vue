<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
});
</script>

<template>
    <Head title="Welcome" />

    <div class="relative min-h-screen bg-gradient-to-br from-gray-100 via-white to-gray-200">

        <div
            class="pointer-events-none absolute inset-0 overflow-hidden"
            aria-hidden="true"
        >
            <svg
                class="absolute left-1/2 top-0 -translate-x-1/2 opacity-30"
                width="1000"
                height="1000"
                fill="none"
            >
                <defs>
                    <pattern
                        id="circles"
                        x="0"
                        y="0"
                        width="40"
                        height="40"
                        patternUnits="userSpaceOnUse"
                    >
                        <circle cx="5" cy="5" r="1.5" fill="#d1d5db"></circle>
                    </pattern>
                </defs>
                <rect width="1000" height="1000" fill="url(#circles)"></rect>
            </svg>
        </div>

        <main class="flex items-center justify-center min-h-screen px-4 py-12 relative z-10">
            <div class="w-full max-w-lg bg-white/70 backdrop-blur-lg shadow-xl rounded-2xl p-10 border border-white/40">

                <h1 class="text-3xl font-bold mb-3 text-gray-800 text-center">
                    Welcome
                </h1>
                <p class="text-sm text-gray-500 text-center mb-8">
                    Welcome — log in or register to continue.
                </p>

                <div class="flex justify-center gap-4 mb-8">
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium shadow hover:bg-blue-700 transition"
                    >
                        Log in
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-gray-700 shadow hover:bg-gray-50 transition"
                    >
                        Register
                    </Link>
                </div>

                <div class="text-center text-xs text-gray-500">
                    <div>Laravel v{{ laravelVersion }}</div>
                    <div>PHP v{{ phpVersion }}</div>
                </div>
            </div>
        </main>
    </div>
</template>

<script>
export default {
    layout: null,
};
</script>
