<template>
    <!-- 1. TAMPILAN LOADING (Mencegah Error Render Saat Data Belum Siap) -->
    <div v-if="isLoading" class="loading-screen">
        <h2>⏳ Memuat Data...</h2>
        <p>Menyiapkan dashboard armada untuk Anda.</p>
    </div>

    <!-- 2. JIKA DATA ARMADA DITEMUKAN (Tampilkan Dashboard) -->
    <div class="page-container" v-else-if="armadaSekarang">
        <div class="page-header">
            <div class="header-text">
                <h1>Dashboard Manajemen Armada</h1>
                <p>Sistem Pengelolaan Perjalanan, Sopir Tetap & Biaya Operasional</p>
            </div>
            <div class="header-controls">
                <router-link to="/" class="btn-secondary" style="text-decoration: none;">
                    &larr; Kembali ke Dashboard
                </router-link>
            </div>
        </div>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <!-- Semua teks di bawah ini AMAN dari error karena sudah dilindungi v-else-if -->
                        <h2>History {{ armadaSekarang.nama_armada }}</h2>
                        <span class="badge-blue">Sopir Tetap: {{ armadaSekarang.nama_sopir }} ({{ armadaSekarang.plat_nomor }})</span>
                    </div>
                    <p class="subtitle">Catatan riwayat perjalanan khusus mobil dan sopir penanggung jawab tetap ini.</p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
                    + Tambah Data Perjalanan
                </button>
            </div>

            <!-- Tabs -->
            <div class="tabs-container">
                <button class="tab-item active">History Mobil</button>
                <button class="tab-item inactive" @click="alert('Fitur Rekap Servis segera hadir!')">Rekap Servis</button>
            </div>

            <!-- Table Section -->
            <div class="table-wrapper">
                <div class="table-title-bar">
                    <h3>Histori Perjalanan {{ armadaSekarang.nama_armada }}</h3>
                    <span class="badge-outline">{{ armadaSekarang.plat_nomor }}</span>
                </div>
                
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr class="header-blue">
                                <th colspan="14">HISTORI MOBIL {{ armadaSekarang.nama_armada.toUpperCase() }} - {{ armadaSekarang.plat_nomor }}</th>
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
                                <th>SUMBER UANG JALAN</th>
                                <th>PENDAPATAN</th>
                                <th>KETERANGAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataHistory" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.nama_sopir }}</td>
                                <td><span class="badge-nopol">{{ item.nopol }}</span></td>
                                <td>{{ item.asal }}</td>
                                <td><span class="link-blue">{{ item.tonase }} Ton</span></td>
                                <td>{{ item.tujuan }}</td>
                                <td>{{ item.muatan }}</td>
                                <td class="font-bold">{{ formatRupiah(item.ongkos) }}</td>
                                <td class="font-bold text-orange">{{ formatRupiah(item.uang_jalan) }}</td>
                                <td class="text-gray">{{ item.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green">{{ formatRupiah(item.pendapatan) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit-sm" @click="bukaModalEdit(item)">Edit</button>
                                        <button class="btn-delete-sm" @click="hapusData(item.id)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="dataHistory.length === 0">
                                <td colspan="14" style="text-align: center; padding: 20px;">Belum ada data history perjalanan untuk armada ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="footer-note">
                <span>Sopir terikat tetap dengan armada ini. Tidak dapat diubah antar armada saat penginputan transaksi.</span>
            </div>
        </div>

        <!-- MODAL FORM CRUD -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content wide-modal">
                <div class="modal-header">
                    <h3>{{ isEdit ? 'Edit Data Perjalanan' : 'Tambah Data Perjalanan' }}</h3>
                    <button class="close-btn" @click="tutupModal">&times;</button>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" v-model="form.tanggal" />
                    </div>
                    <div class="form-group">
                        <label>Nama Supir (Terkunci)</label>
                        <input type="text" v-model="form.nama_sopir" readonly class="input-readonly" />
                    </div>
                    <div class="form-group">
                        <label>Plat Nomor (Terkunci)</label>
                        <input type="text" v-model="form.nopol" readonly class="input-readonly" />
                    </div>
                    <div class="form-group">
                        <label>Asal Barang</label>
                        <input type="text" v-model="form.asal" />
                    </div>
                    <div class="form-group">
                        <label>Tujuan Barang</label>
                        <input type="text" v-model="form.tujuan" />
                    </div>
                    <div class="form-group">
                        <label>Jenis Muatan</label>
                        <input type="text" v-model="form.muatan" />
                    </div>
                    <div class="form-group">
                        <label>Tonase (Ton)</label>
                        <input type="number" v-model="form.tonase" />
                    </div>
                    <div class="form-group">
                        <label>Sumber Uang Jalan</label>
                        <select v-model="form.sumber_uang_jalan">
                            <option value="Kas Kantor">Kas Kantor</option>
                            <option value="Transfer Mandiri">Transfer Mandiri</option>
                            <option value="Transfer BCA">Transfer BCA</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ongkos Mobil (Rp)</label>
                        <input type="number" v-model="form.ongkos" />
                    </div>
                    <div class="form-group">
                        <label>Uang Jalan (Rp)</label>
                        <input type="number" v-model="form.uang_jalan" />
                    </div>
                    <div class="form-group">
                        <label>Pendapatan (Rp) - <i>Otomatis</i></label>
                        <input type="number" v-model="form.pendapatan" readonly class="input-readonly" />
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" v-model="form.keterangan" />
                    </div>
                </div>

                <div class="modal-actions">
                    <button class="btn-secondary" @click="tutupModal">Batal</button>
                    <button class="btn-primary" @click="simpanData">Simpan Data</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. JIKA ARMADA TIDAK DITEMUKAN / URL SALAH -->
    <div v-else class="error-screen">
        <h2>❌ Data Armada Tidak Ditemukan</h2>
        <p>Silakan pilih armada dari menu Sidebar di sebelah kiri.</p>
    </div>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const armadaSekarang = ref(null);
const dataHistory = ref([]);
const showModal = ref(false);
const isEdit = ref(false);
const isLoading = ref(true);

const form = ref({
    id: null, tanggal: '', nama_sopir: '', nopol: '', asal: '', tonase: '', tujuan: '', 
    muatan: '', ongkos: 0, uang_jalan: 0, sumber_uang_jalan: 'Kas Kantor', pendapatan: 0, keterangan: ''
});

// Tarik data spesifik berdasarkan URL
const fetchData = async () => {
    isLoading.value = true;
    
    // LOGIKA PINTAR: Ambil plat nomor dari URL
    let nopolParam = route.params.nopol;
    
    // Jika sistem salah membaca "history" sebagai plat nomor, kita alihkan untuk membaca query ?plat=
    if (!nopolParam || nopolParam === 'history') {
        nopolParam = route.query.plat || '';
    }

    // Bersihkan karakter aneh pada URL (seperti %20 yang berarti spasi)
    if(nopolParam) nopolParam = decodeURIComponent(nopolParam);

    // Jika benar-benar kosong, hentikan loading
    if(!nopolParam) {
        isLoading.value = false;
        armadaSekarang.value = null;
        return;
    }

    try {
        const resArmada = await axios.get('/api/armadas');
        
        // Pencarian tingkat tinggi: abaikan huruf besar/kecil & spasi berlebih
        armadaSekarang.value = resArmada.data.find(a => 
            a.plat_nomor.trim().toLowerCase() === nopolParam.trim().toLowerCase()
        ) || null;

        if (armadaSekarang.value) {
            const resHistory = await axios.get('/api/history-mobil');
            dataHistory.value = resHistory.data.filter(h => 
                h.nopol.trim().toLowerCase() === armadaSekarang.value.plat_nomor.trim().toLowerCase()
            );
        }
    } catch (error) {
        console.error("Gagal mengambil data:", error);
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    fetchData();
    window.addEventListener('armadaUpdated', fetchData);
});

onUnmounted(() => {
    window.removeEventListener('armadaUpdated', fetchData);
});

// Deteksi perpindahan armada lewat sidebar secara real-time
watch(() => [route.params.nopol, route.query.plat], () => {
    fetchData();
});

// Kalkulasi Otomatis Pendapatan
watch([() => form.value.ongkos, () => form.value.uang_jalan], ([ongkosBaru, ujBaru]) => {
    form.value.pendapatan = (ongkosBaru || 0) - (ujBaru || 0);
});

const bukaModalTambah = () => {
    isEdit.value = false;
    form.value = { 
        id: null, tanggal: '', 
        nama_sopir: armadaSekarang.value?.nama_sopir || '', 
        nopol: armadaSekarang.value?.plat_nomor || '', 
        asal: '', tonase: '', tujuan: '', muatan: '', 
        ongkos: 0, uang_jalan: 0, sumber_uang_jalan: 'Kas Kantor', pendapatan: 0, keterangan: ''
    };
    showModal.value = true;
};

const bukaModalEdit = (item) => {
    isEdit.value = true;
    form.value = { ...item };
    showModal.value = true;
};

const tutupModal = () => showModal.value = false;

const simpanData = async () => {
    if (!form.value.tanggal || !form.value.asal || !form.value.tujuan) {
        alert('Tanggal, Asal, dan Tujuan wajib diisi!'); return;
    }
    try {
        if (isEdit.value) {
            await axios.put(`/api/history-mobil/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/history-mobil', form.value);
        }
        tutupModal();
        fetchData(); 
    } catch (error) {
        alert('Terjadi kesalahan saat menyimpan data.');
    }
};

const hapusData = async (id) => {
    if (confirm('Yakin ingin menghapus history perjalanan ini?')) {
        try {
            await axios.delete(`/api/history-mobil/${id}`);
            fetchData();
        } catch (error) {
            alert('Gagal menghapus data.');
        }
    }
};

const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    const split = tgl.split('-');
    return `${split[2]}/${split[1]}/${split[0]}`;
};
</script>

<style scoped>
/* Tambahan Layar Loading & Error yang Rapih */
.loading-screen, .error-screen { padding: 100px 20px; text-align: center; font-family: 'Inter', sans-serif; }
.loading-screen h2 { color: #2563eb; margin-bottom: 10px;}
.loading-screen p { color: #64748b;}
.error-screen h2 { color: #ef4444; margin-bottom: 10px;}
.error-screen p { color: #64748b;}

/* CSS Sisanya Sama Saja */
.page-container { padding: 20px 30px; background-color: #f1f5f9; min-height: 100vh; font-family: 'Inter', sans-serif; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.header-text h1 { font-size: 1.5rem; color: #1e293b; margin: 0 0 5px 0; font-weight: 800; }
.header-text p { margin: 0; color: #64748b; font-size: 0.9rem; }
.main-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
.card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
.title-row { display: flex; align-items: center; gap: 15px; margin-bottom: 8px; }
.title-row h2 { margin: 0; font-size: 1.6rem; font-weight: 900; color: #0f172a; }
.badge-blue { background-color: #eff6ff; color: #2563eb; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; border: 1px solid #bfdbfe; }
.subtitle { margin: 0; color: #64748b; font-size: 0.95rem; }
.btn-primary { background-color: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-secondary { background-color: #e2e8f0; color: #333; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; }
.table-wrapper { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 15px; }
.table-title-bar { background-color: #f8fafc; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;}
.table-title-bar h3 { margin: 0; font-size: 1rem; color: #1e293b;}
.badge-outline { border: 1px solid #cbd5e1; padding: 4px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 700; color: #475569;}
.table-responsive { overflow-x: auto; }
.history-table { width: 100%; border-collapse: collapse; text-align: left; min-width: 1200px; }
.header-blue th { background-color: #2563eb; color: white; text-align: center; padding: 12px; font-size: 0.85rem; letter-spacing: 1px; }
.header-gray th { background-color: #f8fafc; color: #64748b; font-size: 0.8rem; padding: 15px 10px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
.history-table td { padding: 15px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; vertical-align: middle; }
.font-bold { font-weight: 700; color: #1e293b; }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: #2563eb; text-decoration: none; font-weight: 600; }
.text-orange { color: #d97706; }
.text-green { color: #16a34a; }
.badge-nopol { border: 1px solid #cbd5e1; padding: 4px 8px; border-radius: 4px; background: #f8fafc; font-size: 0.8rem; font-weight: 600; white-space: nowrap;}
.action-buttons { display: flex; gap: 5px; }
.btn-edit-sm { background: #f59e0b; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; }
.btn-delete-sm { background: #ef4444; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; }
.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 1000; }
.modal-content { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-height: 90vh; overflow-y: auto;}
.wide-modal { width: 750px; max-width: 95vw; }
.modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
.modal-header h3 { margin: 0; font-size: 1.2rem; }
.close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
.form-group { margin-bottom: 5px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9rem; }
.form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
.input-readonly { background-color: #e2e8f0; cursor: not-allowed; font-weight: bold; color: #1e293b; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; grid-column: span 2; }
.footer-note { background-color: #f8fafc; padding: 12px 20px; border-radius: 8px; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: #64748b; border: 1px solid #e2e8f0; margin-top: 15px;}
.tabs-container { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0;}
.tab-item { background: none; border: none; padding: 10px 20px; font-size: 1rem; font-weight: 600; cursor: pointer; color: #64748b; margin-bottom: -2px;}
.tab-item.active { color: #2563eb; border-bottom: 2px solid #2563eb; }
.tab-item.inactive:hover { color: #1e293b; }
</style>