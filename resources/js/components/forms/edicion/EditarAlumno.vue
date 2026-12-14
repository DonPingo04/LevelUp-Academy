<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../../api/axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const nombre = ref('');
const apellidos = ref('');


try {
    const { data } = await api.get('/alumnos');
    
}
catch (error) {
    console.error('Error al obtener los datos del alumno:', error);
}
</script>

<template>
    
</template>