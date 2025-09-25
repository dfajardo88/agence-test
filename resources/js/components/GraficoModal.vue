<script setup lang="ts">
import { X } from 'lucide-vue-next';
import { ref, onMounted, watch } from 'vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

interface GraficoData {
    periodos: string[];
    datasets: any[];
    costoFijoPromedio: number;
}

const props = defineProps<{
    mostrar: boolean;
    datos: GraficoData | null;
}>();

const emit = defineEmits<{
    cerrar: [];
}>();

const canvasRef = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const formatearPeriodo = (periodo: string) => {
    if (!periodo) return '';
    const [ano, mes] = periodo.split('-');
    const mesesCortos = ['Jan', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    return mesesCortos[parseInt(mes) - 1];
};

const crearGrafico = () => {
    if (!canvasRef.value || !props.datos) return;

    // Destruir gráfico anterior si existe
    if (chartInstance) {
        chartInstance.destroy();
    }

    const ctx = canvasRef.value.getContext('2d');
    if (!ctx) return;

    const labels = props.datos.periodos.map(formatearPeriodo);
    
    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: props.datos.datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Performance Comercial'
                },
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
};

watch(() => props.mostrar, (newVal) => {
    if (newVal && props.datos) {
        setTimeout(crearGrafico, 100);
    }
});

onMounted(() => {
    if (props.mostrar && props.datos) {
        crearGrafico();
    }
});
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="mostrar" class="fixed inset-0 bg-gray-100 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex justify-between items-center p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Gráfico de Performance</h2>
                    <button @click="emit('cerrar')" class="text-gray-400 hover:text-gray-600">
                        <X :size="24" />
                    </button>
                </div>
                
                <div class="p-6">
                    <div class="h-96">
                        <canvas ref="canvasRef"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>