<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../api/axios';
import { useRouter } from 'vue-router';
import Header from '../../Header.vue';
const router = useRouter();
const props = defineProps({
    usuario: {
        type: Object,
        required: true
    }
});
const usuario = computed(() => props.usuario);
const cursos = ref([]);
const cargando = ref(false);
onMounted(async () => {
    try {
        const dataCursos = await obtenerCursos();
        cursos.value = dataCursos;
    } catch (error) {
        console.error('Error al cargar los cursos:', error);
    } finally {
        cargando.value = false;
    }
});

async function obtenerCursos() {
    const data = await api.get('/cursos', {
        params: {
            profesor_id: usuario.value.id
        }
    });
    cursos.value = data.data;
    return data.data;
}

</script>

<template>
    <Header :usuario="usuario" />
    <div class="dashboard-container">
        <h1>Bienvenido, {{ usuario.nombre }}</h1>
        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Acciones rápidas:</h2>
            <RouterLink to="/notas" class="btn btn-primary background-color:#6684B4 text-align:center">Ver
                nota media</RouterLink>
            <RouterLink to="/asistencias" class="btn btn-primary background-color:#6684B4 text-align:center">Ver
                faltas</RouterLink>
            <RouterLink to="/informes" class="btn btn-primary background-color:#6684B4 text-align:center">Ver informe
                trimestral</RouterLink>
        </div>

        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Cursos:</h2>
            <div v-if="cargando">Cargando cursos...</div>
            <ul v-else>
                <li v-for="curso in cursos" :key="curso.id">
                    {{ curso.nombre }}
                </li>
            </ul>
        </div>

        <div class="card bg-#063737 border-radius-10 p-3">

        </div>
    </div>
</template>