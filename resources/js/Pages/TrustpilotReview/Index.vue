<script setup>
import {Head, router} from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { ref } from "vue";
import axios from "axios";

const props = defineProps({
    sources: Object,
});

const localSources = ref(props.sources.data);

const parseSource = async (source) => {
    source.isParsing = true;

    try {
        const response = await axios.post(route('trustpilot_review.parse', source.id));

        if (response.data.status) {
            const updatedSource = response.data.source;
            source.status = updatedSource.status;

            alert(
                'Your source has been submitted for parsing. ' +
                'You will be able to check the results shortly.'
            );
        } else {
            alert('Parsing failed: ' + (response.data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Parsing error', error);
        alert('Parsing failed: ' + (error.response?.data?.message || error.message));

        if (error.response?.data?.source) {
            source.status = error.response.data.source.status;
        }
    } finally {
        source.isParsing = false;
    }
};
</script>

<template>
    <Head title="Dashboard"/>

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Trustpilot Sources
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <ul>
                        <li v-for="source in localSources" :key="source.id"
                            class="mb-4 flex items-center justify-between">
                            <div>
                                {{ source.url }}
                                <span class="ml-2 text-green-600 font-medium">
                                    {{ source.reviews_count }} Reviews
                                </span>
                            </div>

                            <div class="flex">
                                <button
                                    @click="parseSource(source)"
                                    :disabled="source.isParsing"
                                    class="px-3 py-1 mr-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50"
                                >
                                    {{ source.isParsing ? 'Parsing...' : 'Parse' }}
                                </button>

                                <button
                                    @click="router.get(route('trustpilot_review.show', source.id))"
                                    class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
                                >
                                    View Reviews
                                </button>
                            </div>
                        </li>
                    </ul>

                    <div class="flex gap-2 mt-4">
                        <button
                            v-if="sources.prev_page_url"
                            @click="router.get(sources.prev_page_url)"
                            class="px-3 py-1 bg-gray-200 rounded"
                        >
                            Previous
                        </button>

                        <span class="px-3 py-1">{{ sources.current_page }} / {{ sources.last_page }}</span>

                        <button
                            v-if="sources.next_page_url"
                            @click="router.get(sources.next_page_url)"
                            class="px-3 py-1 bg-gray-200 rounded"
                        >
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
