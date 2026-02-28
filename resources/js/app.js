import './bootstrap';
import { createApp } from 'vue';
import DiscoveryDashboard from './components/DiscoveryDashboard.vue';

const app = createApp(DiscoveryDashboard);

app.mount('#discovery-dashboard-root');
