<template>
    <div class="laporan-page">
        <!-- Header -->
        <div class="page-header">
            <span class="header-ico">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            </span>
            <div>
                <h3 class="page-title">Laporan Gaji Kuli</h3>
                <p class="page-subtitle">Ringkasan dan rincian gaji tiap kuli berdasarkan periode yang dipilih.</p>
            </div>
        </div>

        <!-- Filter Periode -->
        <div class="filter-card">
            <div class="filter-field">
                <label>Dari tanggal</label>
                <input v-model="dariTanggal" type="date" class="filter-input">
            </div>
            <div class="filter-field">
                <label>Sampai tanggal</label>
                <input v-model="sampaiTanggal" type="date" class="filter-input">
            </div>
            <button
                v-if="dariTanggal || sampaiTanggal"
                @click="resetFilter"
                class="btn-reset"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Reset filter
            </button>
            <p class="filter-info">
                <template v-if="dariTanggal || sampaiTanggal">Menampilkan data pada periode yang dipilih.</template>
                <template v-else>Menampilkan seluruh periode. Pilih tanggal untuk mempersempit.</template>
            </p>
        </div>

        <!-- Kosong -->
        <div v-if="laporanPerKuli.length === 0" class="empty-state">
            <svg class="empty-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            <p class="empty-title">Belum ada data pekerjaan pada periode ini.</p>
            <p class="empty-hint">Coba ubah rentang tanggal, atau reset filter.</p>
        </div>

        <template v-else>
            <!-- Kartu ringkasan -->
            <section class="stats-grid">
                <div class="stat-card sc-kuli">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </span>
                        <span class="stat-label">Jumlah Kuli</span>
                    </div>
                    <strong class="stat-value">{{ laporanPerKuli.length }} Orang</strong>
                    <span class="stat-sub">{{ laporanPerKuli.reduce((a, k) => a + k.hariKerja, 0) }} hari kerja total</span>
                </div>

                <div class="stat-card sc-upah">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                        </span>
                        <span class="stat-label">Total Upah</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(totalSemua) }}</strong>
                    <span class="stat-sub">{{ formatRupiah(laporanPerKuli.reduce((a, k) => a + k.totalTonase, 0)) }} Kg dikerjakan</span>
                </div>

                <div class="stat-card sc-bon">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg>
                        </span>
                        <span class="stat-label">Total Bon</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(totalBonSemua) }}</strong>
                    <span class="stat-sub">{{ laporanPerKuli.filter(k => k.totalBon > 0).length }} kuli memiliki bon</span>
                </div>

                <div class="stat-card sc-bersih">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"></path><path d="M15 7h6v6"></path></svg>
                        </span>
                        <span class="stat-label">Total Gaji Bersih</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(gajiBersihSemua) }}</strong>
                    <span class="stat-sub">Upah dikurangi bon</span>
                </div>
            </section>

            <!-- Ringkasan Gaji per Kuli -->
            <div class="panel">
                <div class="panel-title">
                    <span>Ringkasan Gaji per Kuli</span>
                    <span class="title-count">{{ laporanPerKuli.length }} kuli</span>
                </div>
                <div class="table-scroll">
                    <table class="lap-table">
                        <thead>
                            <tr>
                                <th>Nama Kuli</th>
                                <th class="text-right">Hari Kerja</th>
                                <th class="text-right">Total Tonase (Kg)</th>
                                <th class="text-right">Total Upah</th>
                                <th class="text-right">Bon</th>
                                <th class="text-right">Gaji Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="kuli in laporanPerKuli" :key="kuli.key" class="data-row">
                                <td>
                                    <div class="kuli-cell">
                                        <span class="avatar">{{ (kuli.nama || '?').charAt(0).toUpperCase() }}</span>
                                        <span class="font-semibold">{{ kuli.nama }}</span>
                                    </div>
                                </td>
                                <td class="text-right"><span class="day-chip">{{ kuli.hariKerja }} hari</span></td>
                                <td class="text-right"><span class="text-sky">{{ formatRupiah(kuli.totalTonase) }} Kg</span></td>
                                <td class="text-right font-semibold text-primary">Rp {{ formatRupiah(kuli.totalUpah) }}</td>
                                <td class="text-right" :class="kuli.totalBon > 0 ? 'text-danger font-semibold' : 'text-muted'">
                                    {{ kuli.totalBon > 0 ? '- Rp ' + formatRupiah(kuli.totalBon) : '-' }}
                                </td>
                                <td class="text-right"><span class="net-chip">Rp {{ formatRupiah(kuli.gajiBersih) }}</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3">Total seluruh kuli</td>
                                <td class="text-right text-primary">Rp {{ formatRupiah(totalSemua) }}</td>
                                <td class="text-right text-danger">{{ totalBonSemua > 0 ? '- Rp ' + formatRupiah(totalBonSemua) : '-' }}</td>
                                <td class="text-right text-green">Rp {{ formatRupiah(gajiBersihSemua) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian per Kuli -->
            <div v-for="kuli in laporanPerKuli" :key="kuli.key" class="panel">
                <div class="kuli-banner">
                    <div class="banner-left">
                        <span class="avatar avatar-lg">{{ (kuli.nama || '?').charAt(0).toUpperCase() }}</span>
                        <div>
                            <div class="banner-name">{{ kuli.nama }}</div>
                            <div class="banner-chips">
                                <span class="mchip">{{ kuli.hariKerja }} hari kerja</span>
                                <span class="mchip">{{ formatRupiah(kuli.totalTonase) }} Kg</span>
                            </div>
                        </div>
                    </div>
                    <div class="banner-right">
                        <div class="brow"><span>Upah</span><strong>Rp {{ formatRupiah(kuli.totalUpah) }}</strong></div>
                        <div v-if="kuli.totalBon > 0" class="brow brow-bon"><span>Bon</span><strong>- Rp {{ formatRupiah(kuli.totalBon) }}</strong></div>
                        <div class="brow brow-net"><span>Gaji Bersih</span><strong>Rp {{ formatRupiah(kuli.gajiBersih) }}</strong></div>
                    </div>
                </div>

                <div class="table-scroll">
                    <table class="lap-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-right">Tonase (Kg)</th>
                                <th class="text-right">Tarif / Kg</th>
                                <th class="text-right">Subtotal</th>
                                <th class="text-right">Bon</th>
                            </tr>
                        </thead>

                        <!-- Satu tbody per tanggal supaya kolom tanggal bisa digabung -->
                        <tbody v-for="hari in kuli.perTanggal" :key="hari.tanggal" class="day-group">
                            <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="data-row">
                                <td
                                    v-if="i === 0"
                                    :rowspan="hari.pekerjaan.length"
                                    class="date-cell"
                                >
                                    <span class="date-chip">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        {{ hari.tanggal.split('-').reverse().join('/') }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ job.keterangan }}</td>
                                <td class="text-right"><span class="text-sky">{{ formatRupiah(job.tonase) }}</span></td>
                                <td class="text-right text-muted">Rp {{ formatRupiah(job.tarif) }}</td>
                                <td class="text-right font-semibold text-primary">Rp {{ formatRupiah(job.total) }}</td>
                                <td class="text-right" :class="job.bon > 0 ? 'text-danger font-semibold' : 'text-muted'">
                                    {{ job.bon > 0 ? '- Rp ' + formatRupiah(job.bon) : '-' }}
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="4">Total {{ kuli.nama }}</td>
                                <td class="text-right text-primary">Rp {{ formatRupiah(kuli.totalUpah) }}</td>
                                <td class="text-right text-danger">{{ kuli.totalBon > 0 ? '- Rp ' + formatRupiah(kuli.totalBon) : '-' }}</td>
                            </tr>
                            <tr class="net-row">
                                <td colspan="5">Gaji bersih (upah - bon)</td>
                                <td class="text-right">Rp {{ formatRupiah(kuli.gajiBersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const gajiData = ref({});
const dariTanggal = ref('');
const sampaiTanggal = ref('');

const fetchGaji = async () => {
    try {
        const response = await axios.get('/api/gaji-kuli');
        gajiData.value = response.data.data;
    } catch (error) {
        console.error("Gagal mengambil data laporan", error);
    }
};

const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID').format(angka);
};

const resetFilter = () => {
    dariTanggal.value = '';
    sampaiTanggal.value = '';
};

// 1) Ratakan data bertingkat (tanggal -> kuli -> pekerjaan) menjadi array biasa,
//    lalu terapkan filter periode.
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((perKuli) => {
        Object.values(perKuli).forEach((kuli) => {
            Object.values(kuli.daftar_pekerjaan).forEach((job) => {
                flat.push({
                    ...job,
                    tanggal: formatTanggal(job.tanggal),
                    tonase: Number(job.tonase) || 0,
                    tarif: Number(job.tarif) || 0,
                    total: Number(job.total) || 0,
                    bon: Number(job.bon) || 0,
                });
            });
        });
    });

    return flat.filter((job) => {
        if (dariTanggal.value && job.tanggal < dariTanggal.value) return false;
        if (sampaiTanggal.value && job.tanggal > sampaiTanggal.value) return false;
        return true;
    });
});

// 2) Kelompokkan per kuli (nama dinormalisasi supaya "Hengky" dan "hengky " dianggap sama),
//    lalu per tanggal. Gaji tiap kuli hanya dihitung dari hari ia benar-benar bekerja.
const laporanPerKuli = computed(() => {
    const peta = {};

    semuaPekerjaan.value.forEach((job) => {
        const key = job.nama_kuli.trim().toLowerCase();
        if (!peta[key]) {
            peta[key] = { key, nama: job.nama_kuli.trim(), pekerjaan: [] };
        }
        peta[key].pekerjaan.push(job);
    });

    return Object.values(peta)
        .map((kuli) => {
            const perTanggalMap = {};
            kuli.pekerjaan
                .sort((a, b) => a.tanggal.localeCompare(b.tanggal) || a.id - b.id)
                .forEach((job) => {
                    (perTanggalMap[job.tanggal] ||= []).push(job);
                });

            const perTanggal = Object.entries(perTanggalMap).map(([tanggal, pekerjaan]) => ({
                tanggal,
                pekerjaan,
            }));

            const totalUpah = kuli.pekerjaan.reduce((n, j) => n + j.total, 0);
            const totalBon = kuli.pekerjaan.reduce((n, j) => n + j.bon, 0);

            return {
                key: kuli.key,
                nama: kuli.nama,
                perTanggal,
                hariKerja: perTanggal.length,
                totalTonase: kuli.pekerjaan.reduce((n, j) => n + j.tonase, 0),
                totalUpah,
                totalBon,
                gajiBersih: totalUpah - totalBon,
            };
        })
        .sort((a, b) => a.nama.localeCompare(b.nama));
});

const totalSemua = computed(() =>
    laporanPerKuli.value.reduce((n, kuli) => n + kuli.totalUpah, 0)
);
const totalBonSemua = computed(() =>
    laporanPerKuli.value.reduce((n, kuli) => n + kuli.totalBon, 0)
);
const gajiBersihSemua = computed(() => totalSemua.value - totalBonSemua.value);

onMounted(() => {
    fetchGaji();
});
</script>

<style scoped>
.laporan-page {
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

/* ===== Filter ===== */
.filter-card {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 16px;
    padding: 16px 18px;
    border-radius: 14px;
    border: 1.5px solid #93c5fd;
    background: linear-gradient(135deg, #eaf2ff, #d6e6ff);
}

.filter-field label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.8rem;
    font-weight: 700;
    color: #1e40af;
}

.filter-input {
    min-width: 160px;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-dark);
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.filter-input:hover { border-color: #93c5fd; }

.filter-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.btn-reset {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 10px;
    border: 1px solid #fca5a5;
    background: #fff;
    color: #b91c1c;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-reset:hover { background: #fee2e2; }

.filter-info {
    margin: 0 0 10px auto;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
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

.sc-kuli   { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
.sc-upah   { background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3), 0 4px 6px -4px rgba(59, 130, 246, 0.3); }
.sc-bon    { background: linear-gradient(135deg, #b91c1c, #f87171); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3), 0 4px 6px -4px rgba(239, 68, 68, 0.3); }
.sc-bersih { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }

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

/* ===== Panel / kartu tabel ===== */
.panel {
    background: #fff;
    border: 1px solid #93c5fd;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 14px 34px -22px rgba(37, 99, 235, 0.55);
}

.panel-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 20px;
    font-size: 0.95rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
}

.title-count {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.22);
}

/* Banner tiap kuli */
.kuli-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 20px;
    color: #fff;
    background: linear-gradient(90deg, #1e3a8a 0%, #1d4ed8 60%, #3b82f6 100%);
}

.banner-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.banner-name {
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    margin-bottom: 4px;
}

.banner-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.mchip {
    padding: 3px 11px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.28);
}

.banner-right {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 220px;
}

.brow {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
}

.brow strong {
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.brow-bon strong { color: #fecaca; }

.brow-net {
    margin-top: 3px;
    padding-top: 4px;
    border-top: 1px dashed rgba(255, 255, 255, 0.4);
    font-size: 0.95rem;
}

.brow-net strong { color: #bbf7d0; }

/* ===== Tabel ===== */
.table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table-scroll::-webkit-scrollbar { height: 10px; }
.table-scroll::-webkit-scrollbar-track { background: #e8f0ff; }
.table-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }

.lap-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.lap-table thead {
    background: linear-gradient(180deg, #eaf2ff, #d6e6ff);
}

.lap-table th {
    padding: 13px 20px;
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--brand-deep);
    border-bottom: 2px solid #60a5fa;
}

.lap-table td {
    padding: 13px 20px;
    font-size: 0.9rem;
    color: var(--text-dark);
    vertical-align: middle;
    border-bottom: 1px solid #e3ecf8;
}

.lap-table tbody:not(.day-group) tr:nth-child(even) td { background: #f7faff; }
.data-row:hover td { background: #e8f1ff !important; }

.day-group { border-bottom: 2px solid #bfdbfe; }
.day-group tr:last-child td { border-bottom: none; }

.date-cell {
    vertical-align: top;
    background: #f1f6ff;
    border-right: 1px solid #d6e4f7;
}

.date-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #1e3a8a;
    background: #dbeafe;
    border: 1px solid #bfdbfe;
}

.date-chip svg { width: 14px; height: 14px; }

.day-chip {
    display: inline-block;
    padding: 3px 11px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    color: #6d28d9;
    background: #ede9fe;
    border: 1px solid #ddd6fe;
}

.net-chip {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.86rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    color: #15803d;
    background: #dcfce7;
    border: 1px solid #86efac;
}

.lap-table tfoot td {
    padding: 13px 20px;
    font-size: 0.9rem;
    font-weight: 800;
    color: var(--brand-deep);
    background: linear-gradient(180deg, #e3eeff, #cfe0ff);
    border-top: 1px solid #93c5fd;
    border-bottom: none;
}

.lap-table tfoot tr:first-child td { border-top: 2px solid #60a5fa; }

.lap-table tfoot .net-row td {
    background: linear-gradient(90deg, #166534, #22a559);
    color: #fff;
    border-top: none;
}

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

.avatar-lg {
    width: 44px;
    height: 44px;
    font-size: 1.05rem;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.35);
}

.text-right { text-align: right; font-variant-numeric: tabular-nums; }
.font-semibold { font-weight: 600; }
.text-muted { color: var(--text-muted); }
.text-primary { color: #1d4ed8; }
.text-sky { color: #0369a1; font-weight: 600; }
.text-danger { color: #dc2626; }
.text-green { color: #15803d; }

/* ===== Kosong ===== */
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

@media (max-width: 700px) {
    .filter-info { margin-left: 0; }
}

@media (prefers-reduced-motion: reduce) {
    .stat-card { transition: none; }
    .stat-card:hover { transform: none; }
}
</style>