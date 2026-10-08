<template>
    <div class="layout-container">
        <!-- Panggil Sidebar -->
        <Sidebar />

        <!-- Area Konten Sebelah Kanan -->
        <div class="main-content">
            <!-- Header (Jika nanti mau diisi, sementara tulisan saja) -->
            <div class="header">
                <h3>Header Area</h3>
            </div>

            <!-- Di sinilah Halaman (Pages) akan dimunculkan -->
            <div class="page-content">
                <router-view></router-view>
            </div>
        </div>
    </div>
</template>

<script setup>
import Sidebar from '../Components/Sidebar.vue';
</script>

<style scoped>
.layout-container {
    display: flex;
    min-height: 100vh;
    font-family: Arial, sans-serif;
}
.main-content {
    margin-left: 250px; /* Kasih jarak selebar Sidebar */
    flex: 1;
    display: flex;
    flex-direction: column;
}
.header {
    height: 60px;
    background-color: white;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    padding: 0 20px;
}
.page-content {
    padding: 30px;
    background-color: #ffffff;
    flex: 1;
}
</style>