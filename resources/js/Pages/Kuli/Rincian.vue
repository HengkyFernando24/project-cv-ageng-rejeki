<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header no-print">
            <div class="header-text">
                <h1>Rincian Pekerjaan &amp; Upah Kuli</h1>
                <p>
                    Semua pekerjaan kuli yang diinput di tab Gaji Kuli otomatis
                    masuk ke sini, dikelompokkan per bulan dan per tanggal.
                </p>
            </div>
            <div class="header-actions">
    <button
        class="btn-secondary btn-refresh"
        @click="muatData()"
        :disabled="memuat"
    >
                    <svg
                        class="ico"
                        :class="{ spin: memuat }"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                        <path d="M21 4v5h-5" />
                    </svg>
                    Segarkan
                </button>
                 <button
        class="btn-secondary btn-excel"
        @click="exportExcel"
        :disabled="pekerjaanTampil.length === 0"
    >
                    <svg
                        class="ico"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M12 3v12" />
                        <path d="M7 11l5 5 5-5" />
                        <path d="M5 21h14" />
                    </svg>
                    Export Excel
                </button>
                <button
                    class="btn-primary"
                    @click="cetak"
                    :disabled="pekerjaanTampil.length === 0"
                >
                    <svg
                        class="ico"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M6 9V3h12v6" />
                        <rect x="4" y="9" width="16" height="8" rx="2" />
                        <path d="M7 14h10v7H7z" />
                    </svg>
                    Cetak
                </button>
            </div>
        </header>

        <!-- Filter: tahun, pekerjaan, bulan -->
        <section class="filter-card no-print">
            <div class="filter-bar">
                <div class="filter-field">
                    <label for="f-tahun">Tahun</label>
                    <select id="f-tahun" v-model.number="filterTahun">
                        <option v-for="t in tahunTersedia" :key="t" :value="t">
                            {{ t }}
                        </option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="f-pekerjaan">Pekerjaan</label>
                    <select
                        id="f-pekerjaan"
                        v-model="jenisDipilih"
                        class="select-wide"
                    >
                        <option value="semua">Semua Pekerjaan</option>
                        <option
                            v-for="j in daftarJenis"
                            :key="j.kunci"
                            :value="j.kunci"
                        >
                            {{ j.nama }}
                        </option>
                    </select>
                </div>
                <div class="month-chips" role="group" aria-label="Pilih bulan">
                    <button
                        type="button"
                        class="month-chip"
                        :class="{ active: filterBulan === 0 }"
                        @click="filterBulan = 0"
                    >
                        Semua
                        <span class="chip-count">{{ jumlahPerBulan[0] }}</span>
                    </button>
                    <button
                        v-for="(nama, i) in BULAN_SINGKAT"
                        :key="i"
                        type="button"
                        class="month-chip"
                        :class="{
                            active: filterBulan === i + 1,
                            empty: jumlahPerBulan[i + 1] === 0,
                        }"
                        :title="NAMA_BULAN[i] + ' ' + filterTahun"
                        @click="filterBulan = i + 1"
                    >
                        {{ nama }}
                        <span v-if="jumlahPerBulan[i + 1]" class="chip-count">{{
                            jumlahPerBulan[i + 1]
                        }}</span>
                    </button>
                </div>
            </div>
            <p class="filter-info">
                Menampilkan <strong>{{ ringkas.jumlah }}</strong> pekerjaan pada
                <strong>{{ ringkas.hari }}</strong> hari kerja di
                <strong>{{ labelPeriode }}</strong> untuk
                <strong>{{ labelJenis }}</strong
                >, diurutkan dari tanggal terlama ke terbaru.
                <span class="info-status">
                    <template v-if="galat">{{ galat }}</template>
                    <template v-else-if="terakhirDimuat"
                        >Diperbarui {{ terakhirDimuat }}</template
                    >
                    <template v-else>Memuat data...</template>
                </span>
            </p>
        </section>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div
                v-for="k in kartu"
                :key="k.label"
                class="stat-card"
                :class="k.kelas"
            >
                <div class="card-head">
                    <span class="card-ico">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path :d="k.ikon" />
                        </svg>
                    </span>
                    <span class="stat-label">{{ k.label }}</span>
                </div>
                <strong class="stat-value">{{ k.nilai }}</strong>
                <span v-if="k.catatan" class="stat-sub">{{ k.catatan }}</span>
            </div>
        </section>

        <div class="main-card">
            <!-- 1. Rekap per jenis pekerjaan -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rekap Per Jenis Pekerjaan · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table table-rekap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pekerjaan</th>
                                <th class="num">Frekuensi</th>
                                <th class="num">Hari Kerja</th>
                                <th class="num">Tonase</th>
                                <th class="num">Total Upah</th>
                                <th class="num">Porsi Upah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(r, i) in rekapJenis"
                                :key="r.kunci"
                                class="job-row"
                            >
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td class="font-bold">{{ r.nama }}</td>
                                <td class="num">{{ r.frekuensi }}</td>
                                <td class="num">{{ r.hari }}</td>
                                <td class="num">
                                    <span class="link-blue">{{
                                        r.tonase > 0
                                            ? angka(r.tonase) + " Kg"
                                            : "-"
                                    }}</span>
                                </td>
                                <td class="font-bold text-green num">
                                    {{ rupiah(r.upah) }}
                                </td>
                                <td class="num">{{ pct(r.porsi) }}</td>
                            </tr>
                            <tr v-if="rekapJenis.length === 0">
                                <td colspan="7" class="empty-state">
                                    {{
                                        siap
                                            ? "Belum ada data pekerjaan pada periode ini."
                                            : "Memuat data..."
                                    }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="rekapJenis.length">
                            <tr>
                                <td colspan="2" class="tfoot-label">
                                    Total {{ labelPeriode }}
                                </td>
                                <td class="num">{{ ringkas.jumlah }}</td>
                                <td class="num">{{ ringkas.hari }}</td>
                                <td class="num">
                                    {{ angka(ringkas.tonase) }} Kg
                                </td>
                                <td class="num text-green">
                                    {{ rupiah(ringkas.upah) }}
                                </td>
                                <td class="num">
                                    {{ ringkas.upah > 0 ? "100%" : "-" }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 2. Rincian per bulan, per tanggal -->
            <div
                v-for="bulan in rincianPerBulan"
                :key="bulan.key"
                class="table-wrapper tw-rincian"
            >
                <div class="table-title title-split">
                    <span>Rincian Pekerjaan · {{ bulan.label }}</span>
                    <span class="title-meta"
                        >{{ bulan.hari.length }} hari kerja,
                        {{ bulan.jenisPekerjaan }} jenis pekerjaan</span
                    >
                </div>
                <div class="table-responsive">
                    <table class="history-table table-rincian">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Pekerjaan</th>
                                <th>Keterangan</th>
                                <th class="num">Tonase</th>
                                <th class="num">Tarif / Kg</th>
                                <th class="num">Total Upah</th>
                            </tr>
                        </thead>
                        <tbody
                            v-for="hari in bulan.hari"
                            :key="hari.tanggal"
                            class="day-group"
                        >
                            <tr class="day-row">
                                <td colspan="6">
                                    <span class="day-label">
                                        <svg
                                            class="ico"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <circle cx="12" cy="12" r="9" />
                                            <polyline
                                                points="12 7 12 12 15 14"
                                            />
                                        </svg>
                                        {{ hari.label }}
                                    </span>
                                    <span class="day-count"
                                        >{{
                                            hari.pekerjaan.length
                                        }}
                                        pekerjaan</span
                                    >
                                </td>
                            </tr>
                            <tr
                                v-for="(job, i) in hari.pekerjaan"
                                :key="job.id ?? hari.tanggal + '-' + i"
                                class="job-row"
                            >
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td class="font-bold">{{ job.pekerjaan }}</td>
                                <td>{{ job.keterangan || "-" }}</td>
                                <td class="num">
                                    <span class="link-blue">{{
                                        job.tonase > 0
                                            ? angka(job.tonase) + " Kg"
                                            : "-"
                                    }}</span>
                                </td>
                                <td class="num text-muted">
                                    {{ rupiah(job.tarif)
                                    }}<template v-if="!(job.tonase > 0)">
                                        (tetap)</template
                                    >
                                </td>
                                <td class="font-bold text-green num">
                                    {{ rupiah(job.total) }}
                                </td>
                            </tr>
                            <tr class="subtotal-row">
                                <td colspan="3" class="tfoot-label">
                                    Subtotal
                                    {{ hari.pekerjaan.length }} pekerjaan
                                </td>
                                <td class="num">
                                    {{ angka(hari.totalTonase) }} Kg
                                </td>
                                <td></td>
                                <td class="num">
                                    {{ rupiah(hari.totalUpah) }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="tfoot-label">
                                    Total {{ bulan.label }}
                                </td>
                                <td class="num">
                                    {{ angka(bulan.totalTonase) }} Kg
                                </td>
                                <td></td>
                                <td class="num text-green">
                                    {{ rupiah(bulan.totalUpah) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div v-if="rincianPerBulan.length === 0" class="table-wrapper">
                <div class="table-title">
                    Rincian Pekerjaan · {{ labelPeriode }}
                </div>
                <div class="empty-state">
                    {{
                        siap
                            ? "Tidak ada pekerjaan pada periode ini. Data muncul setelah pekerjaan kuli diinput di tab Gaji Kuli."
                            : "Memuat data..."
                    }}
                </div>
            </div>

            <div class="footer-note">
                <svg
                    class="ico"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path
                        d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"
                    />
                    <path
                        d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"
                    />
                </svg>
                <span
                    >Data diambil dari input Gaji Kuli. Halaman ini memuat ulang
                    otomatis saat ada input baru, saat tab dibuka kembali, dan
                    tiap 30 detik. Pekerjaan dengan tonase dihitung tonase ×
                    tarif per Kg, sedangkan pekerjaan tanpa tonase memakai tarif
                    tetap. Total upah di sini belum dipotong bon.</span
                >
            </div>

            <!-- Rekap Histori: ringkasan, analisa, tabel, dan grafik -->
            <div class="rk-panel">
                <div class="rk-banner">
                    <div class="rk-banner-kiri">
                        <h3>Rekap Upah Kuli</h3>
                        <p>{{ labelJenis }} / {{ labelPeriode }}</p>
                    </div>
                    <div class="rk-banner-kanan">
                        <span class="rk-status st-info"
                            >{{ ringkas.hari }} hari kerja</span
                        >
                        <p v-if="ringkas.jumlah">
                            {{ ringkas.jumlah }} pekerjaan ·
                            {{ ringkas.jenis }} jenis ·
                            {{ angka(ringkas.tonase) }} Kg
                        </p>
                    </div>
                </div>

                <!-- BAGIAN ATAS -->
                <div class="rk-isi">
                    <!-- A. Persamaan: Upah Borongan + Upah Tetap = Total Upah -->
                    <div class="rk-row rk-persamaan">
                        <div class="rk-kpi k-pend">
                            <span class="rk-kpi-label">Upah Borongan</span>
                            <strong>{{ rupiah(ringkas.upahBorong) }}</strong>
                            <small
                                >Tonase × tarif per Kg ({{
                                    ringkas.jumlah - ringkas.jumlahTetap
                                }}
                                pekerjaan)</small
                            >
                        </div>
                        <span class="rk-op">+</span>
                        <div class="rk-kpi k-servis">
                            <span class="rk-kpi-label">Upah Tetap</span>
                            <strong>{{ rupiah(ringkas.upahTetap) }}</strong>
                            <small
                                >Pekerjaan tanpa tonase ({{
                                    ringkas.jumlahTetap
                                }}
                                pekerjaan)</small
                            >
                        </div>
                        <span class="rk-op">=</span>
                        <div class="rk-kpi k-untung">
                            <span class="rk-kpi-label">Total Upah</span>
                            <strong>{{ rupiah(ringkas.upah) }}</strong>
                            <small>Sebelum dipotong bon</small>
                        </div>
                    </div>

                    <!-- B. Batang tegak per bulan + info analisa -->
                    <div class="rk-row rk-dua">
                        <div class="chart-box chart-vertikal">
                            <div class="chart-title">
                                Upah Per Bulan · {{ filterTahun }}
                            </div>
                            <svg
                                class="vsvg"
                                viewBox="0 0 560 205"
                                role="img"
                                :aria-label="
                                    'Total upah kuli per bulan tahun ' +
                                    filterTahun
                                "
                            >
                                <line
                                    x1="8"
                                    y1="170"
                                    x2="552"
                                    y2="170"
                                    stroke="#94a3b8"
                                    stroke-width="2"
                                />
                                <g v-for="(b, i) in grafikBulan" :key="b.m">
                                    <rect
                                        :x="14 + i * 44"
                                        :y="170 - b.tinggi * 120"
                                        width="34"
                                        :height="b.tinggi * 120"
                                        :fill="b.aktif ? '#2563eb' : '#93c5fd'"
                                        rx="3"
                                    />
                                    <text
                                        v-if="b.nilai > 0"
                                        :x="31 + i * 44"
                                        :y="170 - b.tinggi * 120 - 6"
                                        text-anchor="middle"
                                        font-size="11"
                                        font-weight="800"
                                        fill="#0f172a"
                                    >
                                        {{ b.singkat }}
                                    </text>
                                    <text
                                        :x="31 + i * 44"
                                        y="190"
                                        text-anchor="middle"
                                        font-size="11"
                                        font-weight="700"
                                        fill="#475569"
                                    >
                                        {{ b.label }}
                                    </text>
                                </g>
                            </svg>
                            <div class="vbar-legend">
                                <span class="legend-item"
                                    ><i
                                        class="legend-dot"
                                        style="background: #2563eb"
                                    ></i
                                    >{{
                                        filterBulan === 0
                                            ? "Semua bulan"
                                            : "Bulan dipilih"
                                    }}</span
                                >
                                <span
                                    v-if="filterBulan !== 0"
                                    class="legend-item"
                                    ><i
                                        class="legend-dot"
                                        style="background: #93c5fd"
                                    ></i
                                    >Bulan lain</span
                                >
                            </div>
                        </div>

                        <div class="rk-wawasan">
                            <div
                                v-for="w in wawasan"
                                :key="w.label"
                                class="rk-info"
                                :class="w.kelas"
                            >
                                <span class="rk-info-label">{{ w.label }}</span>
                                <strong>{{ w.nilai }}</strong>
                                <div
                                    v-if="w.bar !== undefined"
                                    class="rk-gauge"
                                >
                                    <i :style="{ width: w.bar + '%' }"></i>
                                </div>
                                <small>{{ w.ket }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BAGIAN BAWAH -->
                <div class="rk-isi rk-isi-hal2">
                    <div class="rk-row rk-dua rk-bawah">
                        <div class="rk-kiri">
                            <div v-if="sorot.length" class="rk-sorot">
                                <div
                                    v-for="x in sorot"
                                    :key="x.jenis"
                                    class="rk-chip-sorot"
                                    :class="x.kelas"
                                >
                                    {{ x.jenis }}
                                    <b>{{ x.teks }}</b>
                                </div>
                            </div>
                            <div class="rk-tbl">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Bulan</th>
                                            <th>Hari Kerja</th>
                                            <th>Pekerjaan</th>
                                            <th>Tonase</th>
                                            <th>Total Upah</th>
                                            <th>Rata-rata / Hari</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="b in rekapBulan"
                                            :key="b.m"
                                            :class="{
                                                'rk-aktif': filterBulan === b.m,
                                            }"
                                        >
                                            <td class="rk-nama">
                                                {{ b.nama }}
                                            </td>
                                            <td>{{ b.hari || "-" }}</td>
                                            <td>{{ b.jumlah || "-" }}</td>
                                            <td>
                                                {{
                                                    b.tonase > 0
                                                        ? angka(b.tonase) +
                                                          " Kg"
                                                        : "-"
                                                }}
                                            </td>
                                            <td class="t-untung">
                                                {{
                                                    b.upah > 0
                                                        ? rupiah(b.upah)
                                                        : "-"
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    b.hari
                                                        ? rupiah(b.rata)
                                                        : "-"
                                                }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>Total {{ filterTahun }}</td>
                                            <td>{{ totalTahun.hari }}</td>
                                            <td>{{ totalTahun.jumlah }}</td>
                                            <td>
                                                {{
                                                    angka(totalTahun.tonase)
                                                }}
                                                Kg
                                            </td>
                                            <td class="t-untung">
                                                {{ rupiah(totalTahun.upah) }}
                                            </td>
                                            <td>
                                                {{
                                                    totalTahun.hari
                                                        ? rupiah(
                                                              totalTahun.upah /
                                                                  totalTahun.hari,
                                                          )
                                                        : "-"
                                                }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="rk-kanan">
                            <div
                                v-for="g in grafikJenis"
                                :key="g.judul"
                                class="chart-box"
                            >
                                <div class="chart-title">{{ g.judul }}</div>
                                <div
                                    v-for="b in g.baris"
                                    :key="b.kunci"
                                    class="hbar-row"
                                >
                                    <span class="hbar-name" :title="b.nama">{{
                                        b.nama
                                    }}</span>
                                    <div class="hbar-track">
                                        <div
                                            v-if="b.lebar > 0"
                                            class="hbar-fill"
                                            :class="[
                                                g.warna,
                                                { dalam: b.dalam },
                                            ]"
                                            :style="{ width: b.lebar + '%' }"
                                        >
                                            <span
                                                v-if="b.dalam"
                                                class="hbar-val"
                                                >{{ b.teks }}</span
                                            >
                                        </div>
                                        <span
                                            v-if="!b.dalam"
                                            class="hbar-val"
                                            >{{ b.teks }}</span
                                        >
                                    </div>
                                </div>
                                <div
                                    v-if="g.baris.length === 0"
                                    class="chart-kosong"
                                >
                                    {{
                                        siap
                                            ? "Belum ada data."
                                            : "Memuat data..."
                                    }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rk-catatan">
                        <span class="legend-item"
                            ><i class="legend-dot c-pend"></i>Upah
                            borongan</span
                        >
                        <span class="legend-item"
                            ><i class="legend-dot c-servis"></i>Upah tetap</span
                        >
                        <span class="legend-item"
                            ><i class="legend-dot c-bersih"></i>Total upah</span
                        >
                        <span class="rk-catatan-teks"
                            >Grafik per pekerjaan menampilkan maksimal 8 jenis
                            pekerjaan teratas.</span
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from "vue";
import axios from "axios";

const NAMA_BULAN = [
    "Januari",
    "Februari",
    "Maret",
    "April",
    "Mei",
    "Juni",
    "Juli",
    "Agustus",
    "September",
    "Oktober",
    "November",
    "Desember",
];
const BULAN_SINGKAT = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "Mei",
    "Jun",
    "Jul",
    "Agu",
    "Sep",
    "Okt",
    "Nov",
    "Des",
];

// ===== Data mentah dari server =====
const gajiData = ref({});
const siap = ref(false);
const memuat = ref(false);
const galat = ref("");
const terakhirDimuat = ref("");

const muatData = async () => {
    if (memuat.value) return;
    memuat.value = true;
    try {
        const response = await axios.get("/api/gaji-kuli");
        gajiData.value = response.data?.data || {};
        galat.value = "";
        terakhirDimuat.value = new Date().toLocaleTimeString("id-ID", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
        });
        siap.value = true;
    } catch (e) {
        console.error("Gagal memuat rincian kuli:", e);
        galat.value = "Gagal memuat data. Coba klik Segarkan.";
    } finally {
        memuat.value = false;
    }
};

// ===== Pembantu =====
const norm = (v) =>
    (v || "").toString().toLowerCase().replace(/\s+/g, " ").trim();
const num = (v) => Number(v) || 0;
const potongTanggal = (t) => (t || "").toString().slice(0, 10);
const rupiah = (v) =>
    new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(num(v));
const angka = (v) => num(v).toLocaleString("id-ID");
const pct = (v) =>
    `${num(v).toLocaleString("id-ID", { maximumFractionDigits: 1 })}%`;
const singkatRp = (v) =>
    v >= 1e6
        ? `${(v / 1e6).toLocaleString("id-ID", { maximumFractionDigits: 1 })} jt`
        : angka(v);
const periodeDari = (tgl) => {
    const s = (tgl || "").toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};
// Buat Date lokal dari "YYYY-MM-DD" (hindari geser zona waktu)
const toDate = (tgl) => {
    const [y, m, d] = tgl.split("-").map(Number);
    return new Date(y, m - 1, d);
};
const labelHari = (tgl) =>
    new Intl.DateTimeFormat("id-ID", {
        weekday: "long",
        day: "2-digit",
        month: "long",
        year: "numeric",
    }).format(toDate(tgl));

// Ratakan data (tanggal -> daftar_pekerjaan) menjadi array pekerjaan
const semuaPekerjaan = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((hari) => {
        (hari.daftar_pekerjaan || []).forEach((job) => {
            const tanggal = potongTanggal(job.tanggal);
            if (!tanggal) return;
            const p = periodeDari(tanggal);
            const nama = String(job.pekerjaan ?? "").trim();
            flat.push({
                ...job,
                pekerjaan: nama,
                kunci: norm(nama),
                tanggal,
                y: p.y,
                m: p.m,
                tonase: num(job.tonase),
                tarif: num(job.tarif),
                total: num(job.total),
            });
        });
    });
    return flat;
});

// ===== Filter tahun, bulan, pekerjaan =====
const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan dalam tahun itu
const jenisDipilih = ref("semua");
let periodeSudahDiatur = false;

// Saat data pertama tiba, langsung buka bulan terbaru yang ada isinya
watch(gajiData, () => {
    if (periodeSudahDiatur || !siap.value) return;
    periodeSudahDiatur = true;
    const tanggal = semuaPekerjaan.value.map((j) => j.tanggal).sort();
    if (tanggal.length) {
        const p = periodeDari(tanggal[tanggal.length - 1]);
        if (p.y) {
            filterTahun.value = p.y;
            filterBulan.value = p.m;
        }
    }
});

const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    semuaPekerjaan.value.forEach((j) => {
        if (j.y) s.add(j.y);
    });
    return [...s].sort((a, b) => b - a);
});

const daftarJenis = computed(() => {
    const m = new Map();
    semuaPekerjaan.value.forEach((j) => {
        if (j.kunci && !m.has(j.kunci)) m.set(j.kunci, j.pekerjaan);
    });
    return [...m.entries()]
        .map(([kunci, nama]) => ({ kunci, nama }))
        .sort((a, b) => a.nama.localeCompare(b.nama));
});

const cocokJenis = (j) =>
    jenisDipilih.value === "semua" || j.kunci === jenisDipilih.value;

// Jumlah catatan per bulan pada tahun terpilih; indeks 0 = seluruh tahun
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    semuaPekerjaan.value.filter(cocokJenis).forEach((j) => {
        if (j.y === filterTahun.value && j.m >= 1 && j.m <= 12) {
            arr[j.m]++;
            arr[0]++;
        }
    });
    return arr;
});

const labelPeriode = computed(() =>
    filterBulan.value === 0
        ? `Semua Bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`,
);
const labelJenis = computed(() =>
    jenisDipilih.value === "semua"
        ? "Semua Pekerjaan"
        : daftarJenis.value.find((j) => j.kunci === jenisDipilih.value)?.nama ||
          "Pekerjaan",
);

const urut = (list) =>
    [...list].sort((a, b) => {
        if (a.tanggal !== b.tanggal) return a.tanggal < b.tanggal ? -1 : 1;
        return a.pekerjaan.localeCompare(b.pekerjaan) || num(a.id) - num(b.id);
    });

const pekerjaanTampil = computed(() =>
    urut(
        semuaPekerjaan.value.filter(
            (j) =>
                j.y === filterTahun.value &&
                (filterBulan.value === 0 || j.m === filterBulan.value) &&
                cocokJenis(j),
        ),
    ),
);

// Kelompokkan: bulan -> tanggal -> pekerjaan
const rincianPerBulan = computed(() => {
    const bulanMap = {};
    pekerjaanTampil.value.forEach((job) => {
        const keyBulan = job.tanggal.substring(0, 7);
        ((bulanMap[keyBulan] ||= {})[job.tanggal] ||= []).push(job);
    });
    return Object.keys(bulanMap)
        .sort()
        .map((keyBulan) => {
            const hari = Object.keys(bulanMap[keyBulan])
                .sort()
                .map((tanggal) => {
                    const pekerjaan = bulanMap[keyBulan][tanggal];
                    return {
                        tanggal,
                        label: labelHari(tanggal),
                        pekerjaan,
                        totalTonase: pekerjaan.reduce(
                            (n, j) => n + j.tonase,
                            0,
                        ),
                        totalUpah: pekerjaan.reduce((n, j) => n + j.total, 0),
                    };
                });
            const p = periodeDari(keyBulan + "-01");
            const jenis = new Set(
                hari.flatMap((h) => h.pekerjaan.map((j) => j.kunci)),
            );
            return {
                key: keyBulan,
                label: `${NAMA_BULAN[p.m - 1]} ${p.y}`,
                hari,
                jenisPekerjaan: jenis.size,
                totalTonase: hari.reduce((n, h) => n + h.totalTonase, 0),
                totalUpah: hari.reduce((n, h) => n + h.totalUpah, 0),
            };
        });
});

// ===== Ringkasan =====
const ringkas = computed(() => {
    const l = pekerjaanTampil.value;
    const jumlah = (fn) => l.reduce((a, j) => a + fn(j), 0);
    const hari = new Set(l.map((j) => j.tanggal)).size;
    const upah = jumlah((j) => j.total);
    const tonase = jumlah((j) => j.tonase);
    const upahBorong = l
        .filter((j) => j.tonase > 0)
        .reduce((a, j) => a + j.total, 0);
    return {
        jumlah: l.length,
        hari,
        bulan: new Set(l.map((j) => j.tanggal.slice(0, 7))).size,
        jenis: new Set(l.map((j) => j.kunci)).size,
        tonase,
        upah,
        upahBorong,
        upahTetap: upah - upahBorong,
        jumlahTetap: l.filter((j) => !(j.tonase > 0)).length,
        rataHari: hari ? upah / hari : 0,
        tarifEfektif: tonase > 0 ? upahBorong / tonase : 0,
    };
});

// Ikon kartu (satu path per ikon)
const IKON = {
    hari: "M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M12 7v5l3 2",
    jumlah: "M8 6h13 M8 12h13 M8 18h13 M3 6h.01 M3 12h.01 M3 18h.01",
    tonase: "M21 8l-9-5-9 5 9 5z M3 8v8l9 5 9-5V8 M12 13v8",
    rata: "M3 17l6-6 4 4 8-8 M15 7h6v6",
    upah: "M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z",
};

const kartu = computed(() => {
    const r = ringkas.value;
    return [
        {
            label: "Total Hari Kerja",
            nilai: `${r.hari} Hari`,
            catatan: `${r.bulan} bulan`,
            kelas: "kt-hari",
            ikon: IKON.hari,
        },
        {
            label: "Jumlah Pekerjaan",
            nilai: `${r.jumlah} Pekerjaan`,
            catatan: `${r.jenis} jenis pekerjaan`,
            kelas: "kt-jumlah",
            ikon: IKON.jumlah,
        },
        {
            label: "Total Tonase",
            nilai: `${angka(r.tonase)} Kg`,
            catatan: `${(r.tonase / 1000).toLocaleString("id-ID", { maximumFractionDigits: 1 })} ton`,
            kelas: "kt-tonase",
            ikon: IKON.tonase,
        },
        {
            label: "Rata-rata Upah / Hari",
            nilai: rupiah(r.rataHari),
            catatan: "Total upah dibagi hari kerja",
            kelas: "kt-rata",
            ikon: IKON.rata,
        },
        {
            label: "Total Upah",
            nilai: rupiah(r.upah),
            catatan: "Sebelum dipotong bon",
            kelas: "kt-upah",
            ikon: IKON.upah,
        },
    ];
});

// ===== Rekap per jenis pekerjaan =====
const rekapJenis = computed(() => {
    const peta = {};
    pekerjaanTampil.value.forEach((j) => {
        const r = (peta[j.kunci] ||= {
            kunci: j.kunci,
            nama: j.pekerjaan || "-",
            frekuensi: 0,
            tanggal: new Set(),
            tonase: 0,
            upah: 0,
        });
        r.frekuensi += 1;
        r.tanggal.add(j.tanggal);
        r.tonase += j.tonase;
        r.upah += j.total;
    });
    const totalUpah = ringkas.value.upah;
    return Object.values(peta)
        .map((r) => ({
            ...r,
            hari: r.tanggal.size,
            porsi: totalUpah > 0 ? (r.upah / totalUpah) * 100 : 0,
        }))
        .sort((a, b) => b.upah - a.upah);
});

// ===== Rekap per bulan (seluruh tahun terpilih, ikut filter pekerjaan) =====
const dataTahun = computed(() =>
    semuaPekerjaan.value.filter(
        (j) => j.y === filterTahun.value && cocokJenis(j),
    ),
);

const rekapBulan = computed(() =>
    NAMA_BULAN.map((nama, i) => {
        const l = dataTahun.value.filter((j) => j.m === i + 1);
        const hari = new Set(l.map((j) => j.tanggal)).size;
        const upah = l.reduce((a, j) => a + j.total, 0);
        return {
            m: i + 1,
            nama,
            hari,
            jumlah: l.length,
            tonase: l.reduce((a, j) => a + j.tonase, 0),
            upah,
            rata: hari ? upah / hari : 0,
        };
    }),
);

const totalTahun = computed(() => ({
    hari: rekapBulan.value.reduce((a, b) => a + b.hari, 0),
    jumlah: rekapBulan.value.reduce((a, b) => a + b.jumlah, 0),
    tonase: rekapBulan.value.reduce((a, b) => a + b.tonase, 0),
    upah: rekapBulan.value.reduce((a, b) => a + b.upah, 0),
}));

const grafikBulan = computed(() => {
    const maks = Math.max(...rekapBulan.value.map((b) => b.upah), 1);
    return rekapBulan.value.map((b) => ({
        m: b.m,
        label: BULAN_SINGKAT[b.m - 1],
        nilai: b.upah,
        singkat: singkatRp(b.upah),
        tinggi: b.upah === 0 ? 0 : Math.max(b.upah / maks, 0.04),
        aktif: filterBulan.value === 0 || filterBulan.value === b.m,
    }));
});

// ===== Analisa =====
// Pembanding: bulan sebelumnya (atau tahun sebelumnya kalau memilih "Semua Bulan"), filter pekerjaan sama
const pembanding = computed(() => {
    let y = filterTahun.value,
        m = filterBulan.value;
    if (m === 0) y -= 1;
    else if (m === 1) {
        y -= 1;
        m = 12;
    } else m -= 1;
    const l = semuaPekerjaan.value.filter(
        (j) => j.y === y && (m === 0 || j.m === m) && cocokJenis(j),
    );
    return {
        label: m === 0 ? `${y}` : `${NAMA_BULAN[m - 1]} ${y}`,
        upah: l.reduce((a, j) => a + j.total, 0),
        ada: l.length > 0,
    };
});

const perubahan = computed(() => {
    const b = pembanding.value;
    if (!b.ada) return null;
    const sel = ringkas.value.upah - b.upah;
    return {
        sel,
        naik: sel >= 0,
        label: b.label,
        persen: b.upah !== 0 ? (sel / Math.abs(b.upah)) * 100 : null,
    };
});

const wawasan = computed(() => {
    const r = ringkas.value,
        p = perubahan.value;
    const ada = r.jumlah > 0;
    const porsiBorong = r.upah > 0 ? (r.upahBorong / r.upah) * 100 : 0;
    return [
        {
            label: "Rata-rata Upah / Hari",
            nilai: ada ? rupiah(r.rataHari) : "-",
            ket: ada ? `Dari ${r.hari} hari kerja` : "Belum ada data",
            kelas: ada ? "i-biru" : "i-abu",
        },
        {
            label: "Tarif Efektif / Kg",
            nilai: r.tonase > 0 ? rupiah(Math.round(r.tarifEfektif)) : "-",
            ket:
                r.tonase > 0
                    ? "Upah borongan dibagi total tonase"
                    : "Belum ada pekerjaan bertonase",
            kelas: r.tonase > 0 ? "i-hijau" : "i-abu",
        },
        {
            label: "Porsi Upah Borongan",
            nilai: ada ? pct(porsiBorong) : "-",
            bar: Math.min(Math.max(porsiBorong, 0), 100),
            ket: ada
                ? `Sisanya ${pct(100 - porsiBorong)} berasal dari upah tetap`
                : "Belum ada data",
            kelas: ada ? "i-biru" : "i-abu",
        },
        p
            ? {
                  label: `Dibanding ${p.label}`,
                  nilai: `${p.naik ? "▲" : "▼"} ${p.persen === null ? rupiah(Math.abs(p.sel)) : pct(Math.abs(p.persen))}`,
                  ket: `Total upah ${p.naik ? "naik" : "turun"} ${rupiah(Math.abs(p.sel))}`,
                  kelas: p.naik ? "i-hijau" : "i-kuning",
              }
            : {
                  label: "Dibanding Periode Lalu",
                  nilai: "-",
                  ket: "Belum ada data pembanding",
                  kelas: "i-abu",
              },
    ];
});

// Sorotan: pekerjaan dan hari dengan upah terbesar
const sorot = computed(() => {
    const hasil = [];
    const atas = rekapJenis.value[0];
    if (atas)
        hasil.push({
            jenis: "Pekerjaan upah terbesar",
            teks: `${atas.nama} · ${rupiah(atas.upah)}`,
            kelas: "sorot-baik",
        });
    const semuaHari = rincianPerBulan.value.flatMap((b) => b.hari);
    if (semuaHari.length) {
        const tertinggi = semuaHari.reduce((a, b) =>
            b.totalUpah > a.totalUpah ? b : a,
        );
        hasil.push({
            jenis: "Hari dengan upah tertinggi",
            teks: `${tertinggi.label} · ${rupiah(tertinggi.totalUpah)}`,
            kelas: "sorot-info",
        });
    }
    return hasil;
});

const grafikJenis = computed(() => {
    const rows = rekapJenis.value.slice(0, 8);
    const buat = (judul, kunci, warna, format) => {
        const maks = Math.max(...rows.map((r) => r[kunci]), 1);
        return {
            judul,
            warna,
            baris: rows.map((r) => {
                const lebar =
                    r[kunci] === 0 ? 0 : Math.max((r[kunci] / maks) * 100, 2);
                return {
                    kunci: r.kunci,
                    nama: r.nama,
                    nilai: r[kunci],
                    teks: format(r[kunci]),
                    lebar,
                    dalam: lebar >= 40,
                };
            }),
        };
    };
    return [
        buat("Upah Per Pekerjaan", "upah", "h-bersih", rupiah),
        buat(
            "Tonase Per Pekerjaan",
            "tonase",
            "h-pend",
            (v) => `${angka(v)} Kg`,
        ),
    ];
});

// ===== Cetak =====
const tanggalCetak = computed(() => {
    const d = new Date();
    return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`;
});

const cetak = async () => {
    const esc = (v) =>
        (v ?? "")
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    const rp = rupiah;
    const ang = angka;
    const r = ringkas.value;
    const w = wawasan.value;

    const ikon = (d, c, s = 12) =>
        `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="${d}"/></svg>`;
    const kosong = (cols, t) =>
        `<tr><td colspan="${cols}" class="kosong">${esc(t)}</td></tr>`;

    // Pembungkus tabel; body sudah berisi <tbody> sendiri
    const tabel = (judul, head, body, foot, widths = []) => `
        <div class="tt-wrap">
            <div class="tt-title"><span>${esc(judul.utama)}</span>${judul.meta ? `<span class="tt-meta">${esc(judul.meta)}</span>` : ""}</div>
            <table>
                ${widths.length ? `<colgroup>${widths.map((x) => `<col style="width:${x}%">`).join("")}</colgroup>` : ""}
                <thead><tr>${head.map((h) => `<th>${h}</th>`).join("")}</tr></thead>
                ${body}
                ${foot}
            </table>
        </div>`;

    const kop = `
        <div class="kop">
            <div>
                <h1>CV AGENG REJEKI</h1>
                <p>Rincian Pekerjaan dan Upah Kuli</p>
            </div>
            <div class="kop-r">
                <div><b>Periode:</b> ${esc(labelPeriode.value)}</div>
                <div><b>Pekerjaan:</b> ${esc(labelJenis.value)}</div>
                <div><b>Tanggal Cetak:</b> ${esc(tanggalCetak.value)}</div>
            </div>
        </div>`;

    // ===== Lima kartu ringkasan =====
    const kartuDef = [
        {
            label: "Total Hari Kerja",
            nilai: `${r.hari} Hari`,
            sub: `${r.bulan} bulan`,
            k: "k-hari",
            ic: IKON.hari,
            ic2: "#1e3a8a",
        },
        {
            label: "Jumlah Pekerjaan",
            nilai: `${r.jumlah} Pekerjaan`,
            sub: `${r.jenis} jenis pekerjaan`,
            k: "k-jumlah",
            ic: IKON.jumlah,
            ic2: "#ffffff",
        },
        {
            label: "Total Tonase",
            nilai: `${ang(r.tonase)} Kg`,
            sub: `${(r.tonase / 1000).toLocaleString("id-ID", { maximumFractionDigits: 1 })} ton`,
            k: "k-tonase",
            ic: IKON.tonase,
            ic2: "#ffffff",
        },
        {
            label: "Rata-rata Upah / Hari",
            nilai: rp(r.rataHari),
            sub: "Total upah dibagi hari kerja",
            k: "k-rata",
            ic: IKON.rata,
            ic2: "#ffffff",
        },
        {
            label: "Total Upah",
            nilai: rp(r.upah),
            sub: "Sebelum dipotong bon",
            k: "k-upah",
            ic: IKON.upah,
            ic2: "#ffffff",
        },
    ];
    const kartuHtml = kartuDef
        .map(
            (k) => `
        <div class="kc ${k.k}">
            <div class="kc-head">
                <span class="kc-ico">${ikon(k.ic, k.ic2, 11)}</span>
                <span>${esc(k.label)}</span>
            </div>
            <div class="kc-val">${esc(k.nilai)}</div>
            ${k.sub ? `<div class="kc-sub">${esc(k.sub)}</div>` : ""}
        </div>`,
        )
        .join("");

    // ===== Rekap per jenis pekerjaan =====
    const jenisRows =
        rekapJenis.value
            .map(
                (x, i) => `
        <tr>
            <td class="c">${i + 1}</td>
            <td class="c"><b>${esc(x.nama)}</b></td>
            <td class="c">${x.frekuensi}</td>
            <td class="c">${x.hari}</td>
            <td class="r">${x.tonase > 0 ? ang(x.tonase) + " Kg" : "-"}</td>
            <td class="r">${rp(x.upah)}</td>
            <td class="r">${pct(x.porsi)}</td>
        </tr>`,
            )
            .join("") ||
        kosong(7, "Belum ada data pekerjaan pada periode ini.");
    const jenisFoot = rekapJenis.value.length
        ? `
        <tfoot><tr>
            <td colspan="2" class="r">Total ${esc(labelPeriode.value)}</td>
            <td class="c">${r.jumlah}</td>
            <td class="c">${r.hari}</td>
            <td class="r">${ang(r.tonase)} Kg</td>
            <td class="r">${rp(r.upah)}</td>
            <td class="r">${r.upah > 0 ? "100%" : "-"}</td>
        </tr></tfoot>`
        : "";

    // ===== Rincian per bulan dan tanggal =====
    const bulanHtml =
        rincianPerBulan.value
            .map((b) => {
                const body = b.hari
                    .map(
                        (h) => `
            <tbody class="grup">
                <tr class="hari"><td colspan="6">${esc(h.label)} · ${h.pekerjaan.length} pekerjaan</td></tr>
                ${h.pekerjaan
                    .map(
                        (j, i) => `
                <tr>
                    <td class="c">${i + 1}</td>
                    <td class="c"><b>${esc(j.pekerjaan)}</b></td>
                    <td class="c ket">${esc(j.keterangan || "-")}</td>
                    <td class="r">${j.tonase > 0 ? ang(j.tonase) + " Kg" : "-"}</td>
                    <td class="r">${rp(j.tarif)}${j.tonase > 0 ? "" : " (tetap)"}</td>
                    <td class="r">${rp(j.total)}</td>
                </tr>`,
                    )
                    .join("")}
                <tr class="sub">
                    <td colspan="3" class="r">Subtotal ${h.pekerjaan.length} pekerjaan</td>
                    <td class="r">${ang(h.totalTonase)} Kg</td>
                    <td></td>
                    <td class="r">${rp(h.totalUpah)}</td>
                </tr>
            </tbody>`,
                    )
                    .join("");
                const foot = `
            <tfoot><tr>
                <td colspan="3" class="r">Total ${esc(b.label)}</td>
                <td class="r">${ang(b.totalTonase)} Kg</td>
                <td></td>
                <td class="r">${rp(b.totalUpah)}</td>
            </tr></tfoot>`;
                return tabel(
                    {
                        utama: "Rincian Pekerjaan · " + b.label,
                        meta: `${b.hari.length} hari kerja, ${b.jenisPekerjaan} jenis pekerjaan`,
                    },
                    [
                        "No",
                        "Pekerjaan",
                        "Keterangan",
                        "Tonase",
                        "Tarif / Kg",
                        "Total Upah",
                    ],
                    body,
                    foot,
                    [5, 22, 27, 14, 15, 17],
                );
            })
            .join("") ||
        `<div class="kosong">Tidak ada pekerjaan pada periode ini.</div>`;

    // ===== Rekap Histori: bagian atas =====
    const maks = Math.max(...grafikBulan.value.map((b) => b.nilai), 1);
    const BASE = 165,
        TMAX = 115;
    const batang = grafikBulan.value
        .map((b, i) => {
            const h = b.nilai === 0 ? 0 : Math.max((b.nilai / maks) * TMAX, 2);
            const x = 14 + i * 44;
            return `
            <rect x="${x}" y="${BASE - h}" width="34" height="${h}" rx="3" fill="${b.aktif ? "#2563eb" : "#93c5fd"}"/>
            ${b.nilai > 0 ? `<text x="${x + 17}" y="${BASE - h - 5}" text-anchor="middle" font-size="11" font-weight="800" fill="#0f172a">${esc(b.singkat)}</text>` : ""}
            <text x="${x + 17}" y="184" text-anchor="middle" font-size="11" font-weight="700" fill="#475569">${esc(b.label)}</text>`;
        })
        .join("");

    const WARNA_TEKS = {
        "i-biru": "#1d4ed8",
        "i-hijau": "#15803d",
        "i-kuning": "#b45309",
        "i-merah": "#b91c1c",
        "i-abu": "#334155",
    };
    const kartuInfo = (x) => `
        <div class="ic">
            <small>${esc(x.label)}</small>
            <strong style="color:${WARNA_TEKS[x.kelas] || "#334155"}">${esc(x.nilai)}</strong>
            ${x.bar !== undefined ? `<div class="gauge"><i style="width:${x.bar}%;background:#2563eb"></i></div>` : ""}
            <em>${esc(x.ket)}</em>
        </div>`;

    const atas = `
        <section class="blok hal">
            <div class="banner">
                <div>
                    <h2>Rekap Upah Kuli</h2>
                    <p>${esc(labelJenis.value)} / ${esc(labelPeriode.value)}</p>
                </div>
                <div class="banner-kanan">
                    <span class="pill" style="background:#0369a1">${r.hari} hari kerja</span>
                    ${r.jumlah ? `<span>${r.jumlah} pekerjaan · ${r.jenis} jenis · ${ang(r.tonase)} Kg</span>` : ""}
                </div>
            </div>

            <div class="kpi-row">
                <div class="kpi" style="background:#1d4ed8">
                    <small>Upah Borongan</small>
                    <strong>${rp(r.upahBorong)}</strong>
                    <em>Tonase × tarif per Kg (${r.jumlah - r.jumlahTetap} pekerjaan)</em>
                </div>
                <span class="op">+</span>
                <div class="kpi" style="background:#ea580c">
                    <small>Upah Tetap</small>
                    <strong>${rp(r.upahTetap)}</strong>
                    <em>Pekerjaan tanpa tonase (${r.jumlahTetap} pekerjaan)</em>
                </div>
                <span class="op">=</span>
                <div class="kpi" style="background:#16a34a">
                    <small>Total Upah</small>
                    <strong>${rp(r.upah)}</strong>
                    <em>Sebelum dipotong bon</em>
                </div>
            </div>

            <div class="atas-grid">
                <div class="box chart">
                    <div class="bt">Upah Per Bulan · ${filterTahun.value}</div>
                    <svg viewBox="0 0 560 195" preserveAspectRatio="xMidYMid meet">
                        <line x1="8" y1="${BASE}" x2="552" y2="${BASE}" stroke="#94a3b8" stroke-width="1.5"/>
                        ${batang}
                    </svg>
                    <div class="legend">
                        <span><i class="dot" style="background:#2563eb"></i>${filterBulan.value === 0 ? "Semua bulan" : "Bulan dipilih"}</span>
                        ${filterBulan.value !== 0 ? '<span><i class="dot" style="background:#93c5fd"></i>Bulan lain</span>' : ""}
                    </div>
                </div>
                <div class="info-grid">
                    ${w.map((x) => kartuInfo(x)).join("")}
                </div>
            </div>
        </section>`;

    // ===== Rekap Histori: bagian bawah =====
    const sorotHtml = sorot.value
        .map((x) => {
            const kls = x.kelas.includes("info") ? "chip-info" : "chip-good";
            return `<div class="chip ${kls}">${esc(x.jenis)}<b>${esc(x.teks)}</b></div>`;
        })
        .join("");

    const bulanRows = rekapBulan.value
        .map(
            (b) => `
        <tr${filterBulan.value === b.m ? ' class="aktif"' : ""}>
            <td class="l"><b>${esc(b.nama)}</b></td>
            <td>${b.hari || "-"}</td>
            <td>${b.jumlah || "-"}</td>
            <td>${b.tonase > 0 ? ang(b.tonase) + " Kg" : "-"}</td>
            <td>${b.upah > 0 ? rp(b.upah) : "-"}</td>
            <td>${b.hari ? rp(b.rata) : "-"}</td>
        </tr>`,
        )
        .join("");
    const t = totalTahun.value;
    const bulanFoot = `
        <tfoot><tr>
            <td class="l">Total ${filterTahun.value}</td>
            <td>${t.hari}</td>
            <td>${t.jumlah}</td>
            <td>${ang(t.tonase)} Kg</td>
            <td>${rp(t.upah)}</td>
            <td>${t.hari ? rp(t.upah / t.hari) : "-"}</td>
        </tr></tfoot>`;

    const WARNA_GRUP = { "h-bersih": "#16a34a", "h-pend": "#2563eb" };
    const barisBar = (b, warna) => `
        <div class="brow">
            <span class="bn">${esc(b.nama)}</span>
            <div class="btrack">
                ${b.lebar > 0 ? `<div class="bfill" style="width:${b.lebar}%;background:${warna}">${b.dalam ? `<span>${esc(b.teks)}</span>` : ""}</div>` : ""}
                ${b.dalam ? "" : `<span class="bv">${esc(b.teks)}</span>`}
            </div>
        </div>`;
    const barBox = grafikJenis.value
        .map(
            (g) => `
        <div class="bar-box">
            <div class="bar-t">${esc(g.judul)}</div>
            ${g.baris.map((b) => barisBar(b, WARNA_GRUP[g.warna])).join("") || '<div class="kosong">Belum ada data.</div>'}
        </div>`,
        )
        .join("");

    const bawah = `
        <section class="hal">
            <div class="bawah">
                <div class="kiri">
                    <div class="chips">${sorotHtml}</div>
                    <div class="rk-tbl">
                        <table>
                            <thead><tr>
                                <th class="l">Bulan</th><th>Hari Kerja</th><th>Pekerjaan</th>
                                <th>Tonase</th><th>Total Upah</th><th>Rata-rata / Hari</th>
                            </tr></thead>
                            <tbody>${bulanRows}</tbody>
                            ${bulanFoot}
                        </table>
                    </div>
                </div>
                <div class="kanan">${barBox}</div>
            </div>

            <div class="legend-bar">
                <span><i class="dot" style="background:#2563eb"></i>Upah borongan</span>
                <span><i class="dot" style="background:#ea580c"></i>Upah tetap</span>
                <span><i class="dot" style="background:#16a34a"></i>Total upah</span>
                <span class="catatan-teks">Grafik per pekerjaan menampilkan maksimal 8 jenis pekerjaan teratas.</span>
            </div>
        </section>`;

    const css = `
        @page { size: A4 landscape; margin: 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #fff; color: #0f172a;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 7.5pt; }

        /* Kop */
        .kop { background: linear-gradient(90deg, #1e3a8a, #1d4ed8 70%, #2563eb); color: #fff;
            border-bottom: 4px solid #f59e0b; border-radius: 6px; padding: 8px 14px; margin-bottom: 8px;
            display: flex; justify-content: space-between; align-items: center; }
        .kop h1 { margin: 0; font-size: 15pt; letter-spacing: .02em; }
        .kop p { margin: 2px 0 0; font-size: 7.5pt; color: #dbeafe; }
        .kop-r { text-align: right; font-size: 7.5pt; line-height: 1.6; }

        /* Kartu ringkasan */
        .kc-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 6px; margin-bottom: 10px; }
        .kc { border-radius: 8px; padding: 7px 9px; color: #fff; min-height: 62px; }
        .kc-head { display: flex; align-items: center; gap: 6px; font-size: 7pt; font-weight: 700; }
        .kc-ico { width: 20px; height: 20px; border-radius: 5px; background: rgba(255,255,255,.25);
            display: inline-flex; align-items: center; justify-content: center; flex: none; }
        .kc-val { font-size: 11pt; font-weight: 800; margin-top: 6px; white-space: nowrap; }
        .kc-sub { font-size: 6.5pt; margin-top: 2px; opacity: .95; }
        .k-hari { background: #dbeafe; color: #0f172a; border-left: 4px solid #2563eb; }
        .k-hari .kc-ico { background: #bfdbfe; }
        .k-jumlah { background: #6d28d9; }
        .k-tonase { background: #0369a1; }
        .k-rata { background: #b45309; }
        .k-upah { background: #15803d; }

        /* TABEL: tiap sel menggambar garisnya sendiri, semua isi rata tengah */
        table { width: 100%; max-width: 100%; border-collapse: separate; border-spacing: 0; }
        th, td { border: 0; border-right: 1px solid #000; border-bottom: 1px solid #000;
            text-align: center; vertical-align: middle; }
        tr > :first-child { border-left: 1px solid #000; }
        thead tr:first-child > * { border-top: 1px solid #000; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        thead { display: table-header-group; }
        tbody.grup { break-inside: avoid; page-break-inside: avoid; }

        .tt-wrap { margin-bottom: 12px; }
        .tt-title { background: linear-gradient(90deg, #2563eb, #3b82f6); color: #fff; font-weight: 800;
            font-size: 9pt; padding: 5px 9px; border: 1px solid #000; border-radius: 8px 8px 0 0;
            display: flex; justify-content: space-between; align-items: baseline; gap: 10px;
            break-after: avoid; page-break-after: avoid; }
        .tt-meta { font-size: 7pt; font-weight: 600; color: #dbeafe; }
        .tt-wrap thead tr:first-child > * { border-top: 0; }
        .tt-wrap th { background: #1d4ed8; color: #fff; font-weight: 700; font-size: 6.8pt; padding: 4px 3px; text-align: center; }
        .tt-wrap td { font-size: 7pt; padding: 3px 5px; vertical-align: middle; text-align: center; background: #fff; }
        .tt-wrap tbody tr:nth-child(even) td { background: #f5f9ff; }
        .tt-wrap tr.hari td { background: #dbeafe; color: #1e3a8a; font-weight: 800; font-size: 7.5pt; padding: 4px 5px; }
        .tt-wrap tr.sub td { background: #eaf2ff; color: #334155; font-weight: 800; }
        .tt-wrap tfoot td { background: #1d4ed8; color: #fff; font-weight: 800; text-align: center; padding: 4px 3px; }
        .tt-wrap tfoot tr:last-child > :first-child { border-bottom-left-radius: 8px; }
        .tt-wrap tfoot tr:last-child > :last-child { border-bottom-right-radius: 8px; }

        .r { text-align: center; font-weight: 700; }
        .c { text-align: center; }
        .tt-wrap table { table-layout: fixed; }
        .tt-wrap td { overflow-wrap: anywhere; word-break: break-word; }
        .tt-wrap .r, .tt-wrap tfoot td { white-space: nowrap; overflow-wrap: normal; word-break: normal; }
        .tt-wrap td.ket { font-size: 6pt; line-height: 1.2; font-weight: 500; white-space: normal; overflow-wrap: anywhere; word-break: break-word; }
        .kosong { text-align: center; color: #475569; padding: 8px; }

        .pill { display: inline-block; color: #fff; font-weight: 800; font-size: 7pt; padding: 2px 10px; border-radius: 999px; white-space: nowrap; }

        /* ===== Rekap Histori: halaman atas ===== */
        .hal { break-before: page; page-break-before: always; }
        body > .hal:first-child { break-before: auto; page-break-before: auto; }
        .blok { break-inside: avoid; page-break-inside: avoid; }
        .hal .kop { margin-bottom: 10px; }
        .banner { background: #1e3a8a; color: #fff; border-radius: 8px 8px 0 0; padding: 12px 16px;
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .banner h2 { margin: 0; font-size: 14pt; font-weight: 800; }
        .banner p { margin: 2px 0 0; font-size: 8.5pt; color: #dbeafe; }
        .banner-kanan { display: flex; align-items: center; gap: 10px; font-size: 8pt; }
        .banner .pill { font-size: 9pt; padding: 4px 16px; }
        .kpi-row { display: grid; grid-template-columns: 1fr 22px 1fr 22px 1fr; align-items: center; gap: 4px; margin-bottom: 8px; }
        .op { font-size: 16pt; font-weight: 800; color: #64748b; text-align: center; }
        .kpi { border-radius: 8px; padding: 9px 12px; color: #fff; }
        .kpi small { display: block; font-size: 8.5pt; font-weight: 700; }
        .kpi strong { display: block; font-size: 15pt; font-weight: 800; margin: 2px 0; }
        .kpi em { font-style: normal; font-size: 7.5pt; }

        .atas-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 8px; align-items: stretch; }
        .box { background: #fff; border: 1px solid #d6e4f7; border-radius: 10px; padding: 8px 10px; }
        .chart { display: flex; flex-direction: column; justify-content: center; }
        .chart svg { display: block; width: 100%; height: auto; max-height: 190px; margin: 0 auto; }
        .bt { text-align: center; font-weight: 800; font-size: 9.5pt; margin-bottom: 2px; }
        .legend { display: flex; justify-content: center; gap: 14px; font-size: 7.5pt; font-weight: 600; margin-top: 4px; }
        .dot { display: inline-block; width: 8px; height: 8px; border-radius: 2px; margin-right: 4px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; gap: 8px; }
        .ic { background: #fff; border: 1px solid #d6e4f7; border-radius: 10px; padding: 9px 12px; }
        .ic small { display: block; font-weight: 800; font-size: 8.5pt; }
        .ic strong { display: block; font-size: 13pt; font-weight: 800; margin: 3px 0; }
        .ic em { font-style: normal; font-size: 7.5pt; color: #334155; line-height: 1.35; }
        .gauge { height: 7px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: 4px 0; }
        .gauge i { display: block; height: 100%; }

        /* ===== Rekap Histori: halaman bawah ===== */
        .bawah { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 10px; align-items: start; }
        .kiri, .kanan { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
        .chips { display: flex; gap: 6px; }
        .chip { flex: 1; border-radius: 7px; padding: 3px 8px; font-size: 6.5pt; font-weight: 700; border: 1px solid; line-height: 1.25; }
        .chip b { display: block; font-size: 7.5pt; font-weight: 800; margin-top: 1px; }
        .chip-good { background: #dcfce7; border-color: #86efac; color: #166534; }
        .chip-info { background: #dbeafe; border-color: #93c5fd; color: #1e3a8a; }

        .rk-tbl th { background: linear-gradient(180deg, #e6efff, #cfe0ff); color: #1e3a8a; font-size: 7pt; font-weight: 800; padding: 4px 6px; text-align: center; }
        .rk-tbl td { font-size: 7pt; padding: 4px 6px; font-weight: 700; text-align: center; white-space: nowrap; background: #fff; color: #0f172a; }
        .rk-tbl tbody tr:nth-child(even) td { background: #f6f9fd; }
        .rk-tbl tbody tr.aktif td { background: #dbeafe; color: #1e3a8a; }
        .rk-tbl tfoot td { background: #eaf2ff; color: #0f172a; font-weight: 800; }
        .rk-tbl thead tr:first-child > :first-child { border-top-left-radius: 10px; }
        .rk-tbl thead tr:first-child > :last-child { border-top-right-radius: 10px; }
        .rk-tbl tfoot tr:last-child > :first-child { border-bottom-left-radius: 10px; }
        .rk-tbl tfoot tr:last-child > :last-child { border-bottom-right-radius: 10px; }

        .bar-box { background: #f1f5fa; border: 1px solid #d6e4f7; border-radius: 8px; padding: 5px 8px; break-inside: avoid; }
        .bar-t { text-align: center; font-weight: 800; font-size: 8pt; color: #1e3a8a; margin-bottom: 4px; }
        .brow { display: flex; align-items: center; gap: 6px; margin-bottom: 3px; }
        .bn { width: 70px; flex: none; text-align: right; font-size: 6pt; font-weight: 700; text-transform: uppercase; color: #475569; }
        .btrack { flex: 1; min-width: 0; display: flex; align-items: center; gap: 5px; padding: 0;
            border-left: 2px solid #94a3b8;
            background-image: repeating-linear-gradient(90deg, transparent 0, transparent calc(20% - 1px), #dbe4f0 calc(20% - 1px), #dbe4f0 20%); }
        .bfill { flex: none; height: 11px; border-radius: 0 3px 3px 0; display: flex; align-items: center; justify-content: flex-end;
            padding-right: 4px; color: #fff; font-size: 6pt; font-weight: 800; }
        .bfill span { white-space: nowrap; }
        .bv { font-size: 6pt; font-weight: 800; white-space: nowrap; color: #0f172a; }

        .legend-bar { margin-top: 6px; background: #fff; border: 1px solid #cbd5e1; border-radius: 999px; padding: 2px 10px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap; font-size: 6.3pt; font-weight: 600; line-height: 1.3;
            break-inside: avoid; page-break-inside: avoid; }
        .legend-bar .dot { width: 7px; height: 7px; margin-right: 3px; }
        .catatan-teks { color: #334155; }
    `;

    const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rincian Pekerjaan dan Upah Kuli</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>${css}</style>
</head>
<body>
    <div class="hal">
        ${kop}
        <div class="kc-grid">${kartuHtml}</div>
        ${tabel(
            { utama: "Rekap Per Jenis Pekerjaan · " + labelPeriode.value },
            [
                "No",
                "Pekerjaan",
                "Frekuensi",
                "Hari Kerja",
                "Tonase",
                "Total Upah",
                "Porsi Upah",
            ],
            `<tbody>${jenisRows}</tbody>`,
            jenisFoot,
            [5, 25, 11, 11, 16, 18, 14],
        )}
    </div>
    <div class="hal">
        ${kop}
        ${bulanHtml}
    </div>
    ${atas}
    ${bawah}
</body>
</html>`;

    const namaFile = `Rincian Upah Kuli ${labelPeriode.value}`
        .replace(/[\\/:*?"<>|]/g, "")
        .trim();
    const judulAsli = document.title;
    document.title = namaFile;
    const pulihkan = () => {
        document.title = judulAsli;
        window.removeEventListener("afterprint", pulihkan);
    };
    window.addEventListener("afterprint", pulihkan);
    setTimeout(pulihkan, 30000);

    const lama = document.getElementById("print-frame");
    if (lama) lama.remove();

    const frame = document.createElement("iframe");
    frame.id = "print-frame";
    frame.style.cssText =
        "position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;";
    document.body.appendChild(frame);

    const win = frame.contentWindow;
    win.document.open();
    win.document.write(html);
    win.document.close();

    try {
        await win.document.fonts.ready;
    } catch (_) {
        /* abaikan */
    }
    setTimeout(() => {
        win.focus();
        win.print();
        setTimeout(() => frame.remove(), 1000);
    }, 300);
};

// ===== Export Excel (.xls) =====
const exportExcel = () => {
    const h = (v) =>
        (v ?? "")
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
    const r = ringkas.value;
    const KOL = 7;

    const F_RP =
        'mso-number-format:"\\0022Rp \\0022\\#\\,\\#\\#0;\\-\\0022Rp \\0022\\#\\,\\#\\#0";';
    const F_KG = 'mso-number-format:"\\#\\,\\#\\#0\\ \\0022Kg\\0022";';
    const F_INT = 'mso-number-format:"0";';
    const F_TXT = 'mso-number-format:"\\@";';

    const BIRU = "color:#1d4ed8;font-weight:bold;";
    const HIJAU = "color:#16a34a;font-weight:bold;";
    const ABU = "color:#64748b;";
    const ZEBRA = "background:#f5f9ff;";

    const GARIS = "border:.5pt solid #cbd5e1;";
    const DASAR =
        "font-family:Calibri,Arial,sans-serif;font-size:11pt;text-align:center;vertical-align:middle;";
    const td = (isi, gaya, span) =>
        "<td" +
        (span > 1 ? " colspan=" + span : "") +
        " style='" +
        GARIS +
        DASAR +
        (gaya || "") +
        "'>" +
        isi +
        "</td>";
    const baris = [];
    const tr = (sel, tinggi) =>
        baris.push(
            "<tr" +
                (tinggi ? " style='height:" + tinggi + "pt'" : "") +
                ">" +
                sel.join("") +
                "</tr>",
        );
    const jeda = () =>
        baris.push(
            "<tr><td colspan=" +
                KOL +
                " style='border:none;height:10pt'></td></tr>",
        );

    const judulTabel = (teks) =>
        tr(
            [
                td(
                    h(teks),
                    "background:#1d4ed8;color:#ffffff;font-weight:bold;font-size:12pt;text-align:left;",
                    KOL,
                ),
            ],
            22,
        );
    const kepala = (daftar) =>
        tr(
            daftar.map(([teks, warna, span]) =>
                td(
                    h(teks),
                    "background:#dbeafe;font-weight:bold;border-bottom:1.5pt solid #60a5fa;white-space:normal;color:" +
                        (warna || "#1e3a8a") +
                        ";",
                    span,
                ),
            ),
            24,
        );
    const barisKosong = (teks) =>
        tr([td(h(teks), "color:#64748b;height:28pt;", KOL)]);
    const totalSel = (isi, gaya, span) =>
        td(
            isi,
            "background:#dbeafe;font-weight:bold;color:#1e3a8a;border-top:1.5pt solid #60a5fa;" +
                (gaya || ""),
            span,
        );

    // ----- Kop -----
    tr(
        [
            td(
                "RINCIAN PEKERJAAN & UPAH KULI - CV AGENG REJEKI",
                "background:#1e3a8a;color:#ffffff;font-weight:bold;font-size:16pt;text-align:left;",
                KOL,
            ),
        ],
        30,
    );
    tr(
        [
            td(
                "Rincian Pekerjaan dan Upah Kuli per Bulan dan per Tanggal",
                "background:#1e3a8a;color:#dbeafe;text-align:left;",
                KOL,
            ),
        ],
        18,
    );
    tr([
        td(
            "Periode",
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            2,
        ),
        td(h(labelPeriode.value), "text-align:left;font-weight:bold;", 5),
    ]);
    tr([
        td(
            "Pekerjaan",
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            2,
        ),
        td(h(labelJenis.value), "text-align:left;font-weight:bold;", 5),
    ]);
    tr([
        td(
            "Tanggal Cetak",
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            2,
        ),
        td(
            h(tanggalCetak.value),
            F_TXT + "text-align:left;font-weight:bold;",
            5,
        ),
    ]);
    jeda();

    // ----- Kartu ringkasan -----
    const WARNA_KARTU = {
        "kt-hari": ["#dbeafe", "#0f172a"],
        "kt-jumlah": ["#6d28d9", "#ffffff"],
        "kt-tonase": ["#0369a1", "#ffffff"],
        "kt-rata": ["#b45309", "#ffffff"],
        "kt-upah": ["#15803d", "#ffffff"],
    };
    const SPAN_KARTU = [2, 1, 1, 1, 2];
    const kartuWarna = (k) => WARNA_KARTU[k.kelas] || ["#dbeafe", "#0f172a"];
    tr(
        kartu.value.map((k, i) =>
            td(
                h(k.label),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-weight:bold;",
                SPAN_KARTU[i],
            ),
        ),
        20,
    );
    tr(
        kartu.value.map((k, i) =>
            td(
                h(k.nilai),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-weight:bold;font-size:14pt;",
                SPAN_KARTU[i],
            ),
        ),
        26,
    );
    tr(
        kartu.value.map((k, i) =>
            td(
                h(k.catatan || " "),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-size:9pt;white-space:normal;",
                SPAN_KARTU[i],
            ),
        ),
        20,
    );
    jeda();

    // ----- 1. Rekap per jenis pekerjaan -----
    judulTabel("Rekap Per Jenis Pekerjaan · " + labelPeriode.value);
    kepala([
        ["No"],
        ["Pekerjaan"],
        ["Frekuensi"],
        ["Hari Kerja"],
        ["Tonase", "#1d4ed8"],
        ["Total Upah", "#16a34a"],
        ["Porsi Upah"],
    ]);
    if (rekapJenis.value.length === 0)
        barisKosong("Belum ada data pekerjaan pada periode ini.");
    rekapJenis.value.forEach((x, i) => {
        const z = i % 2 ? ZEBRA : "";
        tr([
            td(i + 1, z + ABU),
            td(h(x.nama), z + "font-weight:bold;"),
            td(x.frekuensi, z + F_INT),
            td(x.hari, z + F_INT),
            x.tonase > 0 ? td(num(x.tonase), z + F_KG + BIRU) : td("-", z),
            td(num(x.upah), z + F_RP + HIJAU),
            td(h(pct(x.porsi)), z + F_TXT),
        ]);
    });
    if (rekapJenis.value.length) {
        tr([
            totalSel("Total " + h(labelPeriode.value), "text-align:right;", 3),
            totalSel(r.hari, F_INT),
            totalSel(num(r.tonase), F_KG + "color:#1d4ed8;"),
            totalSel(num(r.upah), F_RP + "color:#15803d;"),
            totalSel(r.upah > 0 ? "100%" : "-", F_TXT),
        ]);
    }
    jeda();

    // ----- 2. Rincian per bulan dan tanggal -----
    if (rincianPerBulan.value.length === 0) {
        judulTabel("Rincian Pekerjaan · " + labelPeriode.value);
        barisKosong("Tidak ada pekerjaan pada periode ini.");
        jeda();
    }
    rincianPerBulan.value.forEach((b) => {
        judulTabel(
            "Rincian Pekerjaan · " +
                b.label +
                " (" +
                b.hari.length +
                " hari kerja, " +
                b.jenisPekerjaan +
                " jenis pekerjaan)",
        );
        kepala([
            ["No"],
            ["Pekerjaan"],
            ["Keterangan", "", 2],
            ["Tonase", "#1d4ed8"],
            ["Tarif / Kg"],
            ["Total Upah", "#16a34a"],
        ]);
        b.hari.forEach((hr) => {
            tr(
                [
                    td(
                        h(hr.label) +
                            " · " +
                            hr.pekerjaan.length +
                            " pekerjaan",
                        "background:#dbeafe;color:#1e3a8a;font-weight:bold;text-align:left;",
                        KOL,
                    ),
                ],
                20,
            );
            hr.pekerjaan.forEach((j, i) => {
                const z = i % 2 ? ZEBRA : "";
                tr([
                    td(i + 1, z + ABU),
                    td(h(j.pekerjaan), z + "font-weight:bold;"),
                    td(h(j.keterangan || "-"), z + "white-space:normal;", 2),
                    j.tonase > 0
                        ? td(num(j.tonase), z + F_KG + BIRU)
                        : td("-", z),
                    j.tonase > 0
                        ? td(num(j.tarif), z + F_RP + ABU)
                        : td(h(rupiah(j.tarif)) + " (tetap)", z + ABU),
                    td(num(j.total), z + F_RP + HIJAU),
                ]);
            });
            tr([
                td(
                    "Subtotal " + hr.pekerjaan.length + " pekerjaan",
                    "background:#eef4ff;font-weight:bold;color:#334155;text-align:right;",
                    4,
                ),
                td(
                    num(hr.totalTonase),
                    "background:#eef4ff;font-weight:bold;" + F_KG,
                ),
                td("", "background:#eef4ff;"),
                td(
                    num(hr.totalUpah),
                    "background:#eef4ff;font-weight:bold;" + F_RP,
                ),
            ]);
        });
        tr([
            totalSel("Total " + h(b.label), "text-align:right;", 4),
            totalSel(num(b.totalTonase), F_KG + "color:#1d4ed8;"),
            totalSel(""),
            totalSel(num(b.totalUpah), F_RP + "color:#15803d;"),
        ]);
        jeda();
    });

    // ----- 3. Rekap per bulan -----
    judulTabel(
        "Rekap Per Bulan · " + filterTahun.value + " · " + labelJenis.value,
    );
    kepala([
        ["Bulan", "", 2],
        ["Hari Kerja"],
        ["Pekerjaan"],
        ["Tonase", "#1d4ed8"],
        ["Total Upah", "#16a34a"],
        ["Rata-rata / Hari"],
    ]);
    rekapBulan.value.forEach((b, i) => {
        const z = i % 2 ? ZEBRA : "";
        tr([
            td(h(b.nama), z + "font-weight:bold;", 2),
            td(b.hari || "-", z + F_INT),
            td(b.jumlah || "-", z + F_INT),
            b.tonase > 0 ? td(num(b.tonase), z + F_KG + BIRU) : td("-", z),
            b.upah > 0 ? td(num(b.upah), z + F_RP + HIJAU) : td("-", z),
            b.hari ? td(Math.round(b.rata), z + F_RP) : td("-", z),
        ]);
    });
    const tt = totalTahun.value;
    tr([
        totalSel("Total " + filterTahun.value, "text-align:right;", 2),
        totalSel(tt.hari, F_INT),
        totalSel(tt.jumlah, F_INT),
        totalSel(num(tt.tonase), F_KG + "color:#1d4ed8;"),
        totalSel(num(tt.upah), F_RP + "color:#15803d;"),
        totalSel(tt.hari ? Math.round(tt.upah / tt.hari) : "-", F_RP),
    ]);
    jeda();

    // ----- 4. Rekap Upah Kuli -----
    judulTabel(
        "Rekap Upah Kuli · " + labelJenis.value + " / " + labelPeriode.value,
    );
    const labelRk = (teks) =>
        td(
            h(teks),
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            3,
        );
    tr([
        labelRk("Upah Borongan (tonase × tarif)"),
        td(num(r.upahBorong), F_RP + BIRU, 4),
    ]);
    tr([
        labelRk("Upah Tetap (tanpa tonase)"),
        td(num(r.upahTetap), F_RP + "color:#c2410c;font-weight:bold;", 4),
    ]);
    tr([labelRk("Total Upah"), td(num(r.upah), F_RP + HIJAU, 4)]);
    tr([
        labelRk("Rata-rata Upah / Hari"),
        td(num(Math.round(r.rataHari)), F_RP + "font-weight:bold;", 4),
    ]);
    tr([
        labelRk("Tarif Efektif / Kg"),
        td(
            r.tonase > 0 ? num(Math.round(r.tarifEfektif)) : "-",
            F_RP + "font-weight:bold;",
            4,
        ),
    ]);
    jeda();

    tr(
        [
            td(
                "Cara membaca: pekerjaan bertonase dihitung tonase × tarif per Kg, pekerjaan tanpa tonase memakai tarif tetap. Total upah belum dipotong bon.",
                "background:#eff6ff;color:#1e3a8a;text-align:left;font-size:9pt;white-space:normal;",
                KOL,
            ),
        ],
        24,
    );

    const lebar = [50, 210, 250, 150, 170, 170, 140];
    const colgroup =
        "<colgroup>" +
        lebar.map((x) => "<col width=" + x + ">").join("") +
        "</colgroup>";

    const html =
        '\ufeff<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">' +
        '<head><meta charset="utf-8">' +
        "<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Rincian Kuli</x:Name><x:WorksheetOptions><x:Print><x:ValidPrinterInfo/></x:Print></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->" +
        "</head><body>" +
        "<table border=0 cellspacing=0 cellpadding=3 style='border-collapse:collapse'>" +
        colgroup +
        baris.join("") +
        "</table>" +
        "</body></html>";

    const url = URL.createObjectURL(
        new Blob([html], { type: "application/vnd.ms-excel;charset=utf-8;" }),
    );
    const link = document.createElement("a");
    link.href = url;
    link.download = `rincian-upah-kuli-${filterTahun.value}${filterBulan.value ? "-" + String(filterBulan.value).padStart(2, "0") : ""}.xls`;
    link.click();
    URL.revokeObjectURL(url);
};

// ===== Pembaruan otomatis =====
let timer = null;
const saatTabAktif = () => {
    if (document.visibilityState === "visible") muatData();
};

onMounted(() => {
    muatData();
    window.addEventListener("dataUpdated", muatData);
    window.addEventListener("gajiKuliUpdated", muatData);
    window.addEventListener("gaji-kuli-updated", muatData);
    document.addEventListener("visibilitychange", saatTabAktif);
    timer = setInterval(() => {
        if (document.visibilityState === "visible") muatData();
    }, 30000);
});
onUnmounted(() => {
    window.removeEventListener("dataUpdated", muatData);
    window.removeEventListener("gajiKuliUpdated", muatData);
    window.removeEventListener("gaji-kuli-updated", muatData);
    document.removeEventListener("visibilitychange", saatTabAktif);
    clearInterval(timer);
});
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

.page-container {
    --ink: #0f172a;
    --brand: #2563eb;
    --brand-dark: #1d4ed8;
    --brand-deep: #1e3a8a;
    --brand-soft: #eff6ff;
    --brand-line: #bfdbfe;
    --muted: #64748b;
    --line: #e2e8f0;
    --bg: #f5f8fe;

    padding: 28px 32px 40px;
    background-color: var(--bg);
    min-height: 100vh;
    font-family:
        "Plus Jakarta Sans",
        "Inter",
        system-ui,
        -apple-system,
        "Segoe UI",
        sans-serif;
    color: var(--ink);
    width: 100%;
    max-width: calc(100vw - 260px);
    box-sizing: border-box;
    overflow-x: hidden;
}
.ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}
.spin {
    animation: putar 0.9s linear infinite;
}
@keyframes putar {
    to {
        transform: rotate(360deg);
    }
}

/* ===== Header: judul kiri, tombol kanan, satu baris ===== */
.page-header {
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: nowrap;
}
.header-text {
    flex: 1;
    min-width: 0;
}
.header-text h1 {
    font-size: 1.6rem;
    color: var(--ink);
    margin: 0 0 4px;
    font-weight: 800;
    letter-spacing: -0.02em;
}
.header-text p {
    margin: 0;
    color: var(--muted);
    font-size: 0.92rem;
}
.header-actions {
    display: flex;
    gap: 10px;
    flex-wrap: nowrap;
    flex-shrink: 0;
}

/* Tombol */
.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    font-family: inherit;
    white-space: nowrap;
    transition: background-color 0.15s ease;
}
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35);
}
.btn-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
}
.btn-secondary {
    background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
    color: #334155;
    border: 1px solid #cbd5e1;
}
.btn-secondary:hover:not(:disabled) {
    background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
}
.btn-primary:disabled,
.btn-secondary:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}
.btn-primary:focus-visible,
.btn-secondary:focus-visible,
.month-chip:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}
/* ===== Warna tombol header ===== */
.header-actions .btn-refresh,
.header-actions .btn-excel,
.header-actions .btn-print {
    border: none;
    color: #fff;
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        filter 0.2s ease;
}
.header-actions .btn-refresh:hover:not(:disabled),
.header-actions .btn-excel:hover:not(:disabled),
.header-actions .btn-print:hover:not(:disabled) {
    transform: translateY(-3px);
    filter: saturate(1.1) brightness(1.04);
}
.header-actions .btn-refresh:active,
.header-actions .btn-excel:active,
.header-actions .btn-print:active {
    transform: translateY(-1px);
}

/* Segarkan = biru langit */
.header-actions .btn-refresh {
    background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 100%);
    box-shadow: 0 8px 16px -8px rgba(3, 105, 161, 0.7);
}
.header-actions .btn-refresh:hover:not(:disabled) {
    background: linear-gradient(135deg, #075985 0%, #0284c7 100%);
    box-shadow: 0 14px 22px -10px rgba(3, 105, 161, 0.8);
}

/* Export Excel = hijau */
.header-actions .btn-excel {
    background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
    box-shadow: 0 8px 16px -8px rgba(21, 128, 61, 0.7);
}
.header-actions .btn-excel:hover:not(:disabled) {
    background: linear-gradient(135deg, #166534 0%, #16a34a 100%);
    box-shadow: 0 14px 22px -10px rgba(21, 128, 61, 0.8);
}

/* Cetak = ungu */
.header-actions .btn-print {
    background: linear-gradient(135deg, #6d28d9 0%, #a78bfa 100%);
    box-shadow: 0 8px 16px -8px rgba(109, 40, 217, 0.7);
}
.header-actions .btn-print:hover:not(:disabled) {
    background: linear-gradient(135deg, #5b21b6 0%, #8b5cf6 100%);
    box-shadow: 0 14px 22px -10px rgba(109, 40, 217, 0.8);
}

/* Nonaktif: tetap berwarna tapi jelas tidak bisa diklik */
.header-actions .btn-refresh:disabled,
.header-actions .btn-excel:disabled,
.header-actions .btn-print:disabled {
    opacity: 0.5;
    filter: grayscale(0.4);
    box-shadow: none;
}

/* ===== Filter ===== */
.filter-card {
    background: linear-gradient(135deg, #eaf2ff, #d3e4ff);
    border: 1.5px solid #93c5fd;
    border-radius: 12px;
    padding: 16px 18px;
    margin-bottom: 16px;
}
.filter-bar {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
}
.filter-field label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 0.8rem;
    color: #1e40af;
}
.filter-field select {
    min-width: 110px;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--ink);
    cursor: pointer;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}
.filter-field select.select-wide {
    min-width: 220px;
}
.filter-field select:hover {
    border-color: #93c5fd;
}
.filter-field select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.month-chips {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    flex: 1;
    min-width: 0;
}
.month-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #bfdbfe;
    background: #fff;
    color: #1e40af;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.82rem;
    font-weight: 600;
    transition:
        background-color 0.15s ease,
        border-color 0.15s ease,
        color 0.15s ease;
}
.month-chip:hover {
    background: #dbeafe;
    border-color: #60a5fa;
}
.month-chip.empty {
    color: #94a3b8;
    background: #f8fafc;
}
.month-chip.active {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border-color: #1d4ed8;
    color: #fff;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35);
}
.chip-count {
    min-width: 18px;
    padding: 0 6px;
    border-radius: 999px;
    background: var(--brand-soft);
    color: var(--brand-dark);
    font-size: 0.72rem;
    font-weight: 700;
    text-align: center;
    line-height: 18px;
}
.month-chip.empty .chip-count {
    background: #e2e8f0;
    color: #64748b;
}
.month-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

.filter-info {
    margin: 14px 0 0;
    font-size: 0.82rem;
    color: var(--muted);
    line-height: 1.5;
}
.filter-info strong {
    color: var(--ink);
}
.info-status {
    float: right;
    color: #94a3b8;
    font-size: 0.76rem;
    margin-left: 12px;
}

/* ===== Ringkasan: kartu gradasi seperti Rincian Armada ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}
.stat-card {
    border: none;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    color: #fff;
    transition:
        transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.28s ease,
        filter 0.28s ease;
}
.stat-card:hover {
    transform: translateY(-8px) scale(1.035);
    filter: saturate(1.08) brightness(1.03);
    z-index: 5;
}
.card-head {
    display: flex;
    align-items: center;
    gap: 12px;
}
.card-ico {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.card-ico svg {
    width: 24px;
    height: 24px;
}
.stat-card:hover .card-ico {
    transform: scale(1.14) rotate(-6deg);
}
.stat-label {
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
}
.stat-value {
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
    color: #fff;
}
.stat-sub {
    font-size: 0.75rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
}

.kt-hari {
    background: #dbeafe;
    color: #0f172a;
    border: 1px solid #93c5fd;
    border-left: 4px solid #2563eb;
    box-shadow:
        0 10px 15px -3px rgba(37, 99, 235, 0.2),
        0 4px 6px -4px rgba(37, 99, 235, 0.2);
}
.kt-hari .stat-label,
.kt-hari .stat-sub {
    color: #475569;
}
.kt-hari .stat-value {
    color: #0f172a;
}
.kt-hari .card-ico {
    background: #bfdbfe;
    color: #1d4ed8;
}
.kt-jumlah {
    background: linear-gradient(135deg, #6d28d9, #a78bfa);
    box-shadow:
        0 10px 15px -3px rgba(168, 85, 247, 0.3),
        0 4px 6px -4px rgba(168, 85, 247, 0.3);
}
.kt-tonase {
    background: linear-gradient(135deg, #0369a1, #38bdf8);
    box-shadow:
        0 10px 15px -3px rgba(14, 165, 233, 0.3),
        0 4px 6px -4px rgba(14, 165, 233, 0.3);
}
.kt-rata {
    background: linear-gradient(135deg, #b91c1c, #f87171);
    box-shadow:
        0 10px 15px -3px rgba(239, 68, 68, 0.3),
        0 4px 6px -4px rgba(239, 68, 68, 0.3);
}
.kt-upah {
    background: linear-gradient(135deg, #15803d, #4ade80);
    box-shadow:
        0 10px 15px -3px rgba(34, 197, 94, 0.3),
        0 4px 6px -4px rgba(34, 197, 94, 0.3);
}
.kt-jumlah:hover {
    box-shadow: 0 22px 36px -14px rgba(124, 58, 237, 0.65);
}
.kt-tonase:hover {
    box-shadow: 0 22px 36px -14px rgba(3, 105, 161, 0.7);
}
.kt-rata:hover {
    box-shadow: 0 22px 36px -14px rgba(220, 38, 38, 0.7);
}
.kt-upah:hover {
    box-shadow: 0 22px 36px -14px rgba(21, 128, 61, 0.7);
}
.kt-hari:hover {
    box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.55);
}

/* ===== Kartu tabel ===== */
.main-card {
    background: linear-gradient(180deg, #ffffff 0%, #f5f9ff 100%);
    border: 1.5px solid #bfdbfe;
    border-radius: 14px;
    padding: 22px;
    box-shadow:
        0 1px 2px rgba(30, 58, 138, 0.05),
        0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
}
.table-wrapper {
    border: 1.5px solid #60a5fa;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55);
    transition: box-shadow 0.3s ease;
}
.table-wrapper:hover {
    box-shadow: 0 22px 44px -22px rgba(37, 99, 235, 0.7);
}
.table-title {
    background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
    color: #fff;
    padding: 13px 20px;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.01em;
}
.title-split {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    flex-wrap: wrap;
}
.title-meta {
    font-size: 0.76rem;
    font-weight: 600;
    color: #dbeafe;
}
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.table-responsive::-webkit-scrollbar {
    height: 10px;
}
.table-responsive::-webkit-scrollbar-track {
    background: #e8f0ff;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, #60a5fa, #818cf8);
    border-radius: 8px;
}

.history-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}
.table-rekap {
    min-width: 900px;
}
.table-rincian {
    min-width: 980px;
}
.history-table thead th {
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
    color: var(--brand-deep);
    padding: 13px 20px;
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
    text-align: center;
    border-bottom: 2px solid #3b82f6;
    border-right: 1px solid #bfdbfe;
}
.history-table thead th:last-child {
    border-right: none;
}
.history-table td {
    padding: 14px 20px;
    font-size: 0.88rem;
    vertical-align: middle;
    white-space: nowrap;
    text-align: center;
    background: #fff;
    border-bottom: 1px solid #eef2f9;
    border-right: 1px solid #d6e4f7;
}
.history-table td:last-child {
    border-right: none;
}
.history-table tfoot td {
    padding: 14px 20px;
    background: linear-gradient(180deg, #dbe7ff 0%, #c3d9fb 100%);
    border-top: 2px solid #3b82f6;
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--brand-deep);
    white-space: nowrap;
    text-align: center;
}
.tfoot-label {
    text-align: right !important;
}
.num {
    text-align: right !important;
    font-variant-numeric: tabular-nums;
}
.col-no {
    width: 56px;
}

.job-row td {
    background: #fff;
}
.job-row:nth-child(even) td {
    background: #f5f9ff;
}
.job-row:hover td {
    background: #e8f1ff;
}

/* Pemisah tanggal */
.day-group {
    border-bottom: 2px solid #bfdbfe;
}
.day-row td {
    padding: 10px 20px;
    background: #dbeafe;
    color: var(--brand-deep);
    font-weight: 800;
    border-bottom: 1px solid #93c5fd;
    text-align: left;
}
.day-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.day-label .ico {
    color: var(--brand);
}
.day-count {
    margin-left: 12px;
    padding: 3px 11px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    color: #1d4ed8;
    background: #fff;
    border: 1px solid #bfdbfe;
}
.subtotal-row td {
    padding: 10px 20px;
    background: #eef4ff;
    font-size: 0.85rem;
    font-weight: 800;
    color: #334155;
}

.font-bold {
    font-weight: 700;
    color: var(--ink);
}
.text-gray {
    color: #94a3b8;
    font-weight: 600;
}
.text-muted {
    color: var(--muted);
}
.text-green {
    color: #16a34a !important;
    font-weight: 800;
}
.text-blue {
    color: #1d4ed8 !important;
    font-weight: 800;
}
.link-blue {
    color: #1d4ed8;
    font-weight: 600;
}
.empty-state {
    text-align: center;
    padding: 34px 20px !important;
    color: var(--muted);
    font-weight: 500;
}

.footer-note {
    background: linear-gradient(135deg, #eef5ff, #d6e6ff);
    padding: 12px 18px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.83rem;
    color: var(--brand-deep);
    border: 1.5px solid #93c5fd;
    line-height: 1.5;
}
.footer-note .ico {
    width: 30px;
    height: 30px;
    padding: 6px;
    box-sizing: border-box;
    border-radius: 9px;
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    color: #fff;
}

/* ===== REKAP HISTORI (sama dengan Rincian Armada) ===== */
.rk-panel {
    border: 1px solid #94a3b8;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55);
}
.rk-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding: 16px 22px;
    color: #fff;
    background: linear-gradient(90deg, #1e3a8a 0%, #1d4ed8 60%, #3b82f6 100%);
}
.rk-banner h3 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.01em;
}
.rk-banner p {
    margin: 3px 0 0;
    font-size: 0.92rem;
    font-weight: 600;
}
.rk-banner-kanan {
    text-align: right;
}
.rk-banner-kanan p {
    font-size: 0.78rem;
    opacity: 0.92;
}
.rk-status {
    display: inline-block;
    padding: 5px 16px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 0.9rem;
    color: #fff;
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.55);
}
.st-info {
    background: #0369a1;
}

.rk-isi {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 100%);
}
.rk-row {
    min-width: 0;
}

/* A. Persamaan */
.rk-persamaan {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(
            0,
            1fr
        );
    align-items: center;
    gap: 12px;
}
.rk-op {
    font-size: 2rem;
    font-weight: 800;
    color: #64748b;
    line-height: 1;
}
.rk-kpi {
    border-radius: 14px;
    padding: 14px 18px;
    color: #fff;
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
    box-shadow: 0 10px 18px -10px rgba(15, 23, 42, 0.45);
}
.rk-kpi-label {
    font-size: 0.85rem;
    font-weight: 700;
    opacity: 0.95;
}
.rk-kpi strong {
    font-size: 1.5rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}
.rk-kpi small {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.92;
    line-height: 1.35;
}
.k-pend {
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
}
.k-servis {
    background: linear-gradient(135deg, #c2410c, #fb923c);
}
.k-untung {
    background: linear-gradient(135deg, #166534, #22c55e);
}

/* B. Batang tegak + info */
.rk-dua {
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.5fr);
    gap: 16px;
}
.rk-dua.rk-bawah {
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
}
.chart-box {
    background: #f1f5fa;
    border: 1px solid #d6e4f7;
    border-radius: 10px;
    padding: 12px 14px;
    min-width: 0;
}
.chart-title {
    text-align: center;
    font-weight: 800;
    font-size: 0.92rem;
    color: #1e3a8a;
    margin-bottom: 10px;
}
.chart-kosong {
    text-align: center;
    color: var(--muted);
    font-size: 0.82rem;
    padding: 12px 0;
}
.vsvg {
    display: block;
    width: 100%;
    height: auto;
}
.chart-vertikal {
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.c-pend {
    background: #2563eb;
}
.c-servis {
    background: #ea580c;
}
.c-bersih {
    background: #16a34a;
}
.vbar-legend {
    display: flex;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 10px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
}
.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.legend-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 2px;
}

.rk-wawasan {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.rk-info {
    background: #fff;
    border: 1px solid #d6e4f7;
    border-left: 5px solid #94a3b8;
    border-radius: 10px;
    padding: 12px 14px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}
.rk-info.i-hijau {
    border-left-color: #16a34a;
}
.rk-info.i-kuning {
    border-left-color: #d97706;
}
.rk-info.i-merah {
    border-left-color: #dc2626;
}
.rk-info.i-biru {
    border-left-color: #2563eb;
}
.rk-info-label {
    font-size: 0.78rem;
    font-weight: 700;
    color: #475569;
}
.rk-info strong {
    font-size: 1.3rem;
    font-weight: 800;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}
.i-hijau strong {
    color: #15803d;
}
.i-kuning strong {
    color: #b45309;
}
.i-merah strong {
    color: #b91c1c;
}
.i-biru strong {
    color: #1d4ed8;
}
.rk-info small {
    font-size: 0.74rem;
    color: #64748b;
    font-weight: 600;
    line-height: 1.35;
}
.rk-gauge {
    height: 8px;
    border-radius: 999px;
    background: #e2e8f0;
    overflow: hidden;
}
.rk-gauge i {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: #2563eb;
    transition: width 0.4s ease;
}

/* C. Tabel + grafik mendatar */
.rk-kiri,
.rk-kanan {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
}
.rk-sorot {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.rk-chip-sorot {
    flex: 1;
    min-width: 160px;
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 0.76rem;
    font-weight: 700;
    border: 1px solid;
}
.rk-chip-sorot b {
    display: block;
    font-size: 0.86rem;
    font-weight: 800;
    margin-top: 2px;
}
.sorot-baik {
    background: #dcfce7;
    border-color: #86efac;
    color: #166534;
}
.sorot-info {
    background: #dbeafe;
    border-color: #93c5fd;
    color: #1e3a8a;
}

.rk-tbl {
    background: #fff;
    border: 1.5px solid #60a5fa;
    border-radius: 10px;
    overflow-x: auto;
}
.rk-tbl table {
    width: 100%;
    border-collapse: collapse;
    min-width: 560px;
}
.rk-tbl th {
    font-size: 0.74rem;
    font-weight: 800;
    padding: 9px 10px;
    text-align: right;
    white-space: nowrap;
    color: #1e3a8a;
    background: linear-gradient(180deg, #e6efff, #cfe0ff);
    border-bottom: 2px solid #3b82f6;
}
.rk-tbl td {
    font-size: 0.82rem;
    padding: 8px 10px;
    text-align: right;
    white-space: nowrap;
    border-bottom: 1px solid #e2e8f0;
    font-variant-numeric: tabular-nums;
    color: #0f172a;
}
.rk-tbl th:first-child,
.rk-tbl td:first-child {
    text-align: left;
}
.rk-tbl tbody tr:nth-child(even) td {
    background: #f6f9fd;
}
.rk-tbl tbody tr.rk-aktif td {
    background: #dbeafe;
    color: #1e3a8a;
}
.rk-tbl tfoot td {
    font-weight: 800;
    background: #eaf2ff;
    border-top: 2px solid #3b82f6;
    border-bottom: none;
}
.rk-nama {
    font-weight: 700;
}
.t-untung {
    color: #15803d !important;
    font-weight: 800;
}

.hbar-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 7px;
}
.hbar-name {
    width: 110px;
    flex-shrink: 0;
    text-align: right;
    font-size: 0.72rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.hbar-track {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    border-left: 2px solid #94a3b8;
    padding: 2px 0;
    background-image: repeating-linear-gradient(
        90deg,
        transparent 0,
        transparent calc(20% - 1px),
        #dbe4f0 calc(20% - 1px),
        #dbe4f0 20%
    );
}
.hbar-fill {
    height: 22px;
    border-radius: 0 4px 4px 0;
    transition: width 0.4s ease;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    box-sizing: border-box;
    background: #94a3b8;
}
.hbar-fill.dalam {
    padding-right: 8px;
}
.hbar-fill.h-pend {
    background: #2563eb;
}
.hbar-fill.h-bersih {
    background: #16a34a;
}
.hbar-val {
    font-size: 0.74rem;
    font-weight: 800;
    color: #0f172a;
    white-space: nowrap;
}
.hbar-fill .hbar-val {
    color: #fff;
}

/* D. Cara membaca */
.rk-catatan {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 16px;
    padding: 10px 14px;
    border-radius: 10px;
    background: #e8f1ff;
    border: 1px solid #bfdbfe;
    font-size: 0.76rem;
    font-weight: 600;
    color: #1e3a8a;
}
.rk-catatan-teks {
    color: #475569;
}

/* ===== Responsif ===== */
@media (max-width: 1100px) {
    .rk-dua,
    .rk-dua.rk-bawah {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 900px) {
    .page-header {
        flex-wrap: wrap;
    }
}
@media (max-width: 800px) {
    .rk-persamaan {
        grid-template-columns: minmax(0, 1fr);
    }
    .rk-op {
        text-align: center;
        font-size: 1.5rem;
    }
}
@media (max-width: 700px) {
    .page-container {
        padding: 18px 14px 32px;
        max-width: 100vw;
    }
    .info-status {
        float: none;
        display: block;
        margin: 6px 0 0;
    }
    .filter-field,
    .filter-field select,
    .filter-field select.select-wide {
        width: 100%;
        box-sizing: border-box;
    }
}
@media (max-width: 600px) {
    .rk-wawasan {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (prefers-reduced-motion: reduce) {
    .btn-primary,
    .btn-secondary,
    .month-chip,
    .stat-card,
    .card-ico,
    .hbar-fill,
    .rk-gauge i,
    .spin {
        transition: none !important;
        transform: none !important;
        animation: none !important;
    }
}
</style>
