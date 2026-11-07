<template>
    <div class="kuli-page">
        <!-- Header + navigasi -->
        <header class="kuli-header">
            <div class="kuli-heading">
                <h1 class="kuli-title">Kuli</h1>
                <p class="kuli-desc">{{ activeTab.desc }}</p>
            </div>

            <nav ref="navEl" class="kuli-tabs" aria-label="Sub menu Kuli">
                <span
                    class="kuli-indicator"
                    :class="{ ready }"
                    :style="indicatorStyle"
                    aria-hidden="true"
                ></span>

                <router-link
                    v-for="tab in tabs"
                    :key="tab.to"
                    :to="tab.to"
                    class="kuli-tab"
                    active-class="active"
                >
                    <svg
                        class="kuli-tab-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path v-for="d in tab.icon" :key="d" :d="d" />
                    </svg>
                    <span>{{ tab.label }}</span>
                </router-link>
            </nav>
        </header>

        <!-- Area konten -->
        <main class="kuli-content">
            <router-view v-slot="{ Component, route: viewRoute }">
                <!-- keep-alive: halaman yang sudah dibuka tidak dibuat ulang,
                     jadi langsung tampil tanpa blank saat pindah tab -->
                <keep-alive>
                    <component :is="Component" :key="viewRoute.path" />
                </keep-alive>
            </router-view>
        </main>
    </div>
</template>

<script setup>
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from "vue";
import { useRoute } from "vue-router";

const tabs = [
    {
        label: "Gaji Kuli",
        to: "/kuli/gaji",
        desc: "Hitung dan catat gaji kuli.",
        icon: [
            "M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1",
            "M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4",
        ],
    },
    {
        label: "Laporan",
        to: "/kuli/laporan",
        desc: "Lihat rekap pembayaran per periode.",
        icon: ["M3 3v16a2 2 0 0 0 2 2h16", "M18 17V9", "M13 17V5", "M8 17v-3"],
    },
    {
        label: "Rincian",
        to: "/kuli/rincian",
        desc: "Periksa detail pekerjaan dan pembayaran tiap kuli.",
        icon: [
            "M8 6h13",
            "M8 12h13",
            "M8 18h13",
            "M3 6h.01",
            "M3 12h.01",
            "M3 18h.01",
        ],
    },
    {
        label: "Uang Makan",
        to: "/kuli/uang-makan",
        desc: "Atur dan catat uang makan kuli.",
        icon: [
            "M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2",
            "M7 2v20",
            "M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7",
        ],
    },
];

const route = useRoute();
const navEl = ref(null);
const ready = ref(false);
const indicator = ref({ left: 0, width: 0, visible: false });

// Tab aktif berdasarkan URL (termasuk child route)
const activeTab = computed(
    () => tabs.find((t) => route.path.startsWith(t.to)) ?? tabs[0],
);

const indicatorStyle = computed(() => ({
    width: `${indicator.value.width}px`,
    transform: `translateX(${indicator.value.left}px)`,
    opacity: indicator.value.visible ? 1 : 0,
}));

function updateIndicator() {
    const el = navEl.value?.querySelector(".kuli-tab.active");
    if (!el) {
        indicator.value.visible = false;
        return;
    }
    indicator.value = {
        left: el.offsetLeft,
        width: el.offsetWidth,
        visible: true,
    };
    // Scroll tab aktif ke tengah pada layar kecil
    el.scrollIntoView?.({ inline: "center", block: "nearest" });
}

watch(
    () => route.path,
    () => nextTick(updateIndicator),
);

onMounted(async () => {
    await nextTick();
    updateIndicator();
    // Aktifkan animasi geser setelah posisi awal terpasang
    requestAnimationFrame(() => (ready.value = true));
    window.addEventListener("resize", updateIndicator);
    document.fonts?.ready.then(updateIndicator);
});

onBeforeUnmount(() => {
    window.removeEventListener("resize", updateIndicator);
});
</script>

<style scoped>
.kuli-page {
    --primary: #2563eb;
    --primary-soft: #eff6ff;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --bg-surface: #ffffff;
    --bg-track: #f1f5f9;
    --border-light: #e2e8f0;

    display: flex;
    flex-direction: column;
    gap: 20px;
    padding-left: 27px;
    font-family:
        "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;

    /* Mengikuti tinggi area yang tersedia */
    height: 100%;
    min-height: 0;
    box-sizing: border-box;
    overflow: hidden;
}

/* =========================================
   HEADER
   ========================================= */
.kuli-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px 24px;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
}

.kuli-heading {
    min-width: 0;
}

.kuli-title {
    margin: 0;
    font-size: 1.625rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.2;
    color: var(--text-main);
}

.kuli-desc {
    margin: 4px 0 0;
    font-size: 0.9rem;
    line-height: 1.5;
    color: var(--text-muted);
}

/* =========================================
   TAB BAR (segmented)
   ========================================= */
.kuli-tabs {
    position: relative;
    display: flex;
    align-items: center;
    gap: 2px;
    padding: 4px;
    background: var(--bg-track);
    border: 1px solid var(--border-light);
    border-radius: 14px;
    max-width: 100%;

    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.kuli-tabs::-webkit-scrollbar {
    display: none;
}

/* Indikator yang bergeser ke tab aktif */
.kuli-indicator {
    position: absolute;
    top: 4px;
    bottom: 4px;
    left: 0;
    background: var(--primary);
    border-radius: 10px;
    box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.45);
    pointer-events: none;
}

.kuli-indicator.ready {
    transition:
        transform 0.35s cubic-bezier(0.32, 0.72, 0, 1),
        width 0.35s cubic-bezier(0.32, 0.72, 0, 1),
        opacity 0.2s ease;
}

/* =========================================
   TAB ITEMS
   ========================================= */
.kuli-tab {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    font-size: 0.925rem;
    font-weight: 600;
    color: var(--text-muted);
    text-decoration: none;
    white-space: nowrap;
    border-radius: 10px;
    transition: color 0.2s ease;
    outline: none;
}

.kuli-tab-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

.kuli-tab:hover {
    color: var(--text-main);
}

.kuli-tab.active,
.kuli-tab.active:hover {
    color: #ffffff;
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
}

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

/* =========================================
   RESPONSIVE
   ========================================= */
@media (max-width: 640px) {
    .kuli-page {
        gap: 16px;
    }

    .kuli-title {
        font-size: 1.375rem;
    }

    .kuli-header {
        align-items: stretch;
    }

    .kuli-tabs {
        width: 100%;
        border-radius: 12px;
    }

    .kuli-tab {
        padding: 9px 14px;
        font-size: 0.85rem;
    }

    .kuli-tab-icon {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .kuli-indicator.ready,
    .kuli-tab {
        transition: none;
    }
}
</style>
