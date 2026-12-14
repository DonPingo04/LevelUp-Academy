<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../../api/axios';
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
    <section>
        <form action="" method="post" class="formulario">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" v-model="nombre" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" v-model="apellido" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" v-model="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="tel" id="telefono" name="telefono" v-model="telefono" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" v-model="username" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Crear
                Alumno</button>
            <button type="reset"
                class="btn btn-secondary">Cancelar</button>
        </form>
    </section>
</template>