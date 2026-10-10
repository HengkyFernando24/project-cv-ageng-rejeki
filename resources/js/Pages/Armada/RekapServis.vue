<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Rekap Servis Kendaraan</h1>
                <p>Catatan perawatan, perbaikan, dan suku cadang dalam satu tempat.</p>
            </div>

            <!-- Pencarian dalam rekap -->
            <div class="search-field" :class="{ 'is-focus': searchFocus }">
                <svg class="ico search-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input
                    type="text"
                    v-model="searchQuery"
                    placeholder="Cari perbaikan, kategori, atau sopir"
                    autocomplete="off"
                    @focus="searchFocus = true"
                    @blur="searchFocus = false"
                />
                <button v-if="searchQuery" class="search-clear" @click="searchQuery = ''" aria-label="Hapus pencarian">&times;</button>
            </div>
        </header>

        <!-- Ringkasan biaya -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Jumlah servis</span>
                <strong class="stat-value">{{ ringkas.jumlah }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total harga barang</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.barang) }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total tarif jasa</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.jasa) }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total biaya servis</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.total) }}</strong>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>Riwayat servis {{ armadaSekarang.nama_armada }}</h2>
                        <span class="badge-blue">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            Sopir tetap: {{ armadaSekarang.nama_sopir || '-' }}
                        </span>
                    </div>
                    <p class="subtitle">Semua servis untuk kendaraan dengan plat nomor {{ platNomor }}.</p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah servis
                </button>
            </div>

            <div class="table-wrapper">
                <div class="table-title">Rekap biaya servis · {{ platNomor }}</div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama sopir</th>
                                <th>Deskripsi / perbaikan</th>
                                <th>Kategori</th>
                                <th class="num">Harga barang</th>
                                <th class="num">Tarif jasa</th>
                                <th class="num">Total biaya</th>
                                <th class="sticky-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataTampil" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td>
                                    <div class="driver-cell">
                                        <span class="driver-avatar">{{ inisial(namaSopirDari(item)) }}</span>
                                        <span class="font-bold">{{ namaSopirDari(item) }}</span>
                                    </div>
                                </td>
                                <td class="cell-desc">{{ item.deskripsi }}</td>
                                <td><span class="chip" :class="kelasKategori(item.kategori)">{{ item.kategori }}</span></td>
                                <td class="font-bold num">{{ formatRupiah(item.harga_barang) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.tarif_jasa) }}</td>
                                <td class="font-bold text-green num">{{ formatRupiah(item.total) }}</td>
                                <td class="sticky-col">
                                    <div class="action-buttons">
                                        <button class="btn-edit-sm" @click="bukaModalEdit(item)">Edit</button>
                                        <button class="btn-delete-sm" @click="hapusData(item.id)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="dataTampil.length === 0 && siapTampil">
                                <td colspan="9" class="empty-state">
                                    <template v-if="searchQuery.trim()">Tidak ada servis yang cocok dengan "{{ searchQuery }}".</template>
                                    <template v-else>Belum ada catatan servis untuk kendaraan ini. Klik "Tambah servis" untuk mencatat yang pertama.</template>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <span>Nama sopir terisi otomatis dari sopir tetap armada ini dan tidak perlu diketik lagi.</span>
            </div>
        </div>

        <!-- MODAL FORM CRUD -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content wide-modal">
                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <span class="modal-icon">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.7 2.7-2.3-.6-.6-2.3z"/></svg>
                        </span>
                        <div>
                            <h3>{{ isEdit ? 'Edit data servis' : 'Tambah data servis' }}</h3>
                            <p class="modal-sub">{{ armadaSekarang.nama_armada }} · {{ platNomor }}</p>
                        </div>
                    </div>
                    <button class="close-btn" @click="tutupModal" aria-label="Tutup">&times;</button>
                </div>

                <div class="modal-body">
                    <!-- Informasi servis -->
                    <div class="form-section">
                        <h4 class="section-title">Informasi servis</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" v-model="form.tanggal" />
                            </div>
                            <div class="form-group">
                                <label>Nama sopir (terkunci)</label>
                                <input type="text" v-model="form.nama_supir" readonly class="input-locked" />
                            </div>
                            <div class="form-group span-2">
                                <label>Deskripsi / perbaikan</label>
                                <input type="text" v-model="form.deskripsi" placeholder="Contoh: Ganti oli mesin dan filter" />
                            </div>
                            <div class="form-group span-2">
                                <label>Kategori</label>
                                <select v-model="form.kategori">
                                    <option v-for="k in daftarKategori" :key="k" :value="k">{{ k }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Biaya -->
                    <div class="form-section">
                        <h4 class="section-title">Biaya</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Harga barang / sparepart</label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="hargaDisplay" placeholder="0" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Tarif jasa</label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="jasaDisplay" placeholder="0" />
                                </div>
                            </div>
                        </div>

                        <div class="result-card">
                            <div>
                                <span class="result-label">Total biaya</span>
                                <span class="result-hint">Harga barang ditambah tarif jasa, dihitung otomatis</span>
                            </div>
                            <div class="input-rp input-readonly-wrapper">
                                <span class="rp-text">Rp</span>
                                <input type="text" :value="totalDisplay" readonly class="input-readonly" placeholder="0" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-actions">
                    <button class="btn-secondary" @click="tutupModal">Batal</button>
                    <button class="btn-primary" @click="simpanData">Simpan data</button>
                </div>
            </div>
        </div>
    </div>
</template>

<!--
    Cache di <script> biasa (level modul) agar tidak reset saat pindah menu,
    sama seperti di halaman History Mobil.
-->
<script>
let globalArmadas = null;
let globalServis = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();

// Ambil plat nomor dari URL (mendukung params atau query)
const getNopolFromRoute = () => {
    let nopol = route.params.nopol || route.query.plat || '';
    if (nopol === 'servis') nopol = route.query.plat || '';
    return nopol ? decodeURIComponent(nopol).trim() : '';
};

// Data armada (termasuk sopir tetap) dari cache
const getCachedArmada = (nopol) => {
    if (!globalArmadas) return { nama_armada: '', plat_nomor: nopol, nama_sopir: '' };
    return globalArmadas.find(a => (a.plat_nomor || '').trim().toLowerCase() === nopol.toLowerCase())
        || { nama_armada: 'Tidak Ditemukan', plat_nomor: nopol, nama_sopir: '-' };
};

const getCachedServis = (nopol) => {
    if (!globalServis) return [];
    return globalServis.filter(s => s.nopol && s.nopol.trim().toLowerCase() === nopol.toLowerCase());
};

// --- STATE AWAL (langsung dari cache) ---
const currentNopol = getNopolFromRoute();
const platNomor = ref(currentNopol || 'Tidak Diketahui');
const armadaSekarang = ref(getCachedArmada(currentNopol));
const dataServis = ref(getCachedServis(currentNopol));
const siapTampil = ref(!!globalServis);

const showModal = ref(false);
const isEdit = ref(false);
const searchQuery = ref('');
const searchFocus = ref(false);

const daftarKategori = ['Mesin', 'Kaki-kaki', 'Kelistrikan', 'Oli & Filter', 'Ban', 'Lainnya'];

const form = ref({
    id: null, nopol: '', tanggal: '', nama_supir: '', deskripsi: '', kategori: 'Mesin', harga_barang: 0, tarif_jasa: 0, total: 0
});

// Tarik data di background
const fetchData = async (forceRefresh = false) => {
    const nopolParam = getNopolFromRoute();
    platNomor.value = nopolParam || 'Tidak Diketahui';
    if (!nopolParam) return;

    if (!globalArmadas || !globalServis || forceRefresh) {
        try {
            const [resArmada, resServis] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/rekap-servis')
            ]);
            globalArmadas = resArmada.data;
            globalServis = resServis.data;
            siapTampil.value = true;
        } catch (error) {
            console.error('Gagal mengambil data servis:', error);
            return;
        }
    }
    armadaSekarang.value = getCachedArmada(nopolParam);
    dataServis.value = getCachedServis(nopolParam);
};

const handleArmadaUpdate = () => fetchData(true);

onMounted(() => {
    fetchData();
    window.addEventListener('armadaUpdated', handleArmadaUpdate);
});
onUnmounted(() => window.removeEventListener('armadaUpdated', handleArmadaUpdate));

// Saat pindah kendaraan lewat sidebar, tampilan langsung berganti
watch(() => [route.params.nopol, route.query.plat], () => {
    const nopol = getNopolFromRoute();
    platNomor.value = nopol || 'Tidak Diketahui';
    if (globalArmadas) armadaSekarang.value = getCachedArmada(nopol);
    if (globalServis) dataServis.value = getCachedServis(nopol);
    searchQuery.value = '';
    fetchData();
});

// Total otomatis = harga barang + tarif jasa
watch([() => form.value.harga_barang, () => form.value.tarif_jasa], ([hargaBaru, jasaBaru]) => {
    form.value.total = (hargaBaru || 0) + (jasaBaru || 0);
});

// Nama sopir untuk tiap baris: pakai yang tersimpan, kalau kosong pakai sopir tetap armada
const namaSopirDari = (item) => item.nama_supir || armadaSekarang.value.nama_sopir || '-';
const inisial = (nama) => (nama && nama !== '-') ? nama.trim().charAt(0).toUpperCase() : '?';

// Pencarian dalam tabel
const dataTampil = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return dataServis.value;
    return dataServis.value.filter(s =>
        [s.deskripsi, s.kategori, namaSopirDari(s)].some(v => (v || '').toString().toLowerCase().includes(q))
    );
});

// Ringkasan angka
const ringkas = computed(() => {
    const list = dataServis.value || [];
    const sum = (k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
    return { jumlah: list.length, barang: sum('harga_barang'), jasa: sum('tarif_jasa'), total: sum('total') };
});

// Warna chip kategori
const kelasKategori = (k) => ({
    'Mesin': 'cat-mesin',
    'Kaki-kaki': 'cat-kaki',
    'Kelistrikan': 'cat-listrik',
    'Oli & Filter': 'cat-oli',
    'Ban': 'cat-ban'
}[k] || 'cat-lain');

// Modal
const bukaModalTambah = () => {
    isEdit.value = false;
    const today = new Date().toISOString().split('T')[0];
    form.value = {
        id: null,
        nopol: platNomor.value,
        tanggal: today,
        nama_supir: armadaSekarang.value.nama_sopir || '', // otomatis dari sopir tetap
        deskripsi: '', kategori: 'Mesin', harga_barang: 0, tarif_jasa: 0, total: 0
    };
    showModal.value = true;
};

const bukaModalEdit = (item) => {
    isEdit.value = true;
    form.value = { ...item, nama_supir: item.nama_supir || armadaSekarang.value.nama_sopir || '' };
    showModal.value = true;
};

const tutupModal = () => { showModal.value = false; };

const simpanData = async () => {
    if (!form.value.tanggal || !form.value.deskripsi) {
        alert('Tanggal dan Deskripsi wajib diisi!'); return;
    }
    form.value.total = (form.value.harga_barang || 0) + (form.value.tarif_jasa || 0);
    try {
        if (isEdit.value) await axios.put(`/api/rekap-servis/${form.value.id}`, form.value);
        else await axios.post('/api/rekap-servis', form.value);
        tutupModal();
        fetchData(true);
    } catch (error) {
        alert('Terjadi kesalahan saat menyimpan data.');
    }
};

const hapusData = async (id) => {
    if (confirm('Yakin ingin menghapus data servis ini?')) {
        try {
            await axios.delete(`/api/rekap-servis/${id}`);
            fetchData(true);
        } catch (error) { alert('Gagal menghapus data.'); }
    }
};

// Formatter
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return '-'; const split = tgl.split('-'); return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
const formatNumber = (num) => (num == null || num === '') ? '' : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
const parseNumber = (str) => (!str) ? 0 : parseInt(str.toString().replace(/[^0-9]/g, ''), 10) || 0;

const hargaDisplay = computed({ get: () => formatNumber(form.value.harga_barang), set: (val) => { form.value.harga_barang = parseNumber(val); } });
const jasaDisplay = computed({ get: () => formatNumber(form.value.tarif_jasa), set: (val) => { form.value.tarif_jasa = parseNumber(val); } });
const totalDisplay = computed(() => formatNumber(form.value.total));
</script>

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

/* Header */
.page-header { margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; color: var(--ink); margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }

/* Pencarian */
.search-field {
    display: flex; align-items: center; gap: 10px; background: #fff; width: 380px; max-width: 100%;
    border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 12px; height: 44px; box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.search-field:hover { border-color: #93c5fd; }
.search-field.is-focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.search-ico { width: 18px; height: 18px; color: var(--brand); }
.search-field input {
    flex: 1; min-width: 0; border: none; outline: none; background: transparent;
    font-family: inherit; font-size: 0.9rem; color: var(--ink); height: 100%;
}
.search-field input::placeholder { color: #94a3b8; }
.search-clear {
    border: none; background: var(--brand-soft); color: var(--brand-dark); width: 22px; height: 22px; border-radius: 50%;
    cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center;
}
.search-clear:hover { background: #dbeafe; }
.search-clear:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

/* Ringkasan */
.stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px;
    padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;
    border-left: 4px solid var(--brand);
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; color: var(--ink); }

/* Kartu utama */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 24px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); width: 100%; box-sizing: border-box; overflow: hidden;
}
.card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
.title-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; flex-wrap: wrap; }
.title-row h2 { margin: 0; font-size: 1.45rem; font-weight: 800; letter-spacing: -0.02em; color: var(--ink); }
.badge-blue {
    display: inline-flex; align-items: center; gap: 6px;
    background-color: var(--brand-soft); color: var(--brand-dark); border: 1px solid var(--brand-line);
    padding: 5px 12px; border-radius: 999px; font-size: 0.82rem; font-weight: 600;
}
.subtitle { margin: 0; color: var(--muted); font-size: 0.92rem; }

/* Tombol */
.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.9rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease, box-shadow 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.btn-primary:hover { background-color: var(--brand-dark); }
.btn-secondary { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; }
.btn-secondary:hover { background-color: #f1f5f9; }
.btn-primary:focus-visible, .btn-secondary:focus-visible,
.btn-edit-sm:focus-visible, .btn-delete-sm:focus-visible, .close-btn:focus-visible {
    outline: 2px solid var(--brand); outline-offset: 2px;
}

/* Tabel */
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; margin-bottom: 4px; width: 100%; max-width: 100%; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; letter-spacing: 0.01em; }

.table-responsive { width: 100%; max-width: 100%; display: block; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-track { background: #f8fafc; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #93c5fd; }

.history-table { width: 100%; min-width: 1200px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table thead th {
    background-color: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700;
    padding: 13px 20px; border-bottom: 1px solid var(--brand-line); white-space: nowrap;
}
.history-table td { padding: 14px 20px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; vertical-align: middle; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background-color: #f6f9ff; }
.history-table tbody tr:last-child td { border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 260px; max-width: 360px; line-height: 1.45; }

.sticky-col { position: sticky; right: 0; box-shadow: -8px 0 8px -8px rgba(30, 58, 138, 0.18); }
.history-table thead th.sticky-col { background-color: var(--brand-soft); }
.history-table tbody tr:hover td.sticky-col { background-color: #f6f9ff; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.text-orange { color: var(--amber); }
.text-green { color: var(--green); }
.empty-state { text-align: center; padding: 36px 20px !important; color: var(--muted); font-weight: 500; white-space: normal !important; }

/* Sel nama sopir */
.driver-cell { display: flex; align-items: center; gap: 10px; }
.driver-avatar {
    width: 30px; height: 30px; border-radius: 50%; background: var(--brand); color: #fff;
    font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}

/* Chip kategori */
.chip { padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; border: 1px solid transparent; }
.cat-mesin   { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.cat-kaki    { background: #f5f3ff; color: #6d28d9; border-color: #ddd6fe; }
.cat-listrik { background: #fffbeb; color: #b45309; border-color: #fde68a; }
.cat-oli     { background: #ecfdf5; color: #15803d; border-color: #a7f3d0; }
.cat-ban     { background: #f1f5f9; color: #334155; border-color: #cbd5e1; }
.cat-lain    { background: #fdf2f8; color: #be185d; border-color: #fbcfe8; }

.action-buttons { display: flex; gap: 6px; }
.btn-edit-sm, .btn-delete-sm {
    border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.8rem; font-family: inherit;
    transition: background-color 0.15s ease;
}
.btn-edit-sm { background: var(--brand-soft); color: var(--brand-dark); }
.btn-edit-sm:hover { background: #dbeafe; }
.btn-delete-sm { background: #fff1f2; color: #be123c; }
.btn-delete-sm:hover { background: #ffe4e6; }

.footer-note {
    background-color: var(--brand-soft); padding: 12px 18px; border-radius: 10px;
    display: flex; align-items: center; gap: 10px; font-size: 0.83rem; color: var(--brand-deep);
    border: 1px solid var(--brand-line); margin-top: 16px;
}

/* ===== Modal ===== */
.modal-overlay {
    position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(3px);
    display: flex; justify-content: center; align-items: center; z-index: 1000; padding: 16px; box-sizing: border-box;
}
.modal-content {
    background: #fff; border-radius: 18px; box-shadow: 0 28px 70px -14px rgba(30, 58, 138, 0.45);
    max-height: 92vh; display: flex; flex-direction: column; overflow: hidden;
    animation: modal-in 0.18s ease-out;
}
@keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(0.99); } to { opacity: 1; transform: none; } }
.wide-modal { width: 750px; max-width: 95vw; }

.modal-header {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 20px 26px; background: var(--brand-soft); border-bottom: 1px solid var(--brand-line);
}
.modal-title-wrap { display: flex; align-items: center; gap: 14px; }
.modal-icon {
    width: 42px; height: 42px; border-radius: 12px; background: var(--brand); color: #fff;
    display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.5);
}
.modal-icon .ico { width: 22px; height: 22px; }
.modal-header h3 { margin: 0; font-size: 1.15rem; font-weight: 800; letter-spacing: -0.01em; color: var(--ink); }
.modal-sub { margin: 2px 0 0; font-size: 0.82rem; color: var(--muted); }
.close-btn { background: none; border: none; font-size: 1.6rem; line-height: 1; cursor: pointer; color: var(--muted); border-radius: 8px; padding: 2px 10px; }
.close-btn:hover { background: #dbeafe; color: var(--brand-deep); }

.modal-body { padding: 22px 26px 6px; overflow-y: auto; display: flex; flex-direction: column; gap: 22px; }
.form-section { display: flex; flex-direction: column; gap: 12px; }
.section-title {
    margin: 0; font-size: 0.85rem; font-weight: 700; color: var(--brand-deep);
    padding-left: 10px; border-left: 3px solid var(--brand);
}

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 16px; }
.span-2 { grid-column: span 2; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.8rem; color: #334155; }
.form-group input, .form-group select {
    width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;
    font-family: inherit; font-size: 0.9rem; color: var(--ink); background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.form-group input:hover, .form-group select:hover { border-color: #93c5fd; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.input-locked { background: #f1f5f9 !important; color: var(--muted) !important; cursor: not-allowed; }

.input-rp { display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; transition: border-color 0.15s ease, box-shadow 0.15s ease; }
.input-rp:hover { border-color: #93c5fd; }
.input-rp:focus-within { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.rp-text { background-color: var(--brand-soft); padding: 10px 14px; color: var(--brand-dark); font-weight: 700; border-right: 1px solid var(--brand-line); font-size: 0.88rem; }
.input-rp input { border: none !important; box-shadow: none !important; border-radius: 0 !important; width: 100%; padding: 10px 14px !important; outline: none; font-weight: 700; color: var(--ink); font-size: 0.95rem; font-variant-numeric: tabular-nums; }

/* Kartu hasil total */
.result-card {
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    background: var(--brand-soft); border: 1px solid var(--brand-line); border-radius: 12px; padding: 14px 16px;
}
.result-label { display: block; font-weight: 800; font-size: 0.95rem; color: var(--brand-deep); }
.result-hint { display: block; font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
.input-readonly-wrapper { background-color: #fff; border-color: var(--brand-line); min-width: 220px; }
.input-readonly-wrapper:hover { border-color: var(--brand-line); }
.input-readonly { background-color: transparent !important; color: var(--brand-dark) !important; font-size: 1.1rem !important; }

.modal-actions {
    display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;
    padding: 16px 26px; border-top: 1px solid var(--line); background: #fff;
}

/* Responsif */
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .stats-grid { grid-template-columns: 1fr; }
    .search-field { width: 100%; }
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .modal-header, .modal-body, .modal-actions { padding-left: 18px; padding-right: 18px; }
    .input-readonly-wrapper { min-width: 0; width: 100%; }
}
@media (prefers-reduced-motion: reduce) {
    .modal-content { animation: none; }
}
</style>