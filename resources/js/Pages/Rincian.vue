<template>
    <div class="page-container">
        <!-- Kop khusus cetak (tidak tampil di layar) -->
        <div class="print-kop">
            <div>
                <h2>CV AGENG REJEKI</h2>
                <p>Rincian Keseluruhan Perjalanan, Servis dan Pendapatan Armada</p>
            </div>
            <div class="print-kop-right">
                <p><strong>Periode:</strong> {{ labelPeriode }}</p>
                <p><strong>Armada:</strong> {{ labelArmada }}</p>
                <p>Tanggal Cetak: {{ tanggalCetak }}</p>
            </div>
        </div>

        <!-- Header halaman -->
        <header class="page-header no-print">
            <div class="header-text">
                <h1>Rincian Keseluruhan Armada</h1>
                <p>Semua perjalanan dan servis yang diinput di tiap armada otomatis masuk ke sini.</p>
            </div>
            <div class="header-actions">
                <button class="btn-secondary" @click="muatData()" :disabled="memuat">
                    <svg class="ico" :class="{ spin: memuat }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 4v5h-5"/></svg>
                    Segarkan
                </button>
                <button class="btn-secondary" @click="exportCsv" :disabled="perjalananTampil.length === 0 && servisTampil.length === 0">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 21h14"/></svg>
                    Export CSV
                </button>
                <button class="btn-primary" @click="cetak">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 14h10v7H7z"/></svg>
                    Cetak
                </button>
            </div>
        </header>

        <!-- Filter: tahun, armada, bulan -->
        <section class="filter-card no-print">
            <div class="filter-bar">
                <div class="filter-field">
                    <label for="f-tahun">Tahun</label>
                    <select id="f-tahun" v-model.number="filterTahun">
                        <option v-for="t in tahunTersedia" :key="t" :value="t">{{ t }}</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="f-armada">Armada</label>
                    <select id="f-armada" v-model="armadaDipilih" class="select-armada">
                        <option value="semua">Semua Armada</option>
                        <option v-for="a in daftarArmada" :key="a.plat_nomor" :value="norm(a.plat_nomor)">{{ a.nama_armada }} · {{ a.plat_nomor }}</option>
                    </select>
                </div>
                <div class="month-chips" role="group" aria-label="Pilih bulan">
                    <button type="button" class="month-chip" :class="{ active: filterBulan === 0 }" @click="filterBulan = 0">
                        Semua <span class="chip-count">{{ jumlahPerBulan[0] }}</span>
                    </button>
                    <button
                        v-for="(nama, i) in BULAN_SINGKAT"
                        :key="i"
                        type="button"
                        class="month-chip"
                        :class="{ active: filterBulan === i + 1, empty: jumlahPerBulan[i + 1] === 0 }"
                        :title="NAMA_BULAN[i] + ' ' + filterTahun"
                        @click="filterBulan = i + 1"
                    >
                        {{ nama }}
                        <span v-if="jumlahPerBulan[i + 1]" class="chip-count">{{ jumlahPerBulan[i + 1] }}</span>
                    </button>
                </div>
            </div>
            <p class="filter-info">
                Menampilkan <strong>{{ perjalananTampil.length }}</strong> perjalanan dan <strong>{{ servisTampil.length }}</strong> servis
                pada <strong>{{ labelPeriode }}</strong> untuk <strong>{{ labelArmada }}</strong>, diurutkan dari tanggal terlama ke terbaru.
                <span class="info-status">
                    <template v-if="galat">{{ galat }}</template>
                    <template v-else-if="terakhirDimuat">Diperbarui {{ terakhirDimuat }}</template>
                    <template v-else>Memuat data...</template>
                </span>
            </p>
        </section>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div v-for="k in kartu" :key="k.label" class="stat-card" :class="k.kelas">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path :d="k.ikon"/></svg>
                    </span>
                    <span class="stat-label">{{ k.label }}</span>
                </div>
                <strong class="stat-value" :class="k.warna">{{ k.nilai }}</strong>
                <span v-if="k.catatan" class="stat-sub">{{ k.catatan }}</span>
            </div>
        </section>

        <div class="main-card">
            <!-- 1. Rekap per armada -->
            <div class="table-wrapper">
                <div class="table-title">Rekap Per Armada · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-rekap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Armada</th>
                                <th>Sopir Tetap</th>
                                <th class="num">Ritase</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos Mobil</th>
                                <th class="num">Uang Jalan</th>
                                <th class="num">Pendapatan</th>
                                <th class="num">Servis</th>
                                <th class="num">Pendapatan Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(r, i) in rekapArmada" :key="r.plat">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td>
                                    <span class="font-bold">{{ r.nama }}</span>
                                    <span class="badge-nopol gap-left">{{ r.plat }}</span>
                                </td>
                                <td>{{ r.sopir || '-' }}</td>
                                <td class="num">{{ r.trip }}</td>
                                <td class="num"><span class="link-blue">{{ angka(r.tonase) }} Kg</span></td>
                                <td class="font-bold text-blue num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uj) }}</td>
                                <td class="font-bold text-green num">{{ rupiah(r.pend) }}</td>
                                <td class="font-bold text-jasa num">{{ rupiah(r.servis) }}</td>
                                <td class="font-bold num" :class="r.bersih < 0 ? 'text-red' : 'text-green'">{{ rupiah(r.bersih) }}</td>
                            </tr>
                            <tr v-if="rekapArmada.length === 0">
                                <td colspan="10" class="empty-state">{{ siap ? 'Belum ada armada terdaftar.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="rekapArmada.length">
                            <tr>
                                <td colspan="3" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num">{{ ringkas.trip }}</td>
                                <td class="num">{{ angka(ringkas.tonase) }} Kg</td>
                                <td class="num text-blue">{{ rupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.uj) }}</td>
                                <td class="num text-green">{{ rupiah(ringkas.pend) }}</td>
                                <td class="num text-jasa">{{ rupiah(ringkas.servis) }}</td>
                                <td class="num" :class="ringkas.bersih < 0 ? 'text-red' : 'text-green'">{{ rupiah(ringkas.bersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 2. Semua perjalanan -->
            <div class="table-wrapper">
                <div class="table-title">Semua Perjalanan · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-trip">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Armada</th>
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
                            <tr v-for="(r, i) in perjalananTampil" :key="r.id">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td><span class="link-blue">{{ tanggalPendek(r.tanggal) }}</span></td>
                                <td>
                                    <span class="font-bold">{{ namaArmada(r.nopol) }}</span>
                                    <span class="badge-nopol gap-left">{{ r.nopol }}</span>
                                </td>
                                <td class="font-bold">{{ r.nama_sopir || '-' }}</td>
                                <td class="font-bold">{{ r.asal }} <span class="arrow">→</span> {{ r.tujuan }}</td>
                                <td><span class="chip">{{ r.muatan }}</span></td>
                                <td class="num"><span class="link-blue">{{ angka(r.tonase) }} Kg</span></td>
                                <td class="font-bold text-blue num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uang_jalan) }}</td>
                                <td class="col-sumber">{{ r.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green num">{{ rupiah(r.pendapatan) }}</td>
                                <td>{{ r.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="perjalananTampil.length === 0">
                                <td colspan="12" class="empty-state">{{ siap ? 'Tidak ada perjalanan pada periode ini.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="perjalananTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num">{{ angka(ringkas.tonase) }} Kg</td>
                                <td class="num text-blue">{{ rupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.uj) }}</td>
                                <td></td>
                                <td class="num text-green">{{ rupiah(ringkas.pend) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 3. Semua servis -->
            <div class="table-wrapper">
                <div class="table-title">Semua Servis · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-servis">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Armada</th>
                                <th>Sopir</th>
                                <th>Kategori</th>
                                <th>Deskripsi / Perbaikan</th>
                                <th class="num">Harga Barang</th>
                                <th class="num">Tarif Jasa</th>
                                <th class="num">Total Biaya</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(r, i) in servisTampil" :key="r.id">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td><span class="link-blue">{{ tanggalPendek(r.tanggal) }}</span></td>
                                <td>
                                    <span class="font-bold">{{ namaArmada(r.nopol) }}</span>
                                    <span class="badge-nopol gap-left">{{ r.nopol }}</span>
                                </td>
                                <td class="font-bold">{{ sopirServis(r) }}</td>
                                <td><span class="chip">{{ r.kategori }}</span></td>
                                <td class="cell-desc">{{ r.deskripsi }}</td>
                                <td class="font-bold text-blue num">{{ rupiah(r.harga_barang) }}</td>
                                <td class="font-bold text-jasa num">{{ rupiah(r.tarif_jasa) }}</td>
                                <td class="font-bold text-red num">{{ rupiah(totalServis(r)) }}</td>
                                <td>{{ r.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="servisTampil.length === 0">
                                <td colspan="10" class="empty-state">{{ siap ? 'Tidak ada servis pada periode ini.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="servisTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num text-blue">{{ rupiah(ringkas.barang) }}</td>
                                <td class="num text-jasa">{{ rupiah(ringkas.jasa) }}</td>
                                <td class="num text-red">{{ rupiah(ringkas.servis) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Catatan cara membaca (hanya tampil saat dicetak) -->
            <p class="print-note">
                Cara membaca: Pendapatan = ongkos mobil dikurangi uang jalan. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.
            </p>

            <div class="footer-note no-print">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/></svg>
                <span>Data digabung dari History Mobil dan Rekap Servis semua armada berdasarkan plat nomor. Halaman ini memuat ulang otomatis saat ada input baru, saat tab dibuka kembali, dan tiap 30 detik. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

// ===== Data mentah dari server =====
const armadas = ref([]);
const perjalanan = ref([]);
const servis = ref([]);
const siap = ref(false);
const memuat = ref(false);
const galat = ref('');
const terakhirDimuat = ref('');

const muatData = async () => {
    if (memuat.value) return;
    memuat.value = true;
    try {
        const [a, h, s] = await Promise.all([
            axios.get('/api/armadas'),
            axios.get('/api/history-mobil'),
            axios.get('/api/rekap-servis')
        ]);
        armadas.value = a.data || [];
        perjalanan.value = h.data || [];
        servis.value = s.data || [];
        galat.value = '';
        terakhirDimuat.value = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        siap.value = true;
    } catch (e) {
        console.error('Gagal memuat rincian keseluruhan:', e);
        galat.value = 'Gagal memuat data. Coba klik Segarkan.';
    } finally {
        memuat.value = false;
    }
};

// ===== Pembantu =====
const norm = (v) => (v || '').toString().toLowerCase().replace(/\s+/g, '');
const num = (v) => Number(v) || 0;
const potongTanggal = (t) => (t || '').toString().slice(0, 10);
const rupiah = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num(v));
const angka = (v) => num(v).toLocaleString('id-ID');
const tanggalPendek = (t) => {
    const p = potongTanggal(t).split('-');
    return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : (t || '-');
};
// "2026-10-15" -> { y: 2026, m: 10 }
const periodeDari = (tgl) => {
    const s = (tgl || '').toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};
// Biaya satu servis = harga barang + tarif jasa (sama dengan Rekap Servis)
const totalServis = (s) => num(s.total) || (num(s.harga_barang) + num(s.tarif_jasa));

const daftarArmada = computed(() => armadas.value);
const peta = computed(() => {
    const m = {};
    armadas.value.forEach(a => { m[norm(a.plat_nomor)] = a; });
    return m;
});

// Set plat nomor yang MASIH terdaftar di daftar armada.
// Dipakai untuk menyaring data lama supaya perjalanan/servis dari
// armada yang sudah dihapus tidak ikut masuk ke rincian & total.
const platTerdaftar = computed(() => new Set(Object.keys(peta.value)));

// Apakah item (perjalanan / servis) masih punya armada yang terdaftar
const armadaTerdaftar = (item) => platTerdaftar.value.has(norm(item.nopol));


const namaArmada = (nopol) => peta.value[norm(nopol)]?.nama_armada || 'Tidak Terdaftar';
// Nama field di data servis adalah nama_sopir (nama_supir dipertahankan sebagai cadangan)
const sopirServis = (r) => r.nama_sopir || r.nama_supir || peta.value[norm(r.nopol)]?.nama_sopir || '-';

// ===== Filter tahun, bulan, armada =====
const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan dalam tahun itu
const armadaDipilih = ref('semua');
let periodeSudahDiatur = false;

// Saat data pertama tiba, langsung buka bulan terbaru yang ada isinya (perjalanan atau servis)
watch([perjalanan, servis], () => {
    if (periodeSudahDiatur || !siap.value) return;
    periodeSudahDiatur = true;
    const tanggal = [...perjalanan.value, ...servis.value].map(i => potongTanggal(i.tanggal)).filter(Boolean).sort();
    if (tanggal.length) {
        const p = periodeDari(tanggal[tanggal.length - 1]);
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
    }
});

const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    [...perjalanan.value, ...servis.value]
        .filter(armadaTerdaftar)   // hanya armada yang masih terdaftar
        .forEach(i => { const p = periodeDari(i.tanggal); if (p.y) s.add(p.y); });
    return [...s].sort((a, b) => b - a);
});

const cocokArmada = (item) => {
    // Armada yang sudah dihapus dari daftar armada TIDAK ikut dihitung
    if (!armadaTerdaftar(item)) return false;
    // Lalu filter sesuai armada yang dipilih (semua atau salah satu)
    return armadaDipilih.value === 'semua' || norm(item.nopol) === armadaDipilih.value;
};

// Jumlah catatan (perjalanan + servis) per bulan pada tahun terpilih; indeks 0 = seluruh tahun
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    [...perjalanan.value, ...servis.value].filter(cocokArmada).forEach(i => {
        const p = periodeDari(i.tanggal);
        if (p.y === filterTahun.value && p.m >= 1 && p.m <= 12) { arr[p.m]++; arr[0]++; }
    });
    return arr;
});

const labelPeriode = computed(() =>
    filterBulan.value === 0
        ? `Semua Bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`
);
const labelArmada = computed(() => (armadaDipilih.value === 'semua' ? 'Semua Armada' : namaArmada(armadaDipilih.value)));

const lolos = (item) => {
    const p = periodeDari(item.tanggal);
    return p.y === filterTahun.value && (filterBulan.value === 0 || p.m === filterBulan.value) && cocokArmada(item);
};
const urut = (list) => [...list].sort((a, b) => {
    const ta = potongTanggal(a.tanggal), tb = potongTanggal(b.tanggal);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return num(a.id) - num(b.id);
});

const perjalananTampil = computed(() => urut(perjalanan.value.filter(lolos)));
const servisTampil = computed(() => urut(servis.value.filter(lolos)));

// ===== Ringkasan =====
const ringkas = computed(() => {
    const p = perjalananTampil.value, s = servisTampil.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);
    const pend = jumlah(p, i => num(i.pendapatan));
    const biayaServis = jumlah(s, totalServis);
    return {
        trip: p.length,
        tonase: jumlah(p, i => num(i.tonase)),
        ongkos: jumlah(p, i => num(i.ongkos)),
        uj: jumlah(p, i => num(i.uang_jalan)),
        pend,
        barang: jumlah(s, i => num(i.harga_barang)),
        jasa: jumlah(s, i => num(i.tarif_jasa)),
        servis: biayaServis,
        jumlahServis: s.length,
        bersih: pend - biayaServis
    };
});

// Ikon kartu (satu path per ikon) dan kelas warna kartu (lihat bagian CSS berwarna)
const IKON = {
    trip: 'M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z M12 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
    tonase: 'M21 8l-9-5-9 5 9 5z M3 8v8l9 5 9-5V8 M12 13v8',
    uj: 'M7 17L17 7 M8 7h9v9',
    pend: 'M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
    servis: 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z',
    bersih: 'M3 17l6-6 4 4 8-8 M15 7h6v6'
};

const kartu = computed(() => {
    const r = ringkas.value;
    return [
        { label: 'Total Perjalanan', nilai: `${r.trip} Ritase`, catatan: '', warna: '', kelas: 'kt-trip', ikon: IKON.trip },
        { label: 'Total Tonase', nilai: `${angka(r.tonase)} Kg`, catatan: `${(r.tonase / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} ton`, warna: '', kelas: 'kt-tonase', ikon: IKON.tonase },
        { label: 'Uang Jalan', nilai: rupiah(r.uj), catatan: '', warna: '', kelas: 'kt-uj', ikon: IKON.uj },
        { label: 'Pendapatan Perjalanan', nilai: rupiah(r.pend), catatan: 'Ongkos dikurangi uang jalan', warna: '', kelas: 'kt-pend', ikon: IKON.pend },
        { label: 'Biaya Servis', nilai: rupiah(r.servis), catatan: `${r.jumlahServis} servis`, warna: '', kelas: 'kt-servis', ikon: IKON.servis },
        { label: 'Pendapatan Bersih', nilai: rupiah(r.bersih), catatan: r.bersih < 0 ? 'Servis lebih besar dari pendapatan' : 'Setelah dikurangi servis', warna: '', kelas: r.bersih < 0 ? 'kt-bersih negatif' : 'kt-bersih', ikon: IKON.bersih }
    ];
});

// ===== Rekap per armada =====
const rekapArmada = computed(() => {
    const baris = {};
    const siapkan = (plat, nama, sopir) => {
        const k = norm(plat);
        if (!baris[k]) baris[k] = { plat, nama, sopir, trip: 0, tonase: 0, ongkos: 0, uj: 0, pend: 0, servis: 0, bersih: 0 };
        return baris[k];
    };
    armadas.value.forEach(a => {
        if (armadaDipilih.value === 'semua' || norm(a.plat_nomor) === armadaDipilih.value) siapkan(a.plat_nomor, a.nama_armada, a.nama_sopir);
    });
    perjalananTampil.value.forEach(h => {
        const r = siapkan(h.nopol, namaArmada(h.nopol), '');
        r.trip += 1; r.tonase += num(h.tonase); r.ongkos += num(h.ongkos); r.uj += num(h.uang_jalan); r.pend += num(h.pendapatan);
    });
    servisTampil.value.forEach(s => { siapkan(s.nopol, namaArmada(s.nopol), '').servis += totalServis(s); });
    return Object.values(baris)
        .map(r => ({ ...r, bersih: r.pend - r.servis }))
        .sort((a, b) => b.bersih - a.bersih);
});

// ===== Cetak & Export =====
const tanggalCetak = computed(() => { const d = new Date(); return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`; });
const cetak = () => window.print();

const exportCsv = () => {
    const esc = (v) => `"${(v ?? '').toString().replace(/"/g, '""')}"`;
    const r = ringkas.value;
    const baris = [];

    baris.push(['RINCIAN KESELURUHAN ARMADA - CV AGENG REJEKI']);
    baris.push(['Periode', labelPeriode.value]);
    baris.push(['Armada', labelArmada.value]);
    baris.push([]);

    baris.push(['RINGKASAN']);
    baris.push(['Total Perjalanan', r.trip]);
    baris.push(['Total Tonase (Kg)', r.tonase]);
    baris.push(['Ongkos Mobil', r.ongkos]);
    baris.push(['Uang Jalan', r.uj]);
    baris.push(['Pendapatan Perjalanan', r.pend]);
    baris.push(['Biaya Servis', r.servis]);
    baris.push(['Pendapatan Bersih', r.bersih]);
    baris.push([]);

    baris.push(['REKAP PER ARMADA']);
    baris.push(['Armada', 'Plat', 'Sopir Tetap', 'Ritase', 'Tonase (Kg)', 'Ongkos Mobil', 'Uang Jalan', 'Pendapatan', 'Servis', 'Pendapatan Bersih']);
    rekapArmada.value.forEach(a => baris.push([a.nama, a.plat, a.sopir, a.trip, a.tonase, a.ongkos, a.uj, a.pend, a.servis, a.bersih]));
    baris.push([]);

    baris.push(['SEMUA PERJALANAN']);
    baris.push(['No', 'Tanggal', 'Armada', 'Nopol', 'Sopir', 'Asal', 'Tujuan', 'Muatan', 'Tonase (Kg)', 'Ongkos Mobil', 'Uang Jalan', 'Sumber Uang Jalan', 'Pendapatan', 'Keterangan']);
    perjalananTampil.value.forEach((i, idx) => baris.push([
        idx + 1, tanggalPendek(i.tanggal), namaArmada(i.nopol), i.nopol, i.nama_sopir, i.asal, i.tujuan, i.muatan,
        num(i.tonase), num(i.ongkos), num(i.uang_jalan), i.sumber_uang_jalan, num(i.pendapatan), i.keterangan || ''
    ]));
    baris.push([]);

    baris.push(['SEMUA SERVIS']);
    baris.push(['No', 'Tanggal', 'Armada', 'Nopol', 'Sopir', 'Kategori', 'Deskripsi', 'Harga Barang', 'Tarif Jasa', 'Total Biaya', 'Keterangan']);
    servisTampil.value.forEach((s, idx) => baris.push([
        idx + 1, tanggalPendek(s.tanggal), namaArmada(s.nopol), s.nopol, sopirServis(s), s.kategori, s.deskripsi,
        num(s.harga_barang), num(s.tarif_jasa), totalServis(s), s.keterangan || ''
    ]));

    const csv = '\ufeff' + baris.map(row => row.map(esc).join(',')).join('\r\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const a = document.createElement('a');
    a.href = url;
    a.download = `rincian-keseluruhan-${filterTahun.value}${filterBulan.value ? '-' + String(filterBulan.value).padStart(2, '0') : ''}.csv`;
    a.click();
    URL.revokeObjectURL(url);
};

// ===== Pembaruan otomatis =====
// Saat halaman dibuka, saat ada input/hapus di halaman lain (event 'dataUpdated'),
// saat tab dibuka kembali, dan tiap 30 detik sebagai cadangan.
let timer = null;
const saatTabAktif = () => { if (document.visibilityState === 'visible') muatData(); };

onMounted(() => {
    muatData();
    window.addEventListener('dataUpdated', muatData);
    window.addEventListener('armadaUpdated', muatData);
    window.addEventListener('armada-updated', muatData);
    document.addEventListener('visibilitychange', saatTabAktif);
    timer = setInterval(() => { if (document.visibilityState === 'visible') muatData(); }, 30000);
});
onUnmounted(() => {
    window.removeEventListener('dataUpdated', muatData);
    window.removeEventListener('armadaUpdated', muatData);
    window.removeEventListener('armada-updated', muatData);
    document.removeEventListener('visibilitychange', saatTabAktif);
    clearInterval(timer);
});
</script>

<!-- Saat dicetak: sembunyikan sidebar dan atur kertas -->
<style>
@media print {
    .sidebar { display: none !important; }
    @page { size: A4 landscape; margin: 0.8cm; }

    html, body, * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    html, body,
    *:has(.page-container) {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        overflow: visible !important;
        position: static !important;
        margin-left: 0 !important;
        padding-left: 0 !important;
        float: none !important;
        break-before: auto !important;
        break-inside: auto !important;
        page-break-before: auto !important;
        page-break-inside: auto !important;
    }

    /* ===== HITAM PUTIH SAAT CETAK, KECUALI 6 KARTU RINGKASAN ===== */

    /* 1. Paksa SEMUA elemen halaman jadi hitam putih */
    .page-container *:not(.stats-grid):not(.stat-card):not(.stat-card *) {
        color: #000 !important;
        background: #fff !important;
        background-image: none !important;
        border-color: #999 !important;
        box-shadow: none !important;
        -webkit-text-fill-color: initial !important;
        text-fill-color: initial !important;
    }

    /* 2. Kembalikan warna asli 6 kartu ringkasan */
    .stats-grid,
    .stat-card,
    .stat-card * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    /* ---- Warna solid untuk cetak (tanpa gradasi) ---- */
.print-kop { background: #1e3a8a !important; }
.stat-card.kt-trip   { background: #dbeafe !important; }
.stat-card.kt-tonase { background: #1d4ed8 !important; }
.stat-card.kt-uj     { background: #dc2626 !important; }
.stat-card.kt-pend   { background: #15803d !important; }
.stat-card.kt-servis { background: #d97706 !important; }
.stat-card.kt-bersih { background: #1e3a8a !important; }
.stat-card.kt-bersih.negatif { background: #9f1239 !important; }
.history-table thead th { background: #dbeafe !important; }
.history-table tfoot td { background: #dbeafe !important; }
.print-note { background: #eff6ff !important; }

    /* 4. Warna teks kartu gelap = putih, kartu trip = hitam */
    .stat-card.kt-tonase *, .stat-card.kt-uj *, .stat-card.kt-pend *,
    .stat-card.kt-servis *, .stat-card.kt-bersih * {
        color: #fff !important;
        background: transparent !important;
        background-image: none !important;
        border-color: transparent !important;
    }
    .stat-card.kt-trip * {
        color: #0f172a !important;
        background: transparent !important;
        background-image: none !important;
        border-color: transparent !important;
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
    max-width: calc(100vw - 260px); /* pas dengan lebar sidebar 260px */
    box-sizing: border-box;
    overflow-x: hidden;
}
.ico { width: 16px; height: 16px; flex-shrink: 0; }
.spin { animation: putar 0.9s linear infinite; }
@keyframes putar { to { transform: rotate(360deg); } }

/* Header */
.page-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; color: var(--ink); margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }
.header-actions { display: flex; gap: 10px; flex-wrap: wrap; }

/* Tombol */
.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.9rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.btn-primary:hover { background-color: var(--brand-dark); }
.btn-secondary { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; }
.btn-secondary:hover:not(:disabled) { background-color: #f1f5f9; }
.btn-secondary:disabled { opacity: 0.55; cursor: not-allowed; }
.btn-primary:focus-visible, .btn-secondary:focus-visible, .month-chip:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

/* Filter */
.filter-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 16px; }
.filter-bar { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
.filter-field label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.8rem; color: #334155; }
.filter-field select {
    min-width: 110px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;
    font-family: inherit; font-size: 0.9rem; font-weight: 700; color: var(--ink); cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.filter-field select.select-armada { min-width: 220px; }
.filter-field select:hover { border-color: #93c5fd; }
.filter-field select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.month-chips { display: flex; gap: 6px; flex-wrap: wrap; flex: 1; min-width: 0; }
.month-chip {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 10px;
    border: 1px solid var(--line); background: #fff; color: #475569; cursor: pointer;
    font-family: inherit; font-size: 0.82rem; font-weight: 600;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.month-chip:hover { border-color: #93c5fd; background: var(--brand-soft); }
.month-chip.empty { color: #94a3b8; }
.month-chip.active { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.chip-count {
    min-width: 18px; padding: 0 6px; border-radius: 999px; background: var(--brand-soft); color: var(--brand-dark);
    font-size: 0.72rem; font-weight: 700; text-align: center; line-height: 18px;
}
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.22); color: #fff; }

.filter-info { margin: 14px 0 0; font-size: 0.82rem; color: var(--muted); line-height: 1.5; }
.filter-info strong { color: var(--ink); }
.info-status { float: right; color: #94a3b8; font-size: 0.76rem; margin-left: 12px; }

/* Ringkasan */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 16px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--brand); border-radius: 12px;
    padding: 15px 18px; display: flex; flex-direction: column; gap: 6px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.stat-sub { font-size: 0.75rem; color: var(--muted); font-weight: 600; }

/* Kartu tabel */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); gap: 20px; width: 100%; box-sizing: border-box; overflow: hidden;
}
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; letter-spacing: 0.01em; }
.table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-track { background: #f8fafc; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #93c5fd; }

.history-table { width: 100%; border-collapse: separate; border-spacing: 0; text-align: left; }
.table-rekap { min-width: 1200px; }
.table-trip { min-width: 1700px; }
.table-servis { min-width: 1500px; }
.history-table thead th {
    background: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700;
    padding: 13px 20px; border-bottom: 1px solid var(--brand-line); white-space: nowrap;
}
.history-table td { padding: 14px 20px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; vertical-align: middle; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background: #f6f9ff; }
.history-table tbody tr:last-child td { border-bottom: none; }
.history-table tfoot td {
    padding: 14px 20px; background: var(--brand-soft); border-top: 2px solid var(--brand-line);
    font-size: 0.88rem; font-weight: 800; color: var(--brand-deep); white-space: nowrap;
}
.tfoot-label { text-align: right; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 260px; max-width: 360px; line-height: 1.45; }
.arrow { color: var(--brand); margin: 0 4px; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
.gap-left { margin-left: 8px; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 34px 20px !important; color: var(--muted); font-weight: 500; }

.footer-note {
    background: var(--brand-soft); padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 10px;
    font-size: 0.83rem; color: var(--brand-deep); border: 1px solid var(--brand-line); line-height: 1.5;
}

/* Kop cetak: tersembunyi di layar */
.print-kop, .print-note { display: none; }

/* Responsif */
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .info-status { float: none; display: block; margin: 6px 0 0; }
    .filter-field, .filter-field select, .filter-field select.select-armada { width: 100%; box-sizing: border-box; }
}

/* ===== TAMPILAN BERWARNA (disamakan dengan halaman History dan Rekap Servis) ===== */

/* Warna teks angka: biru = uang masuk/barang, merah = uang jalan & total servis,
   oranye = tarif jasa, hijau = pendapatan. Ubah di sini kalau mau ganti. */
.text-blue   { color: #1d4ed8 !important; font-weight: 800; }
.text-orange { color: #dc2626 !important; font-weight: 800; }
.text-jasa   { color: #b45309 !important; font-weight: 800; }
.text-red    { color: #dc2626 !important; font-weight: 800; }
.text-green  { color: #16a34a !important; font-weight: 800; }
.history-table tfoot td.text-green { color: #15803d !important; }
.history-table tbody td.text-gray { color: #64748b; }
.history-table tbody td.col-sumber { color: #3730a3; font-weight: 700; }
.link-blue { color: #1d4ed8; }
.chip { background: #ccfbf1; color: #0f766e; border: 1px solid #99f6e4; }
.badge-nopol { background: #dbeafe; border-color: #93c5fd; color: #1e3a8a; }

/* Kartu ringkasan: ikon + latar warna */
.card-head { display: flex; align-items: center; gap: 10px; }
.card-ico { width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
.card-ico svg { width: 18px; height: 18px; }

.stat-card.kt-trip { background: #eef4ff; border-color: #93c5fd; border-left-color: var(--brand); }
.stat-card.kt-trip .card-ico { background: #dbeafe; color: var(--brand-dark); }

.stat-card.kt-tonase  { background: var(--brand-dark); border-color: var(--brand-dark); border-left-color: var(--brand-deep); box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6); }
.stat-card.kt-uj      { background: #dc2626; border-color: #dc2626; border-left-color: #b91c1c; box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6); }
.stat-card.kt-pend    { background: #15803d; border-color: #15803d; border-left-color: #166534; box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6); }
.stat-card.kt-servis  { background: #d97706; border-color: #d97706; border-left-color: #b45309; box-shadow: 0 8px 24px -12px rgba(217, 119, 6, 0.6); }
.stat-card.kt-bersih  { background: var(--brand-deep); border-color: var(--brand-deep); border-left-color: #0f1f55; box-shadow: 0 8px 24px -12px rgba(30, 58, 138, 0.7); }
.stat-card.kt-bersih.negatif { background: #9f1239; border-color: #9f1239; border-left-color: #881337; box-shadow: 0 8px 24px -12px rgba(159, 18, 57, 0.7); }

.stat-card.kt-tonase .stat-label, .stat-card.kt-uj .stat-label, .stat-card.kt-pend .stat-label,
.stat-card.kt-servis .stat-label, .stat-card.kt-bersih .stat-label,
.stat-card.kt-tonase .stat-sub, .stat-card.kt-uj .stat-sub, .stat-card.kt-pend .stat-sub,
.stat-card.kt-servis .stat-sub, .stat-card.kt-bersih .stat-sub { color: rgba(255, 255, 255, 0.88); }
.stat-card.kt-tonase .stat-value, .stat-card.kt-uj .stat-value, .stat-card.kt-pend .stat-value,
.stat-card.kt-servis .stat-value, .stat-card.kt-bersih .stat-value { color: #fff !important; }
.stat-card.kt-tonase .card-ico, .stat-card.kt-uj .card-ico, .stat-card.kt-pend .card-ico,
.stat-card.kt-servis .card-ico, .stat-card.kt-bersih .card-ico { background: rgba(255, 255, 255, 0.2); color: #fff; }

/* Kartu utama dan filter */
.main-card { background: linear-gradient(180deg, #ffffff 0%, #f5f9ff 100%); border: 1.5px solid #bfdbfe; }
.filter-card { background: #eaf2ff; border: 1.5px solid #93c5fd; }
.filter-field label { color: #1e40af; }
.month-chip { background: #fff; border-color: #bfdbfe; color: #1e40af; }
.month-chip:hover { background: #dbeafe; border-color: #60a5fa; }
.month-chip.active { background: linear-gradient(135deg, #2563eb, #1d4ed8); border-color: #1d4ed8; color: #fff; }
.month-chip.empty { color: #94a3b8; background: #f8fafc; }
.month-chip.empty .chip-count { background: #e2e8f0; color: #64748b; }
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.25); color: #fff; }

/* Pembungkus dan judul tabel */
.table-wrapper { border: 1.5px solid #60a5fa; border-radius: 12px; background: #fff; box-shadow: 0 2px 10px -4px rgba(37, 99, 235, 0.25); }
.table-title { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6); color: #fff; }

/* Judul kolom */
.history-table thead th { background: #dbeafe; color: #1e3a8a; border-bottom: 2px solid #60a5fa; border-right: 1px solid #bfdbfe; }
.history-table thead th:last-child { border-right: none; }
.table-rekap thead th:nth-child(6), .table-trip thead th:nth-child(8), .table-servis thead th:nth-child(7) { color: #1d4ed8; }
.table-rekap thead th:nth-child(7), .table-trip thead th:nth-child(9), .table-servis thead th:nth-child(9) { color: #dc2626; }
.table-rekap thead th:nth-child(8), .table-rekap thead th:nth-child(10), .table-trip thead th:nth-child(11) { color: #16a34a; }
.table-rekap thead th:nth-child(9), .table-servis thead th:nth-child(8) { color: #b45309; }

/* Garis pembatas sel */
.history-table th, .history-table td { border-right: 1px solid #d6e4f7; border-bottom: 1px solid #d6e4f7; }
.history-table th:last-child, .history-table td:last-child { border-right: none; }
.history-table tbody tr:last-child td { border-bottom: 1px solid #d6e4f7; }

/* Isi tabel: zebra biru muda, tanpa latar merah/hijau */
.history-table tbody td { background: transparent !important; }
.history-table tbody tr { background: #ffffff !important; }
.history-table tbody tr:nth-child(even) { background: #f5f9ff !important; }
.history-table tbody tr:hover { background: #e8f1ff !important; }

/* Baris total */
.history-table tfoot td { background: #dbeafe !important; border-top: 2px solid #60a5fa; color: #1e3a8a; }

/* Catatan bawah */
.footer-note { background: #e0edff; border: 1.5px solid #93c5fd; }

/* Semua kolom rata tengah */
.history-table th, .history-table td, .history-table thead th.num { text-align: center !important; }
.tfoot-label { text-align: right !important; }
.cell-desc { text-align: center !important; }

/* ===== GRADASI (layar) ===== */
.stat-card.kt-trip   { background: linear-gradient(135deg, #eef4ff, #cfe0ff); }
.stat-card.kt-tonase { background: linear-gradient(135deg, #1e40af, #3b82f6); }
.stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #ef4444); }
.stat-card.kt-pend   { background: linear-gradient(135deg, #166534, #22a559); }
.stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #f59e0b); }
.stat-card.kt-bersih { background: linear-gradient(135deg, #0f1f55, #1d4ed8); }
.stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #881337, #e11d48); }

.filter-card { background: linear-gradient(135deg, #eaf2ff, #d3e4ff); }
.btn-primary { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
.btn-primary:hover { background: linear-gradient(135deg, #1d4ed8, #1e3a8a); }
.history-table thead th { background: linear-gradient(180deg, #eaf2ff, #cfe0ff); }
.history-table tfoot td { background: linear-gradient(180deg, #e3eeff, #c3d9fb) !important; }
.footer-note { background: linear-gradient(135deg, #eef5ff, #d6e6ff); }

/* =====================================================================
   ===== DISAMAKAN DENGAN HISTORY / REKAP SERVIS / LAPORAN (hanya layar) =====
   Latar gradasi, judul bergradasi, garis aksen, ikon besar, dan animasi
   timbul saat kursor mendekat. Tidak mengubah logika maupun hasil cetak.
   ===================================================================== */
@media screen {

    .page-container {
        --pop-ease: cubic-bezier(0.34, 1.56, 0.64, 1);
        --pop-dur: 0.28s;
        background-color: #f1f6ff;
        background-image:
            radial-gradient(900px 420px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 60%),
            radial-gradient(800px 380px at 100% 0%, rgba(59, 130, 246, 0.12), transparent 60%),
            linear-gradient(180deg, #f1f6ff 0%, #eaf1ff 55%, #f6f8ff 100%);
        background-attachment: local;
    }

    /* ----- Judul halaman: teks gradasi ----- */
    .header-text h1 {
        background-image: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #3b82f6 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    /* ----- Tombol header ----- */
    .btn-primary,
    .btn-secondary,
    .month-chip {
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }
    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.7);
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 16px 26px -10px rgba(37, 99, 235, 0.85);
    }
    .btn-secondary { background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%); }
    .btn-secondary:hover:not(:disabled) {
        background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 10px 18px -10px rgba(15, 23, 42, 0.35);
    }
    .btn-primary:active,
    .btn-secondary:active:not(:disabled) { transform: translateY(0) scale(0.97); transition-duration: 0.08s; }

    /* ----- Filter ----- */
    .filter-card {
        background: linear-gradient(135deg, #e6f0ff 0%, #d3e4ff 100%);
        border-color: #93c5fd;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, border-color 0.2s ease;
    }
    .filter-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 26px -16px rgba(37, 99, 235, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }
    .filter-field label { color: #1e40af; }
    .filter-field select { transition: transform var(--pop-dur) var(--pop-ease), border-color 0.2s ease, box-shadow 0.2s ease; }
    .filter-field select:hover { transform: translateY(-2px); box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.5); }

    .month-chip { background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%); }
    .month-chip:hover {
        background: linear-gradient(180deg, #eaf2ff 0%, #dbeafe 100%);
        transform: translateY(-3px) scale(1.07);
        box-shadow: 0 10px 16px -8px rgba(37, 99, 235, 0.55);
        position: relative;
        z-index: 2;
    }
    .month-chip.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
        box-shadow: 0 6px 14px -6px rgba(37, 99, 235, 0.7);
    }
    .month-chip.active:hover { box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.85); }
    .month-chip.empty { background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); }
    .month-chip:active { transform: scale(0.96); transition-duration: 0.08s; }
    .chip-count { background: linear-gradient(135deg, #dbeafe, #e0e7ff); }
    .month-chip.active .chip-count { background: rgba(255, 255, 255, 0.28); }

    /* ----- Kartu ringkasan: ikon lebih besar, kilau, dan timbul ----- */
    .stats-grid .stat-card {
        position: relative;
        overflow: hidden;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, filter var(--pop-dur) ease;
        will-change: transform;
        cursor: default;
    }
    .stats-grid .stat-card::after {
        content: '';
        position: absolute;
        right: -34px; top: -34px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.35) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
        transition: transform 0.4s ease;
    }
    .stats-grid .stat-card:hover {
        transform: translateY(-8px) scale(1.035);
        filter: saturate(1.08) brightness(1.03);
        z-index: 5;
    }
    .stats-grid .stat-card:hover::after { transform: scale(1.5); }
    .stats-grid .stat-card.kt-trip:hover   { box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.65); }
    .stats-grid .stat-card.kt-tonase:hover { box-shadow: 0 24px 40px -14px rgba(29, 78, 216, 0.85); }
    .stats-grid .stat-card.kt-uj:hover     { box-shadow: 0 24px 40px -14px rgba(220, 38, 38, 0.85); }
    .stats-grid .stat-card.kt-pend:hover   { box-shadow: 0 24px 40px -14px rgba(21, 128, 61, 0.85); }
    .stats-grid .stat-card.kt-servis:hover { box-shadow: 0 24px 40px -14px rgba(217, 119, 6, 0.85); }
    .stats-grid .stat-card.kt-bersih:hover { box-shadow: 0 24px 40px -14px rgba(30, 58, 138, 0.85); }
    .stats-grid .stat-card.kt-bersih.negatif:hover { box-shadow: 0 24px 40px -14px rgba(159, 18, 57, 0.85); }

    .stats-grid .card-head { gap: 12px; }
    .stats-grid .card-ico {
        width: 42px; height: 42px; border-radius: 13px;
        box-shadow: 0 4px 10px -3px rgba(15, 23, 42, 0.4);
        transition: transform var(--pop-dur) var(--pop-ease);
    }
    .stats-grid .card-ico svg { width: 24px; height: 24px; stroke-width: 2.3; }
    .stats-grid .stat-card:hover .card-ico { transform: scale(1.14) rotate(-6deg); }
    .stats-grid .stat-card .stat-label { font-size: 0.84rem; }
    .stats-grid .stat-card .stat-value { font-size: 1.35rem; }
    .stats-grid .stat-card.kt-trip .card-ico { background: linear-gradient(135deg, #2563eb, #1e40af); color: #fff; }

    /* ----- Kartu utama: garis aksen gradasi di atas ----- */
    .main-card {
        position: relative;
        background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 60%, #eef4ff 100%);
        border-color: #bfdbfe;
        box-shadow: 0 2px 4px rgba(15, 23, 42, 0.04), 0 22px 50px -26px rgba(37, 99, 235, 0.45);
        padding-top: 27px;
        transition: box-shadow 0.3s ease;
    }
    .main-card::before {
        content: '';
        position: absolute;
        left: 0; right: 0; top: 0;
        height: 5px;
        background: linear-gradient(90deg, #2563eb 0%, #3b82f6 50%, #38bdf8 100%);
    }
    .main-card:hover {
        box-shadow: 0 2px 4px rgba(15, 23, 42, 0.05), 0 30px 60px -28px rgba(37, 99, 235, 0.55);
    }

    /* ----- Tabel ----- */
    .table-wrapper {
        border-color: #3b82f6;
        box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55);
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .table-wrapper:hover { box-shadow: 0 22px 44px -22px rgba(37, 99, 235, 0.7); }
    .table-title {
        background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
        letter-spacing: 0.01em;
    }

    .history-table thead th {
        background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
        border-bottom: 2px solid #3b82f6;
    }
    .history-table tfoot td {
        background: linear-gradient(180deg, #dbe7ff 0%, #c3d9fb 100%) !important;
        border-top: 2px solid #3b82f6;
    }

    /* Zebra bergradasi + baris timbul saat kursor di atasnya */
    .history-table tbody tr {
        position: relative;
        background: linear-gradient(90deg, #ffffff 0%, #fafcff 100%) !important;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, background 0.2s ease;
    }
    .history-table tbody tr:nth-child(even) { background: linear-gradient(90deg, #f3f8ff 0%, #eaf2ff 100%) !important; }
    .history-table tbody tr:hover {
        background: linear-gradient(90deg, #e4efff 0%, #dbeafe 100%) !important;
        transform: translateY(-3px) scale(1.006);
        box-shadow: 0 12px 22px -10px rgba(37, 99, 235, 0.55);
        z-index: 3;
    }

    /* Label kecil ikut menonjol saat baris di-hover */
    .badge-nopol {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-color: #93c5fd;
        box-shadow: 0 2px 6px -3px rgba(37, 99, 235, 0.5);
    }
    .chip {
        background: linear-gradient(135deg, #ccfbf1 0%, #a7f3d0 100%);
        border-color: #6ee7b7;
        color: #065f46;
    }
    .badge-nopol,
    .chip {
        display: inline-block;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow 0.2s ease;
    }
    .history-table tbody tr:hover .badge-nopol,
    .history-table tbody tr:hover .chip {
        transform: scale(1.1);
        box-shadow: 0 6px 12px -6px rgba(37, 99, 235, 0.6);
    }

    /* Scrollbar tabel */
    .table-responsive::-webkit-scrollbar-track { background: #e8f0ff; }
    .table-responsive::-webkit-scrollbar-thumb { background: linear-gradient(90deg, #60a5fa, #818cf8); border-radius: 8px; }
    .table-responsive::-webkit-scrollbar-thumb:hover { background: linear-gradient(90deg, #3b82f6, #3b82f6); }

    /* ----- Catatan bawah ----- */
    .footer-note {
        background: linear-gradient(90deg, #e0edff 0%, #d6e6ff 100%);
        border-color: #93c5fd;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease;
    }
    .footer-note:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.5);
    }
    .footer-note .ico {
        width: 30px; height: 30px; padding: 6px; box-sizing: border-box; border-radius: 9px;
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: #fff;
        box-shadow: 0 4px 10px -3px rgba(37, 99, 235, 0.6);
        transition: transform 0.3s ease;
    }
    .footer-note:hover .ico { transform: scale(1.1) rotate(-6deg); }
}

/* ===== KARTU RINGKASAN: gradasi seperti kartu di Dashboard (hanya layar) ===== */
@media screen {
    .stats-grid .stat-card {
        border: none;
        border-radius: 16px;
        padding: 20px;
        gap: 8px;
    }
    .stats-grid .stat-card::after { display: none; }
    .stats-grid .stat-card:hover { filter: none; }

    .stats-grid .stat-card.kt-trip   { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
    .stats-grid .stat-card.kt-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
    .stats-grid .stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #f87171); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3), 0 4px 6px -4px rgba(239, 68, 68, 0.3); }
    .stats-grid .stat-card.kt-pend   { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }
    .stats-grid .stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #fbbf24); box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3), 0 4px 6px -4px rgba(245, 158, 11, 0.3); }
    .stats-grid .stat-card.kt-bersih { background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3), 0 4px 6px -4px rgba(59, 130, 246, 0.3); }
    .stats-grid .stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #9f1239, #fb7185); box-shadow: 0 10px 15px -3px rgba(244, 63, 94, 0.3), 0 4px 6px -4px rgba(244, 63, 94, 0.3); }

    .stats-grid .stat-card.kt-trip:hover   { box-shadow: 0 22px 36px -14px rgba(124, 58, 237, 0.65); }
    .stats-grid .stat-card.kt-tonase:hover { box-shadow: 0 22px 36px -14px rgba(3, 105, 161, 0.7); }
    .stats-grid .stat-card.kt-uj:hover     { box-shadow: 0 22px 36px -14px rgba(220, 38, 38, 0.7); }
    .stats-grid .stat-card.kt-pend:hover   { box-shadow: 0 22px 36px -14px rgba(21, 128, 61, 0.7); }
    .stats-grid .stat-card.kt-servis:hover { box-shadow: 0 22px 36px -14px rgba(217, 119, 6, 0.7); }
    .stats-grid .stat-card.kt-bersih:hover { box-shadow: 0 22px 36px -14px rgba(30, 58, 138, 0.75); }
    .stats-grid .stat-card.kt-bersih.negatif:hover { box-shadow: 0 22px 36px -14px rgba(159, 18, 57, 0.75); }

    /* Teks dan ikon putih, ikon berlatar putih transparan (seperti Dashboard) */
    .stats-grid .stat-card .stat-label,
    .stats-grid .stat-card .stat-sub { color: rgba(255, 255, 255, 0.9); }
    .stats-grid .stat-card .stat-value { color: #fff !important; }
    .stats-grid .stat-card .card-ico,
    .stats-grid .stat-card.kt-trip .card-ico { background: rgba(255, 255, 255, 0.2); color: #fff; box-shadow: none; }
}

/* ===== BARIS TOTAL (layar): dibuat serupa dengan isi tabel, tidak terlalu biru ===== */
@media screen {
    .history-table tfoot td {
        background: #eef4ff !important;
        border-top: 2px solid #bfdbfe !important;
        border-color: #d6e4f7;
        color: #1e3a8a;
    }
}

/* ===== KARTU PERJALANAN (layar): disamakan dengan tampilan cetak ===== */
@media screen {
    .page-container .stats-grid .stat-card.kt-trip {
        background: #dbeafe;
        background-image: none;
        border: 1px solid #93c5fd;
        border-left: 4px solid #2563eb;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -4px rgba(37, 99, 235, 0.2);
    }
    .page-container .stats-grid .stat-card.kt-trip:hover { box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.55); }
    .page-container .stats-grid .stat-card.kt-trip .stat-label,
    .page-container .stats-grid .stat-card.kt-trip .stat-sub { color: #475569; }
    .page-container .stats-grid .stat-card.kt-trip .stat-value { color: #0f172a !important; }
    .page-container .stats-grid .stat-card.kt-trip .card-ico { background: #dbeafe; color: #1d4ed8; box-shadow: none; }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .btn-primary, .btn-secondary, .month-chip, .filter-card, .filter-field select,
    .stats-grid .stat-card, .stats-grid .stat-card::after, .stats-grid .card-ico,
    .history-table tbody tr, .badge-nopol, .chip, .footer-note, .footer-note .ico {
        transition: none !important;
        transform: none !important;
    }
}

/* ===== CETAK (BERWARNA) ===== */
@media print {
    .no-print { display: none !important; }

    /* Paksa warna latar ikut tercetak */
    .page-container, .page-container * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    .page-container { max-width: none !important; width: 100% !important; padding: 0 !important; background: #fff !important; min-height: 0; }

    /* Kop berwarna */
    .print-kop {
        display: flex; justify-content: space-between; align-items: flex-end; gap: 16px;
        background: #1d4ed8; color: #fff;
        border-bottom: 3px solid #f59e0b; border-radius: 6px 6px 0 0;
        padding: 10px 14px; margin-bottom: 10px;
    }
    .print-kop h2 { margin: 0; font-size: 14pt; font-weight: 800; letter-spacing: 0.04em; color: #fff; }
    .print-kop p { margin: 2px 0 0; font-size: 8pt; color: #dbeafe; }
    .print-kop p strong { color: #fff; }
    .print-kop-right { text-align: right; }

    /* Kartu ringkasan berwarna */
    .stats-grid { grid-template-columns: repeat(6, 1fr); gap: 6px; margin-bottom: 10px; }
    .stat-card { padding: 6px 8px; box-shadow: none !important; break-inside: avoid; border-left-width: 3px; gap: 3px; }
    .card-head { gap: 5px; }
    .card-ico { width: 14px; height: 14px; border-radius: 4px; }
    .card-ico svg { width: 9px; height: 9px; }
    .stat-value { font-size: 9pt; }
    .stat-label, .stat-sub { font-size: 6.5pt; }

    /* Tabel berwarna */
    .main-card { box-shadow: none; border: none; background: #fff; padding: 0; gap: 12px; }
    .table-wrapper { break-inside: auto; box-shadow: none; }
    .table-responsive { overflow: visible; }
    .history-table, .table-rekap, .table-trip, .table-servis { min-width: 0; }
    .history-table thead th, .history-table td, .history-table tfoot td { padding: 4px 6px; font-size: 7pt; white-space: normal; }
    .history-table thead { display: table-header-group; }
    .history-table tr { break-inside: avoid; }
    .table-title { padding: 6px 10px; font-size: 8.5pt; }

    /* ---- Warna cetak dengan !important ----
       Supaya menang atas aturan cetak global aplikasi yang memutihkan latar dan menghitamkan teks/garis. */

    /* Kop */
    .print-kop { background: linear-gradient(90deg, #1e3a8a, #1d4ed8 60%, #3b82f6) !important; color: #fff !important; border-bottom: 3px solid #f59e0b !important; }
    .print-kop h2, .print-kop p strong { color: #fff !important; }
    .print-kop p { color: #dbeafe !important; }

    /* Kartu ringkasan */
    .stat-card { border: 1px solid #cbd5e1 !important; border-left-width: 3px !important; }
    .stat-card.kt-trip   { background: #eef4ff !important; border-color: #93c5fd !important; border-left-color: #2563eb !important; }
    .stat-card.kt-tonase { background: #1d4ed8 !important; border-color: #1d4ed8 !important; border-left-color: #1e3a8a !important; }
    .stat-card.kt-uj     { background: #dc2626 !important; border-color: #dc2626 !important; border-left-color: #b91c1c !important; }
    .stat-card.kt-pend   { background: #15803d !important; border-color: #15803d !important; border-left-color: #166534 !important; }
    .stat-card.kt-servis { background: #d97706 !important; border-color: #d97706 !important; border-left-color: #b45309 !important; }
    .stat-card.kt-bersih { background: #1e3a8a !important; border-color: #1e3a8a !important; border-left-color: #0f1f55 !important; }
    .stat-card.kt-bersih.negatif { background: #9f1239 !important; border-color: #9f1239 !important; border-left-color: #881337 !important; }

    .stat-card.kt-trip .stat-label { color: #475569 !important; }
    .stat-card.kt-trip .stat-sub { color: #475569 !important; }
    .stat-card.kt-trip .stat-value { color: #0f172a !important; }
    .stat-card.kt-tonase .stat-label, .stat-card.kt-uj .stat-label, .stat-card.kt-pend .stat-label,
    .stat-card.kt-servis .stat-label, .stat-card.kt-bersih .stat-label,
    .stat-card.kt-tonase .stat-sub, .stat-card.kt-uj .stat-sub, .stat-card.kt-pend .stat-sub,
    .stat-card.kt-servis .stat-sub, .stat-card.kt-bersih .stat-sub,
    .stat-card.kt-tonase .stat-value, .stat-card.kt-uj .stat-value, .stat-card.kt-pend .stat-value,
    .stat-card.kt-servis .stat-value, .stat-card.kt-bersih .stat-value { color: #fff !important; }
    .stat-card.kt-trip .card-ico { background: #dbeafe !important; color: #1d4ed8 !important; }
    .stat-card.kt-tonase .card-ico, .stat-card.kt-uj .card-ico, .stat-card.kt-pend .card-ico,
    .stat-card.kt-servis .card-ico, .stat-card.kt-bersih .card-ico { background: rgba(255, 255, 255, 0.25) !important; color: #fff !important; }

    /* Tabel */
    .table-wrapper { border: 1.5px solid #60a5fa !important; }
    .table-title { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important; color: #fff !important; }
    .history-table thead th { background: #dbeafe !important; color: #1e3a8a !important; }
    .history-table th, .history-table td { border-color: #93c5fd !important; }
    .table-rekap thead th:nth-child(6), .table-trip thead th:nth-child(8), .table-servis thead th:nth-child(7) { color: #1d4ed8 !important; }
    .table-rekap thead th:nth-child(7), .table-trip thead th:nth-child(9), .table-servis thead th:nth-child(9) { color: #dc2626 !important; }
    .table-rekap thead th:nth-child(8), .table-rekap thead th:nth-child(10), .table-trip thead th:nth-child(11) { color: #16a34a !important; }
    .table-rekap thead th:nth-child(9), .table-servis thead th:nth-child(8) { color: #b45309 !important; }

    .history-table tbody td { background: #ffffff !important; }
    .history-table tbody tr:nth-child(even) td { background: #f5f9ff !important; }

    .history-table tfoot td { background: #dbeafe !important; color: #1e3a8a !important; border-top: 2px solid #60a5fa !important; }
    .history-table tfoot td.text-blue   { color: #1d4ed8 !important; }
    .history-table tfoot td.text-orange { color: #dc2626 !important; }
    .history-table tfoot td.text-red    { color: #dc2626 !important; }
    .history-table tfoot td.text-jasa   { color: #b45309 !important; }
    .history-table tfoot td.text-green  { color: #15803d !important; }

    .link-blue { color: #1d4ed8 !important; }
    .arrow { color: #2563eb !important; }
    .chip { background: #ccfbf1 !important; color: #0f766e !important; border: 1px solid #99f6e4 !important; }
    .badge-nopol { background: #dbeafe !important; color: #1e3a8a !important; border: 1px solid #93c5fd !important; }
    .history-table tbody td.col-sumber { color: #3730a3 !important; }
    .history-table tbody td.text-gray { color: #64748b !important; }

    /* ================= PERAPIAN & KETERBACAAN CETAK ================= */

    /* Tata letak halaman: semua jadi blok biasa supaya tabel bisa lanjut ke halaman berikutnya
       (grid + overflow hidden membuat tabel pertama dipaksa pindah halaman dan halaman 1 jadi kosong) */
    .page-container { overflow: visible !important; min-height: 0 !important; max-width: none !important; width: 100% !important; padding: 0 !important; }
    .main-card { display: block !important; overflow: visible !important; padding: 0 !important; border: none !important; background: #fff !important; box-shadow: none !important; }
    .table-wrapper { overflow: visible !important; margin: 0 0 14px !important; border-radius: 6px !important; }
    .table-wrapper { break-inside: auto; }
    .table-title { break-after: avoid; border-radius: 4px 4px 0 0; }
    .table-responsive { overflow: visible !important; }
    .history-table { width: 100% !important; min-width: 0 !important; }
    .history-table thead { display: table-header-group; }
    .history-table tfoot { display: table-row-group; }
    .history-table tr { break-inside: avoid; }

    /* Kop: warna polos (gradasi bisa rusak saat dicetak) dan teks putih terbaca */
    .print-kop {
        display: flex !important; justify-content: space-between !important; align-items: center !important;
        background: #1e3a8a !important; color: #fff !important; padding: 10px 16px !important;
        border-radius: 6px !important; border-bottom: 4px solid #f59e0b !important; margin-bottom: 10px !important;
    }
    /* Kotak putih di dalam kop (dari aturan global) dibuat transparan agar teks putih terbaca */
    .print-kop > div, .print-kop h2, .print-kop p { background: transparent !important; }
    .print-kop h2 { font-size: 16pt !important; line-height: 1.1; }
    .print-kop p { font-size: 9pt !important; line-height: 1.4; }
    .print-kop-right { text-align: right !important; }

    /* Kartu ringkasan: satu baris enam kartu, tulisan lebih besar */
    .stats-grid { display: grid !important; grid-template-columns: repeat(6, minmax(0, 1fr)) !important; gap: 8px !important; margin-bottom: 14px !important; }
    .stat-card { padding: 8px 10px !important; gap: 4px !important; border-radius: 8px !important; min-width: 0; }
    .stat-label { font-size: 8pt !important; font-weight: 700; }
    .stat-value { font-size: 12pt !important; line-height: 1.15; overflow-wrap: normal !important; }
    .stat-sub { font-size: 7pt !important; }
    .card-ico { width: 16px !important; height: 16px !important; }
    .card-ico svg { width: 10px !important; height: 10px !important; }

    /* Tabel: tulisan lebih besar dan jarak lega */
    .history-table thead th { font-size: 8pt !important; padding: 5px 7px !important; }
    .history-table td, .history-table tfoot td { font-size: 8.5pt !important; padding: 5px 7px !important; line-height: 1.35; }
    .table-title { font-size: 10pt !important; padding: 6px 10px !important; }

    /* Angka uang: rata kanan dan tidak terpotong ke baris baru supaya mudah dibandingkan */
    .history-table th.num, .history-table td.num { text-align: right !important; white-space: nowrap !important; }
    .history-table tfoot td.tfoot-label { text-align: right !important; }
    .link-blue { white-space: nowrap; }

    /* Nama armada di atas, plat nomor di bawahnya */
    .history-table td > .font-bold { display: block; }
    .history-table td > .badge-nopol.gap-left { display: inline-block; margin: 2px 0 0 !important; font-size: 7.5pt !important; padding: 1px 6px !important; }

    /* Teks panjang rata kiri supaya enak dibaca */
    .cell-desc { text-align: left !important; min-width: 0 !important; max-width: none !important; white-space: normal !important; }

    /* Catatan cara membaca di bagian bawah */
    .print-note {
        display: block !important; margin: 6px 0 0 !important; padding: 6px 10px;
        font-size: 8pt; line-height: 1.5; color: #1e3a8a !important;
        background: #eff6ff !important; border: 1px solid #bfdbfe !important; border-radius: 6px;
    }

    /* ---- Tabel naik ke halaman 1 (tidak dipaksa pindah halaman) ---- */
    /* Batalkan semua aturan "jangan dipecah" / "mulai halaman baru" dari aturan global aplikasi */
    .page-container, .stats-grid, .main-card, .table-wrapper, .table-responsive, .history-table, .history-table tbody, .print-kop {
        break-before: auto !important; page-break-before: auto !important;
        break-after: auto !important; page-break-after: auto !important;
    }
    .main-card, .table-wrapper, .table-responsive, .history-table, .history-table tbody {
        break-inside: auto !important; page-break-inside: auto !important;
    }
    .table-title { break-after: avoid !important; page-break-after: avoid !important; }
    .history-table tr { break-inside: avoid !important; page-break-inside: avoid !important; }

    /* Kop dan kartu dipadatkan supaya muat lebih banyak tabel di halaman 1 */
    .print-kop { padding: 7px 14px !important; margin-bottom: 8px !important; }
    .print-kop h2 { font-size: 14pt !important; }
    .print-kop p { font-size: 8pt !important; }
    .stats-grid { margin-bottom: 10px !important; }
    .stat-card { padding: 6px 9px !important; }
    .stat-value { font-size: 11pt !important; }
    .table-wrapper { margin-bottom: 10px !important; }

    /* ---- Gradasi untuk cetak ---- */
    .print-kop { background: linear-gradient(90deg, #1e3a8a, #1d4ed8 60%, #3b82f6) !important; }
    .stat-card.kt-trip   { background: linear-gradient(135deg, #eef4ff, #cfe0ff) !important; }
    .stat-card.kt-tonase { background: linear-gradient(135deg, #1e40af, #3b82f6) !important; }
    .stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #ef4444) !important; }
    .stat-card.kt-pend   { background: linear-gradient(135deg, #166534, #22a559) !important; }
    .stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #f59e0b) !important; }
    .stat-card.kt-bersih { background: linear-gradient(135deg, #0f1f55, #1d4ed8) !important; }
    .stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #881337, #e11d48) !important; }
    .history-table thead th { background: linear-gradient(180deg, #eaf2ff, #cfe0ff) !important; }
    .history-table tfoot td { background: linear-gradient(180deg, #e3eeff, #c3d9fb) !important; }
    .print-note { background: linear-gradient(135deg, #eef5ff, #d6e6ff) !important; }

    /* ---- Tabel hitam putih saat cetak (hemat tinta, jelas saat difotokopi); judul dan baris total tetap berwarna ----
       Selector diulang tiga kali agar menang atas aturan warna per kolom di atas. */
    .page-container.page-container.page-container .table-wrapper {
        border: 1px solid #000 !important; border-radius: 0 !important; box-shadow: none !important; background: #fff !important;
    }
    .page-container.page-container.page-container .table-wrapper * {
        color: #000 !important; background: #fff !important; background-image: none !important;
        border-color: #000 !important; box-shadow: none !important; text-shadow: none !important;
    }
    /* Judul tabel tetap berwarna */
    .page-container.page-container.page-container .table-wrapper .table-title {
        background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important;
        color: #fff !important; font-weight: 800 !important; border-bottom: none !important; border-radius: 0 !important;
    }
    .page-container.page-container.page-container .table-wrapper thead th {
        background: #e5e5e5 !important; font-weight: 800 !important; border-bottom: 1.5px solid #000 !important;
    }
    /* Baris total: warna sama dengan judul tabel (gradasi di baris, bukan per sel, agar tidak belang) */
    .page-container.page-container.page-container .table-wrapper tfoot tr {
        background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important;
    }
    .page-container.page-container.page-container .table-wrapper tfoot td {
        background: transparent !important; color: #fff !important; font-weight: 800 !important;
        border-color: rgba(255, 255, 255, 0.35) !important; border-top: none !important;
    }
    .page-container.page-container.page-container .table-wrapper .badge-nopol,
    .page-container.page-container.page-container .table-wrapper .chip {
        border: 1px solid #000 !important; border-radius: 4px !important; background: #fff !important;
    }

    /* =====================================================================
       REVISI CETAK
       1) Armada / Muatan / Kategori servis: teks biasa tanpa kotak
       2) Kartu ringkasan: warna solid, tanpa gradasi
       3) Kop: warna permanen (tidak hilang saat cetak ulang)
       ===================================================================== */

    /* 1) Tanpa kotak: plat nomor (armada), muatan, dan kategori servis */
    .page-container.page-container.page-container .table-wrapper .badge-nopol,
    .page-container.page-container.page-container .table-wrapper .chip {
        border: none !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
        font-weight: 600 !important;
    }
    .page-container.page-container.page-container .table-wrapper td > .badge-nopol.gap-left {
        display: block !important;
        margin: 2px 0 0 !important;
        font-size: 7.5pt !important;
    }

    /* 2) Kartu ringkasan: warna solid.
       Trik box-shadow inset membuat warna tetap tercetak walau
       opsi "Background graphics" di dialog cetak browser mati/ter-reset. */
    .page-container.page-container.page-container .stats-grid .stat-card.kt-trip {
        background: #dbeafe !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-tonase {
        background: #1d4ed8 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-uj {
        background: #dc2626 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dc2626 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-pend {
        background: #15803d !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-servis {
        background: #d97706 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #d97706 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-bersih {
        background: #1e3a8a !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1e3a8a !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-bersih.negatif {
        background: #9f1239 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #9f1239 !important;
    }

    /* 3) Kop: warna biru permanen */
    .page-container.page-container.page-container .print-kop {
        background: #1e3a8a !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1e3a8a !important;
        color: #fff !important;
        border-bottom: 4px solid #f59e0b !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .page-container.page-container.page-container .print-kop * {
        background: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        color: #fff !important;
    }
    .page-container.page-container.page-container .print-kop p { color: #dbeafe !important; }
    .page-container.page-container.page-container .print-kop p strong { color: #fff !important; }
}
</style>