<script setup>
import { ref } from 'vue';

// --- DATA UNTUK GRAFIK (CHART) ---
const yAxisLabels = ['Rp 16 Jt', 'Rp 14 Jt', 'Rp 12 Jt', 'Rp 10 Jt', 'Rp 8 Jt', 'Rp 6 Jt', 'Rp 4 Jt', 'Rp 2 Jt', 'Rp 0 Jt'];

const chartData = ref([
  { name: 'Armada 1', driver: 'Budi Santoso', kotor: 14500000, operasional: 4300000 },
  { name: 'Armada 2', driver: 'Agus Prayitno', kotor: 12500000, operasional: 3600000 },
  { name: 'Armada 3', driver: 'Rudi Hartono', kotor: 8500000, operasional: 2500000 },
  { name: 'Armada 4', driver: 'Joko Widodo', kotor: 4000000, operasional: 1500000 },
  { name: 'Armada 5', driver: 'Slamet Riyadi', kotor: 4800000, operasional: 1800000 },
  { name: 'Armada 6', driver: 'Dedi Kurniawan', kotor: 6500000, operasional: 16000000 },
  { name: 'Armada 7', driver: 'Eko Prasetyo', kotor: 6150000, operasional: 13000000 },
  { name: 'Armada 8', driver: 'Heri Susanto', kotor: 9300000, operasional: 12000000 },
]);

// --- DATA UNTUK TABEL PERINGKAT ---
// Ditambahkan kolom servis (angka dummy, silakan sesuaikan dengan data riil)
// Properti 'bersih' saya hapus dari sini karena akan dihitung otomatis di bagian HTML-nya
const tableData = ref([
  { armada: 'Armada 1', sopir: 'Budi Santoso', trip: 3, tonase: 30, kotor: 14500000, operasional: 4300000, servis: 1200000 },
  { armada: 'Armada 2', sopir: 'Agus Prayitno', trip: 2, tonase: 29, kotor: 12500000, operasional: 3600000, servis: 900000 },
  { armada: 'Armada 3', sopir: 'Rudi Hartono', trip: 1, tonase: 20, kotor: 8500000, operasional: 2500000, servis: 0 },
  { armada: 'Armada 5', sopir: 'Slamet Riyadi', trip: 1, tonase: 11, kotor: 4800000, operasional: 1800000, servis: 500000 },
  { armada: 'Armada 4', sopir: 'Joko Widodo', trip: 1, tonase: 7, kotor: 4000000, operasional: 1500000, servis: 0 },
  { armada: 'Armada 6', sopir: 'Dedi Kurniawan', trip: 0, tonase: 0, kotor: 0, operasional: 0, servis: 0 },
  { armada: 'Armada 7', sopir: 'Eko Prasetyo', trip: 0, tonase: 0, kotor: 0, operasional: 0, servis: 0 },
  { armada: 'Armada 8', sopir: 'Heri Susanto', trip: 0, tonase: 0, kotor: 0, operasional: 0, servis: 0 },
]);

// --- FUNGSI WARNA BADGE PERINGKAT ---
const getRankBadgeClass = (index) => {
  // Jika urutan pertama (Tertinggi) -> Hijau (ditambah hover)
  if (index === 0) return 'bg-green-50 text-green-500 border-green-200 hover:bg-green-100';
  
  // Jika urutan terakhir (Terendah) -> Merah (ditambah hover)
  if (index === tableData.value.length - 1) return 'bg-red-50 text-red-500 border-red-200 hover:bg-red-100';
  
  // Sisanya di tengah (Menengah) -> Kuning/Oranye (ditambah hover)
  return 'bg-orange-50/50 text-[#f59e0b] border-orange-200 hover:bg-orange-100';
};

// --- FUNGSI TOOLTIP & FORMATTER ---
const tooltip = ref({ show: false, x: 0, y: 0, title: '', subtitle: '', label: '', value: '', color: '' });

const formatRupiah = (angka) => {
  if (angka === 0) return 'Rp 0';
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka).replace('Rp', 'Rp ');
};

const showTooltip = (event, item, label, value, color) => {
  tooltip.value = {
    show: true,
    x: event.clientX,
    y: event.clientY,
    title: item.name,
    subtitle: item.driver,
    label: label,
    value: formatRupiah(value),
    color: color
  };
};

const moveTooltip = (event) => {
  tooltip.value.x = event.clientX;
  tooltip.value.y = event.clientY;
};

const hideTooltip = () => {
  tooltip.value.show = false;
};

// --- FUNGSI AKSI KLIK TOMBOL RANK ---
const handleRankClick = (index, armada) => {
  console.log(`Anda mengklik rank #${index + 1} (${armada})`);
  // Tempatkan logika arah setelah diklik di sini nantinya
};

</script>

<template>
  <!-- Container Utama -->
  <div class="min-h-screen bg-[#f4f7fb] p-6 font-sans pb-20">
    
    <!-- 1. HEADER BANNER -->
    <div class="bg-[#1e3a8a] rounded-2xl p-6 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center text-white shadow-md">
      <div class="space-y-3">
        <span class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full">
          Desa Sidomulyo, BK IX, Belitang, OKU Timur.
        </span>
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide">
          Ringkasan Operasional CV Ageng Rejeki
        </h1>
        <p class="text-blue-200 text-sm md:text-base">
          Disiplin Hari Ini Adalah Keberhasilan di Masa Depan. Lakukan yang Terbaik, Meski Tak Ada yang Melihat.
        </p>
      </div>
      <button class="mt-4 md:mt-0 bg-white text-[#1e3a8a] font-bold py-2.5 px-5 rounded-lg flex items-center hover:bg-gray-100 transition shadow-sm">
        Semangat Bekerja!
      </button>
    </div>

    <!-- 2. KARTU STATISTIK (STATS CARDS) -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-6">
      <!-- Card 1: Total Perjalanan -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">PERJALANAN</h3>
          <div class="bg-purple-50 p-1.5 rounded-lg text-purple-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">8 Trip</h2>
        <p class="text-[11px] font-semibold text-purple-600 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
          Seluruh Pemberangkatan
        </p>
      </div>

      <!-- Card 2: Total Uang Jalan -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">UANG JALAN</h3>
          <div class="bg-green-50 p-1.5 rounded-lg text-green-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">Rp 44.300.000</h2>
        <p class="text-[11px] font-semibold text-green-500 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
          Total Uang Jalan
        </p>
      </div>

      <!-- Card 3: Total Ongkos Mobil -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">ONGKOS MOBIL</h3>
          <div class="bg-yellow-50 p-1.5 rounded-lg text-yellow-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">Rp 13.700.000</h2>
        <p class="text-[11px] font-semibold text-yellow-600 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"></path></svg>
          Total Ongkos Mobil
        </p>
      </div>

      <!-- Card 4: Pendapatan -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">PENDAPATAN</h3>
          <div class="bg-blue-50 p-1.5 rounded-lg text-blue-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-[#1e3a8a]">Rp 30.600.000</h2>
        <p class="text-[11px] font-semibold text-[#1e3a8a] mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
          Keuntungan
        </p>
      </div>

      <!-- Card 5: Total Tonase -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">TOTAL TONASE</h3>
          <div class="bg-blue-50 p-1.5 rounded-lg text-blue-500">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">97 Ton</h2>
        <p class="text-[11px] font-semibold text-blue-500 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
          Total Muatan Terangkut
        </p>
      </div>
    </div>

    <!-- 3. GRAFIK (CHART) PENUH LAYAR -->
    <div class="mt-6">
      <div class="w-full bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
        <div class="mb-6">
          <h2 class="text-lg font-bold text-gray-800">Perbandingan Keuangan Per Armada</h2>
          <p class="text-sm text-gray-500">Berdasarkan data operasional armada & sopir tetap bulan ini</p>
        </div>
        
        <div class="flex items-center space-x-6 mb-8 text-xs font-bold text-gray-600 justify-center">
          <div class="flex items-center"><div class="w-10 h-3 bg-[#2563eb] rounded mr-2"></div> Uang Jalan (Rp)</div>
          <div class="flex items-center"><div class="w-10 h-3 bg-[#f59e0b] rounded mr-2"></div> Ongkos Mobil (Rp)</div>
        </div>

        <!-- Ruang padding bawah (pb) diperlebar agar muat untuk tulisan miring -->
        <div class="relative h-[300px] w-full flex pl-[60px] pb-[80px]">
            <!-- Y-Axis Labels -->
            <div class="absolute left-0 top-0 bottom-[80px] flex flex-col justify-between text-[11px] font-medium text-gray-400 text-right w-[50px] pr-2">
                <span v-for="(label, i) in yAxisLabels" :key="i" class="-translate-y-1/2">{{ label }}</span>
            </div>
            
            <!-- Grid Lines -->
            <div class="absolute left-[60px] right-0 top-0 bottom-[80px] flex flex-col justify-between z-0 pointer-events-none">
                <div v-for="i in 9" :key="i" class="border-t border-gray-200 w-full" :class="{'opacity-0': i === 9}"></div>
            </div>
            
            <div class="absolute left-[60px] right-0 top-0 bottom-[80px] border-l border-b border-gray-400 z-0 pointer-events-none"></div>

            <!-- Bars -->
            <div class="w-full h-full flex items-end justify-around relative z-10 px-2">
                <div v-for="(item, index) in chartData" :key="index" class="flex items-end h-full space-x-2 relative w-full justify-center group">
                    <div class="w-6 md:w-10 bg-[#2563eb] rounded-t-sm cursor-pointer hover:bg-blue-700 transition-colors"
                         :style="{ height: (item.kotor / 16000000 * 100) + '%' }"
                         @mouseenter="showTooltip($event, item, 'Uang Jalan (Rp)', item.kotor, '#2563eb')"
                         @mousemove="moveTooltip"
                         @mouseleave="hideTooltip">
                    </div>
                    
                    <div class="w-6 md:w-10 bg-[#f59e0b] rounded-t-sm cursor-pointer hover:bg-yellow-600 transition-colors"
                         :style="{ height: (item.operasional / 16000000 * 100) + '%' }"
                         @mouseenter="showTooltip($event, item, 'Ongkos Mobil (Rp)', item.operasional, '#f59e0b')"
                         @mousemove="moveTooltip"
                         @mouseleave="hideTooltip">
                    </div>

                    <!-- Posisi absolut diturunkan menjadi -bottom-8 agar tidak menabrak batas grafik -->
                    <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 rotate-[-25deg] origin-top-left text-[11px] text-gray-500 font-medium whitespace-nowrap pt-1">
                        {{ item.name }} ({{ item.driver.split(' ')[0] }})
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>

    <!-- 4. TABEL PERFORMA & PERINGKAT -->
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
      
      <!-- Header Tabel -->
      <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
          <h2 class="text-lg font-bold text-[#1e3a8a]">Performa & Peringkat Seluruh Mobil / Sopir</h2>
          <p class="text-sm text-gray-500 mt-1">Ranking dihitung berdasarkan akumulasi Pendapatan</p>
        </div>
        <div class="bg-blue-50/50 text-blue-600 border border-blue-100 px-3 py-1.5 rounded-full text-xs font-bold flex items-center shadow-sm">
          <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
          CV. Ageng Rejeki
        </div>
      </div>
      
      <!-- Konten Tabel -->
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
          <thead>
            <tr class="bg-white border-b border-gray-100 text-[11px] text-gray-500 uppercase tracking-wider font-bold">
              <th class="py-4 px-4 pl-6 w-20">Rank</th>
              <th class="py-4 px-4 text-center">Armada</th>
              <th class="py-4 px-4 text-center">Sopir</th>
              <th class="py-4 px-4 text-center">Jumlah Trip</th>
              <th class="py-4 px-4 text-center">Total Tonase</th>
              <th class="py-4 px-4 text-center">Uang Jalan</th>
              <th class="py-4 px-4">Ongkos Mobil</th>
              <!-- Kolom Total Servis ditambahkan -->
              <th class="py-4 px-4 text-center">Total Servis</th>
              <th class="py-4 px-4 text-center">Pendapatan</th>
            </tr>
          </thead>
          <tbody class="text-sm">
            <tr v-for="(row, index) in tableData" :key="index" class="border-b border-gray-50 hover:bg-gray-50/50 transition">
              
              <!-- Kolom Rank Diubah Menjadi Tombol -->
              <td class="py-4 px-4 pl-6">
                <button 
                  @click="handleRankClick(index, row.armada)"
                  :class="['px-2.5 py-1 rounded-full text-xs font-bold border inline-block text-center min-w-[32px] cursor-pointer transition-colors duration-200', getRankBadgeClass(index)]"
                  title="Klik untuk melihat detail rank"
                >
                  #{{ index + 1 }}
                </button>
              </td>
              
              <!-- Kolom Armada -->
              <td class="py-4 px-4 font-bold text-[#1e3a8a] whitespace-nowrap">
                <div class="flex items-center">
                  <svg class="w-5 h-5 text-blue-600 mr-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" /><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z" /></svg>
                  {{ row.armada }}
                </div>
              </td>
              
              <!-- Kolom Sopir -->
              <td class="py-4 px-4 font-medium text-gray-700 whitespace-nowrap">{{ row.sopir }}</td>
              
              <!-- Kolom Jumlah Trip -->
              <td class="py-4 px-4 text-center font-bold text-purple-600 whitespace-nowrap">{{ row.trip }} Trip</td>
              
              <!-- Kolom Total Tonase -->
              <td class="py-4 px-4 text-center font-bold text-blue-500 whitespace-nowrap">{{ row.tonase }} Ton</td>
              
              <!-- Kolom Uang Jalan -->
              <td class="py-4 px-4 font-extrabold text-gray-800 whitespace-nowrap">{{ formatRupiah(row.kotor) }}</td>
              
              <!-- Kolom Ongkos Mobil -->
              <td class="py-4 px-4 font-extrabold text-[#d97706] whitespace-nowrap">{{ formatRupiah(row.operasional) }}</td>
              
              <!-- Kolom Total Servis Baru -->
              <td class="py-4 px-4 text-center font-extrabold text-red-500 whitespace-nowrap">{{ formatRupiah(row.servis) }}</td>

              <!-- Kolom Pendapatan (Dihitung otomatis: kotor - operasional - servis) -->
              <td class="py-4 px-4 text-center font-extrabold text-green-500 whitespace-nowrap">
                  {{ formatRupiah(row.kotor - row.operasional - row.servis) }}
              </td>

            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- TOOLTIP MELAYANG UNTUK GRAFIK -->
  <div v-if="tooltip.show"
       class="fixed z-50 bg-[#2d2d2d] text-white p-3 rounded-md shadow-xl pointer-events-none transform -translate-x-1/2 -translate-y-[120%] text-xs border border-gray-600"
       :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }">
    <div class="font-bold text-sm mb-0.5">{{ tooltip.title }}</div>
    <div class="text-gray-300 mb-2">({{ tooltip.subtitle }})</div>
    <div class="flex items-center whitespace-nowrap">
      <div class="w-3 h-3 mr-1.5 border border-white" :style="{ backgroundColor: tooltip.color }"></div>
      <span>{{ tooltip.label }}: {{ tooltip.value }}</span>
    </div>
  </div>
</template>

<style scoped>
/* Tidak perlu custom CSS tambahan, murni memanfaatkan utility classes Tailwind */
</style>