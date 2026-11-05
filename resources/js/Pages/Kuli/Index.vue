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

        <!-- Area Konten -->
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
    { label: "Uang Makan", to: "/kuli/uang-makan" },
];
</script>

<style scoped>
.kuli-page {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --bg-surface: #ffffff;
    --border-light: #e2e8f0;

    display: flex;
    flex-direction: column;
    gap: 24px;
    padding-left: 27px;
    font-family:
        "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;

    /* Menggunakan tinggi area yang tersedia */
    height: 100%;
    min-height: 0;
    box-sizing: border-box;
    overflow: hidden;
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

    box-shadow:
        0 1px 2px rgba(15, 23, 42, 0.03),
        0 4px 12px -2px rgba(15, 23, 42, 0.05);

    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none;
    -ms-overflow-style: none;

    /* Menu tetap di atas area konten */
    position: relative;
    z-index: 2;
    flex-shrink: 0;
    background-color: #ffffff;
}

.kuli-tabs::-webkit-scrollbar {
    display: none;
}

/* =========================================
   TAB ITEMS
   ========================================= */
.kuli-tab {
    position: relative;
    padding: 12px 24px;
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    white-space: nowrap;
    border-radius: 10px;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
}

.kuli-tab:hover {
    color: var(--text-main);
    background-color: #f8fafc;
}

/* Indikator Garis Bawah */
.kuli-tab::after {
    content: "";
    position: absolute;
    left: 24px;
    right: 24px;
    bottom: 0;
    height: 3px;
    border-radius: 999px 999px 0 0;
    background: var(--primary);
    transform: scaleX(0);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    transform-origin: center;
}

/* Tab Aktif */
.kuli-tab.active {
    color: var(--primary);
    font-weight: 700;
    background-color: #eff6ff;
}

.kuli-tab.active::after {
    transform: scaleX(1);
}

.kuli-tab:focus-visible {
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 4px var(--primary);
}

/* =========================================
   AREA KONTEN
   ========================================= */
.kuli-content {
    flex: 1;
    min-height: 0;
    min-width: 0;

    /* Scroll hanya terjadi di area konten */
    overflow-y: auto;
    overflow-x: hidden;

    /* Mempertahankan animasi */
    animation: slideUpFade 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

/* Scrollbar Konten */
.kuli-content::-webkit-scrollbar {
    width: 6px;
}

.kuli-content::-webkit-scrollbar-track {
    background: transparent;
}

.kuli-content::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.kuli-content::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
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
   RESPONSIVE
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
