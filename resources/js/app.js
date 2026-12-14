import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import 'bootstrap/dist/css/bootstrap.min.css'
import '../css/app.css'
import App from './app.vue';

createApp(App).use(createPinia()).use(router).mount('#app');