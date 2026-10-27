 <template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Laporan Armada</h1>
                <p>Pendapatan, pengeluaran, dan pendapatan bersih dari gabungan perjalanan dan servis.</p>
            </div>
            <div class="header-actions no-print">
                <button class="btn-secondary" @click="exportCsv" :disabled="dataFilter.length === 0 && servisFilter.length === 0">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 21h14"/></svg>
                    Export EXCEL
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
                        Sopir Tetap: <strong>{{ armadaSekarang.nama_sopir }}</strong>
                    </span>
                </div>
            </div>
            <div class="identity-period">
                <span class="identity-period-label">Periode Laporan</span>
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

        <!-- Ringkasan keuangan: pemasukan - pengeluaran = pendapatan bersih -->
        <section class="money-grid">
            <div class="money-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 7l3-3h11"/><circle cx="16.5" cy="13.5" r="1.2"/></svg>
                    </span>
                    <span class="stat-label">Pemasukan</span>
                </div>
                <strong class="money-value">{{ formatRupiah(ringkas.ongkos) }}</strong>
                <span class="stat-sub">Ongkos mobil dari {{ ringkas.trip }} perjalanan</span>
            </div>

            <div class="money-card money-out">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg>
                    </span>
                    <span class="stat-label">Pengeluaran</span>
                </div>
                <strong class="money-value">{{ formatRupiah(ringkas.pengeluaran) }}</strong>
                <div class="money-lines">
                    <span>Uang Jalan <b>{{ formatRupiah(ringkas.uj) }}</b></span>
                    <span>Biaya Servis <b>{{ formatRupiah(ringkas.servis) }}</b></span>
                </div>
            </div>

            <div class="money-card money-net" :class="{ negatif: ringkas.bersih < 0 }">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/></svg>
                    </span>
                    <span class="stat-label">Pendapatan Bersih</span>
                </div>
                <strong class="money-value">{{ formatRupiah(ringkas.bersih) }}</strong>
                <span class="stat-sub">
                    <template v-if="ringkas.bersih < 0">Pengeluaran lebih besar dari pemasukan</template>
                    <template v-else>Margin {{ ringkas.margin }}% dari pemasukan</template>
                </span>
            </div>
        </section>

        <!-- Angka pendukung -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <span class="stat-label">Total Perjalanan</span>
                </div>
                <strong class="stat-value">{{ ringkas.trip }}  Ritase</strong>
            </div>
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/></svg>
                    </span>
                    <span class="stat-label">Total Tonase</span>
                </div>
                <strong class="stat-value">{{ formatNumber(ringkas.tonase) || 0 }} Kg</strong>
            </div>
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.4 2.4-2.6-.6-.6-2.6z"/></svg>
                    </span>
                    <span class="stat-label">Jumlah Servis</span>
                </div>
                <strong class="stat-value">{{ ringkas.jumlahServis }}  Servis</strong>
            </div>
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg>
                    </span>
                    <span class="stat-label">Pendapatan Sebelum Servis</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.pendTrip) }}</strong>
                <span class="stat-sub">Ongkos Dikurangi Uang Jalan</span>
            </div>
        </section>

        <!-- Rincian -->
        <section class="breakdown-grid">
            <div class="panel">
                <h3 class="panel-title">Cara Menghitung Pendapatan Bersih</h3>
                <div class="flow">
                    <div class="flow-row">
                        <span class="flow-op plus">+</span>
                        <div class="flow-text">
                            <span class="flow-name">Ongkos Mobil</span>
                            <small>{{ ringkas.trip }} Perjalanan</small>
                        </div>
                        <strong class="flow-val">{{ formatRupiah(ringkas.ongkos) }}</strong>
                    </div>
                    <div class="flow-row">
                        <span class="flow-op minus">−</span>
                        <div class="flow-text">
                            <span class="flow-name">Uang Jalan</span>
                            <small>Diberikan ke sopir</small>
                        </div>
                        <strong class="flow-val">{{ formatRupiah(ringkas.uj) }}</strong>
                    </div>
                    <div class="flow-row subtotal">
                        <span class="flow-op equal">=</span>
                        <div class="flow-text">
                            <span class="flow-name">Pendapatan Perjalanan</span>
                            <small>Sama dengan total di History Mobil</small>
                        </div>
                        <strong class="flow-val">{{ formatRupiah(ringkas.pendTrip) }}</strong>
                    </div>
                    <div class="flow-row">
                        <span class="flow-op minus">−</span>
                        <div class="flow-text">
                            <span class="flow-name">Biaya Servis</span>
                            <small>Barang {{ formatRupiah(ringkas.servisBarang) }} + jasa {{ formatRupiah(ringkas.servisJasa) }}</small>
                        </div>
                        <strong class="flow-val">{{ formatRupiah(ringkas.servis) }}</strong>
                    </div>
                    <div class="flow-row total" :class="{ negatif: ringkas.bersih < 0 }">
                        <span class="flow-op equal">=</span>
                        <div class="flow-text">
                            <span class="flow-name">Pendapatan Bersih</span>
                            <small>Setelah uang jalan dan servis</small>
                        </div>
                        <strong class="flow-val">{{ formatRupiah(ringkas.bersih) }}</strong>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3 class="panel-title">Pendapatan per Muatan</h3>
                <div v-if="perMuatan.length" class="bar-list">
                    <div v-for="m in perMuatan" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name">{{ m.nama }} <small>· {{ m.jumlah }} Ritase</small></span>
                            <span class="bar-val" :class="{ 'text-red': m.nilai < 0 }">{{ formatRupiah(m.nilai) }}</span>
                        </div>
                        
                        <div class="bar-track"><div class="bar-fill" :style="{ width: m.persen + '%' }"></div></div>
                    </div>
                </div>
                <p v-else class="panel-empty">Belum ada perjalanan pada periode ini.</p>
                <p v-if="perMuatan.length" class="panel-note">Ongkos dikurangi uang jalan, sebelum biaya servis.</p>
            </div>

            <div class="panel">
                <h3 class="panel-title">Uang jalan per sumber</h3>
                <div v-if="perSumber.length" class="bar-list">
                    <div v-for="m in perSumber" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name">{{ m.nama }} <small>· {{ m.jumlah }} Ritase</small></span>
                            <span class="bar-val">{{ formatRupiah(m.nilai) }}</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill bar-light" :style="{ width: m.persen + '%' }"></div></div>
                    </div>
                </div>
                <p v-else class="panel-empty">Belum ada perjalanan pada periode ini.</p>
            </div>

            <div class="panel">
                <h3 class="panel-title">Biaya servis per kategori</h3>
                <div v-if="perKategori.length" class="bar-list">
                    <div v-for="m in perKategori" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name">{{ m.nama }} <small>· {{ m.jumlah }} Servis</small></span>
                            <span class="bar-val">{{ formatRupiah(m.nilai) }}</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill bar-amber" :style="{ width: m.persen + '%' }"></div></div>
                    </div>
                </div>
                <p v-else class="panel-empty">Belum ada servis pada periode ini.</p>
            </div>
        </section>

        <!-- Tabel -->
        <div class="main-card">
            <!-- Rekap per bulan: gabungan perjalanan + servis -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rekap per Bulan {{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }}
                </div>
                <div class="table-responsive">
                    <table class="history-table table-bulan">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th class="num">Perjalanan</th>
                                <th class="num">Servis</th>
                                <th class="num">Pemasukan</th>
                                <th class="num">Uang Jalan</th>
                                <th class="num">Biaya Servis</th>
                                <th class="num">Pendapatan Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="b in perBulan" :key="b.key">
                                <td class="font-bold">{{ b.label }}</td>
                                <td class="num">{{ b.trip }}</td>
                                <td class="num">{{ b.jumlahServis }}</td>
                                <td class="font-bold num">{{ formatRupiah(b.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(b.uj) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(b.servis) }}</td>
                                <td class="font-bold num" :class="b.bersih < 0 ? 'text-red' : 'text-green'">{{ formatRupiah(b.bersih) }}</td>
                            </tr>
                            <tr v-if="perBulan.length === 0 && siapTampil">
                                <td colspan="7" class="empty-state">Tidak ada data pada periode ini.</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="perBulan.length">
                            <tr>
                                <td>Total</td>
                                <td class="num">{{ ringkas.trip }}</td>
                                <td class="num">{{ ringkas.jumlahServis }}</td>
                                <td class="num">{{ formatRupiah(ringkas.ongkos) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.uj) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.servis) }}</td>
                                <td class="num" :class="{ 'text-red': ringkas.bersih < 0 }">{{ formatRupiah(ringkas.bersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian perjalanan -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rincian Perjalanan · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Rute</th>
                                <th>Muatan</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos Mobil</th>
                                <th class="num">Uang Jalan</th>
                                <th>Sumber Uang Jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataFilter" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.nama_sopir || armadaSekarang.nama_sopir || '-' }}</td>
                                <td class="font-bold">{{ item.asal }} <span class="arrow">→</span> {{ item.tujuan }}</td>
                                <td><span class="chip">{{ item.muatan }}</span></td>
                                <td class="num">{{ formatNumber(item.tonase) || 0 }} Kg</td>
                                <td class="font-bold num">{{ formatRupiah(item.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.uang_jalan) }}</td>
                                <td class="col-sumber">{{ item.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green num">{{ formatRupiah(pendapatanTrip(item)) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="dataFilter.length === 0 && siapTampil">
                                <td colspan="11" class="empty-state">Tidak ada perjalanan pada periode ini.</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataFilter.length">
                            <tr>
                                <td colspan="5">Total</td>
                                <td class="num">{{ formatNumber(ringkas.tonase) || 0 }} Kg</td>
                                <td class="num">{{ formatRupiah(ringkas.ongkos) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.uj) }}</td>
                                <td></td>
                                <td class="num">{{ formatRupiah(ringkas.pendTrip) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian servis -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rincian Servis · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Kategori</th>
                                <th>Deskripsi & perbaikan</th>
                                <th class="num">Harga Barang</th>
                                <th class="num">Tarif Jasa</th>
                                <th class="num">Total Biaya</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in servisFilter" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.nama_sopir || armadaSekarang.nama_sopir || '-' }}</td>
                                <td><span class="chip">{{ item.kategori }}</span></td>
                                <td class="cell-desc">{{ item.deskripsi }}</td>
                                <td class="font-bold num">{{ formatRupiah(item.harga_barang) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.tarif_jasa) }}</td>
                                <td class="font-bold text-red num">{{ formatRupiah(totalServis(item)) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="servisFilter.length === 0 && siapTampil">
                                <td colspan="9" class="empty-state">Tidak ada servis pada periode ini.</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="servisFilter.length">
                            <tr>
                                <td colspan="5">Total</td>
                                <td class="num">{{ formatRupiah(ringkas.servisBarang) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.servisJasa) }}</td>
                                <td class="num">{{ formatRupiah(ringkas.servis) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/></svg>
                <span>Laporan ini otomatis menggabungkan History Mobil dan Rekap Servis berdasarkan plat nomor yang sama. Pendapatan bersih = ongkos mobil − uang jalan − biaya servis.</span>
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
let globalServis = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();

// ===== URL bersih: /armada/:id/laporan, yang dibaca adalah id armada =====
const getIdFromRoute = () => String(route.params.id ?? '').trim();

const samaPlat = (a, b) => (a || '').toString().trim().toLowerCase() === (b || '').toString().trim().toLowerCase();

const getCachedArmada = (id) => {
    if (!globalArmadas) return { id, nama_armada: '', plat_nomor: '', nama_sopir: '' };
    return globalArmadas.find(a => String(a.id) === id)
        || { id, nama_armada: 'Tidak Ditemukan', plat_nomor: '', nama_sopir: '-' };
};
const getCachedHistory = (id) => {
    if (!globalHistory) return [];
    const plat = getCachedArmada(id).plat_nomor;
    return plat ? globalHistory.filter(h => h.nopol && samaPlat(h.nopol, plat)) : [];
};
const getCachedServis = (id) => {
    if (!globalServis) return [];
    const plat = getCachedArmada(id).plat_nomor;
    return plat ? globalServis.filter(s => s.nopol && samaPlat(s.nopol, plat)) : [];
};

// --- STATE (langsung dari cache, tanpa kedipan) ---
const currentId = getIdFromRoute();
const armadaSekarang = ref(getCachedArmada(currentId));
const dataHistory = ref(getCachedHistory(currentId));
const dataServis = ref(getCachedServis(currentId));
const siapTampil = ref(!!globalHistory && !!globalServis);

const fetchData = async (forceRefresh = false) => {
    const idParam = getIdFromRoute();
    if (!idParam) return;
    if (!globalArmadas || !globalHistory || !globalServis || forceRefresh) {
        try {
            const [resArmada, resHistory, resServis] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/history-mobil'),
                axios.get('/api/rekap-servis')
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            globalServis = resServis.data;
            const id = getIdFromRoute();
            armadaSekarang.value = getCachedArmada(id);
            dataHistory.value = getCachedHistory(id);
            dataServis.value = getCachedServis(id);
            siapTampil.value = true;
        } catch (error) {
            console.error('Gagal sinkron data laporan:', error);
        }
    }
};

// Klik armada lain di sidebar -> langsung ganti dari cache
watch(() => route.params.id, () => {
    const baru = getIdFromRoute();
    if (globalArmadas) armadaSekarang.value = getCachedArmada(baru);
    if (globalHistory) dataHistory.value = getCachedHistory(baru);
    if (globalServis) dataServis.value = getCachedServis(baru);
    fetchData();
});

// Sidebar mengirim kedua nama event ini saat armada ditambah/diubah/dihapus
const handleUpdate = () => fetchData(true);
onMounted(() => {
    fetchData(true);
    window.addEventListener('armadaUpdated', handleUpdate);
    window.addEventListener('armada-updated', handleUpdate);
});
onUnmounted(() => {
    window.removeEventListener('armadaUpdated', handleUpdate);
    window.removeEventListener('armada-updated', handleUpdate);
});

// ===== Filter periode =====
const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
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

const dalamPeriode = (item) => {
    const t = (item.tanggal || '').toString().slice(0, 10);
    if (dari.value && t < dari.value) return false;
    if (sampai.value && t > sampai.value) return false;
    return true;
};
const urutkan = (list) => [...list].sort((a, b) => {
    const ta = (a.tanggal || '').toString().slice(0, 10);
    const tb = (b.tanggal || '').toString().slice(0, 10);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return (Number(a.id) || 0) - (Number(b.id) || 0);
});

const dataFilter = computed(() => urutkan(dataHistory.value.filter(dalamPeriode)));
const servisFilter = computed(() => urutkan(dataServis.value.filter(dalamPeriode)));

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

// ===== Perhitungan keuangan =====
const num = (v) => Number(v) || 0;

const pendapatanTrip = (i) => num(i.ongkos) - num(i.uang_jalan);
const totalServis = (s) => num(s.total) || (num(s.harga_barang) + num(s.tarif_jasa));

const ringkas = computed(() => {
    const t = dataFilter.value;
    const s = servisFilter.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);

    const ongkos = jumlah(t, i => num(i.ongkos));
    const uj = jumlah(t, i => num(i.uang_jalan));
    const servis = jumlah(s, totalServis);
    const pengeluaran = uj + servis;
    const bersih = ongkos - pengeluaran;

    return {
        trip: t.length,
        tonase: jumlah(t, i => num(i.tonase)),
        ongkos,
        uj,
        pendTrip: ongkos - uj,
        jumlahServis: s.length,
        servisBarang: jumlah(s, i => num(i.harga_barang)),
        servisJasa: jumlah(s, i => num(i.tarif_jasa)),
        servis,
        pengeluaran,
        bersih,
        margin: ongkos ? Math.round((bersih / ongkos) * 100) : 0
    };
});

// Rekap per bulan: perjalanan dan servis digabung per bulan
const perBulan = computed(() => {
    const map = {};
    const ambil = (tgl) => {
        const k = (tgl || '').toString().slice(0, 7);
        if (!/^\d{4}-\d{2}$/.test(k)) return null;
        if (!map[k]) {
            const [y, m] = k.split('-');
            map[k] = { key: k, label: `${NAMA_BULAN[parseInt(m, 10) - 1]} ${y}`, trip: 0, jumlahServis: 0, ongkos: 0, uj: 0, servis: 0 };
        }
        return map[k];
    };
    dataFilter.value.forEach(i => {
        const b = ambil(i.tanggal); if (!b) return;
        b.trip += 1; b.ongkos += num(i.ongkos); b.uj += num(i.uang_jalan);
    });
    servisFilter.value.forEach(s => {
        const b = ambil(s.tanggal); if (!b) return;
        b.jumlahServis += 1; b.servis += totalServis(s);
    });
    return Object.values(map)
        .map(b => ({ ...b, bersih: b.ongkos - b.uj - b.servis }))
        .sort((a, b) => a.key.localeCompare(b.key));
});

// Pengelompokan untuk grafik batang
const kelompok = (list, keyFn, valFn) => {
    const map = {};
    list.forEach(i => {
        const k = keyFn(i) || 'Lainnya';
        map[k] = map[k] || { nama: k, jumlah: 0, nilai: 0 };
        map[k].jumlah += 1;
        map[k].nilai += valFn(i);
    });
    const arr = Object.values(map).sort((a, b) => b.nilai - a.nilai);
    const max = Math.max(...arr.map(x => Math.abs(x.nilai)), 0);
    return arr.map(x => ({ ...x, persen: max > 0 ? Math.max(4, Math.round((Math.abs(x.nilai) / max) * 100)) : 0 }));
};
const perMuatan = computed(() => kelompok(dataFilter.value, i => i.muatan, pendapatanTrip));
const perSumber = computed(() => kelompok(dataFilter.value, i => i.sumber_uang_jalan, i => num(i.uang_jalan)));
const perKategori = computed(() => kelompok(servisFilter.value, s => s.kategori, totalServis));

// ===== Cetak & Export =====
const cetak = () => {
    const judulAsli = document.title;
    const namaArmada = armadaSekarang.value.nama_armada || armadaSekarang.value.plat_nomor || 'Laporan';
    document.title = namaArmada;

    const kembalikanJudul = () => {
        document.title = judulAsli;
        window.removeEventListener('afterprint', kembalikanJudul);
    };

    window.addEventListener('afterprint', kembalikanJudul);
    window.print();
};

const exportCsv = () => {
    const esc = (v) => (v ?? '').toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const r = ringkas.value;
    const a = armadaSekarang.value;
    const num = (v) => Number(v) || 0;
    const fmtRp = (v) => 'Rp ' + num(v).toLocaleString('id-ID');
    const fmtDate = (tgl) => {
        if (!tgl) return '-';
        const s = tgl.toString().slice(0, 10).split('-');
        return s.length < 3 ? tgl : `${s[2]}/${s[1]}/${s[0]}`;
    };
    const fmtNum = (v) => (v == null || v === '') ? '0' : num(v).toLocaleString('id-ID');

    const COLS = 11;

    let html = `<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
    <head>
    <meta charset="UTF-8">
    <!--[if gte mso 9]>
    <xml>
      <x:ExcelWorkbook>
        <x:ExcelWorksheets>
          <x:ExcelWorksheet>
            <x:Name>Laporan Armada</x:Name>
            <x:WorksheetOptions>
              <x:DisplayGridlines/>
            </x:WorksheetOptions>
          </x:ExcelWorksheet>
        </x:ExcelWorksheets>
      </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <style>
      table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
      td, th { border: 1px solid #94a3b8; padding: 6px 10px; vertical-align: middle; }
      .title { font-size: 20pt; font-weight: bold; color: #1e3a8a; text-align: center; border: none; padding-top: 6px; }
      .subtitle { font-size: 11pt; color: #475569; text-align: center; border: none; padding-bottom: 6px; }
      .section { background: #1d4ed8; color: #ffffff; font-weight: bold; font-size: 12pt; letter-spacing: .3px; }
      .header { background: #dbeafe; color: #1e3a8a; font-weight: bold; text-align: center; }
      .total { background: #dbeafe; color: #1e3a8a; font-weight: bold; }
      .label { background: #f1f5f9; font-weight: bold; }
      .info-label { background: #f1f5f9; font-weight: bold; }
      .num { text-align: right; }
      .center { text-align: center; }
      .money-in { color: #1d4ed8; font-weight: bold; }
      .money-out { color: #c2410c; font-weight: bold; }
      .money-net { color: #15803d; font-weight: bold; }
      .money-net-neg { color: #be123c; font-weight: bold; }
      .empty { color: #94a3b8; font-style: italic; text-align: center; }
      .gap td { border: none !important; height: 10px; }
    </style>
    </head>
    <body>
    <table>
    `;

    // ---------- Judul ----------
    html += `<tr><td colspan="${COLS}" class="title">LAPORAN ARMADA</td></tr>`;
    html += `<tr><td colspan="${COLS}" class="subtitle">Pendapatan, pengeluaran, dan pendapatan bersih dari gabungan perjalanan dan servis</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Identitas Armada ----------
    html += `<tr><td colspan="${COLS}" class="section">IDENTITAS ARMADA</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Nama Armada</td><td colspan="${COLS - 3}">${esc(a.nama_armada || '-')}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Plat Nomor</td><td colspan="${COLS - 3}">${esc(a.plat_nomor || '-')}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Sopir Tetap</td><td colspan="${COLS - 3}">${esc(a.nama_sopir || '-')}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Periode Laporan</td><td colspan="${COLS - 3}">${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Ringkasan Keuangan ----------
    html += `<tr><td colspan="${COLS}" class="section">RINGKASAN KEUANGAN</td></tr>`;
    html += `<tr><td colspan="5" class="label">Pemasukan (Ongkos Mobil)</td><td colspan="6" class="money-in num">${esc(fmtRp(r.ongkos))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Uang Jalan</td><td colspan="6" class="money-out num">${esc(fmtRp(r.uj))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Biaya Servis</td><td colspan="6" class="money-out num">${esc(fmtRp(r.servis))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Total Pengeluaran</td><td colspan="6" class="money-out num">${esc(fmtRp(r.pengeluaran))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Pendapatan Bersih</td><td colspan="6" class="${r.bersih < 0 ? 'money-net-neg' : 'money-net'} num">${esc(fmtRp(r.bersih))}</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rekap per Bulan ----------
    html += `<tr><td colspan="${COLS}" class="section">REKAP PER BULAN</td></tr>`;
    html += `<tr>
      <th class="header">Bulan</th>
      <th class="header">Perjalanan</th>
      <th class="header">Servis</th>
      <th class="header">Pemasukan</th>
      <th class="header">Uang Jalan</th>
      <th class="header">Biaya Servis</th>
      <th class="header">Pendapatan Bersih</th>
      <th colspan="${COLS - 7}" class="header"></th>
    </tr>`;
    if (perBulan.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada data pada periode ini.</td></tr>`;
    } else {
        perBulan.value.forEach(b => {
            html += `<tr>
              <td class="label">${esc(b.label)}</td>
              <td class="center">${b.trip}</td>
              <td class="center">${b.jumlahServis}</td>
              <td class="money-in num">${esc(fmtRp(b.ongkos))}</td>
              <td class="money-out num">${esc(fmtRp(b.uj))}</td>
              <td class="money-out num">${esc(fmtRp(b.servis))}</td>
              <td class="${b.bersih < 0 ? 'money-net-neg' : 'money-net'} num">${esc(fmtRp(b.bersih))}</td>
              <td colspan="${COLS - 7}"></td>
            </tr>`;
        });
        html += `<tr class="total">
          <td>Total</td>
          <td class="center">${r.trip}</td>
          <td class="center">${r.jumlahServis}</td>
          <td class="num">${esc(fmtRp(r.ongkos))}</td>
          <td class="num">${esc(fmtRp(r.uj))}</td>
          <td class="num">${esc(fmtRp(r.servis))}</td>
          <td class="num">${esc(fmtRp(r.bersih))}</td>
          <td colspan="${COLS - 7}"></td>
        </tr>`;
    }
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rincian Perjalanan ----------
    html += `<tr><td colspan="${COLS}" class="section">RINCIAN PERJALANAN · ${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr>
      <th class="header">No</th>
      <th class="header">Tanggal</th>
      <th class="header">Sopir</th>
      <th class="header">Rute</th>
      <th class="header">Muatan</th>
      <th class="header">Tonase (Kg)</th>
      <th class="header">Ongkos Mobil</th>
      <th class="header">Uang Jalan</th>
      <th class="header">Sumber Uang Jalan</th>
      <th class="header">Pendapatan</th>
      <th class="header">Keterangan</th>
    </tr>`;
    if (dataFilter.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada perjalanan pada periode ini.</td></tr>`;
    } else {
        dataFilter.value.forEach((i, idx) => {
            html += `<tr>
              <td class="center">${idx + 1}</td>
              <td class="center">${esc(fmtDate(i.tanggal))}</td>
              <td>${esc(i.nama_sopir || a.nama_sopir || '-')}</td>
              <td>${esc(i.asal)} → ${esc(i.tujuan)}</td>
              <td class="center">${esc(i.muatan)}</td>
              <td class="num">${esc(fmtNum(i.tonase))}</td>
              <td class="money-in num">${esc(fmtRp(i.ongkos))}</td>
              <td class="money-out num">${esc(fmtRp(i.uang_jalan))}</td>
              <td>${esc(i.sumber_uang_jalan || '-')}</td>
              <td class="money-net num">${esc(fmtRp(pendapatanTrip(i)))}</td>
              <td>${esc(i.keterangan || '-')}</td>
            </tr>`;
        });
        html += `<tr class="total">
          <td colspan="5">Total</td>
          <td class="num">${esc(fmtNum(r.tonase))}</td>
          <td class="num">${esc(fmtRp(r.ongkos))}</td>
          <td class="num">${esc(fmtRp(r.uj))}</td>
          <td></td>
          <td class="num">${esc(fmtRp(r.pendTrip))}</td>
          <td></td>
        </tr>`;
    }
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rincian Servis ----------
    html += `<tr><td colspan="${COLS}" class="section">RINCIAN SERVIS · ${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr>
      <th class="header">No</th>
      <th class="header">Tanggal</th>
      <th class="header">Sopir</th>
      <th class="header">Kategori</th>
      <th class="header">Deskripsi &amp; Perbaikan</th>
      <th class="header">Harga Barang</th>
      <th class="header">Tarif Jasa</th>
      <th class="header">Total Biaya</th>
      <th class="header">Keterangan</th>
      <th colspan="${COLS - 9}" class="header"></th>
    </tr>`;
    if (servisFilter.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada servis pada periode ini.</td></tr>`;
    } else {
        servisFilter.value.forEach((s, idx) => {
            html += `<tr>
              <td class="center">${idx + 1}</td>
              <td class="center">${esc(fmtDate(s.tanggal))}</td>
              <td>${esc(s.nama_sopir || a.nama_sopir || '-')}</td>
              <td class="center">${esc(s.kategori)}</td>
              <td>${esc(s.deskripsi)}</td>
              <td class="money-in num">${esc(fmtRp(s.harga_barang))}</td>
              <td class="money-out num">${esc(fmtRp(s.tarif_jasa))}</td>
              <td class="money-out num">${esc(fmtRp(totalServis(s)))}</td>
              <td>${esc(s.keterangan || '-')}</td>
              <td colspan="${COLS - 9}"></td>
            </tr>`;
        });
        html += `<tr class="total">
          <td colspan="5">Total</td>
          <td class="num">${esc(fmtRp(r.servisBarang))}</td>
          <td class="num">${esc(fmtRp(r.servisJasa))}</td>
          <td class="num">${esc(fmtRp(r.servis))}</td>
          <td></td>
          <td colspan="${COLS - 9}"></td>
        </tr>`;
    }

    html += `</table></body></html>`;

    const blob = new Blob(['\ufeff', html], {
        type: 'application/vnd.ms-excel;charset=utf-8;'
    });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `laporan-${(a.plat_nomor || 'armada').replace(/\s+/g, '')}.xls`;
    link.click();
    URL.revokeObjectURL(url);
};
</script>

<!-- Saat dicetak: sembunyikan sidebar -->
<style>
@media print {
    /* 1. Setup Halaman dan Margin */
    @page {
        size: landscape;
        margin: 0.8cm;
    }

    /* 2. Reset Total untuk Cetak (Hapus Margin/Padding Web) */
    html, body, main, .container, .mx-auto, .max-w-7xl, .p-4, .p-6, .px-4, div {
        height: auto !important;
        min-height: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: #ffffff !important;
    }

    /* 3. Reset Global Warna & Border Hitam Pekat */
    * {
        color: #000000 !important;
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        text-shadow: none !important;
        -webkit-print-color-adjust: exact !important; 
        print-color-adjust: exact !important;
        box-sizing: border-box !important;
    }

    /* 4. MENGHILANGKAN HALAMAN KOSONG */
    .card-summary, .rounded-xl, div[class*="card"] {
        width: 100% !important;
        margin: 0 0 10px 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        break-inside: auto !important;
        page-break-inside: auto !important;
    }

    /* 5. Pengaturan Tabel Agar Rapat dan Sejajar */
    table {
        border-collapse: collapse !important;
        width: 100% !important;
        max-width: 100% !important;
        margin-bottom: 12px !important;
        page-break-inside: auto !important;
    }

    tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }
    
    thead { display: table-header-group !important; }
    tfoot { display: table-row-group !important; }
    
    table, th, td {
        border: 1px solid #000000 !important;
        word-wrap: break-word !important; 
    }
    
    th, td {
        padding: 4px 6px !important;
        font-size: 9pt !important;
    }

    /* KUNCI PERUBAHAN: Membuat Judul Tabel (Header) Rata Tengah */
    th {
        text-align: center !important;
        vertical-align: middle !important;
    }

    /* 6. Hilangkan pembungkus scroll */
    .overflow-x-auto, 
    .table-responsive, 
    .overflow-auto {
        overflow: visible !important;
        overflow-x: visible !important;
    }

    /* 7. Format Badge / Label */
    .badge, .bg-blue-100, .rounded-full {
        background-color: transparent !important;
        border: none !important;
        padding: 0 !important;
        color: #000000 !important;
        font-weight: bold !important;
    }

    /* 8. Sembunyikan Tombol, Navigasi, dan Elemen Web Lainnya */
    .no-print, button, .navbar, nav, footer, .header-controls {
        display: none !important;
    }

    /* ===== RAPIKAN & BERIKAN KOTAK PADA BAGIAN RINGKASAN ===== */
    .page-container { font-size: 9pt !important; }

    /* Header */
    .page-header { margin: 0 0 8px !important; }
    .header-text h1 { font-size: 16pt !important; margin: 0 0 2px !important; }
    .header-text p { font-size: 9pt !important; margin: 0 !important; }

    /* Identitas armada */
    .identity-card {
        display: flex !important; align-items: center !important; gap: 12px !important;
        border: 1px solid #000 !important; border-radius: 6px !important;
        padding: 8px 12px !important; margin: 0 0 8px !important;
        break-inside: avoid !important;
    }
    .identity-tile {
        width: 34px !important; height: 34px !important; flex: none !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        border: 1px solid #000 !important; border-radius: 8px !important;
    }
    .ico-lg { width: 20px !important; height: 20px !important; }
    .identity-main { flex: 1 !important; width: auto !important; min-width: 0 !important; }
    .identity-main h2 { font-size: 13pt !important; margin: 0 0 4px !important; }
    .identity-meta { display: flex !important; align-items: center !important; gap: 10px !important; }
    .identity-card .badge-nopol {
        border: 1px solid #000 !important; border-radius: 4px !important;
        padding: 1px 8px !important; font-size: 9pt !important;
    }
    .identity-sopir { display: inline-flex !important; align-items: center !important; gap: 4px !important; font-size: 9pt !important; }
    .identity-period {
        width: auto !important; flex: none !important; text-align: right !important;
        border-left: 1px solid #000 !important; border-radius: 0 !important;
        padding: 0 0 0 12px !important;
    }
    .identity-period-label { font-size: 8pt !important; }
    .identity-period strong { font-size: 10pt !important; }

    /* Tiga kartu keuangan (Pemasukan, Pengeluaran, Pendapatan Bersih) */
    .money-grid {
        display: grid !important; grid-template-columns: repeat(3, 1fr) !important;
        gap: 8px !important; margin: 0 0 8px !important;
    }
    
    /* MEMBUAT SEMUA KARTU KEUANGAN MEMILIKI KOTAK */
    div.money-card {
        width: auto !important; padding: 8px 10px !important; margin: 0 !important;
        border: 1px solid #000000 !important; /* INI KUNCI AGAR BERBINGKAI KOTAK */
        border-radius: 6px !important; 
        display: flex !important; flex-direction: column !important;
        gap: 3px !important; break-inside: avoid !important;
        background-color: #ffffff !important;
    }
    
    /* Khusus kotak Pendapatan Bersih dibikin lebih tebal */
    div.money-card.money-net { border: 2px solid #000000 !important; }
    
    .money-value { font-size: 14pt !important; font-weight: bold !important; }
    .money-lines { display: flex !important; flex-direction: column !important; gap: 1px !important; font-size: 8pt !important; }
    .stat-label { font-size: 10pt !important; }   /* ← DIPERBESAR dari 8pt */
    .stat-sub { font-size: 7.5pt !important; }

    /* Ikon pada kartu: kecil, garis hitam */
    .card-head { display: flex !important; align-items: center !important; gap: 6px !important; }
    .card-ico {
        width: 18px !important; height: 18px !important; flex: none !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        border: 1px solid #000 !important; border-radius: 5px !important;
    }
    .card-ico svg { width: 11px !important; height: 11px !important; }

    /* Angka pendukung (Total perjalanan, Total tonase, Jumlah servis, dll) */
    .stats-grid {
        display: grid !important; grid-template-columns: repeat(4, 1fr) !important;
        gap: 8px !important; margin: 0 0 8px !important;
    }
    
    /* MEMBUAT SEMUA KARTU STATISTIK KECIL MEMILIKI KOTAK */
    div.stat-card {
        width: auto !important; padding: 6px 10px !important; margin: 0 !important;
        border: 1px solid #000000 !important; /* INI KUNCI AGAR BERBINGKAI KOTAK */
        border-radius: 6px !important; 
        display: flex !important; flex-direction: column !important;
        gap: 2px !important; break-inside: avoid !important;
        background-color: #ffffff !important;
    }
    .stat-value { font-size: 11pt !important; font-weight: bold !important; }

    /* Panel rincian: 2 kolom berbingkai */
    .breakdown-grid {
        display: grid !important; grid-template-columns: repeat(2, 1fr) !important;
        gap: 8px !important; margin: 0 0 10px !important;
    }
    .panel {
        width: auto !important; padding: 8px 12px !important; margin: 0 !important;
        border: 1px solid #000 !important; border-radius: 6px !important;
        break-inside: avoid !important; page-break-inside: avoid !important;
        background-color: #ffffff !important;
    }
    .panel-title {
        font-size: 10pt !important; margin: 0 0 6px !important;
        padding: 0 0 0 6px !important; border-left: 3px solid #000 !important;
    }
    .panel-note { margin: 6px 0 0 !important; font-size: 7.5pt !important; }
    .panel-empty { font-size: 8.5pt !important; }


    /* Cara menghitung pendapatan bersih */
    .flow { display: flex !important; flex-direction: column !important; }
    .flow-row {
        display: flex !important; align-items: center !important; gap: 8px !important;
        width: auto !important; padding: 6px 2px !important; margin: 0 !important;
        border: none !important;
        border-bottom: 1px solid #000 !important; /* Garis seragam 1px hitam pekat */
        border-radius: 0 !important;
    }
    .flow-row:last-child { border-bottom: none !important; }
    .flow-row:nth-child(2),
    .flow-row:nth-child(4) {
        border-bottom: 2px solid #000 !important;
    }

    .flow-op {
        width: 18px !important; height: 18px !important; flex: none !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        border: 1px solid #000 !important; border-radius: 50% !important;
        font-size: 9pt !important; font-weight: 800 !important; padding: 0 !important;
    }
    .flow-text { flex: 1 !important; min-width: 0 !important; }
    .flow-name { display: block !important; font-size: 9pt !important; font-weight: 700 !important; }
    .flow-text small { font-size: 7.5pt !important; }
    .flow-val { font-size: 9.5pt !important; white-space: nowrap !important; }
    .flow-row.subtotal {
        border-top: none !important;
        border-bottom: 1px solid #000 !important;
    }
    .flow-row.total {
        border: none !important; 
        border-bottom: 1px solid #000 !important; /* Disamakan 1px */
        border-radius: 0 !important;
        padding: 6px 2px !important; margin-top: 0 !important;
    }
    .flow-row.total .flow-val { font-size: 11pt !important; }

    /* ===== GRAFIK BATANG: Garis panjang-pendek berdasarkan proporsi nilai ===== */
    .bar-list { display: flex !important; flex-direction: column !important; gap: 7px !important; }
    .bar-row { width: auto !important; }
    .bar-head { 
        display: flex !important; justify-content: space-between !important; gap: 8px !important; 
        margin: 0 0 3px !important; font-size: 8.5pt !important; 
    }
    .bar-val { white-space: nowrap !important; font-weight: bold !important; }
    .bar-track {
        display: block !important; width: 100% !important; height: 4px !important;
        border: 1px solid #000000 !important; border-radius: 2px !important; 
        overflow: hidden !important; background: #f5f5f5 !important;
    }
    .bar-fill {
        display: block !important; height: 100% !important;
        background: #1d4ed8 !important; border: none !important; border-radius: 1px !important;
        transition: width 0.3s ease !important;
    }

    /* Catatan bawah */
    .footer-note {
        display: flex !important; align-items: center !important; gap: 6px !important;
        width: auto !important; padding: 5px 8px !important; margin: 0 !important;
        border: 1px solid #888 !important; border-radius: 4px !important; font-size: 8pt !important;
    }
    .footer-note .ico, .identity-sopir .ico { width: 12px !important; height: 12px !important; }

    /* Opsional: mulai tabel di halaman baru supaya ringkasan utuh dalam 1 halaman */
    .main-card { break-before: page !important; page-break-before: always !important; } 
       
    
    /* ===== WARNA PADA KARTU PEMASUKAN, PENGELUARAN, PENDAPATAN BERSIH (SAAT CETAK) ===== */

    /* Pemasukan = biru, teks putih */
    .money-grid > .money-card:first-child,
    .money-grid > .money-card:first-child * {
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .money-grid > .money-card:first-child {
        background-color: #1d4ed8 !important;
        border: 1px solid #1d4ed8 !important;
    }

    /* Pengeluaran = merah, teks putih */
    .money-grid > .money-card.money-out,
    .money-grid > .money-card.money-out * {
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .money-grid > .money-card.money-out {
        background-color: #dc2626 !important;
        border: 1px solid #dc2626 !important;
    }

    /* Pendapatan Bersih = hijau, teks putih (merah jika minus) */
    .money-grid > .money-card.money-net,
    .money-grid > .money-card.money-net * {
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .money-grid > .money-card.money-net {
        background-color: #15803d !important;
        border: 2px solid #15803d !important;
    }
    .money-grid > .money-card.money-net.negatif {
        background-color: #be123c !important;
        border: 2px solid #be123c !important;
    }

    /* Kotak ikon di dalam kartu: transparan putih, garis putih */
    .money-grid > .money-card .card-ico {
        background-color: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid #ffffff !important;
    }
    .money-grid > .money-card .card-ico svg {
        stroke: #ffffff !important;
    }
    
    /* ===== PENGELUARAN: rincian Uang Jalan & Biaya Servis (SAAT CETAK) ===== */
    .money-grid > .money-card.money-out .money-lines {
        background: transparent !important;
        background-color: transparent !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 2px !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        font-size: 8pt !important;
    }
    .money-grid > .money-card.money-out .money-lines span,
    .money-grid > .money-card.money-out .money-lines b {
        background: transparent !important;
        background-color: transparent !important;
        color: #ffffff !important;
    }
    .money-grid > .money-card.money-out .money-lines b {
        font-weight: bold !important;
        margin-left: 4px !important;
    }

    /* ===== JUDUL TABEL 3 TABEL BAWAH: WARNA BIRU DENGAN TEKS PUTIH ===== */
    /* Target thead dari tabel Pendapatan per Muatan, Uang jalan per sumber, Biaya servis */
    .table-wrapper .history-table thead tr th {
        background: #1d4ed8 !important;
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        font-weight: bold !important;
        border: 2px solid #000000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    /* ===== BARIS TOTAL TABEL: latar biru, teks putih (SAAT CETAK) ===== */
    .table-wrapper .history-table tfoot tr td {
        background: #1d4ed8 !important;
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        font-weight: bold !important;
        border: 2px solid #000000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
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
    --danger: #be123c;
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

/* Ringkasan keuangan */
.money-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
.money-card {
    background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--brand); border-radius: 14px;
    padding: 18px 20px; display: flex; flex-direction: column; gap: 6px; min-width: 0;
}
.money-value { font-size: 1.55rem; font-weight: 800; letter-spacing: -0.02em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.money-out { border-left-color: #d97706; }
.money-out .money-value { color: var(--amber); }
.money-lines { display: flex; flex-direction: column; gap: 3px; font-size: 0.8rem; color: var(--muted); }
.money-lines b { color: var(--ink); font-variant-numeric: tabular-nums; margin-left: 4px; }
.money-net { background: var(--brand-dark); border-color: var(--brand-dark); border-left-color: var(--brand-deep); color: #fff; box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6); }
.money-net .stat-label, .money-net .stat-sub { color: rgba(255, 255, 255, 0.85); }
.money-net.negatif { background: var(--danger); border-color: var(--danger); box-shadow: 0 8px 24px -12px rgba(190, 18, 60, 0.6); }

/* Angka pendukung */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 16px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--brand); border-radius: 12px;
    padding: 15px 18px; display: flex; flex-direction: column; gap: 5px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 1.15rem; font-weight: 600; }   /* ← DIPERBESAR dari 0.8rem */
.stat-value { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; }
.stat-sub { font-size: 0.75rem; color: var(--muted); font-weight: 600; }

/* Rincian */
.breakdown-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 16px; }
.panel { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 18px 20px; }
.panel-title { margin: 0 0 14px; font-size: 0.9rem; font-weight: 800; color: var(--brand-deep); padding-left: 10px; border-left: 3px solid var(--brand); }
.panel-empty { margin: 0; color: var(--muted); font-size: 0.88rem; }
.panel-note { margin: 14px 0 0; font-size: 0.76rem; color: var(--muted); }
.bar-list { display: flex; flex-direction: column; gap: 13px; }
.bar-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 6px; font-size: 0.85rem; }
.bar-name { font-weight: 700; }
.bar-name small { color: var(--muted); font-weight: 500; }
.bar-val { font-weight: 700; color: var(--brand-dark); font-variant-numeric: tabular-nums; white-space: nowrap; }
.bar-track { height: 9px; background: var(--brand-soft); border-radius: 999px; overflow: hidden; }
.bar-fill { height: 100%; background: var(--brand); border-radius: 999px; transition: width 0.3s ease; }
.bar-light { background: #60a5fa; }
.bar-amber { background: #f59e0b; }

/* Alur perhitungan */
.flow { display: flex; flex-direction: column; }
.flow-row { display: flex; align-items: center; gap: 12px; padding: 11px 2px; border-bottom: 1px dashed var(--line); }
.flow-row:last-child { border-bottom: none; }
.flow-op {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 0.95rem; line-height: 1;
}
.flow-op.plus { background: var(--brand-soft); color: var(--brand-dark); }
.flow-op.minus { background: #fff7ed; color: var(--amber); }
.flow-op.equal { background: var(--brand-dark); color: #fff; }
.flow-text { flex: 1; min-width: 0; }
.flow-name { display: block; font-weight: 700; font-size: 0.88rem; }
.flow-text small { color: var(--muted); font-size: 0.75rem; }
.flow-val { font-variant-numeric: tabular-nums; font-weight: 800; font-size: 0.95rem; white-space: nowrap; }
.flow-row.subtotal { background: var(--brand-soft); border-radius: 10px; padding: 11px 12px; border-bottom: none; margin: 4px 0; }
.flow-row.total { background: var(--brand-dark); color: #fff; border-radius: 12px; padding: 14px 12px; margin-top: 8px; border-bottom: none; }
.flow-row.total .flow-op { background: #fff; color: var(--brand-dark); }
.flow-row.total small { color: rgba(255, 255, 255, 0.8); }
.flow-row.total .flow-val { font-size: 1.1rem; }
.flow-row.total.negatif { background: var(--danger); }
.flow-row.total.negatif .flow-op { color: var(--danger); }

/* Tabel */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); gap: 20px; width: 100%; box-sizing: border-box; overflow: hidden;
}
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; }
.table-responsive { width: 100%; overflow-x: auto; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.history-table { width: 100%; min-width: 1300px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table.table-bulan { min-width: 900px; }
.history-table thead th { background: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700; padding: 13px 18px; border-bottom: 1px solid var(--brand-line); white-space: nowrap; }
.history-table td { padding: 13px 18px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background: #f6f9ff; }
.history-table tfoot td { background: var(--brand-soft); font-weight: 800; color: var(--brand-deep); border-top: 1px solid var(--brand-line); border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 240px; max-width: 340px; line-height: 1.45; }
.arrow { color: var(--brand); margin: 0 4px; }
.font-bold { font-weight: 700; }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.text-orange { color: var(--amber); }
.text-green { color: var(--green); }
.text-red { color: var(--danger); }
.history-table tfoot td.text-red { color: var(--danger); }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 34px 20px !important; color: var(--muted); font-weight: 500; }

.footer-note {
    background: var(--brand-soft); padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 10px;
    font-size: 0.83rem; color: var(--brand-deep); border: 1px solid var(--brand-line);
}

/* Responsif */
@media (max-width: 1100px) { .money-grid { grid-template-columns: 1fr; } }
@media (max-width: 1000px) { .breakdown-grid { grid-template-columns: 1fr; } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .identity-period { text-align: left; width: 100%; box-sizing: border-box; }
    .date-range { width: 100%; }
    .date-field { flex: 1; }
    .date-field input { width: 100%; box-sizing: border-box; }
    .money-value { font-size: 1.35rem; }
}

/* Cetak */
@media print {
    .no-print { display: none !important; }
    .page-container { max-width: none !important; width: 100% !important; padding: 0 !important; background: #fff !important; }
    .identity-card, .money-net, .flow-row, .flow-op, .table-title, .history-table thead th, .history-table tfoot td, .bar-fill {
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .identity-card { box-shadow: none; }
    .history-table, .history-table.table-bulan { min-width: 0; }
    .main-card, .panel, .stat-card, .money-card, .table-wrapper { box-shadow: none; break-inside: avoid; }
}



/* WARNA LEBIH JELAS: pemasukan = biru, uang jalan dan biaya servis = merah, pendapatan = hijau */

.page-container {
    --red: #dc2626;
    --red-dark: #b91c1c;
    --red-soft: #fef2f2;
    --red-line: #fecaca;

    --green: #16a34a;
    --green-dark: #15803d;
    --green-soft: #f0fdf4;
    --green-line: #bbf7d0;

    --jasa: #b45309;          /* tarif jasa servis = oranye, sama seperti halaman Rekap Servis */
    --jasa-accent: #d97706;
    --jasa-soft: #fffbeb;

    --muted: #475569;         /* teks pendukung lebih gelap, lebih mudah dibaca */
}

/* ---------- Tiga kartu keuangan ---------- */
/* Pemasukan = biru */
.money-grid .money-card:first-child { background: var(--brand-soft); border-color: var(--brand-line); }
.money-grid .money-card:first-child .money-value { color: var(--brand-dark); }

/* Pengeluaran = merah */
.money-card.money-out { background: var(--red-soft); border-color: var(--red-line); border-left-color: var(--red); }
.money-card.money-out .stat-label { color: var(--red-dark); }
.money-card.money-out .money-value { color: var(--red); }
.money-card.money-out .money-lines b { color: var(--red-dark); }

/* Pendapatan bersih = hijau (jadi merah kalau minus) */
.money-card.money-net {
    background: var(--green-dark);
    border-color: var(--green-dark);
    border-left-color: #166534;
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}
.money-card.money-net.negatif {
    background: var(--danger);
    border-color: var(--danger);
    border-left-color: #9f1239;
    box-shadow: 0 8px 24px -12px rgba(190, 18, 60, 0.6);
}

/* ---------- Angka pendukung ---------- */
.stats-grid .stat-card:nth-child(4) { background: var(--green-soft); border-color: var(--green-line); border-left-color: var(--green); }   /* Pendapatan sebelum servis */
.stats-grid .stat-card:nth-child(4) .stat-label { color: var(--green-dark); }
.stats-grid .stat-card:nth-child(4) .stat-value { color: var(--green-dark); }

/* ---------- Cara menghitung pendapatan bersih ---------- */
.flow-op.plus  { background: #dbeafe; color: var(--brand-dark); }
.flow-op.minus { background: #fee2e2; color: var(--red-dark); }
.flow-op.equal { background: var(--green-dark); color: #fff; }
.flow-op.plus ~ .flow-val  { color: var(--brand-dark); }
.flow-op.minus ~ .flow-val { color: var(--red); }

.flow-row.subtotal { background: var(--green-soft); }
.flow-row.subtotal .flow-val { color: var(--green-dark); }
.flow-row.total { background: var(--green-dark); }
.flow-row.total .flow-op { background: #fff; color: var(--green-dark); }

/* ---------- Grafik batang ---------- */
/* Pendapatan per muatan = hijau */
.breakdown-grid .panel:nth-child(2) .panel-title { border-left-color: var(--green); }
.breakdown-grid .panel:nth-child(2) .bar-track { background: #dcfce7; }
.breakdown-grid .panel:nth-child(2) .bar-fill { background: var(--green); }
.breakdown-grid .panel:nth-child(2) .bar-val { color: var(--green-dark); }
.breakdown-grid .panel:nth-child(2) .bar-val.text-red { color: var(--red); }

/* Uang jalan per sumber = merah muda */
.breakdown-grid .panel:nth-child(3) .panel-title { border-left-color: var(--red); }
.breakdown-grid .panel:nth-child(3) .bar-track { background: #fee2e2; }
.breakdown-grid .panel:nth-child(3) .bar-fill { background: #dc2626; }
.breakdown-grid .panel:nth-child(3) .bar-val { color: var(--red); }

/* Biaya servis per kategori = merah tua */
.breakdown-grid .panel:nth-child(4) .panel-title { border-left-color: var(--red-dark); }
.breakdown-grid .panel:nth-child(4) .bar-track { background: #fee2e2; }
.breakdown-grid .panel:nth-child(4) .bar-fill { background: var(--red); }
.breakdown-grid .panel:nth-child(4) .bar-val { color: var(--red-dark); }

/* ---------- Tabel: isi baris ---------- */
.history-table td { border-bottom-color: #e2e8f0; }
.text-gray { color: #64748b; }

/* Ongkos mobil, pemasukan, dan harga barang = biru */
.history-table tbody td.font-bold.num:not(.text-orange):not(.text-green):not(.text-red) { color: var(--brand-dark); }

/* Uang jalan dan biaya servis = merah */
.history-table tbody td.text-orange { color: var(--red); font-weight: 800; background: var(--red-soft); }
.history-table tbody td.text-red    { color: var(--red); font-weight: 800; background: var(--red-soft); }
/* Pendapatan = hijau */
.history-table tbody td.text-green  { color: var(--green); font-weight: 800; background: var(--green-soft); }
/* Tarif jasa (kolom setelah deskripsi di tabel servis) = oranye */
.history-table tbody td.cell-desc ~ td.text-orange { color: var(--jasa); background: var(--jasa-soft); }

.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-red   { background: #fee2e2; }
.history-table tbody tr:hover td.text-green { background: #dcfce7; }
.history-table tbody tr:hover td.cell-desc ~ td.text-orange { background: #fef3c7; }

/* ---------- Tabel: baris total ---------- */
/* Rekap per bulan: pemasukan biru, uang jalan dan servis merah, pendapatan bersih hijau */
.table-bulan tfoot td:nth-child(4) { color: var(--brand-dark); }
.table-bulan tfoot td:nth-child(5),
.table-bulan tfoot td:nth-child(6) { color: var(--red-dark); background: #fee2e2; }
.table-bulan tfoot td:nth-child(7) { color: var(--green-dark); background: #dcfce7; }
.table-bulan tfoot td:nth-child(7).text-red { color: var(--red-dark); background: #fee2e2; }

/* Rincian perjalanan: ongkos biru, uang jalan merah, pendapatan hijau */
.history-table:not(.table-bulan) tfoot td:nth-child(3):nth-last-child(5) { color: var(--brand-dark); }
.history-table:not(.table-bulan) tfoot td:nth-child(4):nth-last-child(4) { color: var(--red-dark); background: #fee2e2; }
.history-table:not(.table-bulan) tfoot td:nth-child(6):nth-last-child(2) { color: var(--green-dark); background: #dcfce7; }

/* Rincian servis: harga barang biru, tarif jasa oranye, total biaya merah */
.history-table:not(.table-bulan) tfoot td:nth-child(2):nth-last-child(4) { color: var(--brand-dark); }
.history-table:not(.table-bulan) tfoot td:nth-child(3):nth-last-child(3) { color: var(--jasa); background: #fef3c7; }
.history-table:not(.table-bulan) tfoot td:nth-child(4):nth-last-child(2) { color: var(--red-dark); background: #fee2e2; }

/* Label kecil (nopol, muatan, kategori) sedikit lebih tegas */
.badge-nopol { background: #dbeafe; border-color: #93c5fd; color: var(--brand-deep); }
.chip { background: #dbeafe; color: var(--brand-deep); }

/* Warna latar ikut tercetak */
@media print {
    .money-card, .stat-card, .panel, .history-table td, .bar-track {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
/* Sumber uang jalan = hitam pekat */
.history-table tbody td.col-sumber {
    color: #000;
    font-weight: 700;
}

/* Judul kolom tabel = rata tengah */
.history-table thead th {
    text-align: center;
}
.breakdown-grid .panel:nth-child(3) .bar-name { color: #000; }
/* Nomor urut (1, 2, 3, ...) = rata tengah */
.history-table tbody td.text-gray:first-child {
    text-align: center;
}
/* Rekap per bulan: kolom Perjalanan dan Servis = rata tengah */
.table-bulan tbody td:nth-child(2),
.table-bulan tbody td:nth-child(3),
.table-bulan tfoot td:nth-child(2),
.table-bulan tfoot td:nth-child(3) {
    text-align: center;
}
/* Hilangkan latar merah/hijau/oranye di tabel, warna teks tetap */
.history-table tbody td.text-orange,
.history-table tbody td.text-red,
.history-table tbody td.text-green,
.history-table tbody td.cell-desc ~ td.text-orange {
    background: #fff !important;
}

.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-red,
.history-table tbody tr:hover td.text-green,
.history-table tbody tr:hover td.cell-desc ~ td.text-orange {
    background: #f6f9ff !important;
}

/* Baris total kembali ke latar biru muda seperti kolom lainnya */
.history-table tfoot td {
    background: var(--brand-soft) !important;
}

/* Pemasukan = latar biru, teks putih */
.money-grid .money-card:first-child {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}
.money-grid .money-card:first-child .stat-label,
.money-grid .money-card:first-child .stat-sub {
    color: rgba(255, 255, 255, 0.85);
}
.money-grid .money-card:first-child .money-value {
    color: #fff;
}

/* Pengeluaran = latar merah, teks putih */
.money-card.money-out {
    background: var(--red);
    border-color: var(--red);
    border-left-color: var(--red-dark);
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}
.money-card.money-out .stat-label {
    color: rgba(255, 255, 255, 0.85);
}
.money-card.money-out .money-value {
    color: #fff;
}
.money-card.money-out .money-lines {
    color: rgba(255, 255, 255, 0.85);
}
.money-card.money-out .money-lines b {
    color: #fff;
}


/* ===== PEMBATAS KOTAK: border + latar berwarna di semua bagian (hanya di layar) ===== */
@media screen {

    /* Filter periode */
    .filter-bar {
        background: #eaf2ff;
        border: 1.5px solid #93c5fd;
    }

    /* Angka pendukung (kartu kecil). Kartu ke-4 tetap hijau dari aturan sebelumnya */
    .stats-grid .stat-card {
        background: #eef4ff;
        border: 1.5px solid #93c5fd;
        border-left: 5px solid var(--brand);
    }

    /* Panel rincian: biru, hijau, merah sesuai isinya */
    .breakdown-grid .panel {
        background: #f3f8ff;
        border: 1.5px solid #93c5fd;
        box-shadow: 0 1px 2px rgba(30, 58, 138, 0.06);
    }
    .breakdown-grid .panel:nth-child(2) { background: #f0fdf4; border-color: #86efac; }
    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) { background: #fef2f2; border-color: #fca5a5; }

    /* Jalur batang jadi putih supaya kelihatan di atas latar panel */
    .breakdown-grid .panel .bar-track {
        background: #fff;
        box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.1);
    }

    /* Kartu besar yang membungkus semua tabel */
    .main-card {
        background: #eef4ff;
        border: 1.5px solid #93c5fd;
    }

    /* Setiap tabel berbingkai biru yang lebih tegas */
    .table-wrapper {
        background: #fff;
        border: 1.5px solid #60a5fa;
        box-shadow: 0 1px 3px rgba(30, 58, 138, 0.1);
    }

    /* Garis pemisah antar kolom dan antar baris di dalam tabel */
    .history-table th,
    .history-table td {
        border-right: 1px solid #dbe6f5;
    }
    .history-table th:last-child,
    .history-table td:last-child {
        border-right: none;
    }
    .history-table tbody td {
        border-bottom: 1px solid #cfdcf0;
    }

    /* Catatan di bawah */
    .footer-note {
        background: #e0edff;
        border: 1.5px solid #93c5fd;
    }
}


/* ===== IKON PADA KARTU RINGKASAN & ANGKA PENDUKUNG (DIPERBESAR) ===== */
/* Ukuran ikon bisa diatur di sini: ubah angka width/height pada .card-ico dan .card-ico svg */
.card-head {
    display: flex;
    align-items: center;
    gap: 12px;
}
.card-ico {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card-ico svg {
    width: 26px;
    height: 26px;
}

/* Tiga kartu besar (pemasukan, pengeluaran, pendapatan bersih): ikon lebih besar lagi, putih di atas kotak transparan */
.money-card .card-head {
    gap: 14px;
}
.money-card .card-ico {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}
.money-card .card-ico svg {
    width: 32px;
    height: 32px;
}

/* Kartu kecil: ikon biru; kartu ke-4 (pendapatan sebelum servis) hijau */
.stat-card .card-ico {
    background: #dbeafe;
    color: var(--brand-dark);
}
.stats-grid .stat-card:nth-child(4) .card-ico {
    background: #dcfce7;
    color: var(--green-dark);
}

/* Layar kecil: ikon sedikit dikecilkan supaya kartu tidak terlalu tinggi */
@media (max-width: 700px) {
    .card-ico { width: 40px; height: 40px; border-radius: 11px; }
    .card-ico svg { width: 22px; height: 22px; }
    .money-card .card-ico { width: 48px; height: 48px; border-radius: 14px; }
    .money-card .card-ico svg { width: 27px; height: 27px; }
}



@media screen {

    /* ---------- Latar halaman: gradasi lembut ---------- */
    .page-container {
        background-color: #f5f8fe;
        background-image:
            radial-gradient(900px 420px at 0% 0%, rgba(96, 165, 250, 0.22), transparent 60%),
            radial-gradient(800px 380px at 100% 12%, rgba(52, 211, 153, 0.16), transparent 60%),
            linear-gradient(180deg, #eef4ff 0%, #f5f8fe 45%, #f1f7ff 100%);
        background-attachment: local;
    }

    /* Judul halaman bergradasi */
    .header-text h1 {
        background-image: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #0ea5e9 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    /* ---------- Transisi timbul: HANYA 7 kartu ringkasan ---------- */
    .money-card,
    .stat-card {
        transition:
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.2s ease;
        will-change: transform;
    }

    /* ---------- Tombol (gradasi saja, tanpa timbul) ---------- */
    .btn-primary {
        background-image: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
        box-shadow: 0 4px 12px -4px rgba(37, 99, 235, 0.55);
    }
    .btn-primary:hover {
        background-color: transparent;
        background-image: linear-gradient(135deg, #60a5fa 0%, #2563eb 50%, #1e40af 100%);
    }
    .btn-secondary {
        background-image: linear-gradient(135deg, #ffffff 0%, #eef4ff 100%);
    }
    .btn-secondary:hover:not(:disabled) {
        background-color: transparent;
        background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    }

    /* ---------- Filter periode (diam) ---------- */
    .filter-bar {
        background-image: linear-gradient(120deg, #eaf2ff 0%, #f5f9ff 55%, #e3f0ff 100%);
    }
    .chip-btn.active {
        background-image: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    }

    /* ---------- Identitas armada (diam) ---------- */
    .identity-card {
        background-color: #1d4ed8;
        background-image: linear-gradient(120deg, #1e3a8a 0%, #1d4ed8 45%, #0ea5e9 100%);
    }
    .identity-tile {
        background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    }
    .identity-period {
        background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0.08) 100%);
    }

    /* ---------- Tiga kartu keuangan (TIMBUL) ---------- */
    /* Pemasukan = biru */
    .money-grid .money-card:first-child {
        background-color: #1d4ed8;
        background-image: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 55%, #1e3a8a 100%);
    }
    /* Pengeluaran = merah */
    .money-card.money-out {
        background-color: #dc2626;
        background-image: linear-gradient(135deg, #f87171 0%, #dc2626 55%, #991b1b 100%);
    }
    /* Pendapatan bersih = hijau (merah jika minus) */
    .money-card.money-net {
        background-color: #15803d;
        background-image: linear-gradient(135deg, #34d399 0%, #16a34a 50%, #14532d 100%);
    }
    .money-card.money-net.negatif {
        background-color: #be123c;
        background-image: linear-gradient(135deg, #fb7185 0%, #be123c 55%, #881337 100%);
    }
    .money-card:hover {
        transform: translateY(-8px) scale(1.015);
        box-shadow: 0 26px 40px -18px rgba(15, 23, 42, 0.55);
    }
    .money-grid .money-card:first-child:hover { box-shadow: 0 26px 40px -18px rgba(29, 78, 216, 0.75); }
    .money-card.money-out:hover { box-shadow: 0 26px 40px -18px rgba(220, 38, 38, 0.75); }
    .money-card.money-net:hover { box-shadow: 0 26px 40px -18px rgba(21, 128, 61, 0.75); }
    .money-card.money-net.negatif:hover { box-shadow: 0 26px 40px -18px rgba(190, 18, 60, 0.75); }

    .money-card .card-ico {
        background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.34) 0%, rgba(255, 255, 255, 0.1) 100%);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .money-card:hover .card-ico { transform: scale(1.1) rotate(-5deg); }

    /* ---------- Angka pendukung (TIMBUL) ---------- */
    .stats-grid .stat-card {
        background-image: linear-gradient(135deg, #ffffff 0%, #e8f0ff 100%);
    }
    .stats-grid .stat-card:nth-child(4) {
        background-image: linear-gradient(135deg, #ffffff 0%, #dcfce7 100%);
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 30px -16px rgba(37, 99, 235, 0.55);
        border-color: #60a5fa;
    }
    .stats-grid .stat-card:nth-child(4):hover {
        box-shadow: 0 18px 30px -16px rgba(22, 163, 74, 0.55);
        border-color: #4ade80;
    }
    .stat-card .card-ico {
        background-image: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .stats-grid .stat-card:nth-child(4) .card-ico {
        background-image: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
    }
    .stat-card:hover .card-ico { transform: scale(1.1) rotate(-5deg); }

    /* ---------- Panel rincian (gradasi saja, diam) ---------- */
    .breakdown-grid .panel {
        background-image: linear-gradient(145deg, #ffffff 0%, #e6f0ff 100%);
    }
    .breakdown-grid .panel:nth-child(2) {
        background-image: linear-gradient(145deg, #ffffff 0%, #dcfce7 100%);
    }
    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) {
        background-image: linear-gradient(145deg, #ffffff 0%, #fee2e2 100%);
    }

    /* Batang grafik bergradasi */
    .bar-fill { background-image: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%); }
    .breakdown-grid .panel:nth-child(2) .bar-fill { background-image: linear-gradient(90deg, #4ade80 0%, #15803d 100%); }
    .breakdown-grid .panel:nth-child(3) .bar-fill { background-image: linear-gradient(90deg, #fca5a5 0%, #dc2626 100%); }
    .breakdown-grid .panel:nth-child(4) .bar-fill { background-image: linear-gradient(90deg, #f87171 0%, #991b1b 100%); }

    /* Baris perhitungan (gradasi saja, diam) */
    .flow-row.subtotal {
        background-image: linear-gradient(90deg, #dcfce7 0%, #f0fdf4 100%);
    }
    .flow-row.total {
        background-image: linear-gradient(120deg, #34d399 0%, #16a34a 50%, #14532d 100%);
    }
    .flow-row.total.negatif {
        background-image: linear-gradient(120deg, #fb7185 0%, #be123c 55%, #881337 100%);
    }

    /* ---------- Kartu pembungkus tabel ---------- */
    .main-card {
        background-image: linear-gradient(160deg, #f4f8ff 0%, #e3eeff 100%);
    }

    /* ---------- Tabel (gradasi saja, diam) ---------- */
    .table-title {
        background-color: #1d4ed8;
        background-image: linear-gradient(100deg, #1e3a8a 0%, #1d4ed8 55%, #0ea5e9 100%);
    }
    .history-table thead th {
        background-image: linear-gradient(180deg, #f5f9ff 0%, #dbeafe 100%);
    }
    .history-table tfoot td {
        background-image: linear-gradient(180deg, #e0edff 0%, #bfdbfe 100%);
    }

    /* Baris tabel: sorot bergradasi saat kursor lewat */
    .history-table tbody tr:hover td,
    .history-table tbody tr:hover td.text-orange,
    .history-table tbody tr:hover td.text-red,
    .history-table tbody tr:hover td.text-green,
    .history-table tbody tr:hover td.cell-desc ~ td.text-orange {
        background-image: linear-gradient(90deg, #eaf2ff 0%, #f6f9ff 100%) !important;
    }

    /* Label kecil bergradasi */
    .chip { background-image: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
    .badge-nopol { background-image: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
    .identity-card .badge-nopol { background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%); }

    /* ---------- Catatan bawah (gradasi saja, diam) ---------- */
    .footer-note {
        background-image: linear-gradient(120deg, #e0edff 0%, #f0f7ff 100%);
    }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .money-card,
    .stat-card,
    .card-ico {
        transition: none !important;
        transform: none !important;
    }
}
/* =====================================================================
   PERBAIKAN WARNA CETAK (TARUH PALING AKHIR)
   - Spesifisitas tinggi (diawali .page-container)
   - Warna dobel: background-color + inset box-shadow, supaya tetap
     tercetak walau "Background graphics" di dialog cetak mati
   ===================================================================== */
@media print {

    .page-container,
    .page-container * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* ---------- Pemasukan = biru ---------- */
    .page-container .money-grid > div.money-card:first-child {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        border: 1px solid #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
    }

    /* ---------- Pengeluaran = merah ---------- */
    .page-container .money-grid > div.money-card.money-out {
        background-color: #dc2626 !important;
        background-image: none !important;
        border: 1px solid #dc2626 !important;
        box-shadow: inset 0 0 0 1000px #dc2626 !important;
    }

    /* ---------- Pendapatan Bersih = hijau ---------- */
    .page-container .money-grid > div.money-card.money-net {
        background-color: #15803d !important;
        background-image: none !important;
        border: 2px solid #15803d !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
    }
    .page-container .money-grid > div.money-card.money-net.negatif {
        background-color: #be123c !important;
        border-color: #be123c !important;
        box-shadow: inset 0 0 0 1000px #be123c !important;
    }

    /* Semua teks & ikon di dalam 3 kartu = putih */
    .page-container .money-grid > div.money-card,
    .page-container .money-grid > div.money-card *,
    .page-container .money-grid > div.money-card .money-lines span,
    .page-container .money-grid > div.money-card .money-lines b {
        color: #ffffff !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }

    /* Kotak ikon: transparan putih, garis putih */
    .page-container .money-grid > div.money-card .card-ico {
        background-color: rgba(255, 255, 255, 0.25) !important;
        border: 1px solid #ffffff !important;
    }
    .page-container .money-grid > div.money-card .card-ico svg {
        stroke: #ffffff !important;
        color: #ffffff !important;
    }

    /* ---------- Judul kolom 3 tabel = biru, teks putih ---------- */
    .page-container .table-wrapper .history-table thead tr th {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }

    /* ---------- Baris total tabel = biru, teks putih ---------- */
    .page-container .table-wrapper .history-table tfoot tr td {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }

    /* ---------- Batang grafik ---------- */
    .page-container .bar-fill {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
    }
}
/* =====================================================================
   PERBAIKAN GARIS & KERAPIAN CETAK (TARUH PALING AKHIR)
   ===================================================================== */
@media print {

    /* ---------- Dasar halaman: jangan ada yang terpotong ---------- */
    .page-container {
        overflow: visible !important;
        max-width: none !important;
        font-size: 9pt !important;
    }
    .page-container .main-card,
    .page-container .table-wrapper,
    .page-container .table-responsive {
        overflow: visible !important;
    }

    /* ---------- Identitas armada ---------- */
    .page-container .identity-card {
        border: 1.5px solid #000 !important;
        padding: 8px 12px !important;
        margin-bottom: 8px !important;
    }
    .page-container .identity-tile {
        border: 1.5px solid #000 !important;
    }
    .page-container .identity-card .badge-nopol {
        border: 1.5px solid #000 !important;
    }
    .page-container .identity-period {
        border-left: 1px solid #000 !important;
    }

    /* ---------- Tiga kartu keuangan: garis tegas ---------- */
    .page-container .money-grid {
        gap: 8px !important;
        margin-bottom: 8px !important;
        align-items: stretch !important;
    }
    .page-container .money-grid > div.money-card {
        padding: 7px 10px !important;
        border-width: 1.5px !important;
        border-style: solid !important;
    }
    .page-container .money-grid > div.money-card:first-child { border-color: #1e3a8a !important; }
    .page-container .money-grid > div.money-card.money-out   { border-color: #991b1b !important; }
    .page-container .money-grid > div.money-card.money-net   { border: 1.5px solid #14532d !important; }
    .page-container .money-grid > div.money-card.money-net.negatif { border-color: #881337 !important; }
    .page-container .money-value { font-size: 13pt !important; }

    /* ---------- Kartu angka pendukung ---------- */
    .page-container .stats-grid {
        gap: 8px !important;
        margin-bottom: 8px !important;
        align-items: stretch !important;
    }
    .page-container .stats-grid > div.stat-card {
        border: 1.5px solid #000 !important;
        padding: 6px 10px !important;
    }
    .page-container .stat-card .card-ico {
        border: 1.5px solid #000 !important;
    }

    /* ---------- Panel rincian: tinggi sama, garis tegas ---------- */
    .page-container .breakdown-grid {
        gap: 8px !important;
        margin-bottom: 8px !important;
        align-items: stretch !important;
    }
    .page-container .breakdown-grid > .panel {
        border: 1.5px solid #000 !important;
        padding: 8px 12px !important;
    }
    .page-container .panel-title {
        border-left: 4px solid #000 !important;
        font-weight: 800 !important;
    }

    /* ---------- Cara menghitung pendapatan bersih ---------- */
    .page-container .flow-row {
        border: none !important;
        border-bottom: 1px solid #000 !important;
        padding: 5px 2px !important;
    }
    .page-container .flow-row:nth-child(2),
    .page-container .flow-row:nth-child(4) {
        border-bottom: 2px solid #000 !important;
    }
    .page-container .flow-row:last-child {
        border-bottom: none !important;
    }
    .page-container .flow-op {
        border: 1.5px solid #000 !important;
    }

    /* ---------- Grafik batang: garis jelas, warna sesuai panel ---------- */
    .page-container .bar-list { gap: 8px !important; }
    .page-container .bar-track {
        height: 9px !important;
        border: 1.5px solid #000 !important;
        border-radius: 3px !important;
        background-color: #ffffff !important;
        box-shadow: none !important;
        overflow: hidden !important;
    }
    .page-container .bar-fill {
        height: 100% !important;
        border-radius: 0 !important;
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
    }
    /* Pendapatan per muatan = hijau */
    .page-container .breakdown-grid .panel:nth-child(2) .bar-fill {
        background-color: #15803d !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
    }
    /* Uang jalan per sumber & biaya servis = merah */
    .page-container .breakdown-grid .panel:nth-child(3) .bar-fill,
    .page-container .breakdown-grid .panel:nth-child(4) .bar-fill {
        background-color: #dc2626 !important;
        box-shadow: inset 0 0 0 1000px #dc2626 !important;
    }

    /* ---------- Catatan bawah ---------- */
    .page-container .footer-note {
        border: 1px solid #000 !important;
    }

    /* ---------- Judul tiap tabel: biru, teks putih ---------- */
    .page-container .table-wrapper {
        border: 1.5px solid #000 !important;
        border-radius: 0 !important;
    }
    .page-container .table-title {
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 10pt !important;
        padding: 5px 8px !important;
        border-bottom: 1.5px solid #000 !important;
    }

    /* ---------- Tabel: semua garis hitam tegas, isi tidak melebar ---------- */
    .page-container .history-table,
    .page-container .history-table.table-bulan {
        border-collapse: collapse !important;
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        table-layout: auto !important;
    }
    .page-container .history-table th,
    .page-container .history-table td {
        border: 1px solid #000 !important;
        padding: 4px 6px !important;
        font-size: 8.5pt !important;
        white-space: normal !important;
        word-break: break-word !important;
        vertical-align: middle !important;
    }
    .page-container .history-table td.num {
        white-space: nowrap !important;
        text-align: right !important;
    }
    .page-container .history-table thead th {
        border: 1.5px solid #000 !important;
        text-align: center !important;
    }
    .page-container .history-table tfoot td {
        border: 1px solid #000 !important;
    }
    .page-container .history-table tbody td.text-gray:first-child {
        text-align: center !important;
        width: 28px !important;
    }

    /* Baris selang-seling tipis agar mudah dibaca */
    .page-container .history-table tbody tr:nth-child(even) td {
        background-color: #f1f5f9 !important;
    }

    /* Judul tabel diulang di tiap halaman, baris tidak terpotong */
    .page-container .history-table thead { display: table-header-group !important; }
    .page-container .history-table tr { break-inside: avoid !important; page-break-inside: avoid !important; }
}
/* =====================================================================
   GARIS 3 TABEL = HITAM PEKAT (TARUH PALING AKHIR)
   Hanya mengubah warna & tebal garis, style lain tidak disentuh
   ===================================================================== */
@media print {

    /* Bingkai luar tiap tabel dan garis di bawah judul tabel */
    .page-container .main-card .table-wrapper {
        border-style: solid !important;
        border-width: 1px !important;
        border-color: #000000 !important;
    }
    .page-container .main-card .table-wrapper .table-title {
        border-bottom: 1px solid #000000 !important;
    }

    /* Tabel dan semua selnya */
    .page-container .main-card .table-wrapper table.history-table {
        border-collapse: collapse !important;
        border: 1px solid #000000 !important;
    }
    .page-container .main-card .table-wrapper table.history-table th,
    .page-container .main-card .table-wrapper table.history-table td {
        border-style: solid !important;
        border-width: 1px !important;
        border-color: #000000 !important;
    }

    /* Judul kolom dan baris total: lebih tebal, tetap hitam */
    .page-container .main-card .table-wrapper table.history-table thead th,
    .page-container .main-card .table-wrapper table.history-table tfoot td {
        border-width: 1px !important;
        border-color: #000000 !important;
    }

    /* Pastikan sisi terakhir dan garis bawah baris tidak jadi abu-abu */
    .page-container .main-card .table-wrapper table.history-table th:last-child,
    .page-container .main-card .table-wrapper table.history-table td:last-child {
        border-right: 1px solid #000000 !important;
    }
    .page-container .main-card .table-wrapper table.history-table tbody td {
        border-bottom: 1px solid #000000 !important;
    }
}
/* =====================================================================
   GARIS SERAGAM 1px HITAM, TANPA GARIS DOBEL (TARUH PALING AKHIR)
   ===================================================================== */
@media print {

    /* 1. Bingkai luar: satu garis saja, dipegang oleh table-wrapper */
    .page-container .main-card .table-wrapper {
        border: 1px solid #000000 !important;
    }

    /* 2. Garis tepi tabel sendiri dihapus (supaya tidak dobel dengan bingkai luar) */
    .page-container .main-card .table-wrapper table.history-table,
    .page-container .main-card .table-wrapper table.history-table.table-bulan {
        border: none !important;
        border-collapse: collapse !important;
    }

    /* 3. Semua sel: 1px hitam */
    .page-container .main-card .table-wrapper table.history-table th,
    .page-container .main-card .table-wrapper table.history-table td,
    .page-container .main-card .table-wrapper table.history-table thead th,
    .page-container .main-card .table-wrapper table.history-table tfoot td {
        border: 1px solid #000000 !important;
    }

    /* 4. Garis bawah judul tabel: satu garis, dipegang oleh .table-title */
    .page-container .main-card .table-wrapper .table-title {
        border-bottom: 1px solid #000000 !important;
    }
    .page-container .main-card .table-wrapper table.history-table thead th {
        border-top: none !important;
    }

    /* 5. Tepi luar sel dihapus karena sudah ditutup bingkai luar */
    .page-container .main-card .table-wrapper table.history-table th:first-child,
    .page-container .main-card .table-wrapper table.history-table td:first-child {
        border-left: none !important;
    }
    .page-container .main-card .table-wrapper table.history-table th:last-child,
    .page-container .main-card .table-wrapper table.history-table td:last-child {
        border-right: none !important;
    }
    .page-container .main-card .table-wrapper table.history-table tfoot td {
        border-bottom: none !important;
    }
}
/* =====================================================================
   DESKRIPSI TABEL PERJALANAN & SERVIS = RATA TENGAH (TARUH PALING AKHIR)
   ===================================================================== */
@media print {

    /* Kolom deskripsi (tabel servis, dan kolom yang memakai kelas cell-desc) */
    .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) td.cell-desc {
        text-align: center !important;
    }

    /* Kolom rute di tabel perjalanan (sel yang berisi tanda panah asal → tujuan) */
    .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) td:has(.arrow) {
        text-align: center !important;
    }
}
/* =====================================================================
   REKAP PER BULAN: KOLOM PERJALANAN & SERVIS = RATA TENGAH (TARUH PALING AKHIR)
   ===================================================================== */
@media print {
    .page-container .main-card .table-wrapper table.history-table.table-bulan tbody td:nth-child(2),
    .page-container .main-card .table-wrapper table.history-table.table-bulan tbody td:nth-child(3),
    .page-container .main-card .table-wrapper table.history-table.table-bulan tfoot td:nth-child(2),
    .page-container .main-card .table-wrapper table.history-table.table-bulan tfoot td:nth-child(3) {
        text-align: center !important;
    }
}
/* =====================================================================
   HEADER "No" SATU BARIS (TARUH PALING AKHIR)
   ===================================================================== */
@media print {
    /* Judul kolom pertama: jangan dipatahkan per huruf */
    .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) thead th:first-child {
        white-space: nowrap !important;
        word-break: keep-all !important;
        overflow-wrap: normal !important;
        width: 34px !important;
        min-width: 34px !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    /* Sel nomor urut di bawahnya ikut selebar itu */
    .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) tbody td:first-child,
    .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) tfoot td:first-child {
        width: 34px !important;
        min-width: 34px !important;
    }
}
/* =====================================================================
   CARA MENGHITUNG PENDAPATAN BERSIH: EFEK TIMBUL + IKON TEPAT DI TENGAH
   ===================================================================== */
@media screen {

    /* ---------- Efek timbul pada setiap baris ---------- */
    .flow-row {
        position: relative;
        border-radius: 12px;
        transition:
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.2s ease;
        will-change: transform;
    }
    .flow-row:hover {
        transform: translateY(-4px) scale(1.012);
        z-index: 2;
    }

    /* Baris biasa (Ongkos Mobil, Uang Jalan, Biaya Servis): jadi kartu putih saat disorot */
    .flow-row:not(.subtotal):not(.total):hover {
        background-color: rgba(255, 255, 255, 0.92);
        box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.55);
    }
    /* Baris biasa bergaris merah (pengurangan) */
    .flow-row:has(.flow-op.minus):not(.subtotal):not(.total):hover {
        box-shadow: 0 14px 24px -14px rgba(220, 38, 38, 0.5);
    }

    /* Subtotal (hijau muda) dan total (hijau tua) */
    .flow-row.subtotal:hover {
        box-shadow: 0 14px 24px -12px rgba(22, 163, 74, 0.55);
    }
    .flow-row.total:hover {
        box-shadow: 0 18px 28px -12px rgba(21, 128, 61, 0.75);
    }
    .flow-row.total.negatif:hover {
        box-shadow: 0 18px 28px -12px rgba(190, 18, 60, 0.75);
    }

    /* Lingkaran ikon ikut membesar sedikit */
    .flow-op { transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1); }
    .flow-row:hover .flow-op { transform: scale(1.12) rotate(-6deg); }

    /* ---------- Ikon + − = digambar dengan CSS supaya tepat di tengah ---------- */
    /* Huruf biasa sering turun/naik beberapa pixel karena ukuran fontnya, jadi
       teksnya disembunyikan lalu diganti garis yang diposisikan di titik tengah. */
    .flow-op {
        position: relative;
        font-size: 0 !important;
        line-height: 0;
        padding: 0;
        display: block;
    }
    .flow-op::before,
    .flow-op::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        background: currentColor;
        border-radius: 2px;
    }

    /* + : garis datar + garis tegak */
    .flow-op.plus::before  { width: 10px; height: 2.5px; transform: translate(-50%, -50%); }
    .flow-op.plus::after   { width: 2.5px; height: 10px; transform: translate(-50%, -50%); }

    /* − : satu garis datar */
    .flow-op.minus::before { width: 10px; height: 2.5px; transform: translate(-50%, -50%); }
    .flow-op.minus::after  { display: none; }

    /* = : dua garis datar, masing-masing 3px di atas dan di bawah titik tengah */
    .flow-op.equal::before { width: 10px; height: 2.5px; transform: translate(-50%, calc(-50% - 3px)); }
    .flow-op.equal::after  { width: 10px; height: 2.5px; transform: translate(-50%, calc(-50% + 3px)); }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .flow-row,
    .flow-op {
        transition: none !important;
        transform: none !important;
    }
}
/* =====================================================================
   WARNA CETAK: KARTU IDENTITAS ARMADA + 4 KARTU STATISTIK
   Taruh PALING AKHIR di dalam <style scoped> (setelah semua blok @media print)
   Warna dobel (background-color + inset box-shadow) supaya tetap tercetak
   walau "Background graphics" di dialog cetak mati.
   ===================================================================== */
@media print {

    /* ---------- Identitas armada (Armada 1) = biru muda, garis biru tua ---------- */
    .page-container .identity-card {
        background-color: #dbeafe !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .identity-card,
    .page-container .identity-card .identity-main h2,
    .page-container .identity-card .identity-sopir,
    .page-container .identity-card .identity-sopir strong,
    .page-container .identity-card .identity-period-label,
    .page-container .identity-card .identity-period strong {
        color: #0f172a !important;
        opacity: 1 !important;
    }

    /* Kotak ikon truk = biru, ikon putih */
    .page-container .identity-card .identity-tile {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border: 1.5px solid #1e3a8a !important;
        color: #ffffff !important;
    }
    .page-container .identity-card .identity-tile svg {
        stroke: #ffffff !important;
        color: #ffffff !important;
    }

    /* Plat nomor = putih, garis biru tua */
    .page-container .identity-card .badge-nopol {
        background-color: #ffffff !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #ffffff !important;
        border: 1.5px solid #1e3a8a !important;
        color: #1e3a8a !important;
    }

    /* Periode laporan = putih, garis pemisah biru tua */
    .page-container .identity-card .identity-period {
        background-color: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        border-left: 1.5px solid #1e3a8a !important;
    }

    /* ---------- 3 kartu statistik pertama = biru muda ---------- */
    .page-container .stats-grid > div.stat-card {
        background-color: #dbeafe !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .stats-grid > div.stat-card .stat-label,
    .page-container .stats-grid > div.stat-card .stat-value,
    .page-container .stats-grid > div.stat-card .stat-sub {
        color: #0f172a !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }
    .page-container .stats-grid > div.stat-card .stat-value {
        color: #1e3a8a !important;
    }

    /* Kotak ikon kartu statistik = biru, ikon putih */
    .page-container .stats-grid > div.stat-card .card-ico {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .stats-grid > div.stat-card .card-ico svg {
        stroke: #ffffff !important;
        color: #ffffff !important;
    }

    /* ---------- Kartu ke-4 (Pendapatan Sebelum Servis) = hijau muda ---------- */
    .page-container .stats-grid > div.stat-card:nth-child(4) {
        background-color: #dcfce7 !important;
        box-shadow: inset 0 0 0 1000px #dcfce7 !important;
        border: 1.5px solid #14532d !important;
    }
    .page-container .stats-grid > div.stat-card:nth-child(4) .stat-value {
        color: #15803d !important;
    }
    .page-container .stats-grid > div.stat-card:nth-child(4) .card-ico {
        background-color: #15803d !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
        border: 1.5px solid #14532d !important;
    }
}
/* =====================================================================
   WARNA CETAK: KARTU IDENTITAS ARMADA + 4 KARTU STATISTIK
   Taruh PALING AKHIR di dalam <style scoped> (setelah semua blok @media print)
   Warna dobel (background-color + inset box-shadow) supaya tetap tercetak
   walau "Background graphics" di dialog cetak mati.
   ===================================================================== */
@media print {

    /* ---------- Identitas armada (Armada 1) = biru muda, garis biru tua ---------- */
    .page-container .identity-card {
        background-color: #dbeafe !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .identity-card,
    .page-container .identity-card .identity-main h2,
    .page-container .identity-card .identity-sopir,
    .page-container .identity-card .identity-sopir strong,
    .page-container .identity-card .identity-period-label,
    .page-container .identity-card .identity-period strong {
        color: #0f172a !important;
        opacity: 1 !important;
    }

    /* Kotak ikon truk = biru, ikon putih */
    .page-container .identity-card .identity-tile {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border: 1.5px solid #1e3a8a !important;
        color: #ffffff !important;
    }
    .page-container .identity-card .identity-tile {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 34px !important;
        height: 34px !important;
        padding: 0 !important;
    }
    .page-container .identity-card .identity-tile svg.ico-lg {
        display: block !important;
        width: 22px !important;
        height: 22px !important;
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        border: none !important;
        fill: none !important;
        stroke: #ffffff !important;
        color: #ffffff !important;
    }
    /* Semua garis & lingkaran truk dipaksa putih (reset "* { color: #000 }" membuat currentColor jadi hitam) */
    .page-container .identity-card .identity-tile svg.ico-lg *,
    .page-container .identity-card .identity-tile svg.ico-lg path,
    .page-container .identity-card .identity-tile svg.ico-lg circle {
        fill: none !important;
        stroke: #ffffff !important;
        stroke-width: 2 !important;
        color: #ffffff !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    /* Plat nomor = putih, garis biru tua */
    .page-container .identity-card .badge-nopol {
        background-color: #ffffff !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #ffffff !important;
        border: 1.5px solid #1e3a8a !important;
        color: #1e3a8a !important;
    }

    /* Periode laporan = putih, garis pemisah biru tua */
    .page-container .identity-card .identity-period {
        background-color: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        border-left: 1.5px solid #1e3a8a !important;
    }

    /* ---------- 3 kartu statistik pertama = biru muda ---------- */
    .page-container .stats-grid > div.stat-card {
        background-color: #dbeafe !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .stats-grid > div.stat-card .stat-label,
    .page-container .stats-grid > div.stat-card .stat-value,
    .page-container .stats-grid > div.stat-card .stat-sub {
        color: #0f172a !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }
    .page-container .stats-grid > div.stat-card .stat-value {
        color: #1e3a8a !important;
    }

    /* Kotak ikon kartu statistik = biru, ikon putih */
    .page-container .stats-grid > div.stat-card .card-ico {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        border: 1.5px solid #1e3a8a !important;
    }
    .page-container .stats-grid > div.stat-card .card-ico svg {
        stroke: #ffffff !important;
        color: #ffffff !important;
    }

    /* ---------- Kartu ke-4 (Pendapatan Sebelum Servis) = hijau muda ---------- */
    .page-container .stats-grid > div.stat-card:nth-child(4) {
        background-color: #dcfce7 !important;
        box-shadow: inset 0 0 0 1000px #dcfce7 !important;
        border: 1.5px solid #14532d !important;
    }
    .page-container .stats-grid > div.stat-card:nth-child(4) .stat-value {
        color: #15803d !important;
    }
    .page-container .stats-grid > div.stat-card:nth-child(4) .card-ico {
        background-color: #15803d !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
        border: 1.5px solid #14532d !important;
    }
}
@media print {

    html body .page-container.page-container section.identity-card.identity-card {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background-color: #dbeafe !important;
        background-image: linear-gradient(#dbeafe, #dbeafe) !important;
        background-repeat: no-repeat !important;
        background-size: 100% 100% !important;
        box-shadow: inset 0 0 0 2000px #dbeafe !important;
        border: 2px solid #1e3a8a !important;
        border-radius: 6px !important;
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        width: 100% !important;
        padding: 8px 12px !important;
        overflow: visible !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    /* Semua isi kotak transparan supaya biru muda terlihat */
    html body .page-container.page-container section.identity-card.identity-card div,
    html body .page-container.page-container section.identity-card.identity-card span:not(.badge-nopol),
    html body .page-container.page-container section.identity-card.identity-card h2,
    html body .page-container.page-container section.identity-card.identity-card strong {
        background-color: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        color: #0f172a !important;
        opacity: 1 !important;
    }

    html body .page-container.page-container section.identity-card.identity-card .identity-period {
        border-left: 2px solid #1e3a8a !important;
    }
    html body .page-container.page-container section.identity-card.identity-card .identity-sopir svg {
        stroke: #0f172a !important;
        fill: none !important;
    }

    /* Plat nomor: putih, bingkai biru tua */
    html body .page-container.page-container section.identity-card.identity-card .badge-nopol {
        background-color: #ffffff !important;
        box-shadow: inset 0 0 0 2000px #ffffff !important;
        border: 1.5px solid #1e3a8a !important;
        color: #1e3a8a !important;
    }

    /* Kotak ikon truk: biru, truk putih */
    html body .page-container.page-container section.identity-card.identity-card .identity-tile {
        background-color: #1d4ed8 !important;
        box-shadow: inset 0 0 0 2000px #1d4ed8 !important;
        border: 1.5px solid #1e3a8a !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 34px !important;
        height: 34px !important;
        padding: 0 !important;
    }
    html body .page-container.page-container section.identity-card.identity-card .identity-tile svg,
    html body .page-container.page-container section.identity-card.identity-card .identity-tile svg * {
        stroke: #ffffff !important;
        fill: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }
    html body .page-container.page-container section.identity-card.identity-card .identity-tile svg {
        width: 22px !important;
        height: 22px !important;
        display: block !important;
    }
}
@media print {
    html body .page-container.page-container .breakdown-grid .panel .panel-title.panel-title {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border-left: 4px solid #000000 !important;
        border-left-color: #000000 !important;
        box-shadow: inset 4px 0 0 0 #000000 !important;
        background-image: linear-gradient(#000000, #000000) !important;
        background-size: 4px 100% !important;
        background-repeat: no-repeat !important;
        background-position: left center !important;
        color: #000000 !important;
        padding-left: 8px !important;
    }
}
@media print {

    /* Lingkaran: tidak pakai huruf lagi, isinya digambar dari garis */
    html body .page-container.page-container .flow-row .flow-op.flow-op {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        position: relative !important;
        display: block !important;
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        flex: none !important;
        padding: 0 !important;
        font-size: 0 !important;
        line-height: 0 !important;
        color: transparent !important;
        overflow: visible !important;
    }

    /* Garis penyusun simbol, selalu di titik tengah lingkaran */
    html body .page-container.page-container .flow-row .flow-op.flow-op::before,
    html body .page-container.page-container .flow-row .flow-op.flow-op::after {
        content: '' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        background-color: #000000 !important;
        background-image: linear-gradient(#000000, #000000) !important;
        border-radius: 1px !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* + : garis datar + garis tegak */
    html body .page-container.page-container .flow-row .flow-op.plus::before {
        width: 8px !important; height: 2px !important;
        transform: translate(-50%, -50%) !important;
    }
    html body .page-container.page-container .flow-row .flow-op.plus::after {
        width: 2px !important; height: 8px !important;
        transform: translate(-50%, -50%) !important;
    }

    /* − : satu garis datar */
    html body .page-container.page-container .flow-row .flow-op.minus::before {
        width: 8px !important; height: 2px !important;
        transform: translate(-50%, -50%) !important;
    }
    html body .page-container.page-container .flow-row .flow-op.minus::after {
        display: none !important;
    }

    /* = : dua garis datar, masing-masing 2.5px di atas dan di bawah titik tengah */
    html body .page-container.page-container .flow-row .flow-op.equal::before {
        width: 8px !important; height: 2px !important;
        transform: translate(-50%, calc(-50% - 2.5px)) !important;
    }
    html body .page-container.page-container .flow-row .flow-op.equal::after {
        width: 8px !important; height: 2px !important;
        transform: translate(-50%, calc(-50% + 2.5px)) !important;
    }
}
/* =====================================================================
   GRADASI LEBIH REDUP (OVERRIDE DI PALING AKHIR)
   Tujuan: warna tetap punya identitas (biru = pemasukan, merah =
   pengeluaran, hijau = pendapatan) tapi tidak terlalu kontras/terang.
   ===================================================================== */
@media screen {

    /* ---------- Latar halaman: tidak terlalu "glow" ---------- */
    .page-container {
        background-color: #f4f6fb;
        background-image:
            radial-gradient(900px 420px at 0% 0%, rgba(96, 165, 250, 0.10), transparent 60%),
            radial-gradient(800px 380px at 100% 12%, rgba(52, 211, 153, 0.06), transparent 60%),
            linear-gradient(180deg, #f2f5fb 0%, #f5f7fc 45%, #f3f6fb 100%);
    }

    /* Judul halaman: biru lebih dalam, tanpa highlight pucat */
    .header-text h1 {
        background-image: linear-gradient(90deg, #1e3a8a 0%, #2563eb 60%, #0369a1 100%);
    }

    /* Identitas armada: biru lebih redup, tanpa ujung langit pucat */
    .identity-card {
        background-color: #1e40af;
        background-image: linear-gradient(120deg, #1e3a8a 0%, #1d4ed8 55%, #1e40af 100%);
    }

    /* Tombol utama */
    .btn-primary {
        background-image: linear-gradient(135deg, #3b82f6 0%, #2563eb 55%, #1d4ed8 100%);
    }
    .btn-primary:hover {
        background-image: linear-gradient(135deg, #4f8ef0 0%, #2563eb 55%, #1e40af 100%);
    }

    /* ---------- Tiga kartu keuangan: warna solid, gradasi tipis ---------- */
    .money-grid .money-card:first-child {              /* Pemasukan */
        background-color: #1d4ed8;
        background-image: linear-gradient(135deg, #2c63d0 0%, #1d4ed8 55%, #1e3a8a 100%);
    }
    .money-card.money-out {                            /* Pengeluaran */
        background-color: #b91c1c;
        background-image: linear-gradient(135deg, #c2382f 0%, #b91c1c 55%, #991b1b 100%);
    }
    .money-card.money-net {                            /* Pendapatan Bersih */
        background-color: #15803d;
        background-image: linear-gradient(135deg, #22904f 0%, #15803d 55%, #14532d 100%);
    }
    .money-card.money-net.negatif {
        background-color: #be123c;
        background-image: linear-gradient(135deg, #b32846 0%, #be123c 55%, #881337 100%);
    }

    /* ---------- Kartu statistik kecil ---------- */
    .stats-grid .stat-card {
        background-image: linear-gradient(135deg, #ffffff 0%, #e2ebfa 100%);
    }
    .stats-grid .stat-card:nth-child(4) {
        background-image: linear-gradient(135deg, #ffffff 0%, #d8f0e0 100%);
    }

    /* ---------- Panel rincian ---------- */
    .breakdown-grid .panel {
        background-image: linear-gradient(145deg, #ffffff 0%, #e6eefa 100%);
    }
    .breakdown-grid .panel:nth-child(2) {
        background-image: linear-gradient(145deg, #ffffff 0%, #dcf0e2 100%);
    }
    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) {
        background-image: linear-gradient(145deg, #ffffff 0%, #f4dcdc 100%);
    }

    /* ---------- Batang grafik: saturasi diturunkan ---------- */
    .bar-fill {
        background-image: linear-gradient(90deg, #7aa7e8 0%, #3b6fd4 100%);
    }
    .breakdown-grid .panel:nth-child(2) .bar-fill {
        background-image: linear-gradient(90deg, #6cc48a 0%, #2a9050 100%);
    }
    .breakdown-grid .panel:nth-child(3) .bar-fill {
        background-image: linear-gradient(90deg, #e89b97 0%, #c53a30 100%);
    }
    .breakdown-grid .panel:nth-child(4) .bar-fill {
        background-image: linear-gradient(90deg, #dc8883 0%, #9c2a23 100%);
    }

    /* ---------- Baris perhitungan ---------- */
    .flow-row.subtotal {
        background-image: linear-gradient(90deg, #dcf0e2 0%, #eef7f1 100%);
    }
    .flow-row.total {
        background-image: linear-gradient(120deg, #2a9050 0%, #15803d 55%, #14532d 100%);
    }
    .flow-row.total.negatif {
        background-image: linear-gradient(120deg, #b32846 0%, #be123c 55%, #881337 100%);
    }

    /* ---------- Kartu pembungkus & header tabel ---------- */
    .main-card {
        background-image: linear-gradient(160deg, #f4f7fc 0%, #e8eef9 100%);
    }
    .table-title {
        background-color: #1d4ed8;
        background-image: linear-gradient(100deg, #1e3a8a 0%, #1d4ed8 60%, #1e40af 100%);
    }
    .history-table thead th {
        background-image: linear-gradient(180deg, #f6f9fd 0%, #e2ebfa 100%);
    }
    .history-table tfoot td {
        background-image: linear-gradient(180deg, #e4eefa 0%, #cfdef5 100%);
    }

    /* Baris tabel saat kursor lewat */
    .history-table tbody tr:hover td,
    .history-table tbody tr:hover td.text-orange,
    .history-table tbody tr:hover td.text-red,
    .history-table tbody tr:hover td.text-green,
    .history-table tbody tr:hover td.cell-desc ~ td.text-orange {
        background-image: linear-gradient(90deg, #eef4fb 0%, #f7fafd 100%) !important;
    }

    /* ---------- Filter bar & catatan bawah ---------- */
    .filter-bar {
        background-image: linear-gradient(120deg, #e7effb 0%, #f3f7fc 55%, #e3ecf9 100%);
    }
    .footer-note {
        background-image: linear-gradient(120deg, #dfeafb 0%, #eef4fc 100%);
    }
    
}
/* =====================================================================
   DESKRIPSI & PERBAIKAN (TABEL SERVIS) = RATA KIRI SAAT CETAK
   Taruh PALING AKHIR. Judul kolom tetap rata tengah.
   ===================================================================== */
@media print {
    html body .page-container .main-card .table-wrapper table.history-table:not(.table-bulan) tbody td.cell-desc {
        text-align: left !important;
        padding-left: 8px !important;
    }
}
/* =====================================================================
   ===== LATAR BELAKANG BIRU MUDA LEBIH JELAS (TANPA GARIS TEPI) =====
   Ditaruh paling bawah agar menimpa semua pengaturan background sebelumnya.
   ===================================================================== */
@media screen {
    .page-container {
        /* Mengubah warna latar menjadi biru muda yang lebih solid dan jelas */
        background-color: #dbeafe !important;
        
        /* Gradasi tipis dari atas ke bawah agar tidak terlihat flat */
        background-image: linear-gradient(180deg, #dbeafe 0%, #c7dcff 100%) !important;
        
        /* Memastikan background tetap diam dan rapi saat di-scroll */
        background-attachment: fixed !important;
    }
}
/* =====================================================================
   RAPIKAN TABEL SAAT CETAK / PDF (TARUH PALING AKHIR)
   - Lebar kolom dikunci, jadi semua armada hasilnya seragam
   - Kolom pendek tidak boleh patah per huruf
   - Hanya kolom teks panjang (rute, deskripsi, keterangan) yang turun baris
   ===================================================================== */
@media print {

    /* ---------- Dasar: layout tetap ---------- */
    html body .page-container .main-card .table-wrapper table.history-table {
        table-layout: fixed !important;
        width: 100% !important;
    }

    /* Semua sel: default tidak boleh patah di tengah kata */
    html body .page-container .main-card .table-wrapper table.history-table th,
    html body .page-container .main-card .table-wrapper table.history-table td {
        word-break: normal !important;
        overflow-wrap: break-word !important;
        hyphens: none !important;
        white-space: nowrap !important;
        font-size: 8.5pt !important;
        padding: 4px 5px !important;
        vertical-align: middle !important;
        line-height: 1.3 !important;
    }

    /* Judul kolom boleh 2 baris (antar kata), tidak antar huruf */
    html body .page-container .main-card .table-wrapper table.history-table thead th {
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: normal !important;
        text-align: center !important;
    }

    /* ---------- Chip (Muatan / Kategori): hilangkan bubble ---------- */
    html body .page-container .history-table .chip {
        display: inline !important;
        background: none !important;
        background-image: none !important;
        background-color: transparent !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 !important;
        font-weight: 700 !important;
        color: #000 !important;
        white-space: nowrap !important;
    }

    /* =================================================================
       TABEL 1: REKAP PER BULAN (7 kolom)
       ================================================================= */
    html body .page-container table.history-table.table-bulan th:nth-child(1),
    html body .page-container table.history-table.table-bulan td:nth-child(1) { width: 20% !important; }
    html body .page-container table.history-table.table-bulan th:nth-child(2),
    html body .page-container table.history-table.table-bulan td:nth-child(2) { width: 9% !important; }
    html body .page-container table.history-table.table-bulan th:nth-child(3),
    html body .page-container table.history-table.table-bulan td:nth-child(3) { width: 8% !important; }
    html body .page-container table.history-table.table-bulan th:nth-child(4),
    html body .page-container table.history-table.table-bulan td:nth-child(4),
    html body .page-container table.history-table.table-bulan th:nth-child(5),
    html body .page-container table.history-table.table-bulan td:nth-child(5),
    html body .page-container table.history-table.table-bulan th:nth-child(6),
    html body .page-container table.history-table.table-bulan td:nth-child(6),
    html body .page-container table.history-table.table-bulan th:nth-child(7),
    html body .page-container table.history-table.table-bulan td:nth-child(7) { width: 15.75% !important; }

    /* =================================================================
       TABEL 2: RINCIAN PERJALANAN (11 kolom)
       Dikenali dari kolom ke-11 (Keterangan) + kolom ke-9 (Sumber)
       ================================================================= */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(1),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(1)  { width: 3.5% !important; }  /* No */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(2),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(2)  { width: 8% !important; }    /* Tanggal */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(3),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(3)  { width: 7% !important; }    /* Sopir */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(4),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(4)  { width: 16% !important; }   /* Rute */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(5),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(5)  { width: 8% !important; }    /* Muatan */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(6),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(6)  { width: 8% !important; }    /* Tonase */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(7),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(7)  { width: 10% !important; }   /* Ongkos */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(8),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(8)  { width: 9% !important; }    /* Uang Jalan */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(9),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(9)  { width: 11% !important; }   /* Sumber */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(10),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(10) { width: 10% !important; }   /* Pendapatan */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) th:nth-child(11),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) td:nth-child(11) { width: 9.5% !important; }  /* Keterangan */

    /* Rute & keterangan: boleh turun baris antar kata */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(4),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(9),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(11) {
        white-space: normal !important;
    }

    /* =================================================================
       TABEL 3: RINCIAN SERVIS (9 kolom)
       Dikenali dari kolom ke-9 tanpa kolom ke-10
       ================================================================= */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(1),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(1) { width: 3.5% !important; }  /* No */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(2),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(2) { width: 8.5% !important; }  /* Tanggal */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(3),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(3) { width: 7.5% !important; }  /* Sopir */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(4),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(4) { width: 9% !important; }    /* Kategori */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(5),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(5) { width: 24% !important; }   /* Deskripsi */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(6),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(6) { width: 10% !important; }   /* Harga Barang */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(7),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(7) { width: 9% !important; }    /* Tarif Jasa */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(8),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(8) { width: 10% !important; }   /* Total Biaya */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) th:nth-child(9),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) td:nth-child(9) { width: 19% !important; }   /* Keterangan */

    /* Deskripsi & keterangan servis: boleh turun baris antar kata */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) tbody td:nth-child(5),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) tbody td:nth-child(9) {
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: break-word !important;
        text-align: left !important;
    }

    /* Angka rupiah selalu satu baris */
    html body .page-container .history-table td.num {
        white-space: nowrap !important;
        text-align: right !important;
    }

    /* Baris total: tetap satu baris & tidak terpotong halaman */
    html body .page-container .history-table tfoot td {
        white-space: nowrap !important;
    }

    /* Header tabel diulang tiap halaman, baris tidak terpotong */
    html body .page-container .history-table thead { display: table-header-group !important; }
    html body .page-container .history-table tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    /* Judul tabel jangan terpisah dari tabelnya */
    html body .page-container .table-title {
        break-after: avoid !important;
        page-break-after: avoid !important;
    }
}
/* =====================================================================
   RATA TENGAH KOLOM TERTENTU SAAT CETAK (TARUH PALING AKHIR)
   - Rincian Perjalanan : Sopir (3), Muatan (5), Sumber Uang Jalan (9)
   - Rincian Servis     : Sopir (3), Kategori (4)
   ===================================================================== */
@media print {

    /* ---------- Rincian Perjalanan (11 kolom) ---------- */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(3),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(5),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(9) {
        text-align: center !important;
    }

    /* ---------- Rincian Servis (9 kolom) ---------- */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) tbody td:nth-child(3),
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) tbody td:nth-child(4) {
        text-align: center !important;
    }
}
/* =====================================================================
   KETERANGAN = RATA TENGAH SAAT CETAK (TARUH PALING AKHIR)
   - Rincian Perjalanan : Keterangan (kolom 11)
   - Rincian Servis     : Keterangan (kolom 9)
   ===================================================================== */
@media print {

    /* ---------- Rincian Perjalanan (11 kolom) ---------- */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(11)) tbody td:nth-child(11) {
        text-align: center !important;
    }

    /* ---------- Rincian Servis (9 kolom) ---------- */
    html body .page-container table.history-table:not(.table-bulan):has(th:nth-child(9)):not(:has(th:nth-child(10))) tbody td:nth-child(9) {
        text-align: center !important;
    }
}
</style>