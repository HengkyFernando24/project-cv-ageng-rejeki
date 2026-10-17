```vue
<template>
    <div class="layout-container">
        <!-- Sidebar -->
        <Sidebar class="no-print" />

        <!-- Area Konten Sebelah Kanan -->
        <div class="main-content">
            <<<<<<< HEAD

            <!-- ====== BAGIAN HEADER (Diberi class no-print agar hilang saat dicetak) ====== -->
            <!-- Tambahkan class dinamis 'is-scrolled' berdasarkan nilai state -->
            =======

            <!-- HEADER -->
            >>>>>>> 8e3452fb152a26447d49cc8e35ab9aa5cb155cfa
            <header
                class="header no-print"
                :class="{ 'is-scrolled': isScrolled }"
            >
                <div class="header-left">
                    <h1 class="header-title">
                        MANAJEMEN ARMADA CV AGENG REJEKI
                    </h1>
                    <p class="header-subtitle">
                        Sistem Pengelolaan Perjalanan, Sopir Tetap dan Biaya
                        Operasional dalam Satu Ruang
                    </p>
                </div>

                <div class="header-right">
                    <!-- Sapaan Otomatis -->
                    <div
                        class="greeting-widget"
                        :class="`greet-${greeting.key}`"
                        :title="`${greeting.title}!`"
                    >
                        <!-- Ikon Pagi -->
                        <svg
                            v-if="greeting.key === 'pagi'"
                            class="greeting-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M17 18a5 5 0 0 0-10 0"></path>
                            <line x1="12" y1="2" x2="12" y2="9"></line>
                            <line
                                x1="4.22"
                                y1="10.22"
                                x2="5.64"
                                y2="11.64"
                            ></line>
                            <line x1="1" y1="18" x2="3" y2="18"></line>
                            <line x1="21" y1="18" x2="23" y2="18"></line>
                            <line
                                x1="18.36"
                                y1="11.64"
                                x2="19.78"
                                y2="10.22"
                            ></line>
                            <line x1="23" y1="22" x2="1" y2="22"></line>
                            <polyline points="8 6 12 2 16 6"></polyline>
                        </svg>

                        <!-- Ikon Siang -->
                        <svg
                            v-else-if="greeting.key === 'siang'"
                            class="greeting-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line
                                x1="4.22"
                                y1="4.22"
                                x2="5.64"
                                y2="5.64"
                            ></line>
                            <line
                                x1="18.36"
                                y1="18.36"
                                x2="19.78"
                                y2="19.78"
                            ></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line
                                x1="4.22"
                                y1="19.78"
                                x2="5.64"
                                y2="18.36"
                            ></line>
                            <line
                                x1="18.36"
                                y1="5.64"
                                x2="19.78"
                                y2="4.22"
                            ></line>
                        </svg>

                        <!-- Ikon Sore -->
                        <svg
                            v-else-if="greeting.key === 'sore'"
                            class="greeting-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M17 18a5 5 0 0 0-10 0"></path>
                            <line x1="12" y1="9" x2="12" y2="2"></line>
                            <line
                                x1="4.22"
                                y1="10.22"
                                x2="5.64"
                                y2="11.64"
                            ></line>
                            <line x1="1" y1="18" x2="3" y2="18"></line>
                            <line x1="21" y1="18" x2="23" y2="18"></line>
                            <line
                                x1="18.36"
                                y1="11.64"
                                x2="19.78"
                                y2="10.22"
                            ></line>
                            <line x1="23" y1="22" x2="1" y2="22"></line>
                            <polyline points="16 5 12 9 8 5"></polyline>
                        </svg>

                        <!-- Ikon Malam -->
                        <svg
                            v-else
                            class="greeting-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"
                            ></path>
                        </svg>

                        <div class="greeting-text">
                            <span class="greeting-title">{{
                                greeting.title
                            }}</span>
                            <span class="greeting-sub">{{ greeting.sub }}</span>
                        </div>
                    </div>

                    <!-- Tanggal dan Waktu -->
                    <div class="header-datetime">
                        <svg
                            class="time-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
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

            <!-- Area Halaman -->
            <div class="page-content" @scroll="handleScroll">
                <router-view></router-view>
            </div>

            <!-- FOOTER -->
            <footer class="app-footer no-print">
                <p>
                    Copyright &copy; {{ currentYear }} CV AGENG REJEKI x
                    INFORMATIKA ANGKATAN 2023 UNIVERSITAS NURUL HUDA
                </p>
            </footer>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import Sidebar from "../Components/Sidebar.vue";

// State Scroll
const isScrolled = ref(false);

const handleScroll = (e) => {
    isScrolled.value = e.target.scrollTop > 10;
};

// Tahun Footer
const currentYear = new Date().getFullYear();

// Sapaan Berdasarkan Waktu
const getGreeting = (hour) => {
    if (hour >= 5 && hour < 11) {
        return {
            key: "pagi",
            title: "Selamat Pagi",
            sub: "Semangat Memulai Hari",
        };
    }

    if (hour >= 11 && hour < 15) {
        return {
            key: "siang",
            title: "Selamat Siang",
            sub: "Tetap Semangat Bekerja",
        };
    }

    if (hour >= 15 && hour < 18) {
        return {
            key: "sore",
            title: "Selamat Sore",
            sub: "Sebentar Lagi Waktunya Pulang",
        };
    }

    return {
        key: "malam",
        title: "Selamat Malam",
        sub: "Terima Kasih Atas Kerja Kerasnya",
    };
};

const greeting = ref(getGreeting(new Date().getHours()));

// Tanggal dan Jam Live
const currentTime = ref("");
const currentDate = ref("");
let timer = null;

const updateTime = () => {
    const now = new Date();

    currentTime.value = now
        .toLocaleTimeString("id-ID", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
        })
        .replace(/\./g, ":");

    currentDate.value = now.toLocaleDateString("id-ID", {
        weekday: "long",
        day: "numeric",
        month: "short",
        year: "numeric",
    });

    const newGreeting = getGreeting(now.getHours());

    if (newGreeting.key !== greeting.value.key) {
        greeting.value = newGreeting;
    }
};

onMounted(() => {
    updateTime();
    timer = setInterval(updateTime, 1000);
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});
</script>

<style scoped>
/* Layout Utama */
.layout-container {
    display: flex;
    height: 100vh;
    overflow: hidden;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background-color: #f4f6f9;
}

.main-content {
    margin-left: 250px;
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100vh;
    min-width: 0;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 50px 16px 62px;
    background-color: #f4f6f9;
    border-bottom: 1px solid #e2e8f0;
    flex-shrink: 0;
    z-index: 10;
    transition: box-shadow 0.3s ease;
}

.header.is-scrolled {
    box-shadow:
        0 4px 6px -1px rgba(0, 0, 0, 0.1),
        0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Bagian Kiri Header */
.header-left {
    min-width: 0;
}

.header-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: #0f1c35;
    letter-spacing: -0.5px;
}

.header-subtitle {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: #6c7a9c;
    font-weight: 500;
}

/* Bagian Kanan Header */
.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    white-space: nowrap;
}

/* Widget Sapaan */
.greeting-widget {
    --g-bg: #ecfdf5;
    --g-border: #d1fae5;
    --g-icon: #10b981;
    --g-title: #047857;
    --g-sub: #059669;

    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--g-bg);
    border: 1px solid var(--g-border);
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    transition:
        background-color 0.4s ease,
        border-color 0.4s ease;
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

/* Warna Sapaan */
.greet-pagi {
    --g-bg: #ecfdf5;
    --g-border: #d1fae5;
    --g-icon: #10b981;
    --g-title: #047857;
    --g-sub: #059669;
}

.greet-siang {
    --g-bg: #eff6ff;
    --g-border: #dbeafe;
    --g-icon: #2563eb;
    --g-title: #1e40af;
    --g-sub: #3b82f6;
}

.greet-sore {
    --g-bg: #fff1f2;
    --g-border: #ffe4e6;
    --g-icon: #f43f5e;
    --g-title: #be123c;
    --g-sub: #e11d48;
}

.greet-malam {
    --g-bg: #eef2ff;
    --g-border: #e0e7ff;
    --g-icon: #6366f1;
    --g-title: #3730a3;
    --g-sub: #4f46e5;
}

/* Waktu Live */
.header-datetime {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #6c7a9c;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 8px 14px;
    border-radius: 10px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    min-width: 140px;
}

.time-icon {
    width: 20px;
    height: 20px;
    color: #2563eb;
    flex-shrink: 0;
}

.datetime-text {
    display: flex;
    flex-direction: column;
}

.datetime-text .time {
    font-size: 14px;
    font-weight: 800;
    color: #0f1c35;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}

.datetime-text .date {
    font-size: 11px;
    font-weight: 600;
    color: #6c7a9c;
    line-height: 1.2;
}

/* Responsif Header */
@media (max-width: 1366px) {
    .greeting-sub {
        display: none;
    }
}

/* Area Konten */
.page-content {
    padding: 30px;
    background-color: #ffffff;
    flex: 1;
    min-height: 0;
    overflow-y: auto;
}

/* Footer */
.app-footer {
    position: relative;
    text-align: center;
    padding: 12px 20px;
    background-color: #f4f6f9;
    border-top: none;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    flex-shrink: 0;
}

/* Garis Biru Tipis Dekoratif di Atas Footer */
.app-footer::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 0px;
    background-color: #2563eb;
    pointer-events: none;
}

.app-footer p {
    margin: 0;
    letter-spacing: 0.5px;
}

/* Mode Print / Cetak */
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
```
