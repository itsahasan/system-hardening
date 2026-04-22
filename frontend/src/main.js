import { createApp } from 'vue';
import Toast from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import App from './App.vue';
import router from './router/index.js';
import './style.css';

const app = createApp(App);
app.use(router);
app.use(Toast, { timeout: 3000 });
app.mount('#app');
