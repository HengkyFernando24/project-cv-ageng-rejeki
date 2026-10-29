<template>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4 border-b pb-2">Rincian Pekerjaan & Upah Kuli</h3>

        <div v-if="isLoadingData" class="text-center text-sm text-gray-500 py-8">Memuat data...</div>
        <div v-else-if="rincianPerBulan.length === 0" class="text-center text-sm text-gray-500 py-8">
            Belum ada data pekerjaan.
        </div>

        <div v-else class="space-y-8">
            <div v-for="bulan in rincianPerBulan" :key="bulan.key" class="border rounded">
                <!-- Header Bulan -->
                <div class="flex flex-wrap justify-between items-center bg-blue-50 p-3 border-l-4 border-blue-500 gap-2">
                    <span class="font-bold text-blue-800">📅 {{ bulan.label }}</span>
                    <span class="text-xs text-gray-600">
                        {{ bulan.hari.length }} hari kerja &middot;
                        {{ bulan.jumlahKuli }} kuli berbeda &middot;
                        {{ formatRupiah(bulan.totalTonase) }} Kg
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border-b w-12">No</th>
                                <th class="px-4 py-2 border-b">Nama Kuli</th>
                                <th class="px-4 py-2 border-b">Keterangan</th>
                                <th class="px-4 py-2 border-b text-right">Tonase (Kg)</th>
                                <th class="px-4 py-2 border-b text-right">Tarif / Kg</th>
                                <th class="px-4 py-2 border-b text-right">Total Upah</th>
                            </tr>
                        </thead>

                        <!-- Satu tbody per tanggal -->
                        <tbody v-for="hari in bulan.hari" :key="hari.tanggal" class="border-b-2 border-gray-200">
                            <!-- Judul tanggal + jumlah orang -->
                            <tr class="bg-gray-50">
                                <td colspan="6" class="px-4 py-2 font-semibold text-gray-800">
                                    {{ hari.label }}
                                    <span class="ml-2 text-xs font-medium text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full">
                                        👷 {{ hari.jumlahOrang }} orang bekerja
                                    </span>
                                </td>
                            </tr>

                            <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 text-gray-500">{{ i + 1 }}</td>
                                <td class="px-4 py-2 font-medium">{{ job.nama_kuli }}</td>
                                <td class="px-4 py-2">{{ job.keterangan }}</td>
                                <td class="px-4 py-2 text-right">{{ formatRupiah(job.tonase) }}</td>
                                <td class="px-4 py-2 text-right">Rp {{ formatRupiah(job.tarif) }}</td>
                                <td class="px-4 py-2 text-right font-semibold">Rp {{ formatRupiah(job.total) }}</td>
                            </tr>

                            <!-- Subtotal per tanggal -->
                            <tr class="bg-gray-50 text-gray-700">
                                <td colspan="3" class="px-4 py-2 text-right text-xs font-semibold">
                                    Subtotal {{ hari.jumlahOrang }} orang
                                </td>
                                <td class="px-4 py-2 text-right font-semibold">{{ formatRupiah(hari.totalTonase) }}</td>
                                <td class="px-4 py-2"></td>
                                <td class="px-4 py-2 text-right font-semibold">Rp {{ formatRupiah(hari.totalUpah) }}</td>
                            </tr>
                        </tbody>

                        <!-- Total bulan -->
                        <tfoot class="bg-blue-50">
                            <tr>
                                <td class="px-4 py-2 font-bold" colspan="3">Total {{ bulan.label }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ formatRupiah(bulan.totalTonase) }}</td>
                                <td class="px-4 py-2"></td>
                                <td class="px-4 py-2 text-right font-bold text-green-700">Rp {{ formatRupiah(bulan.totalUpah) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const gajiData = ref({});
const isLoadingData = ref(false);

const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

// Buat Date lokal dari "YYYY-MM-DD" (hindari geser zona waktu)
const toDate = (tgl) => {
    const [y, m, d] = tgl.split('-').map(Number);
    return new Date(y, m - 1, d);
};

const labelBulan = (tgl) =>
    new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(toDate(tgl));

const labelHari = (tgl) =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    }).format(toDate(tgl));

const fetchData = async () => {
    isLoadingData.value = true;
    try {
        const response = await axios.get('/api/gaji-kuli');
        gajiData.value = response.data.data;
    } catch (error) {
        console.error('Gagal mengambil data rincian', error);
        alert('Gagal memuat data rincian.');
    } finally {
        isLoadingData.value = false;
    }
};

// Ratakan data bertingkat menjadi array pekerjaan
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((perKuli) => {
        Object.values(perKuli).forEach((kuli) => {
            Object.values(kuli.daftar_pekerjaan).forEach((job) => {
                flat.push({
                    ...job,
                    nama_kuli: String(job.nama_kuli).trim(),
                    tanggal: formatTanggal(job.tanggal),
                    tonase: Number(job.tonase) || 0,
                    tarif: Number(job.tarif) || 0,
                    total: Number(job.total) || 0,
                });
            });
        });
    });
    return flat;
});

// Kelompokkan: bulan -> tanggal -> pekerjaan
const rincianPerBulan = computed(() => {
    const bulanMap = {};

    semuaPekerjaan.value.forEach((job) => {
        const keyBulan = job.tanggal.substring(0, 7); // YYYY-MM
        (bulanMap[keyBulan] ||= {}),
        ((bulanMap[keyBulan][job.tanggal] ||= []).push(job));
    });

    return Object.keys(bulanMap)
        .sort() // terlama -> terbaru
        .map((keyBulan) => {
            const hari = Object.keys(bulanMap[keyBulan])
                .sort()
                .map((tanggal) => {
                    const pekerjaan = bulanMap[keyBulan][tanggal].sort(
                        (a, b) => a.nama_kuli.localeCompare(b.nama_kuli) || a.id - b.id
                    );
                    // Satu orang dengan 2 pekerjaan di hari yang sama tetap dihitung 1 orang
                    const jumlahOrang = new Set(pekerjaan.map((j) => j.nama_kuli.toLowerCase())).size;

                    return {
                        tanggal,
                        label: labelHari(tanggal),
                        pekerjaan,
                        jumlahOrang,
                        totalTonase: pekerjaan.reduce((n, j) => n + j.tonase, 0),
                        totalUpah: pekerjaan.reduce((n, j) => n + j.total, 0),
                    };
                });

            const semuaNama = new Set(
                hari.flatMap((h) => h.pekerjaan.map((j) => j.nama_kuli.toLowerCase()))
            );

            return {
                key: keyBulan,
                label: labelBulan(hari[0].tanggal),
                hari,
                jumlahKuli: semuaNama.size,
                totalTonase: hari.reduce((n, h) => n + h.totalTonase, 0),
                totalUpah: hari.reduce((n, h) => n + h.totalUpah, 0),
            };
        });
});

onMounted(fetchData);
</script>