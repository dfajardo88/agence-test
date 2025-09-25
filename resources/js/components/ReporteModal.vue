<script setup lang="ts">
import { X } from 'lucide-vue-next';
import { computed } from 'vue';

interface ReporteItem {
    co_usuario: string;
    no_usuario: string;
    periodo: string;
    receita_liquida: number;
    custo_fixo: number;
    comissao: number;
    lucro: number;
}

const props = defineProps<{
    mostrar: boolean;
    datos: ReporteItem[];
}>();

const emit = defineEmits<{
    cerrar: [];
}>();

const formatearMoneda = (valor: number) => {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor);
};

const formatearPeriodo = (periodo: string) => {
    
    if (!periodo || periodo === 'null' || periodo === 'undefined') return 'Sin datos';
    
    const partes = periodo.toString().split('-');
    if (partes.length !== 2) return 'Sin datos';
    
    const [ano, mes] = partes;
    const meses = [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];
    
    const mesIndex = parseInt(mes) - 1;
    if (mesIndex < 0 || mesIndex > 11) return 'Sin datos';
    
    return `${meses[mesIndex]} de ${ano}`;
};

const datosAgrupados = computed(() => {
    const grupos = new Map();
    
    props.datos.forEach(item => {
        if (!grupos.has(item.co_usuario)) {
            grupos.set(item.co_usuario, {
                consultor: item.no_usuario,
                periodos: [],
                totales: {
                    receita_liquida: 0,
                    custo_fixo: 0,
                    comissao: 0,
                    lucro: 0
                }
            });
        }
        
        const grupo = grupos.get(item.co_usuario);
        grupo.periodos.push(item);
        grupo.totales.receita_liquida += item.receita_liquida;
        grupo.totales.custo_fixo += item.custo_fixo;
        grupo.totales.comissao += item.comissao;
        grupo.totales.lucro += item.lucro;
    });
    
    return Array.from(grupos.values());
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
                    <h2 class="text-xl font-semibold text-gray-900">Reporte de Consultores</h2>
                    <button @click="emit('cerrar')" class="text-gray-400 hover:text-gray-600">
                        <X :size="24" />
                    </button>
                </div>
                
                <div class="p-6 overflow-auto max-h-[70vh]">
                    <div class="space-y-6">
                        <div v-for="grupo in datosAgrupados" :key="grupo.consultor" class="border border-gray-300">
                            <!-- Header del Consultor -->
                            <div class="bg-gray-200 px-4 py-2">
                                <span class="font-semibold text-gray-800">{{ grupo.consultor }}</span>
                            </div>
                            
                            <!-- Tabla de datos -->
                            <table class="w-full">
                                <!-- Headers -->
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-sm font-semibold">Período</th>
                                        <th class="px-3 py-2 text-right text-sm font-semibold">Receita Líquida</th>
                                        <th class="px-3 py-2 text-right text-sm font-semibold">Custo Fixo</th>
                                        <th class="px-3 py-2 text-right text-sm font-semibold">Comissão</th>
                                        <th class="px-3 py-2 text-right text-sm font-semibold">Lucro</th>
                                    </tr>
                                </thead>
                                
                                <!-- Datos por período -->
                                <tbody class="bg-gray-50">
                                    <tr v-for="periodo in grupo.periodos" :key="periodo.periodo" class="border-b border-gray-200">
                                        <td class="px-3 py-2 text-sm">{{ formatearPeriodo(periodo.periodo) }}</td>
                                        <td class="px-3 py-2 text-sm text-right">{{ formatearMoneda(periodo.receita_liquida) }}</td>
                                        <td class="px-3 py-2 text-sm text-right text-red-600">- {{ formatearMoneda(Math.abs(periodo.custo_fixo)) }}</td>
                                        <td class="px-3 py-2 text-sm text-right text-red-600">- {{ formatearMoneda(Math.abs(periodo.comissao)) }}</td>
                                        <td class="px-3 py-2 text-sm text-right font-medium" :class="periodo.lucro >= 0 ? 'text-black' : 'text-red-600'">{{ formatearMoneda(periodo.lucro) }}</td>
                                    </tr>
                                </tbody>
                                
                                <!-- Fila de totales -->
                                <tfoot class="bg-gray-200">
                                    <tr>
                                        <td class="px-3 py-2 text-sm font-bold">SALDO</td>
                                        <td class="px-3 py-2 text-sm text-right font-bold text-black">{{ formatearMoneda(grupo.totales.receita_liquida) }}</td>
                                        <td class="px-3 py-2 text-sm text-right font-bold text-black">- {{ formatearMoneda(Math.abs(grupo.totales.custo_fixo)) }}</td>
                                        <td class="px-3 py-2 text-sm text-right font-bold text-black">- {{ formatearMoneda(Math.abs(grupo.totales.comissao)) }}</td>
                                        <td class="px-3 py-2 text-sm text-right font-bold text-blue-600">{{ formatearMoneda(grupo.totales.lucro) }}</td>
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