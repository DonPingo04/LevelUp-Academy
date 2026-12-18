<script setup>
import api from '../../api/axios';
import { ref, watch } from 'vue';

const props = defineProps({
    entidad: {
        type: String,
        required: true
    },
    columnas: {
        type: Array,
        required: true
    },
    rowKey: {
        type: String,
        default: 'id'
    }
});

const datos = ref([]);
const cargando = ref(false);
const error = ref(false);
const mensaje = ref('');

async function cargarDatos(entidad) {
    cargando.value = true;
    error.value = false;
    mensaje.value = '';

    try {
        const { data } = await api.get(`/${entidad}`);
        datos.value = Array.isArray(data?.data) ? data.data : (data ?? []);
    } catch (err) {
        error.value = true;
        mensaje.value = err?.message || 'Ha habido un error durante la ejecución.';
        datos.value = [];
    } finally {
        cargando.value = false;
    }
}

watch(
    () => props.entidad,
    (nuevaEntidad) => {
        if (nuevaEntidad) cargarDatos(nuevaEntidad);
    },
    { immediate: true }
);

function getColKey(col) {
    return typeof col === 'string' ? col : col.key;
}

function getColLabel(col) {
    return typeof col === 'string' ? col : (col.label ?? col.key);
}
</script>

<template>
    <div v-if="cargando">Cargando...</div>

    <div v-else-if="error">
        <h1>{{ mensaje || 'Ha habido un error durante la ejecución.' }}</h1>
    </div>

    <table v-else>
        <thead>
            <tr>
                <th v-for="col in columnas" :key="getColKey(col)">
                    {{ getColLabel(col) }}
                </th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(fila, idx) in datos" :key="fila[rowKey] ?? idx">
                <td v-for="col in columnas" :key="getColKey(col)">
                    {{ fila[getColKey(col)] }}
                </td>
            </tr>
            <tr v-if="datos.length === 0">
                <td :colspan="columnas.length">Sin registros</td>
            </tr>
        </tbody>
    </table>
</template>