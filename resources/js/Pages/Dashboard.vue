<script setup>
// Bagian script ini bisa Anda isi dengan pemanggilan API (Axios/Inertia) ke database nanti.
// Untuk saat ini, kita fokus pada tampilan UI (User Interface) terlebih dahulu.
</script>

<template>
  <!-- Container Utama dengan background abu-abu sangat muda -->
  <div class="min-h-screen bg-[#f4f7fb] p-6 font-sans">
    
    <!-- 1. HEADER BANNER -->
    <div class="bg-[#1e3a8a] rounded-2xl p-6 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center text-white shadow-md">
      <div class="space-y-3">
        <!-- Badge -->
        <span class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full">
          1 MOBIL = 1 SOPIR TETAP
        </span>
        <!-- Title -->
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide">
          Ringkasan Operasional Fleet CV Ageng Rejeki
        </h1>
        <p class="text-blue-200 text-sm md:text-base">
          Monitoring real-time perjalanan, tonase, dan pendapatan per-armada tanpa ganti sopir.
        </p>
      </div>
      <!-- Button Input -->
      <button class="mt-4 md:mt-0 bg-white text-[#1e3a8a] font-bold py-2.5 px-5 rounded-lg flex items-center hover:bg-gray-100 transition shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
        </svg>
        Input Perjalanan Baru
      </button>
    </div>

    <!-- 2. KARTU STATISTIK (STATS CARDS) -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-6">
      
      <!-- Card 1: Total Perjalanan -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">TOTAL PERJALANAN</h3>
          <div class="bg-purple-50 p-1.5 rounded-lg text-purple-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">8 Trip</h2>
        <p class="text-[11px] font-semibold text-purple-600 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
          Total Gabungan Seluruh...
        </p>
      </div>

      <!-- Card 2: Total Pendapatan Kotor -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">TOTAL PENDAPATAN...</h3>
          <div class="bg-green-50 p-1.5 rounded-lg text-green-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">Rp 44.300....</h2>
        <p class="text-[11px] font-semibold text-green-500 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
          Total Pemasukan Kotor
        </p>
      </div>

      <!-- Card 3: Total Uang Jalan -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">TOTAL UANG JALAN...</h3>
          <div class="bg-yellow-50 p-1.5 rounded-lg text-yellow-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-800">Rp 13.700.0...</h2>
        <p class="text-[11px] font-semibold text-yellow-600 mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"></path></svg>
          Total Biaya Operasional
        </p>
      </div>

      <!-- Card 4: Pendapatan Bersih -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xs font-bold text-gray-500 truncate mr-2">PENDAPATAN BE...</h3>
          <div class="bg-blue-50 p-1.5 rounded-lg text-blue-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
          </div>
        </div>
        <h2 class="text-2xl font-extrabold text-[#1e3a8a]">Rp 30.600....</h2>
        <p class="text-[11px] font-semibold text-[#1e3a8a] mt-2 flex items-center">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
          Keuntungan Bersih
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

    <!-- 3. BAGIAN BAWAH: GRAFIK & PERINGKAT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
      
      <!-- Kiri: Chart Mockup -->
      <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="mb-6">
          <h2 class="text-lg font-bold text-gray-800">Perbandingan Keuangan Per Armada</h2>
          <p class="text-sm text-gray-500">Berdasarkan data operasional armada & sopir tetap bulan ini</p>
        </div>
        
        <!-- Legend -->
        <div class="flex items-center space-x-6 mb-6 text-xs font-bold text-gray-600 justify-center">
          <div class="flex items-center"><div class="w-10 h-3 bg-blue-600 rounded mr-2"></div> Pendapatan Kotor (Rp)</div>
          <div class="flex items-center"><div class="w-10 h-3 bg-yellow-500 rounded mr-2"></div> Uang Jalan Operasional (Rp)</div>
        </div>

        <!-- CSS Mockup untuk Bar Chart (Nanti diganti dengan library seperti Chart.js / ApexCharts) -->
        <div class="relative h-64 w-full flex items-end justify-around border-b border-l border-gray-200 pb-2 pl-2">
            <!-- Y-Axis Labels -->
            <div class="absolute left-[-45px] top-0 bottom-0 flex flex-col justify-between text-[10px] text-gray-400 text-right w-10">
                <span>Rp 16 Jt</span><span>Rp 14 Jt</span><span>Rp 12 Jt</span><span>Rp 10 Jt</span><span>Rp 8 Jt</span><span>Rp 6 Jt</span>
            </div>
            
            <!-- Grid Lines Horizontal -->
            <div class="absolute w-full h-full flex flex-col justify-between z-0">
                <div class="border-t border-gray-100 w-full flex-1"></div>
                <div class="border-t border-gray-100 w-full flex-1"></div>
                <div class="border-t border-gray-100 w-full flex-1"></div>
                <div class="border-t border-gray-100 w-full flex-1"></div>
                <div class="border-t border-gray-100 w-full flex-1"></div>
                <div class="border-t border-gray-100 w-full flex-1"></div>
            </div>

            <!-- Bars -->
            <div class="z-10 w-8 h-[80%] bg-blue-600 rounded-t-md mx-2"></div>
            <div class="z-10 w-8 h-[60%] bg-blue-600 rounded-t-md mx-2"></div>
            <div class="z-10 w-8 h-[30%] bg-blue-600 rounded-t-md mx-2"></div>
            <div class="z-10 w-8 h-[50%] bg-blue-600 rounded-t-md mx-2"></div>
            <div class="z-10 w-8 h-[70%] bg-blue-600 rounded-t-md mx-2"></div>
        </div>
      </div>

      <!-- Kanan: Peringkat Kinerja -->
      <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-base font-bold text-gray-800">Peringkat Kinerja Armada</h2>
          <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-200">Indikator Warna</span>
        </div>

        <!-- Indikator Warna -->
        <div class="grid grid-cols-3 gap-2 mb-6">
          <div class="bg-green-50 border border-green-200 rounded-lg p-2 text-center">
            <div class="w-2.5 h-2.5 bg-green-500 rounded-full mx-auto mb-1"></div>
            <span class="text-[10px] font-bold text-green-700">Tertinggi</span>
          </div>
          <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-2 text-center flex flex-col justify-center items-center">
            <div class="flex space-x-1 mb-1">
                <div class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></div>
                <div class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></div>
            </div>
            <span class="text-[10px] font-bold text-yellow-700">Menengah</span>
          </div>
          <div class="bg-red-50 border border-red-200 rounded-lg p-2 text-center">
            <div class="w-2.5 h-2.5 bg-red-500 rounded-full mx-auto mb-1"></div>
            <span class="text-[10px] font-bold text-red-700">Terendah</span>
          </div>
        </div>

        <!-- Daftar Peringkat -->
        <div>
          <p class="text-xs text-blue-900 font-semibold mb-3">Peringkat Pemasukan Bersih Terbanyak Bulan Ini:</p>
          
          <!-- Item 1 -->
          <div class="flex items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
             <div class="w-2.5 h-2.5 bg-green-500 rounded-full mr-3 flex-shrink-0"></div>
             <div class="flex-1">
                 <h4 class="text-sm font-bold text-gray-800">Armada 1 - Budi San...</h4>
                 <p class="text-[10px] text-gray-500">3 Trip (30 Ton)</p>
             </div>
             <div class="text-sm font-bold text-gray-900">Rp 10.200.000</div>
          </div>
          <!-- Anda bisa melakukan v-for di sini nantinya untuk melooping data dari Laravel -->

        </div>
      </div>

    </div>
  </div>
</template>

<style scoped>
/* Anda bisa menambahkan custom CSS di sini jika diperlukan, 
   namun dengan Tailwind sebagian besar sudah tidak diperlukan lagi. */
</style>