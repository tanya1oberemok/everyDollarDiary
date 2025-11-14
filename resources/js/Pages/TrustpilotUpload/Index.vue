<script setup>
import axios from "axios";
import { ref } from "vue";
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const file = ref(null);
const isLoading = ref(false);
const message = ref("");

const onFileChange = (e) => {
    const selected = e.target?.files?.[0] || null;
    file.value = selected;
};
const submit = async () => {
    if (!file.value) {
        message.value = "Select the file before downloading.";
        return;
    }

    const formData = new FormData();
    formData.append("file", file.value);

    isLoading.value = true;
    message.value = "";

    try {
        const { data } = await axios.post(route("trustpilot_upload.store"), formData, {
            headers: {
                "Content-Type": "multipart/form-data",
                "X-Requested-With": "XMLHttpRequest",
            },
        });

        if (data.success) {
            message.value = data.message;
        } else if (data.errors?.length) {
            message.value = data.errors.join(", ");
        }
    } catch (error) {
        if (error.response?.data) {
            const data = error.response.data;
            message.value = data.message || "Error during loading.";
            if (data.errors) {
                message.value += " (" + data.errors.join(", ") + ")";
            }
        } else {
            message.value = "The server is unavailable. Please try again later.";
        }
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Загрузка списка URL для парсинга
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <input
                            type="file"
                            accept=".txt"
                            @change="onFileChange"
                            class="border border-gray-300 rounded p-2 w-full mb-4"
                        />

                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700"
                            :disabled="isLoading"
                        >
                            {{ isLoading ? 'Loading...' : 'Download file' }}
                        </button>
                    </form>

                    <p v-if="message" class="mt-4 text-sm" :class="{'text-green-600': !message.startsWith('Error'), 'text-red-600': message.startsWith('Error')}">
                        {{ message }}
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
