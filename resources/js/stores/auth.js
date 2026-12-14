import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '../api/axios';

export const useAuthStore = defineStore('auth', () => {
    const usuario = ref(null);
    const cargado = ref(false);

    const estaAutenticado = computed(() => !!usuario.value);
    const rol = computed(() => usuario.value?.rol || null);

    async function cargarUsuario() {
        try {
            const { data } = await api.get('/usuario');
            usuario.value = data.data;
        } catch (error) {
            usuario.value = null;
        } finally {
            cargado.value = true;
        }
    }

    async function login(credentials) {
        await api.get('/sanctum/csrf-cookie', { baseURL: '/' });
        await api.post('/login', credentials);
        await cargarUsuario();
    }

    async function logout() {
        try {
            await api.post('/logout');
        } finally {
            usuario.value = null;
        }
    }

    return {
        usuario,
        cargado,
        estaAutenticado,
        rol,
        cargarUsuario,
        login,
        logout
    };
});