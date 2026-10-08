<template>
    <div class="page-container">
        <div class="header-action">
            <div>
                <h2>History Perjalanan Mobil</h2>
                <p class="subtitle">Plat Nomor: <span class="badge-plat">{{ platNomor }}</span></p>
            </div>
            
        </div>

        <div class="table-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Tujuan</th>
                        <th>Driver / Sopir</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dummy history, nanti bisa disambungkan ke database juga -->
                    <tr>
                        <td>2026-10-01</td>
                        <td>Palembang - Jakarta</td>
                        <td>Hengky</td>
                        <td>Pengiriman barang logistik</td>
                    </tr>
                    <tr>
                        <td>2026-10-05</td>
                        <td>Palembang - Jambi</td>
                        <td>Hengky</td>
                        <td>Distribusi rutin</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { useRoute } from 'vue-router';
import { computed } from 'vue';

const route = useRoute();
// Mengambil plat nomor dari parameter URL (contoh: ?plat=BG 1234 4567)
const platNomor = computed(() => route.query.plat || 'Tidak Diketahui');
</script>

<style scoped>
.page-container { padding: 20px; }
.header-action { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.subtitle { color: #64748b; margin-top: 5px; }
.badge-plat { background-color: #e2e8f0; padding: 2px 8px; border-radius: 4px; font-weight: bold; color: #1e293b; }
.btn-back { background-color: #64748b; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 0.9em; }
.btn-back:hover { background-color: #475569; }

.table-container { background-color: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
.table-custom { width: 100%; border-collapse: collapse; text-align: left; }
.table-custom th, .table-custom td { padding: 15px; border-bottom: 1px solid #e2e8f0; }
.table-custom th { background-color: #f8fafc; font-weight: bold; color: #475569; }
</style>