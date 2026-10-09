<template>
  <section class="space-y-6 print:space-y-3">
    <!-- Header Resmi Khusus Cetak PDF / Kertas (Sembunyi di Layar, Tampil Saat Cetak) -->
    <div class="hidden print:block border-b-2 border-slate-900 pb-3 mb-3">
      <div class="flex justify-between items-end">
        <div>
          <h2 class="text-lg font-black uppercase tracking-wider text-slate-900">CV AGENG REJEKI</h2>
          <p class="text-[10px] font-bold text-slate-600 uppercase tracking-wide">Laporan Rekapitulasi Global Perjalanan & Pendapatan Armada</p>
        </div>
        <div class="text-right">
          <p class="text-[11px] font-bold text-slate-800">PERIODE: {{ selectedPeriode }}</p>
          <p class="text-[9px] text-slate-500">Tanggal Cetak: {{ currentDateDisplay }}</p>
        </div>
      </div>
    </div>

    <!-- Header Halaman (Disembunyikan saat cetak / no-print) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
      <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Rekapitulasi Global Perjalanan & Pendapatan</h1>
        <p class="text-sm text-slate-500 mt-0.5">Laporan gabungan seluruh transaksi operasional seluruh armada dalam sebulan.</p>
      </div>
      <button 
        @click="printReport" 
        class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs flex items-center gap-2 shadow transition self-start md:self-auto cursor-pointer"
      >
        <i class="fa-solid fa-print"></i>
        <span>Cetak Laporan Global</span>
      </button>
    </div>

    <!-- Ringkasan Stat Cards (4 KPI Utama) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm print:grid-cols-4 print:p-2.5 print:gap-2 print:shadow-none print:border-slate-300 print:rounded-lg">
      <div class="p-3 print:p-2 bg-purple-50 rounded-xl border border-purple-100 print:bg-slate-50 print:border-slate-200">
        <p class="text-[10px] print:text-[8px] font-bold text-purple-700 print:text-slate-700 uppercase tracking-wider">Total Perjalanan</p>
        <p class="text-2xl print:text-sm font-black text-purple-900 print:text-slate-900 mt-1 print:mt-0.5">{{ summary.sumTrips }} Trip</p>
      </div>
      <div class="p-3 print:p-2 bg-blue-50 rounded-xl border border-blue-100 print:bg-slate-50 print:border-slate-200">
        <p class="text-[10px] print:text-[8px] font-bold text-blue-700 print:text-slate-700 uppercase tracking-wider">Total Tonase</p>
        <p class="text-2xl print:text-sm font-black text-blue-900 print:text-slate-900 mt-1 print:mt-0.5">{{ summary.sumTonase }} Ton</p>
      </div>
      <div class="p-3 print:p-2 bg-amber-50 rounded-xl border border-amber-100 print:bg-slate-50 print:border-slate-200">
        <p class="text-[10px] print:text-[8px] font-bold text-amber-700 print:text-slate-700 uppercase tracking-wider">Total Uang Jalan</p>
        <p class="text-2xl print:text-sm font-black text-amber-900 print:text-slate-900 mt-1 print:mt-0.5">{{ formatRupiah(summary.sumUangJalan) }}</p>
      </div>
      <div class="p-3 print:p-2 bg-emerald-50 rounded-xl border border-emerald-100 print:bg-slate-50 print:border-slate-200">
        <p class="text-[10px] print:text-[8px] font-bold text-emerald-700 print:text-slate-700 uppercase tracking-wider">Total Pendapatan Bersih</p>
        <p class="text-2xl print:text-sm font-black text-emerald-900 print:text-slate-900 mt-1 print:mt-0.5">{{ formatRupiah(summary.sumBersih) }}</p>
      </div>
    </div>

    <!-- Tabel Rincian Histori Transaksi Gabungan Seluruh Sopir -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:shadow-none print:border-slate-300 print:rounded-none">
      <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white no-print">
        <h3 class="font-extrabold text-slate-800 text-sm">Histori Transaksi Gabungan Seluruh Sopir</h3>
        <span class="bg-emerald-50 text-emerald-700 text-[11px] font-bold px-3 py-1 rounded-full border border-emerald-200 uppercase tracking-wider">
          {{ selectedPeriode }}
        </span>
      </div>

      <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-left border-collapse text-xs print:text-[8.5pt]">
          <thead>
            <tr class="bg-slate-800 text-white font-bold text-[11px] print:text-[8pt] print:bg-slate-200 print:text-slate-900 uppercase tracking-wider">
              <th class="p-3 print:p-1 text-center border print:border-slate-400 w-6">No</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Armada</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Sopir</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Tanggal</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Nopol</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Rute</th>
              <th class="p-3 print:p-1 text-center border print:border-slate-400">Tonase</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Muatan</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Ongkos</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Uang Jalan</th>
              <th class="p-3 print:p-1 border print:border-slate-400">Bersih</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 print:divide-slate-300">
            <tr v-if="allTrips.length === 0">
              <td colspan="11" class="p-8 text-center text-slate-400 italic bg-slate-50/50">
                Tidak ada catatan perjalanan armada pada periode ini.
              </td>
            </tr>
            <tr 
              v-for="(row, index) in allTrips" 
              :key="row.id" 
              class="hover:bg-slate-50 transition border-b border-slate-100 text-slate-700 font-medium print:border-slate-300"
            >
              <td class="p-3 print:p-1 text-center font-bold text-slate-400 print:text-slate-800 border print:border-slate-300">{{ index + 1 }}</td>
              <td class="p-3 print:p-1 font-bold text-brand-700 print:text-slate-900 border print:border-slate-300 whitespace-nowrap">
                {{ row.armadaName }}
              </td>
              <td class="p-3 print:p-1 font-bold text-slate-900 border print:border-slate-300 whitespace-nowrap">{{ row.sopir }}</td>
              <td class="p-3 print:p-1 whitespace-nowrap font-semibold border print:border-slate-300">{{ formatDateDisplay(row.date) }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300 whitespace-nowrap">
                <span class="bg-slate-100 print:bg-transparent text-slate-800 font-mono text-[11px] print:text-[8pt] px-1.5 py-0.5 rounded border print:border-none border-slate-300 font-bold uppercase">
                  {{ row.nopol }}
                </span>
              </td>
              <td class="p-3 print:p-1 border print:border-slate-300">{{ row.asal }} &rarr; {{ row.tujuan }}</td>
              <td class="p-3 print:p-1 text-center font-bold text-blue-600 print:text-slate-900 border print:border-slate-300 whitespace-nowrap">{{ row.tonase }}</td>
              <td class="p-3 print:p-1 border print:border-slate-300">{{ row.muatan }}</td>
              <td class="p-3 print:p-1 font-bold text-slate-900 border print:border-slate-300 whitespace-nowrap">{{ formatRupiah(row.ongkos) }}</td>
              <td class="p-3 print:p-1 text-amber-700 print:text-slate-900 font-bold border print:border-slate-300 whitespace-nowrap">{{ formatRupiah(row.uangJalan) }}</td>
              <td class="p-3 print:p-1 font-extrabold text-emerald-600 print:text-slate-900 border print:border-slate-300 whitespace-nowrap">{{ formatRupiah(row.pendapatan) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer Info (Sembunyi saat cetak) -->
      <div class="p-3 bg-slate-50/80 border-t border-slate-200 text-[11px] text-slate-500 flex items-center gap-2 no-print">
        <i class="fa-solid fa-circle-info text-brand-600"></i>
        <span>Rincian ini menggabungkan seluruh catatan transaksi dari tiap-tiap armada berdasarkan periode bulanan terpilih.</span>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  armadas: { 
    type: Array, 
    default: () => [
      { id: 'armada-1', name: 'Armada 1', driver: 'GUNANDA', nopol: 'B 3246 UY' },
      { id: 'armada-2', name: 'Armada 2', driver: 'Budi Santoso', nopol: 'B 9123 KFD' },
      { id: 'armada-3', name: 'Armada 3', driver: 'Agus Prayitno', nopol: 'W 4510 PQ' },
      { id: 'armada-4', name: 'Armada 4', driver: 'Rudi Hartono', nopol: 'B 9982 BE' }
    ] 
  },
  records: { 
    type: Object, 
    default: () => ({
      'armada-1': [
        { id: 101, date: '2026-09-02', periode: 'SEPTEMBER 2026', sopir: 'GUNANDA', nopol: 'B 3246 UY', asal: 'Surabaya', tonase: '12 Ton', tujuan: 'Jakarta', muatan: 'Semen Gresik', ongkos: 6000000, uangJalan: 1800000, pendapatan: 4200000 },
        { id: 102, date: '2026-09-12', periode: 'SEPTEMBER 2026', sopir: 'GUNANDA', nopol: 'B 3246 UY', asal: 'Gresik', tonase: '15 Ton', tujuan: 'Bandung', muatan: 'Pupuk Kaltim', ongkos: 7500000, uangJalan: 2000000, pendapatan: 5500000 }
      ],
      'armada-2': [
        { id: 201, date: '2026-09-05', periode: 'SEPTEMBER 2026', sopir: 'Budi Santoso', nopol: 'B 9123 KFD', asal: 'Sidoarjo', tonase: '10 Ton', tujuan: 'Semarang', muatan: 'Karton Box', ongkos: 4500000, uangJalan: 1200000, pendapatan: 3300000 }
      ],
      'armada-3': [
        { id: 301, date: '2026-09-08', periode: 'SEPTEMBER 2026', sopir: 'Agus Prayitno', nopol: 'W 4510 PQ', asal: 'Pasuruan', tonase: '14 Ton', tujuan: 'Jogja', muatan: 'Minyak Goreng', ongkos: 6800000, uangJalan: 1900000, pendapatan: 4900000 }
      ],
      'armada-4': [
        { id: 401, date: '2026-09-18', periode: 'SEPTEMBER 2026', sopir: 'Rudi Hartono', nopol: 'B 9982 BE', asal: 'Malang', tonase: '11 Ton', tujuan: 'Solo', muatan: 'Gula Pasir', ongkos: 5200000, uangJalan: 1500000, pendapatan: 3700000 }
      ]
    }) 
  },
  selectedPeriode: { type: String, default: 'SEPTEMBER 2026' },
  formatRupiah: { 
    type: Function, 
    default: (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0)
  },
  formatDateDisplay: {
    type: Function,
    default: (dateStr) => {
      if (!dateStr) return '-';
      const parts = dateStr.split('-');
      return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : dateStr;
    }
  }
});

const currentDateDisplay = computed(() => {
  const today = new Date();
  return `${today.getDate()}/${today.getMonth() + 1}/${today.getFullYear()}`;
});

// Total Ringkasan Akumulasi
const summary = computed(() => {
  let sumTrips = 0, sumTonase = 0, sumUangJalan = 0, sumBersih = 0;
  
  props.armadas.forEach(a => {
    const list = props.records[a.id] || [];
    list.filter(r => r.periode === props.selectedPeriode).forEach(r => {
      sumTrips += 1;
      sumTonase += parseFloat(r.tonase) || 0;
      sumUangJalan += (Number(r.uangJalan) || 0);
      sumBersih += (Number(r.pendapatan) || ((Number(r.ongkos) || 0) - (Number(r.uangJalan) || 0)));
    });
  });
  
  return { sumTrips, sumTonase, sumUangJalan, sumBersih };
});

// Menggabungkan Semua Transaksi Armada
const allTrips = computed(() => {
  let trips = [];
  props.armadas.forEach(a => {
    const list = props.records[a.id] || [];
    list.filter(r => r.periode === props.selectedPeriode).forEach(r => {
      trips.push({ 
        ...r, 
        armadaName: a.name,
        pendapatan: Number(r.pendapatan) || ((Number(r.ongkos) || 0) - (Number(r.uangJalan) || 0))
      });
    });
  });
  
  return trips.sort((a, b) => new Date(a.date || '2026-01-01') - new Date(b.date || '2026-01-01'));
});

// Print Laporan
const printReport = () => {
  window.print();
};
</script>

<style>
@media print {
  /* Sembunyikan elemen non-cetak */
  aside,
  header,
  nav,
  .no-print {
    display: none !important;
  }

  /* Buat kontainer halaman pas di A4 Portrait/Landscape */
  body, 
  main,
  div {
    margin: 0 !important;
    padding: 0 !important;
    background: white !important;
    box-shadow: none !important;
  }

  .overflow-x-auto,
  .overflow-y-auto {
    overflow: visible !important;
  }

  /* Atur ukuran kertas & margin cetak */
  @page {
    size: A4 portrait;
    margin: 0.8cm;
  }
}
</style>