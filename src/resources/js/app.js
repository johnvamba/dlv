import './bootstrap';
import { createApp } from 'vue'
import App from './Pages/Welcome.vue'
import axios from 'axios';

axios.defaults.withCredentials = true;
axios.defaults.baseURL = 'http://localhost:8000';

const app = createApp(App);
app.config.globalProperties.$axios = axios;

app.mount('#app');
