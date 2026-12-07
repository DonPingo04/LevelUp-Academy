<script setup>
defineProps({
    titulo: {
        type: String,
        default: 'Menu'
    }
})
</script>

<template>
    <aside class="sidebar position-fixed top-0 left-0 h-100 bg-#1E293B text-white p-3">
        <ul>
            <li><RouterLink to="/asistencias">Asistencias</RouterLink></li>
            <li><RouterLink to="/cursos">Asignaturas</RouterLink></li>
            <li><RouterLink to="/horario">Horario</RouterLink></li>
            <li><RouterLink to="/informes">Informes</RouterLink></li>
        </ul>
    </aside>
</template>