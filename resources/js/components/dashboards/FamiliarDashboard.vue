<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import api from '../../api/axios';

const props = defineProps({
    usuario: {
        type: Object,
        required: true
    }
});

const usuario = ref(props.usuario);

const alumnos = api.get('/familiar/alumnos', {
    params: {
        idFamiliar: props.usuario.id
    }
}).then(response => {
    return response.data;
}).catch(error => {
    console.error('Error al obtener los alumnos:', error);
    return [];
});

</script>

<template>
    <div class="dashboard-container">
        <h1>Bienvenido, {{ usuario.nombre }}</h1>
        <div v-if="alumnos.length > 0" class="card bg-#063737 border-radius-10 p-3">
            <h2>Alumnos asociados:</h2>
            <ul>
                <li v-for="alumno in alumnos" :key="alumno.id">
                    {{ alumno.nombre }} - {{ alumno.curso }}
                </li>
            </ul>
        </div>
        <div v-else class="card bg-#063737 border-radius-10 p-3">
            <h2>No hay alumnos asociados.</h2>
        </div>
    </div>
</template>