<template>
    <div class="space-y-6">
        <!-- Filter Periode -->
        <div class="bg-white p-4 rounded-lg shadow flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Dari tanggal</label>
                <input v-model="dariTanggal" type="date" class="border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai tanggal</label>
                <input v-model="sampaiTanggal" type="date" class="border rounded px-3 py-2 text-sm">
            </div>
            <button
                v-if="dariTanggal || sampaiTanggal"
                @click="resetFilter"
                class="px-3 py-2 text-sm rounded bg-gray-100 hover:bg-gray-200 text-gray-700"
            >
                Reset filter
            </button>
        </div>

        <!-- Kosong -->
        <div v-if="laporanPerKuli.length === 0" class="bg-white p-10 rounded-lg shadow text-center text-gray-500 text-sm">
            Belum ada data pekerjaan pada periode ini.
        </div>

        <template v-else>
            <!-- Ringkasan Gaji per Kuli -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-bold text-lg border-b pb-2 mb-4 bg-gray-50 p-2 rounded">
                    Ringkasan Gaji per Kuli
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border-b">Nama Kuli</th>
                                <th class="px-4 py-2 border-b text-right">Hari Kerja</th>
                                <th class="px-4 py-2 border-b text-right">Total Tonase (Kg)</th>
                                <th class="px-4 py-2 border-b text-right">Total Upah</th>
                                <th class="px-4 py-2 border-b text-right">Bon</th>
                                <th class="px-4 py-2 border-b text-right">Gaji Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="kuli in laporanPerKuli" :key="kuli.key" class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 font-semibold">{{ kuli.nama }}</td>
                                <td class="px-4 py-2 text-right">{{ kuli.hariKerja }} hari</td>
                                <td class="px-4 py-2 text-right">{{ formatRupiah(kuli.totalTonase) }} Kg</td>
                                <td class="px-4 py-2 text-right">Rp {{ formatRupiah(kuli.totalUpah) }}</td>
                                <td class="px-4 py-2 text-right" :class="kuli.totalBon > 0 ? 'text-red-600' : 'text-gray-400'">
                                    {{ kuli.totalBon > 0 ? '- Rp ' + formatRupiah(kuli.totalBon) : '-' }}
                                </td>
                                <td class="px-4 py-2 text-right font-semibold text-green-700">Rp {{ formatRupiah(kuli.gajiBersih) }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td class="px-4 py-2 font-bold" colspan="3">Total seluruh kuli</td>
                                <td class="px-4 py-2 text-right font-bold">Rp {{ formatRupiah(totalSemua) }}</td>
                                <td class="px-4 py-2 text-right font-bold text-red-600">{{ totalBonSemua > 0 ? '- Rp ' + formatRupiah(totalBonSemua) : '-' }}</td>
                                <td class="px-4 py-2 text-right font-bold text-green-700">Rp {{ formatRupiah(gajiBersihSemua) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian per Kuli -->
            <div v-for="kuli in laporanPerKuli" :key="kuli.key" class="bg-white p-6 rounded-lg shadow">
                <div class="flex flex-wrap justify-between items-center bg-blue-50 p-3 rounded-t border-l-4 border-blue-500 gap-2">
                    <div>
                        <span class="font-bold text-blue-800 text-md">👤 {{ kuli.nama }}</span>
                        <span class="text-xs text-gray-600 ml-3">
                            {{ kuli.hariKerja }} hari kerja &middot; {{ formatRupiah(kuli.totalTonase) }} Kg
                        </span>
                    </div>
                    <div class="text-right text-sm">
                        <div class="text-gray-700">Upah: Rp {{ formatRupiah(kuli.totalUpah) }}</div>
                        <div v-if="kuli.totalBon > 0" class="text-red-600">Bon: - Rp {{ formatRupiah(kuli.totalBon) }}</div>
                        <div class="font-bold text-green-700">Gaji Bersih: Rp {{ formatRupiah(kuli.gajiBersih) }}</div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border-b">Tanggal</th>
                                <th class="px-4 py-2 border-b">Keterangan</th>
                                <th class="px-4 py-2 border-b text-right">Tonase (Kg)</th>
                                <th class="px-4 py-2 border-b text-right">Tarif / Kg</th>
                                <th class="px-4 py-2 border-b text-right">Subtotal</th>
                                <th class="px-4 py-2 border-b text-right">Bon</th>
                            </tr>
                        </thead>

                        <!-- Satu tbody per tanggal supaya kolom tanggal bisa digabung -->
                        <tbody v-for="hari in kuli.perTanggal" :key="hari.tanggal" class="border-b">
                            <tr v-for="(job, i) in hari.pekerjaan" :key="job.id" class="hover:bg-gray-50">
                                <td
                                    v-if="i === 0"
                                    :rowspan="hari.pekerjaan.length"
                                    class="px-4 py-2 align-top font-medium whitespace-nowrap"
                                >
                                    📅 {{ hari.tanggal }}
                                </td>
                                <td class="px-4 py-2">{{ job.keterangan }}</td>
                                <td class="px-4 py-2 text-right">{{ formatRupiah(job.tonase) }}</td>
                                <td class="px-4 py-2 text-right">Rp {{ formatRupiah(job.tarif) }}</td>
                                <td class="px-4 py-2 text-right">Rp {{ formatRupiah(job.total) }}</td>
                                <td class="px-4 py-2 text-right" :class="job.bon > 0 ? 'text-red-600' : 'text-gray-400'">
                                    {{ job.bon > 0 ? '- Rp ' + formatRupiah(job.bon) : '-' }}
                                </td>
                            </tr>
                        </tbody>

                        <tfoot class="bg-gray-50">
                            <tr>
                                <td class="px-4 py-2 font-bold" colspan="4">Total {{ kuli.nama }}</td>
                                <td class="px-4 py-2 text-right font-bold">Rp {{ formatRupiah(kuli.totalUpah) }}</td>
                                <td class="px-4 py-2 text-right font-bold text-red-600">{{ kuli.totalBon > 0 ? '- Rp ' + formatRupiah(kuli.totalBon) : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2 font-bold" colspan="5">Gaji bersih (upah - bon)</td>
                                <td class="px-4 py-2 text-right font-bold text-green-700">Rp {{ formatRupiah(kuli.gajiBersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const gajiData = ref({});
const dariTanggal = ref('');
const sampaiTanggal = ref('');

const fetchGaji = async () => {
    try {
        const response = await axios.get('/api/gaji-kuli');
        gajiData.value = response.data.data;
    } catch (error) {
        console.error("Gagal mengambil data laporan", error);
    }
};

const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');

const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID').format(angka);
};

const resetFilter = () => {
    dariTanggal.value = '';
    sampaiTanggal.value = '';
};

// 1) Ratakan data bertingkat (tanggal -> kuli -> pekerjaan) menjadi array biasa,
//    lalu terapkan filter periode.
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((perKuli) => {
        Object.values(perKuli).forEach((kuli) => {
            Object.values(kuli.daftar_pekerjaan).forEach((job) => {
                flat.push({
                    ...job,
                    tanggal: formatTanggal(job.tanggal),
                    tonase: Number(job.tonase) || 0,
                    tarif: Number(job.tarif) || 0,
                    total: Number(job.total) || 0,
                    bon: Number(job.bon) || 0,
                });
            });
        });
    });

    return flat.filter((job) => {
        if (dariTanggal.value && job.tanggal < dariTanggal.value) return false;
        if (sampaiTanggal.value && job.tanggal > sampaiTanggal.value) return false;
        return true;
    });
});

// 2) Kelompokkan per kuli (nama dinormalisasi supaya "Hengky" dan "hengky " dianggap sama),
//    lalu per tanggal. Gaji tiap kuli hanya dihitung dari hari ia benar-benar bekerja.
const laporanPerKuli = computed(() => {
    const peta = {};

    semuaPekerjaan.value.forEach((job) => {
        const key = job.nama_kuli.trim().toLowerCase();
        if (!peta[key]) {
            peta[key] = { key, nama: job.nama_kuli.trim(), pekerjaan: [] };
        }
        peta[key].pekerjaan.push(job);
    });

    return Object.values(peta)
        .map((kuli) => {
            const perTanggalMap = {};
            kuli.pekerjaan
                .sort((a, b) => a.tanggal.localeCompare(b.tanggal) || a.id - b.id)
                .forEach((job) => {
                    (perTanggalMap[job.tanggal] ||= []).push(job);
                });

            const perTanggal = Object.entries(perTanggalMap).map(([tanggal, pekerjaan]) => ({
                tanggal,
                pekerjaan,
            }));

            const totalUpah = kuli.pekerjaan.reduce((n, j) => n + j.total, 0);
            const totalBon = kuli.pekerjaan.reduce((n, j) => n + j.bon, 0);

            return {
                key: kuli.key,
                nama: kuli.nama,
                perTanggal,
                hariKerja: perTanggal.length,
                totalTonase: kuli.pekerjaan.reduce((n, j) => n + j.tonase, 0),
                totalUpah,
                totalBon,
                gajiBersih: totalUpah - totalBon,
            };
        })
        .sort((a, b) => a.nama.localeCompare(b.nama));
});

const totalSemua = computed(() =>
    laporanPerKuli.value.reduce((n, kuli) => n + kuli.totalUpah, 0)
);
const totalBonSemua = computed(() =>
    laporanPerKuli.value.reduce((n, kuli) => n + kuli.totalBon, 0)
);
const gajiBersihSemua = computed(() => totalSemua.value - totalBonSemua.value);

onMounted(() => {
    fetchGaji();
});
</script>