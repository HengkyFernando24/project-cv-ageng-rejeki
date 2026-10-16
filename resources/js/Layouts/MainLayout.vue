<template>
    <div class="layout-container">
        <!-- Panggil Sidebar (Diberi class no-print agar hilang saat dicetak) -->
        <Sidebar class="no-print" />

        <!-- Area Konten Sebelah Kanan -->
        <div class="main-content">
             
            <!-- ====== BAGIAN HEADER (Diberi class no-print agar hilang saat dicetak) ====== -->
            <!-- Tambahkan class dinamis 'is-scrolled' berdasarkan nilai state -->
            <header class="header no-print" :class="{ 'is-scrolled': isScrolled }">
                <!-- Bagian Kiri: Judul dan Subjudul -->
                <div class="header-left">
                    <h1 class="header-title">MANAJEMEN ARMADA CV AGENG REJEKI</h1>
                    <p class="header-subtitle">Sistem Pengelolaan Perjalanan, Sopir Tetap & Biaya Operasional dalam Satu Ruang</p>
                </div>

                <!-- Bagian Kanan: Sapaan, Info Cuaca & Waktu -->
                <div class="header-right">

                    <!-- 0. Sapaan Otomatis (Pagi/Siang/Sore/Malam) sesuai jam perangkat pengguna -->
                    <div class="greeting-widget" :class="`greet-${greeting.key}`" :title="`${greeting.title}!`">
                        <!-- Ikon Pagi (matahari terbit) -->
                        <svg v-if="greeting.key === 'pagi'" class="greeting-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 18a5 5 0 0 0-10 0"></path>
                            <line x1="12" y1="2" x2="12" y2="9"></line>
                            <line x1="4.22" y1="10.22" x2="5.64" y2="11.64"></line>
                            <line x1="1" y1="18" x2="3" y2="18"></line>
                            <line x1="21" y1="18" x2="23" y2="18"></line>
                            <line x1="18.36" y1="11.64" x2="19.78" y2="10.22"></line>
                            <line x1="23" y1="22" x2="1" y2="22"></line>
                            <polyline points="8 6 12 2 16 6"></polyline>
                        </svg>
                        <!-- Ikon Siang (matahari) -->
                        <svg v-else-if="greeting.key === 'siang'" class="greeting-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                        <!-- Ikon Sore (matahari terbenam) -->
                        <svg v-else-if="greeting.key === 'sore'" class="greeting-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 18a5 5 0 0 0-10 0"></path>
                            <line x1="12" y1="9" x2="12" y2="2"></line>
                            <line x1="4.22" y1="10.22" x2="5.64" y2="11.64"></line>
                            <line x1="1" y1="18" x2="3" y2="18"></line>
                            <line x1="21" y1="18" x2="23" y2="18"></line>
                            <line x1="18.36" y1="11.64" x2="19.78" y2="10.22"></line>
                            <line x1="23" y1="22" x2="1" y2="22"></line>
                            <polyline points="16 5 12 9 8 5"></polyline>
                        </svg>
                        <!-- Ikon Malam (bulan) -->
                        <svg v-else class="greeting-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>

                        <div class="greeting-text">
                            <span class="greeting-title">{{ greeting.title }}</span>
                            <span class="greeting-sub">{{ greeting.sub }}</span>
                        </div>
                    </div>
                    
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

                </div>
            </header>
            <!-- ====== AKHIR BAGIAN HEADER ====== -->

            <!-- Di sinilah Halaman (Pages) akan dimunculkan dan di-scroll -->
            <div class="page-content" @scroll="handleScroll">
                <router-view></router-view>
            </div>
            
            <!-- ====== BAGIAN FOOTER ====== -->
            <footer class="app-footer no-print">
                <p>Copyright &copy; {{ currentYear }} CV AGENG REJEKI x INFORMATIKA ANGKATAN 2023 UNIVERSITAS NURUL HUDA</p>
            </footer>

        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import Sidebar from '../Components/Sidebar.vue';

// --- State untuk mendeteksi scroll ---
const isScrolled = ref(false);

// Fungsi yang dipanggil saat area konten di-scroll
const handleScroll = (e) => {
    // Jika scroll dari atas lebih dari 10px, set true (munculkan bayangan)
    if (e.target.scrollTop > 10) {
        isScrolled.value = true;
    } else {
        isScrolled.value = false;
    }
};

// --- Tahun Dinamis untuk Footer ---
const currentYear = new Date().getFullYear();

// --- Logika Sapaan Berdasarkan Jam ---
// Pagi  : 05.00 - 10.59
// Siang : 11.00 - 14.59
// Sore  : 15.00 - 17.59
// Malam : 18.00 - 04.59
const getGreeting = (hour) => {
    if (hour >= 5 && hour < 11) {
        return { key: 'pagi', title: 'Selamat Pagi', sub: 'Semangat memulai hari!' };
    }
    if (hour >= 11 && hour < 15) {
        return { key: 'siang', title: 'Selamat Siang', sub: 'Tetap semangat bekerja!' };
    }
    if (hour >= 15 && hour < 18) {
        return { key: 'sore', title: 'Selamat Sore', sub: 'Sebentar lagi waktunya pulang' };
    }
    return { key: 'malam', title: 'Selamat Malam', sub: 'Terima kasih atas kerja kerasnya' };
};

const greeting = ref(getGreeting(new Date().getHours()));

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

    // Perbarui sapaan otomatis (ikut berganti jika pengguna membiarkan halaman terbuka lintas waktu)
    const newGreeting = getGreeting(now.getHours());
    if (newGreeting.key !== greeting.value.key) {
        greeting.value = newGreeting;
    }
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
    height: 100vh;
    overflow: hidden; 
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    background-color: #F4F6F9;
}

.main-content {
    margin-left: 250px;
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100vh;
}

/* ====== STYLING UNTUK HEADER ====== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    
    /* KUNCI PENGATURAN POSISI (PADDING) */
    /* Urutan: Atas, Kanan, Bawah, Kiri. Jarak kiri diperbesar jadi 62px */
    padding: 16px 30px 16px 62px; 
    
    background-color: #F4F6F9;
    border-bottom: 1px solid #E2E8F0;
    flex-shrink: 0; 
    z-index: 10;
    transition: box-shadow 0.3s ease;
}

.header.is-scrolled {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Bagian Kiri */
.header-left {
    min-width: 0;
}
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
    gap: 12px;
    flex-shrink: 0;
    white-space: nowrap;
}

/* Widget Sapaan */
.greeting-widget {
    /* Warna default (Pagi). Diganti otomatis oleh class .greet-* di bawah */
    --g-bg: #ECFDF5;
    --g-border: #D1FAE5;
    --g-icon: #10B981;
    --g-title: #047857;
    --g-sub: #059669;

    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--g-bg);
    border: 1px solid var(--g-border);
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    transition: background-color 0.4s ease, border-color 0.4s ease;
}
.greeting-icon {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    color: var(--g-icon);
}
.greeting-text {
    display: flex;
    flex-direction: column;
}
.greeting-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--g-title);
    line-height: 1.2;
}
.greeting-sub {
    font-size: 11px;
    font-weight: 600;
    color: var(--g-sub);
    line-height: 1.2;
}

/* Warna sapaan per waktu */
.greet-pagi {
    --g-bg: #ECFDF5;
    --g-border: #D1FAE5;
    --g-icon: #10B981;
    --g-title: #047857;
    --g-sub: #059669;
}
.greet-siang {
    --g-bg: #EFF6FF;
    --g-border: #DBEAFE;
    --g-icon: #2563EB;
    --g-title: #1E40AF;
    --g-sub: #3B82F6;
}
.greet-sore {
    --g-bg: #FFF1F2;
    --g-border: #FFE4E6;
    --g-icon: #F43F5E;
    --g-title: #BE123C;
    --g-sub: #E11D48;
}
.greet-malam {
    --g-bg: #EEF2FF;
    --g-border: #E0E7FF;
    --g-icon: #6366F1;
    --g-title: #3730A3;
    --g-sub: #4F46E5;
}

/* Widget Cuaca */
.weather-widget {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #FFFBEB; 
    border: 1px solid #FEF3C7;
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
}
.weather-icon {
    width: 22px;
    height: 22px;
    color: #F59E0B;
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
    min-width: 140px; 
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

/* Layar lebih sempit: sembunyikan kalimat kecil di sapaan agar header tidak sesak */
@media (max-width: 1366px) {
    .greeting-sub {
        display: none;
    }
}

/* Area Konten Bawah (YANG BISA DI-SCROLL) */
.page-content {
    padding: 30px;
    background-color: #ffffff;
    flex: 1; 
    overflow-y: auto; 
}

/* ====== STYLING FOOTER ====== */
.app-footer {
    text-align: center;
    padding: 12px 20px;
    background-color: #F4F6F9;
    border-top: 1px solid #E2E8F0;
    color: #64748B;
    font-size: 13px;
    font-weight: 600;
    flex-shrink: 0; 
}
.app-footer p {
    margin: 0;
    letter-spacing: 0.5px;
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
        height: auto !important; 
    }

    .page-content {
        padding: 0 !important;
        background-color: transparent !important;
        overflow-y: visible !important; 
    }

    @page {
        size: A4 landscape;
        margin: 1cm;
    }
}
</style>