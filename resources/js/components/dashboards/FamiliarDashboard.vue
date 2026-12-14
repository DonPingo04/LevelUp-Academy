<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api/axios'
import Header from '../Header.vue';

const props = defineProps({
  usuario: { type: Object, required: true },
})

const alumnos  = ref([])
const cargando = ref(true)
const error    = ref(null)

onMounted(async () => {
  try {
    // El servidor decide qué hijos puede ver esta familia (menores, o mayores autorizados)
    const { data } = await api.get('/alumnos')
    alumnos.value = data.data          // el primer "data" es de Axios, el segundo del Resource
  } catch (e) {
    error.value = 'No se han podido cargar los alumnos. Inténtalo de nuevo.'
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <Header :usuario />
  <section class="dashboard">
    <h1>Hola, {{ usuario.nombre }}</h1>

    <div class="card p-3">
      <h2>Alumnos vinculados</h2>

      <p v-if="cargando" role="status">Cargando</p>
      <p v-else-if="error" role="alert">{{ error }}</p>
      <p v-else-if="alumnos.length === 0">
        No hay alumnos que puedas consultar. Si tu hijo es mayor de edad, tiene que
        autorizarte desde su panel.
      </p>
    </div>
  </section>
</template>