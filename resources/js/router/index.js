import { createRouter, createWebHistory } from 'vue-router';
import MainLayout from '../Layouts/MainLayout.vue';

import Login from '../Pages/Login.vue';
import GantiPassword from "../Pages/GantiPassword.vue";
import Dashboard from '../Pages/Dashboard.vue';
import Rincian from '../Pages/Rincian.vue';

import HistoryMobil from '../Pages/Armada/HistoryMobil.vue';
import RekapServis from '../Pages/Armada/RekapServis.vue';
import Laporan from '../Pages/Armada/Laporan.vue';

// --- Halaman Kuli: induk (tab) + 4 halaman isi ---
import Index from '../Pages/Kuli/Index.vue';
import GajiKuli from '../Pages/Kuli/GajiKuli.vue';
import LaporanKuli from '../Pages/Kuli/Laporan.vue';
import RincianKuli from '../Pages/Kuli/Rincian.vue';
import UangMakanKuli from '../Pages/Kuli/UangMakan.vue'; // <-- Tambahkan import ini

const routes = [
    // --- RUTE LOGIN ---
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresAuth: false }
    },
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
            {
                path: '',
                redirect: '/dashboard'
            },
            {
                path: 'dashboard',
                name: 'Dashboard',
                component: Dashboard
            },
            // --- RUTE ARMADA: URL bersih memakai id armada ---
            {
                path: 'armada/:id(\\d+)/history', // /armada/1/history
                name: 'HistoryMobil',
                component: HistoryMobil
            },
            {
                path: 'armada/:id(\\d+)/servis',  // /armada/1/servis
                name: 'RekapServis',
                component: RekapServis
            },
            {
                path: 'armada/:id(\\d+)/laporan', // /armada/1/laporan
                name: 'Laporan',
                component: Laporan
            },
            {
                path: 'rincian',
                name: 'Rincian',
                component: Rincian
            },

            // --- RUTE KULI: 1 menu utama, sub-menu berupa tab di dalam halaman ---
            {
                path: 'kuli',
                component: Index,                 // berisi tab + <router-view>
                redirect: '/kuli/gaji',
                children: [
                    {
                        path: 'gaji',                 // /kuli/gaji
                        name: 'KuliGaji',
                        component: GajiKuli
                    },
                    {
                        path: 'laporan',              // /kuli/laporan
                        name: 'KuliLaporan',
                        component: LaporanKuli
                    },
                    {
                        path: 'rincian',              // /kuli/rincian
                        name: 'KuliRincian',
                        component: RincianKuli
                    },
                    {
                        path: 'uang-makan',           // /kuli/uang-makan (diperbaiki)
                        name: 'KuliUangMakan',
                        component: UangMakanKuli      // Gunakan import statis agar seragam
                    }
                ]
            },

            // Kompatibilitas: URL lama /gaji-kuli diarahkan ke URL baru
            {
                path: 'gaji-kuli',
                name: 'GajiKuli',
                redirect: '/kuli/gaji'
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