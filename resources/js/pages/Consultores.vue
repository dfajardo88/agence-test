<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import ReporteModal from '@/components/ReporteModal.vue';
import GraficoModal from '@/components/GraficoModal.vue';
import PizzaModal from '@/components/PizzaModal.vue';
import { ref } from 'vue';
import { FileText, BarChart3, PieChart } from 'lucide-vue-next';
import axios from 'axios';

interface Consultor {
    co_usuario: string;
    no_usuario: string;
    nu_matricula: number;
    no_email: string;
    nu_telefone: string;
}

defineProps<{
    consultores: Consultor[];
}>();

const dataInicio = ref('');
const dataFim = ref('');
const consultoresSelecionados = ref<Set<string>>(new Set());

const toggleConsultor = (coUsuario: string) => {
    if (consultoresSelecionados.value.has(coUsuario)) {
        consultoresSelecionados.value.delete(coUsuario);
    } else {
        consultoresSelecionados.value.add(coUsuario);
    }
};

const isSelected = (coUsuario: string) => {
    return consultoresSelecionados.value.has(coUsuario);
};

const mostrarToast = ref(false);
const mensajeToast = ref('');
const mostrarModal = ref(false);
const datosReporte = ref([]);
const cargandoReporte = ref(false);
const mostrarGrafico = ref(false);
const datosGrafico = ref(null);
const cargandoGrafico = ref(false);
const mostrarPizza = ref(false);
const datosPizza = ref(null);
const cargandoPizza = ref(false);

const mostrarMensaje = (mensaje: string) => {
    mensajeToast.value = mensaje;
    mostrarToast.value = true;
    setTimeout(() => {
        mostrarToast.value = false;
    }, 3000);
};

const validarSeleccion = () => {
    if (consultoresSelecionados.value.size === 0) {
        mostrarMensaje('Debe seleccionar al menos un consultor.');
        return false;
    }
    return true;
};

const generarReporte = async () => {
    if (!validarSeleccion()) return;
    
    cargandoReporte.value = true;
    
    try {
        const response = await axios.post('/consultores/reporte', {
            consultores: Array.from(consultoresSelecionados.value),
            fecha_inicio: dataInicio.value,
            fecha_fin: dataFim.value
        });
        
        datosReporte.value = response.data.reporte;
        mostrarModal.value = true;
    } catch (error) {
        mostrarMensaje('Error al generar el reporte');
        console.error('Error:', error);
    } finally {
        cargandoReporte.value = false;
    }
};

const cerrarModal = () => {
    mostrarModal.value = false;
    datosReporte.value = [];
};

const generarGrafico = async () => {
    if (!validarSeleccion()) return;
    
    cargandoGrafico.value = true;
    
    try {
        const response = await axios.post('/consultores/grafico', {
            consultores: Array.from(consultoresSelecionados.value),
            fecha_inicio: dataInicio.value,
            fecha_fin: dataFim.value
        });
        
        datosGrafico.value = response.data;
        mostrarGrafico.value = true;
    } catch (error) {
        mostrarMensaje('Error al generar el gráfico');
        console.error('Error:', error);
    } finally {
        cargandoGrafico.value = false;
    }
};

const cerrarGrafico = () => {
    mostrarGrafico.value = false;
    datosGrafico.value = null;
};

const generarPizza = async () => {
    if (!validarSeleccion()) return;
    
    cargandoPizza.value = true;
    
    try {
        const response = await axios.post('/consultores/pizza', {
            consultores: Array.from(consultoresSelecionados.value),
            fecha_inicio: dataInicio.value,
            fecha_fin: dataFim.value
        });
        
        datosPizza.value = response.data;
        mostrarPizza.value = true;
    } catch (error) {
        mostrarMensaje('Error al generar el gráfico de pizza');
        console.error('Error:', error);
    } finally {
        cargandoPizza.value = false;
    }
};

const cerrarPizza = () => {
    mostrarPizza.value = false;
    datosPizza.value = null;
};

const deselecionarTodos = () => {
    consultoresSelecionados.value.clear();
};
</script>

<template>
    <AppLayout title="Consultores">
        <!-- Toast Notification -->
        <Transition
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="opacity-0 transform translate-x-full"
            enter-to-class="opacity-100 transform translate-x-0"
            leave-active-class="transition-all duration-300 ease-in"
            leave-from-class="opacity-100 transform translate-x-0"
            leave-to-class="opacity-0 transform translate-x-full"
        >
            <div 
                v-if="mostrarToast"
                class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50"
            >
                {{ mensajeToast }}
            </div>
        </Transition>
        
        <div class="py-12">
            <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 95%;">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center mb-6">
                            <h1 class="text-2xl font-medium text-gray-900">
                                Consultores
                            </h1>
                        </div>
                        
                        <!-- Filtros de Fecha -->
                        <div class="flex flex-wrap gap-4 mb-6">
                            <div class="flex items-center gap-2">
                                <label class="text-sm font-medium text-gray-700">Fecha Inicio:</label>
                                <input 
                                    v-model="dataInicio"
                                    type="date" 
                                    class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                />
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="text-sm font-medium text-gray-700">Fecha Fin:</label>
                                <input 
                                    v-model="dataFim"
                                    type="date" 
                                    class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                />
                            </div>
                        </div>
                        
                        <!-- Botones de Acción -->
                        <div class="flex justify-between items-center mb-6">
                            <div class="flex gap-3">
                                <button 
                                    @click="generarReporte"
                                    :disabled="cargandoReporte"
                                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center gap-2"
                                    title="Generar Reporte"
                                >
                                    <FileText :size="16" />
                                    {{ cargandoReporte ? 'Cargando...' : 'Reporte' }}
                                </button>
                                <button 
                                    @click="generarGrafico"
                                    :disabled="cargandoGrafico"
                                    class="bg-green-600 hover:bg-green-700 disabled:bg-green-400 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center gap-2"
                                    title="Generar Gráfico"
                                >
                                    <BarChart3 :size="16" />
                                    {{ cargandoGrafico ? 'Cargando...' : 'Gráfico' }}
                                </button>
                                <button 
                                    @click="generarPizza"
                                    :disabled="cargandoPizza"
                                    class="bg-purple-600 hover:bg-purple-700 disabled:bg-purple-400 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center gap-2"
                                    title="Generar Gráfico de Pizza"
                                >
                                    <PieChart :size="16" />
                                    {{ cargandoPizza ? 'Cargando...' : 'Pizza' }}
                                </button>
                            </div>
                            <button 
                                @click="deselecionarTodos"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors"
                            >
                                Deseleccionar Todos
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Código</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-80">Nombre</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Matrícula</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-80">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">Teléfono</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr 
                                        v-for="consultor in consultores" 
                                        :key="consultor.co_usuario" 
                                        @click="toggleConsultor(consultor.co_usuario)"
                                        :class="[
                                            'cursor-pointer transition-colors duration-200',
                                            isSelected(consultor.co_usuario) 
                                                ? 'bg-blue-100 hover:bg-blue-200 border-l-4 border-blue-500' 
                                                : 'hover:bg-gray-50'
                                        ]"
                                    >
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ consultor.co_usuario }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ consultor.no_usuario }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ consultor.nu_matricula }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ consultor.no_email }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ consultor.nu_telefone }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Reporte -->
        <ReporteModal 
            :mostrar="mostrarModal" 
            :datos="datosReporte" 
            @cerrar="cerrarModal" 
        />
        
        <!-- Modal de Gráfico -->
        <GraficoModal 
            :mostrar="mostrarGrafico" 
            :datos="datosGrafico" 
            @cerrar="cerrarGrafico" 
        />
        
        <!-- Modal de Pizza -->
        <PizzaModal 
            :mostrar="mostrarPizza" 
            :datos="datosPizza" 
            @cerrar="cerrarPizza" 
        />
    </AppLayout>
</template>