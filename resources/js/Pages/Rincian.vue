<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header no-print">
            <div class="header-text">
                <h1>Rincian Keseluruhan Armada</h1>
                <p>
                    Semua perjalanan dan servis yang diinput di tiap armada
                    otomatis masuk ke sini.
                </p>
            </div>
            <div class="header-actions">
                <button
                    type="button"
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
                    type="button"
                    class="btn-secondary btn-excel"
                    @click="exportExcel"
                    :disabled="
                        perjalananTampil.length === 0 &&
                        servisTampil.length === 0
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
                    Export Excel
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

        <!-- Filter: tahun, armada, bulan -->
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
                    <label for="f-armada">Armada</label>
                    <select
                        id="f-armada"
                        v-model="armadaDipilih"
                        class="select-armada"
                    >
                        <option value="semua">Semua Armada</option>
                        <option
                            v-for="a in armadas"
                            :key="a.plat_nomor"
                            :value="norm(a.plat_nomor)"
                        >
                            {{ a.nama_armada }} · {{ a.plat_nomor }}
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
                Menampilkan
                <strong>{{ perjalananTampil.length }}</strong> perjalanan dan
                <strong>{{ servisTampil.length }}</strong> servis pada
                <strong>{{ labelPeriode }}</strong> untuk
                <strong>{{ labelArmada }}</strong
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
            <!-- 1. Rekap per armada -->
            <div class="table-wrapper">
                <div class="table-title">
                    Rekap Per Armada · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table table-rekap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Armada</th>
                                <th>Sopir Tetap</th>
                                <th class="num">Ritase</th>
                                <th class="num">Tonase</th>
                                <th class="num">Ongkos Mobil</th>
                                <th class="num">Uang Jalan</th>
                                <th class="num">Pendapatan</th>
                                <th class="num">Servis</th>
                                <th class="num">Pendapatan Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(r, i) in rekapArmada" :key="r.plat">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td>
                                    <span class="font-bold">{{ r.nama }}</span>
                                    <span class="badge-nopol gap-left">{{
                                        r.plat
                                    }}</span>
                                </td>
                                <td>{{ r.sopir || "-" }}</td>
                                <td class="num">{{ r.trip }}</td>
                                <td class="num">
                                    <span class="link-blue"
                                        >{{ angka(r.tonase) }} Kg</span
                                    >
                                </td>
                                <td class="font-bold text-blue num">
                                    {{ rupiah(r.ongkos) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ rupiah(r.uj) }}
                                </td>
                                <td class="font-bold text-green num">
                                    {{ rupiah(r.pend) }}
                                </td>
                                <td class="font-bold text-jasa num">
                                    {{ rupiah(r.servis) }}
                                </td>
                                <td
                                    class="font-bold num"
                                    :class="
                                        r.bersih < 0 ? 'text-red' : 'text-green'
                                    "
                                >
                                    {{ rupiah(r.bersih) }}
                                </td>
                            </tr>
                            <tr v-if="rekapArmada.length === 0">
                                <td colspan="10" class="empty-state">
                                    {{
                                        siap
                                            ? "Belum ada armada terdaftar."
                                            : "Memuat data..."
                                    }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="rekapArmada.length">
                            <tr>
                                <td colspan="3" class="tfoot-label">
                                    Total {{ labelPeriode }}
                                </td>
                                <td class="num">{{ ringkas.trip }}</td>
                                <td class="num">
                                    {{ angka(ringkas.tonase) }} Kg
                                </td>
                                <td class="num text-blue">
                                    {{ rupiah(ringkas.ongkos) }}
                                </td>
                                <td class="num text-orange">
                                    {{ rupiah(ringkas.uj) }}
                                </td>
                                <td class="num text-green">
                                    {{ rupiah(ringkas.pend) }}
                                </td>
                                <td class="num text-jasa">
                                    {{ rupiah(ringkas.servis) }}
                                </td>
                                <td
                                    class="num"
                                    :class="
                                        ringkas.bersih < 0
                                            ? 'text-red'
                                            : 'text-green'
                                    "
                                >
                                    {{ rupiah(ringkas.bersih) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 2. Semua perjalanan -->
            <div class="table-wrapper tw-trip">
                <div class="table-title">
                    Semua Perjalanan · {{ labelPeriode }}
                </div>
                <div class="table-responsive">
                    <table class="history-table table-trip">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Armada</th>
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
                            <tr v-for="(r, i) in perjalananTampil" :key="r.id">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        tanggalPendek(r.tanggal)
                                    }}</span>
                                </td>
                                <td>
                                    <span class="font-bold">{{
                                        namaArmada(r.nopol)
                                    }}</span>
                                    <span class="badge-nopol gap-left">{{
                                        r.nopol
                                    }}</span>
                                </td>
                                <td class="font-bold">
                                    {{ r.nama_sopir || "-" }}
                                </td>
                                <td class="font-bold">
                                    {{ r.asal }} <span class="arrow">→</span>
                                    {{ r.tujuan }}
                                </td>
                                <td>
                                    <span class="chip">{{ r.muatan }}</span>
                                </td>
                                <td class="num">
                                    <span class="link-blue"
                                        >{{ angka(r.tonase) }} Kg</span
                                    >
                                </td>
                                <td class="font-bold text-blue num">
                                    {{ rupiah(r.ongkos) }}
                                </td>
                                <td class="font-bold text-orange num">
                                    {{ rupiah(r.uang_jalan) }}
                                </td>
                                <td class="col-sumber">
                                    {{ r.sumber_uang_jalan }}
                                </td>
                                <td class="font-bold text-green num">
                                    {{ rupiah(pendapatanTrip(r)) }}
                                </td>
                                <td>{{ r.keterangan || "-" }}</td>
                            </tr>
                            <tr v-if="perjalananTampil.length === 0">
                                <td colspan="12" class="empty-state">
                                    {{
                                        siap
                                            ? "Tidak ada perjalanan pada periode ini."
                                            : "Memuat data..."
                                    }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="perjalananTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">
                                    Total {{ labelPeriode }}
                                </td>
                                <td class="num">
                                    {{ angka(ringkas.tonase) }} Kg
                                </td>
                                <td class="num text-blue">
                                    {{ rupiah(ringkas.ongkos) }}
                                </td>
                                <td class="num text-orange">
                                    {{ rupiah(ringkas.uj) }}
                                </td>
                                <td></td>
                                <td class="num text-green">
                                    {{ rupiah(ringkas.pend) }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 3. Semua servis -->
            <div class="table-wrapper tw-servis">
                <div class="table-title">Semua Servis · {{ labelPeriode }}</div>
                <div class="table-responsive">
                    <table class="history-table table-servis">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Armada</th>
                                <th>Sopir</th>
                                <th>Kategori</th>
                                <th>Deskripsi & Perbaikan</th>
                                <th class="num">Harga Barang</th>
                                <th class="num">Tarif Jasa</th>
                                <th class="num">Total Biaya</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(r, i) in servisTampil" :key="r.id">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        tanggalPendek(r.tanggal)
                                    }}</span>
                                </td>
                                <td>
                                    <span class="font-bold">{{
                                        namaArmada(r.nopol)
                                    }}</span>
                                    <span class="badge-nopol gap-left">{{
                                        r.nopol
                                    }}</span>
                                </td>
                                <td class="font-bold">{{ sopirServis(r) }}</td>
                                <td>
                                    <span class="chip">{{ r.kategori }}</span>
                                </td>
                                <td class="cell-desc">{{ r.deskripsi }}</td>
                                <td class="font-bold text-blue num">
                                    {{ rupiah(r.harga_barang) }}
                                </td>
                                <td class="font-bold text-jasa num">
                                    {{ rupiah(r.tarif_jasa) }}
                                </td>
                                <td class="font-bold text-red num">
                                    {{ rupiah(totalServis(r)) }}
                                </td>
                                <td>{{ r.keterangan || "-" }}</td>
                            </tr>
                            <tr v-if="servisTampil.length === 0">
                                <td colspan="10" class="empty-state">
                                    {{
                                        siap
                                            ? "Tidak ada servis pada periode ini."
                                            : "Memuat data..."
                                    }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="servisTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">
                                    Total {{ labelPeriode }}
                                </td>
                                <td class="num text-blue">
                                    {{ rupiah(ringkas.barang) }}
                                </td>
                                <td class="num text-jasa">
                                    {{ rupiah(ringkas.jasa) }}
                                </td>
                                <td class="num text-red">
                                    {{ rupiah(ringkas.servis) }}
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
                    >Data digabung dari History Mobil dan Rekap Servis semua
                    armada berdasarkan plat nomor. Halaman ini memuat ulang
                    otomatis saat ada input baru, saat tab dibuka kembali, dan
                    tiap 30 detik. Pendapatan bersih = pendapatan perjalanan
                    dikurangi biaya servis.</span
                >
            </div>

            <!-- Rekap Histori: ringkasan, analisa, tabel, dan grafik -->
            <div class="rk-panel">
                <div class="rk-banner">
                    <div class="rk-banner-kiri">
                        <h3>Rekap Histori Mobil Kantor</h3>
                        <p>{{ labelArmada }} / {{ labelPeriode }}</p>
                    </div>
                    <div class="rk-banner-kanan">
                        <span class="rk-status" :class="analisa.status.kelas">{{
                            analisa.status.teks
                        }}</span>
                        <p v-if="analisa.ada">
                            Margin {{ pct(analisa.margin) }} · Servis
                            {{ pct(analisa.rasio) }} dari pendapatan
                        </p>
                    </div>
                </div>

                <!-- BAGIAN ATAS -->
                <div class="rk-isi">
                    <!-- A. Persamaan: Pendapatan - Pengeluaran = Keuntungan -->
                    <div class="rk-row rk-persamaan">
                        <div class="rk-kpi k-pend">
                            <span class="rk-kpi-label">Pendapatan</span>
                            <strong>{{ rupiah(ringkas.pend) }}</strong>
                            <small>Ongkos mobil dikurangi uang jalan</small>
                        </div>
                        <span class="rk-op">−</span>
                        <div class="rk-kpi k-servis">
                            <span class="rk-kpi-label">Pengeluaran</span>
                            <strong>{{ rupiah(ringkas.servis) }}</strong>
                            <small
                                >Biaya servis ({{
                                    ringkas.jumlahServis
                                }}
                                servis)</small
                            >
                        </div>
                        <span class="rk-op">=</span>
                        <div
                            class="rk-kpi"
                            :class="ringkas.bersih < 0 ? 'k-rugi' : 'k-untung'"
                        >
                            <span class="rk-kpi-label">{{
                                ringkas.bersih < 0 ? "Rugi" : "Keuntungan"
                            }}</span>
                            <strong>{{ rupiah(ringkas.bersih) }}</strong>
                            <small>{{
                                ringkas.bersih < 0
                                    ? "Servis lebih besar dari pendapatan"
                                    : "Uang yang benar-benar didapat"
                            }}</small>
                        </div>
                    </div>

                    <!-- B. Batang tegak + 4 info analisa -->
                    <div class="rk-row rk-dua">
                        <div class="chart-box chart-vertikal">
                            <div class="chart-title chart-title-v">
                                Perbandingan Total
                            </div>
                            <svg
                                class="vsvg"
                                viewBox="0 0 420 190"
                                role="img"
                                aria-label="Perbandingan pendapatan, pengeluaran, dan keuntungan"
                            >
                                <line
                                    x1="10"
                                    y1="170"
                                    x2="410"
                                    y2="170"
                                    stroke="#94a3b8"
                                    stroke-width="2"
                                />
                                <g
                                    v-for="(b, i) in grafikRingkas"
                                    :key="'l' + b.label"
                                >
                                    <rect
                                        :x="25 + i * 130"
                                        :y="170 - b.tinggi * 130"
                                        width="90"
                                        :height="b.tinggi * 130"
                                        :fill="b.warna"
                                        rx="4"
                                    />
                                    <text
                                        :x="70 + i * 130"
                                        :y="170 - b.tinggi * 130 - 7"
                                        text-anchor="middle"
                                        font-size="14"
                                        font-weight="800"
                                        fill="#0f172a"
                                    >
                                        {{ rupiah(b.nilai) }}
                                    </text>
                                </g>
                            </svg>
                            <div class="vbar-legend">
                                <span
                                    v-for="b in grafikRingkas"
                                    :key="b.label"
                                    class="legend-item"
                                >
                                    <span
                                        class="legend-dot"
                                        :class="b.kelas"
                                    ></span>
                                    {{ b.label }}
                                </span>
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
                                    <span
                                        :style="{ width: w.bar + '%' }"
                                    ></span>
                                </div>
                                <small>{{ w.ket }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BAGIAN BAWAH -->
                <div class="rk-isi rk-isi-hal2">
                    <!-- C. Tabel per armada + tiga grafik mendatar -->
                    <div class="rk-row rk-dua rk-bawah">
                        <div class="rk-kiri">
                            <div v-if="sorotArmada.length" class="rk-sorot">
                                <div
                                    v-for="x in sorotArmada"
                                    :key="x.jenis"
                                    class="rk-chip-sorot"
                                    :class="x.kelas"
                                >
                                    {{ x.jenis }}
                                    <b
                                        >{{ x.r.nama }} ·
                                        {{ rupiah(x.r.bersih) }}</b
                                    >
                                </div>
                            </div>
                            <div class="rk-tbl">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Armada</th>
                                            <th>Pendapatan</th>
                                            <th>Pengeluaran</th>
                                            <th>Keuntungan</th>
                                            <th>Margin</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="r in tabelArmada"
                                            :key="r.plat"
                                        >
                                            <td class="rk-nama">
                                                {{ r.nama
                                                }}<small>{{ r.plat }}</small>
                                            </td>
                                            <td class="t-pend">
                                                {{ rupiah(r.pend) }}
                                            </td>
                                            <td class="t-servis">
                                                {{ rupiah(r.servis) }}
                                            </td>
                                            <td
                                                :class="
                                                    r.bersih < 0
                                                        ? 't-rugi'
                                                        : 't-untung'
                                                "
                                            >
                                                {{ rupiah(r.bersih) }}
                                            </td>
                                            <td>
                                                {{
                                                    r.margin === null
                                                        ? "-"
                                                        : pct(r.margin)
                                                }}
                                            </td>
                                            <td>
                                                <span
                                                    class="rk-badge"
                                                    :class="r.status.kelas"
                                                    >{{ r.status.teks }}</span
                                                >
                                            </td>
                                        </tr>
                                        <tr v-if="tabelArmada.length === 0">
                                            <td colspan="6" class="rk-kosong">
                                                {{
                                                    siap
                                                        ? "Belum ada armada terdaftar."
                                                        : "Memuat data..."
                                                }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot v-if="tabelArmada.length">
                                        <tr>
                                            <td>Total</td>
                                            <td class="t-pend">
                                                {{ rupiah(ringkas.pend) }}
                                            </td>
                                            <td class="t-servis">
                                                {{ rupiah(ringkas.servis) }}
                                            </td>
                                            <td
                                                :class="
                                                    ringkas.bersih < 0
                                                        ? 't-rugi'
                                                        : 't-untung'
                                                "
                                            >
                                                {{ rupiah(ringkas.bersih) }}
                                            </td>
                                            <td>
                                                {{
                                                    analisa.ada &&
                                                    ringkas.pend > 0
                                                        ? pct(analisa.margin)
                                                        : "-"
                                                }}
                                            </td>
                                            <td>
                                                <span
                                                    class="rk-badge"
                                                    :class="
                                                        analisa.status.kelas
                                                    "
                                                    >{{
                                                        analisa.status.teks
                                                    }}</span
                                                >
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="rk-kanan">
                            <div
                                v-for="g in grafikArmada"
                                :key="g.judul"
                                class="chart-box"
                            >
                                <div class="chart-title">{{ g.judul }}</div>
                                <div
                                    v-for="b in g.baris"
                                    :key="b.plat"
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
                                                {
                                                    neg: b.nilai < 0,
                                                    dalam: b.dalam,
                                                },
                                            ]"
                                            :style="{ width: b.lebar + '%' }"
                                        >
                                            <span
                                                v-if="b.dalam"
                                                class="hbar-val"
                                                >{{ rupiah(b.nilai) }}</span
                                            >
                                        </div>
                                        <span
                                            v-if="!b.dalam"
                                            class="hbar-val"
                                            >{{ rupiah(b.nilai) }}</span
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

                    <!-- A2. Tiga tabel: Pendapatan dan Pengeluaran masuk ke Keuntungan -->
                    <div class="rk-row rk-tiga">
                        <div class="rk-tiga-judul">
                            Rincian Pendapatan, Pengeluaran, dan Keuntungan per
                            Sopir
                        </div>
                        <div class="rk-flow">
                            <div class="rk-tabelkolom">
                                <div
                                    v-for="t in tabelRekap.slice(0, 2)"
                                    :key="t.judul"
                                    class="rk-tbl2"
                                >
                                    <div class="rk-tbl2-judul">
                                        {{ t.judul }}
                                    </div>
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Sopir</th>
                                                <th class="rk-nom">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="r in t.baris"
                                                :key="r.plat"
                                            >
                                                <td>{{ r.nama }}</td>
                                                <td
                                                    class="rk-nom"
                                                    :class="
                                                        r.nilai < 0
                                                            ? 't-rugi'
                                                            : t.warna
                                                    "
                                                >
                                                    {{ rupiah(r.nilai) }}
                                                </td>
                                            </tr>
                                            <tr v-if="t.baris.length === 0">
                                                <td
                                                    colspan="2"
                                                    class="rk-kosong"
                                                >
                                                    {{
                                                        siap
                                                            ? "Belum ada data."
                                                            : "Memuat data..."
                                                    }}
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td>Total {{ t.judul }}</td>
                                                <td
                                                    class="rk-nom"
                                                    :class="
                                                        t.total < 0
                                                            ? 't-rugi'
                                                            : t.warna
                                                    "
                                                >
                                                    {{ rupiah(t.total) }}
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="rk-join" aria-hidden="true"></div>

                            <div class="rk-untung">
                                <div
                                    v-for="t in tabelRekap.slice(2)"
                                    :key="t.judul"
                                    class="rk-tbl2"
                                >
                                    <div class="rk-tbl2-judul">
                                        {{ t.judul }}
                                    </div>
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Sopir</th>
                                                <th class="rk-nom">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="r in t.baris"
                                                :key="r.plat"
                                            >
                                                <td>{{ r.nama }}</td>
                                                <td
                                                    class="rk-nom"
                                                    :class="
                                                        r.nilai < 0
                                                            ? 't-rugi'
                                                            : t.warna
                                                    "
                                                >
                                                    {{ rupiah(r.nilai) }}
                                                </td>
                                            </tr>
                                            <tr v-if="t.baris.length === 0">
                                                <td
                                                    colspan="2"
                                                    class="rk-kosong"
                                                >
                                                    {{
                                                        siap
                                                            ? "Belum ada data."
                                                            : "Memuat data..."
                                                    }}
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td>Total {{ t.judul }}</td>
                                                <td
                                                    class="rk-nom"
                                                    :class="
                                                        t.total < 0
                                                            ? 't-rugi'
                                                            : t.warna
                                                    "
                                                >
                                                    {{ rupiah(t.total) }}
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- D. Cara membaca warna -->
                    <div class="rk-catatan">
                        <span class="legend-item"
                            ><span class="legend-dot c-pend"></span
                            >Pendapatan</span
                        >
                        <span class="legend-item"
                            ><span class="legend-dot c-servis"></span
                            >Pengeluaran (servis)</span
                        >
                        <span class="legend-item"
                            ><span class="legend-dot c-bersih"></span
                            >Untung</span
                        >
                        <span class="legend-item"
                            ><span class="legend-dot c-bersih c-neg"></span
                            >Rugi</span
                        >
                        <span class="rk-catatan-teks"
                            >Untung tipis = biaya servis sudah lebih dari 25%
                            pendapatan.</span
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
const armadas = ref([]);
const perjalanan = ref([]);
const servis = ref([]);
const siap = ref(false);
const memuat = ref(false);
const galat = ref("");
const terakhirDimuat = ref("");

// Permintaan muat ulang yang datang saat pemuatan berjalan dicatat, lalu dijalankan setelahnya
let perluMuatUlang = false;

const muatData = async () => {
    if (memuat.value) {
        perluMuatUlang = true;
        return;
    }
    memuat.value = true;
    try {
        const [a, h, s] = await Promise.all([
            axios.get("/api/armadas"),
            axios.get("/api/history-mobil"),
            axios.get("/api/rekap-servis"),
        ]);
        armadas.value = a.data || [];
        perjalanan.value = h.data || [];
        servis.value = s.data || [];
        galat.value = "";
        terakhirDimuat.value = new Date().toLocaleTimeString("id-ID", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
        });
        siap.value = true;
    } catch (e) {
        console.error("Gagal memuat rincian keseluruhan:", e);
        galat.value = "Gagal memuat data. Coba klik Segarkan.";
    } finally {
        memuat.value = false;
        if (perluMuatUlang) {
            perluMuatUlang = false;
            muatData();
        }
    }
};

// Sidebar mengirim dua event berpasangan. Di-debounce supaya hanya memicu satu muat ulang.
let debounceMuat = null;
const muatDebounced = () => {
    clearTimeout(debounceMuat);
    debounceMuat = setTimeout(muatData, 150);
};

// ===== Pembantu =====
const norm = (v) => (v || "").toString().toLowerCase().replace(/\s+/g, "");
const num = (v) => Number(v) || 0;
const potongTanggal = (t) => (t || "").toString().slice(0, 10);
const rupiah = (v) =>
    new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(num(v));
const angka = (v) => num(v).toLocaleString("id-ID");
const tanggalPendek = (t) => {
    const p = potongTanggal(t).split("-");
    return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : t || "-";
};
// "2026-10-15" -> { y: 2026, m: 10 }
const periodeDari = (tgl) => {
    const s = (tgl || "").toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};
// Pendapatan satu perjalanan: pakai nilai server, atau ongkos - uang jalan (sama dengan Laporan Armada)
const pendapatanTrip = (i) =>
    i.pendapatan !== undefined && i.pendapatan !== null && i.pendapatan !== ""
        ? num(i.pendapatan)
        : num(i.ongkos) - num(i.uang_jalan);
// Biaya satu servis = total dari server, atau harga barang + tarif jasa
const totalServis = (s) =>
    num(s.total) || num(s.harga_barang) + num(s.tarif_jasa);

const peta = computed(() => {
    const m = {};
    armadas.value.forEach((a) => {
        m[norm(a.plat_nomor)] = a;
    });
    return m;
});

// Set plat nomor yang MASIH terdaftar di daftar armada
const platTerdaftar = computed(() => new Set(Object.keys(peta.value)));
const armadaTerdaftar = (item) => platTerdaftar.value.has(norm(item.nopol));

const namaArmada = (nopol) =>
    peta.value[norm(nopol)]?.nama_armada || "Tidak Terdaftar";
// Nama field di data servis adalah nama_sopir (nama_supir dipertahankan sebagai cadangan)
const sopirServis = (r) =>
    r.nama_sopir ||
    r.nama_supir ||
    peta.value[norm(r.nopol)]?.nama_sopir ||
    "-";

// ===== Filter tahun, bulan, armada =====
const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan dalam tahun itu
const armadaDipilih = ref("semua");
let periodeSudahDiatur = false;

// Saat data pertama tiba, langsung buka bulan terbaru yang ada isinya
watch([perjalanan, servis], () => {
    if (periodeSudahDiatur || !siap.value) return;
    periodeSudahDiatur = true;
    const tanggal = [...perjalanan.value, ...servis.value]
        .map((i) => potongTanggal(i.tanggal))
        .filter(Boolean)
        .sort();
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
    [...perjalanan.value, ...servis.value]
        .filter(armadaTerdaftar)
        .forEach((i) => {
            const p = periodeDari(i.tanggal);
            if (p.y) s.add(p.y);
        });
    return [...s].sort((a, b) => b - a);
});

const cocokArmada = (item) => {
    if (!armadaTerdaftar(item)) return false;
    return (
        armadaDipilih.value === "semua" ||
        norm(item.nopol) === armadaDipilih.value
    );
};

// Jumlah catatan (perjalanan + servis) per bulan pada tahun terpilih; indeks 0 = seluruh tahun
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    [...perjalanan.value, ...servis.value].filter(cocokArmada).forEach((i) => {
        const p = periodeDari(i.tanggal);
        if (p.y === filterTahun.value && p.m >= 1 && p.m <= 12) {
            arr[p.m]++;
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
const labelArmada = computed(() =>
    armadaDipilih.value === "semua"
        ? "Semua Armada"
        : namaArmada(armadaDipilih.value),
);

const lolos = (item) => {
    const p = periodeDari(item.tanggal);
    return (
        p.y === filterTahun.value &&
        (filterBulan.value === 0 || p.m === filterBulan.value) &&
        cocokArmada(item)
    );
};
const urut = (list) =>
    [...list].sort((a, b) => {
        const ta = potongTanggal(a.tanggal),
            tb = potongTanggal(b.tanggal);
        if (ta !== tb) return ta < tb ? -1 : 1;
        return num(a.id) - num(b.id);
    });

const perjalananTampil = computed(() => urut(perjalanan.value.filter(lolos)));
const servisTampil = computed(() => urut(servis.value.filter(lolos)));

// ===== Ringkasan =====
const ringkas = computed(() => {
    const p = perjalananTampil.value,
        s = servisTampil.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);
    const pend = jumlah(p, pendapatanTrip);
    const biayaServis = jumlah(s, totalServis);
    return {
        trip: p.length,
        tonase: jumlah(p, (i) => num(i.tonase)),
        ongkos: jumlah(p, (i) => num(i.ongkos)),
        uj: jumlah(p, (i) => num(i.uang_jalan)),
        pend,
        barang: jumlah(s, (i) => num(i.harga_barang)),
        jasa: jumlah(s, (i) => num(i.tarif_jasa)),
        servis: biayaServis,
        jumlahServis: s.length,
        bersih: pend - biayaServis,
    };
});

// Ikon kartu (satu path per ikon)
const IKON = {
    trip: "M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z M12 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z",
    tonase: "M21 8l-9-5-9 5 9 5z M3 8v8l9 5 9-5V8 M12 13v8",
    uj: "M7 17L17 7 M8 7h9v9",
    pend: "M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z",
    servis: "M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z",
    bersih: "M3 17l6-6 4 4 8-8 M15 7h6v6",
};

const kartu = computed(() => {
    const r = ringkas.value;
    return [
        {
            label: "Total Perjalanan",
            nilai: `${r.trip} Ritase`,
            catatan: "",
            kelas: "kt-trip",
            ikon: IKON.trip,
        },
        {
            label: "Total Tonase",
            nilai: `${angka(r.tonase)} Kg`,
            catatan: `${(r.tonase / 1000).toLocaleString("id-ID", { maximumFractionDigits: 1 })} ton`,
            kelas: "kt-tonase",
            ikon: IKON.tonase,
        },
        {
            label: "Uang Jalan",
            nilai: rupiah(r.uj),
            catatan: "",
            kelas: "kt-uj",
            ikon: IKON.uj,
        },
        {
            label: "Pendapatan Perjalanan",
            nilai: rupiah(r.pend),
            catatan: "Ongkos dikurangi uang jalan",
            kelas: "kt-pend",
            ikon: IKON.pend,
        },
        {
            label: "Biaya Servis",
            nilai: rupiah(r.servis),
            catatan: `${r.jumlahServis} servis`,
            kelas: "kt-servis",
            ikon: IKON.servis,
        },
        {
            label: "Pendapatan Bersih",
            nilai: rupiah(r.bersih),
            catatan:
                r.bersih < 0
                    ? "Servis lebih besar dari pendapatan"
                    : "Setelah dikurangi servis",
            kelas: r.bersih < 0 ? "kt-bersih negatif" : "kt-bersih",
            ikon: IKON.bersih,
        },
    ];
});

// ===== Rekap per armada =====
const rekapArmada = computed(() => {
    const baris = {};
    const siapkan = (plat, nama, sopir) => {
        const k = norm(plat);
        if (!baris[k])
            baris[k] = {
                plat,
                nama,
                sopir,
                trip: 0,
                tonase: 0,
                ongkos: 0,
                uj: 0,
                pend: 0,
                servis: 0,
                bersih: 0,
            };
        return baris[k];
    };
    armadas.value.forEach((a) => {
        if (
            armadaDipilih.value === "semua" ||
            norm(a.plat_nomor) === armadaDipilih.value
        )
            siapkan(a.plat_nomor, a.nama_armada, a.nama_sopir);
    });
    perjalananTampil.value.forEach((h) => {
        const r = siapkan(h.nopol, namaArmada(h.nopol), "");
        r.trip += 1;
        r.tonase += num(h.tonase);
        r.ongkos += num(h.ongkos);
        r.uj += num(h.uang_jalan);
        r.pend += pendapatanTrip(h);
    });
    servisTampil.value.forEach((s) => {
        siapkan(s.nopol, namaArmada(s.nopol), "").servis += totalServis(s);
    });
    return Object.values(baris)
        .map((r) => ({ ...r, bersih: r.pend - r.servis }))
        .sort((a, b) => b.bersih - a.bersih);
});

// ===== Analisa, grafik & tabel rekap =====
const pct = (v) =>
    `${num(v).toLocaleString("id-ID", { maximumFractionDigits: 1 })}%`;

// Status: rugi kalau servis > pendapatan, untung tipis kalau servis > 25% pendapatan
const nilaiStatus = (pend, biaya) => {
    if (pend === 0 && biaya === 0)
        return { teks: "Belum ada data", kelas: "st-nol" };
    if (pend - biaya < 0) return { teks: "Rugi", kelas: "st-rugi" };
    if (pend > 0 && (biaya / pend) * 100 > 25)
        return { teks: "Untung tipis", kelas: "st-tipis" };
    return { teks: "Untung", kelas: "st-untung" };
};

const analisa = computed(() => {
    const r = ringkas.value;
    const margin = r.pend > 0 ? (r.bersih / r.pend) * 100 : 0;
    const rasio =
        r.pend > 0 ? (r.servis / r.pend) * 100 : r.servis > 0 ? 100 : 0;
    return {
        margin,
        rasio,
        ada: r.trip > 0 || r.jumlahServis > 0,
        status: nilaiStatus(r.pend, r.servis),
    };
});

// Pembanding: bulan sebelumnya (atau tahun sebelumnya kalau memilih "Semua Bulan"), armada filter yang sama
const pembanding = computed(() => {
    let y = filterTahun.value,
        m = filterBulan.value;
    if (m === 0) y -= 1;
    else if (m === 1) {
        y -= 1;
        m = 12;
    } else m -= 1;
    const cocok = (i) => {
        const p = periodeDari(i.tanggal);
        return p.y === y && (m === 0 || p.m === m) && cocokArmada(i);
    };
    const trip = perjalanan.value.filter(cocok);
    const srv = servis.value.filter(cocok);
    const pend = trip.reduce((a, i) => a + pendapatanTrip(i), 0);
    const biaya = srv.reduce((a, i) => a + totalServis(i), 0);
    return {
        label: m === 0 ? `${y}` : `${NAMA_BULAN[m - 1]} ${y}`,
        bersih: pend - biaya,
        ada: trip.length + srv.length > 0,
    };
});

const perubahan = computed(() => {
    const b = pembanding.value;
    if (!b.ada) return null;
    const sel = ringkas.value.bersih - b.bersih;
    return {
        sel,
        naik: sel >= 0,
        label: b.label,
        persen: b.bersih !== 0 ? (sel / Math.abs(b.bersih)) * 100 : null,
    };
});

const wawasan = computed(() => {
    const r = ringkas.value,
        a = analisa.value,
        p = perubahan.value;
    const rugi = r.bersih < 0;
    const kelasRasio =
        a.rasio <= 25 ? "i-hijau" : a.rasio <= 50 ? "i-kuning" : "i-merah";
    return [
        {
            label: "Margin Keuntungan",
            nilai: a.ada ? pct(a.margin) : "-",
            ket: !a.ada
                ? "Belum ada data"
                : rugi
                  ? "Rugi: pengeluaran lebih besar dari pendapatan"
                  : `Dari tiap Rp100 pendapatan, ${rupiah(Math.round(a.margin))} jadi untung`,
            kelas: rugi ? "i-merah" : "i-biru",
        },
        {
            label: "Beban Servis",
            nilai: a.ada ? pct(a.rasio) : "-",
            bar: Math.min(Math.max(a.rasio, 0), 100),
            ket: "Bagian pendapatan yang habis untuk servis (sehat kalau 25% ke bawah)",
            kelas: a.ada ? kelasRasio : "i-abu",
        },
        p
            ? {
                  label: `Dibanding ${p.label}`,
                  nilai: `${p.naik ? "▲" : "▼"} ${p.persen === null ? rupiah(Math.abs(p.sel)) : pct(Math.abs(p.persen))}`,
                  ket: `Keuntungan ${p.naik ? "naik" : "turun"} ${rupiah(Math.abs(p.sel))}`,
                  kelas: p.naik ? "i-hijau" : "i-merah",
              }
            : {
                  label: "Dibanding Periode Lalu",
                  nilai: "-",
                  ket: "Belum ada data pembanding",
                  kelas: "i-abu",
              },
    ];
});

const grafikRingkas = computed(() => {
    const r = ringkas.value;
    const maks = Math.max(
        Math.abs(r.pend),
        Math.abs(r.servis),
        Math.abs(r.bersih),
        1,
    );
    const tinggi = (v) => (v === 0 ? 0 : Math.max(Math.abs(v) / maks, 0.04));
    return [
        {
            label: "Pendapatan",
            nilai: r.pend,
            tinggi: tinggi(r.pend),
            kelas: "c-pend",
            warna: "#2563eb",
        },
        {
            label: "Pengeluaran",
            nilai: r.servis,
            tinggi: tinggi(r.servis),
            kelas: "c-servis",
            warna: "#ea580c",
        },
        {
            label: r.bersih < 0 ? "Rugi" : "Keuntungan",
            nilai: r.bersih,
            tinggi: tinggi(r.bersih),
            kelas: r.bersih < 0 ? "c-bersih c-neg" : "c-bersih",
            warna: r.bersih < 0 ? "#dc2626" : "#16a34a",
        },
    ];
});

// Tiga tabel gaya Excel: Pendapatan, Pengeluaran, dan Keuntungan per sopir
const tabelRekap = computed(() => {
    const rows = rekapArmada.value;
    const r = ringkas.value;
    const buat = (judul, kunci, total, warna) => ({
        judul,
        total,
        warna,
        baris: rows.map((x) => ({
            plat: x.plat,
            nama: x.sopir || x.nama,
            nilai: x[kunci],
        })),
    });
    return [
        buat("Pendapatan", "pend", r.pend, "t-pend"),
        buat("Pengeluaran", "servis", r.servis, "t-servis"),
        buat("Keuntungan", "bersih", r.bersih, "t-untung"),
    ];
});

// Tabel per armada (urutan: keuntungan terbesar di atas, sama dengan grafik)
const tabelArmada = computed(() =>
    rekapArmada.value.map((r) => ({
        plat: r.plat,
        nama: r.nama,
        pend: r.pend,
        servis: r.servis,
        bersih: r.bersih,
        margin: r.pend > 0 ? (r.bersih / r.pend) * 100 : null,
        status: nilaiStatus(r.pend, r.servis),
    })),
);

// Armada paling untung dan paling rendah (hanya yang punya data)
const sorotArmada = computed(() => {
    const ada = rekapArmada.value.filter((r) => r.trip > 0 || r.servis > 0);
    if (!ada.length) return [];
    const atas = ada[0];
    const hasil = [
        {
            jenis: atas.bersih < 0 ? "Rugi terkecil" : "Paling untung",
            r: atas,
            kelas: atas.bersih < 0 ? "sorot-rugi" : "sorot-baik",
        },
    ];
    if (ada.length > 1) {
        const bawah = ada[ada.length - 1];
        hasil.push({
            jenis:
                bawah.bersih < 0 ? "Perlu perhatian (rugi)" : "Paling rendah",
            r: bawah,
            kelas: bawah.bersih < 0 ? "sorot-rugi" : "sorot-rendah",
        });
    }
    return hasil;
});

const grafikArmada = computed(() => {
    const rows = rekapArmada.value;
    const buat = (judul, kunci, warna) => {
        const maks = Math.max(...rows.map((r) => Math.abs(r[kunci])), 1);
        return {
            judul,
            warna,
            baris: rows.map((r) => {
                const lebar =
                    r[kunci] === 0
                        ? 0
                        : Math.max((Math.abs(r[kunci]) / maks) * 100, 2);
                return {
                    plat: r.plat,
                    nama: r.sopir || r.nama,
                    nilai: r[kunci],
                    lebar,
                    dalam: lebar >= 40,
                };
            }),
        };
    };
    return [
        buat("Keuntungan Global Armada", "bersih", "h-bersih"),
        buat("Pendapatan Global Armada", "pend", "h-pend"),
        buat("Pengeluaran Global Armada", "servis", "h-servis"),
    ];
});

// ===== Tanggal & nama file =====
// Berupa fungsi (bukan computed) agar tanggal cetak selalu mengikuti hari saat dicetak
const tanggalCetak = () => {
    const d = new Date();
    return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`;
};

// Nama file: "Rincian <armada> - <periode>", huruf pertama selalu besar
const namaFileRincian = (ekstensi = "") => {
    const dasar = `Rincian ${labelArmada.value} - ${labelPeriode.value}`
        .replace(/[\\/:*?"<>|]/g, "")
        .replace(/\s+/g, " ")
        .trim();
    return dasar.charAt(0).toUpperCase() + dasar.slice(1) + ekstensi;
};

// ===== Cetak =====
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
    const an = analisa.value;
    const w = wawasan.value;
    const grafik = grafikRingkas.value;
    const namaFile = namaFileRincian();

    const ikon = (d, c, s = 12) =>
        `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="${d}"/></svg>`;
    const kosong = (cols, t) =>
        `<tr><td colspan="${cols}" class="kosong">${esc(t)}</td></tr>`;

    const SC = {
        "st-untung": "#16a34a",
        "st-tipis": "#d97706",
        "st-rugi": "#dc2626",
        "st-nol": "#64748b",
    };
    const pill = (s) =>
        `<span class="pill" style="background:${SC[s.kelas] || "#64748b"}">${esc(s.teks)}</span>`;

    const tabel = (judul, head, body, foot, widths = []) => `
        <div class="tt-wrap">
            <div class="tt-title">${esc(judul)}</div>
            <table>
                ${widths.length ? `<colgroup>${widths.map((w) => `<col style="width:${w}%">`).join("")}</colgroup>` : ""}
                <thead><tr>${head.map((h) => `<th>${h}</th>`).join("")}</tr></thead>
                <tbody>${body}</tbody>
                ${foot}
            </table>
        </div>`;

    const kop = `
        <div class="kop">
            <div>
                <h1>CV AGENG REJEKI</h1>
                <p>Rincian Keseluruhan Perjalanan, Servis dan Pendapatan Armada</p>
            </div>
            <div class="kop-r">
                <div><b>Periode:</b> ${esc(labelPeriode.value)}</div>
                <div><b>Armada:</b> ${esc(labelArmada.value)}</div>
                <div><b>Tanggal Cetak:</b> ${esc(tanggalCetak())}</div>
            </div>
        </div>`;

    // ===== Enam kartu ringkasan =====
    const kartuDef = [
        {
            label: "Total Perjalanan",
            nilai: `${r.trip} Ritase`,
            sub: "",
            k: "k-trip",
            ic: IKON.trip,
            ic2: "#1e3a8a",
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
            label: "Uang Jalan",
            nilai: rp(r.uj),
            sub: "",
            k: "k-uj",
            ic: IKON.uj,
            ic2: "#ffffff",
        },
        {
            label: "Pendapatan Perjalanan",
            nilai: rp(r.pend),
            sub: "Ongkos dikurangi uang jalan",
            k: "k-pend",
            ic: IKON.pend,
            ic2: "#ffffff",
        },
        {
            label: "Biaya Servis",
            nilai: rp(r.servis),
            sub: `${r.jumlahServis} servis`,
            k: "k-servis",
            ic: IKON.servis,
            ic2: "#ffffff",
        },
        {
            label: "Pendapatan Bersih",
            nilai: rp(r.bersih),
            sub:
                r.bersih < 0
                    ? "Servis lebih besar dari pendapatan"
                    : "Setelah dikurangi servis",
            k: r.bersih < 0 ? "k-bersih k-neg" : "k-bersih",
            ic: IKON.bersih,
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

    // ===== Rekap per armada =====
    const rekapRows =
        rekapArmada.value
            .map(
                (x, i) => `
        <tr>
            <td class="c">${i + 1}</td>
            <td class="c"><b>${esc(x.nama)}</b><span class="plat">${esc(x.plat)}</span></td>
            <td class="c">${esc(x.sopir || "-")}</td>
            <td class="c">${x.trip}</td>
            <td class="r">${ang(x.tonase)} Kg</td>
            <td class="r">${rp(x.ongkos)}</td>
            <td class="r">${rp(x.uj)}</td>
            <td class="r">${rp(x.pend)}</td>
            <td class="r">${rp(x.servis)}</td>
            <td class="r">${rp(x.bersih)}</td>
        </tr>`,
            )
            .join("") ||
        kosong(
            10,
            siap.value ? "Belum ada armada terdaftar." : "Memuat data...",
        );
    const rekapFoot = rekapArmada.value.length
        ? `
        <tfoot><tr>
            <td colspan="3" class="r">Total ${esc(labelPeriode.value)}</td>
            <td class="c">${r.trip}</td>
            <td class="r">${ang(r.tonase)} Kg</td>
            <td class="r">${rp(r.ongkos)}</td>
            <td class="r">${rp(r.uj)}</td>
            <td class="r">${rp(r.pend)}</td>
            <td class="r">${rp(r.servis)}</td>
            <td class="r">${rp(r.bersih)}</td>
        </tr></tfoot>`
        : "";

    // ===== Semua perjalanan =====
    const tripRows =
        perjalananTampil.value
            .map(
                (x, i) => `
        <tr>
            <td class="c">${i + 1}</td>
            <td class="c">${esc(tanggalPendek(x.tanggal))}</td>
            <td class="c"><b>${esc(namaArmada(x.nopol))}</b><span class="plat">${esc(x.nopol)}</span></td>
            <td class="c">${esc(x.nama_sopir || "-")}</td>
            <td class="c">${esc(x.asal)} → ${esc(x.tujuan)}</td>
            <td class="c">${esc(x.muatan)}</td>
            <td class="r">${ang(x.tonase)} Kg</td>
            <td class="r">${rp(x.ongkos)}</td>
            <td class="r">${rp(x.uang_jalan)}</td>
            <td class="c">${esc(x.sumber_uang_jalan || "-")}</td>
            <td class="r">${rp(pendapatanTrip(x))}</td>
            <td class="c ket">${esc(x.keterangan || "-")}</td>
        </tr>`,
            )
            .join("") || kosong(12, "Tidak ada perjalanan pada periode ini.");
    const tripFoot = perjalananTampil.value.length
        ? `
        <tfoot><tr>
            <td colspan="6" class="r">Total ${esc(labelPeriode.value)}</td>
            <td class="r">${ang(r.tonase)} Kg</td>
            <td class="r">${rp(r.ongkos)}</td>
            <td class="r">${rp(r.uj)}</td>
            <td></td>
            <td class="r">${rp(r.pend)}</td>
            <td></td>
        </tr></tfoot>`
        : "";

    // ===== Semua servis =====
    const servisRows =
        servisTampil.value
            .map(
                (x, i) => `
        <tr>
            <td class="c">${i + 1}</td>
            <td class="c">${esc(tanggalPendek(x.tanggal))}</td>
            <td class="c"><b>${esc(namaArmada(x.nopol))}</b><span class="plat">${esc(x.nopol)}</span></td>
            <td class="c">${esc(sopirServis(x))}</td>
            <td class="c">${esc(x.kategori)}</td>
            <td class="c desc">${esc(x.deskripsi)}</td>
            <td class="r">${rp(x.harga_barang)}</td>
            <td class="r">${rp(x.tarif_jasa)}</td>
            <td class="r">${rp(totalServis(x))}</td>
            <td class="c ket">${esc(x.keterangan || "-")}</td>
        </tr>`,
            )
            .join("") || kosong(10, "Tidak ada servis pada periode ini.");
    const servisFoot = servisTampil.value.length
        ? `
        <tfoot><tr>
            <td colspan="6" class="r">Total ${esc(labelPeriode.value)}</td>
            <td class="r">${rp(r.barang)}</td>
            <td class="r">${rp(r.jasa)}</td>
            <td class="r">${rp(r.servis)}</td>
            <td></td>
        </tr></tfoot>`
        : "";

    // ===== Rekap Histori: bagian atas =====
    const warnaBersih = r.bersih < 0 ? "#dc2626" : "#16a34a";
    const labelBersih = r.bersih < 0 ? "Rugi" : "Keuntungan";
    const ketBersih =
        r.bersih < 0
            ? "Servis lebih besar dari pendapatan"
            : "Uang yang benar-benar didapat";

    const maks = Math.max(...grafik.map((b) => Math.abs(b.nilai)), 1);
    const WARNA_BATANG = ["#2563eb", "#ea580c", warnaBersih];
    const BASE = 200,
        TMAX = 150;
    const batang = grafik
        .map((b, i) => {
            const h =
                b.nilai === 0
                    ? 0
                    : Math.max((Math.abs(b.nilai) / maks) * TMAX, 2);
            const x = 45 + i * 105;
            return `
            <rect x="${x}" y="${BASE - h}" width="80" height="${h}" rx="3" fill="${WARNA_BATANG[i]}"/>
            <text x="${x + 40}" y="${BASE - h - 6}" text-anchor="middle" font-size="11" font-weight="800" fill="#0f172a">${rp(b.nilai)}</text>`;
        })
        .join("");

    const WARNA_TEKS = {
        "i-biru": "#1d4ed8",
        "i-hijau": "#15803d",
        "i-kuning": "#b45309",
        "i-merah": "#b91c1c",
        "i-abu": "#334155",
    };
    const WARNA_GAUGE = {
        "i-hijau": "#16a34a",
        "i-kuning": "#d97706",
        "i-merah": "#dc2626",
    };
    const kartuInfo = (x, extra = "") => `
        <div class="ic ${extra}">
            <small>${esc(x.label)}</small>
            <strong style="color:${WARNA_TEKS[x.kelas] || "#334155"}">${esc(x.nilai)}</strong>
            ${x.bar !== undefined ? `<div class="gauge"><span style="width:${x.bar}%;background:${WARNA_GAUGE[x.kelas] || "#16a34a"}"></span></div>` : ""}
            <em>${esc(x.ket)}</em>
        </div>`;

    const atas = `
        <section class="blok hal">
            <div class="banner">
                <div>
                    <h2>Rekap Histori Mobil Kantor</h2>
                    <p>${esc(labelArmada.value)} / ${esc(labelPeriode.value)}</p>
                </div>
                <div class="banner-kanan">
                    ${pill(an.status)}
                    ${an.ada ? `<span>Margin ${pct(an.margin)} · Servis ${pct(an.rasio)} dari pendapatan</span>` : ""}
                </div>
            </div>

            <div class="kpi-row">
                <div class="kpi" style="background:#1d4ed8">
                    <small>Pendapatan</small>
                    <strong>${rp(r.pend)}</strong>
                    <em>Ongkos mobil dikurangi uang jalan</em>
                </div>
                <span class="op">−</span>
                <div class="kpi" style="background:#ea580c">
                    <small>Pengeluaran</small>
                    <strong>${rp(r.servis)}</strong>
                    <em>Biaya servis (${r.jumlahServis} servis)</em>
                </div>
                <span class="op">=</span>
                <div class="kpi" style="background:${warnaBersih}">
                    <small>${labelBersih}</small>
                    <strong>${rp(r.bersih)}</strong>
                    <em>${ketBersih}</em>
                </div>
            </div>

            <div class="atas-grid">
                <div class="box chart">
                    <div class="bt">Perbandingan Total</div>
                    <svg viewBox="0 0 360 220" preserveAspectRatio="xMidYMid meet">
                        <line x1="20" y1="${BASE}" x2="340" y2="${BASE}" stroke="#94a3b8" stroke-width="1.5"/>
                        ${batang}
                    </svg>
                    <div class="legend">
                        <span><span class="dot" style="background:#2563eb"></span>Pendapatan</span>
                        <span><span class="dot" style="background:#ea580c"></span>Pengeluaran</span>
                        <span><span class="dot" style="background:${warnaBersih}"></span>${labelBersih}</span>
                    </div>
                </div>
                <div class="info-grid">
                    ${kartuInfo(w[0])}
                    ${kartuInfo(w[1])}
                    ${kartuInfo(w[2], "lebar")}
                </div>
            </div>
        </section>`;

    // ===== Rekap Histori: bagian bawah =====
    const sorotHtml = sorotArmada.value
        .map((x) => {
            const kls = x.kelas.includes("rugi")
                ? "chip-bad"
                : x.kelas.includes("rendah")
                  ? "chip-mid"
                  : "chip-good";
            return `<div class="chip ${kls}">${esc(x.jenis)}<b>${esc(x.r.nama)} · ${rp(x.r.bersih)}</b></div>`;
        })
        .join("");

    const armadaRows =
        tabelArmada.value
            .map(
                (x) => `
        <tr>
            <td class="l"><b>${esc(x.nama)}</b><small>${esc(x.plat)}</small></td>
            <td>${rp(x.pend)}</td>
            <td>${rp(x.servis)}</td>
            <td class="${x.bersih < 0 ? "neg" : ""}">${rp(x.bersih)}</td>
            <td>${x.margin === null ? "-" : pct(x.margin)}</td>
            <td class="ctr">${pill(x.status)}</td>
        </tr>`,
            )
            .join("") || kosong(6, "Belum ada armada terdaftar.");
    const armadaFoot = tabelArmada.value.length
        ? `
        <tfoot><tr>
            <td class="l">Total</td>
            <td>${rp(r.pend)}</td>
            <td>${rp(r.servis)}</td>
            <td class="${r.bersih < 0 ? "neg" : ""}">${rp(r.bersih)}</td>
            <td>${an.ada && r.pend > 0 ? pct(an.margin) : "-"}</td>
            <td class="ctr">${pill(an.status)}</td>
        </tr></tfoot>`
        : "";

    const sopirBlok = (t) => `
        <div class="sp">
            <div class="sp-t">${esc(t.judul)}</div>
            <table>
                <thead><tr><th class="l">Sopir</th><th class="rn">Nominal</th></tr></thead>
                <tbody>
                    ${t.baris.map((x) => `<tr><td class="l">${esc(x.nama)}</td><td class="rn ${x.nilai < 0 ? "neg" : ""}">${rp(x.nilai)}</td></tr>`).join("") || kosong(2, "Belum ada data.")}
                </tbody>
                <tfoot><tr><td class="l">Total ${esc(t.judul)}</td><td class="rn ${t.total < 0 ? "neg" : ""}">${rp(t.total)}</td></tr></tfoot>
            </table>
        </div>`;
    const sopir = tabelRekap.value;
    const WARNA_GRUP = {
        "h-bersih": "#16a34a",
        "h-pend": "#2563eb",
        "h-servis": "#ea580c",
    };
    const barisBar = (b, warna) => `
        <div class="brow">
            <span class="bn">${esc(b.nama)}</span>
            <div class="btrack">
                ${b.lebar > 0 ? `<div class="bfill" style="width:${b.lebar}%;background:${b.nilai < 0 ? "#dc2626" : warna}">${b.dalam ? `<span>${rp(b.nilai)}</span>` : ""}</div>` : ""}
                ${b.dalam ? "" : `<span class="bv">${rp(b.nilai)}</span>`}
            </div>
        </div>`;
    const barBox = grafikArmada.value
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
                                <th class="l">Armada</th><th>Pendapatan</th><th>Pengeluaran</th>
                                <th>Keuntungan</th><th>Margin</th><th class="ctr">Status</th>
                            </tr></thead>
                            <tbody>${armadaRows}</tbody>
                            ${armadaFoot}
                        </table>
                    </div>
                </div>
                <div class="kanan">${barBox}</div>
            </div>

            <div class="legend-bar">
                <span><span class="dot" style="background:#2563eb"></span>Pendapatan</span>
                <span><span class="dot" style="background:#ea580c"></span>Pengeluaran (servis)</span>
                <span><span class="dot" style="background:#16a34a"></span>Untung</span>
                <span><span class="dot" style="background:#dc2626"></span>Rugi</span>
                <span class="catatan-teks">Untung tipis = biaya servis sudah lebih dari 25% pendapatan.</span>
            </div>

            <div class="sp-wrap">
                <div class="sp-judul">Rincian Pendapatan, Pengeluaran, dan Keuntungan per Sopir</div>
                <div class="sp-grid">
                    <div class="sp-kiri">
                        ${sopirBlok(sopir[0])}
                        ${sopirBlok(sopir[1])}
                    </div>
                    <div class="conn"></div>
                    <div class="sp-kanan">
                        ${sopirBlok(sopir[2])}
                    </div>
                </div>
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
        .kc-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 6px; margin-bottom: 10px; }
        .kc { border-radius: 8px; padding: 7px 9px; color: #fff; min-height: 62px; }
        .kc-head { display: flex; align-items: center; gap: 6px; font-size: 7pt; font-weight: 700; }
        .kc-ico { width: 20px; height: 20px; border-radius: 5px; background: rgba(255,255,255,.25);
            display: inline-flex; align-items: center; justify-content: center; flex: none; }
        .kc-val { font-size: 11pt; font-weight: 800; margin-top: 6px; white-space: nowrap; }
        .kc-sub { font-size: 6.5pt; margin-top: 2px; opacity: .95; }
        .k-trip { background: #dbeafe; color: #0f172a; border-left: 4px solid #2563eb; }
        .k-trip .kc-ico { background: #bfdbfe; }
        .k-tonase { background: #1d4ed8; }
        .k-uj { background: #dc2626; }
        .k-pend { background: #15803d; }
        .k-servis { background: #d97706; }
        .k-bersih { background: #1e3a8a; }
        .k-neg { background: #9f1239; }

        /* =====================================================================
           TABEL: setiap sel menggambar garisnya sendiri (garis 1px solid #000
           seragam di semua sisi, sudut membulat dipasang di sel pojok).
           SEMUA isi tabel rata tengah (horizontal & vertikal).
           ===================================================================== */
        table { width: 100%; max-width: 100%; border-collapse: separate; border-spacing: 0; }
        th, td { border: 0; border-right: 1px solid #000; border-bottom: 1px solid #000;
            text-align: center; vertical-align: middle; }
        tr > :first-child { border-left: 1px solid #000; }
        thead tr:first-child > * { border-top: 1px solid #000; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        thead { display: table-header-group; }

        /* Tabel halaman 1-3 (judul biru di atas tabel) */
        .tt-wrap { margin-bottom: 12px; }
        .tt-title { background: linear-gradient(90deg, #2563eb, #3b82f6); color: #fff; font-weight: 800;
            font-size: 9pt; padding: 5px 9px; border: 1px solid #000; border-radius: 8px 8px 0 0; }
        .tt-wrap thead tr:first-child > * { border-top: 0; }
        .tt-wrap th { background: #1d4ed8; color: #fff; font-weight: 700; font-size: 6.8pt; padding: 4px 3px; text-align: center; }
        .tt-wrap td { font-size: 6.8pt; padding: 3px 4px; vertical-align: middle; text-align: center; background: #fff; }
        .tt-wrap tbody tr:nth-child(even) td { background: #f5f9ff; }
        .tt-wrap tfoot td { background: #1d4ed8; color: #fff; font-weight: 800; text-align: center; }
        .tt-wrap tfoot tr:last-child > :first-child,
        .tt-wrap tbody:last-child tr:last-child > :first-child { border-bottom-left-radius: 8px; }
        .tt-wrap tfoot tr:last-child > :last-child,
        .tt-wrap tbody:last-child tr:last-child > :last-child { border-bottom-right-radius: 8px; }

        .r { text-align: center; font-weight: 700; }
        .tt-wrap table { table-layout: fixed; }
        .tt-wrap td { overflow-wrap: anywhere; word-break: break-word; }
        /* Angka & baris total TIDAK PERNAH dipecah ke baris baru (kolom angka sudah dilebarkan lewat colgroup) */
        .tt-wrap .r,
        .tt-wrap tfoot td { white-space: nowrap; overflow-wrap: normal; word-break: normal; }
        .tt-wrap tfoot td { padding: 4px 3px; }
        /* Keterangan: kolom sempit, font kecil, teks panjang dibungkus ke bawah (rata tengah) */
        .tt-wrap td.ket { font-size: 5.2pt; line-height: 1.15; font-weight: 500; text-align: center;
            padding: 2px 2px; white-space: normal; overflow-wrap: anywhere; word-break: break-word; hyphens: auto; }
        .tt-wrap td.desc { text-align: center; line-height: 1.25; }
        .c { text-align: center; }
        .plat { display: block; white-space: nowrap; font-size: 6pt; color: #334155; font-weight: 600; text-align: center; }
        .kosong { text-align: center; color: #475569; padding: 8px; }

        /* Pill status */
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

        .atas-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.6fr); gap: 8px; align-items: stretch; }
        .box { background: #fff; border: 1px solid #d6e4f7; border-radius: 10px; padding: 8px 10px; }
        .chart { display: flex; flex-direction: column; justify-content: center; }
        .chart svg { display: block; width: 100%; height: auto; max-height: 175px; margin: 0 auto; }
        .bt { text-align: center; font-weight: 800; font-size: 9.5pt; margin-bottom: 2px; }
        .legend { display: flex; justify-content: center; gap: 14px; font-size: 7.5pt; font-weight: 600; margin-top: 4px; }
        .dot { display: inline-block; width: 8px; height: 8px; border-radius: 2px; margin-right: 4px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; gap: 8px; }
        .ic { background: #fff; border: 1px solid #d6e4f7; border-radius: 10px; padding: 9px 12px; }
        .ic.lebar { grid-column: 1 / -1; }
        .ic small { display: block; font-weight: 800; font-size: 8.5pt; }
        .ic strong { display: block; font-size: 15pt; font-weight: 800; margin: 3px 0; }
        .ic em { font-style: normal; font-size: 7.5pt; color: #334155; line-height: 1.35; }
        .gauge { height: 7px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: 4px 0; }
        .gauge > span { display: block; height: 100%; }

        /* ===== Rekap Histori: halaman bawah (dirapatkan) ===== */
        .bawah { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 10px; align-items: start; }
        .kiri, .kanan { display: flex; flex-direction: column; gap: 6px; min-width: 0; }

        /* Chip sorotan: diperkecil */
        .chips { display: flex; gap: 6px; }
        .chip { flex: 1; border-radius: 7px; padding: 3px 8px; font-size: 6.5pt; font-weight: 700; border: 1px solid; line-height: 1.25; }
        .chip b { display: block; font-size: 7.5pt; font-weight: 800; margin-top: 1px; }
        .chip-good { background: #dcfce7; border-color: #86efac; color: #166534; }
        .chip-mid { background: #fef3c7; border-color: #fcd34d; color: #92400e; }
        .chip-bad { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

        /* Tabel armada (semua rata tengah) */
        .rk-tbl th { background: linear-gradient(180deg, #e6efff, #cfe0ff); color: #1e3a8a; font-size: 7pt; font-weight: 800;
            padding: 4px 6px; text-align: center; }
        .rk-tbl td { font-size: 7pt; padding: 4px 6px; font-weight: 700; text-align: center; white-space: nowrap;
            background: #fff; color: #0f172a; }
        .rk-tbl th.l, .rk-tbl td.l { text-align: center; }
        .rk-tbl th.ctr, .rk-tbl td.ctr { text-align: center; }
        .rk-tbl tbody tr:nth-child(even) td { background: #f6f9fd; }
        .rk-tbl td small { display: block; margin-left: 0; font-size: 6pt; font-weight: 600; color: #64748b; text-align: center; }
        .rk-tbl tfoot td { background: #eaf2ff; color: #0f172a; font-weight: 800; }
        .rk-tbl thead tr:first-child > :first-child { border-top-left-radius: 10px; }
        .rk-tbl thead tr:first-child > :last-child { border-top-right-radius: 10px; }
        .rk-tbl tfoot tr:last-child > :first-child,
        .rk-tbl tbody:last-child tr:last-child > :first-child { border-bottom-left-radius: 10px; }
        .rk-tbl tfoot tr:last-child > :last-child,
        .rk-tbl tbody:last-child tr:last-child > :last-child { border-bottom-right-radius: 10px; }
        .neg { color: #b91c1c !important; }

        /* Grafik batang mendatar: diperkecil agar hemat tinggi */
        .bar-box { background: #f1f5fa; border: 1px solid #d6e4f7; border-radius: 8px; padding: 5px 8px; break-inside: avoid; }
        .bar-t { text-align: center; font-weight: 800; font-size: 8pt; color: #1e3a8a; margin-bottom: 4px; }
        .brow { display: flex; align-items: center; gap: 6px; margin-bottom: 3px; }
        .bn { width: 50px; flex: none; text-align: right; font-size: 6pt; font-weight: 700; text-transform: uppercase; color: #475569; }
        .btrack { flex: 1; min-width: 0; display: flex; align-items: center; gap: 5px; padding: 0;
            border-left: 2px solid #94a3b8;
            background-image: repeating-linear-gradient(90deg, transparent 0, transparent calc(20% - 1px), #dbe4f0 calc(20% - 1px), #dbe4f0 20%); }
        .bfill { flex: none; height: 11px; border-radius: 0 3px 3px 0; display: flex; align-items: center; justify-content: flex-end;
            padding-right: 4px; color: #fff; font-size: 6pt; font-weight: 800; }
        .bfill span { white-space: nowrap; }
        .bv { font-size: 6pt; font-weight: 800; white-space: nowrap; color: #0f172a; }

        /* Legenda: dibuat kecil dan rapat */
        .legend-bar { margin-top: 6px; background: #fff; border: 1px solid #cbd5e1; border-radius: 999px; padding: 2px 10px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap; font-size: 6.3pt; font-weight: 600; line-height: 1.3;
            break-inside: avoid; page-break-inside: avoid; }
        .legend-bar .dot { width: 7px; height: 7px; margin-right: 3px; }
        .catatan-teks { color: #334155; }

        /* ===== Rincian per sopir: satu blok utuh, lebar penuh ===== */
        .sp-wrap { margin-top: 10px; background: #fff; border: 1px solid #d6e4f7; border-radius: 10px; padding: 10px 14px;
            break-inside: avoid; page-break-inside: avoid; }
        .sp-judul { text-align: center; font-weight: 800; font-size: 9pt; color: #1e3a8a; margin-bottom: 8px; }
        .sp-grid { display: grid; grid-template-columns: minmax(0, 1fr) 34px minmax(0, 1fr); align-items: center; }
        .sp-kiri { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
        .sp-kanan { min-width: 0; margin-left: 16px; }
        .conn { align-self: stretch; margin: 22px 0; border: 2.5px solid #1e293b; border-left: none; position: relative; }
        .conn::after { content: ''; position: absolute; left: 100%; top: 50%; width: 16px; margin-top: -1.25px; border-top: 2.5px solid #1e293b; }
        .sp { break-inside: avoid; page-break-inside: avoid; }
        .sp-t { text-align: center; font-weight: 800; font-size: 8.5pt; padding: 4px 6px; color: #12395c;
            background: linear-gradient(180deg, #c3dcef, #9ec5e2); border: 1px solid #000; border-radius: 3px 3px 0 0; }
        .sp thead tr:first-child > * { border-top: 0; }
        .sp th { background: #f5f8fc; color: #0f172a; font-size: 7.5pt; font-weight: 800; padding: 3px 8px; text-align: center; }
        .sp td { font-size: 7.5pt; padding: 3px 8px; font-weight: 600; background: #fff; text-align: center; }
        .sp th.l, .sp td.l { text-align: center; }
        .sp .rn { text-align: center; white-space: nowrap; font-weight: 800; }
        .sp tbody tr:nth-child(even) td { background: #f8fafd; }
        .sp tfoot td { background: #eaf2fb; color: #0f172a; font-weight: 800; }
        .sp tfoot tr:last-child > :first-child { border-bottom-left-radius: 3px; }
        .sp tfoot tr:last-child > :last-child { border-bottom-right-radius: 3px; }
    `;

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
        ${tabel(
            "Rekap Per Armada · " + labelPeriode.value,
            [
                "No",
                "Armada",
                "Sopir Tetap",
                "Ritase",
                "Tonase",
                "Ongkos Mobil",
                "Uang Jalan",
                "Pendapatan",
                "Servis",
                "Pendapatan Bersih",
            ],
            rekapRows,
            rekapFoot,
            [3, 9, 7.5, 6, 12, 13.5, 13, 13, 11, 12],
        )}
    </div>
    <div class="hal">
        ${kop}
        ${tabel(
            "Semua Perjalanan · " + labelPeriode.value,
            [
                "No",
                "Tanggal",
                "Armada",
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
            tripRows,
            tripFoot,
            [2.5, 6, 7.5, 6, 14.5, 5.5, 10, 12, 12, 6.5, 12, 5.5],
        )}
    </div>
    <div class="hal">
        ${kop}
        ${tabel(
            "Semua Servis · " + labelPeriode.value,
            [
                "No",
                "Tanggal",
                "Armada",
                "Sopir",
                "Kategori",
                "Deskripsi & Perbaikan",
                "Harga Barang",
                "Tarif Jasa",
                "Total Biaya",
                "Keterangan",
            ],
            servisRows,
            servisFoot,
            [3, 7, 8, 6, 8, 26, 12.5, 11, 12.5, 6],
        )}
    </div>
    ${atas}
    ${bawah}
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

// ===== Export Excel (.xls) =====
const exportExcel = () => {
    const h = (v) =>
        (v ?? "")
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
    const r = ringkas.value;
    const KOL = 12;

    const F_RP =
        'mso-number-format:"\\0022Rp \\0022\\#\\,\\#\\#0;\\-\\0022Rp \\0022\\#\\,\\#\\#0";';
    const F_KG = 'mso-number-format:"\\#\\,\\#\\#0\\ \\0022Kg\\0022";';
    const F_INT = 'mso-number-format:"0";';
    const F_TXT = 'mso-number-format:"\\@";';

    const BIRU = "color:#1d4ed8;font-weight:bold;";
    const MERAH = "color:#dc2626;font-weight:bold;";
    const HIJAU = "color:#16a34a;font-weight:bold;";
    const JASA = "color:#b45309;font-weight:bold;";
    const ABU = "color:#64748b;";
    const ZEBRA = "background:#f5f9ff;";
    const BERSIH = (v) => (v < 0 ? MERAH : HIJAU);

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
                "RINCIAN KESELURUHAN ARMADA - CV AGENG REJEKI",
                "background:#1e3a8a;color:#ffffff;font-weight:bold;font-size:16pt;text-align:left;",
                KOL,
            ),
        ],
        30,
    );
    tr(
        [
            td(
                "Rincian Keseluruhan Perjalanan, Servis dan Pendapatan Armada",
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
        td(h(labelPeriode.value), "text-align:left;font-weight:bold;", 10),
    ]);
    tr([
        td(
            "Armada",
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            2,
        ),
        td(h(labelArmada.value), "text-align:left;font-weight:bold;", 10),
    ]);
    tr([
        td(
            "Tanggal Cetak",
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            2,
        ),
        td(h(tanggalCetak()), F_TXT + "text-align:left;font-weight:bold;", 10),
    ]);
    jeda();

    // ----- Kartu ringkasan -----
    const WARNA_KARTU = {
        "kt-trip": ["#dbeafe", "#0f172a"],
        "kt-tonase": ["#1d4ed8", "#ffffff"],
        "kt-uj": ["#dc2626", "#ffffff"],
        "kt-pend": ["#15803d", "#ffffff"],
        "kt-servis": ["#d97706", "#ffffff"],
        "kt-bersih": ["#1e3a8a", "#ffffff"],
        "kt-bersih negatif": ["#9f1239", "#ffffff"],
    };
    const kartuWarna = (k) => WARNA_KARTU[k.kelas] || ["#dbeafe", "#0f172a"];
    tr(
        kartu.value.map((k) =>
            td(
                h(k.label),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-weight:bold;",
                2,
            ),
        ),
        20,
    );
    tr(
        kartu.value.map((k) =>
            td(
                h(k.nilai),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-weight:bold;font-size:14pt;",
                2,
            ),
        ),
        26,
    );
    tr(
        kartu.value.map((k) =>
            td(
                h(k.catatan || " "),
                "background:" +
                    kartuWarna(k)[0] +
                    ";color:" +
                    kartuWarna(k)[1] +
                    ";font-size:9pt;white-space:normal;",
                2,
            ),
        ),
        20,
    );
    jeda();

    // ----- 1. Rekap per armada -----
    judulTabel("Rekap Per Armada · " + labelPeriode.value);
    kepala([
        ["No"],
        ["Plat Nomor"],
        ["Armada"],
        ["Sopir Tetap"],
        ["Ritase"],
        ["Tonase"],
        ["Ongkos Mobil", "#1d4ed8"],
        ["Uang Jalan", "#dc2626"],
        ["Pendapatan", "#16a34a"],
        ["Servis", "#b45309"],
        ["Pendapatan Bersih", "#16a34a", 2],
    ]);
    if (rekapArmada.value.length === 0)
        barisKosong("Belum ada armada terdaftar.");
    rekapArmada.value.forEach((a, i) => {
        const z = i % 2 ? ZEBRA : "";
        tr([
            td(i + 1, z + ABU),
            td(h(a.plat), z + F_TXT + "font-weight:bold;color:#1e3a8a;"),
            td(h(a.nama), z + "font-weight:bold;"),
            td(h(a.sopir || "-"), z),
            td(a.trip, z + F_INT),
            td(num(a.tonase), z + F_KG + BIRU),
            td(num(a.ongkos), z + F_RP + BIRU),
            td(num(a.uj), z + F_RP + MERAH),
            td(num(a.pend), z + F_RP + HIJAU),
            td(num(a.servis), z + F_RP + JASA),
            td(num(a.bersih), z + F_RP + BERSIH(a.bersih), 2),
        ]);
    });
    if (rekapArmada.value.length) {
        tr([
            totalSel("Total " + h(labelPeriode.value), "text-align:right;", 4),
            totalSel(r.trip, F_INT),
            totalSel(num(r.tonase), F_KG),
            totalSel(num(r.ongkos), F_RP + "color:#1d4ed8;"),
            totalSel(num(r.uj), F_RP + "color:#dc2626;"),
            totalSel(num(r.pend), F_RP + "color:#15803d;"),
            totalSel(num(r.servis), F_RP + "color:#b45309;"),
            totalSel(
                num(r.bersih),
                F_RP + (r.bersih < 0 ? "color:#dc2626;" : "color:#15803d;"),
                2,
            ),
        ]);
    }
    jeda();

    // ----- 2. Semua perjalanan -----
    judulTabel("Semua Perjalanan · " + labelPeriode.value);
    kepala([
        ["No"],
        ["Tanggal"],
        ["Armada"],
        ["Sopir"],
        ["Rute"],
        ["Muatan"],
        ["Tonase"],
        ["Ongkos Mobil", "#1d4ed8"],
        ["Uang Jalan", "#dc2626"],
        ["Sumber Uang Jalan"],
        ["Pendapatan", "#16a34a"],
        ["Keterangan"],
    ]);
    if (perjalananTampil.value.length === 0)
        barisKosong("Tidak ada perjalanan pada periode ini.");
    perjalananTampil.value.forEach((i, idx) => {
        const z = idx % 2 ? ZEBRA : "";
        tr([
            td(idx + 1, z + ABU),
            td(h(tanggalPendek(i.tanggal)), z + F_TXT + BIRU),
            td(
                h(namaArmada(i.nopol)) + " · " + h(i.nopol),
                z + "font-weight:bold;",
            ),
            td(h(i.nama_sopir || "-"), z + "font-weight:bold;"),
            td(h(i.asal) + " → " + h(i.tujuan), z + "font-weight:bold;"),
            td(h(i.muatan), z + "color:#0f766e;"),
            td(num(i.tonase), z + F_KG + BIRU),
            td(num(i.ongkos), z + F_RP + BIRU),
            td(num(i.uang_jalan), z + F_RP + MERAH),
            td(h(i.sumber_uang_jalan), z + "color:#3730a3;font-weight:bold;"),
            td(pendapatanTrip(i), z + F_RP + HIJAU),
            td(h(i.keterangan || "-"), z + "white-space:normal;"),
        ]);
    });
    if (perjalananTampil.value.length) {
        tr([
            totalSel("Total " + h(labelPeriode.value), "text-align:right;", 6),
            totalSel(num(r.tonase), F_KG),
            totalSel(num(r.ongkos), F_RP + "color:#1d4ed8;"),
            totalSel(num(r.uj), F_RP + "color:#dc2626;"),
            totalSel(""),
            totalSel(num(r.pend), F_RP + "color:#15803d;"),
            totalSel(""),
        ]);
    }
    jeda();

    // ----- 3. Semua servis -----
    judulTabel("Semua Servis · " + labelPeriode.value);
    kepala([
        ["No"],
        ["Tanggal"],
        ["Armada"],
        ["Sopir"],
        ["Kategori"],
        ["Deskripsi & Perbaikan"],
        ["Harga Barang", "#1d4ed8"],
        ["Tarif Jasa", "#b45309"],
        ["Total Biaya", "#dc2626"],
        ["Keterangan", "", 3],
    ]);
    if (servisTampil.value.length === 0)
        barisKosong("Tidak ada servis pada periode ini.");
    servisTampil.value.forEach((s, idx) => {
        const z = idx % 2 ? ZEBRA : "";
        tr([
            td(idx + 1, z + ABU),
            td(h(tanggalPendek(s.tanggal)), z + F_TXT + BIRU),
            td(
                h(namaArmada(s.nopol)) + " · " + h(s.nopol),
                z + "font-weight:bold;",
            ),
            td(h(sopirServis(s)), z + "font-weight:bold;"),
            td(h(s.kategori), z + "color:#0f766e;"),
            td(h(s.deskripsi), z + "white-space:normal;"),
            td(num(s.harga_barang), z + F_RP + BIRU),
            td(num(s.tarif_jasa), z + F_RP + JASA),
            td(totalServis(s), z + F_RP + MERAH),
            td(h(s.keterangan || "-"), z + "white-space:normal;", 3),
        ]);
    });
    if (servisTampil.value.length) {
        tr([
            totalSel("Total " + h(labelPeriode.value), "text-align:right;", 6),
            totalSel(num(r.barang), F_RP + "color:#1d4ed8;"),
            totalSel(num(r.jasa), F_RP + "color:#b45309;"),
            totalSel(num(r.servis), F_RP + "color:#dc2626;"),
            totalSel("", "", 3),
        ]);
    }
    jeda();

    // ----- 4. Rekap Histori -----
    const a = analisa.value;
    judulTabel(
        "Rekap Histori Mobil Kantor · " +
            labelArmada.value +
            " / " +
            labelPeriode.value,
    );
    const labelRk = (teks) =>
        td(
            h(teks),
            "background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;",
            3,
        );
    tr([labelRk("Pendapatan"), td(num(r.pend), F_RP + BIRU, 3)]);
    tr([
        labelRk("Pengeluaran (biaya servis)"),
        td(num(r.servis), F_RP + "color:#c2410c;font-weight:bold;", 3),
    ]);
    tr([
        labelRk(r.bersih < 0 ? "Rugi" : "Keuntungan"),
        td(num(r.bersih), F_RP + BERSIH(r.bersih), 3),
    ]);
    tr([
        labelRk("Margin Keuntungan"),
        td(a.ada ? h(pct(a.margin)) : "-", "font-weight:bold;", 3),
    ]);
    tr([
        labelRk("Beban Servis"),
        td(a.ada ? h(pct(a.rasio)) : "-", "font-weight:bold;", 3),
    ]);
    tr([
        labelRk("Status"),
        td(
            h(a.status.teks),
            "font-weight:bold;color:#ffffff;background:" +
                ({
                    "st-untung": "#16a34a",
                    "st-tipis": "#d97706",
                    "st-rugi": "#dc2626",
                }[a.status.kelas] || "#64748b") +
                ";",
            3,
        ),
    ]);
    jeda();

    tr(
        [
            td(
                "Cara membaca: Pendapatan = ongkos mobil dikurangi uang jalan. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.",
                "background:#eff6ff;color:#1e3a8a;text-align:left;font-size:9pt;white-space:normal;",
                KOL,
            ),
        ],
        24,
    );

    const lebar = [45, 110, 200, 160, 210, 160, 140, 140, 140, 170, 140, 210];
    const colgroup =
        "<colgroup>" +
        lebar.map((w) => "<col width=" + w + ">").join("") +
        "</colgroup>";

    const html =
        '\ufeff<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">' +
        '<head><meta charset="utf-8">' +
        "<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Rincian</x:Name><x:WorksheetOptions><x:Print><x:ValidPrinterInfo/></x:Print></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->" +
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
    link.download = namaFileRincian(".xls");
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
    window.addEventListener("dataUpdated", muatDebounced);
    window.addEventListener("armadaUpdated", muatDebounced);
    window.addEventListener("armada-updated", muatDebounced);
    document.addEventListener("visibilitychange", saatTabAktif);
    timer = setInterval(() => {
        if (document.visibilityState === "visible") muatData();
    }, 30000);
});
onUnmounted(() => {
    clearTimeout(debounceMuat);
    clearInterval(timer);
    window.removeEventListener("dataUpdated", muatDebounced);
    window.removeEventListener("armadaUpdated", muatDebounced);
    window.removeEventListener("armada-updated", muatDebounced);
    document.removeEventListener("visibilitychange", saatTabAktif);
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
    flex-wrap: wrap;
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
.header-actions .btn-excel {
    border: none;
    color: #fff;
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        filter 0.2s ease;
}
.header-actions .btn-refresh:hover:not(:disabled),
.header-actions .btn-excel:hover:not(:disabled) {
    transform: translateY(-3px);
    filter: saturate(1.1) brightness(1.04);
}
.header-actions .btn-refresh:active,
.header-actions .btn-excel:active {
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

/* Cetak = ungu (memakai btn-primary) */
.header-actions .btn-primary {
    background: linear-gradient(135deg, #6d28d9 0%, #a78bfa 100%);
    box-shadow: 0 8px 16px -8px rgba(109, 40, 217, 0.7);
}
.header-actions .btn-primary:hover {
    background: linear-gradient(135deg, #5b21b6 0%, #8b5cf6 100%);
    box-shadow: 0 14px 22px -10px rgba(109, 40, 217, 0.8);
}

/* Nonaktif: tetap berwarna tapi jelas tidak bisa diklik */
.header-actions .btn-refresh:disabled,
.header-actions .btn-excel:disabled {
    opacity: 0.5;
    filter: grayscale(0.4);
    box-shadow: none;
}

/* Filter */
.filter-card {
    background: #fff;
    border: 1px solid var(--line);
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
    color: #334155;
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
.filter-field select.select-armada {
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
    border: 1px solid var(--line);
    background: #fff;
    color: #475569;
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
    border-color: #93c5fd;
    background: var(--brand-soft);
}
.month-chip.empty {
    color: #94a3b8;
}
.month-chip.active {
    background: var(--brand);
    border-color: var(--brand);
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

/* Ringkasan */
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
    gap: 6px;
    min-width: 0;
}
.stat-label {
    color: var(--muted);
    font-size: 0.8rem;
    font-weight: 600;
}
.stat-value {
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}
.stat-sub {
    font-size: 0.75rem;
    color: var(--muted);
    font-weight: 600;
}

/* Kartu tabel */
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
    letter-spacing: 0.01em;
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
    background: #f8fafc;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: #bfdbfe;
    border-radius: 8px;
}
.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #93c5fd;
}

.history-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}
.table-rekap {
    min-width: 1200px;
}
.table-trip {
    min-width: 1700px;
}
.table-servis {
    min-width: 1500px;
}
.history-table thead th {
    background: var(--brand-soft);
    color: var(--brand-deep);
    font-size: 0.78rem;
    font-weight: 700;
    padding: 13px 20px;
    border-bottom: 1px solid var(--brand-line);
    white-space: nowrap;
}
.history-table td {
    padding: 14px 20px;
    border-bottom: 1px solid #eef2f9;
    font-size: 0.88rem;
    vertical-align: middle;
    white-space: nowrap;
    background: #fff;
}
.history-table tbody tr:hover td {
    background: #f6f9ff;
}
.history-table tbody tr:last-child td {
    border-bottom: none;
}
.history-table tfoot td {
    padding: 14px 20px;
    background: var(--brand-soft);
    border-top: 2px solid var(--brand-line);
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--brand-deep);
    white-space: nowrap;
}
.tfoot-label {
    text-align: right;
}
.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
}
.cell-desc {
    white-space: normal !important;
    min-width: 260px;
    max-width: 360px;
    line-height: 1.45;
}
.arrow {
    color: var(--brand);
    margin: 0 4px;
}

.font-bold {
    font-weight: 700;
    color: var(--ink);
}
.text-gray {
    color: #94a3b8;
    font-weight: 600;
}
.link-blue {
    color: #1d4ed8;
    font-weight: 600;
}
.badge-nopol {
    border: 1px solid var(--brand-line);
    padding: 3px 9px;
    border-radius: 6px;
    background: #dbeafe;
    color: #1e3a8a;
    font-size: 0.8rem;
    font-weight: 700;
    white-space: nowrap;
}
.gap-left {
    margin-left: 8px;
}
.chip {
    background: #ccfbf1;
    color: #0f766e;
    border: 1px solid #99f6e4;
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
    line-height: 1.5;
}

/* Responsif */
@media (max-width: 700px) {
    .page-container {
        padding: 18px 14px 32px;
    }
    .info-status {
        float: none;
        display: block;
        margin: 6px 0 0;
    }
    .filter-field,
    .filter-field select,
    .filter-field select.select-armada {
        width: 100%;
        box-sizing: border-box;
    }
}

/* ===== TAMPILAN BERWARNA ===== */
.text-blue {
    color: #1d4ed8 !important;
    font-weight: 800;
}
.text-orange {
    color: #dc2626 !important;
    font-weight: 800;
}
.text-jasa {
    color: #b45309 !important;
    font-weight: 800;
}
.text-red {
    color: #dc2626 !important;
    font-weight: 800;
}
.text-green {
    color: #16a34a !important;
    font-weight: 800;
}
.history-table tfoot td.text-green {
    color: #15803d !important;
}
.history-table tbody td.text-gray {
    color: #64748b;
}
.history-table tbody td.col-sumber {
    color: #3730a3;
    font-weight: 700;
}
.badge-nopol {
    background: #dbeafe;
    border-color: #93c5fd;
    color: #1e3a8a;
}

/* Kartu ringkasan: ikon + latar warna */
.card-head {
    display: flex;
    align-items: center;
    gap: 10px;
}
.card-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card-ico svg {
    width: 18px;
    height: 18px;
}

.stat-card.kt-trip {
    background: #eef4ff;
    border-color: #93c5fd;
    border-left-color: var(--brand);
}
.stat-card.kt-trip .card-ico {
    background: #dbeafe;
    color: var(--brand-dark);
}

.stat-card.kt-tonase {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}
.stat-card.kt-uj {
    background: #dc2626;
    border-color: #dc2626;
    border-left-color: #b91c1c;
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}
.stat-card.kt-pend {
    background: #15803d;
    border-color: #15803d;
    border-left-color: #166534;
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}
.stat-card.kt-servis {
    background: #d97706;
    border-color: #d97706;
    border-left-color: #b45309;
    box-shadow: 0 8px 24px -12px rgba(217, 119, 6, 0.6);
}
.stat-card.kt-bersih {
    background: var(--brand-deep);
    border-color: var(--brand-deep);
    border-left-color: #0f1f55;
    box-shadow: 0 8px 24px -12px rgba(30, 58, 138, 0.7);
}
.stat-card.kt-bersih.negatif {
    background: #9f1239;
    border-color: #9f1239;
    border-left-color: #881337;
    box-shadow: 0 8px 24px -12px rgba(159, 18, 57, 0.7);
}

.stat-card.kt-tonase .stat-label,
.stat-card.kt-uj .stat-label,
.stat-card.kt-pend .stat-label,
.stat-card.kt-servis .stat-label,
.stat-card.kt-bersih .stat-label,
.stat-card.kt-tonase .stat-sub,
.stat-card.kt-uj .stat-sub,
.stat-card.kt-pend .stat-sub,
.stat-card.kt-servis .stat-sub,
.stat-card.kt-bersih .stat-sub {
    color: rgba(255, 255, 255, 0.88);
}
.stat-card.kt-tonase .stat-value,
.stat-card.kt-uj .stat-value,
.stat-card.kt-pend .stat-value,
.stat-card.kt-servis .stat-value,
.stat-card.kt-bersih .stat-value {
    color: #fff !important;
}
.stat-card.kt-tonase .card-ico,
.stat-card.kt-uj .card-ico,
.stat-card.kt-pend .card-ico,
.stat-card.kt-servis .card-ico,
.stat-card.kt-bersih .card-ico {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}

/* Kartu utama dan filter */
.main-card {
    background: linear-gradient(180deg, #ffffff 0%, #f5f9ff 100%);
    border: 1.5px solid #bfdbfe;
}
.filter-card {
    background: #eaf2ff;
    border: 1.5px solid #93c5fd;
}
.filter-field label {
    color: #1e40af;
}
.month-chip {
    background: #fff;
    border-color: #bfdbfe;
    color: #1e40af;
}
.month-chip:hover {
    background: #dbeafe;
    border-color: #60a5fa;
}
.month-chip.active {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border-color: #1d4ed8;
    color: #fff;
}
.month-chip.empty {
    color: #94a3b8;
    background: #f8fafc;
}
.month-chip.empty .chip-count {
    background: #e2e8f0;
    color: #64748b;
}
.month-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.25);
    color: #fff;
}

/* Pembungkus dan judul tabel */
.table-wrapper {
    border: 1.5px solid #60a5fa;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 10px -4px rgba(37, 99, 235, 0.25);
}
.table-title {
    background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6);
    color: #fff;
}

/* Judul kolom */
.history-table thead th {
    background: #dbeafe;
    color: #1e3a8a;
    border-bottom: 2px solid #60a5fa;
    border-right: 1px solid #bfdbfe;
}
.history-table thead th:last-child {
    border-right: none;
}
.table-rekap thead th:nth-child(6),
.table-trip thead th:nth-child(8),
.table-servis thead th:nth-child(7) {
    color: #1d4ed8;
}
.table-rekap thead th:nth-child(7),
.table-trip thead th:nth-child(9),
.table-servis thead th:nth-child(9) {
    color: #dc2626;
}
.table-rekap thead th:nth-child(8),
.table-rekap thead th:nth-child(10),
.table-trip thead th:nth-child(11) {
    color: #16a34a;
}
.table-rekap thead th:nth-child(9),
.table-servis thead th:nth-child(8) {
    color: #b45309;
}

/* Garis pembatas sel */
.history-table th,
.history-table td {
    border-right: 1px solid #d6e4f7;
    border-bottom: 1px solid #d6e4f7;
}
.history-table th:last-child,
.history-table td:last-child {
    border-right: none;
}
.history-table tbody tr:last-child td {
    border-bottom: 1px solid #d6e4f7;
}

/* Isi tabel: zebra biru muda */
.history-table tbody td {
    background: transparent !important;
}
.history-table tbody tr {
    background: #ffffff !important;
}
.history-table tbody tr:nth-child(even) {
    background: #f5f9ff !important;
}
.history-table tbody tr:hover {
    background: #e8f1ff !important;
}

/* Baris total */
.history-table tfoot td {
    background: #dbeafe !important;
    border-top: 2px solid #60a5fa;
    color: #1e3a8a;
}

/* Catatan bawah */
.footer-note {
    background: #e0edff;
    border: 1.5px solid #93c5fd;
}

/* Semua kolom rata tengah */
.history-table th,
.history-table td,
.history-table thead th.num {
    text-align: center !important;
}
.tfoot-label {
    text-align: right !important;
}
.cell-desc {
    text-align: center !important;
}

/* ===== GRADASI (layar) ===== */
.stat-card.kt-trip {
    background: linear-gradient(135deg, #eef4ff, #cfe0ff);
}
.stat-card.kt-tonase {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
}
.stat-card.kt-uj {
    background: linear-gradient(135deg, #b91c1c, #ef4444);
}
.stat-card.kt-pend {
    background: linear-gradient(135deg, #166534, #22a559);
}
.stat-card.kt-servis {
    background: linear-gradient(135deg, #b45309, #f59e0b);
}
.stat-card.kt-bersih {
    background: linear-gradient(135deg, #0f1f55, #1d4ed8);
}
.stat-card.kt-bersih.negatif {
    background: linear-gradient(135deg, #881337, #e11d48);
}

.filter-card {
    background: linear-gradient(135deg, #eaf2ff, #d3e4ff);
}
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
}
.btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
}
.history-table thead th {
    background: linear-gradient(180deg, #eaf2ff, #cfe0ff);
}
.history-table tfoot td {
    background: linear-gradient(180deg, #e3eeff, #c3d9fb) !important;
}
.footer-note {
    background: linear-gradient(135deg, #eef5ff, #d6e6ff);
}

/* =====================================================================
   EFEK LAYAR (hanya layar)
   ===================================================================== */
@media screen {
    .page-container {
        --pop-ease: cubic-bezier(0.34, 1.56, 0.64, 1);
        --pop-dur: 0.28s;
        background-color: #f1f6ff;
        background-image:
            radial-gradient(
                900px 420px at 0% 0%,
                rgba(59, 130, 246, 0.16),
                transparent 60%
            ),
            radial-gradient(
                800px 380px at 100% 0%,
                rgba(59, 130, 246, 0.12),
                transparent 60%
            ),
            linear-gradient(180deg, #f1f6ff 0%, #eaf1ff 55%, #f6f8ff 100%);
        background-attachment: local;
    }

    .header-text h1 {
        background-image: linear-gradient(
            90deg,
            #1e3a8a 0%,
            #2563eb 55%,
            #3b82f6 100%
        );
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    .btn-primary,
    .btn-secondary,
    .month-chip {
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow 0.2s ease,
            background 0.2s ease,
            border-color 0.2s ease;
    }
    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.7);
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 16px 26px -10px rgba(37, 99, 235, 0.85);
    }
    .btn-secondary {
        background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
    }
    .btn-secondary:hover:not(:disabled) {
        background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 10px 18px -10px rgba(15, 23, 42, 0.35);
    }
    .btn-primary:active,
    .btn-secondary:active:not(:disabled) {
        transform: translateY(0) scale(0.97);
        transition-duration: 0.08s;
    }

    .filter-card {
        background: linear-gradient(135deg, #e6f0ff 0%, #d3e4ff 100%);
        border-color: #93c5fd;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow var(--pop-dur) ease,
            border-color 0.2s ease;
    }
    .filter-card:hover {
        transform: translateY(-3px);
        box-shadow:
            0 16px 26px -16px rgba(37, 99, 235, 0.55),
            inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }
    .filter-field label {
        color: #1e40af;
    }
    .filter-field select {
        transition:
            transform var(--pop-dur) var(--pop-ease),
            border-color 0.2s ease,
            box-shadow 0.2s ease;
    }
    .filter-field select:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.5);
    }

    .month-chip {
        background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%);
    }
    .month-chip:hover {
        background: linear-gradient(180deg, #eaf2ff 0%, #dbeafe 100%);
        transform: translateY(-3px) scale(1.07);
        box-shadow: 0 10px 16px -8px rgba(37, 99, 235, 0.55);
        position: relative;
        z-index: 2;
    }
    .month-chip.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
        box-shadow: 0 6px 14px -6px rgba(37, 99, 235, 0.7);
    }
    .month-chip.active:hover {
        box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.85);
    }
    .month-chip.empty {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    }
    .month-chip:active {
        transform: scale(0.96);
        transition-duration: 0.08s;
    }
    .chip-count {
        background: linear-gradient(135deg, #dbeafe, #e0e7ff);
    }
    .month-chip.active .chip-count {
        background: rgba(255, 255, 255, 0.28);
    }

    .stats-grid .stat-card {
        position: relative;
        overflow: hidden;
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow var(--pop-dur) ease,
            filter var(--pop-dur) ease;
        will-change: transform;
        cursor: default;
    }
    .stats-grid .stat-card::after {
        content: "";
        position: absolute;
        right: -34px;
        top: -34px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: radial-gradient(
            circle,
            rgba(255, 255, 255, 0.35) 0%,
            rgba(255, 255, 255, 0) 70%
        );
        pointer-events: none;
        transition: transform 0.4s ease;
    }
    .stats-grid .stat-card:hover {
        transform: translateY(-8px) scale(1.035);
        filter: saturate(1.08) brightness(1.03);
        z-index: 5;
    }
    .stats-grid .stat-card:hover::after {
        transform: scale(1.5);
    }
    .stats-grid .stat-card.kt-trip:hover {
        box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.65);
    }
    .stats-grid .stat-card.kt-tonase:hover {
        box-shadow: 0 24px 40px -14px rgba(29, 78, 216, 0.85);
    }
    .stats-grid .stat-card.kt-uj:hover {
        box-shadow: 0 24px 40px -14px rgba(220, 38, 38, 0.85);
    }
    .stats-grid .stat-card.kt-pend:hover {
        box-shadow: 0 24px 40px -14px rgba(21, 128, 61, 0.85);
    }
    .stats-grid .stat-card.kt-servis:hover {
        box-shadow: 0 24px 40px -14px rgba(217, 119, 6, 0.85);
    }
    .stats-grid .stat-card.kt-bersih:hover {
        box-shadow: 0 24px 40px -14px rgba(30, 58, 138, 0.85);
    }
    .stats-grid .stat-card.kt-bersih.negatif:hover {
        box-shadow: 0 24px 40px -14px rgba(159, 18, 57, 0.85);
    }

    .stats-grid .card-head {
        gap: 12px;
    }
    .stats-grid .card-ico {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        box-shadow: 0 4px 10px -3px rgba(15, 23, 42, 0.4);
        transition: transform var(--pop-dur) var(--pop-ease);
    }
    .stats-grid .card-ico svg {
        width: 24px;
        height: 24px;
        stroke-width: 2.3;
    }
    .stats-grid .stat-card:hover .card-ico {
        transform: scale(1.14) rotate(-6deg);
    }
    .stats-grid .stat-card .stat-label {
        font-size: 0.84rem;
    }
    .stats-grid .stat-card .stat-value {
        font-size: 1.35rem;
    }
    .stats-grid .stat-card.kt-trip .card-ico {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
    }

    .main-card {
        position: relative;
        background: linear-gradient(
            180deg,
            #ffffff 0%,
            #f3f8ff 60%,
            #eef4ff 100%
        );
        border-color: #bfdbfe;
        box-shadow:
            0 2px 4px rgba(15, 23, 42, 0.04),
            0 22px 50px -26px rgba(37, 99, 235, 0.45);
        padding-top: 27px;
        transition: box-shadow 0.3s ease;
    }
    .main-card::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 5px;
        background: linear-gradient(
            90deg,
            #2563eb 0%,
            #3b82f6 50%,
            #38bdf8 100%
        );
    }
    .main-card:hover {
        box-shadow:
            0 2px 4px rgba(15, 23, 42, 0.05),
            0 30px 60px -28px rgba(37, 99, 235, 0.55);
    }

    .table-wrapper {
        border-color: #3b82f6;
        box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55);
        transition:
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }
    .table-wrapper:hover {
        box-shadow: 0 22px 44px -22px rgba(37, 99, 235, 0.7);
    }
    .table-title {
        background: linear-gradient(
            90deg,
            #1d4ed8 0%,
            #2563eb 60%,
            #3b82f6 100%
        );
        letter-spacing: 0.01em;
    }

    .history-table thead th {
        background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
        border-bottom: 2px solid #3b82f6;
    }
    .history-table tfoot td {
        background: linear-gradient(
            180deg,
            #dbe7ff 0%,
            #c3d9fb 100%
        ) !important;
        border-top: 2px solid #3b82f6;
    }

    .history-table tbody tr {
        position: relative;
        background: linear-gradient(90deg, #ffffff 0%, #fafcff 100%) !important;
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow var(--pop-dur) ease,
            background 0.2s ease;
    }
    .history-table tbody tr:nth-child(even) {
        background: linear-gradient(90deg, #f3f8ff 0%, #eaf2ff 100%) !important;
    }
    .history-table tbody tr:hover {
        background: linear-gradient(90deg, #e4efff 0%, #dbeafe 100%) !important;
        transform: translateY(-3px) scale(1.006);
        box-shadow: 0 12px 22px -10px rgba(37, 99, 235, 0.55);
        z-index: 3;
    }

    .badge-nopol {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-color: #93c5fd;
        box-shadow: 0 2px 6px -3px rgba(37, 99, 235, 0.5);
    }
    .chip {
        background: linear-gradient(135deg, #ccfbf1 0%, #a7f3d0 100%);
        border-color: #6ee7b7;
        color: #065f46;
    }
    .badge-nopol,
    .chip {
        display: inline-block;
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow 0.2s ease;
    }
    .history-table tbody tr:hover .badge-nopol,
    .history-table tbody tr:hover .chip {
        transform: scale(1.1);
        box-shadow: 0 6px 12px -6px rgba(37, 99, 235, 0.6);
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #e8f0ff;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #60a5fa, #818cf8);
        border-radius: 8px;
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, #3b82f6, #3b82f6);
    }

    .footer-note {
        background: linear-gradient(90deg, #e0edff 0%, #d6e6ff 100%);
        border-color: #93c5fd;
        transition:
            transform var(--pop-dur) var(--pop-ease),
            box-shadow var(--pop-dur) ease;
    }
    .footer-note:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.5);
    }
    .footer-note .ico {
        width: 30px;
        height: 30px;
        padding: 6px;
        box-sizing: border-box;
        border-radius: 9px;
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: #fff;
        box-shadow: 0 4px 10px -3px rgba(37, 99, 235, 0.6);
        transition: transform 0.3s ease;
    }
    .footer-note:hover .ico {
        transform: scale(1.1) rotate(-6deg);
    }
}

/* Kartu ringkasan: gradasi seperti Dashboard (layar) */
@media screen {
    .stats-grid .stat-card {
        border: none;
        border-radius: 16px;
        padding: 20px;
        gap: 8px;
    }
    .stats-grid .stat-card::after {
        display: none;
    }
    .stats-grid .stat-card:hover {
        filter: none;
    }

    .stats-grid .stat-card.kt-trip {
        background: linear-gradient(135deg, #6d28d9, #a78bfa);
        box-shadow:
            0 10px 15px -3px rgba(168, 85, 247, 0.3),
            0 4px 6px -4px rgba(168, 85, 247, 0.3);
    }
    .stats-grid .stat-card.kt-tonase {
        background: linear-gradient(135deg, #0369a1, #38bdf8);
        box-shadow:
            0 10px 15px -3px rgba(14, 165, 233, 0.3),
            0 4px 6px -4px rgba(14, 165, 233, 0.3);
    }
    .stats-grid .stat-card.kt-uj {
        background: linear-gradient(135deg, #b91c1c, #f87171);
        box-shadow:
            0 10px 15px -3px rgba(239, 68, 68, 0.3),
            0 4px 6px -4px rgba(239, 68, 68, 0.3);
    }
    .stats-grid .stat-card.kt-pend {
        background: linear-gradient(135deg, #15803d, #4ade80);
        box-shadow:
            0 10px 15px -3px rgba(34, 197, 94, 0.3),
            0 4px 6px -4px rgba(34, 197, 94, 0.3);
    }
    .stats-grid .stat-card.kt-servis {
        background: linear-gradient(135deg, #b45309, #fbbf24);
        box-shadow:
            0 10px 15px -3px rgba(245, 158, 11, 0.3),
            0 4px 6px -4px rgba(245, 158, 11, 0.3);
    }
    .stats-grid .stat-card.kt-bersih {
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        box-shadow:
            0 10px 15px -3px rgba(59, 130, 246, 0.3),
            0 4px 6px -4px rgba(59, 130, 246, 0.3);
    }
    .stats-grid .stat-card.kt-bersih.negatif {
        background: linear-gradient(135deg, #9f1239, #fb7185);
        box-shadow:
            0 10px 15px -3px rgba(244, 63, 94, 0.3),
            0 4px 6px -4px rgba(244, 63, 94, 0.3);
    }

    .stats-grid .stat-card.kt-trip:hover {
        box-shadow: 0 22px 36px -14px rgba(124, 58, 237, 0.65);
    }
    .stats-grid .stat-card.kt-tonase:hover {
        box-shadow: 0 22px 36px -14px rgba(3, 105, 161, 0.7);
    }
    .stats-grid .stat-card.kt-uj:hover {
        box-shadow: 0 22px 36px -14px rgba(220, 38, 38, 0.7);
    }
    .stats-grid .stat-card.kt-pend:hover {
        box-shadow: 0 22px 36px -14px rgba(21, 128, 61, 0.7);
    }
    .stats-grid .stat-card.kt-servis:hover {
        box-shadow: 0 22px 36px -14px rgba(217, 119, 6, 0.7);
    }
    .stats-grid .stat-card.kt-bersih:hover {
        box-shadow: 0 22px 36px -14px rgba(30, 58, 138, 0.75);
    }
    .stats-grid .stat-card.kt-bersih.negatif:hover {
        box-shadow: 0 22px 36px -14px rgba(159, 18, 57, 0.75);
    }

    .stats-grid .stat-card .stat-label,
    .stats-grid .stat-card .stat-sub {
        color: rgba(255, 255, 255, 0.9);
    }
    .stats-grid .stat-card .stat-value {
        color: #fff !important;
    }
    .stats-grid .stat-card .card-ico,
    .stats-grid .stat-card.kt-trip .card-ico {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        box-shadow: none;
    }
}

/* Baris total (layar) */
@media screen {
    .history-table tfoot td {
        background: #eef4ff !important;
        border-top: 2px solid #bfdbfe !important;
        border-color: #d6e4f7;
        color: #1e3a8a;
    }
}

/* Kartu perjalanan (layar) */
@media screen {
    .page-container .stats-grid .stat-card.kt-trip {
        background: #dbeafe;
        background-image: none;
        border: 1px solid #93c5fd;
        border-left: 4px solid #2563eb;
        box-shadow:
            0 10px 15px -3px rgba(37, 99, 235, 0.2),
            0 4px 6px -4px rgba(37, 99, 235, 0.2);
    }
    .page-container .stats-grid .stat-card.kt-trip:hover {
        box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.55);
    }
    .page-container .stats-grid .stat-card.kt-trip .stat-label,
    .page-container .stats-grid .stat-card.kt-trip .stat-sub {
        color: #475569;
    }
    .page-container .stats-grid .stat-card.kt-trip .stat-value {
        color: #0f172a !important;
    }
    .page-container .stats-grid .stat-card.kt-trip .card-ico {
        background: #dbeafe;
        color: #1d4ed8;
        box-shadow: none;
    }
}

/* ===== REKAP HISTORI ===== */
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
.st-untung {
    background: #16a34a;
}
.st-tipis {
    background: #d97706;
}
.st-rugi {
    background: #dc2626;
}
.st-nol {
    background: #64748b;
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
.k-rugi {
    background: linear-gradient(135deg, #991b1b, #ef4444);
}

/* B. Batang tegak + info */
.rk-dua {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr);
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
.c-bersih.c-neg {
    background: #dc2626;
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
.rk-gauge > span {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: #16a34a;
    transition: width 0.4s ease;
}
.i-kuning .rk-gauge > span {
    background: #d97706;
}
.i-merah .rk-gauge > span {
    background: #dc2626;
}

/* C. Tabel + grafik mendatar */
.rk-kiri {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
}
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
.sorot-rendah {
    background: #fef3c7;
    border-color: #fcd34d;
    color: #92400e;
}
.sorot-rugi {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #991b1b;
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
    min-width: 520px;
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
.rk-tbl tfoot td {
    font-weight: 800;
    background: #eaf2ff;
    border-top: 2px solid #3b82f6;
    border-bottom: none;
}
.rk-nama {
    font-weight: 700;
}
.rk-nama small {
    display: block;
    font-size: 0.68rem;
    font-weight: 600;
    color: #64748b;
}
.t-pend {
    color: #1d4ed8 !important;
    font-weight: 700;
}
.t-servis {
    color: #c2410c !important;
    font-weight: 700;
}
.t-untung {
    color: #15803d !important;
    font-weight: 800;
}
.t-rugi {
    color: #b91c1c !important;
    font-weight: 800;
}
.rk-badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 800;
    color: #fff;
}
.rk-kosong {
    text-align: center !important;
    color: var(--muted);
    padding: 14px 8px !important;
}

.hbar-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 7px;
}
.hbar-name {
    width: 84px;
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
.hbar-fill.h-servis {
    background: #ea580c;
}
.hbar-fill.h-bersih {
    background: #16a34a;
}
.hbar-fill.neg {
    background: #dc2626;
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

/* A2. Tiga tabel gaya Excel */
.rk-tiga {
    background: #fff;
    border: 1px solid #d6e4f7;
    border-radius: 12px;
    padding: 14px 16px;
}
.rk-tiga-judul {
    text-align: center;
    font-weight: 800;
    font-size: 0.95rem;
    color: #1e3a8a;
    margin-bottom: 12px;
}
.rk-flow {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 40px minmax(0, 1fr);
    align-items: center;
    max-width: 960px;
    margin: 0 auto;
}
.rk-tabelkolom {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}
.rk-untung {
    min-width: 0;
    margin-left: 18px;
}
.rk-join {
    align-self: stretch;
    margin: 28px 0;
    border: 3px solid #1e293b;
    border-left: none;
    position: relative;
}
.rk-join::after {
    content: "";
    position: absolute;
    left: 100%;
    top: 50%;
    width: 18px;
    margin-top: -1.5px;
    border-top: 3px solid #1e293b;
}
.rk-tbl2 {
    background: #fff;
    border: 1.5px solid #334155;
    border-radius: 3px;
    overflow: hidden;
}
.rk-tbl2-judul {
    text-align: center;
    font-weight: 800;
    font-size: 0.95rem;
    padding: 6px 8px;
    color: #12395c;
    background: linear-gradient(180deg, #c3dcef, #9ec5e2);
    border-bottom: 1px solid #334155;
}
.rk-tbl2 table {
    width: 100%;
    border-collapse: collapse;
}
.rk-tbl2 th {
    font-size: 0.84rem;
    font-weight: 800;
    padding: 5px 10px;
    text-align: left;
    color: #0f172a;
    background: #f5f8fc;
    border-bottom: 1px solid #334155;
}
.rk-tbl2 td {
    font-size: 0.88rem;
    padding: 5px 10px;
    border-bottom: 1px solid #cbd5e1;
    color: #0f172a;
    font-weight: 600;
}
.rk-tbl2 th + th,
.rk-tbl2 td + td {
    border-left: 1px solid #cbd5e1;
}
.rk-tbl2 tbody tr:nth-child(even) td {
    background: #f8fafd;
}
.rk-tbl2 tfoot td {
    font-weight: 800;
    background: #eaf2fb;
    border-top: 2px solid #334155;
    border-bottom: none;
}
.rk-tbl2 .rk-nom {
    text-align: right;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}
.rk-tbl2 td.rk-nom {
    font-weight: 800;
}
@media (max-width: 700px) {
    .rk-flow {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
    }
    .rk-join {
        display: none;
    }
    .rk-untung {
        margin-left: 0;
    }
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

@media (max-width: 1100px) {
    .rk-dua,
    .rk-dua.rk-bawah {
        grid-template-columns: minmax(0, 1fr);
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
@media (max-width: 600px) {
    .rk-wawasan {
        grid-template-columns: minmax(0, 1fr);
    }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .btn-primary,
    .btn-secondary,
    .month-chip,
    .filter-card,
    .filter-field select,
    .stats-grid .stat-card,
    .stats-grid .stat-card::after,
    .stats-grid .card-ico,
    .history-table tbody tr,
    .badge-nopol,
    .chip,
    .footer-note,
    .footer-note .ico,
    .hbar-fill,
    .rk-gauge > span {
        transition: none !important;
        transform: none !important;
    }
}
</style>
