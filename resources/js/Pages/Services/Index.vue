<script setup>
import { useForm, Head } from '@inertiajs/vue3'; // <-- Corrigido aqui!
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    services: Array
});

const form = useForm({
    name: '',
    description: '',
    price: '',
    duration_minutes: ''
});

const submit = () => {
    form.post(route('services.store'), {
        onSuccess: () => form.reset()
    });
};
</script>

<template>
    <Head title="Serviços" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gerenciar Serviços
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Novo Serviço
                    </h3>
                    <form @submit.prevent="submit" class="space-y-4 max-w-xl">
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Nome do Serviço</label
                            >
                            <input
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            />
                        </div>
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Descrição</label
                            >
                            <textarea
                                v-model="form.description"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Preço (R$)</label
                                >
                                <input
                                    v-model="form.price"
                                    type="number"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700"
                                    >Duração (minutos)</label
                                >
                                <input
                                    v-model="form.duration_minutes"
                                    type="number"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                />
                            </div>
                        </div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
                        >
                            Salvar Serviço
                        </button>
                    </form>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Serviços Cadastrados
                    </h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Nome
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Preço
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
                                >
                                    Duração
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="service in services" :key="service.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ service.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    R$ {{ service.price }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ service.duration_minutes }} min
                                </td>
                            </tr>
                            <tr v-if="services.length === 0">
                                <td
                                    colspan="3"
                                    class="px-6 py-4 text-center text-gray-500"
                                >
                                    Nenhum serviço cadastrado ainda.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
