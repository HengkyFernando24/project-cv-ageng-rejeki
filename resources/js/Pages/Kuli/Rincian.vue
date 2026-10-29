<template>
    <div class="rincian-page">
        <!-- Header -->
        <div class="page-header">
            <span class="header-ico">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line></svg>
            </span>
            <div>
                <h3 class="page-title">Rincian Pekerjaan &amp; Upah Kuli</h3>
                <p class="page-subtitle">Pekerjaan kuli dikelompokkan per bulan dan per tanggal, lengkap dengan subtotalnya.</p>
            </div>
        </div>

        <!-- Memuat & kosong -->
        <div v-if="isLoadingData" class="empty-state">
            <svg class="empty-ico spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"></path><path d="M21 4v5h-5"></path></svg>
            <p>Memuat data...</p>
        </div>
        <div v-else-if="rincianPerBulan.length === 0" class="empty-state">
            <svg class="empty-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            <p class="empty-title">Belum ada data pekerjaan.</p>
            <p class="empty-hint">Data akan muncul di sini setelah pekerjaan kuli diinput di tab Gaji Kuli.</p>
        </div>

        <template v-else>
            <!-- Ringkasan keseluruhan -->
            <section class="stats-grid">
                <div class="stat-card sc-bulan">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        </span>
                        <span class="stat-label">Jumlah Bulan</span>
                    </div>
                    <strong class="stat-value">{{ rincianPerBulan.length }} Bulan</strong>
                    <span class="stat-sub">{{ rincianPerBulan[0].label }} s/d {{ rincianPerBulan[rincianPerBulan.length - 1].label }}</span>
                </div>

                <div class="stat-card sc-hari">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
                        </span>
                        <span class="stat-label">Total Hari Kerja</span>
                    </div>
                    <strong class="stat-value">{{ rincianPerBulan.reduce((a, b) => a + b.hari.length, 0) }} Hari</strong>
                    <span class="stat-sub">Dari seluruh bulan</span>
                </div>

                <div class="stat-card sc-tonase">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>
                        </span>
                        <span class="stat-label">Total Tonase</span>
                    </div>
                    <strong class="stat-value">{{ formatRupiah(rincianPerBulan.reduce((a, b) => a + b.totalTonase, 0)) }} Kg</strong>
                    <span class="stat-sub">{{ (rincianPerBulan.reduce((a, b) => a + b.totalTonase, 0) / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) }} ton</span>
                </div>

                <div class="stat-card sc-upah">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                        </span>
                        <span class="stat-label">Total Upah</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(rincianPerBulan.reduce((a, b) => a + b.totalUpah, 0)) }}</strong>
                    <span class="stat-sub">Sebelum dipotong bon</span>
                </div>
            </section>

            <!-- Satu kartu per bulan -->
            <div class="month-list">
                <section v-for="bulan in rincianPerBulan" :key="bulan.key" class="month-card">
                    <!-- Banner bulan -->
                    <div class="month-banner">
                        <div class="month-name">
                            <span class="month-ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            </span>
                            <span>{{ bulan.label }}</span>
                        </div>
                        <div class="month-chips">
                            <span class="mchip">{{ bulan.hari.length }} hari kerja</span>
                            <span class="mchip">{{ bulan.jumlahKuli }} kuli berbeda</span>
                            <span class="mchip">{{ formatRupiah(bulan.totalTonase) }} Kg</span>
                            <span class="mchip mchip-strong">Rp {{ formatRupiah(bulan.totalUpah) }}</span>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="rincian-table">
                            <thead>
                                <tr>
                                    <th class="col-no">No</th>
                                    <th>Nama Kuli</th>
                                    <th>Keterangan</th>
                                    <th class="text-right">Tonase (Kg)</th>
                                    <th class="text-right">Tarif / Kg</th>
                                    <th class="text-right">Total Upah</th>
                                </tr>
                            </thead>

                            <!-- Satu tbody per tanggal -->
                            <tbody v-for="hari in bulan.hari" :key="hari.tanggal" class="day-group">
                                <!-- Judul tanggal + jumlah orang -->
                                <tr class="day-row">
                                    <td colspan="6">
                                        <div class="day-head">
                                            <span class="day-label">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
                                                {{ hari.label }}
                                            </span>
                                            <span class="people-pill">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                                {{ hari.jumlahOrang }} orang bekerja
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="job-row">
                                    <td class="col-no text-muted">{{ i + 1 }}</td>
                                    <td>
                                        <div class="kuli-cell">
                                            <span class="avatar">{{ (job.nama_kuli || '?').charAt(0).toUpperCase() }}</span>
                                            <span class="font-semibold">{{ job.nama_kuli }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ job.keterangan }}</td>
                                    <td class="text-right"><span class="text-sky">{{ formatRupiah(job.tonase) }}</span></td>
                                    <td class="text-right text-muted">Rp {{ formatRupiah(job.tarif) }}</td>
                                    <td class="text-right font-bold text-primary">Rp {{ formatRupiah(job.total) }}</td>
                                </tr>

                                <!-- Subtotal per tanggal -->
                                <tr class="subtotal-row">
                                    <td colspan="3" class="text-right">Subtotal {{ hari.jumlahOrang }} orang</td>
                                    <td class="text-right">{{ formatRupiah(hari.totalTonase) }}</td>
                                    <td></td>
                                    <td class="text-right">Rp {{ formatRupiah(hari.totalUpah) }}</td>
                                </tr>
                            </tbody>

                            <!-- Total bulan -->
                            <tfoot>
                                <tr>
                                    <td colspan="3">Total {{ bulan.label }}</td>
                                    <td class="text-right">{{ formatRupiah(bulan.totalTonase) }}</td>
                                    <td></td>
                                    <td class="text-right total-green">Rp {{ formatRupiah(bulan.totalUpah) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const gajiData = ref({});
const isLoadingData = ref(false);

const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

// Buat Date lokal dari "YYYY-MM-DD" (hindari geser zona waktu)
const toDate = (tgl) => {
    const [y, m, d] = tgl.split('-').map(Number);
    return new Date(y, m - 1, d);
};

const labelBulan = (tgl) =>
    new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(toDate(tgl));

const labelHari = (tgl) =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    }).format(toDate(tgl));

const fetchData = async () => {
    isLoadingData.value = true;
    try {
        const response = await axios.get('/api/gaji-kuli');
        gajiData.value = response.data.data;
    } catch (error) {
        console.error('Gagal mengambil data rincian', error);
        alert('Gagal memuat data rincian.');
    } finally {
        isLoadingData.value = false;
    }
};

// Ratakan data bertingkat menjadi array pekerjaan
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((perKuli) => {
        Object.values(perKuli).forEach((kuli) => {
            Object.values(kuli.daftar_pekerjaan).forEach((job) => {
                flat.push({
                    ...job,
                    nama_kuli: String(job.nama_kuli).trim(),
                    tanggal: formatTanggal(job.tanggal),
                    tonase: Number(job.tonase) || 0,
                    tarif: Number(job.tarif) || 0,
                    total: Number(job.total) || 0,
                });
            });
        });
    });
    return flat;
});

// Kelompokkan: bulan -> tanggal -> pekerjaan
const rincianPerBulan = computed(() => {
    const bulanMap = {};

    semuaPekerjaan.value.forEach((job) => {
        const keyBulan = job.tanggal.substring(0, 7); // YYYY-MM
        (bulanMap[keyBulan] ||= {}),
        ((bulanMap[keyBulan][job.tanggal] ||= []).push(job));
    });

    return Object.keys(bulanMap)
        .sort() // terlama -> terbaru
        .map((keyBulan) => {
            const hari = Object.keys(bulanMap[keyBulan])
                .sort()
                .map((tanggal) => {
                    const pekerjaan = bulanMap[keyBulan][tanggal].sort(
                        (a, b) => a.nama_kuli.localeCompare(b.nama_kuli) || a.id - b.id
                    );
                    // Satu orang dengan 2 pekerjaan di hari yang sama tetap dihitung 1 orang
                    const jumlahOrang = new Set(pekerjaan.map((j) => j.nama_kuli.toLowerCase())).size;

                    return {
                        tanggal,
                        label: labelHari(tanggal),
                        pekerjaan,
                        jumlahOrang,
                        totalTonase: pekerjaan.reduce((n, j) => n + j.tonase, 0),
                        totalUpah: pekerjaan.reduce((n, j) => n + j.total, 0),
                    };
                });

            const semuaNama = new Set(
                hari.flatMap((h) => h.pekerjaan.map((j) => j.nama_kuli.toLowerCase()))
            );

            return {
                key: keyBulan,
                label: labelBulan(hari[0].tanggal),
                hari,
                jumlahKuli: semuaNama.size,
                totalTonase: hari.reduce((n, h) => n + h.totalTonase, 0),
                totalUpah: hari.reduce((n, h) => n + h.totalUpah, 0),
            };
        });
});

onMounted(fetchData);
</script>

<style scoped>
.rincian-page {
    --primary: #2563eb;
    --brand-deep: #1e3a8a;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --border-color: #e2e8f0;

    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    display: flex;
    flex-direction: column;
    gap: 20px;
    -webkit-font-smoothing: antialiased;
}

/* ===== Header ===== */
.page-header {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-ico {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin: 0 0 2px 0;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

/* ===== Kartu ringkasan ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.stat-card {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    padding: 18px 20px;
    border-radius: 16px;
    color: #fff;
    transition: transform 0.25s ease;
}

.stat-card:hover { transform: translateY(-4px); }

.sc-bulan  { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
.sc-hari   { background: linear-gradient(135deg, #b45309, #fbbf24); box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3), 0 4px 6px -4px rgba(245, 158, 11, 0.3); }
.sc-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
.sc-upah   { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }

.stat-head { display: flex; align-items: center; gap: 10px; }

.stat-ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
}

.stat-ico svg { width: 20px; height: 20px; }

.stat-label {
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.stat-sub {
    font-size: 0.76rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.88);
}

/* ===== Kartu per bulan ===== */
.month-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.month-card {
    background: #fff;
    border: 1px solid #93c5fd;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 14px 34px -22px rgba(37, 99, 235, 0.55);
}

.month-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 20px;
    color: #fff;
    background: linear-gradient(90deg, #1e3a8a 0%, #1d4ed8 60%, #3b82f6 100%);
}

.month-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.month-ico {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
}

.month-ico svg { width: 18px; height: 18px; }

.month-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.mchip {
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.28);
}

.mchip-strong {
    color: #14532d;
    background: #bbf7d0;
    border-color: #86efac;
}

/* ===== Tabel ===== */
.table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table-scroll::-webkit-scrollbar { height: 10px; }
.table-scroll::-webkit-scrollbar-track { background: #e8f0ff; }
.table-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }

.rincian-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.rincian-table thead {
    background: linear-gradient(180deg, #eaf2ff, #d6e6ff);
}

.rincian-table th {
    padding: 13px 20px;
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--brand-deep);
    white-space: nowrap;
    border-bottom: 2px solid #60a5fa;
}

.rincian-table td {
    padding: 12px 20px;
    font-size: 0.9rem;
    color: var(--text-dark);
    vertical-align: middle;
    border-bottom: 1px solid #e3ecf8;
}

.col-no { width: 56px; }

/* Pemisah antar tanggal */
.day-group { border-bottom: 2px solid #bfdbfe; }

.day-row td {
    padding: 10px 20px;
    background: #f1f6ff;
    border-bottom: 1px solid #d6e4f7;
}

.day-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}

.day-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 800;
    color: var(--brand-deep);
}

.day-label svg {
    width: 16px;
    height: 16px;
    color: var(--primary);
}

.people-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 11px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    color: #1d4ed8;
    background: #dbeafe;
    border: 1px solid #bfdbfe;
}

.people-pill svg { width: 14px; height: 14px; }

.job-row:hover td { background: #e8f1ff; }

.subtotal-row td {
    padding: 9px 20px;
    font-size: 0.84rem;
    font-weight: 700;
    color: #334155;
    background: #f8fafc;
    border-bottom: none;
}

.rincian-table tfoot td {
    padding: 14px 20px;
    font-size: 0.92rem;
    font-weight: 800;
    color: var(--brand-deep);
    background: linear-gradient(180deg, #e3eeff, #cfe0ff);
    border-top: 2px solid #60a5fa;
    border-bottom: none;
}

.total-green { color: #15803d; }

.kuli-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 800;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.text-right { text-align: right; font-variant-numeric: tabular-nums; }
.font-semibold { font-weight: 600; }
.font-bold { font-weight: 700; }
.text-muted { color: var(--text-muted); }
.text-primary { color: #1d4ed8; }
.text-sky { color: #0369a1; font-weight: 600; }

/* ===== Kosong / memuat ===== */
.empty-state {
    padding: 48px 24px;
    text-align: center;
    color: var(--text-muted);
    font-size: 0.9rem;
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 16px;
}

.empty-state p { margin: 0; }

.empty-ico {
    width: 56px;
    height: 56px;
    margin: 0 auto 12px;
    padding: 12px;
    box-sizing: border-box;
    border-radius: 16px;
    display: block;
    color: #2563eb;
    background: #dbeafe;
}

.empty-title { font-weight: 700; color: var(--text-dark); }
.empty-hint { margin-top: 4px !important; font-size: 0.82rem; }

.spin { animation: putar 0.9s linear infinite; }
@keyframes putar { to { transform: rotate(360deg); } }

@media (prefers-reduced-motion: reduce) {
    .stat-card { transition: none; }
    .stat-card:hover { transform: none; }
    .spin { animation: none; }
}
</style>