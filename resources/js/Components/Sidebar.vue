<template>
    <div class="sidebar">
        <div class="logo-area">
            <h2>CV AGENG REJEKI</h2>
        </div>
        
        <ul class="menu">
            <li>
                <router-link to="/">Dashboard</router-link>
            </li>
            
            <!-- Menu Armada Utama -->
            <li>
                <div class="menu-title" @click="toggleArmadaUtama">
                    Armada 
                    <span v-if="isArmadaUtamaOpen">▼</span>
                    <span v-else>▶</span>
                </div>
                
                <!-- Sub Menu: Daftar Armada (Armada 1 - 8) -->
                <ul class="sub-menu" v-show="isArmadaUtamaOpen">
                    <li v-for="armada in daftarArmada" :key="armada.id">
                        
                        <!-- Nama Armada 1, Armada 2, dll -->
                        <div class="sub-menu-title" @click="toggleSubArmada(armada.id)">
                            {{ armada.nama }}
                            <span v-if="armada.isOpen">▼</span>
                            <span v-else>▶</span>
                        </div>

                        <!-- Sub-Sub Menu: History & Servis per Armada -->
                        <ul class="sub-sub-menu" v-show="armada.isOpen">
                            <li>
                                <router-link :to="`/armada/${armada.id}/history`">
                                    History Mobil
                                </router-link>
                            </li>
                            <li>
                                <router-link :to="`/armada/${armada.id}/servis`">
                                    Rekap Servis
                                </router-link>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            
            <li>
                <router-link to="/jasa-servis">Jasa Servis</router-link>
            </li>
            <li>
                <router-link to="/rincian">Rincian</router-link>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { ref } from 'vue';

// State untuk membuka/menutup menu "Armada" utama
const isArmadaUtamaOpen = ref(false); 

// Data dinamis untuk 8 Armada
const daftarArmada = ref([
    { id: 1, nama: 'Armada 1', isOpen: false },
    { id: 2, nama: 'Armada 2', isOpen: false },
    { id: 3, nama: 'Armada 3', isOpen: false },
    { id: 4, nama: 'Armada 4', isOpen: false },
    { id: 5, nama: 'Armada 5', isOpen: false },
    { id: 6, nama: 'Armada 6', isOpen: false },
    { id: 7, nama: 'Armada 7', isOpen: false },
    { id: 8, nama: 'Armada 8', isOpen: false },
]);

// Fungsi Toggle Menu Utama
const toggleArmadaUtama = () => {
    isArmadaUtamaOpen.value = !isArmadaUtamaOpen.value;
};

// Fungsi Toggle Sub Menu (Membuka salah satu armada dan menutup yang lain)
const toggleSubArmada = (id) => {
    daftarArmada.value = daftarArmada.value.map(armada => {
        if (armada.id === id) {
            // Balikkan state buka/tutup untuk armada yang diklik
            armada.isOpen = !armada.isOpen;
        } else {
            // Opsional: Tutup otomatis armada lain jika yang satu dibuka
            armada.isOpen = false; 
        }
        return armada;
    });
};
</script>

<style scoped>
.sidebar {
    width: 250px;
    height: 100vh;
    background-color: #f8fafc;
    border-right: 1px solid #e2e8f0;
    position: fixed;
    overflow-y: auto; /* Agar sidebar bisa di-scroll jika menunya sangat panjang */
}
.logo-area {
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
}
.menu {
    list-style: none;
    padding: 0;
    margin: 0;
}
.menu a, .menu-title, .sub-menu-title {
    display: flex;
    justify-content: space-between;
    padding: 15px 20px;
    color: #333;
    text-decoration: none;
    cursor: pointer;
    font-weight: 500;
}
.menu a:hover, .menu-title:hover, .sub-menu-title:hover {
    background-color: #e2e8f0;
}
.router-link-exact-active {
    background-color: #2563eb !important;
    color: white !important;
}
/* Sub Menu (Armada 1-8) */
.sub-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    background-color: #f1f5f9;
}
.sub-menu-title {
    padding: 12px 20px 12px 30px; /* Menjorok ke dalam Level 2 */
    font-size: 0.95em;
    color: #475569;
}
/* Sub-Sub Menu (History & Servis) */
.sub-sub-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    background-color: #e2e8f0;
}
.sub-sub-menu a {
    padding: 10px 20px 10px 45px; /* Menjorok paling dalam Level 3 */
    font-size: 0.85em;
    color: #475569;
}
</style>