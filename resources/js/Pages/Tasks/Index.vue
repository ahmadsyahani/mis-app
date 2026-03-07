<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    tasks: Array,
});


const form = useForm({
    title: '',
    due_date: '',
    description: '',
});

const submit = () => {
    form.post(route('tasks.store'), {
        onSuccess: () => form.reset(), // Form kosong lagi pas sukses
    });
};

const deleteTask = (id) => {
    if (confirm('Yakin mau hapus tugas ini, Mad?')) {
        form.delete(route('tasks.destroy', id));
    }
};
</script>

<template>

    <Head title="Daftar Tugas Kelas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Manajemen Tugas 2 D4 IT B</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="mb-4 text-lg font-bold">Tambah Tugas Baru</h3>
                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Tugas</label>
                            <input v-model="form.title" type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deadline</label>
                            <input v-model="form.due_date" type="date"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea v-model="form.description"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" :disabled="form.processing"
                                class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Tugas' }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="mb-4 text-lg font-bold">List Tugas Aktif</h3>
                    <div v-if="tasks.length > 0">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="task in tasks" :key="task.id" class="py-4 flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ task.title }}</p>
                                    <p class="text-xs text-gray-500">Deadline: {{ task.due_date }}</p>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span
                                        class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                        {{ task.status }}
                                    </span>
                                    <button @click="deleteTask(task.id)"
                                        class="text-red-600 hover:text-red-900 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div v-else class="text-gray-500 text-center py-4">
                        Belum ada tugas, Mad. Santai dulu!
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>