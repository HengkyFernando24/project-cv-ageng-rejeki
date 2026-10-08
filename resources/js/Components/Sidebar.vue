<template>
    <div class="sidebar">
        <div class="logo-area">
            <h2>CV AGENG REJEKI</h2>
        </div>
        
        <ul class="menu">
            <li>
                <router-link to="/">Dashboard</router-link>
            </li>
            
            <!-- Menu Armada (Punya Sub-menu) -->
            <li>
                <div class="menu-title" @click="toggleArmada">
                    Armada 
                    <span v-if="isArmadaOpen">▼</span>
                    <span v-else>▶</span>
                </div>
                
                <!-- Sub Menu -->
                <ul class="sub-menu" v-show="isArmadaOpen">
                    <li>
                        <router-link to="/armada/history">History Mobil</router-link>
                    </li>
                    <li>
                        <router-link to="/armada/servis">Rekap Servis</router-link>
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

// State untuk membuka/menutup sub-menu Armada
const isArmadaOpen = ref(true); 

const toggleArmada = () => {
    isArmadaOpen.value = !isArmadaOpen.value;
};
</script>

<style scoped>
.sidebar {
    width: 250px;
    height: 100vh;
    background-color: #f8fafc;
    border-right: 1px solid #e2e8f0;
    position: fixed;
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
.menu li {
    margin: 0;
}
.menu a, .menu-title {
    display: block;
    padding: 15px 20px;
    color: #333;
    text-decoration: none;
    cursor: pointer;
    font-weight: 500;
}
.menu a:hover, .menu-title:hover {
    background-color: #e2e8f0;
}
.router-link-exact-active {
    background-color: #2563eb;
    color: white !important;
}
.sub-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    background-color: #f1f5f9;
}
.sub-menu a {
    padding: 10px 20px 10px 40px; /* Menjorok ke dalam */
    font-size: 0.9em;
}
</style>