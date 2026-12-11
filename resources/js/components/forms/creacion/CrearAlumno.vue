<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../api/axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const nombre = ref('');
const apellido = ref('');
const email = ref('');
const username = ref('');
const telefono = ref('');
const cargando = ref(false);

const data = computed(() => ({
    nombre: nombre.value,
    apellido: apellido.value,
    email: email.value,
    username: username.value,
    telefono: telefono.value
}));

const formularioValido = computed(() => {
    return nombre.value.trim().length > 0 &&
        apellido.value.trim().length > 0 &&
        email.value.trim().length > 0 &&
        username.value.trim().length > 0 &&
        telefono.value.trim().length > 0;
});

if (formularioValido.value) {
    try {
        const respuesta = await api.post('/alumnos', data.value);
        console.log('Alumno creado exitosamente:', respuesta.data);
        router.push('/alumnos');
    } catch (error) {
        console.error('Error al crear el alumno:', error);
    }
}

</script>

<template>
    <div>
        <form action="" method="post" class="formulario">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" v-model="nombre" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" v-model="apellido" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" v-model="email" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="tel" id="telefono" name="telefono" v-model="telefono">
            </div>

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" v-model="username" required>
            </div>

            <button type="submit" class="btn btn-primary background-color:#6684B4 text-align:center p-3">Crear
                Alumno</button>
            <button type="reset"
                class="btn btn-secondary background-color:#dc3545 text-align:center p-3">Cancelar</button>
        </form>
    </div>
</template>

<style scoped>
    .formulario {
        max-width: 400px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
</style>