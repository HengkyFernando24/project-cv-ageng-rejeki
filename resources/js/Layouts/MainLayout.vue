<template>
    <div class="layout-container">
        <!-- Panggil Sidebar (Diberi class no-print agar hilang saat dicetak) -->
        <Sidebar class="no-print" />

        <!-- Area Konten Sebelah Kanan -->
        <div class="main-content">
            
            <!-- ====== BAGIAN HEADER (Diberi class no-print agar hilang saat dicetak) ====== -->
            <header class="header no-print">
                <!-- Bagian Kiri: Judul dan Subjudul -->
                <div class="header-left">
                    <h1 class="header-title">Manajemen Armada CV Ageng Rejeki</h1>
                    <p class="header-subtitle">Sistem Pengelolaan Perjalanan, Sopir Tetap & Biaya Operasional dalam Satu Ruang</p>
                </div>

                <!-- Bagian Kanan: Dikosongkan sementara -->
                <div class="header-right">
                    
                </div>
            </header>
            <!-- ====== AKHIR BAGIAN HEADER ====== -->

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
/* Pengaturan Layout Utama */
.layout-container {
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    background-color: #F4F6F9;
}

.main-content {
    margin-left: 250px; /* Kasih jarak selebar Sidebar */
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* ====== STYLING UNTUK HEADER ====== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background-color: #F4F6F9;
    border-bottom: 1px solid #E2E8F0;
}

/* Teks Judul */
.header-title {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: #0F1C35;
    letter-spacing: -0.5px;
}

/* Teks Subjudul */
.header-subtitle {
    margin: 6px 0 0 0;
    font-size: 14px;
    color: #6C7A9C;
    font-weight: 400;
}

/* Bagian Kanan */
.header-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

/* Area Konten Bawah */
.page-content {
    padding: 30px;
    background-color: #ffffff;
    flex: 1;
}

/* ====== TAMBAHAN KHUSUS MODE PRINT / CETAK ====== */
@media print {
    .header, 
    aside,
    .no-print {
        display: none !important;
    }

    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }

    .page-content {
        padding: 0 !important;
        background-color: transparent !important;
    }

    @page {
        size: A4 landscape;
        margin: 1cm;
    }
}
</style>