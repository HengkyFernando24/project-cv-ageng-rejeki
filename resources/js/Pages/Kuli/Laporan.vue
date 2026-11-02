<template>
    <div class="laporan-page">
        <!-- Header -->
        <div class="page-header">
            <span class="header-ico">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            </span>
            <div>
                <h3 class="page-title">Laporan Gaji Kuli</h3>
                <p class="page-subtitle">Ringkasan dan rincian upah tiap pekerjaan berdasarkan periode yang dipilih.</p>
            </div>

            <button
                @click="cetakLaporan"
                :disabled="laporanPerPekerjaan.length === 0"
                class="btn-print"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                Cetak / Simpan PDF
            </button>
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
            <button v-if="dariTanggal || sampaiTanggal" @click="resetFilter" class="btn-reset">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Reset filter
            </button>
            <p class="filter-info">
                <template v-if="dariTanggal || sampaiTanggal">Menampilkan data pada periode yang dipilih.</template>
                <template v-else>Menampilkan seluruh periode. Pilih tanggal untuk mempersempit.</template>
            </p>
        </div>

        <!-- Kosong -->
        <div v-if="laporanPerPekerjaan.length === 0" class="empty-state">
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
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        </span>
                        <span class="stat-label">Jenis Pekerjaan</span>
                    </div>
                    <strong class="stat-value">{{ laporanPerPekerjaan.length }} Jenis</strong>
                    <span class="stat-sub">{{ totalHari }} hari kerja · {{ totalEntri }} entri</span>
                </div>

                <div class="stat-card sc-tonase">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>
                        </span>
                        <span class="stat-label">Total Tonase</span>
                    </div>
                    <strong class="stat-value">{{ formatRupiah(totalTonaseSemua) }} Kg</strong>
                    <span class="stat-sub">{{ (totalTonaseSemua / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) }} ton</span>
                </div>

                <div class="stat-card sc-upah">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                        </span>
                        <span class="stat-label">Total Upah</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(totalUpahSemua) }}</strong>
                    <span class="stat-sub">Tonase × tarif</span>
                </div>
            </section>

            <!-- Ringkasan per Pekerjaan -->
            <div class="panel">
                <div class="panel-title">
                    <span>Ringkasan per Pekerjaan</span>
                    <span class="title-count">{{ laporanPerPekerjaan.length }} jenis</span>
                </div>
                <div class="table-scroll">
                    <table class="lap-table">
                        <thead>
                            <tr>
                                <th>Pekerjaan</th>
                                <th class="text-right">Hari Kerja</th>
                                <th class="text-right">Total Tonase (Kg)</th>
                                <th class="text-right">Total Upah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in laporanPerPekerjaan" :key="p.key" class="data-row">
                                <td>
                                    <div class="kuli-cell">
                                        <span class="avatar">{{ (p.nama || '?').charAt(0).toUpperCase() }}</span>
                                        <span class="font-semibold">{{ p.nama }}</span>
                                    </div>
                                </td>
                                <td class="text-right"><span class="day-chip">{{ p.hariKerja }} hari</span></td>
                                <td class="text-right"><span class="text-sky">{{ formatRupiah(p.totalTonase) }} Kg</span></td>
                                <td class="text-right"><span class="net-chip">Rp {{ formatRupiah(p.totalUpah) }}</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total seluruh pekerjaan</td>
                                <td class="text-right">{{ formatRupiah(totalTonaseSemua) }} Kg</td>
                                <td class="text-right text-primary">Rp {{ formatRupiah(totalUpahSemua) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian per Pekerjaan -->
            <div v-for="p in laporanPerPekerjaan" :key="p.key" class="panel">
                <div class="kuli-banner">
                    <div class="banner-left">
                        <span class="avatar avatar-lg">{{ (p.nama || '?').charAt(0).toUpperCase() }}</span>
                        <div>
                            <div class="banner-name">{{ p.nama }}</div>
                            <div class="banner-chips">
                                <span class="mchip">{{ p.hariKerja }} hari kerja</span>
                                <span class="mchip">{{ formatRupiah(p.totalTonase) }} Kg</span>
                            </div>
                        </div>
                    </div>
                    <div class="banner-right">
                        <div class="brow brow-net"><span>Total Upah</span><strong>Rp {{ formatRupiah(p.totalUpah) }}</strong></div>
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
                            </tr>
                        </thead>

                        <!-- Satu tbody per tanggal supaya kolom tanggal bisa digabung -->
                        <tbody v-for="hari in p.perTanggal" :key="hari.tanggal" class="day-group">
                            <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="data-row">
                                <td v-if="i === 0" :rowspan="hari.pekerjaan.length" class="date-cell">
                                    <span class="date-chip">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        {{ hari.tanggal.split('-').reverse().join('/') }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ job.keterangan || '-' }}</td>
                                <td class="text-right"><span class="text-sky">{{ job.tonase > 0 ? formatRupiah(job.tonase) : '-' }}</span></td>
                                <td class="text-right text-muted">Rp {{ formatRupiah(job.tarif) }}<template v-if="!(job.tonase > 0)"> (tetap)</template></td>
                                <td class="text-right font-semibold text-primary">Rp {{ formatRupiah(job.total) }}</td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2">Total {{ p.nama }}</td>
                                <td class="text-right">{{ formatRupiah(p.totalTonase) }}</td>
                                <td></td>
                                <td class="text-right text-primary">Rp {{ formatRupiah(p.totalUpah) }}</td>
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
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

const resetFilter = () => {
    dariTanggal.value = '';
    sampaiTanggal.value = '';
};

// 1) Ratakan data (tanggal -> daftar_pekerjaan) lalu terapkan filter periode
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((hari) => {
        (hari.daftar_pekerjaan || []).forEach((job) => {
            flat.push({
                ...job,
                pekerjaan: String(job.pekerjaan ?? '').trim(),
                tanggal: formatTanggal(job.tanggal),
                tonase: Number(job.tonase) || 0,
                tarif: Number(job.tarif) || 0,
                total: Number(job.total) || 0,
            });
        });
    });

    return flat.filter((job) => {
        if (dariTanggal.value && job.tanggal < dariTanggal.value) return false;
        if (sampaiTanggal.value && job.tanggal > sampaiTanggal.value) return false;
        return true;
    });
});

// 2) Kelompokkan per pekerjaan (nama dinormalisasi), lalu per tanggal
const laporanPerPekerjaan = computed(() => {
    const peta = {};

    semuaPekerjaan.value.forEach((job) => {
        const key = job.pekerjaan.toLowerCase();
        if (!peta[key]) peta[key] = { key, nama: job.pekerjaan, items: [] };
        peta[key].items.push(job);
    });

    return Object.values(peta)
        .map((p) => {
            const perTanggalMap = {};
            p.items
                .sort((a, b) => a.tanggal.localeCompare(b.tanggal) || a.id - b.id)
                .forEach((job) => {
                    (perTanggalMap[job.tanggal] ||= []).push(job);
                });

            const perTanggal = Object.entries(perTanggalMap).map(([tanggal, pekerjaan]) => ({
                tanggal,
                pekerjaan,
            }));

            return {
                key: p.key,
                nama: p.nama,
                perTanggal,
                hariKerja: perTanggal.length,
                totalTonase: p.items.reduce((n, j) => n + j.tonase, 0),
                totalUpah: p.items.reduce((n, j) => n + j.total, 0),
            };
        })
        .sort((a, b) => a.nama.localeCompare(b.nama));
});

const totalTonaseSemua = computed(() => semuaPekerjaan.value.reduce((n, j) => n + j.tonase, 0));
const totalUpahSemua = computed(() => semuaPekerjaan.value.reduce((n, j) => n + j.total, 0));
const totalEntri = computed(() => semuaPekerjaan.value.length);
const totalHari = computed(() => new Set(semuaPekerjaan.value.map((j) => j.tanggal)).size);

// =====================================================================
//  CETAK / PDF
//  Laporan dibuat sebagai dokumen HTML terpisah (iframe tersembunyi)
//  dengan CSS sendiri, supaya tidak ditimpa CSS global aplikasi.
// =====================================================================
const formatTanggalIndo = (tgl) =>
    tgl
        ? new Date(tgl + 'T00:00:00').toLocaleDateString('id-ID', {
              day: '2-digit',
              month: 'long',
              year: 'numeric',
          })
        : '';

const periodeLabel = computed(() => {
    if (dariTanggal.value && sampaiTanggal.value)
        return `${formatTanggalIndo(dariTanggal.value)} s/d ${formatTanggalIndo(sampaiTanggal.value)}`;
    if (dariTanggal.value) return `Mulai ${formatTanggalIndo(dariTanggal.value)}`;
    if (sampaiTanggal.value) return `Sampai ${formatTanggalIndo(sampaiTanggal.value)}`;
    return 'Seluruh periode';
});

const esc = (s) =>
    String(s ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

// Semua pekerjaan memakai satu warna: biru
const TEMA = [
    { c: '#0a63e6', d: '#0b4fcf', s: '#f1f6ff', l: '#a9c1e8' },
];

const CSS_CETAK = `
* { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
@page { size: A4 landscape; margin: 10mm; }
html, body { margin: 0; padding: 0; background: #fff; }
body { font-family: "Segoe UI", Arial, sans-serif; font-size: 10pt; color: #0f172a; }

.hdr { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px;
       padding: 12px 16px; background: #0b3a8c; color: #fff; border-radius: 6px 6px 0 0; }
.co { font-size: 17pt; font-weight: 800; letter-spacing: .02em; }
.sub { margin-top: 3px; font-size: 8.5pt; opacity: .92; }
.meta { text-align: right; font-size: 8.5pt; line-height: 1.6; }
.stripe { height: 4px; background: #f59e0b; border-radius: 0 0 4px 4px; }

.cards { display: flex; gap: 8px; margin: 10px 0 12px; }
.card { flex: 1; padding: 9px 12px; border-radius: 6px; border: 2px solid transparent; }
.cl { font-size: 8pt; font-weight: 700; }
.cv { margin-top: 3px; font-size: 14pt; font-weight: 800; }
.cs { margin-top: 1px; font-size: 7.5pt; opacity: .92; }
.c-light  { background: #dbeafe; color: #0b3a8c; border-color: #60a5fa; }
.c-blue   { background: #0a4fc4; color: #fff; border-color: #0a4fc4; }
.c-orange { background: #ea7a0b; color: #fff; border-color: #ea7a0b; }
.c-green  { background: #15803d; color: #fff; border-color: #15803d; }

.sec { margin-top: 14px; padding: 6px 12px; font-size: 10pt; font-weight: 800; color: #fff;
       background: var(--c, #1e6fe8); border-radius: 4px 4px 0 0; break-after: avoid;
       display: flex; justify-content: space-between; align-items: center; }
.sec .chip { padding: 1px 10px; border-radius: 999px; font-size: 8pt; font-weight: 700;
             background: rgba(255,255,255,.28); }

table { width: 100%; border-collapse: collapse; }
thead { display: table-header-group; }
tfoot { display: table-footer-group; }
tr { break-inside: avoid; page-break-inside: avoid; }
th, td { padding: 5px 9px; border: 1px solid var(--l, #a9c1e8); font-size: 9pt;
         text-align: center; vertical-align: middle; }
th { background: var(--d, #0b4fcf); color: #fff; font-weight: 800; font-size: 8.5pt;
     border-color: var(--d, #0b4fcf); }
tbody tr:nth-child(even) td { background: var(--s, #f1f6ff); }
tfoot td { background: var(--c, #0a63e6); color: #fff; font-weight: 800; border-color: var(--c, #0a63e6); }

.l { text-align: left !important; }
.r { text-align: right !important; font-variant-numeric: tabular-nums; }
.b { font-weight: 800; }
.sky { color: #0369a1; font-weight: 700; }
.grn { color: #15803d; font-weight: 800; }
.mut { color: #64748b; }
.pill { display: inline-block; padding: 1px 10px; border-radius: 999px; font-size: 8.5pt; font-weight: 800; }
.p-purple { color: #6d28d9; background: #ede9fe; border: 1px solid #ddd6fe; }
.dot { display: inline-block; width: 9px; height: 9px; margin-right: 7px; border-radius: 50%; background: var(--c); }
.tgl { display: inline-block; padding: 1px 8px; border-radius: 5px; font-weight: 700; font-size: 8.5pt;
       color: var(--d); background: var(--s); border: 1px solid var(--l); }

.note { margin-top: 14px; padding: 7px 11px; border: 1px solid #cbd5e1; border-left: 5px solid #f59e0b;
        border-radius: 3px; font-size: 8pt; color: #334155; background: #fffbeb; break-inside: avoid; }
`;

const buatHtmlCetak = () => {
    const rp = (n) => 'Rp ' + formatRupiah(n);
    const kg = (n) => formatRupiah(n) + ' Kg';
    const tgl = (t) => String(t).split('-').reverse().join('/');
    const daftar = laporanPerPekerjaan.value;
    const tanggalCetak = new Date().toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
    const ton = (totalTonaseSemua.value / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 });

    // Tabel rekap
    const barisRekap = daftar
        .map((p, i) => {
            const t = TEMA[i % TEMA.length];
            return `<tr>
                <td>${i + 1}</td>
                <td class="l b"><span class="dot" style="--c:${t.c}"></span>${esc(p.nama)}</td>
                <td><span class="pill p-purple">${p.hariKerja} hari</span></td>
                <td class="r sky">${kg(p.totalTonase)}</td>
                <td class="r grn">${rp(p.totalUpah)}</td>
            </tr>`;
        })
        .join('');

    // Tabel rincian tiap pekerjaan
    const rincian = daftar
        .map((p, i) => {
            const t = TEMA[i % TEMA.length];
            const baris = p.perTanggal
                .flatMap((h) => h.pekerjaan)
                .map(
                    (job, n) => `<tr>
                        <td>${n + 1}</td>
                        <td><span class="tgl">${tgl(job.tanggal)}</span></td>
                        <td class="l">${esc(job.keterangan || '-')}</td>
                        <td class="r sky">${job.tonase > 0 ? kg(job.tonase) : '-'}</td>
                        <td class="r mut">${rp(job.tarif)}${job.tonase > 0 ? '' : ' (tetap)'}</td>
                        <td class="r grn">${rp(job.total)}</td>
                    </tr>`
                )
                .join('');

            return `
            <div style="--c:${t.c};--d:${t.d};--s:${t.s};--l:${t.l}">
                <div class="sec">
                    <span>Rincian · ${esc(p.nama)}</span>
                    <span class="chip">${p.hariKerja} hari kerja · ${kg(p.totalTonase)}</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th style="width:95px">Tanggal</th>
                            <th class="l">Keterangan</th>
                            <th style="width:120px">Tonase</th>
                            <th style="width:135px">Tarif / Kg</th>
                            <th style="width:150px">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>${baris}</tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="r">Total ${esc(p.nama)}</td>
                            <td class="r">${kg(p.totalTonase)}</td>
                            <td></td>
                            <td class="r">${rp(p.totalUpah)}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>`;
        })
        .join('');

    return `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Gaji Kuli - ${esc(periodeLabel.value)}</title>
<style>${CSS_CETAK}</style>
</head>
<body>
    <div class="hdr">
        <div>
            <div class="co">CV AGENG REJEKI</div>
            <div class="sub">Laporan Gaji Kuli · Rincian Upah per Pekerjaan</div>
        </div>
        <div class="meta">
            <div><b>Periode:</b> ${esc(periodeLabel.value)}</div>
            <div><b>Jenis Pekerjaan:</b> ${daftar.length} jenis</div>
            <div><b>Tanggal Cetak:</b> ${tanggalCetak}</div>
        </div>
    </div>
    <div class="stripe"></div>

    <div class="cards">
        <div class="card c-light">
            <div class="cl">Jenis Pekerjaan</div>
            <div class="cv">${daftar.length} Jenis</div>
            <div class="cs">Pada periode ini</div>
        </div>
        <div class="card c-blue">
            <div class="cl">Total Tonase</div>
            <div class="cv">${kg(totalTonaseSemua.value)}</div>
            <div class="cs">${ton} ton</div>
        </div>
        <div class="card c-orange">
            <div class="cl">Total Hari Kerja</div>
            <div class="cv">${totalHari.value} Hari</div>
            <div class="cs">Tanggal berbeda</div>
        </div>
        <div class="card c-green">
            <div class="cl">Total Upah</div>
            <div class="cv">${rp(totalUpahSemua.value)}</div>
            <div class="cs">Tonase × tarif</div>
        </div>
    </div>

    <div style="--c:#1e6fe8;--d:#0b4fcf;--s:#f1f6ff;--l:#a9c1e8">
        <div class="sec">
            <span>Rekap per Pekerjaan</span>
            <span class="chip">${esc(periodeLabel.value)}</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:40px">No</th>
                    <th class="l">Pekerjaan</th>
                    <th>Hari Kerja</th>
                    <th>Total Tonase</th>
                    <th>Total Upah</th>
                </tr>
            </thead>
            <tbody>${barisRekap}</tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="r">Total ${esc(periodeLabel.value)}</td>
                    <td>${totalHari.value} hari</td>
                    <td class="r">${kg(totalTonaseSemua.value)}</td>
                    <td class="r">${rp(totalUpahSemua.value)}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    ${rincian}

    <div class="note">
        <b>Cara membaca:</b> Subtotal = tonase × tarif per Kg. Pekerjaan tanpa tonase memakai tarif tetap.
        Total upah adalah jumlah seluruh subtotal pada periode yang dipilih.
    </div>
</body>
</html>`;
};

const cetakLaporan = () => {
    if (laporanPerPekerjaan.value.length === 0) return;

    // Hapus iframe cetak lama (kalau ada)
    document.getElementById('iframe-cetak-gaji')?.remove();

    const iframe = document.createElement('iframe');
    iframe.id = 'iframe-cetak-gaji';
    iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
    document.body.appendChild(iframe);

    const doc = iframe.contentWindow.document;
    doc.open();
    doc.write(buatHtmlCetak());
    doc.close();

    iframe.contentWindow.onafterprint = () => iframe.remove();

    // Beri waktu browser merender dokumen sebelum dialog cetak muncul
    setTimeout(() => {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    }, 300);
};

onMounted(fetchGaji);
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

/* Tombol cetak */
.btn-print {
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    color: #fff;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
    transition: transform 0.15s ease, opacity 0.15s ease;
}

.btn-print:hover:not(:disabled) { transform: translateY(-2px); }
.btn-print:disabled { opacity: 0.5; cursor: not-allowed; }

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
.sc-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }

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