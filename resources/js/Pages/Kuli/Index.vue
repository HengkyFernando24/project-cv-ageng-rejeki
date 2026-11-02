<template>
    <div class="kuli-page">
        <!-- Tab sub-menu Kuli -->
        <nav class="kuli-tabs" aria-label="Sub menu Kuli">
            <router-link
                v-for="tab in tabs"
                :key="tab.to"
                :to="tab.to"
                class="kuli-tab"
                active-class="active"
            >
                {{ tab.label }}
            </router-link>
        </nav>

        <!-- Isi halaman sesuai tab: GajiKuli / Laporan / Rincian -->
        <div class="kuli-content">
            <router-view />
        </div>
    </div>
</template>

<script setup>
const tabs = [
    { label: "Gaji Kuli", to: "/kuli/gaji" },
    { label: "Laporan", to: "/kuli/laporan" },
    { label: "Rincian", to: "/kuli/rincian" },
    { label: "Uang Makan", to: "/kuli/uang-makan" }, // Menu baru ditambahkan di sini
];
</script>

<style scoped>
/* 
  DESAIN MODERN & PROFESIONAL
  Menggunakan prinsip "Clean SaaS" dengan Micro-interactions
*/
.kuli-page {
    /* Sistem Warna (Color Palette) yang selaras dengan sidebar biru Anda */
    --primary: #2563eb;         /* Blue 600 */
    --primary-hover: #1d4ed8;   /* Blue 700 */
    --text-main: #1e293b;       /* Slate 800 */
    --text-muted: #64748b;      /* Slate 500 */
    --bg-surface: #ffffff;
    --border-light: #e2e8f0;    /* Slate 200 */
    
    display: flex;
    flex-direction: column;
    gap: 24px;
    padding-left: 24px;
    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* =========================================
   TAB BAR CONTAINER
   ========================================= */
.kuli-tabs {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px;
    background: var(--bg-surface);
    border-radius: 14px;
    border: 1px solid var(--border-light);
    /* Bayangan halus bertingkat (layered shadow) untuk efek melayang */
    box-shadow: 
        0 1px 2px rgba(15, 23, 42, 0.03),
        0 4px 12px -2px rgba(15, 23, 42, 0.05);
    overflow-x: auto;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
    position: relative;
}

.kuli-tabs::-webkit-scrollbar {
    display: none; /* Chrome/Safari */
}

/* =========================================
   TAB ITEMS (INDIVIDUAL)
   ========================================= */
.kuli-tab {
    position: relative;
    padding: 12px 24px;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    white-space: nowrap;
    border-radius: 10px;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
}

/* Efek Hover: Latar belakang abu-abu transparan */
.kuli-tab:hover {
    color: var(--text-main);
    background-color: #f8fafc;
}

/* Indikator Garis Bawah untuk Tab Aktif */
.kuli-tab::after {
    content: "";
    position: absolute;
    left: 24px;
    right: 24px;
    bottom: 0;
    height: 3px;
    border-radius: 999px 999px 0 0; /* Membulat sempurna di ujung atas */
    background: var(--primary);
    /* Animasi transform dari tengah */
    transform: scaleX(0);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    transform-origin: center;
}

/* State Aktif */
.kuli-tab.active {
    color: var(--primary);
    font-weight: 700;
    background-color: #eff6ff; /* Biru sangat muda sebagai penanda */
}

.kuli-tab.active::after {
    transform: scaleX(1);
}

/* Efek Fokus Aksesibilitas (Keyboard Navigation) */
.kuli-tab:focus-visible {
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px var(--primary);
}

/* =========================================
   KONTEN AREA
   ========================================= */
.kuli-content {
    min-width: 0;
    /* Animasi masuk saat pindah tab */
    animation: slideUpFade 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes slideUpFade {
    0% {
        opacity: 0;
        transform: translateY(10px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================
   RESPONSIVE (Mobile)
   ========================================= */
@media (max-width: 640px) {
    .kuli-page {
        gap: 16px;
    }
    
    .kuli-tabs {
        border-radius: 12px;
        padding: 4px;
    }
    
    .kuli-tab {
        padding: 10px 16px;
        font-size: 0.85rem;
    }
    
    .kuli-tab::after {
        left: 16px;
        right: 16px;
    }
}
</style>