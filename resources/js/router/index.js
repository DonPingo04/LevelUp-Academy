'use strict';

import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth'

const routes = [
    {
        path: '/login',
        component: () => import('../components/login/Login.vue'), meta: { publica: true }
    },
    {
        path: '/',
        component: () => import('../components/Inicio.vue')
    },   // elige el dashboard según el rol
    {
        path: '/matriculas', component: () => import('../components/matriculas/Matriculas.vue'),
        meta: { roles: ['secretaria'] }
    },
    {
        path: '/pasar-lista', component: () => import('../components/pasar-lista/PasarLista.vue'),
        meta: { roles: ['profesor'] }
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to) => {
    const auth = useAuthStore()
    if (!auth.cargado) await auth.cargarUsuario()

    if (to.meta.publica) return true
    if (!auth.estaAutenticado) return { path: '/login', query: { redirect: to.fullPath } }
    if (to.meta.roles && !to.meta.roles.includes(auth.rol)) return { path: '/' }
})

export default router;