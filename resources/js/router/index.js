import { createRouter, createWebHistory } from 'vue-router';
import MainLayout from '../Layouts/MainLayout.vue';

// KEMBALIKAN KE PATH ASLI: File ini ada langsung di dalam folder 'Pages'
import Login from '../Pages/Login.vue';
import GantiPassword from "../Pages/GantiPassword.vue"; 
import Dashboard from '../Pages/Dashboard.vue';
import Rincian from '../Pages/Rincian.vue';

// File ini yang benar-benar ada di dalam folder 'Armada'
import HistoryMobil from '../Pages/Armada/HistoryMobil.vue';
import RekapServis from '../Pages/Armada/RekapServis.vue';
import Laporan from '../Pages/Armada/Laporan.vue';

const routes = [
    // --- RUTE LOGIN ---
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresAuth: false } 
    },
// di dalam children MainLayout (atau array routes):
{
    path: "/ganti-password",
    name: "ganti-password",
    component: GantiPassword,
},
    // --- RUTE UTAMA ---
    {
        path: '/',
        component: MainLayout, 
        meta: { requiresAuth: true }, 
        children: [
            // Jika user buka web awal '/', langsung arahkan ke '/dashboard'
            {
                path: '',
                redirect: '/dashboard'
            },
            // Path dashboard yang dicari oleh Login.vue
            {
                path: 'dashboard', 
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
            {
                path: 'rincian',
                name: 'Rincian',
                component: Rincian
            },
            { 
                path: 'armada/:nopol', 
                name: 'DetailHistoryMobil', 
                component: HistoryMobil 
            },
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// --- Route Guard ---
router.beforeEach((to, from) => {
    const isAuthenticated = localStorage.getItem('auth_token');

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { name: 'Login' }; 
    } 
    else if (to.name === 'Login' && isAuthenticated) {
        return { name: 'Dashboard' };
    } 
});

export default router;