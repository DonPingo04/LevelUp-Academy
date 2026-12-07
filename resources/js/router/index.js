'use strict';

import { createRouter, createWebHistory } from 'vue-router';
import Login from '../components/login/Login.vue/index.js';
import AdminDashboard from '../components/dashboards/AdminDashboard.vue/index.js';
import ProfesorDashboard from '../components/dashboards/ProfesorDashboard.vue/index.js';
import AlumnoDashboard from '../components/dashboards/AlumnoDashboard.vue/index.js';

const routes = [
    {
        path: '/',
        name: 'Login',
        component: Login,
    },
    { 
        path: '/admin', 
        name: 'AdminDashboard', 
        component: AdminDashboard 
    },
    {
        path: '/profesor',
        name: 'ProfesorDashboard',
        component: ProfesorDashboard,
    },
    {
        path: '/alumno',
        name: 'AlumnoDashboard',
        component: AlumnoDashboard,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;