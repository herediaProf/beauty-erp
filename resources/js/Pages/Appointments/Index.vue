<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    appointments: Array,
    services: Array,
    professionals: Array,
    isAdmin: Boolean
});

// Formulário preparado para incluir o profissional selecionado
const form = useForm({
    service_id: '',
    professional_id: '',
    date_time: '',
    notes: ''
});

const submit = () => {
    form.post(route('appointments.store'), {
        onSuccess: () => form.reset()
    });
};

// Função para o Admin alterar o status do agendamento instantaneamente
const changeStatus = (id, newStatus) => {
    router.patch(route('appointments.updateStatus', id), {
        status: newStatus
    });
};

// Formatação amigável de data e hora
const formatDateTime = (string) => {
    const date = new Date(string);
    return date.toLocaleString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head title="Agendamentos Beauty" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                    {{ isAdmin ? 'Painel de Gestão de Agendamentos' : 'Meus Agendamentos' }}
                </h2>
                <span v-if="isAdmin" class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full uppercase tracking-wider">
                    Modo Administrador
                </span>
            </div>
        </template>

        <div class="py-12 bg-slate-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <div v-if="!isAdmin" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900 mb-1">Solicitar Novo Horário</h3>
                    <p class="text-sm text-slate-500 mb-6">Escolha o serviço, seu profissional de preferência e o melhor horário para você.</p>

                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Serviço Desejado</label>
                            <select v-model="form.service_id" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                <option value="" disabled>Selecione um procedimento...</option>
                                <option v-for="service in services" :key="service.id" :value="service.id">
                                    {{ service.name }} — R$ {{ service.price }} ({{ service.duration }} min)
                                </option>
                            </select>
                            <div v-if="form.errors.service_id" class="text-red-500 text-xs mt-1">{{ form.errors.service_id }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Com quem quer agendar?</label>
                            <select v-model="form.professional_id" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                <option value="" disabled>Selecione o profissional...</option>
                                <option v-for="prof in professionals" :key="prof.id" :value="prof.id">
                                    {{ prof.name }} ({{ prof.specialty || 'Geral' }})
                                </option>
                            </select>
                            <div v-if="form.errors.professional_id" class="text-red-500 text-xs mt-1">{{ form.errors.professional_id }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Data e Horário</label>
                            <input type="datetime-local" v-model="form.date_time" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                            <div v-if="form.errors.date_time" class="text-red-500 text-xs mt-1">{{ form.errors.date_time }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Observações Especiais (Opcional)</label>
                            <input type="text" v-model="form.notes" placeholder="Ex: Restrição a produtos, preferências..." class="w-full rounded-lg border-slate-200 shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                            <div v-if="form.errors.notes" class="text-red-500 text-xs mt-1">{{ form.errors.notes }}</div>
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" :disabled="form.processing" class="px-6 py-2.5 bg-gradient-to-r from-slate-900 to-slate-800 text-white font-semibold text-sm rounded-lg shadow-md hover:from-amber-600 hover:to-amber-500 transition-all duration-200 disabled:opacity-50">
                                Confirmar Agendamento
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ isAdmin ? 'Todos os Atendimentos da Clínica' : 'Histórico de Agendamentos' }}
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                    <th v-if="isAdmin" class="p-4">Cliente</th>
                                    <th class="p-4">Serviço</th>
                                    <th class="p-4">Profissional</th>
                                    <th class="p-4">Data / Hora</th>
                                    <th class="p-4">Status</th>
                                    <th v-if="isAdmin" class="p-4 text-right">Ações de Gestão</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                                <tr v-for="app in appointments" :key="app.id" class="hover:bg-slate-50/70 transition-colors">
                                    <td v-if="isAdmin" class="p-4 font-semibold text-slate-900">
                                        {{ app.user?.name }}
                                    </td>

                                    <td class="p-4">
                                        <div class="font-medium text-slate-900">{{ app.service?.name }}</div>
                                        <div class="text-xs text-slate-400">R$ {{ app.service?.price }}</div>
                                    </td>

                                    <td class="p-4 font-medium text-slate-700">
                                        {{ app.professional?.name || 'Não atribuído' }}
                                    </td>

                                    <td class="p-4 text-slate-500">
                                        {{ formatDateTime(app.date_time) }}
                                    </td>

                                    <td class="p-4">
                                        <span :class="{
                                            'bg-yellow-50 text-yellow-700 border-yellow-200': app.status === 'pending',
                                            'bg-emerald-50 text-emerald-700 border-emerald-200': app.status === 'confirmed',
                                            'bg-rose-50 text-rose-700 border-rose-200': app.status === 'cancelled'
                                        }" class="px-2.5 py-1 text-xs font-semibold rounded-full border">
                                            {{ app.status === 'pending' ? 'Pendente' : app.status === 'confirmed' ? 'Confirmado' : 'Cancelado' }}
                                        </span>
                                    </td>

                                    <td v-if="isAdmin" class="p-4 text-right space-x-2 whitespace-nowrap">
                                        <button v-if="app.status !== 'confirmed'" @click="changeStatus(app.id, 'confirmed')" class="px-2.5 py-1 bg-emerald-600 text-white text-xs font-bold rounded hover:bg-emerald-700 transition shadow-sm">
                                            Aprovar
                                        </button>
                                        <button v-if="app.status !== 'cancelled'" @click="changeStatus(app.id, 'cancelled')" class="px-2.5 py-1 bg-rose-600 text-white text-xs font-bold rounded hover:bg-rose-700 transition shadow-sm">
                                            Cancelar
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="appointments.length === 0">
                                    <td :colspan="isAdmin ? 6 : 4" class="p-8 text-center text-slate-400 italic">
                                        Nenhum agendamento encontrado no sistema.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
