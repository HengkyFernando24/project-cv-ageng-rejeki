<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Laporan Armada</h1>
                <p>Rekap perjalanan, biaya, dan pendapatan per armada dan periode.</p>
            </div>
            <div class="header-actions no-print">
                <button class="btn-secondary" @click="exportCsv" :disabled="dataFilter.length === 0">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 21h14"/></svg>
                    Export CSV
                </button>
                <button class="btn-primary" @click="cetak">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 14h10v7H7z"/></svg>
                    Cetak
                </button>
            </div>
        </header>

        <!-- Identitas armada: terisi otomatis dari data armada (nama, plat, sopir) -->
        <section class="identity-card">
            <div class="identity-tile">
                <svg class="ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
            </div>
            <div class="identity-main">
                <h2>{{ armadaSekarang.nama_armada }}</h2>
                <div class="identity-meta">
                    <span class="badge-nopol">{{ armadaSekarang.plat_nomor }}</span>
                    <span class="identity-sopir">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                        Sopir tetap: <strong>{{ armadaSekarang.nama_sopir }}</strong>
                    </span>
                </div>
            </div>
            <div class="identity-period">
                <span class="identity-period-label">Periode laporan</span>
                <strong>{{ labelPeriode }}</strong>
            </div>
        </section>

        <!-- Filter periode -->
        <section class="filter-bar no-print">
            <div class="chips">
                <button v-for="p in daftarPeriode" :key="p.key" class="chip-btn" :class="{ active: periode === p.key }" @click="setPeriode(p.key)">
                    {{ p.label }}
                </button>
            </div>
            <div class="date-range">
                <div class="date-field">
                    <label>Dari</label>
                    <input type="date" v-model="dari" @input="periode = 'kustom'" />
                </div>
                <span class="date-sep">–</span>
                <div class="date-field">
                    <label>Sampai</label>
                    <input type="date" v-model="sampai" @input="periode = 'kustom'" />
                </div>
            </div>
        </section>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Total perjalanan</span>
                <strong class="stat-value">{{ ringkas.trip }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total tonase</span>
                <strong class="stat-value">{{ formatNumber(ringkas.tonase) || 0 }} Kg</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Ongkos mobil</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.ongkos) }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Uang jalan</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.uj) }}</strong>
            </div>
            <div class="stat-card stat-highlight">
                <span class="stat-label">Pendapatan</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.pend) }}</strong>
                <span class="stat-sub">Margin {{ ringkas.margin }}% dari ongkos</span>
            </div>
        </section>

        <!-- Rincian -->
        <section class="breakdown-grid">
            <div class="panel">
                <h3 class="panel-title">Pendapatan per muatan</h3>
                <div v-if="perMuatan.length" class="bar-list">
                    <div v-for="m in perMuatan" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name">{{ m.nama }} <small>· {{ m.trip }} trip</small></span>
                            <span class="bar-val">{{ formatRupiah(m.pend) }}</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill" :style="{ width: m.persen + '%' }"></div></div>
                    </div>
                </div>
                <p v-else class="panel-empty">Belum ada data pada periode ini.</p>
            </div>

            <div class="panel">
                <h3 class="panel-title">Uang jalan per sumber</h3>
                <div v-if="perSumber.length" class="bar-list">
                    <div v-for="m in perSumber" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name">{{ m.nama }} <small>· {{ m.trip }} trip</small></span>
                            <span class="bar-val">{{ formatRupiah(m.uj) }}</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill bar-light" :style="{ width: m.persen + '%' }"></div></div>
                    </div>
                </div>
                <p v-else class="panel-empty">Belum ada data pada periode ini.</p>
            </div>
        </section>

        <!-- Tabel -->
        <div class="main-card">
            <div class="table-wrapper">
                <div class="table-title">
                    Rincian perjalanan {{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Rute</th>
                                <th>Muatan</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos mobil</th>
                                <th class="num">Uang jalan</th>
                                <th>Sumber uang jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataFilter" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.asal }} <span class="arrow">→</span> {{ item.tujuan }}</td>
                                <td><span class="chip">{{ item.muatan }}</span></td>
                                <td class="num">{{ formatNumber(item.tonase) || 0 }} Kg</td>
                                <td class="font-bold num">{{ formatRupiah(item.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.uang_jalan) }}</td>
                                <td class="text-gray">{{ item.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green num">{{ formatRupiah(item.pendapatan) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="dataFilter.length === 0 && siapTampil">
                                <td colspan="10" class="empty-state">Tidak ada perjalanan pada periode ini.</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataFilter.length">
                            <tr>
                                <td colspan="4">Total</td>
                                <td class="num">{{ formatNumber(ringkas.tonase) || 0 }} Kg</td>
                                <td class="num">{{ formatRupiah(ringkas.ongkos) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.uj) }}</td>
                                <td></td>
                                <td class="num">{{ formatRupiah(ringkas.pend) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/></svg>
                <span>Nama armada, sopir, dan plat nomor terhubung otomatis dari data armada. Data perjalanan diambil berdasarkan plat nomor yang sama.</span>
            </div>
        </div>
    </div>
</template>

<!--
    Cache di <script> biasa (level modul) agar tetap hidup saat pindah menu -> halaman langsung tampil.
-->
<script>
let globalArmadas = null;
let globalHistory = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();

// Plat diambil dari URL (?plat=...) -> inilah penghubung armada, sopir, dan data perjalanan
const getNopolFromRoute = () => {
    let nopol = route.params.nopol || route.query.plat || '';
    if (nopol === 'laporan') nopol = route.query.plat || '';
    return nopol ? decodeURIComponent(nopol).trim() : '';
};

const samaPlat = (a, b) => (a || '').toString().trim().toLowerCase() === (b || '').toString().trim().toLowerCase();

const getCachedArmada = (nopol) => {
    if (!globalArmadas) return { nama_armada: '', plat_nomor: nopol, nama_sopir: '' };
    return globalArmadas.find(a => samaPlat(a.plat_nomor, nopol)) || { nama_armada: 'Tidak Ditemukan', plat_nomor: nopol, nama_sopir: '-' };
};
const getCachedHistory = (nopol) => {
    if (!globalHistory) return [];
    return globalHistory.filter(h => h.nopol && samaPlat(h.nopol, nopol));
};

// --- STATE (langsung dari cache, tanpa kedipan) ---
const currentNopol = getNopolFromRoute();
const armadaSekarang = ref(getCachedArmada(currentNopol));
const dataHistory = ref(getCachedHistory(currentNopol));
const siapTampil = ref(!!globalHistory);

const fetchData = async (forceRefresh = false) => {
    const nopolParam = getNopolFromRoute();
    if (!nopolParam) return;
    if (!globalArmadas || !globalHistory || forceRefresh) {
        try {
            const [resArmada, resHistory] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/history-mobil')
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            armadaSekarang.value = getCachedArmada(getNopolFromRoute());
            dataHistory.value = getCachedHistory(getNopolFromRoute());
            siapTampil.value = true;
        } catch (error) {
            console.error('Gagal sinkron data:', error);
        }
    }
};

// Klik armada lain di sidebar -> langsung ganti dari cache
watch(() => [route.params.nopol, route.query.plat], () => {
    const baru = getNopolFromRoute();
    if (globalArmadas) {
        armadaSekarang.value = getCachedArmada(baru);
        dataHistory.value = getCachedHistory(baru);
    }
    fetchData();
});

// Sidebar mengirim kedua nama event ini saat armada ditambah/diubah/dihapus
const handleUpdate = () => fetchData(true);
onMounted(() => {
    fetchData();
    window.addEventListener('armadaUpdated', handleUpdate);
    window.addEventListener('armada-updated', handleUpdate);
});
onUnmounted(() => {
    window.removeEventListener('armadaUpdated', handleUpdate);
    window.removeEventListener('armada-updated', handleUpdate);
});

// ===== Filter periode =====
const daftarPeriode = [
    { key: 'semua', label: 'Semua' },
    { key: 'bulan', label: 'Bulan ini' },
    { key: '3bulan', label: '3 bulan' },
    { key: 'tahun', label: 'Tahun ini' }
];
const periode = ref('semua');
const dari = ref('');
const sampai = ref('');

const iso = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);

const setPeriode = (key) => {
    periode.value = key;
    const n = new Date();
    if (key === 'semua') { dari.value = ''; sampai.value = ''; }
    else if (key === 'bulan') { dari.value = iso(new Date(n.getFullYear(), n.getMonth(), 1)); sampai.value = iso(new Date(n.getFullYear(), n.getMonth() + 1, 0)); }
    else if (key === '3bulan') { dari.value = iso(new Date(n.getFullYear(), n.getMonth() - 2, 1)); sampai.value = iso(new Date(n.getFullYear(), n.getMonth() + 1, 0)); }
    else if (key === 'tahun') { dari.value = iso(new Date(n.getFullYear(), 0, 1)); sampai.value = iso(new Date(n.getFullYear(), 11, 31)); }
};

const dataFilter = computed(() => {
    return [...dataHistory.value]
        .filter(h => {
            const t = (h.tanggal || '').toString().slice(0, 10);
            if (dari.value && t < dari.value) return false;
            if (sampai.value && t > sampai.value) return false;
            return true;
        })
        .sort((a, b) => (a.tanggal || '').toString().localeCompare((b.tanggal || '').toString()));
});

// ===== Formatter =====
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    const split = tgl.toString().slice(0, 10).split('-');
    return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
const formatNumber = (num) => (num == null || num === '') ? '' : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

const labelPeriode = computed(() => {
    if (!dari.value && !sampai.value) return 'Semua waktu';
    return `${dari.value ? formatTanggal(dari.value) : 'Awal'} – ${sampai.value ? formatTanggal(sampai.value) : 'Sekarang'}`;
});

// ===== Ringkasan & rincian =====
const num = (v) => Number(v) || 0;

const ringkas = computed(() => {
    const l = dataFilter.value;
    const sum = (k) => l.reduce((a, i) => a + num(i[k]), 0);
    const ongkos = sum('ongkos');
    const pend = sum('pendapatan');
    return {
        trip: l.length,
        tonase: sum('tonase'),
        ongkos,
        uj: sum('uang_jalan'),
        pend,
        margin: ongkos ? Math.round((pend / ongkos) * 100) : 0
    };
});

const kelompok = (keyFn, valueKey) => {
    const map = {};
    dataFilter.value.forEach(i => {
        const k = keyFn(i) || 'Lainnya';
        map[k] = map[k] || { nama: k, trip: 0, pend: 0, uj: 0 };
        map[k].trip += 1;
        map[k].pend += num(i.pendapatan);
        map[k].uj += num(i.uang_jalan);
    });
    const list = Object.values(map).sort((a, b) => b[valueKey] - a[valueKey]);
    const max = Math.max(...list.map(x => x[valueKey]), 0);
    return list.map(x => ({ ...x, persen: max > 0 ? Math.max(4, Math.round((x[valueKey] / max) * 100)) : 0 }));
};
const perMuatan = computed(() => kelompok(i => i.muatan, 'pend'));
const perSumber = computed(() => kelompok(i => i.sumber_uang_jalan, 'uj'));

// ===== Cetak & Export =====
const cetak = () => window.print();

const exportCsv = () => {
    const esc = (v) => `"${(v ?? '').toString().replace(/"/g, '""')}"`;
    const head = ['No', 'Tanggal', 'Sopir', 'Nopol', 'Asal', 'Tujuan', 'Muatan', 'Tonase (Kg)', 'Ongkos Mobil', 'Uang Jalan', 'Sumber Uang Jalan', 'Pendapatan', 'Keterangan'];
    const rows = dataFilter.value.map((i, idx) => [
        idx + 1, formatTanggal(i.tanggal), i.nama_sopir, i.nopol, i.asal, i.tujuan, i.muatan,
        num(i.tonase), num(i.ongkos), num(i.uang_jalan), i.sumber_uang_jalan, num(i.pendapatan), i.keterangan || ''
    ]);
    const csv = '\ufeff' + [head, ...rows].map(r => r.map(esc).join(',')).join('\r\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const a = document.createElement('a');
    a.href = url;
    a.download = `laporan-${(armadaSekarang.value.plat_nomor || 'armada').replace(/\s+/g, '')}.csv`;
    a.click();
    URL.revokeObjectURL(url);
};
</script>

<!-- Saat dicetak: sembunyikan sidebar -->
<style>
@media print {
    .sidebar { display: none !important; }
}
</style>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.page-container {
    --ink: #0f172a;
    --brand: #2563eb;
    --brand-dark: #1d4ed8;
    --brand-deep: #1e3a8a;
    --brand-soft: #eff6ff;
    --brand-line: #bfdbfe;
    --amber: #b45309;
    --green: #15803d;
    --muted: #64748b;
    --line: #e2e8f0;
    --bg: #f5f8fe;

    padding: 28px 32px 40px;
    background-color: var(--bg);
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--ink);
    width: 100%;
    max-width: calc(100vw - 270px);
    box-sizing: border-box;
    overflow-x: hidden;
}
.ico { width: 16px; height: 16px; flex-shrink: 0; }
.ico-lg { width: 26px; height: 26px; }

/* Header */
.page-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }
.header-actions { display: flex; gap: 10px; }

.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.9rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.btn-primary:hover { background-color: var(--brand-dark); }
.btn-secondary { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; }
.btn-secondary:hover:not(:disabled) { background-color: #f1f5f9; }
.btn-secondary:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-primary:focus-visible, .btn-secondary:focus-visible, .chip-btn:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

/* Identitas armada */
.identity-card {
    display: flex; align-items: center; gap: 18px; flex-wrap: wrap;
    background: var(--brand-dark); color: #fff; border-radius: 14px; padding: 20px 24px; margin-bottom: 16px;
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}
.identity-tile {
    width: 56px; height: 56px; border-radius: 16px; background: #fff; color: var(--brand-dark);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.identity-main { flex: 1; min-width: 220px; }
.identity-main h2 { margin: 0 0 8px; font-size: 1.4rem; font-weight: 800; letter-spacing: -0.02em; }
.identity-meta { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
.identity-card .badge-nopol { background: #fff; color: var(--brand-dark); border: none; padding: 4px 12px; font-size: 0.85rem; letter-spacing: 0.04em; white-space: nowrap; }
.identity-sopir { display: inline-flex; align-items: center; gap: 6px; font-size: 0.88rem; opacity: 0.95; }
.identity-period { display: flex; flex-direction: column; gap: 2px; text-align: right; background: rgba(255, 255, 255, 0.14); border-radius: 12px; padding: 10px 16px; }
.identity-period-label { font-size: 0.75rem; opacity: 0.85; }
.identity-period strong { font-size: 0.95rem; }

/* Filter */
.filter-bar {
    display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;
}
.chips { display: flex; gap: 8px; flex-wrap: wrap; }
.chip-btn {
    border: 1px solid #cbd5e1; background: #fff; color: #334155; border-radius: 999px; padding: 7px 16px;
    font-family: inherit; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.15s ease;
}
.chip-btn:hover { border-color: #93c5fd; background: var(--brand-soft); }
.chip-btn.active { background: var(--brand); border-color: var(--brand); color: #fff; }
.date-range { display: flex; align-items: flex-end; gap: 10px; }
.date-sep { color: var(--muted); padding-bottom: 9px; }
.date-field label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
.date-field input {
    padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit; font-size: 0.88rem; color: var(--ink);
}
.date-field input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

/* Ringkasan */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 16px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--brand); border-radius: 12px;
    padding: 15px 18px; display: flex; flex-direction: column; gap: 5px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; }
.stat-sub { font-size: 0.75rem; color: var(--brand-dark); font-weight: 600; }
.stat-highlight { background: var(--brand-soft); border-color: var(--brand-line); border-left-color: var(--brand-dark); }
.stat-highlight .stat-value { color: var(--brand-dark); }

/* Rincian bar */
.breakdown-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 16px; }
.panel { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 18px 20px; }
.panel-title { margin: 0 0 14px; font-size: 0.9rem; font-weight: 800; color: var(--brand-deep); padding-left: 10px; border-left: 3px solid var(--brand); }
.panel-empty { margin: 0; color: var(--muted); font-size: 0.88rem; }
.bar-list { display: flex; flex-direction: column; gap: 13px; }
.bar-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 6px; font-size: 0.85rem; }
.bar-name { font-weight: 700; }
.bar-name small { color: var(--muted); font-weight: 500; }
.bar-val { font-weight: 700; color: var(--brand-dark); font-variant-numeric: tabular-nums; white-space: nowrap; }
.bar-track { height: 9px; background: var(--brand-soft); border-radius: 999px; overflow: hidden; }
.bar-fill { height: 100%; background: var(--brand); border-radius: 999px; transition: width 0.3s ease; }
.bar-light { background: #60a5fa; }

/* Tabel */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); width: 100%; box-sizing: border-box; overflow: hidden;
}
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; }
.table-responsive { width: 100%; overflow-x: auto; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.history-table { width: 100%; min-width: 1200px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table thead th { background: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700; padding: 13px 18px; border-bottom: 1px solid var(--brand-line); white-space: nowrap; }
.history-table td { padding: 13px 18px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background: #f6f9ff; }
.history-table tfoot td { background: var(--brand-soft); font-weight: 800; color: var(--brand-deep); border-top: 1px solid var(--brand-line); border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.arrow { color: var(--brand); margin: 0 4px; }
.font-bold { font-weight: 700; }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.text-orange { color: var(--amber); }
.text-green { color: var(--green); }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 34px 20px !important; color: var(--muted); font-weight: 500; }

.footer-note {
    background: var(--brand-soft); padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 10px;
    font-size: 0.83rem; color: var(--brand-deep); border: 1px solid var(--brand-line); margin-top: 16px;
}

/* Responsif */
@media (max-width: 1000px) { .breakdown-grid { grid-template-columns: 1fr; } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .identity-period { text-align: left; width: 100%; box-sizing: border-box; }
    .date-range { width: 100%; }
    .date-field { flex: 1; }
    .date-field input { width: 100%; box-sizing: border-box; }
}

/* Cetak */
@media print {
    .no-print { display: none !important; }
    .page-container { max-width: none !important; width: 100% !important; padding: 0 !important; background: #fff !important; }
    .identity-card { box-shadow: none; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .table-title, .history-table thead th, .history-table tfoot td, .bar-fill, .stat-highlight { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .history-table { min-width: 0; }
    .main-card, .panel, .stat-card { box-shadow: none; break-inside: avoid; }
}
</style>