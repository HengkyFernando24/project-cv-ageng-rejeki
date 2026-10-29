<template>
    <div class="gaji-kuli-page">
        <!-- Header Section -->
        <div class="page-header">
            <div>
                <h2 class="page-title">Manajemen Gaji Kuli</h2>
                <p class="page-subtitle">Daftar rincian pekerjaan dan perhitungan upah kuli.</p>
            </div>
            <button @click="openModal()" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Data
            </button>
        </div>

        <!-- Modal Form Tambah / Edit Data -->
        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="modal-content">
                <h3 class="modal-title">{{ isEditing ? 'Edit Pekerjaan Kuli' : 'Tambah Pekerjaan Kuli' }}</h3>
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
                        <td class="font-semibold text-dark">{{ item.nama_kuli }}</td>
                        <td class="text-muted">{{ formatTanggal(item.tanggal) }}</td>
                        <td class="text-muted">{{ item.keterangan }}</td>
                        <td class="text-right">{{ formatRupiah(item.tonase) }} Kg</td>
                        <td class="text-right">Rp {{ formatRupiah(item.tarif) }}</td>
                        <td class="text-right text-primary">Rp {{ formatRupiah(item.total) }}</td>
                        <td class="text-right" :class="Number(item.bon) > 0 ? 'text-danger' : 'text-muted'">
                            {{ Number(item.bon) > 0 ? '- Rp ' + formatRupiah(item.bon) : '-' }}
                        </td>
                        <td class="text-right font-bold text-dark">Rp {{ formatRupiah(gajiBersih(item)) }}</td>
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
            </table>

            <!-- Loading & Empty State -->
            <div v-if="isLoadingData" class="empty-state">Memuat data...</div>
            <div v-else-if="dataKuli.length === 0" class="empty-state">
                Belum ada data pekerjaan kuli.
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
    --text-dark: #1e293b;
    --text-muted: #64748b;
    --bg-surface: #ffffff;
    --border-color: #e2e8f0;
    --bg-hover: #f8fafc;

    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    display: flex;
    flex-direction: column;
    gap: 20px;
    -webkit-font-smoothing: antialiased;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin: 0 0 4px 0;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: var(--primary);
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover:not(:disabled) {
    background-color: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn-secondary {
    background-color: #f1f5f9;
    color: #475569;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-secondary:hover {
    background-color: #e2e8f0;
}

/* MODAL */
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
    z-index: 50;
    backdrop-filter: blur(4px);
}

.modal-content {
    background: var(--bg-surface);
    padding: 24px;
    border-radius: 16px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: var(--text-dark);
}

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-dark);
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
}

.form-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
}

/* TABLE */
.table-container {
    background: var(--bg-surface);
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    overflow-x: auto;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.modern-table thead {
    background-color: var(--bg-hover);
    border-bottom: 1px solid var(--border-color);
}

.modern-table th {
    padding: 14px 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-muted);
}

.modern-table td {
    padding: 16px 20px;
    font-size: 0.9rem;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-dark);
}

.modern-table tbody tr:hover td {
    background-color: var(--bg-hover);
}

.text-right { text-align: right; }
.text-center { text-align: center; }
.font-semibold { font-weight: 600; }
.font-bold { font-weight: 700; }
.text-dark { color: var(--text-dark); }
.text-muted { color: var(--text-muted); }
.text-primary { color: var(--primary); }

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 6px;
}

.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: transparent;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.2s;
}

.btn-icon:hover {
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

.text-danger { color: #ef4444; }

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

.empty-state {
    padding: 40px;
    text-align: center;
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>