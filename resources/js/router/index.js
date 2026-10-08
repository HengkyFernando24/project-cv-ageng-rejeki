import { createRouter, createWebHistory } from 'vue-router';
import MainLayout from '../Layouts/MainLayout.vue';

// Import Halaman
import Dashboard from '../Pages/Dashboard.vue';
import HistoryMobil from '../Pages/Armada1/HistoryMobil.vue';
import RekapServis from '../Pages/Armada1/RekapServis.vue';
import JasaServis from '../Pages/JasaServis.vue';
import Rincian from '../Pages/Rincian.vue';

const routes = [
    {
        path: '/',
        component: MainLayout, // Semua halaman akan dibungkus oleh MainLayout
        children: [
            {
                path: '',
                name: 'Dashboard',
                component: Dashboard
            },
            {
                path: 'armada/history',
                name: 'HistoryMobil',
                component: HistoryMobil
            },
            {
                path: 'armada/servis',
                name: 'RekapServis',
                component: RekapServis
            },
            {
                path: 'jasa-servis',
                name: 'JasaServis',
                component: JasaServis
            },
            {
                path: 'rincian',
                name: 'Rincian',
                component: Rincian
            }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;