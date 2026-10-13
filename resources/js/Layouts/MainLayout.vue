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

                <!-- Bagian Kanan: Info Cuaca, Waktu & Tombol Keluar -->
                <div class="header-right">
                    
                    <!-- 1. Info Cuaca Lokasi Basecamp -->
                    <div class="weather-widget" title="Prakiraan cuaca Belitang hari ini">
                        <svg class="weather-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <div class="weather-text">
                            <span class="weather-loc">Belitang</span>
                            <span class="weather-temp">Cerah, 32°C</span>
                        </div>
                    </div>

                    <!-- 2. Tanggal & Waktu Live (Berjalan per detik) -->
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

                    <!-- 3. Tombol Keluar -->
                    <button type="button" class="logout-btn" :disabled="sedangKeluar" title="Keluar dari sistem" @click="keluar">
                        <svg class="logout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>{{ sedangKeluar ? 'Keluar...' : 'Keluar' }}</span>
                    </button>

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
import { useRouter } from 'vue-router';
import Sidebar from '../Components/Sidebar.vue';
import { logout } from '../auth';

// --- Logika Keluar (Logout) ---
const router = useRouter();
const sedangKeluar = ref(false);

const keluar = async () => {
    if (sedangKeluar.value) return;
    sedangKeluar.value = true;
    await logout();
    router.replace('/login');
};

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

    // Format Tanggal dengan Hari (Misal: Senin, 12 Okt 2026)
    currentDate.value = now.toLocaleDateString('id-ID', { 
        weekday: 'long', // Menambahkan nama hari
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
    gap: 12px; /* Jarak antar elemen di kanan */
}

/* Widget Cuaca */
.weather-widget {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #FFFBEB; /* Warna kuning sangat pudar (hangat) */
    border: 1px solid #FEF3C7;
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
}
.weather-icon {
    width: 22px;
    height: 22px;
    color: #F59E0B; /* Oranye hangat untuk matahari */
}
.weather-text {
    display: flex;
    flex-direction: column;
}
.weather-loc {
    font-size: 11px;
    font-weight: 700;
    color: #D97706;
    line-height: 1.2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.weather-temp {
    font-size: 13px;
    font-weight: 700;
    color: #92400E;
    line-height: 1.2;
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
    min-width: 140px; /* Diperlebar sedikit agar muat untuk nama hari */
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
    font-variant-numeric: tabular-nums;
}
.datetime-text .date {
    font-size: 11px;
    font-weight: 600;
    color: #6C7A9C;
    line-height: 1.2;
}

/* Tombol Keluar */
.logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    height: 100%;
    align-self: stretch;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    color: #6C7A9C;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.logout-btn:hover:not(:disabled) {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #DC2626;
}
.logout-btn:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}
.logout-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.logout-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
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