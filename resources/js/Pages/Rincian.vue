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
                <p>Tanggal cetak: {{ tanggalCetak }}</p>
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
                        <option value="semua">Semua armada</option>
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
                <span class="stat-label">{{ k.label }}</span>
                <strong class="stat-value" :class="k.warna">{{ k.nilai }}</strong>
                <span v-if="k.catatan" class="stat-sub">{{ k.catatan }}</span>
            </div>
        </section>

        <div class="main-card">
            <!-- 1. Rekap per armada -->
            <div class="table-wrapper">
                <div class="table-title">Rekap per armada · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-rekap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Armada</th>
                                <th>Sopir tetap</th>
                                <th class="num">Trip</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos mobil</th>
                                <th class="num">Uang jalan</th>
                                <th class="num">Pendapatan</th>
                                <th class="num">Servis</th>
                                <th class="num">Pendapatan bersih</th>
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
                                <td class="num">{{ angka(r.tonase) }} Kg</td>
                                <td class="font-bold num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uj) }}</td>
                                <td class="font-bold num">{{ rupiah(r.pend) }}</td>
                                <td class="font-bold text-red num">{{ rupiah(r.servis) }}</td>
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
                                <td class="num">{{ rupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.uj) }}</td>
                                <td class="num">{{ rupiah(ringkas.pend) }}</td>
                                <td class="num text-red">{{ rupiah(ringkas.servis) }}</td>
                                <td class="num" :class="ringkas.bersih < 0 ? 'text-red' : 'text-green'">{{ rupiah(ringkas.bersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 2. Semua perjalanan -->
            <div class="table-wrapper">
                <div class="table-title">Semua perjalanan · {{ labelPeriode }}</div>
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
                                <th class="num">Ongkos mobil</th>
                                <th class="num">Uang jalan</th>
                                <th>Sumber uang jalan</th>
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
                                <td class="num">{{ angka(r.tonase) }} Kg</td>
                                <td class="font-bold num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uang_jalan) }}</td>
                                <td class="text-gray">{{ r.sumber_uang_jalan }}</td>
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
                                <td class="num">{{ rupiah(ringkas.ongkos) }}</td>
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
                <div class="table-title">Semua servis · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-servis">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Armada</th>
                                <th>Sopir</th>
                                <th>Kategori</th>
                                <th>Deskripsi / perbaikan</th>
                                <th class="num">Harga barang</th>
                                <th class="num">Tarif jasa</th>
                                <th class="num">Total biaya</th>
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
                                <td class="font-bold num">{{ rupiah(r.harga_barang) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.tarif_jasa) }}</td>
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
                                <td class="num">{{ rupiah(ringkas.barang) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.jasa) }}</td>
                                <td class="num text-red">{{ rupiah(ringkas.servis) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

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
const namaArmada = (nopol) => peta.value[norm(nopol)]?.nama_armada || 'Tidak terdaftar';
const sopirServis = (r) => r.nama_supir || peta.value[norm(r.nopol)]?.nama_sopir || '-';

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
    [...perjalanan.value, ...servis.value].forEach(i => { const p = periodeDari(i.tanggal); if (p.y) s.add(p.y); });
    return [...s].sort((a, b) => b - a);
});

const cocokArmada = (item) => armadaDipilih.value === 'semua' || norm(item.nopol) === armadaDipilih.value;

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
        ? `Semua bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`
);
const labelArmada = computed(() => (armadaDipilih.value === 'semua' ? 'Semua armada' : namaArmada(armadaDipilih.value)));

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

const kartu = computed(() => {
    const r = ringkas.value;
    return [
        { label: 'Total perjalanan', nilai: `${r.trip} trip`, catatan: '', warna: '', kelas: '' },
        { label: 'Total tonase', nilai: `${angka(r.tonase)} Kg`, catatan: `${(r.tonase / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} ton`, warna: '', kelas: '' },
        { label: 'Uang jalan', nilai: rupiah(r.uj), catatan: '', warna: 'text-orange', kelas: '' },
        { label: 'Pendapatan perjalanan', nilai: rupiah(r.pend), catatan: 'Ongkos dikurangi uang jalan', warna: '', kelas: '' },
        { label: 'Biaya servis', nilai: rupiah(r.servis), catatan: `${r.jumlahServis} servis`, warna: 'text-red', kelas: '' },
        { label: 'Pendapatan bersih', nilai: rupiah(r.bersih), catatan: r.bersih < 0 ? 'Servis lebih besar dari pendapatan' : 'Setelah dikurangi servis', warna: '', kelas: r.bersih < 0 ? 'stat-highlight negatif' : 'stat-highlight' }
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
    baris.push(['Total perjalanan', r.trip]);
    baris.push(['Total tonase (Kg)', r.tonase]);
    baris.push(['Ongkos mobil', r.ongkos]);
    baris.push(['Uang jalan', r.uj]);
    baris.push(['Pendapatan perjalanan', r.pend]);
    baris.push(['Biaya servis', r.servis]);
    baris.push(['Pendapatan bersih', r.bersih]);
    baris.push([]);

    baris.push(['REKAP PER ARMADA']);
    baris.push(['Armada', 'Plat', 'Sopir tetap', 'Trip', 'Tonase (Kg)', 'Ongkos Mobil', 'Uang Jalan', 'Pendapatan', 'Servis', 'Pendapatan Bersih']);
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
    padding: 15px 18px; display: flex; flex-direction: column; gap: 5px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.stat-sub { font-size: 0.75rem; color: var(--muted); font-weight: 600; }
.stat-highlight { background: var(--brand-soft); border-color: var(--brand-line); border-left-color: var(--brand-dark); }
.stat-highlight .stat-value { color: var(--brand-dark); }
.stat-highlight.negatif { background: #fff1f2; border-color: #fecdd3; border-left-color: var(--danger); }
.stat-highlight.negatif .stat-value, .stat-highlight.negatif .stat-sub { color: var(--danger); }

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
.history-table tfoot td.text-orange { color: var(--amber); }
.history-table tfoot td.text-green { color: var(--green); }
.history-table tfoot td.text-red { color: var(--danger); }
.tfoot-label { text-align: right; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 260px; max-width: 360px; line-height: 1.45; }
.arrow { color: var(--brand); margin: 0 4px; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.text-orange { color: var(--amber); }
.text-green { color: var(--green); }
.text-red { color: var(--danger); }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
.gap-left { margin-left: 8px; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 34px 20px !important; color: var(--muted); font-weight: 500; }

.footer-note {
    background: var(--brand-soft); padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 10px;
    font-size: 0.83rem; color: var(--brand-deep); border: 1px solid var(--brand-line); line-height: 1.5;
}

/* Kop cetak: tersembunyi di layar */
.print-kop { display: none; }

/* Responsif */
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .info-status { float: none; display: block; margin: 6px 0 0; }
    .filter-field, .filter-field select, .filter-field select.select-armada { width: 100%; box-sizing: border-box; }
}

/* Cetak */
@media print {
    .no-print { display: none !important; }
    .page-container { max-width: none !important; width: 100% !important; padding: 0 !important; background: #fff !important; min-height: 0; }
    .print-kop {
        display: flex; justify-content: space-between; align-items: flex-end; gap: 16px;
        border-bottom: 2px solid var(--ink); padding-bottom: 8px; margin-bottom: 10px;
    }
    .print-kop h2 { margin: 0; font-size: 14pt; font-weight: 800; letter-spacing: 0.04em; }
    .print-kop p { margin: 2px 0 0; font-size: 8pt; color: #334155; }
    .print-kop-right { text-align: right; }
    .stats-grid { grid-template-columns: repeat(6, 1fr); gap: 6px; margin-bottom: 10px; }
    .stat-card { padding: 6px 8px; box-shadow: none; break-inside: avoid; }
    .stat-value { font-size: 9pt; }
    .stat-label, .stat-sub { font-size: 6.5pt; }
    .main-card { box-shadow: none; border: none; padding: 0; gap: 12px; }
    .table-wrapper { break-inside: auto; }
    .table-responsive { overflow: visible; }
    .history-table, .table-rekap, .table-trip, .table-servis { min-width: 0; }
    .history-table thead th, .history-table td, .history-table tfoot td { padding: 4px 6px; font-size: 7pt; white-space: normal; }
    .history-table thead { display: table-header-group; }
    .history-table tr { break-inside: avoid; }
    .table-title, .history-table thead th, .history-table tfoot td, .stat-highlight, .badge-nopol, .chip {
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
}
</style>