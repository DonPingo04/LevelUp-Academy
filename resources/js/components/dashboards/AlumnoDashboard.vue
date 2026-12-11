<script setup>
import api from '../../api/axios';
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
const router = useRouter();
const props = defineProps({
    usuario: {
        type: Object,
        required: true
    }
});
const usuario = computed(() => props.usuario);
const matriculas = ref([])
const cargando = ref(false)
const error = ref(null)

onMounted(async () => {
    try {
        const dataMatriculas = await obtenerMatriculas();
        matriculas.value = dataMatriculas;
    } catch (error) {
        console.error('Error al cargar las matriculas:', error);
        error.value = error;
    } finally {
        cargando.value = false;
    }
});

async function obtenerMatriculas() {
    const data = await api.get('/matriculas', {
        params: {
            alumno_id: usuario.value.id
        }
    });
    matriculas.value = data.data;
    return data.data;
}

</script>

<template>
    
    <div class="dashboard-container">
        <h1>Bienvenido, {{ usuario.nombre }}</h1>
        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Acciones rápidas:</h2>
            <RouterLink to="/notas" class="btn btn-primary background-color:#6684B4 text-align:center">Ver
                nota media</RouterLink>
            <RouterLink to="/asistencias" class="btn btn-primary background-color:#6684B4 text-align:center">Ver
                faltas</RouterLink>
            <RouterLink to="/informes"
                class="btn btn-primary background-color:#6684B4 text-align:center">Ver informe trimestral</RouterLink>
        </div>
        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Cursos:</h2>
            <div v-if="error">Error al cargar las matriculas.</div>
            <ul v-else>
                <li v-for="matricula in matriculas" :key="matricula.id">
                    {{ matricula.curso.nombre }}
                </li>
            </ul>
        </div>
    </div>
</template>