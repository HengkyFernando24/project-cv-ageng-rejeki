<template>
    <div class="uang-makan-page">
        <!-- Header Section -->
        <div class="page-header">
            <div class="header-left">
                <span class="header-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"></path></svg>
                </span>
                <div>
                    <h2 class="page-title">Uang Makan Kuli</h2>
                    <p class="page-subtitle">Kelola pencatatan catering dan uang makan harian pekerja.</p>
                </div>
            </div>
            <div class="header-actions">
                <!-- TAMBAHAN: satu tombol invoice untuk rekap seluruh uang makan -->
                <button @click="openInvoice" class="btn-invoice" :disabled="!uangMakans.length">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="14" y2="17"></line></svg>
                    Invoice
                </button>
                <button @click="isEditing = false; openModal()" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Data
            </button>
            </div>
        </div>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div class="stat-card sc-data">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </span>
                    <span class="stat-label">Total Pencatatan</span>
                </div>
                <strong class="stat-value">{{ uangMakans.length }} Data</strong>
                <span class="stat-sub">Seluruh Catatan Uang Makan</span>
            </div>

            <div class="stat-card sc-total">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                    </span>
                    <span class="stat-label">Total Uang Makan</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(uangMakans.reduce((a, i) => a + (Number(i.nominal) || 0), 0)) }}</strong>
                <span class="stat-sub">Akumulasi Seluruh Nominal</span>
            </div>

            <div class="stat-card sc-rata">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"></path><path d="M15 7h6v6"></path></svg>
                    </span>
                    <span class="stat-label">Rata-rata Nominal</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(uangMakans.length ? uangMakans.reduce((a, i) => a + (Number(i.nominal) || 0), 0) / uangMakans.length : 0) }}</strong>
                <span class="stat-sub">Per Satu Pencatatan</span>
            </div>

            <div class="stat-card sc-kuli">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </span>
                    <span class="stat-label">Jumlah Pekerja</span>
                </div>
                <strong class="stat-value">{{ new Set(uangMakans.map(i => String(i.nama_kuli || '').trim().toLowerCase())).size }} Orang</strong>
                <span class="stat-sub">Pekerja Berbeda</span>
            </div>
        </section>

        <!-- Table Card -->
        <div class="table-container">
            <div class="table-title">
                <span>Daftar Uang Makan</span>
                <span class="title-count">{{ uangMakans.length }} Data</span>
            </div>

            <div class="table-scroll">
                <table class="um-table">
                    <thead>
                        <tr>
                            <th scope="col" class="col-no">No</th>
                            <th scope="col">Pekerja</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col" class="text-right">Nominal</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="isLoading">
                            <td colspan="6" class="state-cell">Memuat data...</td>
                        </tr>
                        <tr v-else-if="uangMakans.length === 0">
                            <td colspan="6" class="state-cell">
                                <svg class="empty-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"></path></svg>
                                <p class="empty-title">Belum Ada Data Uang Makan.</p>
                                <p class="empty-hint">Klik tombol "Tambah Uang Makan" untuk mencatat yang pertama.</p>
                            </td>
                        </tr>
                        <template v-else>
                            <tr v-for="(item, index) in uangMakans" :key="item.id" class="data-row">
                                <td class="col-no text-muted">{{ index + 1 }}</td>
                                <td>
                                    <div class="kuli-cell">
                                        <span class="avatar">{{ (item.nama_kuli || '?').charAt(0).toUpperCase() }}</span>
                                        <span class="kuli-name">{{ item.nama_kuli }}</span>
                                    </div>
                                </td>
                                <td><span class="date-chip">{{ formatDate(item.tanggal) }}</span></td>
                                <td class="text-right"><span class="nominal-chip">{{ formatRupiah(item.nominal) }}</span></td>
                                <td class="cell-ket text-muted" :title="item.keterangan">{{ item.keterangan || '-' }}</td>
                                <td class="text-right">
                                    <div class="action-buttons">
                                                                                <button @click="openEditModal(item)" class="btn-act btn-edit" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            Edit
                                        </button>
                                        <button @click="deleteData(item.id)" class="btn-act btn-del" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot v-if="!isLoading && uangMakans.length">
                        <tr>
                            <td colspan="3" class="tfoot-label">Total</td>
                            <td class="text-right text-green">{{ formatRupiah(uangMakans.reduce((a, i) => a + (Number(i.nominal) || 0), 0)) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Teleport memindahkan pop-up ke <body> supaya menutupi seluruh layar -->
        <Teleport to="body">
            <!-- Modal Tambah / Edit Data -->
            <div v-if="isModalOpen" class="modal-pop fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4">
                <div class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-6">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-xl font-bold text-slate-800">{{ isEditing ? 'Edit Uang Makan' : 'Tambah Uang Makan' }}</h3>
                        <button @click="closeModal" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="isEditing ? submitEdit() : submitForm()" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pekerja / Kuli <span class="text-red-500 ml-0.5" title="Wajib diisi">*</span></label>
                            <input type="text" v-model="form.nama_kuli" required placeholder="Masukkan nama kuli..." class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                            <input type="date" v-model="form.tanggal" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp) <span class="text-red-500 ml-0.5" title="Wajib diisi">*</span></label>
                            <div class="nominal-group">
                                <span class="nominal-prefix">Rp</span>
                                <input type="text" inputmode="numeric" :value="formatInputNominal(form.nominal)" @input="onInputNominal" required placeholder="Contoh: 15.000" />
                            </div>
                            <p class="nominal-hint">Isi angka saja, titik pemisah ribuan ditambahkan otomatis.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                            <textarea v-model="form.keterangan" rows="2" placeholder="Catatan tambahan..." class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
                        </div>

                        <p class="text-xs text-slate-400"><span class="text-red-500">*</span> Wajib diisi</p>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                                Batal
                            </button>
                            <button type="submit" :disabled="isSubmitting" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50">
                                {{ isSubmitting ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Simpan Data') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TAMBAHAN: Modal Invoice Rekap Uang Makan (seluruh pekerja) -->
            <div v-if="isInvoiceOpen" class="inv-overlay">
                <div class="inv-box">
                    <!-- Filter periode: tidak ikut tercetak -->
                    <div class="inv-toolbar no-print">
                        <label>Periode</label>
                        <input type="date" v-model="invoice.dari" />
                        <span>s/d</span>
                        <input type="date" v-model="invoice.sampai" />
                        <button @click="setSemuaPeriode" class="inv-btn-soft">Semua data</button>
                        <span class="inv-spacer"></span>
                        <button @click="printInvoice" class="inv-btn-print">Cetak / Simpan PDF</button>
                        <button @click="isInvoiceOpen = false" class="inv-btn-close">Tutup</button>
                    </div>

                    <!-- Isi invoice -->
                    <div class="inv-paper">
                        <div class="inv-head">
                            <div>
                                <h2>CV AGENG REJEKI</h2>
                                <p>Invoice Rekap Uang Makan Pekerja</p>
                            </div>
                            <div class="inv-meta">
                                <p><b>No Invoice:</b> {{ noInvoice }}</p>
                                <p><b>Tanggal Cetak:</b> {{ formatDate(new Date()) }}</p>
                            </div>
                        </div>

                        <div class="inv-info">
                            <p><b>Periode</b> : {{ formatDate(invoice.dari) }} - {{ formatDate(invoice.sampai) }}</p>
                            <p><b>Jumlah Pekerja</b> : {{ rekapPekerja.length }} orang</p>
                            <p><b>Jumlah Pencatatan</b> : {{ invoiceItems.length }} data</p>
                        </div>

                        <!-- Ringkasan per pekerja -->
                        <h4 class="inv-sub">Ringkasan per Pekerja</h4>
                        <table class="inv-table">
                            <thead>
                                <tr><th style="width:44px">No</th><th>Nama Pekerja</th><th class="c">Jumlah Hari</th><th class="r">Subtotal</th></tr>
                            </thead>
                            <tbody>
                                <tr v-if="!rekapPekerja.length">
                                    <td colspan="4" style="text-align:center">Tidak ada data pada periode ini.</td>
                                </tr>
                                <tr v-for="(r, i) in rekapPekerja" :key="r.nama">
                                    <td>{{ i + 1 }}</td>
                                    <td>{{ r.nama }}</td>
                                    <td class="c">{{ r.hari }}</td>
                                    <td class="r">{{ formatRupiah(r.total) }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Rincian seluruh catatan -->
                        <h4 class="inv-sub">Rincian Pencatatan</h4>
                        <table class="inv-table">
                            <thead>
                                <tr><th style="width:44px">No</th><th>Tanggal</th><th>Pekerja</th><th>Keterangan</th><th class="r">Nominal</th></tr>
                            </thead>
                            <tbody>
                                <tr v-if="!invoiceItems.length">
                                    <td colspan="5" style="text-align:center">Tidak ada data pada periode ini.</td>
                                </tr>
                                <tr v-for="(r, i) in invoiceItems" :key="r.id">
                                    <td>{{ i + 1 }}</td>
                                    <td>{{ formatDate(r.tanggal) }}</td>
                                    <td>{{ r.nama_kuli }}</td>
                                    <td>{{ r.keterangan || '-' }}</td>
                                    <td class="r">{{ formatRupiah(r.nominal) }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="r"><b>Total Keseluruhan</b></td>
                                    <td class="r"><b>{{ formatRupiah(invoiceTotal) }}</b></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="inv-sign">
                            <div><p>Dibuat oleh,</p><div class="line"></div><p>(............................)</p></div>
                            <div><p>Disetujui,<br>Bagian Keuangan</p><div class="line"></div><p>(............................)</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

// Konfigurasi axios global Anda mungkin sudah ada (misal menggunakan instance khusus),
// Jika iya, ganti 'axios' dengan instance Anda (contoh: import api from '@/plugins/axios')

const uangMakans = ref([]);
const kulis = ref([]); // Untuk dropdown pilihan pekerja
const isLoading = ref(true);
const isModalOpen = ref(false);
const isSubmitting = ref(false);

// State mode edit
const isEditing = ref(false);
const editId = ref(null);

const form = ref({
    nama_kuli: '',
    tanggal: new Date().toISOString().split('T')[0],
    nominal: '',
    keterangan: ''
});

// ===== TAMBAHAN: Invoice Rekap (seluruh pekerja) =====
const isInvoiceOpen = ref(false);
const invoice = ref({ dari: '', sampai: '' });

const tglKey = (i) => String(i.tanggal).substring(0, 10);

// Semua catatan dalam periode, urut tanggal lalu nama
const invoiceItems = computed(() =>
    uangMakans.value
        .filter(i => tglKey(i) >= invoice.value.dari && tglKey(i) <= invoice.value.sampai)
        .sort((a, b) => tglKey(a).localeCompare(tglKey(b)) || String(a.nama_kuli).localeCompare(String(b.nama_kuli)))
);

const invoiceTotal = computed(() => invoiceItems.value.reduce((a, i) => a + (Number(i.nominal) || 0), 0));

// Ringkasan per pekerja (nama dianggap sama tanpa memandang huruf besar/kecil)
const rekapPekerja = computed(() => {
    const map = new Map();
    for (const i of invoiceItems.value) {
        const nama = String(i.nama_kuli || '').trim();
        const key = nama.toLowerCase();
        if (!map.has(key)) map.set(key, { nama, hari: 0, total: 0 });
        const r = map.get(key);
        r.hari += 1;
        r.total += Number(i.nominal) || 0;
    }
    return [...map.values()].sort((a, b) => a.nama.localeCompare(b.nama));
});

const noInvoice = computed(() => {
    const d = invoice.value.sampai.replaceAll('-', '');
    return `INV/UM/${d}`;
});

// Buka invoice: periode default = satu bulan dari data terbaru
const openInvoice = () => {
    const terbaru = uangMakans.value.map(tglKey).sort().pop() || new Date().toISOString().substring(0, 10);
    const [y, m] = terbaru.split('-').map(Number);
    const akhir = new Date(y, m, 0).getDate();
    const bln = String(m).padStart(2, '0');
    invoice.value = { dari: `${y}-${bln}-01`, sampai: `${y}-${bln}-${akhir}` };
    isInvoiceOpen.value = true;
};

// Tombol "Semua data": periode dari tanggal paling awal sampai paling akhir
const setSemuaPeriode = () => {
    const tgl = uangMakans.value.map(tglKey).sort();
    if (!tgl.length) return;
    invoice.value = { dari: tgl[0], sampai: tgl[tgl.length - 1] };
};

const printInvoice = () => window.print();

// Mengambil data uang makan dari backend
const fetchUangMakan = async () => {
    try {
        isLoading.value = true;
        const response = await axios.get('/api/kuli/uang-makan');

        uangMakans.value = [...response.data].sort((a, b) =>
            String(a.tanggal).substring(0, 10).localeCompare(
                String(b.tanggal).substring(0, 10)
            )
        );

    } catch (error) {
        console.error('Error fetching data:', error);
        alert('Gagal mengambil data uang makan');
    } finally {
        isLoading.value = false;
    }
};

// Mengambil data pekerja (Kuli) untuk form dropdown
const fetchKulis = async () => {
    try {
        // SESUAIKAN ENDPOINT INI dengan endpoint Anda yang mengembalikan list kuli
        const response = await axios.get('/api/gaji-kuli');
        kulis.value = response.data;
    } catch (error) {
        console.error('Error fetching kuli data:', error);
    }
};

// Fungsi menyimpan data (Create)
const submitForm = async () => {
    try {
        isSubmitting.value = true;
        await axios.post('/api/kuli/uang-makan', form.value);

        alert('Data berhasil disimpan');
        closeModal();
        fetchUangMakan(); // Refresh tabel
    } catch (error) {
        console.error('Error saving data:', error);
        alert(error.response?.data?.message || 'Gagal menyimpan data');
    } finally {
        isSubmitting.value = false;
    }
};

// Fungsi menghapus data (Delete)
const deleteData = async (id) => {
    if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) return;

    try {
        await axios.delete(`/api/kuli/uang-makan/${id}`);
        fetchUangMakan(); // Refresh tabel
    } catch (error) {
        console.error('Error deleting data:', error);
        alert('Gagal menghapus data');
    }
};

// Manajemen Modal
const openModal = () => {
    form.value = {
        nama_kuli: '', // DIPERBAIKI: sebelumnya kuli_id
        tanggal: new Date().toISOString().split('T')[0],
        nominal: '',
        keterangan: ''
    };
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

// Format Rupiah
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
};

// Format Tanggal (Contoh: 12 Nov 2026)
const formatDate = (dateString) => {
    const options = { day: 'numeric', month: 'short', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};

// Buka pop-up dalam mode edit, form diisi data baris yang dipilih
const openEditModal = (item) => {
    isEditing.value = true;
    editId.value = item.id;
    form.value = {
        nama_kuli: item.nama_kuli,
        tanggal: String(item.tanggal).substring(0, 10),
        nominal: Number(item.nominal),
        keterangan: item.keterangan || ''
    };
    isModalOpen.value = true;
};

// Simpan perubahan (PUT)
const submitEdit = async () => {
    try {
        isSubmitting.value = true;
        await axios.put(`/api/kuli/uang-makan/${editId.value}`, form.value);

        alert('Data berhasil diperbarui');
        closeModal();
        fetchUangMakan(); // Refresh tabel
    } catch (error) {
        console.error('Error updating data:', error);
        alert(error.response?.data?.message || 'Gagal memperbarui data');
    } finally {
        isSubmitting.value = false;
    }
};

// Format input nominal. Ketik angka saja, tampil "15.000", tersimpan di form sebagai angka 15000
const formatInputNominal = (nilai) => {
    if (nilai === '' || nilai === null || nilai === undefined) return '';
    return new Intl.NumberFormat('id-ID').format(Number(nilai));
};

const onInputNominal = (event) => {
    const digits = event.target.value.replace(/\D/g, '');
    form.value.nominal = digits === '' ? '' : Number(digits);
    event.target.value = formatInputNominal(form.value.nominal);
};

onMounted(() => {
    fetchUangMakan();
    fetchKulis();
});
</script>

<!-- Tampilan pop-up form + halaman utama -->
<style scoped>
/* Latar penuh layar, selalu di atas sidebar dan header */
.modal-pop {
    z-index: 9999;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    animation: modal-fade 0.18s ease-out;
}

/* Kartu pop-up */
.modal-pop > div {
    max-width: 28rem;
    padding: 24px;
    border-radius: 18px;
    border-top: 5px solid #2563eb;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.4);
    animation: modal-pop 0.22s ease-out;
}

/* Judul dengan ikon */
.modal-pop h3 {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #1e3a8a;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.modal-pop h3::before {
    content: '';
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 11px;
    background:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2'/%3E%3Cpath d='M7 2v20'/%3E%3Cpath d='M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7'/%3E%3C/svg%3E") center / 20px no-repeat,
        linear-gradient(135deg, #1d4ed8, #3b82f6);
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

/* Tombol tutup (X) */
.modal-pop > div > div:first-child button {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    transition: background-color 0.2s, color 0.2s, border-color 0.2s;
}

.modal-pop > div > div:first-child button svg {
    width: 18px;
    height: 18px;
}

.modal-pop > div > div:first-child button:hover {
    background: #fee2e2;
    color: #ef4444;
    border-color: #fca5a5;
}

/* Label */
.modal-pop form label {
    color: #1e3a8a;
    font-weight: 600;
    font-size: 0.85rem;
}

/* Kolom isian */
.modal-pop form input,
.modal-pop form textarea {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    color: #0f172a;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.modal-pop form textarea {
    resize: none;
}

.modal-pop form input:hover,
.modal-pop form textarea:hover {
    border-color: #93c5fd;
}

.modal-pop form input:focus,
.modal-pop form textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

/* Tombol bawah */
.modal-pop form button[type="button"] {
    padding: 10px 18px;
    border-radius: 10px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-weight: 600;
}

.modal-pop form button[type="button"]:hover {
    background: #e2e8f0;
}

.modal-pop form button[type="submit"] {
    padding: 10px 20px;
    border-radius: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
    font-weight: 600;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.modal-pop form button[type="submit"]:hover:not(:disabled) {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

/* Input nominal: awalan "Rp" menyatu dengan kolom isian */
.nominal-group {
    display: flex;
    align-items: stretch;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    overflow: hidden;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.nominal-group:hover {
    border-color: #93c5fd;
}

.nominal-group:focus-within {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.nominal-prefix {
    display: flex;
    align-items: center;
    padding: 0 16px;
    font-size: 0.9rem;
    font-weight: 800;
    color: #1e3a8a;
    background: #eef4ff;
    border-right: 1px solid #dbe4f3;
}

.modal-pop form .nominal-group input {
    flex: 1;
    min-width: 0;
    width: auto;
    padding: 11px 14px;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    background: transparent;
    font-weight: 600;
}

.modal-pop form .nominal-group input:hover,
.modal-pop form .nominal-group input:focus {
    border: 0;
    box-shadow: none;
}

.nominal-hint {
    margin: 6px 0 0;
    font-size: 0.78rem;
    color: #64748b;
}

@keyframes modal-fade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modal-pop {
    from { opacity: 0; transform: translateY(12px) scale(0.97); }
    to { opacity: 1; transform: none; }
}

@media (prefers-reduced-motion: reduce) {
    .modal-pop,
    .modal-pop > div { animation: none; }
}
/* ===== TAMPILAN HALAMAN UTAMA UANG MAKAN ===== */
.uang-makan-page {
    --primary: #2563eb;
    --brand-deep: #1e3a8a;
    --text-dark: #0f172a;
    --text-muted: #64748b;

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

.header-left { display: flex; align-items: center; gap: 14px; }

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
    margin: 0 0 2px 0;
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    letter-spacing: -0.02em;
}

.page-subtitle { margin: 0; font-size: 0.9rem; color: var(--text-muted); }

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

/* Kartu ringkasan */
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
    transition: transform 0.25s ease;
}

.stat-card:hover { transform: translateY(-4px); }

.sc-data  { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
.sc-total { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }
.sc-rata  { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
.sc-kuli  { background: linear-gradient(135deg, #b45309, #fbbf24); box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3), 0 4px 6px -4px rgba(245, 158, 11, 0.3); }

.stat-head { display: flex; align-items: center; gap: 10px; }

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

.stat-ico svg { width: 20px; height: 20px; }
.stat-label { font-size: 0.84rem; font-weight: 600; color: rgba(255, 255, 255, 0.92); }
.stat-value { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.stat-sub { font-size: 0.76rem; font-weight: 600; color: rgba(255, 255, 255, 0.88); }

/* Tabel */
.table-container {
    background: #fff;
    border: 1px solid #93c5fd;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 14px 34px -22px rgba(37, 99, 235, 0.55);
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

.table-scroll { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.table-scroll::-webkit-scrollbar { height: 10px; }
.table-scroll::-webkit-scrollbar-track { background: #e8f0ff; }
.table-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }

.um-table { width: 100%; border-collapse: collapse; text-align: left; white-space: nowrap; }
.um-table thead { background: linear-gradient(180deg, #eaf2ff, #d6e6ff); }

.um-table th {
    padding: 14px 20px;
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--brand-deep);
    border-bottom: 2px solid #60a5fa;
}

.um-table td {
    padding: 14px 20px;
    font-size: 0.9rem;
    color: var(--text-dark);
    vertical-align: middle;
    border-bottom: 1px solid #e3ecf8;
}

.um-table tbody .data-row:nth-child(even) td { background: #f7faff; }
.um-table tbody .data-row:hover td { background: #e8f1ff; }
.um-table tbody tr:last-child td { border-bottom: none; }

.um-table tfoot td {
    padding: 14px 20px;
    font-size: 0.92rem;
    font-weight: 800;
    color: var(--brand-deep);
    background: linear-gradient(180deg, #e3eeff, #cfe0ff);
    border-top: 2px solid #60a5fa;
}

.tfoot-label { text-align: right; }
.col-no { width: 56px; }
.text-right { text-align: right; font-variant-numeric: tabular-nums; }
.text-muted { color: var(--text-muted); }
.text-green { color: #15803d; }

.kuli-cell { display: flex; align-items: center; gap: 10px; }
.kuli-name { font-weight: 700; }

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

.nominal-chip {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.86rem;
    font-weight: 800;
    color: #15803d;
    background: #dcfce7;
    border: 1px solid #86efac;
}

.cell-ket { max-width: 280px; overflow: hidden; text-overflow: ellipsis; }

.action-buttons { display: inline-flex; align-items: center; gap: 8px; }

.btn-act {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 9px;
    border: 1px solid transparent;
    font-family: inherit;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
}

.btn-act svg { width: 16px; height: 16px; }
.btn-act:hover { transform: translateY(-2px); }

.btn-edit { color: #2563eb; background: #eff6ff; border-color: #bfdbfe; }
.btn-edit:hover { background: #dbeafe; border-color: #93c5fd; }
.btn-del { color: #dc2626; background: #fef2f2; border-color: #fecaca; }
.btn-del:hover { background: #fee2e2; border-color: #fca5a5; }
/* TAMBAHAN: tombol invoice di header */
.header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

.btn-invoice {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    border: 1px solid #86efac;
    background: #f0fdf4;
    color: #15803d;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
}

.btn-invoice:hover:not(:disabled) { background: #dcfce7; border-color: #4ade80; transform: translateY(-2px); }
.btn-invoice:disabled { opacity: 0.5; cursor: not-allowed; }

/* Kosong / memuat */
.state-cell { padding: 44px 24px !important; text-align: center; color: var(--text-muted); font-size: 0.9rem; }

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

.empty-title { margin: 0; font-weight: 700; color: var(--text-dark); }
.empty-hint { margin: 4px 0 0; font-size: 0.82rem; }

@media (prefers-reduced-motion: reduce) {
    .stat-card, .btn-primary, .btn-act { transition: none; }
    .stat-card:hover, .btn-primary:hover, .btn-act:hover { transform: none; }
}
</style>

<!-- TAMBAHAN: style invoice (TANPA scoped, karena modal di-teleport ke <body> dan aturan print harus menjangkau elemen di luar komponen) -->
<style>
.inv-overlay { position: fixed; inset: 0; z-index: 9999; overflow-y: auto; padding: 24px 16px; background: rgba(15, 23, 42, .6); backdrop-filter: blur(4px); }
.inv-box { max-width: 820px; margin: 0 auto; }
.inv-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 12px; margin-bottom: 12px; background: #fff; border-radius: 12px; }
.inv-toolbar label { font-size: .85rem; font-weight: 700; color: #1e3a8a; }
.inv-toolbar input { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: .85rem; }
.inv-spacer { flex: 1; }
.inv-btn-soft { padding: 8px 12px; border: 1px solid #bfdbfe; border-radius: 10px; background: #eff6ff; color: #2563eb; font-weight: 600; cursor: pointer; }
.inv-btn-print { padding: 8px 14px; border: none; border-radius: 10px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; font-weight: 600; cursor: pointer; }
.inv-btn-close { padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f1f5f9; color: #475569; font-weight: 600; cursor: pointer; }

.inv-paper { background: #fff; color: #0f172a; padding: 32px; border-radius: 8px; font-size: .9rem; }
.inv-head { display: flex; justify-content: space-between; border-bottom: 3px double #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
.inv-head h2 { margin: 0; font-size: 1.3rem; font-weight: 800; }
.inv-head p, .inv-info p, .inv-meta p { margin: 2px 0; }
.inv-meta { text-align: right; }
.inv-info { margin-bottom: 14px; }
.inv-info b { display: inline-block; min-width: 140px; }
.inv-sub { margin: 18px 0 8px; font-size: .95rem; font-weight: 800; color: #1e3a8a; }
.inv-table { width: 100%; border-collapse: collapse; }
.inv-table th, .inv-table td { border: 1px solid #94a3b8; padding: 7px 10px; }
.inv-table th { background: #e2e8f0; text-align: left; }
.inv-table .r { text-align: right; }
.inv-table .c { text-align: center; }
.inv-table tfoot td { background: #f1f5f9; }
.inv-sign { display: flex; justify-content: space-between; margin-top: 40px; text-align: center; }
.inv-sign .line { height: 70px; }

@media print {
    @page { size: A4; margin: 14mm; }
    body > *:not(.inv-overlay) { display: none !important; }
    .inv-overlay { position: static; padding: 0; background: none; backdrop-filter: none; overflow: visible; }
    .inv-box { max-width: none; }
    .no-print { display: none !important; }
    .inv-paper { padding: 0; border-radius: 0; }
    .inv-table tr, .inv-sign { page-break-inside: avoid; }
}
</style>