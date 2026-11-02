<template>
    <div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-6 font-sans">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Uang Makan Kuli</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola pencatatan catering dan uang makan harian pekerja.</p>
            </div>
            <button 
                @click="openModal" 
                class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm ring-1 ring-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Uang Makan
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pekerja</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nominal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Keterangan</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        <tr v-if="isLoading">
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Memuat data...</td>
                        </tr>
                        <tr v-else-if="uangMakans.length === 0">
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada data uang makan.</td>
                        </tr>
                        <tr v-else v-for="(item, index) in uangMakans" :key="item.id" class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
    {{ item.nama_kuli }} 
</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ formatDate(item.tanggal) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-600">{{ formatRupiah(item.nominal) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 truncate max-w-xs" :title="item.keterangan">{{ item.keterangan || '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button 
                                    @click="deleteData(item.id)" 
                                    class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md transition-colors"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Data -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-slate-900/50 backdrop-blur-sm p-4">
            <div class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xl font-bold text-slate-800">Tambah Uang Makan</h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <!-- Ganti bagian <select> kuli_id menjadi input teks ini -->
<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pekerja / Kuli</label>
    <input type="text" v-model="form.nama_kuli" required placeholder="Masukkan nama kuli..." class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none" />
</div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                        <input type="date" v-model="form.tanggal" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                        <input type="number" v-model="form.nominal" required min="0" placeholder="Contoh: 15000" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                        <textarea v-model="form.keterangan" rows="2" placeholder="Catatan tambahan..." class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" :disabled="isSubmitting" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50">
                            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Data' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// Konfigurasi axios global Anda mungkin sudah ada (misal menggunakan instance khusus),
// Jika iya, ganti 'axios' dengan instance Anda (contoh: import api from '@/plugins/axios')

const uangMakans = ref([]);
const kulis = ref([]); // Untuk dropdown pilihan pekerja
const isLoading = ref(true);
const isModalOpen = ref(false);
const isSubmitting = ref(false);

const form = ref({
    nama_kuli: '', // Diubah dari kuli_id
    tanggal: new Date().toISOString().split('T')[0],
    nominal: '',
    keterangan: ''
});

// Mengambil data uang makan dari backend
const fetchUangMakan = async () => {
    try {
        isLoading.value = true;
        const response = await axios.get('/api/kuli/uang-makan');
        uangMakans.value = response.data;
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
        // Jika endpoint API /gaji-kuli mengembalikan object/array yang berbeda, sesuaikan mapping-nya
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
        kuli_id: '',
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

onMounted(() => {
    fetchUangMakan();
    fetchKulis();
});
</script>