import { createApp } from 'vue';
import App from './App.vue';
import router from './router'; // Import router
import { pasangInterceptor } from './auth';

// Bila login habis / tidak valid, otomatis kembali ke halaman login
pasangInterceptor(router);

const app = createApp(App);

app.use(router); // Gunakan router
app.mount('#app');