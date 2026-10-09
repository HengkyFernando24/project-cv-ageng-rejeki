<template>
    <div class="page-container">
        <!-- Top Header Area -->
        <div class="page-header">
            <div class="header-text">
                <h1>Dashboard Manajemen Armada</h1>
                <p>Sistem Pengelolaan Perjalanan, Sopir Tetap & Biaya Operasional</p>
            </div>
            <div class="header-controls">
                <div class="period-selector">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="icon-calendar"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
                    <span class="label">Periode:</span>
                    <select class="select-periode">
                        <option>SEPTEMBER 2026</option>
                        <option>AGUSTUS 2026</option>
                    </select>
                </div>
                <div class="avatar">AD</div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="main-card">
            <!-- Card Header -->
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>History Armada 1</h2>
                        <span class="badge-blue">Sopir Tetap: Budi Santoso (B 9123 KFD)</span>
                    </div>
                    <p class="subtitle">Catatan riwayat perjalanan khusus mobil dan sopir penanggung jawab tetap ini.</p>
                </div>
                <button class="btn-primary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/></svg>
                    Tambah Data Perjalanan
                </button>
            </div>

            <!-- Tabs -->
            <div class="tabs-container">
                <button class="tab-item active">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l-.074.997zm2.004.45a7.003 7.003 0 0 0-.985-.299l.219-.976c.383.086.756.205 1.115.353l-.35.922zM10.5 2.5h-3v-1h3v1z"/></svg>
                    History Mobil
                </button>
                <button class="tab-item inactive">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 1l1-1 3.081 2.2a1 1 0 0 1 .419.815v.07a1 1 0 0 0 .293.708L10.5 9.5l.914-.305a1 1 0 0 1 1.023.242l3.356 3.356a1 1 0 0 1 0 1.414l-1.586 1.586a1 1 0 0 1-1.414 0l-3.356-3.356a1 1 0 0 1-.242-1.023l.305-.914-5.707-5.707a1 1 0 0 0-.708-.293h-.07a1 1 0 0 1-.815-.419L0 1zm11.354 9.646a.5.5 0 0 0-.708.708l3 3a.5.5 0 0 0 .708-.708l-3-3z"/></svg>
                    Rekap Servis
                </button>
            </div>

            <!-- Search Bar -->
            <div class="search-section">
                <div class="search-box">
                    <svg class="icon-search" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    <input type="text" placeholder="Cari tanggal, nopol, asal, atau tujuan..." />
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-wrapper">
                <div class="table-title-bar">
                    <h3>Histori Perjalanan Armada 1</h3>
                    <span class="badge-outline">SEPTEMBER 2026</span>
                </div>
                
                <table class="history-table">
                    <thead>
                        <tr class="header-blue">
                            <th colspan="12">HISTORI MOBIL ARMADA 1 - SEPTEMBER 2026</th>
                        </tr>
                        <tr class="header-gray">
                            <th>NO</th>
                            <th>TANGGAL</th>
                            <th>SOPIR TETAP</th>
                            <th>NOPOL</th>
                            <th>ASAL</th>
                            <th>TONASE</th>
                            <th>TUJUAN</th>
                            <th>MUATAN</th>
                            <th>ONGKOS MOBIL</th>
                            <th>UANG JALAN</th>
                            <th>SUMBER UJ</th>
                            <th>PENDAPATAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in dataHistory" :key="item.id">
                            <td class="text-gray">{{ item.no }}</td>
                            <td><a href="#" class="link-blue">{{ item.tanggal }}</a></td>
                            <td class="font-bold">{{ item.sopir }}</td>
                            <td><span class="badge-nopol">{{ item.nopol }}</span></td>
                            <td>{{ item.asal }}</td>
                            <td><a href="#" class="link-blue">{{ item.tonase }}</a></td>
                            <td>{{ item.tujuan }}</td>
                            <td>{{ item.muatan }}</td>
                            <td class="font-bold">{{ formatRupiah(item.ongkos) }}</td>
                            <td class="font-bold text-orange">{{ formatRupiah(item.uang_jalan) }}</td>
                            <td class="text-gray">{{ item.sumber_uj }}</td>
                            <td class="font-bold text-green">{{ formatRupiah(item.pendapatan) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Note -->
            <div class="footer-note">
                <svg width="16" height="16" fill="#2563eb" viewBox="0 0 16 16"><path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.467.545 7.15 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/></svg>
                <span>Sopir terikat tetap dengan armada ini. Tidak dapat diubah antar armada saat penginputan transaksi.</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

// Data simulasi sesuai desain
const dataHistory = ref([
    { id: 1, no: 1, tanggal: '02/09/2026', sopir: 'Budi Santoso', nopol: 'B 9123\nKFD', asal: 'Surabaya', tonase: '10 Ton', tujuan: 'Jakarta', muatan: 'Semen Gresik', ongkos: 5000000, uang_jalan: 1500000, sumber_uj: 'Kas Kantor', pendapatan: 3500000 },
    { id: 2, no: 2, tanggal: '10/09/2026', sopir: 'Budi Santoso', nopol: 'B 9123\nKFD', asal: 'Gresik', tonase: '12 Ton', tujuan: 'Bandung', muatan: 'Pupuk Kaltim', ongkos: 6000000, uang_jalan: 1800000, sumber_uj: 'Transfer Mandiri', pendapatan: 4200000 },
    { id: 3, no: 3, tanggal: '18/09/2026', sopir: 'Budi Santoso', nopol: 'B 9123\nKFD', asal: 'Sidoarjo', tonase: '8 Ton', tujuan: 'Semarang', muatan: 'Karton Box', ongkos: 3500000, uang_jalan: 1000000, sumber_uj: 'Kas Kantor', pendapatan: 2500000 },
]);

// Fungsi format Rupiah
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
};
</script>

<style scoped>
/* Base Setup */
.page-container {
    padding: 20px 30px;
    background-color: #f1f5f9;
    min-height: 100vh;
    font-family: 'Inter', sans-serif;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.header-text h1 {
    font-size: 1.5rem;
    color: #1e293b;
    margin: 0 0 5px 0;
    font-weight: 800;
}
.header-text p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
}
.header-controls {
    display: flex;
    align-items: center;
    gap: 15px;
}
.period-selector {
    display: flex;
    align-items: center;
    background: white;
    padding: 8px 15px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    gap: 8px;
}
.icon-calendar { color: #2563eb; }
.period-selector .label { font-size: 0.9rem; color: #475569; }
.select-periode {
    border: none;
    font-weight: 700;
    color: #2563eb;
    outline: none;
    cursor: pointer;
    background: transparent;
    appearance: none;
}
.avatar {
    background-color: #2563eb;
    color: white;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-weight: bold;
}

/* Main Card */
.main-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

/* Card Header Section */
.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
}
.title-row {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 8px;
}
.title-row h2 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 900;
    color: #0f172a;
}
.badge-blue {
    background-color: #eff6ff;
    color: #2563eb;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1px solid #bfdbfe;
}
.subtitle {
    margin: 0;
    color: #64748b;
    font-size: 0.95rem;
}
.btn-primary {
    background-color: #2563eb;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.btn-primary:hover { background-color: #1d4ed8; }

/* Tabs */
.tabs-container {
    display: flex;
    border-bottom: 1px solid #e2e8f0;
    gap: 30px;
    margin-bottom: 20px;
}
.tab-item {
    background: none;
    border: none;
    padding: 10px 0;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}
.tab-item.active {
    color: #2563eb;
    border-bottom: 3px solid #2563eb;
}
.tab-item.inactive { color: #64748b; }

/* Search Bar */
.search-section { margin-bottom: 25px; }
.search-box {
    display: flex;
    align-items: center;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 10px 15px;
    width: 350px;
}
.icon-search { color: #94a3b8; margin-right: 10px; }
.search-box input {
    border: none;
    outline: none;
    width: 100%;
    color: #334155;
}

/* Table Area */
.table-wrapper {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 15px;
}
.table-title-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background: white;
}
.table-title-bar h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #1e293b;
}
.badge-outline {
    border: 1px solid #bfdbfe;
    color: #2563eb;
    background: #eff6ff;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
}

/* Table Styles */
.history-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}
.header-blue th {
    background-color: #2563eb;
    color: white;
    text-align: center;
    padding: 12px;
    font-size: 0.85rem;
    letter-spacing: 1px;
}
.header-gray th {
    background-color: #f8fafc;
    color: #64748b;
    font-size: 0.8rem;
    padding: 15px 10px;
    border-bottom: 1px solid #e2e8f0;
}
.history-table td {
    padding: 15px 10px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 0.9rem;
    vertical-align: middle;
}
.font-bold { font-weight: 700; color: #1e293b; }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: #2563eb; text-decoration: none; font-weight: 600; }
.text-orange { color: #d97706; }
.text-green { color: #16a34a; }
.badge-nopol {
    border: 1px solid #cbd5e1;
    padding: 4px 8px;
    border-radius: 4px;
    background: #f8fafc;
    font-size: 0.8rem;
    font-weight: 600;
    white-space: pre-line;
    display: inline-block;
    text-align: center;
}

/* Footer Note */
.footer-note {
    background-color: #f8fafc;
    padding: 12px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    color: #64748b;
    border: 1px solid #e2e8f0;
}
</style>