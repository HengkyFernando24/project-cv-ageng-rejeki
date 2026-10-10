import { createRouter, createWebHistory } from 'vue-router';
import MainLayout from '../Layouts/MainLayout.vue';

// Import Halaman Utama
import Dashboard from '../Pages/Dashboard.vue';

import Rincian from '../Pages/Rincian.vue';

// Import Halaman-halaman dari folder Armada

import HistoryMobil from '../Pages/Armada/HistoryMobil.vue';
import RekapServis from '../Pages/Armada/RekapServis.vue';
import Laporan from '../Pages/Armada/Laporan.vue';

const routes = [
    {
        path: '/',
        component: MainLayout, // Semua halaman dibungkus oleh Sidebar & Header
        children: [
            {
                path: '',
                name: 'Dashboard',
                component: Dashboard
            },
            // --- RUTE ARMADA ---
            
             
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
                path: 'armada/laporan',
                name: 'Laporan',
                component: Laporan
            },
            // -------------------
            
            {
                path: 'rincian',
                name: 'Rincian',
                component: Rincian
            },
            { path: 'armada/:nopol', name: 'HistoryMobil', component: HistoryMobil },
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;