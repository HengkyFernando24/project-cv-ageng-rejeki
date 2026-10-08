<template>
    <div class="page-container">
        <div class="header-action">
            <div>
                <h2>Rekap Servis Kendaraan</h2>
                <p class="subtitle">Plat Nomor: <span class="badge-plat">{{ platNomor }}</span></p>
            </div>
            
        </div>

        <div class="table-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Tanggal Servis</th>
                        <th>Jenis Servis / Perbaikan</th>
                        <th>Bengkel</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dummy rekap servis -->
                    <tr>
                        <td>2026-09-15</td>
                        <td>Ganti Oli & Filter</td>
                        <td>Bengkel Maju Lancar</td>
                        <td>Rp 350.000</td>
                    </tr>
                    <tr>
                        <td>2026-08-10</td>
                        <td>Ganti Ban Depan</td>
                        <td>Shop & Drive</td>
                        <td>Rp 1.200.000</td>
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
// Mengambil plat nomor dari parameter URL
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