<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

defineProps({
    reviews: Object,
});

const formatDate = (date) => {
    if (!date) return "";
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, "0");
    const month = String(d.getMonth() + 1).padStart(2, "0");
    const year = d.getFullYear();
    return `${day}.${month}.${year}`;
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Trustpilot Reviews
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="reviews.data.length">
                    <div
                        v-for="review in reviews.data"
                        :key="review.id"
                        class="bg-white p-4 mb-6 rounded shadow"
                    >
                        <div class="flex items-center gap-3 mb-2">
                            <img
                                v-if="review.avatar"
                                :src="`/storage-file/${review.avatar}`"
                                alt="avatar"
                                class="w-12 h-12 rounded-full"
                            />
                            <div>
                                <div class="font-semibold">{{ review.username }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ review.reviews_count }} reviews • {{ review.country }}
                                </div>
                            </div>
                        </div>

                        <div class="text-yellow-500 font-bold mb-1">
                            Rating: {{ review.rating }}/5
                        </div>
                        <div class="font-semibold mb-1">{{ review.title }}</div>
                        <div class="mb-2 whitespace-pre-line">{{ review.text }}</div>

                        <div class="text-sm text-gray-400">
                            Review date: {{ review.review_date }}<br />
                            Experience date: {{ formatDate(review.experience_date) }}
                        </div>

                        <div
                            v-if="review.trustpilot_review_messages && review.trustpilot_review_messages.length"
                            class="mt-4 border-l-4 border-gray-300 pl-4"
                        >
                            <div
                                v-for="message in review.trustpilot_review_messages"
                                :key="message.id"
                                class="bg-gray-50 p-3 rounded mb-3 shadow-sm"
                            >
                                <div class="flex items-center gap-3 mb-2">
                                    <img
                                        v-if="message.avatar"
                                        :src="`/storage-file/${message.avatar}`"
                                        alt="avatar"
                                        class="w-12 h-12 rounded-full"
                                    />
                                    <div>
                                        <div class="font-semibold">
                                            {{ message.username }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            {{ formatDate(message.message_date) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-gray-700 whitespace-pre-line">
                                    {{ message.text }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-gray-500">Нет отзывов для этого URL</div>

                <div
                    class="flex gap-2 mt-4"
                    v-if="reviews.total > reviews.per_page"
                >
                    <button
                        v-if="reviews.prev_page_url"
                        @click="$inertia.get(reviews.prev_page_url)"
                        class="px-3 py-1 bg-gray-200 rounded"
                    >
                        Previous
                    </button>

                    <span class="px-3 py-1"
                    >{{ reviews.current_page }} / {{ reviews.last_page }}</span
                    >

                    <button
                        v-if="reviews.next_page_url"
                        @click="$inertia.get(reviews.next_page_url)"
                        class="px-3 py-1 bg-gray-200 rounded"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
