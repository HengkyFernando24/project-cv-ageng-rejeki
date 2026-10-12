<template>
  <section class="space-y-6 print:space-y-3">
    <!-- Kop khusus cetak -->
    <div class="hidden print:block border-b-2 border-slate-900 pb-3 mb-3">
      <div class="flex justify-between items-end">
        <div>
          <h2 class="text-lg font-black uppercase tracking-wider text-slate-900">CV AGENG REJEKI</h2>
          <p class="text-[10px] font-bold text-slate-600 uppercase tracking-wide">Rincian Keseluruhan Perjalanan, Servis & Pendapatan Armada</p>
        </div>
        <div class="text-right">
          <p class="text-[11px] font-bold text-slate-800">PERIODE: {{ labelPeriode }}</p>
          <p class="text-[10px] text-slate-600">ARMADA: {{ labelArmada }}</p>
          <p class="text-[9px] text-slate-500">Tanggal cetak: {{ tanggalCetak }}</p>
        </div>
      </div>
    </div>

    <!-- Header halaman -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
      <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Rincian Keseluruhan Armada</h1>
        <p class="text-sm text-slate-500 mt-0.5">
          Semua perjalanan dan servis yang diinput di tiap armada otomatis masuk ke sini.
        </p>
      </div>
      <div class="flex items-center gap-2 self-start md:self-auto">
        <button
          @click="muatData(true)"
          :disabled="memuat"
          class="bg-white hover:bg-slate-50 disabled:opacity-60 text-slate-700 font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-2 border border-slate-300 transition cursor-pointer"
        >
          <i class="fa-solid fa-rotate" :class="{ 'fa-spin': memuat }"></i>
          <span>Segarkan</span>
        </button>
        <button
          @click="cetak"
          class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-2 shadow transition cursor-pointer"
        >
          <i class="fa-solid fa-print"></i>
          <span>Cetak</span>
        </button>
      </div>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-wrap items-end gap-4 no-print">
      <div>
        <label for="f-periode" class="block text-[11px] font-bold text-slate-500 mb-1">Periode</label>
        <select id="f-periode" v-model="periodeDipilih" class="border border-slate-300 rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 bg-white min-w-[190px] focus:outline-none focus:ring-2 focus:ring-blue-300">
          <option value="semua">Semua waktu</option>
          <option v-for="p in daftarPeriode" :key="p.key" :value="p.key">{{ p.label }}</option>
        </select>
      </div>
      <div>
        <label for="f-armada" class="block text-[11px] font-bold text-slate-500 mb-1">Armada</label>
        <select id="f-armada" v-model="armadaDipilih" class="border border-slate-300 rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 bg-white min-w-[220px] focus:outline-none focus:ring-2 focus:ring-blue-300">
          <option value="semua">Semua armada</option>
          <option v-for="a in daftarArmada" :key="a.plat_nomor" :value="norm(a.plat_nomor)">{{ a.nama_armada }} · {{ a.plat_nomor }}</option>
        </select>
      </div>
      <p class="text-[11px] text-slate-400 ml-auto">
        <template v-if="galat">{{ galat }}</template>
        <template v-else-if="terakhirDimuat">Diperbarui {{ terakhirDimuat }}</template>
        <template v-else>Memuat data...</template>
      </p>
    </div>

    <!-- Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 print:grid-cols-6 print:gap-1.5">
      <div v-for="k in kartu" :key="k.label" class="bg-white rounded-xl border border-slate-200/80 border-l-4 p-4 print:p-1.5 print:border-slate-300" :class="k.garis">
        <p class="text-[11px] print:text-[7pt] font-bold text-slate-500">{{ k.label }}</p>
        <p class="text-lg print:text-[9pt] font-extrabold mt-1 print:mt-0 tabular-nums" :class="k.warna">{{ k.nilai }}</p>
        <p v-if="k.catatan" class="text-[10px] print:text-[6.5pt] text-slate-400 mt-0.5">{{ k.catatan }}</p>
      </div>
    </div>

    <!-- 1. Rekap per armada -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:shadow-none print:border-slate-300 print:rounded-none">
      <div class="p-4 border-b border-slate-100">
        <h3 class="font-extrabold text-slate-800 text-sm">Rekap per armada</h3>
        <p class="text-xs text-slate-500 mt-0.5">Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.</p>
      </div>
      <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-left border-collapse text-xs print:text-[8pt]">
          <thead>
            <tr class="bg-slate-800 text-white print:bg-slate-200 print:text-slate-900 font-bold text-[11px] print:text-[7.5pt]">
              <th class="p-3 print:p-1 border print:border-slate-400 w-10 text-center">No</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Armada</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Sopir tetap</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Trip</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Tonase</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Ongkos mobil</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Uang jalan</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Pendapatan</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Servis</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Pendapatan bersih</th>
            </tr>
          </thead>
          <tbody class="text-slate-700 font-medium">
            <tr v-if="rekapArmada.length === 0">
              <td colspan="10" class="p-8 text-center text-slate-400 italic">Belum ada armada terdaftar.</td>
            </tr>
            <tr v-for="(r, i) in rekapArmada" :key="r.plat" class="hover:bg-slate-50 border-b border-slate-100 print:border-slate-300">
              <td class="p-3 print:p-1 text-center text-slate-400 print:text-slate-800 border print:border-slate-300">{{ i + 1 }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap">
                <span class="font-bold text-blue-900 print:text-slate-900">{{ r.nama }}</span>
                <span class="ml-2 bg-slate-100 print:bg-transparent text-slate-700 font-mono text-[11px] px-1.5 py-0.5 rounded border border-slate-300 print:border-none font-bold">{{ r.plat }}</span>
              </td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap">{{ r.sopir || '-' }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums">{{ r.trip }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap">{{ angka(r.tonase) }} Kg</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold">{{ rupiah(r.ongkos) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold text-amber-700 print:text-slate-900">{{ rupiah(r.uj) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold">{{ rupiah(r.pend) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold text-red-600 print:text-slate-900">{{ rupiah(r.servis) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-extrabold" :class="r.bersih < 0 ? 'text-red-600' : 'text-emerald-600'">{{ rupiah(r.bersih) }}</td>
            </tr>
          </tbody>
          <tfoot v-if="rekapArmada.length">
            <tr class="bg-slate-100 font-extrabold text-slate-900 print:bg-slate-100">
              <td colspan="3" class="p-3 print:p-1 border print:border-slate-400 text-right">Total</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums">{{ ringkas.trip }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ angka(ringkas.tonase) }} Kg</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.ongkos) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.uj) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.pend) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.servis) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.bersih) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- 2. Semua perjalanan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:shadow-none print:border-slate-300 print:rounded-none">
      <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3">
        <div>
          <h3 class="font-extrabold text-slate-800 text-sm">Semua perjalanan</h3>
          <p class="text-xs text-slate-500 mt-0.5">Dari History Mobil semua armada, diurutkan dari tanggal terlama ke terbaru.</p>
        </div>
        <span class="bg-blue-50 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full border border-blue-200 whitespace-nowrap no-print">{{ perjalananTampil.length }} perjalanan</span>
      </div>
      <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-left border-collapse text-xs print:text-[7.5pt]">
          <thead>
            <tr class="bg-slate-800 text-white print:bg-slate-200 print:text-slate-900 font-bold text-[11px] print:text-[7pt]">
              <th class="p-3 print:p-1 border print:border-slate-400 w-10 text-center">No</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Tanggal</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Armada</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Sopir</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Rute</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Muatan</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Tonase</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Ongkos</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Uang jalan</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Sumber uang jalan</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Pendapatan</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Keterangan</th>
            </tr>
          </thead>
          <tbody class="text-slate-700 font-medium">
            <tr v-if="perjalananTampil.length === 0">
              <td colspan="12" class="p-8 text-center text-slate-400 italic bg-slate-50/50">
                {{ siap ? 'Tidak ada perjalanan pada periode ini.' : 'Memuat data...' }}
              </td>
            </tr>
            <tr v-for="(r, i) in perjalananTampil" :key="r.id" class="hover:bg-slate-50 border-b border-slate-100 print:border-slate-300">
              <td class="p-3 print:p-1 text-center text-slate-400 print:text-slate-800 border print:border-slate-300">{{ i + 1 }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-semibold">{{ tanggalPendek(r.tanggal) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-bold text-blue-900 print:text-slate-900">
                {{ namaArmada(r.nopol) }}
                <span class="block text-[10px] font-mono font-bold text-slate-500">{{ r.nopol }}</span>
              </td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-bold text-slate-900">{{ r.nama_sopir }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap">{{ r.asal }} &rarr; {{ r.tujuan }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300">{{ r.muatan }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap">{{ angka(r.tonase) }} Kg</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold">{{ rupiah(r.ongkos) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-bold text-amber-700 print:text-slate-900">{{ rupiah(r.uang_jalan) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap text-slate-500">{{ r.sumber_uang_jalan }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-extrabold text-emerald-600 print:text-slate-900">{{ rupiah(r.pendapatan) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300">{{ r.keterangan || '-' }}</td>
            </tr>
          </tbody>
          <tfoot v-if="perjalananTampil.length">
            <tr class="bg-slate-100 font-extrabold text-slate-900">
              <td colspan="6" class="p-3 print:p-1 border print:border-slate-400 text-right">Total</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ angka(ringkas.tonase) }} Kg</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.ongkos) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.uj) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400"></td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.pend) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400"></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- 3. Semua servis -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:shadow-none print:border-slate-300 print:rounded-none">
      <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3">
        <div>
          <h3 class="font-extrabold text-slate-800 text-sm">Semua servis</h3>
          <p class="text-xs text-slate-500 mt-0.5">Dari Rekap Servis semua armada, diurutkan dari tanggal terlama ke terbaru.</p>
        </div>
        <span class="bg-red-50 text-red-700 text-[11px] font-bold px-3 py-1 rounded-full border border-red-200 whitespace-nowrap no-print">{{ servisTampil.length }} servis</span>
      </div>
      <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-left border-collapse text-xs print:text-[7.5pt]">
          <thead>
            <tr class="bg-slate-800 text-white print:bg-slate-200 print:text-slate-900 font-bold text-[11px] print:text-[7pt]">
              <th class="p-3 print:p-1 border print:border-slate-400 w-10 text-center">No</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Tanggal</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Armada</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Sopir</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Deskripsi / perbaikan</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Kategori</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Harga barang</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Tarif jasa</th>
              <th class="p-3 print:p-1 border print:border-slate-400 text-right">Total biaya</th>
            </tr>
          </thead>
          <tbody class="text-slate-700 font-medium">
            <tr v-if="servisTampil.length === 0">
              <td colspan="9" class="p-8 text-center text-slate-400 italic bg-slate-50/50">
                {{ siap ? 'Tidak ada servis pada periode ini.' : 'Memuat data...' }}
              </td>
            </tr>
            <tr v-for="(r, i) in servisTampil" :key="r.id" class="hover:bg-slate-50 border-b border-slate-100 print:border-slate-300">
              <td class="p-3 print:p-1 text-center text-slate-400 print:text-slate-800 border print:border-slate-300">{{ i + 1 }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-semibold">{{ tanggalPendek(r.tanggal) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-bold text-blue-900 print:text-slate-900">
                {{ namaArmada(r.nopol) }}
                <span class="block text-[10px] font-mono font-bold text-slate-500">{{ r.nopol }}</span>
              </td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap font-bold text-slate-900">{{ sopirServis(r) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 min-w-[220px]">{{ r.deskripsi }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap">{{ r.kategori }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap">{{ rupiah(r.harga_barang) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap">{{ rupiah(r.tarif_jasa) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 text-right tabular-nums whitespace-nowrap font-extrabold text-red-600 print:text-slate-900">{{ rupiah(r.total) }}</td>
            </tr>
          </tbody>
          <tfoot v-if="servisTampil.length">
            <tr class="bg-slate-100 font-extrabold text-slate-900">
              <td colspan="6" class="p-3 print:p-1 border print:border-slate-400 text-right">Total</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.barang) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.jasa) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-400 text-right tabular-nums whitespace-nowrap">{{ rupiah(ringkas.servis) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="p-3 bg-slate-50/80 border-t border-slate-200 text-[11px] text-slate-500 flex items-center gap-2 no-print">
        <i class="fa-solid fa-circle-info text-blue-600"></i>
        <span>Halaman ini memuat ulang data otomatis setiap ada input baru, saat tab dibuka kembali, dan tiap 30 detik.</span>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// ===== Data mentah dari server =====
const armadas = ref([]);
const perjalanan = ref([]);
const servis = ref([]);
const siap = ref(false);
const memuat = ref(false);
const galat = ref('');
const terakhirDimuat = ref('');

const muatData = async (manual = false) => {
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
const kunciBulan = (t) => potongTanggal(t).slice(0, 7); // "2026-10"
const rupiah = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num(v));
const angka = (v) => num(v).toLocaleString('id-ID');
const tanggalPendek = (t) => {
  const p = potongTanggal(t).split('-');
  return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : (t || '-');
};

const daftarArmada = computed(() => armadas.value);
const peta = computed(() => {
  const m = {};
  armadas.value.forEach(a => { m[norm(a.plat_nomor)] = a; });
  return m;
});
const namaArmada = (nopol) => peta.value[norm(nopol)]?.nama_armada || 'Tidak terdaftar';
const sopirServis = (r) => r.nama_supir || peta.value[norm(r.nopol)]?.nama_sopir || '-';

// ===== Filter periode & armada =====
const periodeDipilih = ref(null); // null = belum dipilih, otomatis ke bulan terbaru
const armadaDipilih = ref('semua');

const daftarPeriode = computed(() => {
  const s = new Set();
  perjalanan.value.forEach(h => { const k = kunciBulan(h.tanggal); if (k.length === 7) s.add(k); });
  servis.value.forEach(h => { const k = kunciBulan(h.tanggal); if (k.length === 7) s.add(k); });
  return [...s].sort().reverse().map(k => {
    const [y, m] = k.split('-');
    return { key: k, label: `${NAMA_BULAN[parseInt(m, 10) - 1]} ${y}` };
  });
});

// Buka bulan terbaru yang punya data (sekali saja, setelah data pertama tiba)
watch(daftarPeriode, (list) => {
  if (periodeDipilih.value === null) periodeDipilih.value = list.length ? list[0].key : 'semua';
}, { immediate: true });

const labelPeriode = computed(() => {
  if (!periodeDipilih.value || periodeDipilih.value === 'semua') return 'Semua waktu';
  return daftarPeriode.value.find(p => p.key === periodeDipilih.value)?.label || periodeDipilih.value;
});
const labelArmada = computed(() => (armadaDipilih.value === 'semua' ? 'Semua armada' : namaArmada(armadaDipilih.value)));

const lolos = (item) => {
  if (periodeDipilih.value && periodeDipilih.value !== 'semua' && kunciBulan(item.tanggal) !== periodeDipilih.value) return false;
  if (armadaDipilih.value !== 'semua' && norm(item.nopol) !== armadaDipilih.value) return false;
  return true;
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
  const jumlah = (list, k) => list.reduce((a, i) => a + num(i[k]), 0);
  const pend = jumlah(p, 'pendapatan');
  const totalServis = jumlah(s, 'total');
  return {
    trip: p.length,
    tonase: jumlah(p, 'tonase'),
    ongkos: jumlah(p, 'ongkos'),
    uj: jumlah(p, 'uang_jalan'),
    pend,
    barang: jumlah(s, 'harga_barang'),
    jasa: jumlah(s, 'tarif_jasa'),
    servis: totalServis,
    jumlahServis: s.length,
    bersih: pend - totalServis
  };
});

const kartu = computed(() => [
  { label: 'Total perjalanan', nilai: `${ringkas.value.trip} trip`, garis: 'border-l-purple-500', warna: 'text-slate-900', catatan: '' },
  { label: 'Total tonase', nilai: `${angka(ringkas.value.tonase)} Kg`, garis: 'border-l-blue-500', warna: 'text-slate-900', catatan: `${(ringkas.value.tonase / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} ton` },
  { label: 'Uang jalan', nilai: rupiah(ringkas.value.uj), garis: 'border-l-amber-500', warna: 'text-amber-700', catatan: '' },
  { label: 'Pendapatan perjalanan', nilai: rupiah(ringkas.value.pend), garis: 'border-l-emerald-500', warna: 'text-emerald-700', catatan: '' },
  { label: 'Biaya servis', nilai: rupiah(ringkas.value.servis), garis: 'border-l-red-500', warna: 'text-red-600', catatan: `${ringkas.value.jumlahServis} servis` },
  { label: 'Pendapatan bersih', nilai: rupiah(ringkas.value.bersih), garis: 'border-l-blue-800', warna: ringkas.value.bersih < 0 ? 'text-red-600' : 'text-blue-900', catatan: 'Setelah dikurangi servis' }
]);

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
  servisTampil.value.forEach(s => { siapkan(s.nopol, namaArmada(s.nopol), '').servis += num(s.total); });
  return Object.values(baris)
    .map(r => ({ ...r, bersih: r.pend - r.servis }))
    .sort((a, b) => b.bersih - a.bersih);
});

// ===== Cetak =====
const tanggalCetak = computed(() => { const d = new Date(); return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`; });
const cetak = () => window.print();

// ===== Pembaruan otomatis =====
// 1) saat halaman dibuka, 2) saat ada input/hapus di halaman lain (event 'dataUpdated'),
// 3) saat tab dibuka kembali, 4) tiap 30 detik sebagai cadangan.
let timer = null;
const saatTabAktif = () => { if (document.visibilityState === 'visible') muatData(); };
const saatDataBerubah = () => muatData(true);

onMounted(() => {
  muatData();
  window.addEventListener('dataUpdated', saatDataBerubah);
  window.addEventListener('armadaUpdated', saatDataBerubah);
  window.addEventListener('armada-updated', saatDataBerubah);
  document.addEventListener('visibilitychange', saatTabAktif);
  timer = setInterval(() => { if (document.visibilityState === 'visible') muatData(); }, 30000);
});
onUnmounted(() => {
  window.removeEventListener('dataUpdated', saatDataBerubah);
  window.removeEventListener('armadaUpdated', saatDataBerubah);
  window.removeEventListener('armada-updated', saatDataBerubah);
  document.removeEventListener('visibilitychange', saatTabAktif);
  clearInterval(timer);
});
</script>

<style>
@media print {
  aside,
  nav,
  .no-print {
    display: none !important;
  }

  body,
  main {
    margin: 0 !important;
    background: white !important;
  }

  .overflow-x-auto,
  .overflow-y-auto {
    overflow: visible !important;
  }

  table { page-break-inside: auto; }
  tr { page-break-inside: avoid; }
  thead { display: table-header-group; }

  @page {
    size: A4 landscape;
    margin: 0.8cm;
  }
}
</style>