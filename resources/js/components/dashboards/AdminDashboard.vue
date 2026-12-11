<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../api/axios';
import AsideMenu from '../AsideMenu.vue';
import { useRouter } from 'vue-router';
import Header from '../Header.vue';
const props = defineProps({
    usuario: {
        type: Object,
        required: true
    }
});

const usuario = computed(() => props.usuario);
const grupos = ref([]);
const avisos = ref([]);
const cargando = ref(true);
const errorCarga = ref('');

onMounted(async () => {
    try {
        const [dataGrupos, dataAvisos] = await Promise.all([
            obtenerGrupos(),
            obtenerAvisos()
        ]);
        grupos.value = dataGrupos;
        avisos.value = dataAvisos;
    } catch (error) {
        console.error('Error al cargar el resumen:', error);
        errorCarga.value = 'No se pudieron cargar los datos del panel.';
    } finally {
        cargando.value = false;
    }
});

async function obtenerGrupos() {
    const data = await api.get('/grupos');
    return data.data;
}

async function obtenerAvisos() {
    const data = await api.get('/avisos');
    return data.data;
}
</script>

<template>
    <Header :usuario="usuario" />
    <AsideMenu />
    <div class="dashboard-container">
        <h1>Este es tu resumen de hoy, {{ usuario.nombre }}</h1>
        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Acciones rápidas:</h2>
            <RouterLink to="/nueva-matricula" class="btn btn-primary background-color:#6684B4 text-align:center">Nueva
                matrícula</RouterLink>
            <RouterLink to="/nuevo-alumno" class="btn btn-primary background-color:#6684B4 text-align:center">Nuevo
                alumno</RouterLink>
            <RouterLink to="/importar"
                class="btn btn-primary background-color:#6684B4 text-align:center">Importar</RouterLink>
        </div>

        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Disponibilidad de plazas por grupo:</h2>
            <ul>
                <li v-for="grupo in grupos" :key="grupo.id" class="d-flex flex-column align-items-center justify-content-between">
                    {{ grupo.nombre }}: {{ grupo.plazasDisponibles }}
                    <span v-if="grupo.plazasDisponibles === 0" class="badge bg-danger ms-2">Completo</span>
                    <span v-else-if="grupo.plazasDisponibles < 5" class="badge bg-warning ms-2">Casi lleno</span>
                    <span v-else class="badge bg-success ms-2">Libre</span>
                </li>
            </ul>
        </div>

        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Avisos:</h2>
            <ul>
                <li v-for="(aviso, index) in avisos" :key="aviso.id ?? index"
                    class="d-flex flex-column align-items-center justify-content-between">
                    {{ aviso.mensaje }}
                    <a v-if="aviso.enlace" :href="aviso.enlace" target="_blank" class="ms-2">Ver aviso</a>
                </li>
            </ul>
        </div>
    </div>
</template>