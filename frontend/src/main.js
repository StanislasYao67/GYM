import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import './assets/app.css';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);

// Initialiser l'authentification au démarrage
import { useAuthStore } from './stores/auth.js';
const authStore = useAuthStore();
authStore.fetchUser();

app.mount('#app');
