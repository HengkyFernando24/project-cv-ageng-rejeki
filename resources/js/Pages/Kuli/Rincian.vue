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

            <!-- Tombol cetak seluruh bulan -->
            <button
                v-if="!isLoadingData && rincianPerBulan.length"
                type="button"
                class="btn-cetak"
                title="Cetak rincian seluruh bulan"
                @click="cetak()"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                Cetak
            </button>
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
                    <span class="stat-sub">Dari Seluruh Bulan</span>
                </div>

                <div class="stat-card sc-tonase">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>
                        </span>
                        <span class="stat-label">Total Tonase</span>
                    </div>
                    <strong class="stat-value">{{ formatRupiah(rincianPerBulan.reduce((a, b) => a + b.totalTonase, 0)) }} Kg</strong>
                    <span class="stat-sub">{{ (rincianPerBulan.reduce((a, b) => a + b.totalTonase, 0) / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) }} Ton</span>
                </div>

                <div class="stat-card sc-upah">
                    <div class="stat-head">
                        <span class="stat-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                        </span>
                        <span class="stat-label">Total Upah</span>
                    </div>
                    <strong class="stat-value">Rp {{ formatRupiah(rincianPerBulan.reduce((a, b) => a + b.totalUpah, 0)) }}</strong>
                    <span class="stat-sub">Sebelum Dipotong Bon</span>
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
                            <span class="mchip">{{ bulan.hari.length }} Hari Kerja</span>
                            <span class="mchip">{{ bulan.jenisPekerjaan }} Jenis Pekerjaan</span>
                            <span class="mchip">{{ formatRupiah(bulan.totalTonase) }} Kg</span>
                            <span class="mchip mchip-strong">Rp {{ formatRupiah(bulan.totalUpah) }}</span>
                            <!-- Tombol cetak khusus bulan ini -->
                            <button type="button" class="btn-cetak-kecil" :title="'Cetak rincian ' + bulan.label" @click="cetak(bulan.key)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                Cetak bulan ini
                            </button>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="rincian-table">
                            <thead>
                                <tr>
                                    <th class="col-no">No</th>
<th>Pekerjaan</th>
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
                                                {{ hari.pekerjaan.length }} Pekerjaan
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="job-row">
    <td class="col-no text-muted">{{ i + 1 }}</td>
    <td>
        <div class="kuli-cell">
            <span class="avatar">{{ (job.pekerjaan || '?').charAt(0).toUpperCase() }}</span>
            <span class="font-semibold">{{ job.pekerjaan }}</span>
        </div>
    </td>
    <td class="text-muted">{{ job.keterangan || '-' }}</td>
    <td class="text-right"><span class="text-sky">{{ job.tonase > 0 ? formatRupiah(job.tonase) : '-' }}</span></td>
<td class="text-right text-muted">Rp {{ formatRupiah(job.tarif) }}<template v-if="!(job.tonase > 0)"> (tetap)</template></td>
    <td class="text-right font-bold text-primary">Rp {{ formatRupiah(job.total) }}</td>
</tr>

                                <!-- Subtotal per tanggal -->
                                <tr class="subtotal-row">
                                    <td colspan="3" class="text-right">Subtotal {{ hari.pekerjaan.length }} Pekerjaan</td>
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

        <!--
            ===== AREA CETAK =====
            Hanya dibuat saat tombol cetak ditekan, dipindah ke <body> lewat Teleport,
            dan hanya tampil saat dicetak (sidebar, navbar, tombol, dll. otomatis disembunyikan).
        -->
        <Teleport to="body">
            <div v-if="dataCetak" class="cetak-area">
                <!-- Kop dokumen -->
                <div class="cetak-kop">
                    <div class="cetak-kop-instansi">CV Ageng Rejeki</div>
                    <h1 class="cetak-kop-judul">Rincian Pekerjaan &amp; Upah Kuli</h1>
                    <div class="cetak-kop-meta">
                        <span>Periode: <strong>{{ labelPeriodeCetak }}</strong></span>
                        <span>Dicetak: {{ waktuCetak }}</span>
                    </div>
                </div>

                <!-- Ringkasan -->
                <table class="cetak-ringkas">
                    <tbody>
                        <tr>
                            <td>
                                <span class="cetak-ringkas-label">Jumlah bulan</span>
                                <strong>{{ dataCetak.length }} bulan</strong>
                            </td>
                            <td>
                                <span class="cetak-ringkas-label">Total hari kerja</span>
                                <strong>{{ ringkasCetak.hari }} hari</strong>
                            </td>
                            <td>
                                <span class="cetak-ringkas-label">Total tonase</span>
                                <strong>{{ formatRupiah(ringkasCetak.tonase) }} Kg</strong>
                            </td>
                            <td>
                                <span class="cetak-ringkas-label">Total upah</span>
                                <strong>Rp {{ formatRupiah(ringkasCetak.upah) }}</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Rincian per bulan -->
                <section v-for="bulan in dataCetak" :key="bulan.key" class="cetak-bulan">
                    <h2 class="cetak-bulan-judul">
                        {{ bulan.label }}
                        <span class="cetak-bulan-info">{{ bulan.hari.length }} hari kerja, {{ bulan.jenisPekerjaan }} jenis pekerjaan</span>
                    </h2>

                    <table class="cetak-tabel">
                        <colgroup>
                            <col style="width: 6%">
                            <col style="width: 23%">
                            <col style="width: 25%">
                            <col style="width: 14%">
                            <col style="width: 14%">
                            <col style="width: 18%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="c-tengah">No</th>
                                <th>Pekerjaan</th>
                                <th>Keterangan</th>
                                <th class="c-kanan">Tonase (Kg)</th>
                                <th class="c-kanan">Tarif / Kg</th>
                                <th class="c-kanan">Total Upah</th>
                            </tr>
                        </thead>

                        <tbody v-for="hari in bulan.hari" :key="hari.tanggal" class="cetak-hari-grup">
                            <tr class="cetak-hari">
                                <td colspan="6">{{ hari.label }} <span class="cetak-hari-jumlah">({{ hari.pekerjaan.length }} pekerjaan)</span></td>
                            </tr>
                            <tr v-for="(job, i) in hari.pekerjaan" :key="job.id">
                                <td class="c-tengah">{{ i + 1 }}</td>
                                <td>{{ job.pekerjaan }}</td>
                                <td class="cetak-redup">{{ job.keterangan || '-' }}</td>
                                <td class="c-kanan cetak-sky">{{ job.tonase > 0 ? formatRupiah(job.tonase) : '-' }}</td>
                                <td class="c-kanan cetak-redup">Rp {{ formatRupiah(job.tarif) }}<template v-if="!(job.tonase > 0)"> (tetap)</template></td>
                                <td class="c-kanan cetak-biru">Rp {{ formatRupiah(job.total) }}</td>
                            </tr>
                            <tr class="cetak-subtotal">
                                <td colspan="3" class="c-kanan">Subtotal {{ hari.pekerjaan.length }} pekerjaan</td>
                                <td class="c-kanan">{{ formatRupiah(hari.totalTonase) }}</td>
                                <td></td>
                                <td class="c-kanan">Rp {{ formatRupiah(hari.totalUpah) }}</td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr class="cetak-total">
                                <td colspan="3">Total {{ bulan.label }}</td>
                                <td class="c-kanan">{{ formatRupiah(bulan.totalTonase) }}</td>
                                <td></td>
                                <td class="c-kanan cetak-hijau">Rp {{ formatRupiah(bulan.totalUpah) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </section>

                <!-- Total keseluruhan (hanya jika lebih dari satu bulan) -->
                <table v-if="dataCetak.length > 1" class="cetak-tabel cetak-grand">
                    <colgroup>
                        <col style="width: 54%">
                        <col style="width: 14%">
                        <col style="width: 14%">
                        <col style="width: 18%">
                    </colgroup>
                    <tbody>
                        <tr class="cetak-total">
                            <td>Total keseluruhan ({{ dataCetak.length }} bulan)</td>
                            <td class="c-kanan">{{ formatRupiah(ringkasCetak.tonase) }}</td>
                            <td></td>
                            <td class="c-kanan">Rp {{ formatRupiah(ringkasCetak.upah) }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tanda tangan -->
                <div class="cetak-ttd">
                    <div class="cetak-ttd-kolom">
                        <span>Dibuat oleh,</span>
                        <div class="cetak-ttd-garis">(................................)</div>
                    </div>
                    <div class="cetak-ttd-kolom">
                        <span>Mengetahui,</span>
                        <div class="cetak-ttd-garis">(................................)</div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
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
// Ratakan data (tanggal -> daftar_pekerjaan) menjadi array pekerjaan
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
    return flat;
});

// Kelompokkan: bulan -> tanggal -> pekerjaan
const rincianPerBulan = computed(() => {
    const bulanMap = {};

    semuaPekerjaan.value.forEach((job) => {
        const keyBulan = job.tanggal.substring(0, 7); // YYYY-MM
        ((bulanMap[keyBulan] ||= {})[job.tanggal] ||= []).push(job);
    });

    return Object.keys(bulanMap)
        .sort() // terlama -> terbaru
        .map((keyBulan) => {
            const hari = Object.keys(bulanMap[keyBulan])
                .sort()
                .map((tanggal) => {
                    const pekerjaan = bulanMap[keyBulan][tanggal].sort(
                        (a, b) => a.pekerjaan.localeCompare(b.pekerjaan) || a.id - b.id
                    );

                    return {
                        tanggal,
                        label: labelHari(tanggal),
                        pekerjaan,
                        totalTonase: pekerjaan.reduce((n, j) => n + j.tonase, 0),
                        totalUpah: pekerjaan.reduce((n, j) => n + j.total, 0),
                    };
                });

            const jenis = new Set(
                hari.flatMap((h) => h.pekerjaan.map((j) => j.pekerjaan.toLowerCase()))
            );

            return {
                key: keyBulan,
                label: labelBulan(hari[0].tanggal),
                hari,
                jenisPekerjaan: jenis.size,
                totalTonase: hari.reduce((n, h) => n + h.totalTonase, 0),
                totalUpah: hari.reduce((n, h) => n + h.totalUpah, 0),
            };
        });
});

// ===== Cetak =====
// dataCetak berisi daftar bulan yang akan dicetak; null = area cetak tidak dibuat
const dataCetak = ref(null);
const waktuCetak = ref('');
let judulAsli = '';

const labelPeriodeCetak = computed(() => {
    const list = dataCetak.value;
    if (!list || !list.length) return '';
    const awal = list[0].label;
    const akhir = list[list.length - 1].label;
    return awal === akhir ? awal : `${awal} s/d ${akhir}`;
});

const ringkasCetak = computed(() => {
    const list = dataCetak.value || [];
    return {
        hari: list.reduce((n, b) => n + b.hari.length, 0),
        tonase: list.reduce((n, b) => n + b.totalTonase, 0),
        upah: list.reduce((n, b) => n + b.totalUpah, 0),
    };
});

const bersihkanCetak = () => {
    document.body.classList.remove('sedang-cetak');
    if (judulAsli) {
        document.title = judulAsli;
        judulAsli = '';
    }
    dataCetak.value = null;
};

// cetak() = semua bulan, cetak('2026-11') = satu bulan saja
const cetak = async (keyBulan = null) => {
    const daftar = keyBulan
        ? rincianPerBulan.value.filter((b) => b.key === keyBulan)
        : rincianPerBulan.value;
    if (!daftar.length) return;

    dataCetak.value = daftar;
    waktuCetak.value = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit',
    }).format(new Date());

    // Nama file PDF saat "Simpan sebagai PDF" ikut judul dokumen
    judulAsli = document.title;
    document.title = `Rincian Upah Kuli - ${labelPeriodeCetak.value}`;

    await nextTick();
    document.body.classList.add('sedang-cetak');
    window.print();
};

onMounted(() => {
    fetchData();
    window.addEventListener('afterprint', bersihkanCetak);
});

onUnmounted(() => {
    window.removeEventListener('afterprint', bersihkanCetak);
    bersihkanCetak();
});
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
    flex-wrap: wrap;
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

/* ===== Tombol cetak ===== */
.btn-cetak {
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-cetak:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

.btn-cetak:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

.btn-cetak-kecil {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.55);
    background: #fff;
    color: #1d4ed8;
    font-family: inherit;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s ease, transform 0.2s ease;
}

.btn-cetak-kecil:hover { background: #dbeafe; transform: translateY(-1px); }
.btn-cetak-kecil:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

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
    align-items: center;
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
    .btn-cetak, .btn-cetak-kecil { transition: none; }
    .btn-cetak:hover, .btn-cetak-kecil:hover { transform: none; }
}
</style>

<!--
    ===== STYLE CETAK (tidak scoped) =====
    Dibuat tidak scoped karena area cetak dipindah ke <body> lewat Teleport dan
    kita perlu menyembunyikan seluruh bagian aplikasi lain (sidebar, navbar, dll.)
    saat mencetak. Semua kelas diawali "cetak-" supaya tidak bentrok dengan halaman lain.

    Warna disamakan dengan tampilan utama halaman Rincian:
      - Kartu ringkasan : ungu, kuning tua, biru langit, hijau (sama dengan kartu di layar)
      - Banner bulan    : biru, tulisan putih
      - Judul kolom     : biru muda, tulisan biru tua
      - Isi tabel       : latar putih; tonase biru langit, total upah biru, tarif/keterangan abu-abu
      - Judul tanggal   : biru sangat muda
      - Total bulan     : biru muda, total upah hijau
    Semua aturan memakai !important dan selector yang lebih spesifik, supaya tidak
    tertimpa aturan cetak global dari halaman lain (misalnya Laporan Armada) yang
    ikut aktif selama aplikasi terbuka.
    Tulisan di atas warna gelap selalu putih. Setiap warna latar dipasang dobel
    (background-color + inset box-shadow) supaya tetap tercetak walau
    "Background graphics" di dialog cetak dimatikan.
-->
<style>

/* Margin 0 menghilangkan tanggal/judul/alamat otomatis dari browser */
@page { margin: 0; }
@page kuli { size: A4 portrait; margin: 0; }

/* Di layar, area cetak selalu tersembunyi */
.cetak-area { display: none; }

@media print {
    body.sedang-cetak > *:not(.cetak-area) {
        display: none !important;
    }

    html,
    body.sedang-cetak {
        background: #fff !important;
        height: auto !important;
        overflow: visible !important;
    }

    html body.sedang-cetak .cetak-area,
    body.sedang-cetak .cetak-area * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    html body.sedang-cetak .cetak-area {
        display: block !important;
        font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif !important;
        font-size: 10pt !important;
        line-height: 1.4 !important;
        color: #0f172a !important;
    }

    html body.sedang-cetak .cetak-area {
        page: kuli;
        padding: 14mm 12mm !important;
        box-sizing: border-box !important;
        -webkit-box-decoration-break: clone;
        box-decoration-break: clone;
    }

    html body.sedang-cetak .cetak-area .cetak-kop {
        margin-bottom: 10px !important;
        padding: 8px 12px !important;
        text-align: center !important;
        border-radius: 8px !important;
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        break-inside: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-kop-instansi {
        font-size: 9.5pt !important;
        font-weight: 700 !important;
        letter-spacing: 0.04em !important;
        color: #ffffff !important;
    }

    html body.sedang-cetak .cetak-area .cetak-kop-judul {
        margin: 2px 0 6px !important;
        font-size: 16pt !important;
        font-weight: 800 !important;
        letter-spacing: -0.01em !important;
        color: #ffffff !important;
    }

    html body.sedang-cetak .cetak-area .cetak-kop-instansi {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }

    html body.sedang-cetak .cetak-area .cetak-kop-meta {
        display: flex !important;
        justify-content: space-between !important;
        gap: 12px !important;
        padding-top: 5px !important;
        border-top: 1px solid #ffffff !important;
        font-size: 9pt !important;
        color: #ffffff !important;
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }

    html body.sedang-cetak .cetak-area .cetak-kop-meta span,
    html body.sedang-cetak .cetak-area .cetak-kop-meta strong {
        color: #ffffff !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas,
    html body.sedang-cetak .cetak-area .cetak-ringkas tbody,
    html body.sedang-cetak .cetak-area .cetak-ringkas tr {
        border: none !important;
        outline: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas {
        margin-left: -6px !important;
        width: calc(100% + 12px) !important;
        margin-bottom: 12px !important;
        border-collapse: separate !important;
        border-spacing: 6px 0 !important;
        table-layout: fixed !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas td {
        padding: 8px 10px !important;
        vertical-align: top !important;
        border: none !important;
        border-radius: 10px !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas td:nth-child(1) {
        background-color: #6d28d9 !important;
        box-shadow: inset 0 0 0 1000px #6d28d9 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas td:nth-child(2) {
        background-color: #b45309 !important;
        box-shadow: inset 0 0 0 1000px #b45309 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas td:nth-child(3) {
        background-color: #0369a1 !important;
        box-shadow: inset 0 0 0 1000px #0369a1 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas td:nth-child(4) {
        background-color: #15803d !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas-label {
        display: block !important;
        margin-bottom: 2px !important;
        font-size: 8pt !important;
        font-weight: 600 !important;
        color: #ffffff !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ringkas strong {
        font-size: 10.5pt !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        font-variant-numeric: tabular-nums !important;
    }

    html body.sedang-cetak .cetak-area .cetak-bulan {
        margin-bottom: 16px !important;
    }

    html body.sedang-cetak .cetak-area .cetak-bulan-judul {
        display: flex !important;
        justify-content: space-between !important;
        align-items: baseline !important;
        gap: 12px !important;
        margin: 0 !important;
        padding: 7px 12px !important;
        font-size: 11.5pt !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border-radius: 8px 8px 0 0 !important;
        break-after: avoid !important;
        page-break-after: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-bulan-info {
        font-size: 8.5pt !important;
        font-weight: 600 !important;
        color: #ffffff !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
        font-size: 9pt !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel th,
    html body.sedang-cetak .cetak-area .cetak-tabel td {
        padding: 5px 8px !important;
        border: 1px solid #c3d4ee !important;
        vertical-align: top !important;
        overflow-wrap: anywhere !important;
        font-variant-numeric: tabular-nums !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
        box-shadow: inset 0 0 0 1000px #ffffff !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel thead {
        display: table-header-group !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel tfoot {
        display: table-row-group !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel th {
        font-size: 8pt !important;
        font-weight: 800 !important;
        text-align: center !important;
        text-transform: uppercase !important;
        letter-spacing: 0.03em !important;
        vertical-align: middle !important;
        color: #1e3a8a !important;
        background-color: #d6e6ff !important;
        box-shadow: inset 0 0 0 1000px #d6e6ff !important;
        border-bottom: 2px solid #60a5fa !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-hari-grup {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-hari td {
        font-weight: 800 !important;
        color: #1e3a8a !important;
        background-color: #f1f6ff !important;
        box-shadow: inset 0 0 0 1000px #f1f6ff !important;
        break-after: avoid !important;
        page-break-after: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-hari-jumlah {
        font-weight: 700 !important;
        color: #1d4ed8 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel td.cetak-sky {
        color: #000000 !important;
        font-weight: 600 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel td.cetak-redup {
        color: #64748b !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel td.cetak-biru {
        color: #000000 !important;
        font-weight: 700 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-subtotal td {
        font-size: 8.5pt !important;
        font-weight: 700 !important;
        color: #334155 !important;
        background-color: #f8fafc !important;
        box-shadow: inset 0 0 0 1000px #f8fafc !important;
    }

    html body.sedang-cetak .cetak-area .cetak-total td {
        font-size: 9.5pt !important;
        font-weight: 800 !important;
        color: #000000 !important;
        background-color: #d6e6ff !important;
        box-shadow: inset 0 0 0 1000px #d6e6ff !important;
        border-top: 2px solid #60a5fa !important;
    }

    html body.sedang-cetak .cetak-area .cetak-tabel td.cetak-hijau {
        color: #000000 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-grand {
        margin-top: 4px !important;
    }

    html body.sedang-cetak .cetak-area .cetak-grand .cetak-total td {
        font-size: 10pt !important;
        color: #ffffff !important;
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border-color: #1d4ed8 !important;
    }

    html body.sedang-cetak .cetak-area .c-tengah {
        text-align: center !important;
    }

    html body.sedang-cetak .cetak-area .c-kanan {
        text-align: right !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ttd {
        display: flex !important;
        justify-content: space-between !important;
        margin-top: 28px !important;
        padding: 0 24px !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ttd-kolom {
        min-width: 200px !important;
        text-align: center !important;
        font-size: 9.5pt !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ttd-garis {
        margin-top: 60px !important;
        font-weight: 600 !important;
    }

    html body.sedang-cetak .cetak-area .cetak-ttd-kolom {
        width: auto !important;
    }
}
</style>