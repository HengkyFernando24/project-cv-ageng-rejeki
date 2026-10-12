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

                <!-- Bagian Kanan: Waktu Live (Berjalan per detik) -->
                <div class="header-right">
                    
                    <!-- Tanggal & Waktu Live -->
                    <div class="header-datetime">
                        <svg class="time-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <div class="datetime-text">
                            <span class="time">{{ currentTime }}</span>
                            <span class="date">{{ currentDate }}</span>
                        </div>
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
import { ref, onMounted, onUnmounted } from 'vue';
import Sidebar from '../Components/Sidebar.vue';

// --- Logika Tanggal & Jam Live ---
const currentTime = ref('');
const currentDate = ref('');
let timer = null;

const updateTime = () => {
    const now = new Date();
    
    // Format Jam dengan Detik (Misal: 14:30:45)
    currentTime.value = now.toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit'
    }).replace(/\./g, ':'); // Beberapa browser memakai titik, ini diubah ke titik dua (:) semua

    // Format Tanggal (Misal: 12 Okt 2026)
    currentDate.value = now.toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
    });
};

onMounted(() => {
    updateTime(); // Panggil sekali saat dimuat
    timer = setInterval(updateTime, 1000); // Perbarui setiap 1 detik (1000 ms)
});

onUnmounted(() => {
    if (timer) clearInterval(timer); // Bersihkan timer jika komponen ditutup
});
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
    margin-left: 250px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* ====== STYLING UNTUK HEADER ====== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 30px;
    background-color: #F4F6F9;
    border-bottom: 1px solid #E2E8F0;
}

/* Bagian Kiri */
.header-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: #0F1C35;
    letter-spacing: -0.5px;
}
.header-subtitle {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: #6C7A9C;
    font-weight: 500;
}

/* Bagian Kanan */
.header-right {
    display: flex;
    align-items: center;
}

/* Waktu Live */
.header-datetime {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #6C7A9C;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    min-width: 120px; /* Mencegah kotak bergoyang saat teks berubah ukuran */
}
.time-icon {
    width: 20px;
    height: 20px;
    color: #2563EB;
    flex-shrink: 0;
}
.datetime-text {
    display: flex;
    flex-direction: column;
}
.datetime-text .time {
    font-size: 14px;
    font-weight: 800;
    color: #0F1C35;
    line-height: 1.2;
    font-variant-numeric: tabular-nums; /* Membuat spasi angka statis agar jam tidak bergoyang kekanan-kiri saat detik berjalan */
}
.datetime-text .date {
    font-size: 11px;
    font-weight: 600;
    color: #6C7A9C;
    line-height: 1.2;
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