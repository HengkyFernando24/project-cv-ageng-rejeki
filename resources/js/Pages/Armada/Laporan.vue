<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Laporan Armada</h1>
                <p>
                    Pendapatan, pengeluaran, dan pendapatan bersih dari gabungan
                    perjalanan dan servis.
                </p>
            </div>
            <div class="header-actions no-print">
                <button
                    type="button"
                    class="btn-secondary btn-excel"
                    @click="exportExcel"
                    :disabled="
                        dataFilter.length === 0 && servisFilter.length === 0
                    "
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
                    Export EXCEL
                </button>
                <button type="button" class="btn-primary" @click="cetak">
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

        <!-- Identitas armada: terisi otomatis dari data armada (nama, plat, sopir) -->
        <section class="identity-card">
            <div class="identity-tile">
                <svg
                    class="ico-lg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M3 7h11v9H3z" />
                    <path d="M14 10h4l3 3v3h-7z" />
                    <circle cx="7" cy="18" r="1.8" />
                    <circle cx="17" cy="18" r="1.8" />
                </svg>
            </div>
            <div class="identity-main">
                <h2>{{ armadaSekarang.nama_armada }}</h2>
                <div class="identity-meta">
                    <span class="badge-nopol">{{
                        armadaSekarang.plat_nomor
                    }}</span>
                    <span class="identity-sopir">
                        <svg
                            class="ico"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                        </svg>
                        Sopir Tetap:
                        <strong>{{ armadaSekarang.nama_sopir }}</strong>
                    </span>
                </div>
            </div>
            <div class="identity-period">
                <span class="identity-period-label">Periode Laporan</span>
                <strong>{{ labelPeriode }}</strong>
            </div>
        </section>

        <!-- Filter periode -->
        <section class="filter-bar no-print">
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
                        v-model="dari"
                        :max="sampai || null"
                        @input="bulanDipilih = 'kustom'"
                    />
                </div>
                <span class="date-sep">–</span>
                <div class="date-field">
                    <label>Sampai</label>
                    <input
                        type="date"
                        v-model="sampai"
                        :min="dari || null"
                        @input="bulanDipilih = 'kustom'"
                    />
                </div>
            </div>
        </section>

        <!-- Ringkasan keuangan: pemasukan - pengeluaran = pendapatan bersih -->
        <section class="money-grid">
            <div class="money-card">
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
                            <path
                                d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                            />
                            <path d="M3 7l3-3h11" />
                            <circle cx="16.5" cy="13.5" r="1.2" />
                        </svg>
                    </span>
                    <span class="stat-label">Pemasukan</span>
                </div>
                <strong class="money-value">{{
                    formatRupiah(ringkas.ongkos)
                }}</strong>
                <span class="stat-sub"
                    >Ongkos mobil dari {{ ringkas.trip }} perjalanan</span
                >
            </div>

            <div class="money-card money-out">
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
                            <path d="M7 17L17 7" />
                            <path d="M8 7h9v9" />
                        </svg>
                    </span>
                    <span class="stat-label">Pengeluaran</span>
                </div>
                <strong class="money-value">{{
                    formatRupiah(ringkas.pengeluaran)
                }}</strong>
                <div class="money-lines">
                    <span
                        >Uang Jalan <b>{{ formatRupiah(ringkas.uj) }}</b></span
                    >
                    <span
                        >Biaya Servis
                        <b>{{ formatRupiah(ringkas.servis) }}</b></span
                    >
                </div>
            </div>

            <div
                class="money-card money-net"
                :class="{ negatif: ringkas.bersih < 0 }"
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
                            <rect x="2" y="6" width="20" height="12" rx="2" />
                            <circle cx="12" cy="12" r="2.5" />
                            <path d="M6 12h.01" />
                            <path d="M18 12h.01" />
                        </svg>
                    </span>
                    <span class="stat-label">Pendapatan Bersih</span>
                </div>
                <strong class="money-value">{{
                    formatRupiah(ringkas.bersih)
                }}</strong>
                <span class="stat-sub">
                    <template v-if="ringkas.bersih < 0"
                        >Pengeluaran lebih besar dari pemasukan</template
                    >
                    <template v-else
                        >Margin {{ ringkas.margin }}% dari pemasukan</template
                    >
                </span>
            </div>
        </section>

        <!-- Angka pendukung -->
        <section class="stats-grid">
            <div class="stat-card">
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
                            <path
                                d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"
                            />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    <span class="stat-label">Total Perjalanan</span>
                </div>
                <strong class="stat-value">{{ ringkas.trip }} Ritase</strong>
            </div>
            <div class="stat-card">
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
                            <path d="M21 8l-9-5-9 5v8l9 5 9-5z" />
                            <path d="M3 8l9 5 9-5" />
                            <path d="M12 13v8" />
                        </svg>
                    </span>
                    <span class="stat-label">Total Tonase</span>
                </div>
                <strong class="stat-value"
                    >{{ formatNumber(ringkas.tonase) || 0 }} Kg</strong
                >
            </div>
            <div class="stat-card">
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
                            <path
                                d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.4 2.4-2.6-.6-.6-2.6z"
                            />
                        </svg>
                    </span>
                    <span class="stat-label">Jumlah Servis</span>
                </div>
                <strong class="stat-value"
                    >{{ ringkas.jumlahServis }} Servis</strong
                >
            </div>
            <div class="stat-card">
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
                            <path d="M3 3v18h18" />
                            <path d="M7 15l4-4 3 3 5-6" />
                        </svg>
                    </span>
                    <span class="stat-label">Pendapatan Sebelum Servis</span>
                </div>
                <strong class="stat-value">{{
                    formatRupiah(ringkas.pendTrip)
                }}</strong>
                <span class="stat-sub">Ongkos Dikurangi Uang Jalan</span>
            </div>
        </section>

        <!-- Rincian -->
        <section class="breakdown-grid">
            <div class="panel">
                <h3 class="panel-title">Cara Menghitung Pendapatan Bersih</h3>
                <div class="flow">
                    <div class="flow-row">
                        <span class="flow-op plus">+</span>
                        <div class="flow-text">
                            <span class="flow-name">Ongkos Mobil</span>
                            <small>{{ ringkas.trip }} Perjalanan</small>
                        </div>
                        <strong class="flow-val">{{
                            formatRupiah(ringkas.ongkos)
                        }}</strong>
                    </div>
                    <div class="flow-row">
                        <span class="flow-op minus">−</span>
                        <div class="flow-text">
                            <span class="flow-name">Uang Jalan</span>
                            <small>Diberikan ke sopir</small>
                        </div>
                        <strong class="flow-val">{{
                            formatRupiah(ringkas.uj)
                        }}</strong>
                    </div>
                    <div class="flow-row subtotal">
                        <span class="flow-op equal">=</span>
                        <div class="flow-text">
                            <span class="flow-name">Pendapatan Perjalanan</span>
                            <small>Sama dengan total di History Mobil</small>
                        </div>
                        <strong class="flow-val">{{
                            formatRupiah(ringkas.pendTrip)
                        }}</strong>
                    </div>
                    <div class="flow-row">
                        <span class="flow-op minus">−</span>
                        <div class="flow-text">
                            <span class="flow-name">Biaya Servis</span>
                            <small
                                >Barang
                                {{ formatRupiah(ringkas.servisBarang) }} + jasa
                                {{ formatRupiah(ringkas.servisJasa) }}</small
                            >
                        </div>
                        <strong class="flow-val">{{
                            formatRupiah(ringkas.servis)
                        }}</strong>
                    </div>
                    <div
                        class="flow-row total"
                        :class="{ negatif: ringkas.bersih < 0 }"
                    >
                        <span class="flow-op equal">=</span>
                        <div class="flow-text">
                            <span class="flow-name">Pendapatan Bersih</span>
                            <small>Setelah uang jalan dan servis</small>
                        </div>
                        <strong class="flow-val">{{
                            formatRupiah(ringkas.bersih)
                        }}</strong>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3 class="panel-title">Pendapatan per Muatan</h3>
                <div v-if="perMuatan.length" class="bar-list">
                    <div v-for="m in perMuatan" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name"
                                >{{ m.nama }}
                                <small>· {{ m.jumlah }} Ritase</small></span
                            >
                            <span
                                class="bar-val"
                                :class="{ 'text-red': m.nilai < 0 }"
                                >{{ formatRupiah(m.nilai) }}</span
                            >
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
                    Belum ada perjalanan pada periode ini.
                </p>
                <p v-if="perMuatan.length" class="panel-note">
                    Ongkos dikurangi uang jalan, sebelum biaya servis.
                </p>
            </div>

            <div class="panel">
                <h3 class="panel-title">Uang jalan per sumber</h3>
                <div v-if="perSumber.length" class="bar-list">
                    <div v-for="m in perSumber" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name"
                                >{{ m.nama }}
                                <small>· {{ m.jumlah }} Ritase</small></span
                            >
                            <span class="bar-val">{{
                                formatRupiah(m.nilai)
                            }}</span>
                        </div>
                        <div class="bar-track">
                            <div
                                class="bar-fill bar-light"
                                :style="{ width: m.persen + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
                <p v-else class="panel-empty">
                    Belum ada perjalanan pada periode ini.
                </p>
            </div>

            <div class="panel">
                <h3 class="panel-title">Biaya servis per kategori</h3>
                <div v-if="perKategori.length" class="bar-list">
                    <div v-for="m in perKategori" :key="m.nama" class="bar-row">
                        <div class="bar-head">
                            <span class="bar-name"
                                >{{ m.nama }}
                                <small>· {{ m.jumlah }} Servis</small></span
                            >
                            <span class="bar-val">{{
                                formatRupiah(m.nilai)
                            }}</span>
                        </div>
                        <div class="bar-track">
                            <div
                                class="bar-fill bar-amber"
                                :style="{ width: m.persen + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>
                <p v-else class="panel-empty">
                    Belum ada servis pada periode ini.
                </p>
            </div>
        </section>

        <!-- Tabel -->
        <div class="main-card">
            <!-- Rekap per bulan: gabungan perjalanan + servis -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rekap per Bulan {{ armadaSekarang.nama_armada }} ·
                    {{ armadaSekarang.plat_nomor }}
                </div>
                <div class="table-responsive">
                    <table class="history-table table-bulan">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th class="num">Perjalanan</th>
                                <th class="num">Servis</th>
                                <th class="num">Pemasukan</th>
                                <th class="num">Uang Jalan</th>
                                <th class="num">Biaya Servis</th>
                                <th class="num">Pendapatan Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="b in perBulan" :key="b.key">
                                <td class="font-bold">{{ b.label }}</td>
                                <td class="num">{{ b.trip }}</td>
                                <td class="num">{{ b.jumlahServis }}</td>
                                <td class="font-bold num">
                                    {{ formatRupiah(b.ongkos) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ formatRupiah(b.uj) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ formatRupiah(b.servis) }}
                                </td>
                                <td
                                    class="font-bold num"
                                    :class="
                                        b.bersih < 0 ? 'text-red' : 'text-green'
                                    "
                                >
                                    {{ formatRupiah(b.bersih) }}
                                </td>
                            </tr>
                            <tr v-if="perBulan.length === 0 && siapTampil">
                                <td colspan="7" class="empty-state">
                                    Tidak ada data pada periode ini.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="perBulan.length">
                            <tr>
                                <td>Total</td>
                                <td class="num">{{ ringkas.trip }}</td>
                                <td class="num">{{ ringkas.jumlahServis }}</td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.ongkos) }}
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.uj) }}
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.servis) }}
                                </td>
                                <td
                                    class="num"
                                    :class="{ 'text-red': ringkas.bersih < 0 }"
                                >
                                    {{ formatRupiah(ringkas.bersih) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian perjalanan -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rincian Perjalanan · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Rute</th>
                                <th>Muatan</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos Mobil</th>
                                <th class="num">Uang Jalan</th>
                                <th>Sumber Uang Jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in dataFilter"
                                :key="item.id"
                            >
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        formatTanggal(item.tanggal)
                                    }}</span>
                                </td>
                                <td class="font-bold">
                                    {{
                                        item.nama_sopir ||
                                        armadaSekarang.nama_sopir ||
                                        "-"
                                    }}
                                </td>
                                <td class="font-bold">
                                    {{ item.asal }} <span class="arrow">→</span>
                                    {{ item.tujuan }}
                                </td>
                                <td>
                                    <span class="chip">{{ item.muatan }}</span>
                                </td>
                                <td class="num">
                                    {{ formatNumber(item.tonase) || 0 }} Kg
                                </td>
                                <td class="font-bold num">
                                    {{ formatRupiah(item.ongkos) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ formatRupiah(item.uang_jalan) }}
                                </td>
                                <td class="col-sumber">
                                    {{ item.sumber_uang_jalan }}
                                </td>
                                <td class="font-bold text-green num">
                                    {{ formatRupiah(pendapatanTrip(item)) }}
                                </td>
                                <td>{{ item.keterangan || "-" }}</td>
                            </tr>
                            <tr v-if="dataFilter.length === 0 && siapTampil">
                                <td colspan="11" class="empty-state">
                                    Tidak ada perjalanan pada periode ini.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataFilter.length">
                            <tr>
                                <td colspan="5">Total</td>
                                <td class="num">
                                    {{ formatNumber(ringkas.tonase) || 0 }} Kg
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.ongkos) }}
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.uj) }}
                                </td>
                                <td></td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.pendTrip) }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rincian servis -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rincian Servis · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Kategori</th>
                                <th>Deskripsi & perbaikan</th>
                                <th class="num">Harga Barang</th>
                                <th class="num">Tarif Jasa</th>
                                <th class="num">Total Biaya</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in servisFilter"
                                :key="item.id"
                            >
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        formatTanggal(item.tanggal)
                                    }}</span>
                                </td>
                                <td class="font-bold">
                                    {{
                                        item.nama_sopir ||
                                        armadaSekarang.nama_sopir ||
                                        "-"
                                    }}
                                </td>
                                <td>
                                    <span class="chip">{{
                                        item.kategori
                                    }}</span>
                                </td>
                                <td class="cell-desc">{{ item.deskripsi }}</td>
                                <td class="font-bold num">
                                    {{ formatRupiah(item.harga_barang) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ formatRupiah(item.tarif_jasa) }}
                                </td>
                                <td class="font-bold text-red num">
                                    {{ formatRupiah(totalServis(item)) }}
                                </td>
                                <td>{{ item.keterangan || "-" }}</td>
                            </tr>
                            <tr v-if="servisFilter.length === 0 && siapTampil">
                                <td colspan="9" class="empty-state">
                                    Tidak ada servis pada periode ini.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="servisFilter.length">
                            <tr>
                                <td colspan="5">Total</td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.servisBarang) }}
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.servisJasa) }}
                                </td>
                                <td class="num">
                                    {{ formatRupiah(ringkas.servis) }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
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
                    >Laporan ini otomatis menggabungkan History Mobil dan Rekap
                    Servis berdasarkan plat nomor yang sama. Pendapatan bersih =
                    ongkos mobil − uang jalan − biaya servis.</span
                >
            </div>
        </div>
    </div>
</template>

<!--
    Cache di <script> biasa (level modul) agar tetap hidup saat pindah menu -> halaman langsung tampil.
-->
<script>
let globalArmadas = null;
let globalHistory = null;
let globalServis = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from "vue";
import { useRoute } from "vue-router";
import axios from "axios";

const route = useRoute();

// ===== URL bersih: /armada/:id/laporan, yang dibaca adalah id armada =====
const getIdFromRoute = () => String(route.params.id ?? "").trim();

const samaPlat = (a, b) =>
    (a || "").toString().trim().toLowerCase() ===
    (b || "").toString().trim().toLowerCase();

const getCachedArmada = (id) => {
    if (!globalArmadas)
        return { id, nama_armada: "", plat_nomor: "", nama_sopir: "" };
    return (
        globalArmadas.find((a) => String(a.id) === id) || {
            id,
            nama_armada: "Tidak Ditemukan",
            plat_nomor: "",
            nama_sopir: "-",
        }
    );
};
const getCachedHistory = (id) => {
    if (!globalHistory) return [];
    const plat = getCachedArmada(id).plat_nomor;
    return plat
        ? globalHistory.filter((h) => h.nopol && samaPlat(h.nopol, plat))
        : [];
};
const getCachedServis = (id) => {
    if (!globalServis) return [];
    const plat = getCachedArmada(id).plat_nomor;
    return plat
        ? globalServis.filter((s) => s.nopol && samaPlat(s.nopol, plat))
        : [];
};

// --- STATE (langsung dari cache, tanpa kedipan) ---
const currentId = getIdFromRoute();
const armadaSekarang = ref(getCachedArmada(currentId));
const dataHistory = ref(getCachedHistory(currentId));
const dataServis = ref(getCachedServis(currentId));
const siapTampil = ref(!!globalHistory && !!globalServis);

// Satu sinkronisasi berjalan dalam satu waktu. Sidebar mengirim dua event
// (armadaUpdated & armada-updated) sekaligus; tanpa ini keduanya memicu 3 request.
let sinkronAktif = null;

const fetchData = (forceRefresh = false) => {
    const idParam = getIdFromRoute();
    if (!idParam) return Promise.resolve();

    const sudahAda = globalArmadas && globalHistory && globalServis;
    if (sudahAda && !forceRefresh) return Promise.resolve();
    if (sinkronAktif) return sinkronAktif;

    sinkronAktif = (async () => {
        try {
            const [resArmada, resHistory, resServis] = await Promise.all([
                axios.get("/api/armadas"),
                axios.get("/api/history-mobil"),
                axios.get("/api/rekap-servis"),
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            globalServis = resServis.data;

            const id = getIdFromRoute();
            armadaSekarang.value = getCachedArmada(id);
            dataHistory.value = getCachedHistory(id);
            dataServis.value = getCachedServis(id);
            siapTampil.value = true;
        } catch (error) {
            console.error("Gagal sinkron data laporan:", error);
        } finally {
            sinkronAktif = null;
        }
    })();

    return sinkronAktif;
};

// Klik armada lain di sidebar -> langsung ganti dari cache
watch(
    () => route.params.id,
    () => {
        const baru = getIdFromRoute();
        if (globalArmadas) armadaSekarang.value = getCachedArmada(baru);
        if (globalHistory) dataHistory.value = getCachedHistory(baru);
        if (globalServis) dataServis.value = getCachedServis(baru);
        fetchData();
    },
);

const handleUpdate = () => fetchData(true);
onMounted(() => {
    fetchData(true);
    window.addEventListener("armadaUpdated", handleUpdate);
    window.addEventListener("armada-updated", handleUpdate);
});
onUnmounted(() => {
    window.removeEventListener("armadaUpdated", handleUpdate);
    window.removeEventListener("armada-updated", handleUpdate);
});

// ===== Filter periode (per bulan) =====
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

const dari = ref("");
const sampai = ref("");

const iso = (d) =>
    new Date(d.getTime() - d.getTimezoneOffset() * 60000)
        .toISOString()
        .slice(0, 10);

// Default: bulan berjalan. Ubah ke "semua" jika ingin awalnya menampilkan semua data.
const sekarang = new Date();
const tahunDipilih = ref(String(sekarang.getFullYear()));
const bulanDipilih = ref(String(sekarang.getMonth() + 1));

// Daftar tahun diambil dari data (ditambah tahun berjalan), terbaru di atas
const daftarTahun = computed(() => {
    const set = new Set([sekarang.getFullYear()]);
    [...dataHistory.value, ...dataServis.value].forEach((i) => {
        const y = parseInt((i.tanggal || "").toString().slice(0, 4), 10);
        if (y) set.add(y);
    });
    return [...set].sort((a, b) => b - a);
});

// Isi otomatis kolom Dari & Sampai mengikuti tahun/bulan yang dipilih
const terapkanFilter = () => {
    if (bulanDipilih.value === "kustom") return; // tanggal diubah manual
    if (tahunDipilih.value === "semua") {
        dari.value = "";
        sampai.value = "";
        return;
    }
    const y = Number(tahunDipilih.value);
    if (bulanDipilih.value === "semua") {
        dari.value = iso(new Date(y, 0, 1));
        sampai.value = iso(new Date(y, 11, 31));
    } else {
        const m = Number(bulanDipilih.value);
        dari.value = iso(new Date(y, m - 1, 1));
        sampai.value = iso(new Date(y, m, 0));
    }
};

// Bug lama: jika rentang kustom aktif lalu Tahun diganti, Bulan tetap "kustom"
// sehingga filter tidak pernah berubah. Sekarang Bulan dikembalikan ke "Semua Bulan".
watch(tahunDipilih, () => {
    if (bulanDipilih.value === "kustom") bulanDipilih.value = "semua";
    terapkanFilter();
});
watch(bulanDipilih, terapkanFilter);
terapkanFilter(); // set tanggal awal saat halaman dibuka

const dalamPeriode = (item) => {
    const t = (item.tanggal || "").toString().slice(0, 10);
    if (dari.value && t < dari.value) return false;
    if (sampai.value && t > sampai.value) return false;
    return true;
};
const urutkan = (list) =>
    [...list].sort((a, b) => {
        const ta = (a.tanggal || "").toString().slice(0, 10);
        const tb = (b.tanggal || "").toString().slice(0, 10);
        if (ta !== tb) return ta < tb ? -1 : 1;
        return (Number(a.id) || 0) - (Number(b.id) || 0);
    });

const dataFilter = computed(() =>
    urutkan(dataHistory.value.filter(dalamPeriode)),
);
const servisFilter = computed(() =>
    urutkan(dataServis.value.filter(dalamPeriode)),
);

// ===== Formatter =====
const formatRupiah = (angka) =>
    new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(angka || 0);

const formatTanggal = (tgl) => {
    if (!tgl) return "-";
    const split = tgl.toString().slice(0, 10).split("-");
    return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};

// Bug lama: regex lama merusak angka desimal (1234.5 -> 1.234.5).
// Intl menangani pemisah ribuan dan desimal dengan benar.
const formatNumber = (num) =>
    num == null || num === ""
        ? ""
        : new Intl.NumberFormat("id-ID", { maximumFractionDigits: 2 }).format(
              Number(num) || 0,
          );

const labelPeriode = computed(() => {
    if (!dari.value && !sampai.value) return "Semua waktu";
    return `${dari.value ? formatTanggal(dari.value) : "Awal"} – ${sampai.value ? formatTanggal(sampai.value) : "Sekarang"}`;
});

// Label periode khusus nama file, bulan selalu berupa huruf.
// Contoh: "Oktober 2026", "01 Oktober 2026 sd 30 Oktober 2026"
const labelPeriodeFile = computed(() => {
    if (!dari.value && !sampai.value) return "Semua Waktu";

    const parse = (s) => {
        const [y, m, d] = s.split("-").map(Number);
        return { y, m, d };
    };
    const hariTerakhir = (y, m) => new Date(y, m, 0).getDate();

    // 2026-10-01 -> "01 Oktober 2026"
    const tglHuruf = (s) => {
        const { y, m, d } = parse(s);
        return `${String(d).padStart(2, "0")} ${NAMA_BULAN[m - 1]} ${y}`;
    };

    if (dari.value && sampai.value) {
        const a = parse(dari.value);
        const b = parse(sampai.value);

        // Satu bulan penuh -> "Oktober 2026"
        if (
            a.y === b.y &&
            a.m === b.m &&
            a.d === 1 &&
            b.d === hariTerakhir(b.y, b.m)
        ) {
            return `${NAMA_BULAN[a.m - 1]} ${a.y}`;
        }

        // Setahun penuh -> "Tahun 2026"
        if (a.y === b.y && a.m === 1 && a.d === 1 && b.m === 12 && b.d === 31) {
            return `Tahun ${a.y}`;
        }

        // Beberapa bulan penuh -> "Agustus - Oktober 2026"
        if (a.d === 1 && b.d === hariTerakhir(b.y, b.m)) {
            if (a.y === b.y) {
                return `${NAMA_BULAN[a.m - 1]} - ${NAMA_BULAN[b.m - 1]} ${a.y}`;
            }
            return `${NAMA_BULAN[a.m - 1]} ${a.y} - ${NAMA_BULAN[b.m - 1]} ${b.y}`;
        }

        // Rentang bebas -> "01 Oktober 2026 sd 30 Oktober 2026"
        return `${tglHuruf(dari.value)} sd ${tglHuruf(sampai.value)}`;
    }

    if (dari.value) return `Mulai ${tglHuruf(dari.value)}`;
    return `Sampai ${tglHuruf(sampai.value)}`;
});

// Nama file bersih: "Armada 8 - Oktober 2026"
const namaFileLaporan = (ekstensi = "") => {
    const a = armadaSekarang.value;
    const dasar = `${a.nama_armada || "Laporan Armada"} - ${labelPeriodeFile.value}`;
    return (
        dasar
            .replace(/[\\/:*?"<>|]/g, "")
            .replace(/\s+/g, " ")
            .trim() + ekstensi
    );
};

// Escape HTML, dipakai oleh cetak dan export Excel
const escapeHtml = (v) =>
    (v ?? "")
        .toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");

// ===== Perhitungan keuangan =====
const num = (v) => Number(v) || 0;

const pendapatanTrip = (i) => num(i.ongkos) - num(i.uang_jalan);
const totalServis = (s) =>
    num(s.total) || num(s.harga_barang) + num(s.tarif_jasa);

const ringkas = computed(() => {
    const t = dataFilter.value;
    const s = servisFilter.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);

    const ongkos = jumlah(t, (i) => num(i.ongkos));
    const uj = jumlah(t, (i) => num(i.uang_jalan));
    const servis = jumlah(s, totalServis);
    const pengeluaran = uj + servis;
    const bersih = ongkos - pengeluaran;

    return {
        trip: t.length,
        tonase: jumlah(t, (i) => num(i.tonase)),
        ongkos,
        uj,
        pendTrip: ongkos - uj,
        jumlahServis: s.length,
        servisBarang: jumlah(s, (i) => num(i.harga_barang)),
        servisJasa: jumlah(s, (i) => num(i.tarif_jasa)),
        servis,
        pengeluaran,
        bersih,
        margin: ongkos ? Math.round((bersih / ongkos) * 100) : 0,
    };
});

// Rekap per bulan: perjalanan dan servis digabung per bulan
const perBulan = computed(() => {
    const map = {};
    const ambil = (tgl) => {
        const k = (tgl || "").toString().slice(0, 7);
        if (!/^\d{4}-\d{2}$/.test(k)) return null;
        if (!map[k]) {
            const [y, m] = k.split("-");
            map[k] = {
                key: k,
                label: `${NAMA_BULAN[parseInt(m, 10) - 1]} ${y}`,
                trip: 0,
                jumlahServis: 0,
                ongkos: 0,
                uj: 0,
                servis: 0,
            };
        }
        return map[k];
    };
    dataFilter.value.forEach((i) => {
        const b = ambil(i.tanggal);
        if (!b) return;
        b.trip += 1;
        b.ongkos += num(i.ongkos);
        b.uj += num(i.uang_jalan);
    });
    servisFilter.value.forEach((s) => {
        const b = ambil(s.tanggal);
        if (!b) return;
        b.jumlahServis += 1;
        b.servis += totalServis(s);
    });
    return Object.values(map)
        .map((b) => ({ ...b, bersih: b.ongkos - b.uj - b.servis }))
        .sort((a, b) => a.key.localeCompare(b.key));
});

// Pengelompokan untuk grafik batang
const kelompok = (list, keyFn, valFn) => {
    const map = {};
    list.forEach((i) => {
        const k = keyFn(i) || "Lainnya";
        map[k] = map[k] || { nama: k, jumlah: 0, nilai: 0 };
        map[k].jumlah += 1;
        map[k].nilai += valFn(i);
    });
    const arr = Object.values(map).sort((a, b) => b.nilai - a.nilai);
    const max = Math.max(...arr.map((x) => Math.abs(x.nilai)), 0);
    return arr.map((x) => ({
        ...x,
        persen:
            max > 0
                ? Math.max(4, Math.round((Math.abs(x.nilai) / max) * 100))
                : 0,
    }));
};
const perMuatan = computed(() =>
    kelompok(dataFilter.value, (i) => i.muatan, pendapatanTrip),
);
const perSumber = computed(() =>
    kelompok(
        dataFilter.value,
        (i) => i.sumber_uang_jalan,
        (i) => num(i.uang_jalan),
    ),
);
const perKategori = computed(() =>
    kelompok(servisFilter.value, (s) => s.kategori, totalServis),
);

// ===== Cetak =====
const cetak = async () => {
    const a = armadaSekarang.value;
    const r = ringkas.value;
    const rp = formatRupiah;
    const ang = formatNumber;
    const e = escapeHtml;
    const negatif = r.bersih < 0;
    const kosong = (cols, teks) =>
        `<tr><td colspan="${cols}" class="kosong">${e(teks)}</td></tr>`;

    const ic = (paths, size, color) =>
        `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${paths}</svg>`;
    const IKON = {
        truk: '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
        user: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        dompet: '<path d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 7l3-3h11"/><circle cx="16.5" cy="13.5" r="1.2"/>',
        keluar: '<path d="M7 17L17 7"/><path d="M8 7h9v9"/>',
        kartu: '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>',
        pin: '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        kubus: '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
        kunci: '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.4 2.4-2.6-.6-.6-2.6z"/>',
        grafik: '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    };

    const bars = (list, warna, satuan) =>
        list.length
            ? list
                  .map(
                      (m) => `
            <div class="bar-row">
                <div class="bar-head">
                    <span><b>${e(m.nama)}</b> <small>· ${m.jumlah} ${satuan}</small></span>
                    <span class="bv">${rp(m.nilai)}</span>
                </div>
                <div class="track"><div class="fill ${warna}" style="width:${m.persen}%"></div></div>
            </div>`,
                  )
                  .join("")
            : '<p class="muted">Belum ada data pada periode ini.</p>';

    // Tabel gaya seragam: judul di baris pertama thead, lebar kolom tetap lewat colgroup
    const tabel = (judul, kolom, head, body, foot, widths = []) => `
        <div class="tw">
            <table>
                ${widths.length ? `<colgroup>${widths.map((w) => `<col style="width:${w}%">`).join("")}</colgroup>` : ""}
                <thead>
                    <tr><th colspan="${kolom}" class="tt">${e(judul)}</th></tr>
                    <tr>${head.map((h) => `<th>${h}</th>`).join("")}</tr>
                </thead>
                <tbody>${body}</tbody>
                ${foot}
            </table>
        </div>`;

    const ph = `
        <div class="ph">
            <span>CV AGENG REJEKI</span>
            <span>${e(a.nama_armada)} · ${e(a.plat_nomor)}</span>
            <span>${e(labelPeriode.value)}</span>
        </div>`;

    // ===== HALAMAN 1: Identitas, ringkasan, dan rincian =====
    const identitas = `
        <div class="identity">
            <div class="tile">${ic(IKON.truk, 20, "#ffffff")}</div>
            <div class="identity-main">
                <h1>${e(a.nama_armada)}</h1>
                <div class="meta">
                    <span class="badge">${e(a.plat_nomor)}</span>
                    <span class="sopir">${ic(IKON.user, 11, "#0f172a")} Sopir Tetap: <b>${e(a.nama_sopir || "-")}</b></span>
                </div>
            </div>
            <div class="period">
                <div class="lbl">Periode Laporan</div>
                <div class="val">${e(labelPeriode.value)}</div>
            </div>
        </div>`;

    const money = `
        <div class="money">
            <div class="mc mc-in">
                <div class="mc-head"><span class="mc-ico">${ic(IKON.dompet, 13, "#ffffff")}</span><span class="mc-lbl">Pemasukan</span></div>
                <div class="mc-val">${rp(r.ongkos)}</div>
                <div class="mc-sub">Ongkos mobil dari ${r.trip} perjalanan</div>
            </div>
            <div class="mc mc-out">
                <div class="mc-head"><span class="mc-ico">${ic(IKON.keluar, 13, "#ffffff")}</span><span class="mc-lbl">Pengeluaran</span></div>
                <div class="mc-val">${rp(r.pengeluaran)}</div>
                <div class="mc-sub">Uang Jalan <b>${rp(r.uj)}</b><br>Biaya Servis <b>${rp(r.servis)}</b></div>
            </div>
            <div class="mc ${negatif ? "mc-neg" : "mc-net"}">
                <div class="mc-head"><span class="mc-ico">${ic(IKON.kartu, 13, "#ffffff")}</span><span class="mc-lbl">Pendapatan Bersih</span></div>
                <div class="mc-val">${rp(r.bersih)}</div>
                <div class="mc-sub">${negatif ? "Pengeluaran lebih besar dari pemasukan" : "Margin " + r.margin + "% dari pemasukan"}</div>
            </div>
        </div>`;

    const stats = `
        <div class="stats">
            <div class="sc">
                <div class="sc-head"><span class="sc-ico">${ic(IKON.pin, 11, "#ffffff")}</span><span class="sc-lbl">Total Perjalanan</span></div>
                <div class="sc-val">${r.trip} Ritase</div>
            </div>
            <div class="sc">
                <div class="sc-head"><span class="sc-ico">${ic(IKON.kubus, 11, "#ffffff")}</span><span class="sc-lbl">Total Tonase</span></div>
                <div class="sc-val">${ang(r.tonase) || 0} Kg</div>
            </div>
            <div class="sc">
                <div class="sc-head"><span class="sc-ico">${ic(IKON.kunci, 11, "#ffffff")}</span><span class="sc-lbl">Jumlah Servis</span></div>
                <div class="sc-val">${r.jumlahServis} Servis</div>
            </div>
            <div class="sc sc-green">
                <div class="sc-head"><span class="sc-ico">${ic(IKON.grafik, 11, "#ffffff")}</span><span class="sc-lbl">Pendapatan Sebelum Servis</span></div>
                <div class="sc-val">${rp(r.pendTrip)}</div>
                <div class="sc-sub">Ongkos Dikurangi Uang Jalan</div>
            </div>
        </div>`;

    const breakdown = `
        <div class="breakdown">
            <div class="panel">
                <div class="panel-title">Cara Menghitung Pendapatan Bersih</div>
                <div class="flow-row">
                    <span class="op plus"></span>
                    <div class="flow-text"><span class="flow-name">Ongkos Mobil</span><small>${r.trip} Perjalanan</small></div>
                    <span class="flow-val">${rp(r.ongkos)}</span>
                </div>
                <div class="flow-row strong">
                    <span class="op minus"></span>
                    <div class="flow-text"><span class="flow-name">Uang Jalan</span><small>Diberikan ke sopir</small></div>
                    <span class="flow-val">${rp(r.uj)}</span>
                </div>
                <div class="flow-row">
                    <span class="op eq"></span>
                    <div class="flow-text"><span class="flow-name">Pendapatan Perjalanan</span><small>Sama dengan total di History Mobil</small></div>
                    <span class="flow-val">${rp(r.pendTrip)}</span>
                </div>
                <div class="flow-row strong">
                    <span class="op minus"></span>
                    <div class="flow-text"><span class="flow-name">Biaya Servis</span><small>Barang ${rp(r.servisBarang)} + jasa ${rp(r.servisJasa)}</small></div>
                    <span class="flow-val">${rp(r.servis)}</span>
                </div>
                <div class="flow-row total last ${negatif ? "neg" : ""}">
                    <span class="op eq"></span>
                    <div class="flow-text"><span class="flow-name">Pendapatan Bersih</span><small>Setelah uang jalan dan servis</small></div>
                    <span class="flow-val">${rp(r.bersih)}</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Pendapatan per Muatan</div>
                ${bars(perMuatan.value, "hijau", "Ritase")}
                ${perMuatan.value.length ? '<p class="panel-note">Ongkos dikurangi uang jalan, sebelum biaya servis.</p>' : ""}
            </div>

            <div class="panel">
                <div class="panel-title">Uang jalan per sumber</div>
                ${bars(perSumber.value, "merah", "Ritase")}
            </div>

            <div class="panel">
                <div class="panel-title">Biaya servis per kategori</div>
                ${bars(perKategori.value, "merah", "Servis")}
            </div>
        </div>`;

    const page1 = `
        <section class="page">
            ${identitas}
            ${money}
            ${stats}
            ${breakdown}
        </section>`;

    // ===== HALAMAN 2: Rekap per bulan & rincian perjalanan =====
    const rekapRows = perBulan.value.length
        ? perBulan.value
              .map(
                  (b) => `
            <tr>
                <td class="b">${e(b.label)}</td>
                <td class="c">${b.trip}</td>
                <td class="c">${b.jumlahServis}</td>
                <td class="r">${rp(b.ongkos)}</td>
                <td class="r">${rp(b.uj)}</td>
                <td class="r">${rp(b.servis)}</td>
                <td class="r ${b.bersih < 0 ? "red" : ""}">${rp(b.bersih)}</td>
            </tr>`,
              )
              .join("")
        : kosong(7, "Tidak ada data pada periode ini.");
    const rekapTotal = perBulan.value.length
        ? `
        <tfoot><tr>
            <td>Total</td>
            <td class="c">${r.trip}</td>
            <td class="c">${r.jumlahServis}</td>
            <td class="r">${rp(r.ongkos)}</td>
            <td class="r">${rp(r.uj)}</td>
            <td class="r">${rp(r.servis)}</td>
            <td class="r ${negatif ? "red" : ""}">${rp(r.bersih)}</td>
        </tr></tfoot>`
        : "";

    const perjalananRows = dataFilter.value.length
        ? dataFilter.value
              .map(
                  (i, idx) => `
            <tr>
                <td class="c">${idx + 1}</td>
                <td class="c">${e(formatTanggal(i.tanggal))}</td>
                <td class="c">${e(i.nama_sopir || a.nama_sopir || "-")}</td>
                <td class="c">${e(i.asal)} → ${e(i.tujuan)}</td>
                <td class="c">${e(i.muatan)}</td>
                <td class="r">${ang(i.tonase) || 0} Kg</td>
                <td class="r">${rp(i.ongkos)}</td>
                <td class="r">${rp(i.uang_jalan)}</td>
                <td class="c">${e(i.sumber_uang_jalan || "-")}</td>
                <td class="r">${rp(pendapatanTrip(i))}</td>
                <td class="c ket">${e(i.keterangan || "-")}</td>
            </tr>`,
              )
              .join("")
        : kosong(11, "Tidak ada perjalanan pada periode ini.");
    const perjalananTotal = dataFilter.value.length
        ? `
        <tfoot><tr>
            <td colspan="5">Total</td>
            <td class="r">${ang(r.tonase) || 0} Kg</td>
            <td class="r">${rp(r.ongkos)}</td>
            <td class="r">${rp(r.uj)}</td>
            <td></td>
            <td class="r">${rp(r.pendTrip)}</td>
            <td></td>
        </tr></tfoot>`
        : "";

    const page2 = `
        <section class="page">
            ${ph}
            ${tabel(
                `Rekap per Bulan ${a.nama_armada} · ${a.plat_nomor}`,
                7,
                [
                    "Bulan",
                    "Perjalanan",
                    "Servis",
                    "Pemasukan",
                    "Uang Jalan",
                    "Biaya Servis",
                    "Pendapatan Bersih",
                ],
                rekapRows,
                rekapTotal,
                [16, 10, 8, 16, 16, 16, 18],
            )}
            ${tabel(
                `Rincian Perjalanan · ${labelPeriode.value}`,
                11,
                [
                    "No",
                    "Tanggal",
                    "Sopir",
                    "Rute",
                    "Muatan",
                    "Tonase",
                    "Ongkos Mobil",
                    "Uang Jalan",
                    "Sumber Uang Jalan",
                    "Pendapatan",
                    "Keterangan",
                ],
                perjalananRows,
                perjalananTotal,
                [3, 7, 6.5, 17, 6, 10, 12, 12, 8, 12, 6.5],
            )}
        </section>`;

    // ===== HALAMAN 3: Rincian servis + catatan =====
    const servisRows = servisFilter.value.length
        ? servisFilter.value
              .map(
                  (s, idx) => `
            <tr>
                <td class="c">${idx + 1}</td>
                <td class="c">${e(formatTanggal(s.tanggal))}</td>
                <td class="c">${e(s.nama_sopir || a.nama_sopir || "-")}</td>
                <td class="c">${e(s.kategori)}</td>
                <td class="c desc">${e(s.deskripsi)}</td>
                <td class="r">${rp(s.harga_barang)}</td>
                <td class="r">${rp(s.tarif_jasa)}</td>
                <td class="r">${rp(totalServis(s))}</td>
                <td class="c ket">${e(s.keterangan || "-")}</td>
            </tr>`,
              )
              .join("")
        : kosong(9, "Tidak ada servis pada periode ini.");
    const servisTotal = servisFilter.value.length
        ? `
        <tfoot><tr>
            <td colspan="5">Total</td>
            <td class="r">${rp(r.servisBarang)}</td>
            <td class="r">${rp(r.servisJasa)}</td>
            <td class="r">${rp(r.servis)}</td>
            <td></td>
        </tr></tfoot>`
        : "";

    const page3 = `
        <section class="page">
            ${ph}
            ${tabel(
                `Rincian Servis · ${labelPeriode.value}`,
                9,
                [
                    "No",
                    "Tanggal",
                    "Sopir",
                    "Kategori",
                    "Deskripsi &amp; perbaikan",
                    "Harga Barang",
                    "Tarif Jasa",
                    "Total Biaya",
                    "Keterangan",
                ],
                servisRows,
                servisTotal,
                [3, 8, 8, 12, 24, 13, 12, 13, 7],
            )}
            <div class="footer-note">
                Laporan ini otomatis menggabungkan History Mobil dan Rekap Servis berdasarkan plat nomor yang sama.
                Pendapatan bersih = ongkos mobil − uang jalan − biaya servis.
            </div>
        </section>`;

    const css = `
        @page { size: A4 landscape; margin: 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #fff; color: #0f172a;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 8.5pt; }

        /* Setiap .page = satu kertas sendiri */
        .page { break-after: page; }
        .page:last-child { break-after: auto; }

        .ph { display: flex; justify-content: space-between; font-size: 8pt; color: #334155;
            border-bottom: 1px solid #94a3b8; padding-bottom: 3px; margin-bottom: 8px; font-weight: 700; }

        /* Identitas armada */
        .identity { display: flex; align-items: center; gap: 12px; background: #dbeafe;
            border: 1.5px solid #1e3a8a; border-radius: 8px; padding: 8px 12px; margin-bottom: 8px; }
        .tile { width: 34px; height: 34px; background: #1d4ed8; border: 1.5px solid #1e3a8a; border-radius: 8px;
            flex: none; display: flex; align-items: center; justify-content: center; }
        .identity-main { flex: 1; }
        .identity-main h1 { font-size: 14pt; margin: 0 0 4px; font-weight: 800; }
        .meta { display: flex; align-items: center; gap: 10px; font-size: 9pt; }
        .badge { background: #fff; color: #1e3a8a; border: 1.5px solid #1e3a8a; border-radius: 4px; padding: 1px 8px; font-weight: 700; }
        .sopir { display: inline-flex; align-items: center; gap: 4px; }
        .period { text-align: right; border-left: 1.5px solid #1e3a8a; padding-left: 12px; }
        .period .lbl { font-size: 8pt; }
        .period .val { font-size: 10pt; font-weight: 800; }

        /* Kartu keuangan */
        .money { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 8px; }
        .mc { border: 1.5px solid #000; border-radius: 8px; padding: 8px 10px; color: #fff; }
        .mc-in  { background: #1d4ed8; border-color: #1e3a8a; }
        .mc-out { background: #dc2626; border-color: #991b1b; }
        .mc-net { background: #15803d; border-color: #14532d; }
        .mc-neg { background: #be123c; border-color: #881337; }
        .mc-head { display: flex; align-items: center; gap: 6px; }
        .mc-ico { width: 22px; height: 22px; border-radius: 6px; background: rgba(255,255,255,.25);
            border: 1px solid #fff; display: flex; align-items: center; justify-content: center; flex: none; }
        .mc-lbl { font-size: 9.5pt; font-weight: 700; }
        .mc-val { font-size: 14pt; font-weight: 800; margin: 4px 0 2px; white-space: nowrap; }
        .mc-sub { font-size: 7.5pt; }
        .mc-sub b { font-weight: 700; }

        /* Kartu angka pendukung */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 8px; }
        .sc { background: #dbeafe; border: 1.5px solid #1e3a8a; border-radius: 6px; padding: 6px 10px; }
        .sc-green { background: #dcfce7; border-color: #14532d; }
        .sc-head { display: flex; align-items: center; gap: 6px; }
        .sc-ico { width: 18px; height: 18px; border-radius: 5px; background: #1d4ed8; border: 1px solid #1e3a8a;
            display: flex; align-items: center; justify-content: center; flex: none; }
        .sc-green .sc-ico { background: #15803d; border-color: #14532d; }
        .sc-lbl { font-size: 9pt; font-weight: 700; }
        .sc-val { font-size: 11pt; font-weight: 800; color: #1e3a8a; margin-top: 3px; white-space: nowrap; }
        .sc-green .sc-val { color: #15803d; }
        .sc-sub { font-size: 7.5pt; margin-top: 2px; }
        .red { color: #be123c; }

        /* Panel rincian 2 x 2 */
        .breakdown { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .panel { border: 1.5px solid #000; border-radius: 6px; padding: 8px 12px; break-inside: avoid; }
        .panel-title { font-size: 10pt; font-weight: 800; border-left: 4px solid #000; padding-left: 8px; margin: 0 0 6px; }
        .panel-note { font-size: 7.5pt; margin-top: 6px; }
        .muted { color: #475569; font-size: 8.5pt; margin: 0; }

        /* Alur perhitungan */
        .flow-row { display: flex; align-items: center; gap: 8px; padding: 5px 2px; border-bottom: 1px solid #000; }
        .flow-row.last { border-bottom: none; }
        .flow-row.strong { border-bottom: 2px solid #000; }
        .op { position: relative; width: 18px; height: 18px; min-width: 18px; border: 1.5px solid #000; border-radius: 50%; }
        .op::before, .op::after { content: ''; position: absolute; left: 50%; top: 50%; background: #000; border-radius: 1px; }
        .op.plus::before  { width: 8px; height: 2px; transform: translate(-50%, -50%); }
        .op.plus::after   { width: 2px; height: 8px; transform: translate(-50%, -50%); }
        .op.minus::before { width: 8px; height: 2px; transform: translate(-50%, -50%); }
        .op.eq::before    { width: 8px; height: 2px; transform: translate(-50%, calc(-50% - 2.5px)); }
        .op.eq::after     { width: 8px; height: 2px; transform: translate(-50%, calc(-50% + 2.5px)); }
        .flow-text { flex: 1; }
        .flow-name { display: block; font-weight: 700; font-size: 9pt; }
        .flow-text small { font-size: 7.5pt; }
        .flow-val { font-weight: 800; font-size: 9.5pt; white-space: nowrap; }
        .flow-row.total .flow-val { font-size: 11pt; }
        .flow-row.total.neg .flow-val { color: #be123c; }

        /* Grafik batang */
        .bar-row { margin-bottom: 8px; break-inside: avoid; }
        .bar-head { display: flex; justify-content: space-between; font-size: 8.5pt; margin-bottom: 3px; }
        .bar-head small { font-weight: 500; }
        .bv { font-weight: 800; white-space: nowrap; }
        .track { height: 9px; border: 0; border-radius: 3px; background: #e2e8f0; overflow: hidden; }
        .fill { height: 100%; }
        .fill.hijau { background: #15803d; }
        .fill.merah { background: #dc2626; }

        /* =====================================================================
           TABEL: lebar kolom tetap (colgroup), SEMUA isi rata tengah,
           angka & total tidak pernah turun baris, Keterangan/Deskripsi dibungkus.
           KETEBALAN FONT sama dengan rincian global:
             judul 800 | header 700 | teks biasa 400 | angka 700 |
             nama/label 700 | keterangan 500 | total 800
           ===================================================================== */
        .tw { margin-bottom: 8px; }
        table { width: 100%; max-width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #000; padding: 3px 4px; font-size: 6.8pt; line-height: 1.3;
            vertical-align: middle; text-align: center; color: #0f172a; background: #fff;
            overflow-wrap: anywhere; word-break: break-word; }
        /* Judul tabel */
        th.tt { background: #1d4ed8; color: #fff; font-size: 9pt; font-weight: 800; text-align: center; padding: 5px 9px; }
        /* Header kolom */
        thead th:not(.tt) { background: #dbeafe; color: #0f172a; font-weight: 700; text-align: center; font-size: 6.8pt; }
        /* Isi tabel: teks biasa tipis */
        tbody td { font-weight: 400; }
        tbody tr:nth-child(even) td { background: #f5f9ff; }
        /* Angka tebal, tidak pernah dipecah ke baris baru */
        td.r { text-align: center; font-weight: 700; white-space: nowrap; overflow-wrap: normal; word-break: normal; }
        td.c { text-align: center; }
        td.b { font-weight: 700; text-align: center; }
        /* Baris total paling tebal, satu baris */
        tfoot td { background: #dbeafe; font-weight: 800; text-align: center; white-space: nowrap;
            overflow-wrap: normal; word-break: normal; }
        /* Deskripsi perbaikan: kolom lebih kecil, teks tipis dibungkus ke bawah (rata tengah) */
        td.desc { font-weight: 400; line-height: 1.25; text-align: center; white-space: normal; }
        /* Keterangan: kolom sempit, font kecil, teks panjang dibungkus ke bawah */
        td.ket { font-size: 5.2pt; line-height: 1.15; font-weight: 500; text-align: center; padding: 2px 2px;
            white-space: normal; overflow-wrap: anywhere; word-break: break-word; hyphens: auto; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        .kosong { text-align: center; color: #475569; padding: 10px; font-weight: 400; }

        .footer-note { border: 1px solid #000; border-radius: 4px; padding: 5px 8px; font-size: 8pt; margin-top: 8px; }
    `;

    const namaFile = namaFileLaporan();

    // Judul dokumen iframe dijadikan nama file PDF. Dialog cetak membaca judul
    // dari iframe, bukan dari halaman utama, jadi judul harus ditaruh di sini.
    const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>${e(namaFile)}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>${css}</style>
</head>
<body>
${page1}
${page2}
${page3}
</body>
</html>`;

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
        /* font gagal dimuat: cetak tetap berjalan dengan font cadangan */
    }
    setTimeout(() => {
        win.focus();
        win.print();
        setTimeout(() => frame.remove(), 1000);
    }, 300);
};

// ===== Export Excel (file .xls berbasis HTML) =====
const exportExcel = () => {
    const esc = escapeHtml;
    const r = ringkas.value;
    const a = armadaSekarang.value;
    const fmtRp = (v) => "Rp " + num(v).toLocaleString("id-ID");
    const fmtDate = (tgl) => {
        if (!tgl) return "-";
        const s = tgl.toString().slice(0, 10).split("-");
        return s.length < 3 ? tgl : `${s[2]}/${s[1]}/${s[0]}`;
    };
    const fmtNum = (v) =>
        v == null || v === "" ? "0" : num(v).toLocaleString("id-ID");

    const COLS = 11;

    let html = `<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
    <head>
    <meta charset="UTF-8">
    <!--[if gte mso 9]>
    <xml>
      <x:ExcelWorkbook>
        <x:ExcelWorksheets>
          <x:ExcelWorksheet>
            <x:Name>Laporan Armada</x:Name>
            <x:WorksheetOptions>
              <x:DisplayGridlines/>
            </x:WorksheetOptions>
          </x:ExcelWorksheet>
        </x:ExcelWorksheets>
      </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <style>
      table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
      td, th { border: 1px solid #94a3b8; padding: 6px 10px; vertical-align: middle; }
      .title { font-size: 20pt; font-weight: bold; color: #1e3a8a; text-align: center; border: none; padding-top: 6px; }
      .subtitle { font-size: 11pt; color: #475569; text-align: center; border: none; padding-bottom: 6px; }
      .section { background: #1d4ed8; color: #ffffff; font-weight: bold; font-size: 12pt; letter-spacing: .3px; }
      .header { background: #dbeafe; color: #1e3a8a; font-weight: bold; text-align: center; }
      .total { background: #dbeafe; color: #1e3a8a; font-weight: bold; }
      .label { background: #f1f5f9; font-weight: bold; }
      .info-label { background: #f1f5f9; font-weight: bold; }
      .num { text-align: right; }
      .center { text-align: center; }
      .money-in { color: #1d4ed8; font-weight: bold; }
      .money-out { color: #c2410c; font-weight: bold; }
      .money-net { color: #15803d; font-weight: bold; }
      .money-net-neg { color: #be123c; font-weight: bold; }
      .empty { color: #94a3b8; font-style: italic; text-align: center; }
      .gap td { border: none !important; height: 10px; }
    </style>
    </head>
    <body>
    <table>
    `;

    // ---------- Judul ----------
    html += `<tr><td colspan="${COLS}" class="title">LAPORAN ARMADA</td></tr>`;
    html += `<tr><td colspan="${COLS}" class="subtitle">Pendapatan, pengeluaran, dan pendapatan bersih dari gabungan perjalanan dan servis</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Identitas Armada ----------
    html += `<tr><td colspan="${COLS}" class="section">IDENTITAS ARMADA</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Nama Armada</td><td colspan="${COLS - 3}">${esc(a.nama_armada || "-")}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Plat Nomor</td><td colspan="${COLS - 3}">${esc(a.plat_nomor || "-")}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Sopir Tetap</td><td colspan="${COLS - 3}">${esc(a.nama_sopir || "-")}</td></tr>`;
    html += `<tr><td colspan="3" class="info-label">Periode Laporan</td><td colspan="${COLS - 3}">${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Ringkasan Keuangan ----------
    html += `<tr><td colspan="${COLS}" class="section">RINGKASAN KEUANGAN</td></tr>`;
    html += `<tr><td colspan="5" class="label">Pemasukan (Ongkos Mobil)</td><td colspan="6" class="money-in num">${esc(fmtRp(r.ongkos))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Uang Jalan</td><td colspan="6" class="money-out num">${esc(fmtRp(r.uj))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Biaya Servis</td><td colspan="6" class="money-out num">${esc(fmtRp(r.servis))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Total Pengeluaran</td><td colspan="6" class="money-out num">${esc(fmtRp(r.pengeluaran))}</td></tr>`;
    html += `<tr><td colspan="5" class="label">Pendapatan Bersih</td><td colspan="6" class="${r.bersih < 0 ? "money-net-neg" : "money-net"} num">${esc(fmtRp(r.bersih))}</td></tr>`;
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rekap per Bulan ----------
    html += `<tr><td colspan="${COLS}" class="section">REKAP PER BULAN</td></tr>`;
    html += `<tr>
      <th class="header">Bulan</th>
      <th class="header">Perjalanan</th>
      <th class="header">Servis</th>
      <th class="header">Pemasukan</th>
      <th class="header">Uang Jalan</th>
      <th class="header">Biaya Servis</th>
      <th class="header">Pendapatan Bersih</th>
      <th colspan="${COLS - 7}" class="header"></th>
    </tr>`;
    if (perBulan.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada data pada periode ini.</td></tr>`;
    } else {
        perBulan.value.forEach((b) => {
            html += `<tr>
              <td class="label">${esc(b.label)}</td>
              <td class="center">${b.trip}</td>
              <td class="center">${b.jumlahServis}</td>
              <td class="money-in num">${esc(fmtRp(b.ongkos))}</td>
              <td class="money-out num">${esc(fmtRp(b.uj))}</td>
              <td class="money-out num">${esc(fmtRp(b.servis))}</td>
              <td class="${b.bersih < 0 ? "money-net-neg" : "money-net"} num">${esc(fmtRp(b.bersih))}</td>
              <td colspan="${COLS - 7}"></td>
            </tr>`;
        });
        html += `<tr class="total">
          <td>Total</td>
          <td class="center">${r.trip}</td>
          <td class="center">${r.jumlahServis}</td>
          <td class="num">${esc(fmtRp(r.ongkos))}</td>
          <td class="num">${esc(fmtRp(r.uj))}</td>
          <td class="num">${esc(fmtRp(r.servis))}</td>
          <td class="num">${esc(fmtRp(r.bersih))}</td>
          <td colspan="${COLS - 7}"></td>
        </tr>`;
    }
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rincian Perjalanan ----------
    html += `<tr><td colspan="${COLS}" class="section">RINCIAN PERJALANAN · ${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr>
      <th class="header">No</th>
      <th class="header">Tanggal</th>
      <th class="header">Sopir</th>
      <th class="header">Rute</th>
      <th class="header">Muatan</th>
      <th class="header">Tonase (Kg)</th>
      <th class="header">Ongkos Mobil</th>
      <th class="header">Uang Jalan</th>
      <th class="header">Sumber Uang Jalan</th>
      <th class="header">Pendapatan</th>
      <th class="header">Keterangan</th>
    </tr>`;
    if (dataFilter.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada perjalanan pada periode ini.</td></tr>`;
    } else {
        dataFilter.value.forEach((i, idx) => {
            html += `<tr>
              <td class="center">${idx + 1}</td>
              <td class="center">${esc(fmtDate(i.tanggal))}</td>
              <td>${esc(i.nama_sopir || a.nama_sopir || "-")}</td>
              <td>${esc(i.asal)} → ${esc(i.tujuan)}</td>
              <td class="center">${esc(i.muatan)}</td>
              <td class="num">${esc(fmtNum(i.tonase))}</td>
              <td class="money-in num">${esc(fmtRp(i.ongkos))}</td>
              <td class="money-out num">${esc(fmtRp(i.uang_jalan))}</td>
              <td>${esc(i.sumber_uang_jalan || "-")}</td>
              <td class="money-net num">${esc(fmtRp(pendapatanTrip(i)))}</td>
              <td>${esc(i.keterangan || "-")}</td>
            </tr>`;
        });
        html += `<tr class="total">
          <td colspan="5">Total</td>
          <td class="num">${esc(fmtNum(r.tonase))}</td>
          <td class="num">${esc(fmtRp(r.ongkos))}</td>
          <td class="num">${esc(fmtRp(r.uj))}</td>
          <td></td>
          <td class="num">${esc(fmtRp(r.pendTrip))}</td>
          <td></td>
        </tr>`;
    }
    html += `<tr class="gap"><td colspan="${COLS}"></td></tr>`;

    // ---------- Rincian Servis ----------
    html += `<tr><td colspan="${COLS}" class="section">RINCIAN SERVIS · ${esc(labelPeriode.value)}</td></tr>`;
    html += `<tr>
      <th class="header">No</th>
      <th class="header">Tanggal</th>
      <th class="header">Sopir</th>
      <th class="header">Kategori</th>
      <th class="header">Deskripsi &amp; Perbaikan</th>
      <th class="header">Harga Barang</th>
      <th class="header">Tarif Jasa</th>
      <th class="header">Total Biaya</th>
      <th class="header">Keterangan</th>
      <th colspan="${COLS - 9}" class="header"></th>
    </tr>`;
    if (servisFilter.value.length === 0) {
        html += `<tr><td colspan="${COLS}" class="empty">Tidak ada servis pada periode ini.</td></tr>`;
    } else {
        servisFilter.value.forEach((s, idx) => {
            html += `<tr>
              <td class="center">${idx + 1}</td>
              <td class="center">${esc(fmtDate(s.tanggal))}</td>
              <td>${esc(s.nama_sopir || a.nama_sopir || "-")}</td>
              <td class="center">${esc(s.kategori)}</td>
              <td>${esc(s.deskripsi)}</td>
              <td class="money-in num">${esc(fmtRp(s.harga_barang))}</td>
              <td class="money-out num">${esc(fmtRp(s.tarif_jasa))}</td>
              <td class="money-out num">${esc(fmtRp(totalServis(s)))}</td>
              <td>${esc(s.keterangan || "-")}</td>
              <td colspan="${COLS - 9}"></td>
            </tr>`;
        });
        html += `<tr class="total">
          <td colspan="5">Total</td>
          <td class="num">${esc(fmtRp(r.servisBarang))}</td>
          <td class="num">${esc(fmtRp(r.servisJasa))}</td>
          <td class="num">${esc(fmtRp(r.servis))}</td>
          <td></td>
          <td colspan="${COLS - 9}"></td>
        </tr>`;
    }

    html += `</table></body></html>`;

    const blob = new Blob(["\ufeff", html], {
        type: "application/vnd.ms-excel;charset=utf-8;",
    });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = namaFileLaporan(".xls");
    link.click();
    URL.revokeObjectURL(url);
};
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
    --amber: #b45309;
    --green: #15803d;
    --danger: #be123c;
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
    max-width: calc(100vw - 270px);
    box-sizing: border-box;
    overflow-x: hidden;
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

/* Header */
.page-header {
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.header-text h1 {
    font-size: 1.6rem;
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
}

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
    transition: background-color 0.15s ease;
}

.btn-primary {
    background-color: var(--brand);
    color: #fff;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35);
}

.btn-primary:hover {
    background-color: var(--brand-dark);
}

.btn-secondary {
    background-color: #fff;
    color: #334155;
    border: 1px solid #cbd5e1;
}

.btn-secondary:hover:not(:disabled) {
    background-color: #f1f5f9;
}

.btn-secondary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-primary:focus-visible,
.btn-secondary:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

/* ===== Tombol Export Excel (hijau) ===== */
.header-actions .btn-excel {
    border: none;
    color: #fff;
    background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
    box-shadow: 0 8px 16px -8px rgba(21, 128, 61, 0.7);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        filter 0.2s ease;
}

.header-actions .btn-excel:hover:not(:disabled) {
    background: linear-gradient(135deg, #166534 0%, #16a34a 100%);
    box-shadow: 0 14px 22px -10px rgba(21, 128, 61, 0.8);
    transform: translateY(-3px);
    filter: saturate(1.1) brightness(1.04);
}

.header-actions .btn-excel:active:not(:disabled) {
    transform: translateY(-1px);
}

.header-actions .btn-excel:disabled {
    opacity: 0.5;
    filter: grayscale(0.4);
    box-shadow: none;
}

/* Identitas armada */
.identity-card {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    background: var(--brand-dark);
    color: #fff;
    border-radius: 14px;
    padding: 20px 24px;
    margin-bottom: 16px;
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.identity-tile {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: #fff;
    color: var(--brand-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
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

.identity-card .badge-nopol {
    background: #fff;
    color: var(--brand-dark);
    border: none;
    padding: 4px 12px;
    font-size: 0.85rem;
    letter-spacing: 0.04em;
    white-space: nowrap;
}

.identity-sopir {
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
    background: rgba(255, 255, 255, 0.14);
    border-radius: 12px;
    padding: 10px 16px;
}

.identity-period-label {
    font-size: 0.75rem;
    opacity: 0.85;
}

.identity-period strong {
    font-size: 0.95rem;
}

/* Filter */
.filter-bar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 16px;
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

.date-field input {
    padding: 8px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.88rem;
    color: var(--ink);
}

.date-field input:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

/* Ringkasan keuangan */
.money-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
}

.money-card {
    background: #fff;
    border: 1px solid var(--line);
    border-left: 4px solid var(--brand);
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.money-value {
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.money-out {
    border-left-color: #d97706;
}

.money-out .money-value {
    color: var(--amber);
}

.money-lines {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 0.8rem;
    color: var(--muted);
}

.money-lines b {
    color: var(--ink);
    font-variant-numeric: tabular-nums;
    margin-left: 4px;
}

.money-net {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    color: #fff;
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.money-net .stat-label,
.money-net .stat-sub {
    color: rgba(255, 255, 255, 0.85);
}

.money-net.negatif {
    background: var(--danger);
    border-color: var(--danger);
    box-shadow: 0 8px 24px -12px rgba(190, 18, 60, 0.6);
}

/* Angka pendukung */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}

.stat-card {
    background: #fff;
    border: 1px solid var(--line);
    border-left: 4px solid var(--brand);
    border-radius: 12px;
    padding: 15px 18px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.stat-label {
    color: var(--muted);
    font-size: 1.15rem;
    font-weight: 600;
}

/* ← DIPERBESAR dari 0.8rem */
.stat-value {
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
}

.stat-sub {
    font-size: 0.75rem;
    color: var(--muted);
    font-weight: 600;
}

/* Rincian */
.breakdown-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}

.panel {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 18px 20px;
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
    background: var(--brand-soft);
    border-radius: 999px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    background: var(--brand);
    border-radius: 999px;
    transition: width 0.3s ease;
}

.bar-light {
    background: #60a5fa;
}

.bar-amber {
    background: #f59e0b;
}

/* Alur perhitungan */
.flow {
    display: flex;
    flex-direction: column;
}

.flow-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 2px;
    border-bottom: 1px dashed var(--line);
}

.flow-row:last-child {
    border-bottom: none;
}

.flow-op {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.95rem;
    line-height: 1;
}

.flow-op.plus {
    background: var(--brand-soft);
    color: var(--brand-dark);
}

.flow-op.minus {
    background: #fff7ed;
    color: var(--amber);
}

.flow-op.equal {
    background: var(--brand-dark);
    color: #fff;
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
}

.flow-row.subtotal {
    background: var(--brand-soft);
    border-radius: 10px;
    padding: 11px 12px;
    border-bottom: none;
    margin: 4px 0;
}

.flow-row.total {
    background: var(--brand-dark);
    color: #fff;
    border-radius: 12px;
    padding: 14px 12px;
    margin-top: 8px;
    border-bottom: none;
}

.flow-row.total .flow-op {
    background: #fff;
    color: var(--brand-dark);
}

.flow-row.total small {
    color: rgba(255, 255, 255, 0.8);
}

.flow-row.total .flow-val {
    font-size: 1.1rem;
}

.flow-row.total.negatif {
    background: var(--danger);
}

.flow-row.total.negatif .flow-op {
    color: var(--danger);
}

/* Tabel */
.main-card {
    background: #fff;
    border: 1px solid var(--line);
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
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
}

.table-title {
    background: var(--brand-dark);
    color: #fff;
    padding: 13px 20px;
    font-size: 0.88rem;
    font-weight: 700;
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
    min-width: 1300px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.history-table.table-bulan {
    min-width: 900px;
}

.history-table thead th {
    background: var(--brand-soft);
    color: var(--brand-deep);
    font-size: 0.78rem;
    font-weight: 700;
    padding: 13px 18px;
    border-bottom: 1px solid var(--brand-line);
    white-space: nowrap;
}

.history-table td {
    padding: 13px 18px;
    border-bottom: 1px solid #eef2f9;
    font-size: 0.88rem;
    white-space: nowrap;
    background: #fff;
}

.history-table tbody tr:hover td {
    background: #f6f9ff;
}

.history-table tfoot td {
    background: var(--brand-soft);
    font-weight: 800;
    color: var(--brand-deep);
    border-top: 1px solid var(--brand-line);
    border-bottom: none;
}

.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.cell-desc {
    white-space: normal !important;
    min-width: 240px;
    max-width: 340px;
    line-height: 1.45;
}

.arrow {
    color: var(--brand);
    margin: 0 4px;
}

.font-bold {
    font-weight: 700;
}

.text-gray {
    color: #94a3b8;
    font-weight: 600;
}

.link-blue {
    color: var(--brand);
    font-weight: 600;
}

.text-orange {
    color: var(--amber);
}

.text-green {
    color: var(--green);
}

.text-red {
    color: var(--danger);
}

.history-table tfoot td.text-red {
    color: var(--danger);
}

.badge-nopol {
    border: 1px solid var(--brand-line);
    padding: 3px 9px;
    border-radius: 6px;
    background: var(--brand-soft);
    color: var(--brand-deep);
    font-size: 0.8rem;
    font-weight: 700;
}

.chip {
    background: var(--brand-soft);
    color: var(--brand-dark);
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
}

.empty-state {
    text-align: center;
    padding: 34px 20px !important;
    color: var(--muted);
    font-weight: 500;
}

.footer-note {
    background: var(--brand-soft);
    padding: 12px 18px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.83rem;
    color: var(--brand-deep);
    border: 1px solid var(--brand-line);
}

/* Responsif */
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

    .date-range {
        width: 100%;
    }

    .date-field {
        flex: 1;
    }

    .date-field input {
        width: 100%;
        box-sizing: border-box;
    }

    .money-value {
        font-size: 1.35rem;
    }
}

/* Sembunyikan tombol dan filter jika halaman dicetak lewat Ctrl+P */
@media print {
    .no-print {
        display: none !important;
    }
}

/* WARNA LEBIH JELAS: pemasukan = biru, uang jalan dan biaya servis = merah, pendapatan = hijau */

.page-container {
    --red: #dc2626;
    --red-dark: #b91c1c;
    --red-soft: #fef2f2;
    --red-line: #fecaca;

    --green: #16a34a;
    --green-dark: #15803d;
    --green-soft: #f0fdf4;
    --green-line: #bbf7d0;

    --jasa: #b45309;
    /* tarif jasa servis = oranye, sama seperti halaman Rekap Servis */
    --jasa-accent: #d97706;
    --jasa-soft: #fffbeb;

    --muted: #475569;
    /* teks pendukung lebih gelap, lebih mudah dibaca */
}

/* ---------- Tiga kartu keuangan ---------- */
/* Pemasukan = biru */
.money-grid .money-card:first-child {
    background: var(--brand-soft);
    border-color: var(--brand-line);
}

.money-grid .money-card:first-child .money-value {
    color: var(--brand-dark);
}

/* Pengeluaran = merah */
.money-card.money-out {
    background: var(--red-soft);
    border-color: var(--red-line);
    border-left-color: var(--red);
}

.money-card.money-out .stat-label {
    color: var(--red-dark);
}

.money-card.money-out .money-value {
    color: var(--red);
}

.money-card.money-out .money-lines b {
    color: var(--red-dark);
}

/* Pendapatan bersih = hijau (jadi merah kalau minus) */
.money-card.money-net {
    background: var(--green-dark);
    border-color: var(--green-dark);
    border-left-color: #166534;
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}

.money-card.money-net.negatif {
    background: var(--danger);
    border-color: var(--danger);
    border-left-color: #9f1239;
    box-shadow: 0 8px 24px -12px rgba(190, 18, 60, 0.6);
}

/* ---------- Angka pendukung ---------- */
.stats-grid .stat-card:nth-child(4) {
    background: var(--green-soft);
    border-color: var(--green-line);
    border-left-color: var(--green);
}

/* Pendapatan sebelum servis */
.stats-grid .stat-card:nth-child(4) .stat-label {
    color: var(--green-dark);
}

.stats-grid .stat-card:nth-child(4) .stat-value {
    color: var(--green-dark);
}

/* ---------- Cara menghitung pendapatan bersih ---------- */
.flow-op.plus {
    background: #dbeafe;
    color: var(--brand-dark);
}

.flow-op.minus {
    background: #fee2e2;
    color: var(--red-dark);
}

.flow-op.equal {
    background: var(--green-dark);
    color: #fff;
}

.flow-op.plus ~ .flow-val {
    color: var(--brand-dark);
}

.flow-op.minus ~ .flow-val {
    color: var(--red);
}

.flow-row.subtotal {
    background: var(--green-soft);
}

.flow-row.subtotal .flow-val {
    color: var(--green-dark);
}

.flow-row.total {
    background: var(--green-dark);
}

.flow-row.total .flow-op {
    background: #fff;
    color: var(--green-dark);
}

/* ---------- Grafik batang ---------- */
/* Pendapatan per muatan = hijau */
.breakdown-grid .panel:nth-child(2) .panel-title {
    border-left-color: var(--green);
}

.breakdown-grid .panel:nth-child(2) .bar-track {
    background: #dcfce7;
}

.breakdown-grid .panel:nth-child(2) .bar-fill {
    background: var(--green);
}

.breakdown-grid .panel:nth-child(2) .bar-val {
    color: var(--green-dark);
}

.breakdown-grid .panel:nth-child(2) .bar-val.text-red {
    color: var(--red);
}

/* Uang jalan per sumber = merah muda */
.breakdown-grid .panel:nth-child(3) .panel-title {
    border-left-color: var(--red);
}

.breakdown-grid .panel:nth-child(3) .bar-track {
    background: #fee2e2;
}

.breakdown-grid .panel:nth-child(3) .bar-fill {
    background: #dc2626;
}

.breakdown-grid .panel:nth-child(3) .bar-val {
    color: var(--red);
}

/* Biaya servis per kategori = merah tua */
.breakdown-grid .panel:nth-child(4) .panel-title {
    border-left-color: var(--red-dark);
}

.breakdown-grid .panel:nth-child(4) .bar-track {
    background: #fee2e2;
}

.breakdown-grid .panel:nth-child(4) .bar-fill {
    background: var(--red);
}

.breakdown-grid .panel:nth-child(4) .bar-val {
    color: var(--red-dark);
}

/* ---------- Tabel: isi baris ---------- */
.history-table td {
    border-bottom-color: #e2e8f0;
}

.text-gray {
    color: #64748b;
}

/* Ongkos mobil, pemasukan, dan harga barang = biru */
.history-table
    tbody
    td.font-bold.num:not(.text-orange):not(.text-green):not(.text-red) {
    color: var(--brand-dark);
}

/* Uang jalan dan biaya servis = merah */
.history-table tbody td.text-orange {
    color: var(--red);
    font-weight: 800;
    background: var(--red-soft);
}

.history-table tbody td.text-red {
    color: var(--red);
    font-weight: 800;
    background: var(--red-soft);
}

/* Pendapatan = hijau */
.history-table tbody td.text-green {
    color: var(--green);
    font-weight: 800;
    background: var(--green-soft);
}

/* Tarif jasa (kolom setelah deskripsi di tabel servis) = oranye */
.history-table tbody td.cell-desc ~ td.text-orange {
    color: var(--jasa);
    background: var(--jasa-soft);
}

.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-red {
    background: #fee2e2;
}

.history-table tbody tr:hover td.text-green {
    background: #dcfce7;
}

.history-table tbody tr:hover td.cell-desc ~ td.text-orange {
    background: #fef3c7;
}

/* ---------- Tabel: baris total ---------- */
/* Rekap per bulan: pemasukan biru, uang jalan dan servis merah, pendapatan bersih hijau */
.table-bulan tfoot td:nth-child(4) {
    color: var(--brand-dark);
}

.table-bulan tfoot td:nth-child(5),
.table-bulan tfoot td:nth-child(6) {
    color: var(--red-dark);
    background: #fee2e2;
}

.table-bulan tfoot td:nth-child(7) {
    color: var(--green-dark);
    background: #dcfce7;
}

.table-bulan tfoot td:nth-child(7).text-red {
    color: var(--red-dark);
    background: #fee2e2;
}

/* Rincian perjalanan: ongkos biru, uang jalan merah, pendapatan hijau */
.history-table:not(.table-bulan) tfoot td:nth-child(3):nth-last-child(5) {
    color: var(--brand-dark);
}

.history-table:not(.table-bulan) tfoot td:nth-child(4):nth-last-child(4) {
    color: var(--red-dark);
    background: #fee2e2;
}

.history-table:not(.table-bulan) tfoot td:nth-child(6):nth-last-child(2) {
    color: var(--green-dark);
    background: #dcfce7;
}

/* Rincian servis: harga barang biru, tarif jasa oranye, total biaya merah */
.history-table:not(.table-bulan) tfoot td:nth-child(2):nth-last-child(4) {
    color: var(--brand-dark);
}

.history-table:not(.table-bulan) tfoot td:nth-child(3):nth-last-child(3) {
    color: var(--jasa);
    background: #fef3c7;
}

.history-table:not(.table-bulan) tfoot td:nth-child(4):nth-last-child(2) {
    color: var(--red-dark);
    background: #fee2e2;
}

/* Label kecil (nopol, muatan, kategori) sedikit lebih tegas */
.badge-nopol {
    background: #dbeafe;
    border-color: #93c5fd;
    color: var(--brand-deep);
}

.chip {
    background: #dbeafe;
    color: var(--brand-deep);
}

/* Warna latar ikut tercetak */

/* Sumber uang jalan = hitam pekat */
.history-table tbody td.col-sumber {
    color: #000;
    font-weight: 700;
}

/* Judul kolom tabel = rata tengah */
.history-table thead th {
    text-align: center;
}

.breakdown-grid .panel:nth-child(3) .bar-name {
    color: #000;
}

/* Nomor urut (1, 2, 3, ...) = rata tengah */
.history-table tbody td.text-gray:first-child {
    text-align: center;
}

/* Rekap per bulan: kolom Perjalanan dan Servis = rata tengah */
.table-bulan tbody td:nth-child(2),
.table-bulan tbody td:nth-child(3),
.table-bulan tfoot td:nth-child(2),
.table-bulan tfoot td:nth-child(3) {
    text-align: center;
}

/* Hilangkan latar merah/hijau/oranye di tabel, warna teks tetap */
.history-table tbody td.text-orange,
.history-table tbody td.text-red,
.history-table tbody td.text-green,
.history-table tbody td.cell-desc ~ td.text-orange {
    background: #fff !important;
}

.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-red,
.history-table tbody tr:hover td.text-green,
.history-table tbody tr:hover td.cell-desc ~ td.text-orange {
    background: #f6f9ff !important;
}

/* Baris total kembali ke latar biru muda seperti kolom lainnya */
.history-table tfoot td {
    background: var(--brand-soft) !important;
}

/* Pemasukan = latar biru, teks putih */
.money-grid .money-card:first-child {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.money-grid .money-card:first-child .stat-label,
.money-grid .money-card:first-child .stat-sub {
    color: rgba(255, 255, 255, 0.85);
}

.money-grid .money-card:first-child .money-value {
    color: #fff;
}

/* Pengeluaran = latar merah, teks putih */
.money-card.money-out {
    background: var(--red);
    border-color: var(--red);
    border-left-color: var(--red-dark);
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}

.money-card.money-out .stat-label {
    color: rgba(255, 255, 255, 0.85);
}

.money-card.money-out .money-value {
    color: #fff;
}

.money-card.money-out .money-lines {
    color: rgba(255, 255, 255, 0.85);
}

.money-card.money-out .money-lines b {
    color: #fff;
}

/* ===== PEMBATAS KOTAK: border + latar berwarna di semua bagian (hanya di layar) ===== */
@media screen {
    /* Filter periode */
    .filter-bar {
        background: #eaf2ff;
        border: 1.5px solid #93c5fd;
    }

    /* Angka pendukung (kartu kecil). Kartu ke-4 tetap hijau dari aturan sebelumnya */
    .stats-grid .stat-card {
        background: #eef4ff;
        border: 1.5px solid #93c5fd;
        border-left: 5px solid var(--brand);
    }

    /* Panel rincian: biru, hijau, merah sesuai isinya */
    .breakdown-grid .panel {
        background: #f3f8ff;
        border: 1.5px solid #93c5fd;
        box-shadow: 0 1px 2px rgba(30, 58, 138, 0.06);
    }

    .breakdown-grid .panel:nth-child(2) {
        background: #f0fdf4;
        border-color: #86efac;
    }

    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    /* Jalur batang jadi putih supaya kelihatan di atas latar panel */
    .breakdown-grid .panel .bar-track {
        background: #fff;
        box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.1);
    }

    /* Kartu besar yang membungkus semua tabel */
    .main-card {
        background: #eef4ff;
        border: 1.5px solid #93c5fd;
    }

    /* Setiap tabel berbingkai biru yang lebih tegas */
    .table-wrapper {
        background: #fff;
        border: 1.5px solid #60a5fa;
        box-shadow: 0 1px 3px rgba(30, 58, 138, 0.1);
    }

    /* Garis pemisah antar kolom dan antar baris di dalam tabel */
    .history-table th,
    .history-table td {
        border-right: 1px solid #dbe6f5;
    }

    .history-table th:last-child,
    .history-table td:last-child {
        border-right: none;
    }

    .history-table tbody td {
        border-bottom: 1px solid #cfdcf0;
    }

    /* Catatan di bawah */
    .footer-note {
        background: #e0edff;
        border: 1.5px solid #93c5fd;
    }
}

/* ===== IKON PADA KARTU RINGKASAN & ANGKA PENDUKUNG (DIPERBESAR) ===== */
/* Ukuran ikon bisa diatur di sini: ubah angka width/height pada .card-ico dan .card-ico svg */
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
}

.card-ico svg {
    width: 26px;
    height: 26px;
}

/* Tiga kartu besar (pemasukan, pengeluaran, pendapatan bersih): ikon lebih besar lagi, putih di atas kotak transparan */
.money-card .card-head {
    gap: 14px;
}

.money-card .card-ico {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}

.money-card .card-ico svg {
    width: 32px;
    height: 32px;
}

/* Kartu kecil: ikon biru; kartu ke-4 (pendapatan sebelum servis) hijau */
.stat-card .card-ico {
    background: #dbeafe;
    color: var(--brand-dark);
}

.stats-grid .stat-card:nth-child(4) .card-ico {
    background: #dcfce7;
    color: var(--green-dark);
}

/* Layar kecil: ikon sedikit dikecilkan supaya kartu tidak terlalu tinggi */
@media (max-width: 700px) {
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

@media screen {
    /* ---------- Latar halaman: gradasi lembut ---------- */
    .page-container {
        background-color: #f5f8fe;
        background-image:
            radial-gradient(
                900px 420px at 0% 0%,
                rgba(96, 165, 250, 0.22),
                transparent 60%
            ),
            radial-gradient(
                800px 380px at 100% 12%,
                rgba(52, 211, 153, 0.16),
                transparent 60%
            ),
            linear-gradient(180deg, #eef4ff 0%, #f5f8fe 45%, #f1f7ff 100%);
        background-attachment: local;
    }

    /* Judul halaman bergradasi */
    .header-text h1 {
        background-image: linear-gradient(
            90deg,
            #1e3a8a 0%,
            #2563eb 55%,
            #0ea5e9 100%
        );
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    /* ---------- Transisi timbul: HANYA 7 kartu ringkasan ---------- */
    .money-card,
    .stat-card {
        transition:
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.2s ease;
        will-change: transform;
    }

    /* ---------- Tombol (gradasi saja, tanpa timbul) ---------- */
    .btn-primary {
        background-image: linear-gradient(
            135deg,
            #3b82f6 0%,
            #2563eb 50%,
            #1d4ed8 100%
        );
        box-shadow: 0 4px 12px -4px rgba(37, 99, 235, 0.55);
    }

    .btn-primary:hover {
        background-color: transparent;
        background-image: linear-gradient(
            135deg,
            #60a5fa 0%,
            #2563eb 50%,
            #1e40af 100%
        );
    }

    .btn-secondary {
        background-image: linear-gradient(135deg, #ffffff 0%, #eef4ff 100%);
    }

    .btn-secondary:hover:not(:disabled) {
        background-color: transparent;
        background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    }

    /* ---------- Filter periode (diam) ---------- */
    .filter-bar {
        background-image: linear-gradient(
            120deg,
            #eaf2ff 0%,
            #f5f9ff 55%,
            #e3f0ff 100%
        );
    }

    /* ---------- Identitas armada (diam) ---------- */
    .identity-card {
        background-color: #1d4ed8;
        background-image: linear-gradient(
            120deg,
            #1e3a8a 0%,
            #1d4ed8 45%,
            #0ea5e9 100%
        );
    }

    .identity-tile {
        background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    }

    .identity-period {
        background-image: linear-gradient(
            135deg,
            rgba(255, 255, 255, 0.24) 0%,
            rgba(255, 255, 255, 0.08) 100%
        );
    }

    /* ---------- Tiga kartu keuangan (TIMBUL) ---------- */
    /* Pemasukan = biru */
    .money-grid .money-card:first-child {
        background-color: #1d4ed8;
        background-image: linear-gradient(
            135deg,
            #3b82f6 0%,
            #1d4ed8 55%,
            #1e3a8a 100%
        );
    }

    /* Pengeluaran = merah */
    .money-card.money-out {
        background-color: #dc2626;
        background-image: linear-gradient(
            135deg,
            #f87171 0%,
            #dc2626 55%,
            #991b1b 100%
        );
    }

    /* Pendapatan bersih = hijau (merah jika minus) */
    .money-card.money-net {
        background-color: #15803d;
        background-image: linear-gradient(
            135deg,
            #34d399 0%,
            #16a34a 50%,
            #14532d 100%
        );
    }

    .money-card.money-net.negatif {
        background-color: #be123c;
        background-image: linear-gradient(
            135deg,
            #fb7185 0%,
            #be123c 55%,
            #881337 100%
        );
    }

    .money-card:hover {
        transform: translateY(-8px) scale(1.015);
        box-shadow: 0 26px 40px -18px rgba(15, 23, 42, 0.55);
    }

    .money-grid .money-card:first-child:hover {
        box-shadow: 0 26px 40px -18px rgba(29, 78, 216, 0.75);
    }

    .money-card.money-out:hover {
        box-shadow: 0 26px 40px -18px rgba(220, 38, 38, 0.75);
    }

    .money-card.money-net:hover {
        box-shadow: 0 26px 40px -18px rgba(21, 128, 61, 0.75);
    }

    .money-card.money-net.negatif:hover {
        box-shadow: 0 26px 40px -18px rgba(190, 18, 60, 0.75);
    }

    .money-card .card-ico {
        background-image: linear-gradient(
            135deg,
            rgba(255, 255, 255, 0.34) 0%,
            rgba(255, 255, 255, 0.1) 100%
        );
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .money-card:hover .card-ico {
        transform: scale(1.1) rotate(-5deg);
    }

    /* ---------- Angka pendukung (TIMBUL) ---------- */
    .stats-grid .stat-card {
        background-image: linear-gradient(135deg, #ffffff 0%, #e8f0ff 100%);
    }

    .stats-grid .stat-card:nth-child(4) {
        background-image: linear-gradient(135deg, #ffffff 0%, #dcfce7 100%);
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 30px -16px rgba(37, 99, 235, 0.55);
        border-color: #60a5fa;
    }

    .stats-grid .stat-card:nth-child(4):hover {
        box-shadow: 0 18px 30px -16px rgba(22, 163, 74, 0.55);
        border-color: #4ade80;
    }

    .stat-card .card-ico {
        background-image: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .stats-grid .stat-card:nth-child(4) .card-ico {
        background-image: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
    }

    .stat-card:hover .card-ico {
        transform: scale(1.1) rotate(-5deg);
    }

    /* ---------- Panel rincian (gradasi saja, diam) ---------- */
    .breakdown-grid .panel {
        background-image: linear-gradient(145deg, #ffffff 0%, #e6f0ff 100%);
    }

    .breakdown-grid .panel:nth-child(2) {
        background-image: linear-gradient(145deg, #ffffff 0%, #dcfce7 100%);
    }

    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) {
        background-image: linear-gradient(145deg, #ffffff 0%, #fee2e2 100%);
    }

    /* Batang grafik bergradasi */
    .bar-fill {
        background-image: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%);
    }

    .breakdown-grid .panel:nth-child(2) .bar-fill {
        background-image: linear-gradient(90deg, #4ade80 0%, #15803d 100%);
    }

    .breakdown-grid .panel:nth-child(3) .bar-fill {
        background-image: linear-gradient(90deg, #fca5a5 0%, #dc2626 100%);
    }

    .breakdown-grid .panel:nth-child(4) .bar-fill {
        background-image: linear-gradient(90deg, #f87171 0%, #991b1b 100%);
    }

    /* Baris perhitungan (gradasi saja, diam) */
    .flow-row.subtotal {
        background-image: linear-gradient(90deg, #dcfce7 0%, #f0fdf4 100%);
    }

    .flow-row.total {
        background-image: linear-gradient(
            120deg,
            #34d399 0%,
            #16a34a 50%,
            #14532d 100%
        );
    }

    .flow-row.total.negatif {
        background-image: linear-gradient(
            120deg,
            #fb7185 0%,
            #be123c 55%,
            #881337 100%
        );
    }

    /* ---------- Kartu pembungkus tabel ---------- */
    .main-card {
        background-image: linear-gradient(160deg, #f4f8ff 0%, #e3eeff 100%);
    }

    /* ---------- Tabel (gradasi saja, diam) ---------- */
    .table-title {
        background-color: #1d4ed8;
        background-image: linear-gradient(
            100deg,
            #1e3a8a 0%,
            #1d4ed8 55%,
            #0ea5e9 100%
        );
    }

    .history-table thead th {
        background-image: linear-gradient(180deg, #f5f9ff 0%, #dbeafe 100%);
    }

    .history-table tfoot td {
        background-image: linear-gradient(180deg, #e0edff 0%, #bfdbfe 100%);
    }

    /* Baris tabel: sorot bergradasi saat kursor lewat */
    .history-table tbody tr:hover td,
    .history-table tbody tr:hover td.text-orange,
    .history-table tbody tr:hover td.text-red,
    .history-table tbody tr:hover td.text-green,
    .history-table tbody tr:hover td.cell-desc ~ td.text-orange {
        background-image: linear-gradient(
            90deg,
            #eaf2ff 0%,
            #f6f9ff 100%
        ) !important;
    }

    /* Label kecil bergradasi */
    .chip {
        background-image: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    }

    .badge-nopol {
        background-image: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    }

    .identity-card .badge-nopol {
        background-image: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    }

    /* ---------- Catatan bawah (gradasi saja, diam) ---------- */
    .footer-note {
        background-image: linear-gradient(120deg, #e0edff 0%, #f0f7ff 100%);
    }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .money-card,
    .stat-card,
    .card-ico {
        transition: none !important;
        transform: none !important;
    }
}

@media screen {
    /* ---------- Efek timbul pada setiap baris ---------- */
    .flow-row {
        position: relative;
        border-radius: 12px;
        transition:
            transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.2s ease;
        will-change: transform;
    }

    .flow-row:hover {
        transform: translateY(-4px) scale(1.012);
        z-index: 2;
    }

    /* Baris biasa (Ongkos Mobil, Uang Jalan, Biaya Servis): jadi kartu putih saat disorot */
    .flow-row:not(.subtotal):not(.total):hover {
        background-color: rgba(255, 255, 255, 0.92);
        box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.55);
    }

    /* Baris biasa bergaris merah (pengurangan) */
    .flow-row:has(.flow-op.minus):not(.subtotal):not(.total):hover {
        box-shadow: 0 14px 24px -14px rgba(220, 38, 38, 0.5);
    }

    /* Subtotal (hijau muda) dan total (hijau tua) */
    .flow-row.subtotal:hover {
        box-shadow: 0 14px 24px -12px rgba(22, 163, 74, 0.55);
    }

    .flow-row.total:hover {
        box-shadow: 0 18px 28px -12px rgba(21, 128, 61, 0.75);
    }

    .flow-row.total.negatif:hover {
        box-shadow: 0 18px 28px -12px rgba(190, 18, 60, 0.75);
    }

    /* Lingkaran ikon ikut membesar sedikit */
    .flow-op {
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .flow-row:hover .flow-op {
        transform: scale(1.12) rotate(-6deg);
    }

    /* ---------- Ikon + − = digambar dengan CSS supaya tepat di tengah ---------- */
    /* Huruf biasa sering turun/naik beberapa pixel karena ukuran fontnya, jadi
       teksnya disembunyikan lalu diganti garis yang diposisikan di titik tengah. */
    .flow-op {
        position: relative;
        font-size: 0 !important;
        line-height: 0;
        padding: 0;
        display: block;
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

    /* + : garis datar + garis tegak */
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

    /* − : satu garis datar */
    .flow-op.minus::before {
        width: 10px;
        height: 2.5px;
        transform: translate(-50%, -50%);
    }

    .flow-op.minus::after {
        display: none;
    }

    /* = : dua garis datar, masing-masing 3px di atas dan di bawah titik tengah */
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
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .flow-row,
    .flow-op {
        transition: none !important;
        transform: none !important;
    }
}

@media screen {
    /* ---------- Latar halaman: tidak terlalu "glow" ---------- */
    .page-container {
        background-color: #f4f6fb;
        background-image:
            radial-gradient(
                900px 420px at 0% 0%,
                rgba(96, 165, 250, 0.1),
                transparent 60%
            ),
            radial-gradient(
                800px 380px at 100% 12%,
                rgba(52, 211, 153, 0.06),
                transparent 60%
            ),
            linear-gradient(180deg, #f2f5fb 0%, #f5f7fc 45%, #f3f6fb 100%);
    }

    /* Judul halaman: biru lebih dalam, tanpa highlight pucat */
    .header-text h1 {
        background-image: linear-gradient(
            90deg,
            #1e3a8a 0%,
            #2563eb 60%,
            #0369a1 100%
        );
    }

    /* Identitas armada: biru lebih redup, tanpa ujung langit pucat */
    .identity-card {
        background-color: #1e40af;
        background-image: linear-gradient(
            120deg,
            #1e3a8a 0%,
            #1d4ed8 55%,
            #1e40af 100%
        );
    }

    /* Tombol utama */
    .btn-primary {
        background-image: linear-gradient(
            135deg,
            #3b82f6 0%,
            #2563eb 55%,
            #1d4ed8 100%
        );
    }

    .btn-primary:hover {
        background-image: linear-gradient(
            135deg,
            #4f8ef0 0%,
            #2563eb 55%,
            #1e40af 100%
        );
    }

    /* ---------- Tiga kartu keuangan: warna solid, gradasi tipis ---------- */
    .money-grid .money-card:first-child {
        /* Pemasukan */
        background-color: #1d4ed8;
        background-image: linear-gradient(
            135deg,
            #2c63d0 0%,
            #1d4ed8 55%,
            #1e3a8a 100%
        );
    }

    .money-card.money-out {
        /* Pengeluaran */
        background-color: #b91c1c;
        background-image: linear-gradient(
            135deg,
            #c2382f 0%,
            #b91c1c 55%,
            #991b1b 100%
        );
    }

    .money-card.money-net {
        /* Pendapatan Bersih */
        background-color: #15803d;
        background-image: linear-gradient(
            135deg,
            #22904f 0%,
            #15803d 55%,
            #14532d 100%
        );
    }

    .money-card.money-net.negatif {
        background-color: #be123c;
        background-image: linear-gradient(
            135deg,
            #b32846 0%,
            #be123c 55%,
            #881337 100%
        );
    }

    /* ---------- Kartu statistik kecil ---------- */
    .stats-grid .stat-card {
        background-image: linear-gradient(135deg, #ffffff 0%, #e2ebfa 100%);
    }

    .stats-grid .stat-card:nth-child(4) {
        background-image: linear-gradient(135deg, #ffffff 0%, #d8f0e0 100%);
    }

    /* ---------- Panel rincian ---------- */
    .breakdown-grid .panel {
        background-image: linear-gradient(145deg, #ffffff 0%, #e6eefa 100%);
    }

    .breakdown-grid .panel:nth-child(2) {
        background-image: linear-gradient(145deg, #ffffff 0%, #dcf0e2 100%);
    }

    .breakdown-grid .panel:nth-child(3),
    .breakdown-grid .panel:nth-child(4) {
        background-image: linear-gradient(145deg, #ffffff 0%, #f4dcdc 100%);
    }

    /* ---------- Batang grafik: saturasi diturunkan ---------- */
    .bar-fill {
        background-image: linear-gradient(90deg, #7aa7e8 0%, #3b6fd4 100%);
    }

    .breakdown-grid .panel:nth-child(2) .bar-fill {
        background-image: linear-gradient(90deg, #6cc48a 0%, #2a9050 100%);
    }

    .breakdown-grid .panel:nth-child(3) .bar-fill {
        background-image: linear-gradient(90deg, #e89b97 0%, #c53a30 100%);
    }

    .breakdown-grid .panel:nth-child(4) .bar-fill {
        background-image: linear-gradient(90deg, #dc8883 0%, #9c2a23 100%);
    }

    /* ---------- Baris perhitungan ---------- */
    .flow-row.subtotal {
        background-image: linear-gradient(90deg, #dcf0e2 0%, #eef7f1 100%);
    }

    .flow-row.total {
        background-image: linear-gradient(
            120deg,
            #2a9050 0%,
            #15803d 55%,
            #14532d 100%
        );
    }

    .flow-row.total.negatif {
        background-image: linear-gradient(
            120deg,
            #b32846 0%,
            #be123c 55%,
            #881337 100%
        );
    }

    /* ---------- Kartu pembungkus & header tabel ---------- */
    .main-card {
        background-image: linear-gradient(160deg, #f4f7fc 0%, #e8eef9 100%);
    }

    .table-title {
        background-color: #1d4ed8;
        background-image: linear-gradient(
            100deg,
            #1e3a8a 0%,
            #1d4ed8 60%,
            #1e40af 100%
        );
    }

    .history-table thead th {
        background-image: linear-gradient(180deg, #f6f9fd 0%, #e2ebfa 100%);
    }

    .history-table tfoot td {
        background-image: linear-gradient(180deg, #e4eefa 0%, #cfdef5 100%);
    }

    /* Baris tabel saat kursor lewat */
    .history-table tbody tr:hover td,
    .history-table tbody tr:hover td.text-orange,
    .history-table tbody tr:hover td.text-red,
    .history-table tbody tr:hover td.text-green,
    .history-table tbody tr:hover td.cell-desc ~ td.text-orange {
        background-image: linear-gradient(
            90deg,
            #eef4fb 0%,
            #f7fafd 100%
        ) !important;
    }

    /* ---------- Filter bar & catatan bawah ---------- */
    .filter-bar {
        background-image: linear-gradient(
            120deg,
            #e7effb 0%,
            #f3f7fc 55%,
            #e3ecf9 100%
        );
    }

    .footer-note {
        background-image: linear-gradient(120deg, #dfeafb 0%, #eef4fc 100%);
    }
}

/* =====================================================================
   ===== LATAR BELAKANG BIRU MUDA LEBIH JELAS (TANPA GARIS TEPI) =====
   Ditaruh paling bawah agar menimpa semua pengaturan background sebelumnya.
   ===================================================================== */
@media screen {
    .page-container {
        /* Mengubah warna latar menjadi biru muda yang lebih solid dan jelas */
        background-color: #dbeafe !important;

        /* Gradasi tipis dari atas ke bawah agar tidak terlihat flat */
        background-image: linear-gradient(
            180deg,
            #dbeafe 0%,
            #c7dcff 100%
        ) !important;

        /* Memastikan background tetap diam dan rapi saat di-scroll */
        background-attachment: fixed !important;
    }
}

.month-filter {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}

.date-field select {
    padding: 8px 10px;
    min-width: 150px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    font-family: inherit;
    font-size: 0.88rem;
    color: var(--ink);
    cursor: pointer;
}

.date-field select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.date-field select:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
