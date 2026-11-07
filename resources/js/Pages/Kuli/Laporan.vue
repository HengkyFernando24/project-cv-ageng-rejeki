<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Laporan Gaji Kuli</h1>
                <p>
                    Ringkasan dan rincian upah tiap pekerjaan berdasarkan
                    periode yang dipilih.
                </p>
            </div>
            <div class="header-actions">
                <button
                    class="btn-primary"
                    :disabled="laporanPerPekerjaan.length === 0"
                    @click="cetak"
                >
                    <svg
                        class="ico"
                        viewBox="0 0 24 24"
                        v-html="IKON.printer"
                    ></svg>
                    Cetak
                </button>
            </div>
        </header>

        <!-- Identitas laporan -->
        <section class="identity-card">
            <div class="identity-tile">
                <svg class="ico-lg" viewBox="0 0 24 24" v-html="IKON.tim"></svg>
            </div>
            <div class="identity-main">
                <h2>Rincian Upah Kuli</h2>
                <div class="identity-meta">
                    <span class="badge-company">CV AGENG REJEKI</span>
                    <span class="identity-info">
                        <svg
                            class="ico"
                            viewBox="0 0 24 24"
                            v-html="IKON.centang"
                        ></svg>
                        <strong>{{ ringkas.jenis }}</strong> jenis pekerjaan,
                        <strong>{{ ringkas.entri }}</strong> entri
                    </span>
                </div>
            </div>
            <div class="identity-period">
                <span class="identity-period-label">Periode Laporan</span>
                <strong>{{ periodeLabel }}</strong>
            </div>
        </section>

        <!-- Filter periode (sama dengan Laporan Armada) -->
        <section class="filter-bar">
            <div class="month-filter">
                <div class="date-field">
                    <label>Tahun</label>
                    <select v-model="tahunDipilih">
                        <option value="semua">Semua Tahun</option>
                        <option
                            v-for="t in daftarTahun"
                            :key="t"
                            :value="String(t)"
                        >
                            {{ t }}
                        </option>
                    </select>
                </div>
                <div class="date-field">
                    <label>Bulan</label>
                    <select
                        v-model="bulanDipilih"
                        :disabled="tahunDipilih === 'semua'"
                    >
                        <option value="kustom" disabled hidden>Kustom</option>
                        <option value="semua">Semua Bulan</option>
                        <option
                            v-for="b in daftarBulan"
                            :key="b.key"
                            :value="b.key"
                        >
                            {{ b.label }}
                        </option>
                    </select>
                </div>
            </div>
            <div class="date-range">
                <div class="date-field">
                    <label>Dari</label>
                    <input
                        type="date"
                        v-model="dariTanggal"
                        @input="bulanDipilih = 'kustom'"
                    />
                </div>
                <span class="date-sep">–</span>
                <div class="date-field">
                    <label>Sampai</label>
                    <input
                        type="date"
                        v-model="sampaiTanggal"
                        @input="bulanDipilih = 'kustom'"
                    />
                </div>
            </div>
        </section>

        <!-- Kosong -->
        <div v-if="laporanPerPekerjaan.length === 0" class="empty-card">
            <svg
                class="empty-ico"
                viewBox="0 0 24 24"
                v-html="IKON.grafik"
            ></svg>
            <p class="empty-title">
                Belum ada data pekerjaan pada periode ini.
            </p>
            <p class="empty-hint">
                Ubah rentang tanggal, atau pilih "Semua Tahun".
            </p>
        </div>

        <template v-else>
            <!-- Tiga kartu besar: tonase, hari kerja, total upah -->
            <section class="money-grid">
                <div class="money-card tone-blue">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg viewBox="0 0 24 24" v-html="IKON.kubus"></svg
                        ></span>
                        <span class="stat-label">Total Tonase</span>
                    </div>
                    <strong class="money-value"
                        >{{ formatNumber(ringkas.tonase) }} Kg</strong
                    >
                    <span class="stat-sub"
                        >{{ formatTon(ringkas.tonase) }} ton</span
                    >
                </div>

                <div class="money-card tone-amber">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg
                                viewBox="0 0 24 24"
                                v-html="IKON.kalender"
                            ></svg
                        ></span>
                        <span class="stat-label">Total Hari Kerja</span>
                    </div>
                    <strong class="money-value">{{ ringkas.hari }} Hari</strong>
                    <span class="stat-sub"
                        >Dihitung dari tanggal yang berbeda</span
                    >
                </div>

                <div class="money-card tone-green">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg viewBox="0 0 24 24" v-html="IKON.kartu"></svg
                        ></span>
                        <span class="stat-label">Total Upah</span>
                    </div>
                    <strong class="money-value">{{
                        formatRupiah(ringkas.upah)
                    }}</strong>
                    <span class="stat-sub"
                        >Tonase × tarif, ditambah tarif tetap</span
                    >
                </div>
            </section>

            <!-- Angka pendukung -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg
                                viewBox="0 0 24 24"
                                v-html="IKON.centang"
                            ></svg
                        ></span>
                        <span class="stat-label">Jenis Pekerjaan</span>
                    </div>
                    <strong class="stat-value"
                        >{{ ringkas.jenis }} Jenis</strong
                    >
                </div>
                <div class="stat-card">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg viewBox="0 0 24 24" v-html="IKON.daftar"></svg
                        ></span>
                        <span class="stat-label">Jumlah Entri</span>
                    </div>
                    <strong class="stat-value"
                        >{{ ringkas.entri }} Entri</strong
                    >
                </div>
                <div class="stat-card">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg viewBox="0 0 24 24" v-html="IKON.kunci"></svg
                        ></span>
                        <span class="stat-label">Entri Tarif Tetap</span>
                    </div>
                    <strong class="stat-value"
                        >{{ ringkas.entriTetap }} Entri</strong
                    >
                    <span class="stat-sub">Tanpa tonase</span>
                </div>
                <div class="stat-card tone-green">
                    <div class="card-head">
                        <span class="card-ico"
                            ><svg viewBox="0 0 24 24" v-html="IKON.grafik"></svg
                        ></span>
                        <span class="stat-label">Rata-rata Upah per Hari</span>
                    </div>
                    <strong class="stat-value">{{
                        formatRupiah(ringkas.rataHari)
                    }}</strong>
                    <span class="stat-sub">Total upah ÷ hari kerja</span>
                </div>
            </section>

            <!-- Rincian -->
            <section class="breakdown-grid">
                <div class="panel tone-blue">
                    <h3 class="panel-title">Cara Menghitung Total Upah</h3>
                    <div class="flow">
                        <div class="flow-row">
                            <span class="flow-op plus"></span>
                            <div class="flow-text">
                                <span class="flow-name"
                                    >Upah Berdasarkan Tonase</span
                                >
                                <small
                                    >{{ ringkas.entriTonase }} entri, tonase ×
                                    tarif per Kg</small
                                >
                            </div>
                            <strong class="flow-val">{{
                                formatRupiah(ringkas.upahTonase)
                            }}</strong>
                        </div>
                        <div class="flow-row">
                            <span class="flow-op plus"></span>
                            <div class="flow-text">
                                <span class="flow-name">Upah Tarif Tetap</span>
                                <small
                                    >{{ ringkas.entriTetap }} entri tanpa
                                    tonase</small
                                >
                            </div>
                            <strong class="flow-val">{{
                                formatRupiah(ringkas.upahTetap)
                            }}</strong>
                        </div>
                        <div class="flow-row total">
                            <span class="flow-op equal"></span>
                            <div class="flow-text">
                                <span class="flow-name">Total Upah</span>
                                <small>Jumlah seluruh subtotal</small>
                            </div>
                            <strong class="flow-val">{{
                                formatRupiah(ringkas.upah)
                            }}</strong>
                        </div>
                    </div>
                </div>

                <div class="panel tone-green">
                    <h3 class="panel-title">Upah per Pekerjaan</h3>
                    <div v-if="barUpah.length" class="bar-list">
                        <div v-for="m in barUpah" :key="m.nama" class="bar-row">
                            <div class="bar-head">
                                <span class="bar-name"
                                    >{{ m.nama }}
                                    <small>· {{ m.sub }}</small></span
                                >
                                <span class="bar-val">{{ m.label }}</span>
                            </div>
                            <div class="bar-track">
                                <div
                                    class="bar-fill"
                                    :style="{ width: m.persen + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="panel-empty">Belum ada data.</p>
                    <p v-if="barUpah.length" class="panel-note">
                        Panjang batang dibandingkan dengan pekerjaan yang
                        upahnya terbesar.
                    </p>
                </div>

                <div class="panel tone-blue">
                    <h3 class="panel-title">Tonase per Pekerjaan</h3>
                    <div v-if="barTonase.length" class="bar-list">
                        <div
                            v-for="m in barTonase"
                            :key="m.nama"
                            class="bar-row"
                        >
                            <div class="bar-head">
                                <span class="bar-name"
                                    >{{ m.nama }}
                                    <small>· {{ m.sub }}</small></span
                                >
                                <span class="bar-val">{{ m.label }}</span>
                            </div>
                            <div class="bar-track">
                                <div
                                    class="bar-fill"
                                    :style="{ width: m.persen + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="panel-empty">
                        Tidak ada pekerjaan yang memiliki tonase.
                    </p>
                    <p v-if="barTonase.length" class="panel-note">
                        Hanya pekerjaan yang memiliki tonase.
                    </p>
                </div>

                <div class="panel tone-amber">
                    <h3 class="panel-title">Hari Kerja per Pekerjaan</h3>
                    <div v-if="barHari.length" class="bar-list">
                        <div v-for="m in barHari" :key="m.nama" class="bar-row">
                            <div class="bar-head">
                                <span class="bar-name"
                                    >{{ m.nama }}
                                    <small>· {{ m.sub }}</small></span
                                >
                                <span class="bar-val">{{ m.label }}</span>
                            </div>
                            <div class="bar-track">
                                <div
                                    class="bar-fill"
                                    :style="{ width: m.persen + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="panel-empty">Belum ada data.</p>
                </div>
            </section>

            <!-- Tabel -->
            <div class="main-card">
                <!-- Ringkasan per pekerjaan -->
                <div class="table-wrapper">
                    <div class="table-title">
                        <span
                            >Ringkasan per Pekerjaan · {{ periodeLabel }}</span
                        >
                        <span class="title-count"
                            >{{ ringkas.jenis }} jenis</span
                        >
                    </div>
                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pekerjaan</th>
                                    <th>Hari Kerja</th>
                                    <th>Total Tonase</th>
                                    <th>Total Upah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(p, i) in laporanPerPekerjaan"
                                    :key="p.key"
                                >
                                    <td class="text-gray center">
                                        {{ i + 1 }}
                                    </td>
                                    <td class="font-bold">{{ p.nama }}</td>
                                    <td class="center">
                                        <span class="chip"
                                            >{{ p.hariKerja }} Hari</span
                                        >
                                    </td>
                                    <td class="font-bold num text-blue">
                                        {{ formatNumber(p.totalTonase) }} Kg
                                    </td>
                                    <td class="font-bold num text-green">
                                        {{ formatRupiah(p.totalUpah) }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total seluruh pekerjaan</td>
                                    <td class="center">
                                        {{ ringkas.hari }} Hari
                                    </td>
                                    <td class="num">
                                        {{ formatNumber(ringkas.tonase) }} Kg
                                    </td>
                                    <td class="num">
                                        {{ formatRupiah(ringkas.upah) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Rincian tiap pekerjaan -->
                <div
                    v-for="p in laporanPerPekerjaan"
                    :key="p.key"
                    class="table-wrapper"
                >
                    <div class="table-title">
                        <span>Rincian · {{ p.nama }}</span>
                        <span class="title-count"
                            >{{ p.hariKerja }} hari kerja ·
                            {{ formatNumber(p.totalTonase) }} Kg</span
                        >
                    </div>
                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Tonase</th>
                                    <th>Tarif / Kg</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(job, i) in p.baris"
                                    :key="job.id ?? `${p.key}-${i}`"
                                >
                                    <td class="text-gray center">
                                        {{ i + 1 }}
                                    </td>
                                    <td class="center">
                                        <span class="link-blue">{{
                                            formatTanggal(job.tanggal)
                                        }}</span>
                                    </td>
                                    <td class="cell-desc">
                                        {{ job.keterangan || "-" }}
                                    </td>
                                    <td class="font-bold num text-blue">
                                        {{
                                            job.tonase > 0
                                                ? formatNumber(job.tonase) +
                                                  " Kg"
                                                : "-"
                                        }}
                                    </td>
                                    <td class="num text-gray">
                                        {{ formatRupiah(job.tarif)
                                        }}<template v-if="!(job.tonase > 0)">
                                            (tetap)</template
                                        >
                                    </td>
                                    <td class="font-bold num text-green">
                                        {{ formatRupiah(job.total) }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3">Total {{ p.nama }}</td>
                                    <td class="num">
                                        {{ formatNumber(p.totalTonase) }} Kg
                                    </td>
                                    <td></td>
                                    <td class="num">
                                        {{ formatRupiah(p.totalUpah) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="footer-note">
                    <svg
                        class="ico"
                        viewBox="0 0 24 24"
                        v-html="IKON.info"
                    ></svg>
                    <span
                        >Subtotal = tonase × tarif per Kg. Pekerjaan tanpa
                        tonase memakai tarif tetap. Total upah adalah jumlah
                        seluruh subtotal pada periode yang dipilih.</span
                    >
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from "vue";
import axios from "axios";

const gajiData = ref({});
const dariTanggal = ref("");
const sampaiTanggal = ref("");

const fetchGaji = async () => {
    try {
        const response = await axios.get("/api/gaji-kuli");
        gajiData.value = response.data.data;
    } catch (error) {
        console.error("Gagal mengambil data laporan", error);
    }
};

// ===== Ikon (dipakai di layar lewat v-html dan di dokumen cetak) =====
const IKON = {
    printer:
        '<path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 14h10v7H7z"/>',
    tim: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    centang:
        '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
    kubus: '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
    kalender:
        '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
    kartu: '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>',
    daftar: '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
    kunci: '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    grafik: '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    info: '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01"/><path d="M11 12h1v5h1"/>',
};

// ===== Formatter =====
const isoTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : "");
const formatTanggal = (tgl) => {
    const s = isoTanggal(tgl).split("-");
    return s.length < 3 ? "-" : `${s[2]}/${s[1]}/${s[0]}`;
};
const formatRupiah = (n) =>
    new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(Number(n) || 0);
const formatNumber = (n) =>
    new Intl.NumberFormat("id-ID", { maximumFractionDigits: 2 }).format(
        Number(n) || 0,
    );
const formatTon = (n) =>
    ((Number(n) || 0) / 1000).toLocaleString("id-ID", {
        maximumFractionDigits: 1,
    });

// ===== Filter periode (per bulan, sama dengan Laporan Armada) =====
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
const daftarBulan = NAMA_BULAN.map((label, i) => ({
    key: String(i + 1),
    label,
}));

const iso = (d) =>
    new Date(d.getTime() - d.getTimezoneOffset() * 60000)
        .toISOString()
        .slice(0, 10);

// Default: bulan berjalan. Ganti ke "semua" kalau ingin awalnya menampilkan semua data.
const sekarang = new Date();
const tahunDipilih = ref(String(sekarang.getFullYear()));
const bulanDipilih = ref(String(sekarang.getMonth() + 1));

// Isi otomatis kolom Dari & Sampai mengikuti tahun/bulan yang dipilih
const terapkanFilter = () => {
    if (bulanDipilih.value === "kustom") return; // tanggal diubah manual
    if (tahunDipilih.value === "semua") {
        dariTanggal.value = "";
        sampaiTanggal.value = "";
        return;
    }
    const y = Number(tahunDipilih.value);
    if (bulanDipilih.value === "semua") {
        dariTanggal.value = iso(new Date(y, 0, 1));
        sampaiTanggal.value = iso(new Date(y, 11, 31));
    } else {
        const m = Number(bulanDipilih.value);
        dariTanggal.value = iso(new Date(y, m - 1, 1));
        sampaiTanggal.value = iso(new Date(y, m, 0));
    }
};

// Ganti tahun saat sedang "Kustom" -> kembali ke "Semua Bulan" supaya filter tetap bekerja
watch(tahunDipilih, () => {
    if (bulanDipilih.value === "kustom") bulanDipilih.value = "semua";
    terapkanFilter();
});
watch(bulanDipilih, terapkanFilter);
terapkanFilter(); // set tanggal awal saat halaman dibuka

// Label periode untuk tampilan layar dan isi dokumen cetak
const periodeLabel = computed(() => {
    if (!dariTanggal.value && !sampaiTanggal.value) return "Semua waktu";
    return `${dariTanggal.value ? formatTanggal(dariTanggal.value) : "Awal"} – ${sampaiTanggal.value ? formatTanggal(sampaiTanggal.value) : "Sekarang"}`;
});

// Label periode khusus nama file, bulan selalu berupa huruf.
// Contoh: "Oktober 2026", "Tahun 2026", "Agustus - Oktober 2026",
// "01 Oktober 2026 sd 15 Oktober 2026", "Semua Waktu"
const labelPeriodeFile = computed(() => {
    if (!dariTanggal.value && !sampaiTanggal.value) return "Semua Waktu";

    const parse = (s) => {
        const [y, m, d] = s.split("-").map(Number);
        return { y, m, d };
    };
    const hariTerakhir = (y, m) => new Date(y, m, 0).getDate();
    const tglHuruf = (s) => {
        const { y, m, d } = parse(s);
        return `${String(d).padStart(2, "0")} ${NAMA_BULAN[m - 1]} ${y}`;
    };

    if (dariTanggal.value && sampaiTanggal.value) {
        const a = parse(dariTanggal.value);
        const b = parse(sampaiTanggal.value);

        // Satu bulan penuh
        if (
            a.y === b.y &&
            a.m === b.m &&
            a.d === 1 &&
            b.d === hariTerakhir(b.y, b.m)
        ) {
            return `${NAMA_BULAN[a.m - 1]} ${a.y}`;
        }

        // Setahun penuh
        if (a.y === b.y && a.m === 1 && a.d === 1 && b.m === 12 && b.d === 31) {
            return `Tahun ${a.y}`;
        }

        // Beberapa bulan penuh
        if (a.d === 1 && b.d === hariTerakhir(b.y, b.m)) {
            if (a.y === b.y) {
                return `${NAMA_BULAN[a.m - 1]} - ${NAMA_BULAN[b.m - 1]} ${a.y}`;
            }
            return `${NAMA_BULAN[a.m - 1]} ${a.y} - ${NAMA_BULAN[b.m - 1]} ${b.y}`;
        }

        // Rentang bebas
        return `${tglHuruf(dariTanggal.value)} sd ${tglHuruf(sampaiTanggal.value)}`;
    }

    if (dariTanggal.value) return `Mulai ${tglHuruf(dariTanggal.value)}`;
    return `Sampai ${tglHuruf(sampaiTanggal.value)}`;
});

// Nama file bersih, contoh: "Laporan Gaji Kuli - Oktober 2026"
const namaFileLaporan = () =>
    `Laporan Gaji Kuli - ${labelPeriodeFile.value}`
        .replace(/[\\/:*?"<>|]/g, "")
        .replace(/\s+/g, " ")
        .trim();

// ===== Data =====
// 1) Ratakan data (tanggal -> daftar_pekerjaan), belum difilter
const dataMentah = computed(() => {
    const flat = [];
    Object.values(gajiData.value || {}).forEach((hari) => {
        (hari.daftar_pekerjaan || []).forEach((job) => {
            flat.push({
                ...job,
                pekerjaan: String(job.pekerjaan ?? "").trim(),
                tanggal: isoTanggal(job.tanggal),
                tonase: Number(job.tonase) || 0,
                tarif: Number(job.tarif) || 0,
                total: Number(job.total) || 0,
            });
        });
    });
    return flat;
});

// Daftar tahun dari data (ditambah tahun berjalan), terbaru di atas
const daftarTahun = computed(() => {
    const set = new Set([sekarang.getFullYear()]);
    dataMentah.value.forEach((j) => {
        const y = parseInt(j.tanggal.slice(0, 4), 10);
        if (y) set.add(y);
    });
    return [...set].sort((a, b) => b - a);
});

// 2) Terapkan filter periode
const semuaPekerjaan = computed(() =>
    dataMentah.value.filter((job) => {
        if (dariTanggal.value && job.tanggal < dariTanggal.value) return false;
        if (sampaiTanggal.value && job.tanggal > sampaiTanggal.value)
            return false;
        return true;
    }),
);

// 3) Kelompokkan per pekerjaan, blok diurutkan berdasarkan tanggal paling awal
const laporanPerPekerjaan = computed(() => {
    const peta = {};

    semuaPekerjaan.value.forEach((job) => {
        const key = job.pekerjaan.toLowerCase();
        if (!peta[key]) peta[key] = { key, nama: job.pekerjaan, items: [] };
        peta[key].items.push(job);
    });

    return Object.values(peta)
        .map((p) => {
            // Urutkan entri: tanggal lebih dulu, lalu id
            const items = [...p.items].sort((a, b) => {
                if (a.tanggal !== b.tanggal)
                    return a.tanggal < b.tanggal ? -1 : 1;
                return (Number(a.id) || 0) - (Number(b.id) || 0);
            });

            const perTanggalMap = {};
            items.forEach((job) => {
                (perTanggalMap[job.tanggal] ||= []).push(job);
            });

            const perTanggal = Object.keys(perTanggalMap)
                .sort((a, b) => (a < b ? -1 : a > b ? 1 : 0))
                .map((tanggal) => ({
                    tanggal,
                    pekerjaan: perTanggalMap[tanggal],
                }));

            return {
                key: p.key,
                nama: p.nama,
                perTanggal,
                tanggalAwal: perTanggal[0]?.tanggal || "",
                baris: perTanggal.flatMap((h) => h.pekerjaan),
                hariKerja: perTanggal.length,
                jumlahEntri: items.length,
                totalTonase: items.reduce((n, j) => n + j.tonase, 0),
                totalUpah: items.reduce((n, j) => n + j.total, 0),
            };
        })
        .sort((a, b) => {
            if (a.tanggalAwal !== b.tanggalAwal)
                return a.tanggalAwal < b.tanggalAwal ? -1 : 1;
            return a.nama.localeCompare(b.nama);
        });
});

// 4) Ringkasan keseluruhan
const ringkas = computed(() => {
    const list = semuaPekerjaan.value;
    const jumlah = (arr, fn) => arr.reduce((n, j) => n + fn(j), 0);
    const bertonase = list.filter((j) => j.tonase > 0);
    const tetap = list.filter((j) => !(j.tonase > 0));
    const upah = jumlah(list, (j) => j.total);
    const hari = new Set(list.map((j) => j.tanggal)).size;

    return {
        jenis: laporanPerPekerjaan.value.length,
        entri: list.length,
        hari,
        tonase: jumlah(list, (j) => j.tonase),
        upah,
        upahTonase: jumlah(bertonase, (j) => j.total),
        entriTonase: bertonase.length,
        upahTetap: jumlah(tetap, (j) => j.total),
        entriTetap: tetap.length,
        rataHari: hari ? Math.round(upah / hari) : 0,
    };
});

// 5) Data batang: nilai terbesar = 100%, minimal 4% supaya tetap terlihat
const buatBar = (list, nilaiFn, labelFn, subFn) => {
    const arr = list
        .map((p) => ({
            nama: p.nama,
            nilai: nilaiFn(p),
            label: labelFn(p),
            sub: subFn(p),
        }))
        .filter((x) => x.nilai > 0)
        .sort((a, b) => b.nilai - a.nilai);
    const max = Math.max(...arr.map((x) => x.nilai), 0);
    return arr.map((x) => ({
        ...x,
        persen: max > 0 ? Math.max(4, Math.round((x.nilai / max) * 100)) : 0,
    }));
};
const barUpah = computed(() =>
    buatBar(
        laporanPerPekerjaan.value,
        (p) => p.totalUpah,
        (p) => formatRupiah(p.totalUpah),
        (p) => `${p.hariKerja} Hari`,
    ),
);
const barTonase = computed(() =>
    buatBar(
        laporanPerPekerjaan.value,
        (p) => p.totalTonase,
        (p) => `${formatNumber(p.totalTonase)} Kg`,
        (p) => `${p.hariKerja} Hari`,
    ),
);
const barHari = computed(() =>
    buatBar(
        laporanPerPekerjaan.value,
        (p) => p.hariKerja,
        (p) => `${p.hariKerja} Hari`,
        (p) => `${p.jumlahEntri} Entri`,
    ),
);

// =====================================================================
//  CETAK / PDF
//  - Setiap tabel = satu pekerjaan pada satu tanggal
//  - Judul bar: nama pekerjaan (kiri) dan tanggal + jumlah entri (kanan)
// =====================================================================
const esc = (v) =>
    (v ?? "")
        .toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");

// "2026-10-22" -> "Kamis, 22 Oktober 2026"
const labelHariCetak = (t) => {
    const [y, m, d] = String(t).split("-").map(Number);
    return new Date(y, m - 1, d).toLocaleDateString("id-ID", {
        weekday: "long",
        day: "2-digit",
        month: "long",
        year: "numeric",
    });
};

const cetak = async () => {
    if (laporanPerPekerjaan.value.length === 0) return;

    const rp = formatRupiah;
    const kg = (n) => `${formatNumber(n)} Kg`;
    const r = ringkas.value;
    const daftar = laporanPerPekerjaan.value;
    const tanggalCetak = new Date().toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
    const pct = (v) =>
        r.upah > 0
            ? `${((v / r.upah) * 100).toLocaleString("id-ID", { maximumFractionDigits: 1 })}%`
            : "-";

    const ikon = (d, c, s = 12) =>
        `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">${d}</svg>`;

    // Satu tabel utuh: judul (kiri) dan keterangan (kanan) sebagai baris pertama thead
    const tabel = (judul, meta, head, body, foot, widths = []) => `
        <div class="tw">
            <table>
                ${widths.length ? `<colgroup>${widths.map((x) => `<col style="width:${x}%">`).join("")}</colgroup>` : ""}
                <thead>
                    <tr><th colspan="${head.length}" class="tt">
                        <div class="tt-inner">
                            <span>${esc(judul)}</span>
                            ${meta ? `<span class="tt-meta">${esc(meta)}</span>` : ""}
                        </div>
                    </th></tr>
                    <tr>${head.map((h) => `<th>${h}</th>`).join("")}</tr>
                </thead>
                ${body}
                ${foot}
            </table>
        </div>`;

    const kop = `
        <div class="kop">
            <div>
                <h1>CV AGENG REJEKI</h1>
                <p>Laporan Gaji Kuli</p>
            </div>
            <div class="kop-r">
                <div><b>Periode:</b> ${esc(periodeLabel.value)}</div>
                <div><b>Jenis Pekerjaan:</b> ${r.jenis}</div>
                <div><b>Tanggal Cetak:</b> ${esc(tanggalCetak)}</div>
            </div>
        </div>`;

    // ===== Lima kartu ringkasan =====
    const kartuDef = [
        {
            label: "Total Hari Kerja",
            nilai: `${r.hari} Hari`,
            sub: "Dihitung dari tanggal berbeda",
            k: "k-hari",
            ic: IKON.kalender,
            ic2: "#1e3a8a",
        },
        {
            label: "Jumlah Entri",
            nilai: `${r.entri} Entri`,
            sub: `${r.jenis} jenis pekerjaan`,
            k: "k-jumlah",
            ic: IKON.daftar,
            ic2: "#ffffff",
        },
        {
            label: "Total Tonase",
            nilai: kg(r.tonase),
            sub: `${formatTon(r.tonase)} ton`,
            k: "k-tonase",
            ic: IKON.kubus,
            ic2: "#ffffff",
        },
        {
            label: "Rata-rata Upah / Hari",
            nilai: rp(r.rataHari),
            sub: "Total upah ÷ hari kerja",
            k: "k-rata",
            ic: IKON.grafik,
            ic2: "#ffffff",
        },
        {
            label: "Total Upah",
            nilai: rp(r.upah),
            sub: "Tonase × tarif, ditambah tarif tetap",
            k: "k-upah",
            ic: IKON.kartu,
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
            <div class="kc-sub">${esc(k.sub)}</div>
        </div>`,
        )
        .join("");

    // ===== Ringkasan per pekerjaan =====
    const ringkasRows = daftar
        .map(
            (p, i) => `
        <tr>
            <td>${i + 1}</td>
            <td class="b">${esc(p.nama)}</td>
            <td>${p.hariKerja} Hari</td>
            <td class="r">${kg(p.totalTonase)}</td>
            <td class="r">${rp(p.totalUpah)}</td>
            <td class="r">${pct(p.totalUpah)}</td>
        </tr>`,
        )
        .join("");
    const ringkasHtml = tabel(
        `Ringkasan per Pekerjaan · ${periodeLabel.value}`,
        `${r.jenis} jenis pekerjaan`,
        [
            "No",
            "Pekerjaan",
            "Hari Kerja",
            "Total Tonase",
            "Total Upah",
            "Porsi Upah",
        ],
        `<tbody>${ringkasRows}</tbody>`,
        `<tfoot><tr>
            <td colspan="2">Total ${esc(periodeLabel.value)}</td>
            <td>${r.hari} Hari</td>
            <td class="r">${kg(r.tonase)}</td>
            <td class="r">${rp(r.upah)}</td>
            <td class="r">${r.upah > 0 ? "100%" : "-"}</td>
        </tr></tfoot>`,
        [5, 27, 13, 16, 22, 17],
    );

    // ===== Rincian: satu tabel per hari, nama pekerjaan di kiri judul, tanggal di kanan judul =====
    const HEAD_RINCIAN = [
        "No",
        "Keterangan",
        "Tonase",
        "Tarif / Kg",
        "Total Upah",
    ];
    const WIDTH_RINCIAN = [6, 40, 16, 18, 20];

    const rincianHtml = daftar
        .map((p) => {
            const tabelHari = p.perTanggal
                .map((h) => {
                    const body = `<tbody>${h.pekerjaan
                        .map(
                            (j, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td class="ket">${esc(j.keterangan || "-")}</td>
                    <td class="r">${j.tonase > 0 ? kg(j.tonase) : "-"}</td>
                    <td class="r">${rp(j.tarif)}${j.tonase > 0 ? "" : " (tetap)"}</td>
                    <td class="r">${rp(j.total)}</td>
                </tr>`,
                        )
                        .join("")}</tbody>`;
                    const foot = `
                <tfoot><tr class="sub">
                    <td colspan="2">Subtotal ${h.pekerjaan.length} entri</td>
                    <td class="r">${kg(h.pekerjaan.reduce((n, j) => n + j.tonase, 0))}</td>
                    <td></td>
                    <td class="r">${rp(h.pekerjaan.reduce((n, j) => n + j.total, 0))}</td>
                </tr></tfoot>`;
                    return tabel(
                        p.nama,
                        `${labelHariCetak(h.tanggal)} · ${h.pekerjaan.length} entri`,
                        HEAD_RINCIAN,
                        body,
                        foot,
                        WIDTH_RINCIAN,
                    );
                })
                .join("");

            const totalPekerjaan = tabel(
                `Total ${p.nama}`,
                `${p.hariKerja} hari kerja · ${p.jumlahEntri} entri`,
                HEAD_RINCIAN,
                "",
                `<tfoot><tr>
                <td colspan="2">Total ${esc(p.nama)}</td>
                <td class="r">${kg(p.totalTonase)}</td>
                <td></td>
                <td class="r">${rp(p.totalUpah)}</td>
            </tr></tfoot>`,
                WIDTH_RINCIAN,
            );

            return tabelHari + totalPekerjaan;
        })
        .join("");

    // ===== Halaman akhir: persamaan upah + grafik batang =====
    const barRow = (m, warna) => {
        const dalam = m.persen >= 40;
        return `
        <div class="brow">
            <span class="bn">${esc(m.nama)}</span>
            <div class="btrack">
                ${m.persen > 0 ? `<div class="bfill" style="width:${m.persen}%;background:${warna}">${dalam ? `<span>${esc(m.label)}</span>` : ""}</div>` : ""}
                ${dalam ? "" : `<span class="bv">${esc(m.label)}</span>`}
            </div>
        </div>`;
    };
    const barBox = (judul, list, warna) => `
        <div class="bar-box">
            <div class="bar-t">${esc(judul)}</div>
            ${
                list.length
                    ? list
                          .slice(0, 8)
                          .map((m) => barRow(m, warna))
                          .join("")
                    : '<div class="kosong">Belum ada data.</div>'
            }
        </div>`;

    const halamanAkhir = `
        <section class="blok">
            <div class="banner">
                <div>
                    <h2>Rekap Upah Kuli</h2>
                    <p>Semua pekerjaan / ${esc(periodeLabel.value)}</p>
                </div>
                <div class="banner-kanan">
                    <span class="pill" style="background:#0369a1">${r.hari} hari kerja</span>
                    <span>${r.entri} entri · ${r.jenis} jenis · ${kg(r.tonase)}</span>
                </div>
            </div>

            <div class="kpi-row">
                <div class="kpi" style="background:#1d4ed8">
                    <small>Upah Tonase</small>
                    <strong>${rp(r.upahTonase)}</strong>
                    <em>Tonase × tarif per Kg (${r.entriTonase} entri)</em>
                </div>
                <span class="op">+</span>
                <div class="kpi" style="background:#ea580c">
                    <small>Upah Tetap</small>
                    <strong>${rp(r.upahTetap)}</strong>
                    <em>Tarif tetap tanpa tonase (${r.entriTetap} entri)</em>
                </div>
                <span class="op">=</span>
                <div class="kpi" style="background:#16a34a">
                    <small>Total Upah</small>
                    <strong>${rp(r.upah)}</strong>
                    <em>Sebelum dipotong bon</em>
                </div>
            </div>

            <div class="bar-grid">
                ${barBox("Upah Per Pekerjaan", barUpah.value, "#16a34a")}
                ${barBox("Tonase Per Pekerjaan", barTonase.value, "#2563eb")}
                ${barBox("Hari Kerja Per Pekerjaan", barHari.value, "#d97706")}
            </div>
        </section>`;

    const css = `
        @page { size: A4 landscape; margin: 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #fff; color: #0f172a;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 7.5pt; }

        /* Pemisah halaman */
        .hal { break-before: page; page-break-before: always; }
        body > .hal:first-child { break-before: auto; page-break-before: auto; }
        .blok { break-inside: avoid; page-break-inside: avoid; }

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

        /* Tabel: satu tabel utuh, judul di thead */
        .tw { border: 1.5px solid #3b82f6; border-radius: 8px; overflow: hidden; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #000; padding: 3px 5px; text-align: center; vertical-align: middle;
            font-size: 7pt; color: #0f172a; background: #fff; overflow-wrap: anywhere; word-break: break-word; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }

        .tt { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6); color: #fff; font-weight: 800;
            font-size: 9pt; padding: 5px 9px; text-align: left; border: 1px solid #000; }
        .tt-inner { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; }
        .tt-meta { font-size: 8.5pt; font-weight: 800; color: #ffffff; white-space: nowrap; }

        thead tr:nth-child(2) th { background: #dbeafe; color: #1e3a8a; font-weight: 800; font-size: 6.8pt; padding: 4px 3px; }

        tbody td { font-weight: 600; }
        tr.sub td { background: #eaf2ff; color: #334155; font-weight: 800; }
        tfoot td { background: #1d4ed8; color: #fff; font-weight: 800; padding: 4px 3px; white-space: nowrap; }

        .r { white-space: nowrap; font-weight: 700; }
        .b { font-weight: 800; }
        td.ket { font-size: 6pt; line-height: 1.2; font-weight: 500; white-space: normal; }
        .kosong { text-align: center; color: #475569; padding: 8px; }

        /* Pill, banner, dan kartu persamaan */
        .pill { display: inline-block; color: #fff; font-weight: 800; font-size: 7pt; padding: 2px 10px; border-radius: 999px; white-space: nowrap; }
        .banner { background: #1e3a8a; color: #fff; border-radius: 8px 8px 0 0; padding: 12px 16px;
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .banner h2 { margin: 0; font-size: 14pt; font-weight: 800; }
        .banner p { margin: 2px 0 0; font-size: 8.5pt; color: #dbeafe; }
        .banner-kanan { display: flex; align-items: center; gap: 10px; font-size: 8pt; }
        .banner .pill { font-size: 9pt; padding: 4px 16px; }
        .kpi-row { display: grid; grid-template-columns: 1fr 22px 1fr 22px 1fr; align-items: center; gap: 4px; margin-bottom: 10px; }
        .op { font-size: 16pt; font-weight: 800; color: #64748b; text-align: center; }
        .kpi { border-radius: 8px; padding: 9px 12px; color: #fff; }
        .kpi small { display: block; font-size: 8.5pt; font-weight: 700; }
        .kpi strong { display: block; font-size: 15pt; font-weight: 800; margin: 2px 0; }
        .kpi em { font-style: normal; font-size: 7.5pt; }

        /* Grafik batang mendatar */
        .bar-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; }
        .bar-box { background: #f1f5fa; border: 1px solid #d6e4f7; border-radius: 8px; padding: 6px 8px; break-inside: avoid; }
        .bar-t { text-align: center; font-weight: 800; font-size: 8pt; color: #1e3a8a; margin-bottom: 5px; }
        .brow { display: flex; align-items: center; gap: 6px; margin-bottom: 4px; }
        .bn { width: 72px; flex: none; text-align: right; font-size: 6pt; font-weight: 700; text-transform: uppercase; color: #475569; }
        .btrack { flex: 1; min-width: 0; display: flex; align-items: center; gap: 5px;
            border-left: 2px solid #94a3b8;
            background-image: repeating-linear-gradient(90deg, transparent 0, transparent calc(20% - 1px), #dbe4f0 calc(20% - 1px), #dbe4f0 20%); }
        .bfill { flex: none; height: 11px; border-radius: 0 3px 3px 0; display: flex; align-items: center; justify-content: flex-end;
            padding-right: 4px; color: #fff; font-size: 6pt; font-weight: 800; }
        .bfill span { white-space: nowrap; }
        .bv { font-size: 6pt; font-weight: 800; white-space: nowrap; color: #0f172a; }

        .footer-note { margin-top: 8px; background: #fff; border: 1px solid #cbd5e1; border-radius: 999px; padding: 3px 12px;
            font-size: 6.5pt; color: #334155; }
    `;

    // Nama file PDF: browser memakai judul dokumen sebagai nama file saat "Simpan sebagai PDF"
    const namaFile = namaFileLaporan();

    const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>${esc(namaFile)}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>${css}</style>
</head>
<body>
    <div class="hal">
        ${kop}
        <div class="kc-grid">${kartuHtml}</div>
        ${ringkasHtml}
    </div>
    <div class="hal">
        ${kop}
        ${rincianHtml}
    </div>
    <div class="hal">
        ${kop}
        ${halamanAkhir}
        <div class="footer-note">Subtotal = tonase × tarif per Kg. Pekerjaan tanpa tonase memakai tarif tetap. Total upah adalah jumlah seluruh subtotal pada periode yang dipilih.</div>
    </div>
</body>
</html>`;

    // Judul halaman utama ikut diganti sementara, lalu dipulihkan setelah dialog cetak
    const judulAsli = document.title;
    document.title = namaFile;
    const pulihkan = () => {
        document.title = judulAsli;
        window.removeEventListener("afterprint", pulihkan);
    };
    window.addEventListener("afterprint", pulihkan);
    setTimeout(pulihkan, 30000);

    document.getElementById("print-frame-kuli")?.remove();

    const frame = document.createElement("iframe");
    frame.id = "print-frame-kuli";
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

onMounted(fetchGaji);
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
    --green: #16a34a;
    --green-dark: #15803d;
    --amber: #d97706;
    --amber-dark: #b45309;
    --muted: #475569;
    --line: #e2e8f0;

    padding: 28px 32px 40px;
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
    max-width: calc(100vw - 270px);
    box-sizing: border-box;
    overflow-x: hidden;
    background-color: #dbeafe;
    background-image: linear-gradient(180deg, #dbeafe 0%, #c7dcff 100%);
    background-attachment: fixed;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.page-container svg {
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.ico-lg {
    width: 26px;
    height: 26px;
}

/* ===== Header ===== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.header-text h1 {
    display: inline-block;
    margin: 0 0 4px;
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background-image: linear-gradient(
        90deg,
        #1e3a8a 0%,
        #2563eb 60%,
        #0369a1 100%
    );
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

.header-text p {
    margin: 0;
    color: var(--muted);
    font-size: 0.92rem;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.btn-primary {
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
    color: #fff;
    background-image: linear-gradient(
        135deg,
        #3b82f6 0%,
        #2563eb 55%,
        #1d4ed8 100%
    );
    box-shadow: 0 4px 12px -4px rgba(37, 99, 235, 0.55);
    transition: filter 0.15s ease;
}

.btn-primary:hover:not(:disabled) {
    filter: brightness(1.08);
}

.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-primary:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

/* ===== Identitas ===== */
.identity-card {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    color: #fff;
    border-radius: 14px;
    padding: 20px 24px;
    background-color: #1e40af;
    background-image: linear-gradient(
        120deg,
        #1e3a8a 0%,
        #1d4ed8 55%,
        #1e40af 100%
    );
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.identity-tile {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brand-dark);
    background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
}

.identity-main {
    flex: 1;
    min-width: 220px;
}

.identity-main h2 {
    margin: 0 0 8px;
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.identity-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.badge-company {
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    white-space: nowrap;
    color: var(--brand-dark);
    background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
}

.identity-info {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.88rem;
    opacity: 0.95;
}

.identity-period {
    display: flex;
    flex-direction: column;
    gap: 2px;
    text-align: right;
    border-radius: 12px;
    padding: 10px 16px;
    background-image: linear-gradient(
        135deg,
        rgba(255, 255, 255, 0.24) 0%,
        rgba(255, 255, 255, 0.08) 100%
    );
}

.identity-period-label {
    font-size: 0.75rem;
    opacity: 0.85;
}

.identity-period strong {
    font-size: 0.95rem;
}

/* ===== Filter ===== */
.filter-bar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    border-radius: 12px;
    padding: 14px 16px;
    background-image: linear-gradient(
        120deg,
        #e7effb 0%,
        #f3f7fc 55%,
        #e3ecf9 100%
    );
    border: 1.5px solid #93c5fd;
}

.month-filter {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}

.date-range {
    display: flex;
    align-items: flex-end;
    gap: 10px;
}

.date-sep {
    color: var(--muted);
    padding-bottom: 9px;
}

.date-field label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 4px;
}

.date-field input,
.date-field select {
    padding: 8px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    font-family: inherit;
    font-size: 0.88rem;
    color: var(--ink);
}

.date-field select {
    min-width: 150px;
    cursor: pointer;
}

.date-field input:focus,
.date-field select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.date-field select:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* ===== Kartu ikon (dipakai kartu besar dan kecil) ===== */
.card-head {
    display: flex;
    align-items: center;
    gap: 12px;
}

.card-ico {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

.card-ico svg {
    width: 26px;
    height: 26px;
}

.stat-label {
    font-size: 1.05rem;
    font-weight: 600;
}

.stat-sub {
    font-size: 0.78rem;
    font-weight: 600;
}

/* ===== Tiga kartu besar ===== */
.money-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.money-card {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
    padding: 18px 20px;
    border-radius: 14px;
    color: #fff;
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}

.money-card .card-head {
    gap: 14px;
}

.money-card .card-ico {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    color: #fff;
    background-image: linear-gradient(
        135deg,
        rgba(255, 255, 255, 0.34) 0%,
        rgba(255, 255, 255, 0.1) 100%
    );
}

.money-card .card-ico svg {
    width: 32px;
    height: 32px;
}

.money-card .stat-label,
.money-card .stat-sub {
    color: rgba(255, 255, 255, 0.9);
}

.money-value {
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.money-card.tone-blue {
    background-color: #1d4ed8;
    background-image: linear-gradient(
        135deg,
        #2c63d0 0%,
        #1d4ed8 55%,
        #1e3a8a 100%
    );
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.money-card.tone-amber {
    background-color: #d97706;
    background-image: linear-gradient(
        135deg,
        #e58a1f 0%,
        #d97706 55%,
        #b45309 100%
    );
    box-shadow: 0 8px 24px -12px rgba(217, 119, 6, 0.6);
}

.money-card.tone-green {
    background-color: #15803d;
    background-image: linear-gradient(
        135deg,
        #22904f 0%,
        #15803d 55%,
        #14532d 100%
    );
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}

.money-card:hover {
    transform: translateY(-8px) scale(1.015);
}

.money-card.tone-blue:hover {
    box-shadow: 0 26px 40px -18px rgba(29, 78, 216, 0.75);
}

.money-card.tone-amber:hover {
    box-shadow: 0 26px 40px -18px rgba(217, 119, 6, 0.75);
}

.money-card.tone-green:hover {
    box-shadow: 0 26px 40px -18px rgba(21, 128, 61, 0.75);
}

.money-card:hover .card-ico {
    transform: scale(1.1) rotate(-5deg);
}

/* ===== Kartu kecil ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 14px;
}

.stat-card {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
    padding: 15px 18px;
    border-radius: 12px;
    border: 1.5px solid #93c5fd;
    border-left: 5px solid var(--brand);
    background-image: linear-gradient(135deg, #ffffff 0%, #e2ebfa 100%);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        border-color 0.2s ease;
}

.stat-card .card-ico {
    color: var(--brand-dark);
    background-image: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
}

.stat-card .stat-label,
.stat-card .stat-sub {
    color: var(--muted);
}

.stat-value {
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 30px -16px rgba(37, 99, 235, 0.55);
    border-color: #60a5fa;
}

.stat-card:hover .card-ico {
    transform: scale(1.1) rotate(-5deg);
}

.stat-card.tone-green {
    border-color: #86efac;
    border-left-color: var(--green);
    background-image: linear-gradient(135deg, #ffffff 0%, #d8f0e0 100%);
}

.stat-card.tone-green .card-ico {
    color: var(--green-dark);
    background-image: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
}

.stat-card.tone-green .stat-label,
.stat-card.tone-green .stat-value {
    color: var(--green-dark);
}

.stat-card.tone-green:hover {
    box-shadow: 0 18px 30px -16px rgba(22, 163, 74, 0.55);
    border-color: #4ade80;
}

/* ===== Panel rincian ===== */
.breakdown-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.panel {
    padding: 18px 20px;
    border-radius: 12px;
    border: 1.5px solid #93c5fd;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.06);
    background-image: linear-gradient(145deg, #ffffff 0%, #e6eefa 100%);
}

.panel-title {
    margin: 0 0 14px;
    font-size: 0.9rem;
    font-weight: 800;
    color: var(--brand-deep);
    padding-left: 10px;
    border-left: 3px solid var(--brand);
}

.panel-empty {
    margin: 0;
    color: var(--muted);
    font-size: 0.88rem;
}

.panel-note {
    margin: 14px 0 0;
    font-size: 0.76rem;
    color: var(--muted);
}

.panel.tone-green {
    border-color: #86efac;
    background-image: linear-gradient(145deg, #ffffff 0%, #dcf0e2 100%);
}

.panel.tone-green .panel-title {
    border-left-color: var(--green);
    color: var(--green-dark);
}

.panel.tone-amber {
    border-color: #fcd34d;
    background-image: linear-gradient(145deg, #ffffff 0%, #fdeccb 100%);
}

.panel.tone-amber .panel-title {
    border-left-color: var(--amber);
    color: var(--amber-dark);
}

/* Batang: jalur putih sebagai acuan */
.bar-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.bar-head {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
    font-size: 0.85rem;
}

.bar-name {
    font-weight: 700;
}

.bar-name small {
    color: var(--muted);
    font-weight: 500;
}

.bar-val {
    font-weight: 700;
    color: var(--brand-dark);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.bar-track {
    height: 9px;
    background: #fff;
    border-radius: 999px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    border-radius: 999px;
    transition: width 0.3s ease;
    background-image: linear-gradient(90deg, #7aa7e8 0%, #3b6fd4 100%);
}

.panel.tone-green .bar-val {
    color: var(--green-dark);
}

.panel.tone-green .bar-fill {
    background-image: linear-gradient(90deg, #6cc48a 0%, #2a9050 100%);
}

.panel.tone-amber .bar-val {
    color: var(--amber-dark);
}

.panel.tone-amber .bar-fill {
    background-image: linear-gradient(90deg, #f2b45a 0%, #d97706 100%);
}

/* Alur perhitungan */
.flow {
    display: flex;
    flex-direction: column;
}

.flow-row {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 2px;
    border-radius: 12px;
    border-bottom: 1px dashed var(--line);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}

.flow-row:hover {
    transform: translateY(-4px) scale(1.012);
    z-index: 2;
    box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.55);
    background-color: rgba(255, 255, 255, 0.92);
}

.flow-op {
    position: relative;
    display: block;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    flex-shrink: 0;
    transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
}

.flow-op::before,
.flow-op::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    background: currentColor;
    border-radius: 2px;
}

.flow-op.plus {
    background: #dbeafe;
    color: var(--brand-dark);
}

.flow-op.plus::before {
    width: 10px;
    height: 2.5px;
    transform: translate(-50%, -50%);
}

.flow-op.plus::after {
    width: 2.5px;
    height: 10px;
    transform: translate(-50%, -50%);
}

.flow-op.equal {
    background: var(--green-dark);
    color: #fff;
}

.flow-op.equal::before {
    width: 10px;
    height: 2.5px;
    transform: translate(-50%, calc(-50% - 3px));
}

.flow-op.equal::after {
    width: 10px;
    height: 2.5px;
    transform: translate(-50%, calc(-50% + 3px));
}

.flow-row:hover .flow-op {
    transform: scale(1.12) rotate(-6deg);
}

.flow-text {
    flex: 1;
    min-width: 0;
}

.flow-name {
    display: block;
    font-weight: 700;
    font-size: 0.88rem;
}

.flow-text small {
    color: var(--muted);
    font-size: 0.75rem;
}

.flow-val {
    font-variant-numeric: tabular-nums;
    font-weight: 800;
    font-size: 0.95rem;
    white-space: nowrap;
    color: var(--brand-dark);
}

.flow-row.total {
    margin-top: 8px;
    padding: 14px 12px;
    color: #fff;
    border-bottom: none;
    background-color: #15803d;
    background-image: linear-gradient(
        120deg,
        #2a9050 0%,
        #15803d 55%,
        #14532d 100%
    );
}

.flow-row.total:hover {
    background-color: #15803d;
    box-shadow: 0 18px 28px -12px rgba(21, 128, 61, 0.75);
}

.flow-row.total .flow-op {
    background: #fff;
    color: var(--green-dark);
}

.flow-row.total small {
    color: rgba(255, 255, 255, 0.8);
}

.flow-row.total .flow-val {
    font-size: 1.1rem;
    color: #fff;
}

/* ===== Tabel ===== */
.main-card {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
    padding: 22px;
    border-radius: 14px;
    border: 1.5px solid #93c5fd;
    background-image: linear-gradient(160deg, #f4f7fc 0%, #e8eef9 100%);
    box-shadow:
        0 1px 2px rgba(30, 58, 138, 0.05),
        0 8px 24px -12px rgba(37, 99, 235, 0.18);
}

.table-wrapper {
    background: #fff;
    border: 1.5px solid #60a5fa;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(30, 58, 138, 0.1);
}

.table-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 20px;
    color: #fff;
    font-size: 0.88rem;
    font-weight: 700;
    background-color: #1d4ed8;
    background-image: linear-gradient(
        100deg,
        #1e3a8a 0%,
        #1d4ed8 60%,
        #1e40af 100%
    );
}

.title-count {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.22);
    white-space: nowrap;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.table-responsive::-webkit-scrollbar {
    height: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #bfdbfe;
    border-radius: 8px;
}

.history-table {
    width: 100%;
    min-width: 720px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.history-table thead th {
    padding: 13px 18px;
    text-align: center;
    white-space: nowrap;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--brand-deep);
    border-bottom: 1px solid var(--brand-line);
    background-image: linear-gradient(180deg, #f6f9fd 0%, #e2ebfa 100%);
}

.history-table td {
    padding: 13px 18px;
    font-size: 0.88rem;
    white-space: nowrap;
    background: #fff;
    border-bottom: 1px solid #cfdcf0;
}

.history-table th,
.history-table td {
    border-right: 1px solid #dbe6f5;
}

.history-table th:last-child,
.history-table td:last-child {
    border-right: none;
}

.history-table tbody tr:hover td {
    background-image: linear-gradient(90deg, #eef4fb 0%, #f7fafd 100%);
}

.history-table tfoot td {
    font-weight: 800;
    color: var(--brand-deep);
    border-top: 1px solid var(--brand-line);
    border-bottom: none;
    background-image: linear-gradient(180deg, #e4eefa 0%, #cfdef5 100%);
}

.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.center {
    text-align: center;
}

.cell-desc {
    white-space: normal !important;
    min-width: 200px;
    max-width: 360px;
    line-height: 1.45;
}

.font-bold {
    font-weight: 700;
}

.text-gray {
    color: #64748b;
    font-weight: 600;
}

.text-blue {
    color: var(--brand-dark);
}

.text-green {
    color: var(--green);
    font-weight: 800;
}

.link-blue {
    color: var(--brand);
    font-weight: 600;
}

.chip {
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--brand-deep);
    background-image: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
}

.footer-note {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 0.83rem;
    color: var(--brand-deep);
    border: 1.5px solid #93c5fd;
    background-image: linear-gradient(120deg, #dfeafb 0%, #eef4fc 100%);
}

/* ===== Kosong ===== */
.empty-card {
    padding: 48px 24px;
    text-align: center;
    color: var(--muted);
    background: #fff;
    border: 1.5px solid #93c5fd;
    border-radius: 14px;
}

.empty-card p {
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
    color: var(--brand);
    background: #dbeafe;
}

.empty-title {
    font-weight: 700;
    color: var(--ink);
}

.empty-hint {
    margin-top: 4px !important;
    font-size: 0.82rem;
}

/* ===== Responsif ===== */
@media (max-width: 1100px) {
    .money-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 1000px) {
    .breakdown-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .page-container {
        padding: 18px 14px 32px;
    }

    .identity-period {
        text-align: left;
        width: 100%;
        box-sizing: border-box;
    }

    .month-filter,
    .date-range {
        width: 100%;
    }

    .date-field {
        flex: 1;
    }

    .date-field input,
    .date-field select {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .money-value {
        font-size: 1.35rem;
    }

    .card-ico {
        width: 40px;
        height: 40px;
        border-radius: 11px;
    }

    .card-ico svg {
        width: 22px;
        height: 22px;
    }

    .money-card .card-ico {
        width: 48px;
        height: 48px;
        border-radius: 14px;
    }

    .money-card .card-ico svg {
        width: 27px;
        height: 27px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .money-card,
    .stat-card,
    .card-ico,
    .flow-row,
    .flow-op,
    .bar-fill {
        transition: none !important;
        transform: none !important;
    }
}
</style>
