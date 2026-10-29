<template>
    <div class="gaji-kuli-page">
        <!-- Header Section -->
        <div class="page-header">
            <div class="header-left">
                <span class="header-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </span>
                <div>
                    <h2 class="page-title">Manajemen Gaji Kuli</h2>
                    <p class="page-subtitle">Daftar rincian pekerjaan dan perhitungan upah kuli.</p>
                </div>
            </div>
            <button @click="openModal()" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Data
            </button>
        </div>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div class="stat-card sc-kerja">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </span>
                    <span class="stat-label">Total Pekerjaan</span>
                </div>
                <strong class="stat-value">{{ dataKuli.length }} Pekerjaan</strong>
                <span class="stat-sub">Dari {{ new Set(dataKuli.map(i => i.nama_kuli)).size }} kuli</span>
            </div>

            <div class="stat-card sc-tonase">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>
                    </span>
                    <span class="stat-label">Total Tonase</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.tonase) || 0), 0)) }} Kg</strong>
                <span class="stat-sub">{{ (dataKuli.reduce((a, i) => a + (Number(i.tonase) || 0), 0) / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) }} ton</span>
            </div>

            <div class="stat-card sc-upah">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                    </span>
                    <span class="stat-label">Total Upah</span>
                </div>
                <strong class="stat-value">Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.total) || 0), 0)) }}</strong>
                <span class="stat-sub">Sebelum dipotong bon</span>
            </div>

            <div class="stat-card sc-bon">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg>
                    </span>
                    <span class="stat-label">Total Bon</span>
                </div>
                <strong class="stat-value">Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.bon) || 0), 0)) }}</strong>
                <span class="stat-sub">{{ dataKuli.filter(i => Number(i.bon) > 0).length }} pekerjaan memiliki bon</span>
            </div>

            <div class="stat-card sc-bersih">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"></path><path d="M15 7h6v6"></path></svg>
                    </span>
                    <span class="stat-label">Total Gaji Bersih</span>
                </div>
                <strong class="stat-value">Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + gajiBersih(i), 0)) }}</strong>
                <span class="stat-sub">Setelah dikurangi bon</span>
            </div>
        </section>

        <!-- Modal Form Tambah / Edit Data -->
        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="modal-content">
                <div class="modal-head">
                    <h3 class="modal-title">{{ isEditing ? 'Edit Pekerjaan Kuli' : 'Tambah Pekerjaan Kuli' }}</h3>
                    <button type="button" class="modal-close" @click="closeModal" aria-label="Tutup">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                <form @submit.prevent="submitData">
                    <div class="form-group">
                        <label>Nama Kuli</label>
                        <input v-model="form.nama_kuli" type="text" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input v-model="form.tanggal" type="date" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Keterangan Pekerjaan</label>
                        <input v-model="form.keterangan" type="text" required class="form-input">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tonase (Kg)</label>
                            <input v-model="form.tonase" type="number" step="0.01" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label>Tarif / Kg (Rp)</label>
                            <input :value="formatInputRupiah(form.tarif)" @input="onInputRupiah($event, 'tarif')" type="text" inputmode="numeric" required placeholder="Contoh: Rp 50" class="form-input">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Bon (Rp) <span class="label-opsional">opsional</span></label>
                        <input :value="formatInputRupiah(form.bon)" @input="onInputRupiah($event, 'bon')" type="text" inputmode="numeric" placeholder="Contoh: Rp 50.000" class="form-input">
                        <small class="form-hint">Kosongkan jika tidak ada bon.</small>
                    </div>

                    <!-- Perkiraan hitungan (hanya tampilan) -->
                    <div class="preview-box">
                        <div class="preview-row">
                            <span>Perkiraan total upah</span>
                            <strong class="text-primary">Rp {{ formatRupiah((Number(form.tonase) || 0) * (Number(form.tarif) || 0)) }}</strong>
                        </div>
                        <div class="preview-row preview-total">
                            <span>Perkiraan gaji bersih</span>
                            <strong>Rp {{ formatRupiah((Number(form.tonase) || 0) * (Number(form.tarif) || 0) - (Number(form.bon) || 0)) }}</strong>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" @click="closeModal" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary" :disabled="isLoading">
                            {{ isLoading ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Simpan Data') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <div class="table-title">
                <span>Daftar Pekerjaan Kuli</span>
                <span class="title-count">{{ dataKuli.length }} data</span>
            </div>

            <div class="table-scroll">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kuli</th>
                            <th>Tanggal</th>
                            <th>Keterangan Pekerjaan</th>
                            <th class="text-right">Tonase (Kg)</th>
                            <th class="text-right">Tarif / Kg</th>
                            <th class="text-right">Total Upah</th>
                            <th class="text-right">Bon</th>
                            <th class="text-right">Gaji Bersih</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in dataKuli" :key="item.id">
                            <td class="text-muted">{{ index + 1 }}</td>
                            <td>
                                <div class="kuli-cell">
                                    <span class="avatar">{{ (item.nama_kuli || '?').charAt(0).toUpperCase() }}</span>
                                    <span class="font-semibold text-dark">{{ item.nama_kuli }}</span>
                                </div>
                            </td>
                            <td><span class="date-chip">{{ formatTanggal(item.tanggal).split('-').reverse().join('/') }}</span></td>
                            <td class="text-muted">{{ item.keterangan }}</td>
                            <td class="text-right"><span class="text-sky">{{ formatRupiah(item.tonase) }} Kg</span></td>
                            <td class="text-right text-muted">Rp {{ formatRupiah(item.tarif) }}</td>
                            <td class="text-right font-semibold text-primary">Rp {{ formatRupiah(item.total) }}</td>
                            <td class="text-right" :class="Number(item.bon) > 0 ? 'text-danger font-semibold' : 'text-muted'">
                                {{ Number(item.bon) > 0 ? '- Rp ' + formatRupiah(item.bon) : '-' }}
                            </td>
                            <td class="text-right">
                                <span class="net-chip" :class="gajiBersih(item) < 0 ? 'net-neg' : 'net-pos'">Rp {{ formatRupiah(gajiBersih(item)) }}</span>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <!-- Edit -->
                                    <button @click="openModal(item)" class="btn-icon btn-edit" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <!-- Hapus -->
                                    <button @click="deleteData(item.id)" class="btn-icon btn-danger" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot v-if="dataKuli.length">
                        <tr>
                            <td colspan="4" class="tfoot-label">Total</td>
                            <td class="text-right">{{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.tonase) || 0), 0)) }} Kg</td>
                            <td></td>
                            <td class="text-right text-primary">Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.total) || 0), 0)) }}</td>
                            <td class="text-right text-danger">- Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + (Number(i.bon) || 0), 0)) }}</td>
                            <td class="text-right text-green">Rp {{ formatRupiah(dataKuli.reduce((a, i) => a + gajiBersih(i), 0)) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Loading & Empty State -->
            <div v-if="isLoadingData" class="empty-state">
                <svg class="empty-ico spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"></path><path d="M21 4v5h-5"></path></svg>
                <p>Memuat data...</p>
            </div>
            <div v-else-if="dataKuli.length === 0" class="empty-state">
                <svg class="empty-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <p class="empty-title">Belum ada data pekerjaan kuli.</p>
                <p class="empty-hint">Klik tombol "Tambah Data" untuk mencatat pekerjaan pertama.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// State Variables
const dataKuli = ref([]);
const showModal = ref(false);
const isLoading = ref(false);
const isLoadingData = ref(false);
const isEditing = ref(false);
const editId = ref(null);

const emptyForm = () => ({
    nama_kuli: '',
    tanggal: '',
    keterangan: '',
    tonase: '',
    tarif: '',
    bon: ''
});

const form = ref(emptyForm());

// Mengambil data dari API (data bertingkat diratakan jadi array)
const fetchData = async () => {
    isLoadingData.value = true;
    try {
        const response = await axios.get('/api/gaji-kuli');
        const grouped = response.data.data;

        const flat = [];
        Object.values(grouped).forEach((perKuli) => {
            Object.values(perKuli).forEach((kuli) => {
                flat.push(...Object.values(kuli.daftar_pekerjaan));
            });
        });

        dataKuli.value = flat;
    } catch (error) {
        console.error("Gagal mengambil data:", error);
        alert("Gagal memuat data kuli.");
    } finally {
        isLoadingData.value = false;
    }
};

// Simpan: POST jika tambah, PUT jika edit
const submitData = async () => {
    isLoading.value = true;
    try {
        if (isEditing.value) {
            await axios.put(`/api/gaji-kuli/${editId.value}`, form.value);
        } else {
            await axios.post('/api/gaji-kuli', form.value);
        }
        closeModal();
        fetchData();
    } catch (error) {
        console.error("Gagal menyimpan data:", error);
        const pesan = error.response?.data?.message || "Gagal menyimpan data.";
        alert(pesan);
    } finally {
        isLoading.value = false;
    }
};

// Menghapus data via API
const deleteData = async (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        try {
            await axios.delete(`/api/gaji-kuli/${id}`);
            fetchData();
        } catch (error) {
            console.error("Gagal menghapus data:", error);
            alert("Gagal menghapus data.");
        }
    }
};

// Modal Controls: openModal() = tambah, openModal(item) = edit
const openModal = (item = null) => {
    if (item) {
        isEditing.value = true;
        editId.value = item.id;
        form.value = {
            nama_kuli: item.nama_kuli,
            tanggal: formatTanggal(item.tanggal),
            keterangan: item.keterangan,
            tonase: item.tonase,
            tarif: Number(item.tarif),
            bon: Number(item.bon) > 0 ? Number(item.bon) : ''
        };
    } else {
        isEditing.value = false;
        editId.value = null;
        form.value = emptyForm();
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    isEditing.value = false;
    editId.value = null;
    form.value = emptyForm();
};

// Ambil 10 karakter pertama (YYYY-MM-DD), aman jika API mengirim format ISO
const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');

// Fungsi format angka ke Rupiah
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID').format(angka);
};

// Input uang: ketik angka saja, otomatis tampil "Rp 50.000" (tanpa desimal)
const formatInputRupiah = (nilai) => {
    if (nilai === '' || nilai === null || nilai === undefined) return '';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(nilai));
};

const onInputRupiah = (event, field) => {
    const digits = event.target.value.replace(/\D/g, '');
    form.value[field] = digits === '' ? '' : Number(digits);
    event.target.value = formatInputRupiah(form.value[field]);
};

// Gaji bersih = upah - bon (bon kosong dianggap 0)
const gajiBersih = (item) => (Number(item.total) || 0) - (Number(item.bon) || 0);

onMounted(() => {
    fetchData();
});
</script>

<style scoped>
.gaji-kuli-page {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --brand-deep: #1e3a8a;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --bg-surface: #ffffff;
    --border-color: #e2e8f0;
    --bg-hover: #f5f9ff;
    --line-blue: #d6e4f7;

    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    display: flex;
    flex-direction: column;
    gap: 20px;
    -webkit-font-smoothing: antialiased;
}

/* ===== Header ===== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-ico {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin: 0 0 2px 0;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

/* ===== Tombol ===== */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn-secondary {
    background-color: #f1f5f9;
    color: #475569;
    padding: 10px 18px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.btn-secondary:hover {
    background-color: #e2e8f0;
}

/* ===== Kartu ringkasan ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.stat-card {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    padding: 18px 20px;
    border-radius: 16px;
    color: #fff;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.sc-kerja  { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
.sc-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
.sc-upah   { background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3), 0 4px 6px -4px rgba(59, 130, 246, 0.3); }
.sc-bon    { background: linear-gradient(135deg, #b91c1c, #f87171); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3), 0 4px 6px -4px rgba(239, 68, 68, 0.3); }
.sc-bersih { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }

.stat-head {
    display: flex;
    align-items: center;
    gap: 10px;
}

.stat-ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
}

.stat-ico svg {
    width: 20px;
    height: 20px;
}

.stat-label {
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.stat-sub {
    font-size: 0.76rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.88);
}

/* ===== Modal ===== */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    box-sizing: border-box;
    z-index: 50;
    backdrop-filter: blur(4px);
}

.modal-content {
    background: var(--bg-surface);
    padding: 24px;
    border-radius: 18px;
    width: 100%;
    max-width: 520px;
    max-height: 92vh;
    overflow-y: auto;
    border-top: 5px solid #2563eb;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);
}

.modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 800;
    margin: 0;
    color: var(--brand-deep);
    letter-spacing: -0.01em;
}

.modal-close {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    border: 1px solid var(--border-color);
    background: #fff;
    color: var(--text-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.2s, color 0.2s;
}

.modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
    border-color: #fca5a5;
}

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #1e3a8a;
}

.form-input {
    width: 100%;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.9rem;
    font-family: inherit;
    color: var(--text-dark);
    background: #fff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-input:hover {
    border-color: #93c5fd;
}

.form-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 0.78rem;
    color: var(--text-muted);
}

.label-opsional {
    font-weight: 500;
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-left: 4px;
}

.preview-box {
    margin-top: 4px;
    padding: 12px 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, #eef5ff, #dbeafe);
    border: 1px solid #bfdbfe;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.preview-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #475569;
}

.preview-row strong {
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.preview-total {
    padding-top: 6px;
    border-top: 1px dashed #93c5fd;
    color: var(--brand-deep);
}

.preview-total strong {
    font-size: 1.05rem;
    color: #15803d;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
}

/* ===== Tabel ===== */
.table-container {
    background: var(--bg-surface);
    border-radius: 16px;
    border: 1px solid #93c5fd;
    box-shadow: 0 14px 34px -22px rgba(37, 99, 235, 0.55);
    overflow: hidden;
}

.table-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 20px;
    font-size: 0.9rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
}

.title-count {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.22);
}

.table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table-scroll::-webkit-scrollbar { height: 10px; }
.table-scroll::-webkit-scrollbar-track { background: #e8f0ff; }
.table-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }
.table-scroll::-webkit-scrollbar-thumb:hover { background: #60a5fa; }

.modern-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.modern-table thead {
    background: linear-gradient(180deg, #eaf2ff, #d6e6ff);
}

.modern-table th {
    padding: 14px 20px;
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--brand-deep);
    border-bottom: 2px solid #60a5fa;
}

.modern-table td {
    padding: 14px 20px;
    font-size: 0.9rem;
    border-bottom: 1px solid #e3ecf8;
    color: var(--text-dark);
    vertical-align: middle;
}

.modern-table tbody tr:nth-child(even) td {
    background-color: #f7faff;
}

.modern-table tbody tr:hover td {
    background-color: #e8f1ff;
}

.modern-table tbody tr:last-child td {
    border-bottom: none;
}

.modern-table tfoot td {
    padding: 14px 20px;
    font-size: 0.9rem;
    font-weight: 800;
    background: linear-gradient(180deg, #e3eeff, #cfe0ff);
    border-top: 2px solid #60a5fa;
    color: var(--brand-deep);
}

.tfoot-label {
    text-align: right;
}

.kuli-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    font-weight: 800;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.date-chip {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #1e3a8a;
    background: #dbeafe;
    border: 1px solid #bfdbfe;
}

.net-chip {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.86rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.net-pos {
    color: #15803d;
    background: #dcfce7;
    border: 1px solid #86efac;
}

.net-neg {
    color: #b91c1c;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

.text-right { text-align: right; font-variant-numeric: tabular-nums; }
.text-center { text-align: center; }
.font-semibold { font-weight: 600; }
.font-bold { font-weight: 700; }
.text-dark { color: var(--text-dark); }
.text-muted { color: var(--text-muted); }
.text-primary { color: #1d4ed8; }
.text-sky { color: #0369a1; font-weight: 600; }
.text-danger { color: #dc2626; }
.text-green { color: #15803d; }

/* ===== Tombol aksi ===== */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 6px;
}

.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    border: 1px solid var(--border-color);
    background: #fff;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.2s;
}

.btn-icon:hover {
    transform: translateY(-2px);
    background-color: #e2e8f0;
    color: var(--text-dark);
}

.btn-icon.btn-edit:hover {
    background-color: #dbeafe;
    color: var(--primary);
    border-color: #93c5fd;
}

.btn-icon.btn-danger:hover {
    background-color: #fee2e2;
    color: #ef4444;
    border-color: #fca5a5;
}

/* ===== Kosong / memuat ===== */
.empty-state {
    padding: 44px 24px;
    text-align: center;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.empty-state p {
    margin: 0;
}

.empty-ico {
    width: 56px;
    height: 56px;
    margin: 0 auto 12px;
    padding: 12px;
    box-sizing: border-box;
    border-radius: 16px;
    display: block;
    color: #2563eb;
    background: #dbeafe;
}

.empty-title {
    font-weight: 700;
    color: var(--text-dark);
}

.empty-hint {
    margin-top: 4px !important;
    font-size: 0.82rem;
}

.spin {
    animation: putar 0.9s linear infinite;
}

@keyframes putar {
    to { transform: rotate(360deg); }
}

@media (max-width: 600px) {
    .form-row { grid-template-columns: 1fr; gap: 0; }
}

@media (prefers-reduced-motion: reduce) {
    .stat-card, .btn-primary, .btn-icon { transition: none; }
    .stat-card:hover, .btn-icon:hover, .btn-primary:hover:not(:disabled) { transform: none; }
    .spin { animation: none; }
}
</style>