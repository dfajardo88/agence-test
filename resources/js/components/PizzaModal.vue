<script setup lang="ts">
import { X } from 'lucide-vue-next';
import { ref, onMounted, watch } from 'vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

interface PizzaData {
    datos: Array<{
        consultor: string;
        receita_liquida: number;
        porcentaje: number;
    }>;
    total: number;
}

const props = defineProps<{
    mostrar: boolean;
    datos: PizzaData | null;
}>();

const emit = defineEmits<{
    cerrar: [];
}>();

const canvasRef = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const formatearMoneda = (valor: number) => {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor);
};

const crearGraficoPizza = () => {
    if (!canvasRef.value || !props.datos) return;

    // Destruir gráfico anterior si existe
    if (chartInstance) {
        chartInstance.destroy();
    }

    const ctx = canvasRef.value.getContext('2d');
    if (!ctx) return;

    const colores = [
        '#FF6600', '#660000', '#000099', '#006600', 
        '#FF9900', '#990099', '#009999', '#999900'
    ];

    const labels = props.datos.datos.map(item => item.consultor);
    const valores = props.datos.datos.map(item => item.receita_liquida);
    const porcentajes = props.datos.datos.map(item => item.porcentaje);
    
    chartInstance = new Chart(ctx, {
        type: 'pie',
        data: {
            labels,
            datasets: [{
                data: valores,
                backgroundColor: colores.slice(0, labels.length),
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribución de Receita Líquida por Consultor'
                },
                legend: {
                    display: true,
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const porcentaje = porcentajes[context.dataIndex];
                            const valor = formatearMoneda(context.parsed);
                            return `${context.label}: ${valor} (${porcentaje}%)`;
                        }
                    }
                }
            }
        }
    });
};

watch(() => props.mostrar, (newVal) => {
    if (newVal && props.datos) {
        setTimeout(crearGraficoPizza, 100);
    }
});

onMounted(() => {
    if (props.mostrar && props.datos) {
        crearGraficoPizza();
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
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex justify-between items-center p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Gráfico de Pizza - Receita Líquida</h2>
                    <button @click="emit('cerrar')" class="text-gray-400 hover:text-gray-600">
                        <X :size="24" />
                    </button>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Gráfico -->
                        <div class="h-80">
                            <canvas ref="canvasRef"></canvas>
                        </div>
                        
                        <!-- Tabla de datos -->
                        <div class="overflow-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-semibold">Consultor</th>
                                        <th class="px-3 py-2 text-right font-semibold">Receita</th>
                                        <th class="px-3 py-2 text-right font-semibold">%</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr v-for="item in datos?.datos" :key="item.consultor">
                                        <td class="px-3 py-2 font-medium">{{ item.consultor }}</td>
                                        <td class="px-3 py-2 text-right">{{ formatearMoneda(item.receita_liquida) }}</td>
                                        <td class="px-3 py-2 text-right font-semibold">{{ item.porcentaje }}%</td>
                                    </tr>
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td class="px-3 py-2 font-bold">TOTAL</td>
                                        <td class="px-3 py-2 text-right font-bold">{{ formatearMoneda(datos?.total || 0) }}</td>
                                        <td class="px-3 py-2 text-right font-bold">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>