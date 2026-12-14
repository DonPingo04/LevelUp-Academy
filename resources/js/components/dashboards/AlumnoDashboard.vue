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
        const { data } = await obtenerMatriculas();
        matriculas.value = data.data;
    } catch (error) {
        console.error('Error al cargar las matriculas:', error);
        error.value = error;
    } finally {
        cargando.value = false;
    }
});


</script>

<template>
    
    <section class="dashboard">
        <h1>Bienvenido, {{ usuario.nombre }}</h1>
        <div class="card bg-#063737 border-radius-10 p-3">
            <h2>Acciones rápidas:</h2>
            <RouterLink to="/notas" class="btn btn-primary">Ver
                nota media</RouterLink>
            <RouterLink to="/asistencias" class="btn btn-primary">Ver
                faltas</RouterLink>
            <RouterLink to="/informes"
                class="btn btn-primary">Ver informe trimestral</RouterLink>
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
    </section>
</template>