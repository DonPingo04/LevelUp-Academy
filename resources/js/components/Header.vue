<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const abierto = ref(false)
const raiz = ref(null)       // el contenedor, para saber si el clic fue dentro
const boton = ref(null)

function alternar() {
    abierto.value = !abierto.value
}

function cerrar(devolverFoco = false) {
    abierto.value = false
    if (devolverFoco) boton.value?.focus()
}

// Cierra al pulsar fuera del menú
function clicFuera(e) {
    if (raiz.value && !raiz.value.contains(e.target)) cerrar()
}

// Cierra con Escape y devuelve el foco al botón
function teclado(e) {
    if (e.key === 'Escape' && abierto.value) cerrar(true)
}

onMounted(() => {
    document.addEventListener('click', clicFuera)
    document.addEventListener('keydown', teclado)
})
onBeforeUnmount(() => {
    document.removeEventListener('click', clicFuera)
    document.removeEventListener('keydown', teclado)
})

async function cerrarSesion() {
    try {
        await axios.post('/api/logout')
    } finally {
        // Aunque falle la petición, sal de la sesión en el cliente
        // (aquí limpiarías también tu almacén de Pinia con el usuario)
        cerrar()
        router.push('/login')
    }
}
</script>

<template>
    <div ref="raiz" class="menu-usuario">
        <button ref="boton" type="button" class="menu-usuario__boton" aria-haspopup="true" :aria-expanded="abierto"
            aria-controls="menu-usuario-lista" aria-label="Menú de usuario" @click="alternar">
            <img src="/img/avatar.svg" alt="" width="48" height="48" />
        </button>

        <ul v-if="abierto" id="menu-usuario-lista" class="menu-usuario__lista">
            <li>
                <router-link to="/perfil" @click="cerrar()">Ver perfil</router-link>
            </li>
            <li>
                <button type="button" @click="cerrarSesion">Cerrar sesión</button>
            </li>
        </ul>
    </div>
</template>

<style scoped>
.menu-usuario {
    position: relative;
}

.menu-usuario__boton {
    background: none;
    border: 0;
    padding: 0;
    border-radius: 50%;
}

.menu-usuario__lista {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    min-width: 180px;
    margin: 0;
    padding: 8px;
    list-style: none;
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 8px;
    z-index: 1000;
}

.menu-usuario__lista a,
.menu-usuario__lista button {
    display: block;
    width: 100%;
    text-align: left;
    padding: 10px 12px;
    min-height: 44px;
    color: #e5e7eb;
    background: none;
    border: 0;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
}

.menu-usuario__lista a:hover,
.menu-usuario__lista button:hover {
    background: #334155;
}

.menu-usuario__boton:focus-visible,
.menu-usuario__lista a:focus-visible,
.menu-usuario__lista button:focus-visible {
    outline: 2px solid #60a5fa;
    outline-offset: 2px;
}
</style>