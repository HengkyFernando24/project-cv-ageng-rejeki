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
                            <td colspan="3" class="tfoot-label">Total Uang Makan Keseluruhan</td>
                            <td class="text-right text-green">{{ formatRupiah(uangMakans.reduce((a, i) => a + (Number(i.nominal) || 0), 0)) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Teleport memindahkan pop-up ke <body> supaya menutupi seluruh layar -->
        <Teleport to="body">
            <!--
                Modal Tambah / Edit Data (gaya sama dengan pop up Tambah Pekerjaan Kuli).
                Susunan: header tetap di atas, isi form bisa di-scroll sendiri, tombol tetap di bawah.
            -->
            <div v-if="isModalOpen" class="modal-overlay overlay-form">
                <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="judul-form-uang-makan">
                    <form class="modal-form" @submit.prevent="isEditing ? submitEdit() : submitForm()">
                        <div class="modal-header">
                            <div class="modal-title-wrap">
                                <span class="modal-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
                                </span>
                                <div>
                                    <h3 id="judul-form-uang-makan">{{ isEditing ? 'Edit Uang Makan' : 'Tambah Uang Makan' }}</h3>
                                    <p class="modal-sub">Catat uang makan harian pekerja.</p>
                                </div>
                            </div>
                            <button type="button" class="close-btn" @click="closeModal" aria-label="Tutup">&times;</button>
                        </div>

                        <div class="modal-body">
                            <!-- Pekerja & tanggal -->
                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">Pekerja dan tanggal</h4>
                                        <p class="section-desc">Siapa penerima uang makan dan kapan dicatat.</p>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group span-2">
                                        <label>Nama Pekerja / Kuli <span class="req" title="Wajib diisi">*</span></label>
                                        <input type="text" v-model="form.nama_kuli" required placeholder="Masukkan nama kuli..." class="form-input" />
                                    </div>
                                    <div class="form-group span-2">
                                        <label>Tanggal</label>
                                        <input type="date" v-model="form.tanggal" required class="form-input" />
                                    </div>
                                </div>
                            </section>

                            <!-- Nominal -->
                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/></svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">Nominal</h4>
                                        <p class="section-desc">Jumlah uang makan yang diberikan.</p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Nominal (Rp) <span class="req" title="Wajib diisi">*</span></label>
                                    <div class="input-rp">
                                        <span class="rp-text">Rp</span>
                                        <input type="text" inputmode="numeric" :value="formatInputNominal(form.nominal)" @input="onInputNominal" required placeholder="Contoh: 15.000" />
                                    </div>
                                    <p class="field-hint">Isi angka saja, titik pemisah ribuan ditambahkan otomatis.</p>
                                </div>
                            </section>

                            <!-- Catatan -->
                            <section class="form-section">
                                <div class="form-group">
                                    <label>Keterangan (Opsional)</label>
                                    <textarea v-model="form.keterangan" rows="2" placeholder="Catatan tambahan..." class="form-input"></textarea>
                                </div>
                            </section>
                        </div>

                        <div class="modal-actions">
                            <span class="actions-note"><span class="req">*</span> Wajib diisi</span>
                            <button type="button" @click="closeModal" class="btn-secondary">Batal</button>
                            <button type="submit" :disabled="isSubmitting" class="btn-primary">
                                {{ isSubmitting ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Simpan Data') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ===== MODAL KONFIRMASI HAPUS (gaya History Mobil, menggantikan confirm bawaan browser) ===== -->
            <div v-if="showConfirmModal" class="modal-overlay overlay-confirm" @click.self="batalHapus">
                <div class="confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="judul-hapus-uang-makan">
                    <div class="header-confirm">
                        <div class="icon-confirm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h3 id="judul-hapus-uang-makan" class="title-confirm">Konfirmasi Hapus</h3>
                            <p class="sub-confirm">Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                    <div class="body-confirm">
                        <p class="text-confirm">Yakin ingin menghapus data uang makan ini dari sistem<br>secara permanen?</p>
                    </div>
                    <div class="actions-confirm">
                        <button type="button" class="btn-batal" @click="batalHapus" :disabled="isDeleting">Batal</button>
                        <button type="button" class="btn-hapus-konfirm" @click="prosesHapus" :disabled="isDeleting">
                            {{ isDeleting ? 'Menghapus...' : 'Ya, Hapus Data' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- ===== NOTIFIKASI TOAST (gaya History Mobil, menggantikan alert bawaan browser) ===== -->
            <transition name="toast-anim">
                <div v-if="toast.show" class="custom-toast" :class="toast.type">
                    <div class="toast-icon">
                        <svg v-if="toast.type === 'success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <svg v-if="toast.type === 'error'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    </div>
                    <div class="toast-content">
                        <span class="toast-title">{{ toast.type === 'success' ? 'Berhasil' : 'Perhatian' }}</span>
                        <span class="toast-message">{{ toast.message }}</span>
                    </div>
                    <button type="button" class="toast-close" @click="toast.show = false" aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
            </transition>

            <!-- TAMBAHAN: Modal Invoice Rekap Uang Makan (seluruh pekerja) -->
            <div v-if="isInvoiceOpen" class="um-inv-overlay">
                <div class="um-inv-box">
                    <!-- Filter periode: tidak ikut tercetak -->
                    <div class="um-inv-toolbar um-no-print">
                        <label>Periode</label>
                        <input type="date" v-model="invoice.dari" />
                        <span>s/d</span>
                        <input type="date" v-model="invoice.sampai" />
                        <button @click="setSemuaPeriode" class="um-inv-btn-soft">Semua Data</button>
                        <span class="um-inv-spacer"></span>
                        <button @click="printInvoice" class="um-inv-btn-print">Cetak/Simpan PDF</button>
                        <button @click="isInvoiceOpen = false" class="um-inv-btn-close">Tutup</button>
                    </div>

                    <!-- Isi invoice -->
                    <div class="um-inv-paper">
                        <div class="um-inv-head">
                            <div>
                                <h2>CV AGENG REJEKI</h2>
                                <p>Invoice Rekap Uang Makan Pekerja</p>
                            </div>
                            <div class="um-inv-meta">
                                <p><b>No Invoice:</b> {{ noInvoice }}</p>
                                <p><b>Tanggal Cetak:</b> {{ formatDate(new Date()) }}</p>
                            </div>
                        </div>

                        <div class="um-inv-info">
                            <p><b>Periode</b> : {{ formatDate(invoice.dari) }} - {{ formatDate(invoice.sampai) }}</p>
                            <p><b>Jumlah Pekerja</b> : {{ rekapPekerja.length }} orang</p>
                            <p><b>Jumlah Pencatatan</b> : {{ invoiceItems.length }} data</p>
                        </div>

                        <!-- Ringkasan per pekerja -->
                        <h4 class="um-inv-sub">Ringkasan per Pekerja</h4>
                        <table class="um-inv-table">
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
                        <h4 class="um-inv-sub">Rincian Pencatatan</h4>
                        <table class="um-inv-table">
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

                        <div class="um-inv-sign">
                            <div class="um-inv-sign-col">
                                <p class="um-inv-sign-head">Dibuat oleh,</p>
                                <p class="um-inv-sign-name">(............................)</p>
                            </div>
                            <div class="um-inv-sign-col">
                                <p class="um-inv-sign-head">Disetujui,<br>Bagian Keuangan</p>
                                <p class="um-inv-sign-name">(............................)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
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

// ===== Notifikasi toast (menggantikan alert bawaan browser) =====
const toast = ref({ show: false, message: '', type: 'success' });
let toastTimeout = null;
const tampilkanNotifikasi = (pesan, tipe = 'success') => {
    toast.value = { show: true, message: pesan, type: tipe };
    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => { toast.value.show = false; }, 3500);
};

// ===== Konfirmasi hapus (menggantikan confirm bawaan browser) =====
const showConfirmModal = ref(false);
const dataToDelete = ref(null);
const isDeleting = ref(false);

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

        closeModal();
        fetchUangMakan(); // Refresh tabel
        tampilkanNotifikasi('Data berhasil disimpan.', 'success');
    } catch (error) {
        console.error('Error saving data:', error);
        tampilkanNotifikasi(error.response?.data?.message || 'Gagal menyimpan data.', 'error');
    } finally {
        isSubmitting.value = false;
    }
};

// Fungsi menghapus data (Delete): buka pop up konfirmasi dulu
const deleteData = (id) => {
    dataToDelete.value = id;
    showConfirmModal.value = true;
};

// Batalkan penghapusan
const batalHapus = () => {
    if (isDeleting.value) return;
    showConfirmModal.value = false;
    dataToDelete.value = null;
};

// Hapus data setelah pengguna menekan tombol konfirmasi
const prosesHapus = async () => {
    const id = dataToDelete.value;
    if (!id || isDeleting.value) return;

    isDeleting.value = true;
    try {
        await axios.delete(`/api/kuli/uang-makan/${id}`);
        fetchUangMakan(); // Refresh tabel
        tampilkanNotifikasi('Data berhasil dihapus.', 'success');
    } catch (error) {
        console.error('Error deleting data:', error);
        tampilkanNotifikasi('Gagal menghapus data.', 'error');
    } finally {
        isDeleting.value = false;
        showConfirmModal.value = false;
        dataToDelete.value = null;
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

        closeModal();
        fetchUangMakan(); // Refresh tabel
        tampilkanNotifikasi('Data berhasil diperbarui.', 'success');
    } catch (error) {
        console.error('Error updating data:', error);
        tampilkanNotifikasi(error.response?.data?.message || 'Gagal memperbarui data.', 'error');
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

// Tombol Esc: tutup pop up konfirmasi dulu, baru pop up form
const pintasanKeyboard = (e) => {
    if (e.key !== 'Escape') return;
    if (showConfirmModal.value) batalHapus();
    else if (isModalOpen.value) closeModal();
};

onMounted(() => {
    fetchUangMakan();
    fetchKulis();
    window.addEventListener('keydown', pintasanKeyboard);
});

onUnmounted(() => {
    window.removeEventListener('keydown', pintasanKeyboard);
    if (toastTimeout) clearTimeout(toastTimeout);
});
</script>

<!-- Tampilan pop-up (form, konfirmasi hapus, toast) + halaman utama -->
<style scoped>
/*
    Variabel & font dipasang juga di .overlay-form dan .overlay-confirm, karena pop up
    dipindah ke <body> lewat Teleport (di luar .uang-makan-page) sehingga tidak
    mewarisi variabel dari halaman.
*/
.uang-makan-page,
.overlay-form,
.overlay-confirm {
    --primary: #2563eb;
    --brand-deep: #1e3a8a;
    --text-dark: #0f172a;
    --text-muted: #64748b;

    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* =====================================================================
   ===== POP UP TAMBAH / EDIT UANG MAKAN (gaya sama dengan Gaji Kuli) =====
   Header gradasi tetap di atas, isi form scroll sendiri, tombol tetap di bawah.
   ===================================================================== */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    box-sizing: border-box;
}

/* Menutupi seluruh layar, selalu di atas sidebar dan header */
.overlay-form {
    z-index: 9000;
    backdrop-filter: blur(3px);
    background:
        radial-gradient(700px 400px at 20% 10%, rgba(79, 70, 229, 0.25), transparent 60%),
        rgba(15, 23, 42, 0.55);
}

.modal-content {
    width: 620px;
    max-width: 95vw;
    max-height: 92vh;
    max-height: 92dvh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    border: 1px solid #c7d2fe;
    border-radius: 18px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    animation: modal-pop 0.18s ease-out;
}

/* <form> membungkus header + isi + tombol; dibuat kolom agar hanya isi yang scroll */
.modal-form {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
}

.modal-header {
    flex-shrink: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 20px 26px;
    background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 50%, #7c3aed 100%);
}

.modal-title-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
}

.modal-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    color: #4f46e5;
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.5);
}

.modal-icon svg {
    width: 22px;
    height: 22px;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #ffffff;
}

.modal-sub {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.82);
}

.close-btn {
    background: none;
    border: none;
    border-radius: 8px;
    padding: 2px 10px;
    font-size: 1.6rem;
    line-height: 1;
    color: rgba(255, 255, 255, 0.9);
    cursor: pointer;
}

.close-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.close-btn:focus-visible {
    outline: 2px solid #ffffff;
    outline-offset: 2px;
}

.modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 22px 26px 20px;
    background: linear-gradient(180deg, #f5f8ff 0%, #ffffff 100%);
}

.form-section {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 16px 18px 18px;
    border: 1px solid #c7d9f7;
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
    box-shadow: 0 8px 20px -16px rgba(37, 99, 235, 0.5);
}

.section-head {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #ffffff;
    box-shadow: 0 5px 12px -4px rgba(79, 70, 229, 0.6);
}

.section-ico svg {
    width: 18px;
    height: 18px;
}

.section-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #1e3a8a;
}

.section-desc {
    margin: 1px 0 0;
    font-size: 0.8rem;
    color: var(--text-muted);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px 16px;
}

.span-2 {
    grid-column: span 2;
}

.form-section .form-group {
    margin-bottom: 0;
    min-width: 0;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #1e3a8a;
}

.req {
    color: #be123c;
    font-weight: 700;
}

.form-input {
    display: block;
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

textarea.form-input {
    resize: none;
    line-height: 1.5;
}

.form-input::placeholder {
    color: #94a3b8;
}

.form-input:hover {
    border-color: #93c5fd;
}

.form-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.field-hint {
    margin: 6px 0 0;
    font-size: 0.78rem;
    line-height: 1.4;
    color: var(--text-muted);
}

/* Input dengan awalan Rp */
.input-rp {
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.input-rp:hover {
    border-color: #93c5fd;
}

.input-rp:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.rp-text {
    flex-shrink: 0;
    padding: 10px 14px;
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e3a8a;
    background: linear-gradient(180deg, #f1f6ff 0%, #e2ebff 100%);
    border-right: 1px solid #e2e8f0;
}

.input-rp input {
    flex: 1;
    min-width: 0;
    width: 100%;
    border: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 10px 14px !important;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--text-dark);
    font-variant-numeric: tabular-nums;
}

.input-rp input::placeholder {
    font-weight: 500;
    color: #94a3b8;
}

/* Tombol tetap terlihat di bawah pop up */
.modal-actions {
    flex-shrink: 0;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 16px 26px;
    border-top: 1px solid #c7d9f7;
    background: linear-gradient(180deg, #ffffff 0%, #f1f6ff 100%);
}

.actions-note {
    margin-right: auto;
    font-size: 0.78rem;
    color: var(--text-muted);
}

.btn-secondary {
    padding: 10px 18px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background-color: #f1f5f9;
    color: #475569;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.btn-secondary:hover {
    background-color: #e2e8f0;
}

/* =====================================================================
   ===== POP UP KONFIRMASI HAPUS (gaya sama dengan History Mobil) =====
   ===================================================================== */
.overlay-confirm {
    z-index: 9100;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(4px);
    animation: overlay-fade 0.2s ease-out;
}

.confirm-modal {
    width: 420px;
    max-width: 95vw;
    overflow: hidden;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    animation: confirm-pop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.header-confirm {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px 28px;
    background: #fff5f5;
    border-bottom: 1px solid #fecdd3;
}

.icon-confirm {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 4px 12px -2px rgba(220, 38, 38, 0.45);
    animation: icon-goyang 0.7s ease 0.2s both;
}

.icon-confirm svg { width: 24px; height: 24px; }

.title-confirm { margin: 0 0 6px; font-size: 1.15rem; font-weight: 800; color: var(--text-dark); }
.sub-confirm { margin: 0; font-size: 0.85rem; color: #ef4444; }

.body-confirm { padding: 32px 28px; text-align: center; background: #fff; border-bottom: 1px solid #e2e8f0; }
.text-confirm { margin: 0; font-size: 0.95rem; line-height: 1.6; font-weight: 500; color: #475569; }

.actions-confirm { display: flex; justify-content: center; gap: 14px; padding: 18px 28px; background: #fff; }

.btn-batal {
    padding: 10px 24px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #334155;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.btn-batal:hover { background: #f1f5f9; }

.btn-hapus-konfirm {
    padding: 10px 24px;
    border: none;
    border-radius: 8px;
    background: #ef4444;
    color: #fff;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35);
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.btn-hapus-konfirm:hover { background: #dc2626; }

.btn-batal:disabled,
.btn-hapus-konfirm:disabled { opacity: 0.65; cursor: not-allowed; }

.btn-batal:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
.btn-hapus-konfirm:focus-visible { outline: 2px solid #ef4444; outline-offset: 2px; }

/* =====================================================================
   ===== NOTIFIKASI TOAST (gaya sama dengan History Mobil) =====
   ===================================================================== */
.custom-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 280px;
    max-width: 380px;
    padding: 16px 20px;
    background: #fff;
    border-left: 5px solid;
    border-radius: 14px;
    box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.2);
    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
}
.custom-toast.success { border-left-color: #10b981; }
.custom-toast.error { border-left-color: #ef4444; }
.toast-icon { width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
.custom-toast.success .toast-icon { background: #d1fae5; color: #10b981; }
.custom-toast.error .toast-icon { background: #fee2e2; color: #ef4444; }
.toast-icon svg { width: 16px; height: 16px; }
.toast-content { flex: 1; display: flex; flex-direction: column; }
.toast-title { margin-bottom: 2px; font-size: 0.9rem; font-weight: 800; color: #0f1c35; }
.toast-message { font-size: 0.82rem; line-height: 1.4; color: #64748b; }
.toast-close { display: flex; align-items: center; padding: 4px; border: none; border-radius: 6px; background: transparent; color: #94a3b8; cursor: pointer; transition: background 0.2s; }
.toast-close:hover { background: #f1f5f9; color: #0f1c35; }
.toast-close svg { width: 16px; height: 16px; }
.toast-anim-enter-active, .toast-anim-leave-active { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.toast-anim-enter-from { opacity: 0; transform: translateX(50px) scale(0.9); }
.toast-anim-leave-to { opacity: 0; transform: translateY(-20px) scale(0.95); }

/* ===== Animasi pop up ===== */
@keyframes modal-pop {
    from { opacity: 0; transform: translateY(8px) scale(0.99); }
    to { opacity: 1; transform: none; }
}

@keyframes overlay-fade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes confirm-pop {
    from { opacity: 0; transform: translateY(16px) scale(0.94); }
    to   { opacity: 1; transform: none; }
}

@keyframes icon-goyang {
    0%   { transform: scale(1); }
    35%  { transform: scale(1.18) rotate(-8deg); }
    65%  { transform: scale(0.96) rotate(5deg); }
    100% { transform: none; }
}

@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .modal-header,
    .modal-body,
    .modal-actions { padding-left: 16px; padding-right: 16px; }
    .form-section { padding: 14px; }
    .actions-note { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .modal-content, .confirm-modal, .icon-confirm, .overlay-confirm { animation-duration: 0.01s !important; animation-delay: 0s !important; }
}

/* ===== TAMPILAN HALAMAN UTAMA UANG MAKAN ===== */
.uang-makan-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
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

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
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

<!--
    TAMBAHAN: style invoice (TANPA scoped, karena modal di-teleport ke <body> dan aturan print harus
    menjangkau elemen di luar komponen). Semua kelas diberi awalan "um-inv-" supaya tidak bentrok
    dengan gaya invoice lain di aplikasi (kelas global tanpa scoped berlaku untuk seluruh halaman).
-->
<style>
.um-inv-overlay { position: fixed; inset: 0; z-index: 9999; overflow-y: auto; padding: 24px 16px; background: rgba(15, 23, 42, .6); backdrop-filter: blur(4px); }
.um-inv-box { max-width: 820px; margin: 0 auto; }
.um-inv-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 12px; margin-bottom: 12px; background: #fff; border-radius: 12px; }
.um-inv-toolbar label { font-size: .85rem; font-weight: 700; color: #1e3a8a; }
.um-inv-toolbar input { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: .85rem; }
.um-inv-spacer { flex: 1; }
.um-inv-btn-soft { padding: 8px 12px; border: 1px solid #bfdbfe; border-radius: 10px; background: #eff6ff; color: #2563eb; font-weight: 600; cursor: pointer; }
.um-inv-btn-print { padding: 8px 14px; border: none; border-radius: 10px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; font-weight: 600; cursor: pointer; }
.um-inv-btn-close { padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f1f5f9; color: #475569; font-weight: 600; cursor: pointer; }

.um-inv-paper { background: #fff; color: #0f172a; padding: 32px; border-radius: 8px; font-size: .9rem; }
.um-inv-head { display: flex; justify-content: space-between; border-bottom: 3px double #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
.um-inv-head h2 { margin: 0; font-size: 1.3rem; font-weight: 800; }
.um-inv-head p, .um-inv-info p, .um-inv-meta p { margin: 2px 0; }
.um-inv-meta { text-align: right; }
.um-inv-info { margin-bottom: 14px; }
.um-inv-info b { display: inline-block; min-width: 140px; }
.um-inv-sub { margin: 18px 0 8px; font-size: .95rem; font-weight: 800; color: #1e3a8a; }
.um-inv-table { width: 100%; border-collapse: collapse; }
.um-inv-table th, .um-inv-table td { border: 1px solid #94a3b8; padding: 7px 10px; }
.um-inv-table th { background: #e2e8f0; text-align: left; }
.um-inv-table .r { text-align: right; }
.um-inv-table .c { text-align: center; }
.um-inv-table tfoot td { background: #f1f5f9; }

/* Tanda tangan: jarak untuk tanda tangan / cap dibuat dengan margin pada baris nama,
   bukan <div> kosong, supaya tidak ikut "hilang" saat dicetak. */
.um-inv-sign { display: flex; justify-content: space-between; align-items: flex-start; margin-top: 40px; text-align: center; }
.um-inv-sign-col { flex: 0 0 auto; }
.um-inv-sign-head { margin: 0; line-height: 1.4; min-height: 2.8em; }
.um-inv-sign-name { margin: 70px 0 0; line-height: 1.4; }

@media print {
    @page { size: A4; margin: 14mm; }
    body > *:not(.um-inv-overlay) { display: none !important; }
    html body > .um-inv-overlay.um-inv-overlay { display: block !important; position: static !important; padding: 0 !important; background: none !important; backdrop-filter: none !important; overflow: visible !important; }
    .um-inv-box { max-width: none; margin: 0; }
    .um-no-print { display: none !important; }
    .um-inv-paper { padding: 0; border-radius: 0; }

    /* Warna latar tabel ikut tercetak sama seperti di layar */
    .um-inv-paper, .um-inv-paper * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    .um-inv-table tr { break-inside: avoid; page-break-inside: avoid; }

    /* Blok tanda tangan dikunci: tetap dua kolom di tepi kiri-kanan, jarak tanda tangan tetap ada */
    .um-inv-sign { display: flex !important; justify-content: space-between !important; align-items: flex-start !important; margin-top: 40px !important; text-align: center !important; break-inside: avoid; page-break-inside: avoid; }
    .um-inv-sign-col { flex: 0 0 auto !important; width: auto !important; }
    .um-inv-sign-head { margin: 0 !important; line-height: 1.4 !important; min-height: 2.8em !important; }
    .um-inv-sign-name { margin: 70px 0 0 !important; line-height: 1.4 !important; }
}
</style>