<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../../api/axios';
import AdminDashboard from './dashboards/AdminDashboard.vue/index.js'
import ProfesorDashboard from './dashboards/ProfesorDashboard.vue/index.js';
import AlumnoDashboard from './dashboards/AlumnoDashboard.vue/index.js';
import FamiliarDashboard from './dashboards/FamiliarDashboard.vue/index.js';

const API_URL = 'http://127.0.0.1:8000/api';

const username = ref('');
const password = ref('');
const recordar = ref(false);
const mostrarPassword = ref(false);

const cargando = ref(false);
const error = ref('');
const usuario = ref(null)
const usuarioAutenticado = computed(() => usuario.value)

const formularioValido = computed(() => {
  return username.value.trim().length > 0 && password.value.length >= 8;
})

const rolUsuario = computed(() => {
  return (usuario.value?.rol || '').toString().trim().toLowerCase();
})

const dashboardActual = computed(() => {
  switch (rolUsuario.value) {
    case 'secretaria':
      return AdminDashboard
    case 'profesor':
      return ProfesorDashboard
    case 'alumno':
      return AlumnoDashboard
    case 'familiar':
      return FamiliarDashboard
  }
});

function obtenerToken() {
  return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
}

function limpiarToken() {
  localStorage.removeItem('auth_token');
  sessionStorage.removeItem('auth_token');
}

async function restaurarSesion() {
  const token = obtenerToken();

  if (!token) {
    return;
  }

  try {
    const respuesta = await api.get('/usuario', {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    });

    if (respuesta.status === 401) {
      limpiarToken();
      return;
    }

    if (!respuesta.ok) {
      throw new Error('No se pudo comprobar la sesión guardada.');
    }

    usuario.value = await respuesta.json();
  }
  catch (err) {
    error.value = err.message || 'No se pudo conectar con Laravel';
  }
}

onMounted(restaurarSesion);

async function iniciarSesion() {
  error.value = '';
  if (!formularioValido.value) {
    error.value = 'Datos incorrectos, intentalo de nuevo.';
    return;
  }

  cargando.value = true;


  try {
    const respuesta = await api.post('/login', {
      username: username.value,
      password: password.value
    }, {
      headers: {
        'Accept': 'application/json'
      }
    });

    const datos = respuesta.data;

    if (datos.token) {
      const storage = recordar.value ? localStorage : sessionStorage;
      storage.setItem('auth_token', datos.token);
    }
    usuario.value = datos.user || null;
  }
  catch (err) {
    const datos = err.response?.data;
    const mensajeValidacion = datos?.errors
      ? Object.values(datos.errors).flat().join(' ')
      : null;
    error.value = mensajeValidacion || datos?.message || err.message || 'No se pudo conectar con Laravel';
  }
  finally {
    cargando.value = false;
  }
}

async function cerrarSesion() {
  const token = obtenerToken();

  try {
    if (token) {
      await api.post('/logout', {}, {
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        }
      });
    }
  }
  finally {
    limpiarToken();
    usuario.value = null;
    password.value = '';
  }
}
</script>
<template>
  <!-- Dashboard dinámico según el rol tras iniciar sesión -->
  <div v-if="usuarioAutenticado" class="min-vh-100 bg-light">
    <nav class="navbar navbar-dark bg-dark px-3 px-md-4">
      <span class="navbar-brand mb-0 fw-semibold">
        LOGO
        <span class="badge bg-primary ms-2 text-uppercase">{{ rolUsuario || 'sin rol' }}</span>
      </span>
      <button @click="cerrarSesion" class="btn btn-outline-light btn-sm rounded-pill px-3">
        Cerrar sesión
      </button>
    </nav>

    <main class="container py-4">
      <component :is="dashboardActual" :usuario="usuarioAutenticado" />
    </main>
  </div>

  <!-- Pantalla de Login adaptada a Escritorio, Tablet y Móvil -->
  <main v-else class="login-bg d-flex align-items-center justify-content-center p-3 p-sm-4">
    <section class="login-card shadow-lg">
      <div class="logo-texto">LOGO</div>

      <form @submit.prevent="iniciarSesion" novalidate class="login-form">
        <div class="campo-grupo">
          <label for="usuario" class="etiqueta">Usuario:</label>
          <input id="usuario" v-model="username" type="text" class="form-control input-pildora" autocomplete="username"
            required />
        </div>

        <div class="campo-grupo">
          <label for="password" class="etiqueta">Contraseña:</label>
          <input id="password" v-model="password" type="password" class="form-control input-pildora"
            autocomplete="current-password" required />
        </div>

        <div v-if="error" class="alert alert-danger py-2 px-3 rounded-4 small text-center mt-2 mb-0" role="alert">
          {{ error }}
        </div>

        <div class="d-flex justify-content-center mt-4">
          <button type="submit" class="btn btn-iniciar d-inline-flex align-items-center justify-content-center gap-2"
            :disabled="cargando || !formularioValido">
            <span v-if="cargando" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            {{ cargando ? 'Entrando...' : 'Iniciar sesión' }}
          </button>
        </div>
      </form>
    </section>
  </main>
</template>