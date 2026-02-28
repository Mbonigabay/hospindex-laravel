import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import DiscoveryDashboard from './components/DiscoveryDashboard.vue';

const app = createApp(DiscoveryDashboard);
const pinia = createPinia();

app.use(pinia);
app.mount('#discovery-dashboard-root');
