<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from "vue";
import axios from "axios";

const NAMA_BULAN = [
    "Januari",
    "Februari",
    "Maret",
    "April",
    "Mei",
    "Juni",
    "Juli",
    "Agustus",
    "September",
    "Oktober",
    "November",
    "Desember",
];

// ===== Data mentah dari server =====
const armadas = ref([]);
const perjalanan = ref([]);
const servis = ref([]);
const siap = ref(false);
const memuat = ref(false);
const galat = ref("");

// Jika ada permintaan muat ulang saat data sedang dimuat (misal armada baru saja dihapus),
// jangan dibuang: catat dulu, lalu muat ulang begitu pemuatan yang berjalan selesai.
let perluMuatUlang = false;

const muatData = async () => {
    if (memuat.value) {
        perluMuatUlang = true;
        return;
    }
    memuat.value = true;
    try {
        const [a, h, s] = await Promise.all([
            axios.get("/api/armadas"),
            axios.get("/api/history-mobil"),
            axios.get("/api/rekap-servis"),
        ]);
        armadas.value = a.data || [];
        perjalanan.value = h.data || [];
        servis.value = s.data || [];
        galat.value = "";
        siap.value = true;
    } catch (e) {
        console.error("Gagal memuat dashboard:", e);
        galat.value = "Gagal memuat data dari server.";
    } finally {
        memuat.value = false;
        if (perluMuatUlang) {
            perluMuatUlang = false;
            muatData();
        }
    }
};

// ===== Pembantu =====
// Pencocokan plat sama persis dengan halaman Laporan Armada (abaikan spasi di tepi & huruf besar/kecil)
const kunciPlat = (v) => (v || "").toString().trim().toLowerCase();
const num = (v) => Number(v) || 0;
const kunciBulan = (t) => (t || "").toString().slice(0, 7);
const tglPendek = (t) => {
    const p = (t || "").toString().slice(0, 10).split("-");
    return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : t || "-";
};

const formatRupiah = (angka) => {
    if (!angka) return "Rp 0";
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    })
        .format(angka)
        .replace(/Rp\s*/, "Rp ");
};
const formatAngka = (v) => num(v).toLocaleString("id-ID");
const formatTon = (kg) =>
    (num(kg) / 1000).toLocaleString("id-ID", { maximumFractionDigits: 1 });

// ===== Rumus keuangan (SAMA dengan halaman Laporan Armada) =====
// Pendapatan satu perjalanan = ongkos mobil - uang jalan (sama dengan History Mobil)
const pendapatanTrip = (i) => num(i.ongkos) - num(i.uang_jalan);
// Biaya satu servis = total dari server, atau harga barang + tarif jasa jika total kosong (sama dengan Rekap Servis)
const totalServis = (s) =>
    num(s.total) || num(s.harga_barang) + num(s.tarif_jasa);

// ===== Hanya data milik armada yang MASIH TERDAFTAR =====
// Riwayat perjalanan & servis dari armada yang sudah dihapus tidak ikut dihitung,
// sehingga kartu statistik, grafik, tabel, dan daftar periode selalu sinkron.
const platAktif = computed(
    () => new Set(armadas.value.map((a) => kunciPlat(a.plat_nomor))),
);
const milikArmadaAktif = (item) =>
    !!item.nopol && platAktif.value.has(kunciPlat(item.nopol));
const perjalananAktif = computed(() =>
    perjalanan.value.filter(milikArmadaAktif),
);
const servisAktif = computed(() => servis.value.filter(milikArmadaAktif));

// ===== Periode (default: bulan terbaru yang punya data) =====
const periode = ref(null);

const daftarPeriode = computed(() => {
    const s = new Set();
    perjalananAktif.value.forEach((h) => {
        const k = kunciBulan(h.tanggal);
        if (k.length === 7) s.add(k);
    });
    servisAktif.value.forEach((h) => {
        const k = kunciBulan(h.tanggal);
        if (k.length === 7) s.add(k);
    });
    return [...s]
        .sort()
        .reverse()
        .map((k) => {
            const [y, m] = k.split("-");
            return { key: k, label: `${NAMA_BULAN[parseInt(m, 10) - 1]} ${y}` };
        });
});

watch(
    daftarPeriode,
    (list) => {
        if (periode.value === null) {
            periode.value = list.length ? list[0].key : "semua";
        } else if (
            periode.value !== "semua" &&
            !list.some((p) => p.key === periode.value)
        ) {
            // Bulan yang dipilih sudah tidak punya data (misal armadanya dihapus): kembali ke semua waktu
            periode.value = "semua";
        }
    },
    { immediate: true },
);

const labelPeriode = computed(() => {
    if (!periode.value || periode.value === "semua") return "seluruh waktu";
    return (
        daftarPeriode.value.find((p) => p.key === periode.value)?.label ||
        periode.value
    );
});

const lolos = (item) =>
    !periode.value ||
    periode.value === "semua" ||
    kunciBulan(item.tanggal) === periode.value;
const tripPeriode = computed(() => perjalananAktif.value.filter(lolos));
const servisPeriode = computed(() => servisAktif.value.filter(lolos));

// ===== Kartu statistik =====
const total = computed(() => {
    const t = tripPeriode.value;
    const s = servisPeriode.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);

    const ongkos = jumlah(t, (i) => num(i.ongkos));
    const uj = jumlah(t, (i) => num(i.uang_jalan));
    const biayaServis = jumlah(s, totalServis);
    return {
        trip: t.length,
        uj,
        ongkos,
        tonase: jumlah(t, (i) => num(i.tonase)),
        servis: biayaServis,
        bersih: ongkos - uj - biayaServis,
    };
});

// ===== Rekap per armada (dipakai grafik dan tabel) =====
const rekap = computed(() => {
    const baris = {};
    armadas.value.forEach((a) => {
        baris[kunciPlat(a.plat_nomor)] = {
            plat: a.plat_nomor,
            armada: a.nama_armada,
            sopir: a.nama_sopir || "-",
            trip: 0,
            tonase: 0,
            uj: 0,
            ongkos: 0,
            pend: 0,
            servis: 0,
        };
    });
    tripPeriode.value.forEach((h) => {
        const r = baris[kunciPlat(h.nopol)];
        if (!r) return;
        r.trip += 1;
        r.tonase += num(h.tonase);
        r.uj += num(h.uang_jalan);
        r.ongkos += num(h.ongkos);
        r.pend += pendapatanTrip(h);
    });
    servisPeriode.value.forEach((s) => {
        const r = baris[kunciPlat(s.nopol)];
        if (r) r.servis += totalServis(s);
    });
    return Object.values(baris).map((r) => ({
        ...r,
        bersih: r.pend - r.servis,
    }));
});

// Urutan tabel: pendapatan bersih tertinggi di atas
const tableData = computed(() =>
    [...rekap.value].sort((a, b) => b.bersih - a.bersih),
);

// ===== Grafik =====
const chartData = computed(() =>
    rekap.value.map((r) => ({
        name: r.armada,
        driver: r.sopir,
        uj: r.uj,
        ongkos: r.ongkos,
    })),
);

// Skala sumbu Y mengikuti nilai terbesar (9 label, 8 interval)
const yMax = computed(() => {
    const max = Math.max(
        ...chartData.value.map((c) => Math.max(c.uj, c.ongkos)),
        0,
    );
    const langkah = [
        50e3, 100e3, 200e3, 250e3, 500e3, 1e6, 2e6, 2.5e6, 5e6, 10e6, 20e6,
        25e6, 50e6, 100e6, 250e6, 500e6, 1e9,
    ];
    const step = langkah.find((s) => s * 8 >= max) || Math.ceil(max / 8);
    return step * 8;
});
const labelRp = (v) => {
    if (v === 0) return "Rp 0";
    if (v >= 1e6)
        return `Rp ${parseFloat((v / 1e6).toFixed(2)).toLocaleString("id-ID")} Jt`;
    return `Rp ${parseFloat((v / 1e3).toFixed(0)).toLocaleString("id-ID")} rb`;
};
const yAxisLabels = computed(() =>
    Array.from({ length: 9 }, (_, i) =>
        labelRp(yMax.value - (yMax.value / 8) * i),
    ),
);
const tinggi = (v) => (yMax.value > 0 ? (v / yMax.value) * 100 : 0) + "%";

// ===== Pembagian keuangan (dua kartu di bawah grafik) =====
const labelJudul = computed(() => {
    const t = labelPeriode.value;
    return t.charAt(0).toUpperCase() + t.slice(1);
});

// Pendapatan bersih per armada, panjang batang relatif terhadap nilai terbesar
const rekapBar = computed(() => {
    const maks = Math.max(...tableData.value.map((r) => Math.abs(r.bersih)), 0);
    return tableData.value.map((r) => ({
        ...r,
        persen:
            maks > 0 && r.bersih !== 0
                ? Math.max(3, Math.round((Math.abs(r.bersih) / maks) * 100))
                : 0,
    }));
});

// Ongkos mobil terbagi menjadi uang jalan, biaya servis, dan sisanya pendapatan bersih
const komposisi = computed(() => {
    const t = total.value;
    const bersih = Math.max(0, t.bersih);
    const jumlah = t.uj + t.servis + bersih;
    if (!jumlah) return { ada: false, seg: [], lebih: false };
    const buat = (nama, nilai, warna) => ({
        nama,
        nilai,
        warna,
        persen: (nilai / jumlah) * 100,
    });
    return {
        ada: true,
        lebih: t.bersih < 0,
        seg: [
            buat(
                "Uang jalan",
                t.uj,
                "bg-[linear-gradient(90deg,#d97706,#fbbf24)]",
            ),
            buat(
                "Biaya servis",
                t.servis,
                "bg-[linear-gradient(90deg,#e11d48,#fb7185)]",
            ),
            buat(
                "Pendapatan bersih",
                bersih,
                "bg-[linear-gradient(90deg,#15803d,#4ade80)]",
            ),
        ],
    };
});

// ===== Badge peringkat (gradasi) =====
const getRankBadgeClass = (index) => {
    if (index === 0)
        return "bg-[linear-gradient(135deg,#fef9c3,#fde047)] text-[#a16207] border-yellow-400 hover:brightness-95"; // emas
    if (index === 1)
        return "bg-[linear-gradient(135deg,#f1f5f9,#cbd5e1)] text-slate-600 border-slate-400 hover:brightness-95"; // perak
    if (index === 2)
        return "bg-[linear-gradient(135deg,#fde2c8,#e9a972)] text-[#7c2d12] border-[#b45309] hover:brightness-95"; // perunggu
    if (index === tableData.value.length - 1)
        return "bg-[linear-gradient(135deg,#fee2e2,#fecaca)] text-red-600 border-red-300 hover:brightness-95";
    return "bg-[linear-gradient(135deg,#ffedd5,#fed7aa)] text-[#d97706] border-orange-300 hover:brightness-95";
};

// ===== Klik rank: buka rincian armada itu di bawah barisnya =====
const barisTerbuka = ref(null);
const handleRankClick = (row) => {
    barisTerbuka.value = barisTerbuka.value === row.plat ? null : row.plat;
};
const tripTerakhir = (plat) =>
    tripPeriode.value
        .filter((h) => kunciPlat(h.nopol) === kunciPlat(plat))
        .sort(
            (a, b) =>
                (b.tanggal || "")
                    .toString()
                    .localeCompare((a.tanggal || "").toString()) ||
                num(b.id) - num(a.id),
        )
        .slice(0, 5);

// ===== Tooltip grafik =====
const tooltip = ref({
    show: false,
    x: 0,
    y: 0,
    title: "",
    subtitle: "",
    label: "",
    value: "",
    color: "",
});
const showTooltip = (event, item, label, value, color) => {
    tooltip.value = {
        show: true,
        x: event.clientX,
        y: event.clientY,
        title: item.name,
        subtitle: item.driver,
        label,
        value: formatRupiah(value),
        color,
    };
};
const moveTooltip = (event) => {
    tooltip.value.x = event.clientX;
    tooltip.value.y = event.clientY;
};
const hideTooltip = () => {
    tooltip.value.show = false;
};

// ===== Pembaruan otomatis =====
let timer = null;
const saatTabAktif = () => {
    if (document.visibilityState === "visible") muatData();
};
onMounted(() => {
    muatData();
    window.addEventListener("dataUpdated", muatData);
    window.addEventListener("armadaUpdated", muatData);
    window.addEventListener("armada-updated", muatData);
    document.addEventListener("visibilitychange", saatTabAktif);
    timer = setInterval(() => {
        if (document.visibilityState === "visible") muatData();
    }, 30000);
});
onUnmounted(() => {
    window.removeEventListener("dataUpdated", muatData);
    window.removeEventListener("armadaUpdated", muatData);
    window.removeEventListener("armada-updated", muatData);
    document.removeEventListener("visibilitychange", saatTabAktif);
    clearInterval(timer);
});
</script>

<template>
    <div
        class="font-jakarta min-h-screen bg-[linear-gradient(180deg,#e0edff,#d4e6ff)] p-6 pb-20"
    >
        <!-- 1. HEADER BANNER -->
        <div
            class="bg-[linear-gradient(135deg,#1e3a8a,#1d4ed8_55%,#3b82f6)] rounded-2xl p-6 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center text-white shadow-lg"
        >
            <div class="space-y-3">
                <span
                    class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full"
                >
                    Desa Sidomulyo | BK 9, Belitang Ogan Komering Ulu Timur,
                    Sumatra Selatan
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide">
                    Ringkasan Operasional CV Ageng Rejeki
                </h1>
                <p class="text-blue-100 text-sm md:text-base">
                    Disiplin Hari Ini Adalah Keberhasilan di Masa Depan. Lakukan
                    yang Terbaik, Meski Tak Ada yang Melihat.
                </p>
            </div>
            <div class="mt-4 md:mt-0 bg-white/15 rounded-xl p-3 min-w-[210px]">
                <label
                    for="dash-periode"
                    class="block text-[11px] font-bold text-blue-100 mb-1"
                    >Periode Data</label
                >
                <select
                    id="dash-periode"
                    v-model="periode"
                    class="w-full bg-white text-[#1e3a8a] font-bold text-sm rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer"
                >
                    <option value="semua">Semua Waktu</option>
                    <option
                        v-for="p in daftarPeriode"
                        :key="p.key"
                        :value="p.key"
                    >
                        {{ p.label }}
                    </option>
                </select>
            </div>
        </div>

        <p
            v-if="galat"
            class="mt-4 text-sm font-semibold text-red-600 bg-red-50 border border-red-200 rounded-xl px-4 py-2"
        >
            {{ galat }}
        </p>

        <!-- 2. KARTU STATISTIK (gradasi) -->
        <!-- KUNCI: Tambahkan group hover efek pada pembungkus kartu -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-6">
            <!-- Perjalanan -->
            <!-- class ditambahkan: group hover:-translate-y-1 transition-transform duration-300 cursor-pointer -->
            <div
                class="bg-[linear-gradient(135deg,#6d28d9,#a78bfa)] p-5 rounded-2xl shadow-lg shadow-purple-500/30 flex flex-col justify-between group hover:-translate-y-3 transition-transform duration-300 cursor-pointer"
            >
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-white/90 truncate mr-2">
                        PERJALANAN
                    </h3>
                    <!-- KUNCI: Efek animasi saat kotak di-hover -->
                    <div
                        class="bg-white/20 p-1.5 rounded-lg text-white transition-transform duration-300 group-hover:scale-110 group-hover:rotate-12"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
                            />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-extrabold text-white">
                    {{ total.trip }} Ritase
                </h2>
                <p class="text-[11px] font-semibold text-white/90 mt-2">
                    Seluruh Pemberangkatan, {{ labelPeriode }}
                </p>
            </div>

            <!-- Uang jalan -->
            <div
                class="bg-[linear-gradient(135deg,#15803d,#4ade80)] p-5 rounded-2xl shadow-lg shadow-green-500/30 flex flex-col justify-between group hover:-translate-y-3 transition-transform duration-300 cursor-pointer"
            >
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-white/90 truncate mr-2">
                        UANG JALAN
                    </h3>
                    <div
                        class="bg-white/20 p-1.5 rounded-lg text-white transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-12"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-extrabold text-white">
                    {{ formatRupiah(total.uj) }}
                </h2>
                <p class="text-[11px] font-semibold text-white/90 mt-2">
                    Total Uang Jalan
                </p>
            </div>

            <!-- Ongkos mobil -->
            <div
                class="bg-[linear-gradient(135deg,#b45309,#fbbf24)] p-5 rounded-2xl shadow-lg shadow-amber-500/30 flex flex-col justify-between group hover:-translate-y-3 transition-transform duration-300 cursor-pointer"
            >
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-white/90 truncate mr-2">
                        ONGKOS MOBIL
                    </h3>
                    <div
                        class="bg-white/20 p-1.5 rounded-lg text-white transition-transform duration-300 group-hover:scale-110 group-hover:rotate-12"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                            />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-extrabold text-white">
                    {{ formatRupiah(total.ongkos) }}
                </h2>
                <p class="text-[11px] font-semibold text-white/90 mt-2">
                    Total Ongkos Mobil
                </p>
            </div>

            <!-- Pendapatan bersih -->
            <div
                class="p-5 rounded-2xl shadow-lg flex flex-col justify-between group hover:-translate-y-3 transition-transform duration-300 cursor-pointer"
                :class="
                    total.bersih < 0
                        ? 'bg-[linear-gradient(135deg,#9f1239,#fb7185)] shadow-rose-500/30'
                        : 'bg-[linear-gradient(135deg,#1e3a8a,#3b82f6)] shadow-blue-500/30'
                "
            >
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-white/90 truncate mr-2">
                        PENDAPATAN
                    </h3>
                    <div
                        class="bg-white/20 p-1.5 rounded-lg text-white transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-12"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                            />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-extrabold text-white">
                    {{ formatRupiah(total.bersih) }}
                </h2>
                <p class="text-[11px] font-semibold text-white/90 mt-2">
                    Setelah Uang Jalan dan Servis
                </p>
            </div>

            <!-- Tonase -->
            <div
                class="bg-[linear-gradient(135deg,#0369a1,#38bdf8)] p-5 rounded-2xl shadow-lg shadow-sky-500/30 flex flex-col justify-between group hover:-translate-y-3 transition-transform duration-300 cursor-pointer"
            >
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-white/90 truncate mr-2">
                        TOTAL TONASE
                    </h3>
                    <div
                        class="bg-white/20 p-1.5 rounded-lg text-white transition-transform duration-300 group-hover:scale-110 group-hover:rotate-12"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"
                            />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-extrabold text-white">
                    {{ formatTon(total.tonase) }} Ton
                </h2>
                <p class="text-[11px] font-semibold text-white/90 mt-2">
                    {{ formatAngka(total.tonase) }} Kg Muatan Terangkut
                </p>
            </div>
        </div>

        <!-- 3. GRAFIK -->
        <div class="mt-6">
            <div
                class="w-full bg-[linear-gradient(180deg,#f5f9ff,#e6f0ff)] p-6 rounded-2xl shadow-sm border-2 border-blue-300 flex flex-col"
            >
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-gray-800">
                        Perbandingan Keuangan Per Armada
                    </h2>
                    <p class="text-sm text-gray-500">
                        Berdasarkan data operasional armada dan sopir tetap,
                        {{ labelPeriode }}
                    </p>
                </div>

                <div
                    class="flex items-center space-x-6 mb-8 text-xs font-bold text-gray-600 justify-center"
                >
                    <div class="flex items-center">
                        <div
                            class="w-10 h-3 bg-[linear-gradient(90deg,#1d4ed8,#60a5fa)] rounded mr-2"
                        ></div>
                        Uang Jalan (Rp)
                    </div>
                    <div class="flex items-center">
                        <div
                            class="w-10 h-3 bg-[linear-gradient(90deg,#d97706,#fbbf24)] rounded mr-2"
                        ></div>
                        Ongkos Mobil (Rp)
                    </div>
                </div>

                <p
                    v-if="siap && chartData.length === 0"
                    class="text-center text-sm text-gray-400 py-16"
                >
                    Belum ada armada terdaftar.
                </p>

                <div
                    v-else
                    class="relative h-[300px] w-full flex pl-[60px] pb-[80px]"
                >
                    <!-- Label sumbu Y -->
                    <div
                        class="absolute left-0 top-0 bottom-[80px] flex flex-col justify-between text-[11px] font-medium text-gray-400 text-right w-[56px] pr-2"
                    >
                        <span
                            v-for="(label, i) in yAxisLabels"
                            :key="i"
                            class="-translate-y-1/2"
                            >{{ label }}</span
                        >
                    </div>

                    <!-- Garis grid -->
                    <div
                        class="absolute left-[60px] right-0 top-0 bottom-[80px] flex flex-col justify-between z-0 pointer-events-none"
                    >
                        <div
                            v-for="i in 9"
                            :key="i"
                            class="border-t border-gray-200 w-full"
                            :class="{ 'opacity-0': i === 9 }"
                        ></div>
                    </div>
                    <div
                        class="absolute left-[60px] right-0 top-0 bottom-[80px] border-l border-b border-gray-400 z-0 pointer-events-none"
                    ></div>

                    <!-- Batang (gradasi vertikal: terang di atas, tua di bawah) -->
                    <div
                        class="w-full h-full flex items-end justify-around relative z-10 px-2"
                    >
                        <div
                            v-for="(item, index) in chartData"
                            :key="index"
                            class="flex items-end h-full space-x-2 relative w-full justify-center group"
                        >
                            <div
                                class="w-6 md:w-10 bg-[linear-gradient(180deg,#60a5fa,#1d4ed8)] rounded-t-md cursor-pointer hover:brightness-90 transition"
                                :style="{ height: tinggi(item.uj) }"
                                @mouseenter="
                                    showTooltip(
                                        $event,
                                        item,
                                        'Uang Jalan (Rp)',
                                        item.uj,
                                        '#2563eb',
                                    )
                                "
                                @mousemove="moveTooltip"
                                @mouseleave="hideTooltip"
                            ></div>

                            <div
                                class="w-6 md:w-10 bg-[linear-gradient(180deg,#fbbf24,#d97706)] rounded-t-md cursor-pointer hover:brightness-90 transition"
                                :style="{ height: tinggi(item.ongkos) }"
                                @mouseenter="
                                    showTooltip(
                                        $event,
                                        item,
                                        'Ongkos Mobil (Rp)',
                                        item.ongkos,
                                        '#f59e0b',
                                    )
                                "
                                @mousemove="moveTooltip"
                                @mouseleave="hideTooltip"
                            ></div>

                            <div
                                class="absolute -bottom-8 left-1/2 -translate-x-1/2 rotate-[-25deg] origin-top-left text-[11px] text-gray-500 font-medium whitespace-nowrap pt-1"
                            >
                                {{ item.name }} ({{
                                    (item.driver || "").split(" ")[0]
                                }})
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3b. PEMBAGIAN KEUANGAN -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Pendapatan bersih per armada -->
            <div
                class="bg-[linear-gradient(180deg,#f5f9ff,#e6f0ff)] p-6 rounded-2xl shadow-sm border-2 border-blue-300"
            >
                <h2
                    class="text-base font-bold text-[#1e3a8a] pl-3 border-l-[3px] border-[#2563eb]"
                >
                    Pendapatan bersih per armada
                </h2>
                <p class="text-xs text-gray-500 mt-1.5 mb-5 ml-[15px]">
                    {{ labelJudul }}
                </p>

                <div v-if="rekapBar.length" class="space-y-4">
                    <div v-for="r in rekapBar" :key="r.plat">
                        <div class="flex justify-between gap-3 text-sm mb-1.5">
                            <span class="font-bold text-gray-800"
                                >{{ r.armada }}
                                <small class="text-gray-400 font-medium text-xs"
                                    >· {{ r.trip }} ritase</small
                                ></span
                            >
                            <span
                                class="font-bold whitespace-nowrap tabular-nums"
                                :class="
                                    r.bersih < 0
                                        ? 'text-[#be123c]'
                                        : 'text-[#1d4ed8]'
                                "
                                >{{ formatRupiah(r.bersih) }}</span
                            >
                        </div>
                        <div
                            class="h-[9px] bg-[#dbeafe] rounded-full overflow-hidden"
                        >
                            <div
                                class="h-full rounded-full transition-all duration-300"
                                :class="
                                    r.bersih < 0
                                        ? 'bg-[linear-gradient(90deg,#e11d48,#fb7185)]'
                                        : 'bg-[linear-gradient(90deg,#1d4ed8,#60a5fa)]'
                                "
                                :style="{ width: r.persen + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-400">
                    Belum ada armada terdaftar.
                </p>
            </div>

            <!-- Ke mana ongkos mobil terpakai -->
            <div
                class="bg-[linear-gradient(180deg,#f5f9ff,#e6f0ff)] p-6 rounded-2xl shadow-sm border-2 border-blue-300"
            >
                <h2
                    class="text-base font-bold text-[#1e3a8a] pl-3 border-l-[3px] border-[#2563eb]"
                >
                    Ke mana ongkos mobil terpakai
                </h2>
                <p class="text-xs text-gray-500 mt-1.5 mb-5 ml-[15px]">
                    {{ labelJudul }}
                </p>

                <template v-if="komposisi.ada">
                    <div
                        class="flex h-4 rounded-full overflow-hidden bg-[#dbeafe]"
                        role="img"
                        aria-label="Pembagian ongkos mobil: uang jalan, biaya servis, pendapatan bersih"
                    >
                        <span
                            v-for="g in komposisi.seg"
                            v-show="g.nilai > 0"
                            :key="g.nama"
                            class="block h-full transition-all duration-300"
                            :class="g.warna"
                            :style="{ width: g.persen + '%' }"
                            :title="g.nama + ': ' + formatRupiah(g.nilai)"
                        ></span>
                    </div>

                    <ul class="mt-4 space-y-2.5">
                        <li
                            v-for="g in komposisi.seg"
                            :key="g.nama"
                            class="flex items-center gap-2.5 text-sm"
                        >
                            <i
                                class="inline-block w-2.5 h-2.5 rounded-[3px] shrink-0"
                                :class="g.warna"
                            ></i>
                            <span
                                class="flex-1 min-w-0 text-gray-600 font-semibold"
                                >{{ g.nama }}</span
                            >
                            <strong class="text-gray-900 tabular-nums">{{
                                formatRupiah(g.nilai)
                            }}</strong>
                        </li>
                    </ul>

                    <p
                        v-if="komposisi.lebih"
                        class="mt-4 text-xs font-semibold text-[#be123c]"
                    >
                        Uang jalan dan servis melebihi ongkos mobil, jadi
                        pendapatan bersih minus.
                    </p>
                </template>
                <p v-else class="text-sm text-gray-400">
                    Belum ada data pada periode ini.
                </p>
            </div>
        </div>

        <!-- 4. TABEL PERFORMA & PERINGKAT -->
        <div
            class="mt-6 bg-[linear-gradient(180deg,#f5f9ff,#e6f0ff)] rounded-2xl shadow-sm border-2 border-blue-300 overflow-hidden"
        >
            <div
                class="p-6 border-b border-blue-100 bg-[linear-gradient(90deg,#d6e6ff,#e8f1ff)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4"
            >
                <div>
                    <h2 class="text-lg font-bold text-[#1e3a8a]">
                        Performa dan Peringkat Seluruh Armada / Sopir
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Ranking dihitung berdasarkan pendapatan bersih (ongkos −
                        uang jalan − biaya servis). Klik nomor rank untuk
                        melihat perjalanan terakhir.
                    </p>
                </div>
                <div
                    class="bg-[linear-gradient(135deg,#2563eb,#1d4ed8)] text-white px-3 py-1.5 rounded-full text-xs font-bold flex items-center shadow-sm"
                >
                    <svg
                        class="w-4 h-4 mr-1.5 text-white"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    CV. Ageng Rejeki
                </div>
            </div>

            <!-- Tabel ukuran tetap: selalu pas selebar kartu, tanpa scroll horizontal -->
            <div class="tabel-tetap">
                <table class="w-full table-fixed text-center border-collapse">
                    <colgroup>
                        <col style="width: 7%" />
                        <col style="width: 16%" />
                        <col style="width: 10%" />
                        <col style="width: 10%" />
                        <col style="width: 10%" />
                        <col style="width: 12%" />
                        <col style="width: 13%" />
                        <col style="width: 11%" />
                        <col style="width: 11%" />
                    </colgroup>
                    <thead>
                        <tr
                            class="bg-[linear-gradient(180deg,#eaf2ff,#cfe0ff)] border-b border-blue-200 text-[10px] xl:text-[11px] text-[#1e3a8a] uppercase tracking-wider font-bold"
                        >
                            <th class="py-4 px-2">Rank</th>
                            <th class="py-4 px-2 text-center">Armada</th>
                            <th class="py-4 px-2 text-center">Sopir</th>
                            <th class="py-4 px-2 text-center">Jumlah Ritase</th>
                            <th class="py-4 px-2 text-center">Total Tonase</th>
                            <th class="py-4 px-2">Uang Jalan</th>
                            <th class="py-4 px-2">Ongkos Mobil</th>
                            <th class="py-4 px-2">Total Servis</th>
                            <th class="py-4 px-2">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs xl:text-sm">
                        <tr v-if="siap && tableData.length === 0">
                            <td
                                colspan="9"
                                class="py-10 text-center text-gray-400"
                            >
                                Belum ada armada terdaftar.
                            </td>
                        </tr>

                        <template
                            v-for="(row, index) in tableData"
                            :key="row.plat"
                        >
                            <tr
                                class="dashboard-table-row border-b border-blue-50 hover:bg-[linear-gradient(90deg,#d9e8ff,#eaf2ff)]"
                            >
                                <td class="py-4 px-2">
                                    <button
                                        @click="handleRankClick(row)"
                                        :aria-expanded="
                                            barisTerbuka === row.plat
                                        "
                                        :class="[
                                            'px-2.5 py-1 rounded-full text-xs font-bold border inline-flex items-center justify-center gap-1 min-w-[32px] cursor-pointer transition',
                                            getRankBadgeClass(index),
                                        ]"
                                        title="Klik untuk melihat perjalanan terakhir armada ini"
                                    >
                                        <svg
                                            v-if="index < 3"
                                            class="w-3.5 h-3.5"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            fill-opacity="0.3"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"
                                            />
                                            <path
                                                d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"
                                            />
                                            <path d="M4 22h16" />
                                            <path
                                                d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"
                                            />
                                            <path
                                                d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"
                                            />
                                            <path
                                                d="M18 2H6v7a6 6 0 0 0 12 0V2Z"
                                            />
                                        </svg>
                                        {{ index + 1 }}
                                    </button>
                                </td>

                                <td class="py-4 px-2 font-bold text-[#1e3a8a]">
                                    <div
                                        class="flex items-center justify-center min-w-0"
                                    >
                                        <svg
                                            class="w-5 h-5 text-blue-600 mr-2 shrink-0"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"
                                            />
                                            <path
                                                d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"
                                            />
                                        </svg>
                                        <div
                                            class="min-w-0 break-words text-center"
                                        >
                                            {{ row.armada }}
                                            <span
                                                class="block text-[11px] font-semibold text-gray-400"
                                                >{{ row.plat }}</span
                                            >
                                        </div>
                                    </div>
                                </td>

                                <td
                                    class="py-4 px-2 text-center font-medium text-gray-700 break-words"
                                >
                                    {{ row.sopir }}
                                </td>
                                <td
                                    class="py-4 px-2 text-center font-bold text-purple-600"
                                >
                                    {{ row.trip }} Ritase
                                </td>
                                <td
                                    class="py-4 px-2 text-center font-bold text-blue-500"
                                >
                                    {{ formatTon(row.tonase) }} Ton
                                </td>
                                <td
                                    class="py-4 px-2 font-extrabold text-gray-800 break-words"
                                >
                                    {{ formatRupiah(row.uj) }}
                                </td>
                                <td
                                    class="py-4 px-2 font-extrabold text-[#d97706] break-words"
                                >
                                    {{ formatRupiah(row.ongkos) }}
                                </td>
                                <td
                                    class="py-4 px-2 font-extrabold text-red-500 break-words"
                                >
                                    {{ formatRupiah(row.servis) }}
                                </td>
                                <td
                                    class="py-4 px-2 font-extrabold break-words"
                                    :class="
                                        row.bersih < 0
                                            ? 'text-red-600'
                                            : 'text-green-500'
                                    "
                                >
                                    {{ formatRupiah(row.bersih) }}
                                </td>
                            </tr>

                            <!-- Rincian singkat saat rank diklik -->
                            <tr
                                v-if="barisTerbuka === row.plat"
                                class="bg-[linear-gradient(90deg,#e8f1ff,#f8fbff)] border-b border-blue-100"
                            >
                                <td colspan="9" class="px-6 py-4 text-left">
                                    <p
                                        class="text-xs font-bold text-[#1e3a8a] mb-2"
                                    >
                                        Perjalanan terakhir {{ row.armada }} ·
                                        {{ labelPeriode }}
                                    </p>
                                    <p
                                        v-if="
                                            tripTerakhir(row.plat).length === 0
                                        "
                                        class="text-xs text-gray-500"
                                    >
                                        Belum ada perjalanan pada periode ini.
                                    </p>
                                    <ul v-else class="space-y-1.5">
                                        <li
                                            v-for="t in tripTerakhir(row.plat)"
                                            :key="t.id"
                                            class="text-xs text-gray-700 flex flex-wrap items-center gap-x-4 gap-y-1"
                                        >
                                            <span
                                                class="font-semibold text-blue-600 w-20"
                                                >{{
                                                    tglPendek(t.tanggal)
                                                }}</span
                                            >
                                            <span class="font-bold"
                                                >{{ t.asal }} &rarr;
                                                {{ t.tujuan }}</span
                                            >
                                            <span
                                                >{{ t.muatan }},
                                                {{
                                                    formatAngka(t.tonase)
                                                }}
                                                Kg</span
                                            >
                                            <span
                                                class="ml-auto font-bold text-green-600"
                                                >{{
                                                    formatRupiah(
                                                        pendapatanTrip(t),
                                                    )
                                                }}</span
                                            >
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOOLTIP GRAFIK -->
        <div
            v-if="tooltip.show"
            class="fixed z-50 bg-[#2d2d2d] text-white p-3 rounded-md shadow-xl pointer-events-none transform -translate-x-1/2 -translate-y-[120%] text-xs border border-gray-600"
            :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
        >
            <div class="font-bold text-sm mb-0.5">{{ tooltip.title }}</div>
            <div class="text-gray-300 mb-2">({{ tooltip.subtitle }})</div>
            <div class="flex items-center whitespace-nowrap">
                <div
                    class="w-3 h-3 mr-1.5 border border-white"
                    :style="{ backgroundColor: tooltip.color }"
                ></div>
                <span>{{ tooltip.label }}: {{ tooltip.value }}</span>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Font sama dengan halaman Laporan Armada: Plus Jakarta Sans */
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

.font-jakarta {
    font-family:
        "Plus Jakarta Sans",
        "Inter",
        system-ui,
        -apple-system,
        "Segoe UI",
        sans-serif;
}

/* Tombol & dropdown ikut font halaman */
.font-jakarta button,
.font-jakarta select {
    font-family: inherit;
}

/* Pembungkus tabel: tidak ada scroll sama sekali, jadi tidak bisa muncul/hilang scrollbar saat hover */
.tabel-tetap {
    width: 100%;
    overflow: visible;
}

/* Efek timbul: hanya naik + bayangan (tanpa scale) agar ukuran baris tidak berubah */
.dashboard-table-row {
    position: relative;
    transition:
        transform 250ms ease,
        box-shadow 250ms ease,
        background-color 250ms ease;
    will-change: transform;
}

.dashboard-table-row:hover {
    z-index: 1;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.28);
}

@media (prefers-reduced-motion: reduce) {
    .dashboard-table-row {
        transition: none;
    }

    .dashboard-table-row:hover {
        transform: none;
    }
}
</style>
