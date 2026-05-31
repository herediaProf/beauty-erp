<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Line } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, Filler } from 'chart.js';

// Registra os componentes necessários do Chart.js
ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, Filler);

const props = defineProps({
    analytics: Object
});

// Configuração do Gráfico de Análise Preditiva (Próximas 4 semanas)
const chartData = {
    labels: ['Semana Atual', 'Semana +1 (Previsto)', 'Semana +2 (Previsto)', 'Semana +3 (Previsto)', 'Semana +4 (Previsto)'],
    datasets: [
        {
            label: 'Projeção Preditiva de Faturamento (R$)',
            backgroundColor: 'rgba(245, 158, 11, 0.1)', // Amber claro sumindo
            borderColor: '#f59e0b', // Amber Premium
            borderWidth: 3,
            pointBackgroundColor: '#b45309',
            fill: true,
            tension: 0.4, // Linha curvada/suave
            data: [props.analytics.faturamento_atual, ...props.analytics.predicao]
        }
    ]
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: true, position: 'top' }
    }
};
</script>

<template>
    <Head title="Business Intelligence - Beauty" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">Módulo de Tomada de Decisão & Analytics</h2>
        </template>

        <div class="py-12 bg-slate-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <!-- SEÇÃO 1: METRICAS E COMBINATÓRIA -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Faturamento Real Atual -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Faturamento Confirmado</p>
                        <h4 class="text-3xl font-black text-slate-900 mt-2">R$ {{ analytics.faturamento_atual }}</h4>
                        <div class="mt-2 text-xs text-emerald-600 font-medium">✦ Atualizado em tempo real</div>
                    </div>

                    <!-- Combinatória: Vagas Ociosas Disponíveis -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <p class="text-xs font-bold text-purple-400 uppercase tracking-wider">Análise Combinatória (Mensal)</p>
                        <h4 class="text-3xl font-black text-purple-900 mt-2">{{ analytics.combinatoria.combinacoes_vagas }}</h4>
                        <div class="mt-2 text-xs text-purple-600 font-medium">Combinações possíveis de Agendamentos</div>
                    </div>

                    <!-- Faturamento Máximo Estimado -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <p class="text-xs font-bold text-amber-500 uppercase tracking-wider">Teto de Faturamento Potencial</p>
                        <h4 class="text-3xl font-black text-amber-600 mt-2">R$ {{ analytics.combinatoria.faturamento_maximo }}</h4>
                        <div class="mt-2 text-xs text-slate-500">Otimização máxima de espaço/tempo</div>
                    </div>
                </div>

                <!-- SEÇÃO 2: GRÁFICO PREDITIVO -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-slate-900">Análise Preditiva de Receita</h3>
                        <p class="text-xs text-slate-500">Algoritmo matemático que calcula a tendência de crescimento para os próximos 30 dias baseado no histórico atual.</p>
                    </div>
                    <div class="h-80">
                        <Line :data="chartData" :options="chartOptions" />
                    </div>
                </div>

                <!-- SEÇÃO 3: TOMADA DE DECISÃO -->
                <div class="bg-slate-900 p-6 rounded-xl shadow-md text-white">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="p-2 bg-amber-500 text-slate-900 rounded-lg text-xs font-black">AI & DATA INSIGHTS</span>
                        <h3 class="text-lg font-bold">Diretrizes para Tomada de Decisão</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div class="p-4 bg-slate-800 rounded-lg border border-slate-700">
                            <span class="font-bold text-amber-400">💡 Estratégia de Ocupação:</span>
                            <p class="text-slate-300 mt-1">{{ analytics.insights.alerta_ociosidade }}</p>
                        </div>
                        <div class="p-4 bg-slate-800 rounded-lg border border-slate-700">
                            <span class="font-bold text-indigo-400">📊 Otimização Combinatória:</span>
                            <p class="text-slate-300 mt-1">{{ analytics.insights.melhor_combinacao }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
