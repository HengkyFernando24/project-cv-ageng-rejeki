<template>
    <header class="header-container">
        <!-- Bagian Kiri: Judul dan Subjudul -->
        <div class="header-left">
            <h1 class="header-title">Dashboard Manajemen Armada</h1>
            <p class="header-subtitle">
                Sistem Pengelolaan Perjalanan, Sopir Tetap & Biaya Operasional
                dalam Satu Ruang
            </p>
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
                    <svg
                        class="calendar-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect
                            x="3"
                            y="4"
                            width="18"
                            height="18"
                            rx="2"
                            ry="2"
                        ></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>

                    <span class="period-label">Periode:</span>
                    <span class="period-value">{{ formattedPeriod }}</span>
                </div>
            </div>

            <!-- Avatar Profil -->
            <div class="avatar">AD</div>
        </div>
    </header>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";

// State untuk menyimpan nilai periode
const selectedMonth = ref("");

// Fungsi untuk mendapatkan bulan dan tahun saat ini dengan format YYYY-MM
const getCurrentMonth = () => {
    const today = new Date();
    const year = today.getFullYear();
    // Bulan dimulai dari 0 (Januari = 0), jadi perlu ditambah 1
    // padStart untuk memastikan selalu 2 digit (contoh: '09', bukan '9')
    const month = String(today.getMonth() + 1).padStart(2, "0");
    return `${year}-${month}`;
};

// Set nilai default ke bulan saat ini ketika komponen dimuat
onMounted(() => {
    selectedMonth.value = getCurrentMonth();
});

// Computed property untuk memformat bulan dan tahun (misal: "OKTOBER 2026")
const formattedPeriod = computed(() => {
    if (!selectedMonth.value) return "PILIH PERIODE";

    const [year, month] = selectedMonth.value.split("-");
    const date = new Date(year, month - 1);

    // Format ke bahasa Indonesia
    const options = { month: "long", year: "numeric" };
    let formatted = date.toLocaleDateString("id-ID", options);

    return formatted.toUpperCase();
});
</script>

<style scoped>
/* Font family umum untuk menyamai gambar */
* {
    box-sizing: border-box;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}

/* Kontainer Header Utama */
.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background-color: #f4f6f9; /* Warna latar belakang abu-abu kebiruan terang */
    border-bottom: 1px solid #e2e8f0; /* Opsional untuk pembatas bawah */
}

/* Teks Judul */
.header-title {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: #0f1c35; /* Biru dongker gelap */
    letter-spacing: -0.5px;
}

/* Teks Subjudul */
.header-subtitle {
    margin: 6px 0 0 0;
    font-size: 14px;
    color: #6c7a9c; /* Abu-abu kebiruan */
    font-weight: 400;
}

/* Bagian Kanan (Periode & Avatar) */
.header-right {
    display: flex;
    align-items: center;
    gap: 16px; /* Jarak antara tombol periode dan avatar */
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
    background-color: #ffffff;
    border: 1px solid #d1d9e6;
    border-radius: 6px;
    padding: 10px 16px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    transition: border-color 0.2s;
}

.period-wrapper:hover .period-ui {
    border-color: #a0b3d6;
}

/* Ikon Kalender */
.calendar-icon {
    width: 18px;
    height: 18px;
    color: #2962ff; /* Biru terang */
    margin-right: 8px;
    margin-bottom: 2px;
}

/* Teks "Periode:" */
.period-label {
    color: #5e6c84;
    font-size: 14px;
    margin-right: 6px;
}

/* Teks Bulan dan Tahun ("SEPTEMBER 2026") */
.period-value {
    color: #2962ff; /* Biru terang */
    font-weight: 700;
    font-size: 14px;
}

/* Avatar "AD" */
.avatar {
    background-color: #2962ff; /* Biru terang */
    color: #ffffff;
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
</style>
