<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Dashboard Manajemen Armada</h1>
                <p>Perjalanan, sopir tetap, dan biaya operasional dalam satu tempat.</p>
            </div>

            <!-- Pencarian supir / plat -->
            <div class="search-box" ref="searchRef">
                <div class="search-field" :class="{ 'is-focus': searchOpen }">
                    <svg class="ico search-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input
                        ref="searchInput"
                        type="text"
                        v-model="searchQuery"
                        placeholder="Cari nama supir atau plat nomor"
                        autocomplete="off"
                        @focus="searchOpen = true"
                        @input="activeIndex = 0; searchOpen = true"
                        @keydown.down.prevent="geserPilihan(1)"
                        @keydown.up.prevent="geserPilihan(-1)"
                        @keydown.enter.prevent="pilihDenganEnter"
                        @keydown.esc="tutupSearch"
                    />
                    <button v-if="searchQuery" class="search-clear" @click="bersihkanSearch" aria-label="Hapus pencarian">&times;</button>
                    <kbd v-else class="search-kbd">Ctrl K</kbd>
                </div>

                <div v-if="searchOpen && searchQuery.trim()" class="search-results" role="listbox">
                    <button
                        v-for="(a, i) in hasilCari"
                        :key="a.plat_nomor"
                        class="search-item"
                        :class="{ active: i === activeIndex }"
                        role="option"
                        @mousedown.prevent="pilihArmada(a)"
                        @mouseenter="activeIndex = i"
                    >
                        <span class="search-avatar">{{ (a.nama_sopir || '?').trim().charAt(0).toUpperCase() }}</span>
                        <span class="search-info">
                            <span class="search-name">
                                <template v-for="(part, k) in pecah(a.nama_sopir)" :key="k"><mark v-if="part.hit">{{ part.t }}</mark><template v-else>{{ part.t }}</template></template>
                            </span>
                            <span class="search-meta">{{ a.nama_armada }}</span>
                        </span>
                        <span class="badge-nopol">
                            <template v-for="(part, k) in pecah(a.plat_nomor)" :key="k"><mark v-if="part.hit">{{ part.t }}</mark><template v-else>{{ part.t }}</template></template>
                        </span>
                    </button>
                    <div v-if="hasilCari.length === 0" class="search-empty">
                        Tidak ada supir atau plat yang cocok dengan "{{ searchQuery }}".
                    </div>
                </div>
            </div>
        </header>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Total perjalanan</span>
                <strong class="stat-value">{{ ringkas.trip }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total ongkos mobil</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.ongkos) }}</strong>
            </div>
            <div class="stat-card stat-amber">
                <span class="stat-label">Total uang jalan</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.uj) }}</strong>
            </div>
            <div class="stat-card stat-green">
                <span class="stat-label">Total pendapatan</span>
                <strong class="stat-value">{{ formatRupiah(ringkas.pend) }}</strong>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>History {{ armadaSekarang.nama_armada }}</h2>
                        <span class="badge-blue">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            Sopir tetap: {{ armadaSekarang.nama_sopir }} ({{ armadaSekarang.plat_nomor || '' }})
                        </span>
                    </div>
                    <p class="subtitle">Riwayat perjalanan khusus mobil dan sopir penanggung jawab tetap ini.</p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah perjalanan
                </button>
            </div>

            <div class="table-wrapper">
                <div class="table-title">
                    Histori mobil {{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir tetap</th>
                                <th>Nopol</th>
                                <th>Asal</th>
                                <th>Tonase</th>
                                <th>Tujuan</th>
                                <th>Muatan</th>
                                <th class="num">Ongkos mobil</th>
                                <th class="num">Uang jalan</th>
                                <th>Sumber uang jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                                <th class="sticky-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataHistory" :key="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.nama_sopir }}</td>
                                <td><span class="badge-nopol">{{ item.nopol }}</span></td>
                                <td>{{ item.asal }}</td>
                                <td><span class="link-blue">{{ item.tonase }} Kg</span></td>
                                <td>{{ item.tujuan }}</td>
                                <td><span class="chip">{{ item.muatan }}</span></td>
                                <td class="font-bold num">{{ formatRupiah(item.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.uang_jalan) }}</td>
                                <td class="text-gray">{{ item.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green num">{{ formatRupiah(item.pendapatan) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                                <td class="sticky-col">
                                    <div class="action-buttons">
                                        <button class="btn-edit-sm" @click="bukaModalEdit(item)">Edit</button>
                                        <button class="btn-delete-sm" @click="hapusData(item.id)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="dataHistory.length === 0 && siapTampil">
                                <td colspan="14" class="empty-state">
                                    Belum ada perjalanan untuk armada ini. Klik "Tambah perjalanan" untuk mencatat yang pertama.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <span>Sopir terikat tetap dengan armada ini dan tidak dapat diubah antar armada saat input transaksi.</span>
            </div>
        </div>

        <!-- MODAL FORM CRUD -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content wide-modal">
                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <span class="modal-icon">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
                        </span>
                        <div>
                            <h3>{{ isEdit ? 'Edit data perjalanan' : 'Tambah data perjalanan' }}</h3>
                            <p class="modal-sub">{{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }}</p>
                        </div>
                    </div>
                    <button class="close-btn" @click="tutupModal" aria-label="Tutup">&times;</button>
                </div>

                <div class="modal-body">
                    <!-- Informasi perjalanan -->
                    <div class="form-section">
                        <h4 class="section-title">Informasi perjalanan</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" v-model="form.tanggal" />
                            </div>
                            <div class="form-group">
                                <label>Nama supir (terkunci)</label>
                                <input type="text" v-model="form.nama_sopir" readonly class="input-locked" />
                            </div>
                            <div class="form-group">
                                <label>Plat nomor (terkunci)</label>
                                <input type="text" v-model="form.nopol" readonly class="input-locked" />
                            </div>
                            <div class="form-group">
                                <label>Asal barang</label>
                                <input type="text" v-model="form.asal" placeholder="Contoh: Palembang" />
                            </div>
                            <div class="form-group span-2">
                                <label>Tujuan barang</label>
                                <input type="text" v-model="form.tujuan" placeholder="Contoh: Lampung" />
                            </div>
                        </div>
                    </div>

                    <!-- Muatan -->
                    <div class="form-section">
                        <h4 class="section-title">Muatan</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Jenis muatan</label>
                                <select v-model="form.muatan">
                                    <option value="Jagung">Jagung</option>
                                    <option value="Gula">Gula</option>
                                    <option value="Ngepok">Ngepok</option>
                                    <option value="Carteran">Carteran</option>
                                    <option value="Balenan">Balenan</option>
                                    <option value="Pupuk">Pupuk</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tonase (Kg)</label>
                                <input type="number" v-model="form.tonase" placeholder="0" />
                            </div>
                        </div>
                    </div>

                    <!-- Biaya -->
                    <div class="form-section">
                        <h4 class="section-title">Biaya</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Ongkos mobil</label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" v-model="ongkosDisplay" placeholder="0" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Uang jalan</label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" v-model="uangJalanDisplay" placeholder="0" />
                                </div>
                            </div>
                            <div class="form-group span-2">
                                <label>Sumber uang jalan</label>
                                <select v-model="form.sumber_uang_jalan">
                                    <option value="KEU BESAR">KEU BESAR</option>
                                    <option value="CV.Ageng Rejeki">CV.Ageng Rejeki</option>
                                </select>
                            </div>
                        </div>

                        <div class="result-card">
                            <div>
                                <span class="result-label">Pendapatan</span>
                                <span class="result-hint">Ongkos mobil dikurangi uang jalan, dihitung otomatis</span>
                            </div>
                            <div class="input-rp input-readonly-wrapper">
                                <span class="rp-text">Rp</span>
                                <input type="text" :value="pendapatanDisplay" readonly class="input-readonly" placeholder="0" />
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="form-section">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" v-model="form.keterangan" placeholder="Catatan opsional" />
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
    PENTING: cache ditaruh di <script> biasa (level modul), BUKAN di <script setup>.
    Kode di <script setup> dijalankan ulang setiap komponen dibuat, sehingga "memori global"
    sebelumnya ikut reset tiap pindah menu dan memicu tampilan "Memuat...".
    Di level modul, cache hidup selama aplikasi berjalan -> pindah halaman langsung tampil.
-->
<script>
let globalArmadas = null;
let globalHistory = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();

// Fungsi SINKRON untuk ambil plat dari URL
const getNopolFromRoute = () => {
    let nopol = route.params.nopol || route.query.plat || '';
    if (nopol === 'history') nopol = route.query.plat || '';
    return nopol ? decodeURIComponent(nopol).trim() : '';
};

// Fungsi SINKRON untuk ambil data tanpa delay Async
const getCachedArmada = (nopol) => {
    if (!globalArmadas) return { nama_armada: '', plat_nomor: nopol, nama_sopir: '' };
    return globalArmadas.find(a => a.plat_nomor.trim().toLowerCase() === nopol.toLowerCase()) || { nama_armada: 'Tidak Ditemukan', plat_nomor: nopol, nama_sopir: '-' };
};

const getCachedHistory = (nopol) => {
    if (!globalHistory) return [];
    return globalHistory.filter(h => h.nopol && h.nopol.trim().toLowerCase() === nopol.toLowerCase());
};

// --- INISIALISASI STATE (langsung dari cache, 0 kedipan) ---
const currentNopol = getNopolFromRoute();
const armadaSekarang = ref(getCachedArmada(currentNopol));
const dataHistory = ref(getCachedHistory(currentNopol));
const daftarArmada = ref(globalArmadas || []); // untuk pencarian
const siapTampil = ref(!!globalHistory); // supaya "data kosong" tidak muncul sebelum data pertama tiba

const showModal = ref(false);
const isEdit = ref(false);
const form = ref({
    id: null, tanggal: '', nama_sopir: '', nopol: '', asal: '', tonase: '', tujuan: '',
    muatan: 'Jagung', ongkos: 0, uang_jalan: 0, sumber_uang_jalan: 'KEU BESAR', pendapatan: 0, keterangan: ''
});

// TARIK DATA BACKGROUND
const fetchData = async (forceRefresh = false) => {
    const nopolParam = getNopolFromRoute();
    if (!nopolParam) return;

    // Cek database HANYA JIKA memori kosong atau dipaksa refresh
    if (!globalArmadas || !globalHistory || forceRefresh) {
        try {
            const [resArmada, resHistory] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/history-mobil')
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            daftarArmada.value = globalArmadas;

            // Update state setelah database ditarik
            armadaSekarang.value = getCachedArmada(nopolParam);
            dataHistory.value = getCachedHistory(nopolParam);
            siapTampil.value = true;
        } catch (error) {
            console.error("Gagal sinkron data:", error);
        }
    }
};

// DETEKSI KLIK DI SIDEBAR (seketika update state)
watch(() => [route.params.nopol, route.query.plat], () => {
    const newNopol = getNopolFromRoute();

    if (globalArmadas) {
        armadaSekarang.value = getCachedArmada(newNopol);
        dataHistory.value = getCachedHistory(newNopol);
    }

    fetchData(); // jalan di background
});

const handleArmadaUpdate = () => fetchData(true);

onMounted(() => {
    fetchData();
    window.addEventListener('armadaUpdated', handleArmadaUpdate);
});
onUnmounted(() => window.removeEventListener('armadaUpdated', handleArmadaUpdate));

// Hitung otomatis pendapatan
watch([() => form.value.ongkos, () => form.value.uang_jalan], ([ongkosBaru, ujBaru]) => {
    form.value.pendapatan = (ongkosBaru || 0) - (ujBaru || 0);
});

// Modal Handlers
const bukaModalTambah = () => {
    isEdit.value = false;
    const today = new Date().toISOString().split('T')[0];
    form.value = {
        id: null, tanggal: today, nama_sopir: armadaSekarang.value.nama_sopir, nopol: armadaSekarang.value.plat_nomor,
        asal: '', tonase: '', tujuan: '', muatan: 'Jagung', ongkos: 0, uang_jalan: 0, sumber_uang_jalan: 'KEU BESAR', pendapatan: 0, keterangan: ''
    };
    showModal.value = true;
};
const bukaModalEdit = (item) => { isEdit.value = true; form.value = { ...item }; showModal.value = true; };
const tutupModal = () => showModal.value = false;

const simpanData = async () => {
    if (!form.value.tanggal || !form.value.asal || !form.value.tujuan) { alert('Tanggal, Asal, dan Tujuan wajib diisi!'); return; }
    try {
        if (isEdit.value) await axios.put(`/api/history-mobil/${form.value.id}`, form.value);
        else await axios.post('/api/history-mobil', form.value);
        tutupModal();
        fetchData(true);
    } catch (error) { alert('Terjadi kesalahan saat menyimpan data.'); }
};

const hapusData = async (id) => {
    if (confirm('Yakin ingin menghapus history ini?')) {
        try { await axios.delete(`/api/history-mobil/${id}`); fetchData(true); }
        catch (error) { alert('Gagal menghapus data.'); }
    }
};

// Formatter & Computed Rupiah
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return '-'; const split = tgl.split('-'); return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
const formatNumber = (num) => (num == null || num === '') ? '' : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
const parseNumber = (str) => (!str) ? 0 : parseInt(str.toString().replace(/[^0-9]/g, ''), 10) || 0;

const ongkosDisplay = computed({ get: () => formatNumber(form.value.ongkos), set: (val) => { form.value.ongkos = parseNumber(val); } });
const uangJalanDisplay = computed({ get: () => formatNumber(form.value.uang_jalan), set: (val) => { form.value.uang_jalan = parseNumber(val); } });
const pendapatanDisplay = computed(() => formatNumber(form.value.pendapatan));

// Ringkasan angka (hanya tampilan, dihitung dari data yang sudah ada)
const ringkas = computed(() => {
    const list = dataHistory.value || [];
    const sum = (k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
    return { trip: list.length, ongkos: sum('ongkos'), uj: sum('uang_jalan'), pend: sum('pendapatan') };
});
// ===== Pencarian supir / plat =====
const searchQuery = ref('');
const searchOpen = ref(false);
const activeIndex = ref(0);
const searchRef = ref(null);
const searchInput = ref(null);

const normal = (v) => (v || '').toString().toLowerCase().replace(/\s+/g, '');

const hasilCari = computed(() => {
    const q = normal(searchQuery.value);
    if (!q) return [];
    return (daftarArmada.value || [])
        .filter(a => normal(a.nama_sopir).includes(q) || normal(a.plat_nomor).includes(q))
        .slice(0, 8);
});

// Pecah teks jadi bagian biasa & bagian yang cocok (untuk di-highlight tanpa v-html)
const pecah = (text) => {
    const t = (text || '').toString();
    const q = searchQuery.value.trim().toLowerCase();
    const i = q ? t.toLowerCase().indexOf(q) : -1;
    if (i < 0) return [{ t, hit: false }];
    return [
        { t: t.slice(0, i), hit: false },
        { t: t.slice(i, i + q.length), hit: true },
        { t: t.slice(i + q.length), hit: false }
    ].filter(p => p.t);
};

const tutupSearch = () => { searchOpen.value = false; };
const bersihkanSearch = () => { searchQuery.value = ''; activeIndex.value = 0; searchInput.value?.focus(); };

const geserPilihan = (arah) => {
    const n = hasilCari.value.length;
    if (!n) return;
    activeIndex.value = (activeIndex.value + arah + n) % n;
};
const pilihDenganEnter = () => {
    const a = hasilCari.value[activeIndex.value];
    if (a) pilihArmada(a);
};

// Pindah ke history armada yang dipilih (watch route yang sudah ada akan langsung update tampilan)
const pilihArmada = (a) => {
    const plat = (a.plat_nomor || '').trim();
    if (!plat) return;
    const lama = route.params.nopol;
    searchQuery.value = '';
    searchOpen.value = false;
    searchInput.value?.blur();

    if (lama && lama !== 'history') {
        if (route.name) router.push({ name: route.name, params: { ...route.params, nopol: plat }, query: route.query });
        else router.push({ path: route.path.replace(encodeURIComponent(lama), encodeURIComponent(plat)), query: route.query });
    } else {
        router.push({ path: route.path, query: { ...route.query, plat } });
    }
};

const klikLuarSearch = (e) => {
    if (searchRef.value && !searchRef.value.contains(e.target)) searchOpen.value = false;
};
const pintasanSearch = (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        searchInput.value?.focus();
    }
};
onMounted(() => {
    document.addEventListener('mousedown', klikLuarSearch);
    window.addEventListener('keydown', pintasanSearch);
});
onUnmounted(() => {
    document.removeEventListener('mousedown', klikLuarSearch);
    window.removeEventListener('keydown', pintasanSearch);
});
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

/* Ringkasan */
.stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px;
    padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;
    border-left: 4px solid var(--brand);
}
.stat-amber, .stat-green { border-left-color: var(--brand); }
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; color: var(--ink); }
.stat-green .stat-value { color: var(--brand-dark); }

/* Kartu utama */
.main-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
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

.history-table { width: 100%; min-width: 1800px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table thead th {
    background-color: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700;
    padding: 13px 20px; border-bottom: 1px solid var(--brand-line); white-space: nowrap;
}
.history-table td { padding: 14px 20px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; vertical-align: middle; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background-color: #f6f9ff; }
.history-table tbody tr:last-child td { border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }

.sticky-col { position: sticky; right: 0; box-shadow: -8px 0 8px -8px rgba(30, 58, 138, 0.18); }
.history-table thead th.sticky-col { background-color: var(--brand-soft); }
.history-table tbody tr:hover td.sticky-col { background-color: #f6f9ff; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.text-orange { color: var(--amber); }
.text-green { color: var(--green); }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 36px 20px !important; color: var(--muted); font-weight: 500; }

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

/* Kartu hasil pendapatan */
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

/* ===== Pencarian ===== */
.search-box { position: relative; width: 380px; max-width: 100%; }
.search-field {
    display: flex; align-items: center; gap: 10px; background: #fff;
    border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 12px; height: 44px;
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
.search-kbd {
    font-family: inherit; font-size: 0.7rem; font-weight: 600; color: var(--muted);
    background: var(--brand-soft); border: 1px solid var(--brand-line); border-radius: 6px; padding: 2px 7px; white-space: nowrap;
}
.search-clear {
    border: none; background: var(--brand-soft); color: var(--brand-dark); width: 22px; height: 22px; border-radius: 50%;
    cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center;
}
.search-clear:hover { background: #dbeafe; }
.search-clear:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

.search-results {
    position: absolute; top: calc(100% + 8px); left: 0; right: 0; z-index: 50;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 6px;
    box-shadow: 0 18px 40px -12px rgba(30, 58, 138, 0.3);
    max-height: 340px; overflow-y: auto;
}
.search-item {
    width: 100%; display: flex; align-items: center; gap: 12px; text-align: left;
    background: transparent; border: none; border-radius: 9px; padding: 9px 10px; cursor: pointer; font-family: inherit;
}
.search-item.active { background: var(--brand-soft); }
.search-avatar {
    width: 34px; height: 34px; border-radius: 50%; background: var(--brand); color: #fff; font-weight: 700; font-size: 0.85rem;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.search-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1px; }
.search-name { font-weight: 700; font-size: 0.88rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.search-meta { font-size: 0.78rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.search-item mark, .search-results mark { background: #dbeafe; color: var(--brand-deep); border-radius: 3px; padding: 0 1px; }
.search-empty { padding: 18px 12px; text-align: center; font-size: 0.85rem; color: var(--muted); }

/* Responsif */
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .stats-grid { grid-template-columns: 1fr; }
    .search-box { width: 100%; }
    .search-kbd { display: none; }
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .modal-header, .modal-body, .modal-actions { padding-left: 18px; padding-right: 18px; }
    .input-readonly-wrapper { min-width: 0; width: 100%; }
}
@media (prefers-reduced-motion: reduce) {
    .modal-content { animation: none; }
}
</style>