<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../api/axios';

const nombre = ref('');
const apellido = ref('');
const email = ref('');
const telefono = ref('');
const cargando = ref(false);

const data = computed(() => ({
    nombre: nombre.value,
    apellido: apellido.value,
    email: email.value,
    telefono: telefono.value
}));

const formularioValido = computed(() => {
    return nombre.value.trim().length > 0 &&
        apellido.value.trim().length > 0 &&
        email.value.trim().length > 0;
});

if (formularioValido.value) {
    try {
        const respuesta = await api.post('/alumnos', data.value);
        console.log('Alumno creado exitosamente:', respuesta.data);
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

            <button type="submit" class="btn btn-primary background-color:#6684B4 text-align:center p-3">Crear
                Alumno</button>
            <button type="reset"
                class="btn btn-secondary background-color:#dc3545 text-align:center p-3">Cancelar</button>
        </form>
    </div>
</template>