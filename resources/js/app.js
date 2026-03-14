import './bootstrap';
import { createApp } from 'vue';



const app = createApp({});


import Auth from './components/auth/Auth.vue';

app.component('Auth', Auth);

app.mount('#app');
