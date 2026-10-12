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

                <!-- Bagian Kanan: Pemilih Periode dan Profil -->
                <div class="header-right">
                    
                    <!-- Pemilih Periode -->
                    <div class="period-wrapper">
                        <!-- Input native yang disembunyikan tapi bisa diklik -->
                        <input 
                            type="month" 
                            v-model="selectedMonth" 
                            class="hidden-month-input"
                        />
                        
                        <!-- Tampilan UI kustom -->
                        <div class="period-ui">
                            <!-- Ikon Kalender -->
                            <svg class="calendar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            
                            <span class="period-label">Periode:</span>
                            <span class="period-value">{{ formattedPeriod }}</span>
                        </div>
                    </div>

                    <!-- Avatar Profil -->
                    <div class="avatar">
                        AR
                    </div>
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
import { ref, computed } from 'vue';
import Sidebar from '../Components/Sidebar.vue';

// --- Logika untuk Periode Header ---
// Nilai default bulan (bisa disesuaikan atau diisi otomatis)
const selectedMonth = ref('2026-09'); 

// Computed property untuk memformat bulan dan tahun menjadi seperti "SEPTEMBER 2026"
const formattedPeriod = computed(() => {
    if (!selectedMonth.value) return 'PILIH PERIODE';
    
    const [year, month] = selectedMonth.value.split('-');
    const date = new Date(year, month - 1);
    
    // Format ke bahasa Indonesia
    const options = { month: 'long', year: 'numeric' };
    let formatted = date.toLocaleDateString('id-ID', options);
    
    return formatted.toUpperCase();
});
</script>

<style scoped>
/* Pengaturan Layout Utama (Dari kode Anda sebelumnya) */
.layout-container {
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; /* Disamakan agar rapi */
    background-color: #F4F6F9; /* Opsional: Warna background abu-abu terang untuk seluruh layout */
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
    background-color: #F4F6F9; /* Warna abu-abu kebiruan terang sesuai gambar */
    border-bottom: 1px solid #E2E8F0; /* Pembatas bawah */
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

/* Bagian Kanan (Periode & Avatar) */
.header-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

/* Wrapper Periode */
.period-wrapper {
    position: relative;
    display: inline-block;
}

/* Input asli (transparan tapi membentang menutupi tombol) */
.hidden-month-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 10;
}

/* UI Tombol Periode Kustom */
.period-ui {
    display: flex;
    align-items: center;
    background-color: #FFFFFF;
    border: 1px solid #D1D9E6;
    border-radius: 6px;
    padding: 10px 16px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    transition: border-color 0.2s;
}

.period-wrapper:hover .period-ui {
    border-color: #A0B3D6;
}

/* Ikon Kalender */
.calendar-icon {
    width: 18px;
    height: 18px;
    color: #2962FF;
    margin-right: 8px;
    margin-bottom: 2px;
}

/* Teks "Periode:" */
.period-label {
    color: #5E6C84;
    font-size: 14px;
    margin-right: 6px;
}

/* Teks Bulan dan Tahun */
.period-value {
    color: #2962FF;
    font-weight: 700;
    font-size: 14px;
}

/* Avatar "AD" */
.avatar {
    background-color: #2962FF;
    color: #FFFFFF;
    width: 42px;
    height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(41, 98, 255, 0.2);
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