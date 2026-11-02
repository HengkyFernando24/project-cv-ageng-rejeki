<template>
    <div class="page-container">
        <!-- Kop khusus cetak (tidak tampil di layar) -->
        <div class="print-kop">
            <div>
                <h2>CV AGENG REJEKI</h2>
                <p>Rincian Keseluruhan Perjalanan, Servis dan Pendapatan Armada</p>
            </div>
            <div class="print-kop-right">
                <p><strong>Periode:</strong> {{ labelPeriode }}</p>
                <p><strong>Armada:</strong> {{ labelArmada }}</p>
                <p>Tanggal Cetak: {{ tanggalCetak }}</p>
            </div>
        </div>

        <!-- Header halaman -->
        <header class="page-header no-print">
            <div class="header-text">
                <h1>Rincian Keseluruhan Armada</h1>
                <p>Semua perjalanan dan servis yang diinput di tiap armada otomatis masuk ke sini.</p>
            </div>
            <div class="header-actions">
                <button class="btn-secondary" @click="muatData()" :disabled="memuat">
                    <svg class="ico" :class="{ spin: memuat }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 4v5h-5"/></svg>
                    Segarkan
                </button>
                <button class="btn-secondary" @click="exportExcel" :disabled="perjalananTampil.length === 0 && servisTampil.length === 0">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 21h14"/></svg>
                    Export Excel
                </button>
                <button class="btn-primary" @click="cetak">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="2"/><path d="M7 14h10v7H7z"/></svg>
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
                        <option v-for="t in tahunTersedia" :key="t" :value="t">{{ t }}</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="f-armada">Armada</label>
                    <select id="f-armada" v-model="armadaDipilih" class="select-armada">
                        <option value="semua">Semua Armada</option>
                        <option v-for="a in daftarArmada" :key="a.plat_nomor" :value="norm(a.plat_nomor)">{{ a.nama_armada }} · {{ a.plat_nomor }}</option>
                    </select>
                </div>
                <div class="month-chips" role="group" aria-label="Pilih bulan">
                    <button type="button" class="month-chip" :class="{ active: filterBulan === 0 }" @click="filterBulan = 0">
                        Semua <span class="chip-count">{{ jumlahPerBulan[0] }}</span>
                    </button>
                    <button
                        v-for="(nama, i) in BULAN_SINGKAT"
                        :key="i"
                        type="button"
                        class="month-chip"
                        :class="{ active: filterBulan === i + 1, empty: jumlahPerBulan[i + 1] === 0 }"
                        :title="NAMA_BULAN[i] + ' ' + filterTahun"
                        @click="filterBulan = i + 1"
                    >
                        {{ nama }}
                        <span v-if="jumlahPerBulan[i + 1]" class="chip-count">{{ jumlahPerBulan[i + 1] }}</span>
                    </button>
                </div>
            </div>
            <p class="filter-info">
                Menampilkan <strong>{{ perjalananTampil.length }}</strong> perjalanan dan <strong>{{ servisTampil.length }}</strong> servis
                pada <strong>{{ labelPeriode }}</strong> untuk <strong>{{ labelArmada }}</strong>, diurutkan dari tanggal terlama ke terbaru.
                <span class="info-status">
                    <template v-if="galat">{{ galat }}</template>
                    <template v-else-if="terakhirDimuat">Diperbarui {{ terakhirDimuat }}</template>
                    <template v-else>Memuat data...</template>
                </span>
            </p>
        </section>

        <!-- Ringkasan -->
        <section class="stats-grid">
            <div v-for="k in kartu" :key="k.label" class="stat-card" :class="k.kelas">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path :d="k.ikon"/></svg>
                    </span>
                    <span class="stat-label">{{ k.label }}</span>
                </div>
                <strong class="stat-value" :class="k.warna">{{ k.nilai }}</strong>
                <span v-if="k.catatan" class="stat-sub">{{ k.catatan }}</span>
            </div>
        </section>

        <div class="main-card">
            <!-- 1. Rekap per armada -->
            <div class="table-wrapper">
                <div class="table-title">Rekap Per Armada · {{ labelPeriode }}</div>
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
                                    <span class="badge-nopol gap-left">{{ r.plat }}</span>
                                </td>
                                <td>{{ r.sopir || '-' }}</td>
                                <td class="num">{{ r.trip }}</td>
                                <td class="num"><span class="link-blue">{{ angka(r.tonase) }} Kg</span></td>
                                <td class="font-bold text-blue num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uj) }}</td>
                                <td class="font-bold text-green num">{{ rupiah(r.pend) }}</td>
                                <td class="font-bold text-jasa num">{{ rupiah(r.servis) }}</td>
                                <td class="font-bold num" :class="r.bersih < 0 ? 'text-red' : 'text-green'">{{ rupiah(r.bersih) }}</td>
                            </tr>
                            <tr v-if="rekapArmada.length === 0">
                                <td colspan="10" class="empty-state">{{ siap ? 'Belum ada armada terdaftar.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="rekapArmada.length">
                            <tr>
                                <td colspan="3" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num">{{ ringkas.trip }}</td>
                                <td class="num">{{ angka(ringkas.tonase) }} Kg</td>
                                <td class="num text-blue">{{ rupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.uj) }}</td>
                                <td class="num text-green">{{ rupiah(ringkas.pend) }}</td>
                                <td class="num text-jasa">{{ rupiah(ringkas.servis) }}</td>
                                <td class="num" :class="ringkas.bersih < 0 ? 'text-red' : 'text-green'">{{ rupiah(ringkas.bersih) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 2. Semua perjalanan -->
            <div class="table-wrapper tw-trip">
                <div class="table-title">Semua Perjalanan · {{ labelPeriode }}</div>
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
                                <td><span class="link-blue">{{ tanggalPendek(r.tanggal) }}</span></td>
                                <td>
                                    <span class="font-bold">{{ namaArmada(r.nopol) }}</span>
                                    <span class="badge-nopol gap-left">{{ r.nopol }}</span>
                                </td>
                                <td class="font-bold">{{ r.nama_sopir || '-' }}</td>
                                <td class="font-bold">{{ r.asal }} <span class="arrow">→</span> {{ r.tujuan }}</td>
                                <td><span class="chip">{{ r.muatan }}</span></td>
                                <td class="num"><span class="link-blue">{{ angka(r.tonase) }} Kg</span></td>
                                <td class="font-bold text-blue num">{{ rupiah(r.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ rupiah(r.uang_jalan) }}</td>
                                <td class="col-sumber">{{ r.sumber_uang_jalan }}</td>
                                <td class="font-bold text-green num">{{ rupiah(r.pendapatan) }}</td>
                                <td>{{ r.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="perjalananTampil.length === 0">
                                <td colspan="12" class="empty-state">{{ siap ? 'Tidak ada perjalanan pada periode ini.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="perjalananTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num">{{ angka(ringkas.tonase) }} Kg</td>
                                <td class="num text-blue">{{ rupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ rupiah(ringkas.uj) }}</td>
                                <td></td>
                                <td class="num text-green">{{ rupiah(ringkas.pend) }}</td>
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
                                <th>Deskripsi / Perbaikan</th>
                                <th class="num">Harga Barang</th>
                                <th class="num">Tarif Jasa</th>
                                <th class="num">Total Biaya</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(r, i) in servisTampil" :key="r.id">
                                <td class="text-gray">{{ i + 1 }}</td>
                                <td><span class="link-blue">{{ tanggalPendek(r.tanggal) }}</span></td>
                                <td>
                                    <span class="font-bold">{{ namaArmada(r.nopol) }}</span>
                                    <span class="badge-nopol gap-left">{{ r.nopol }}</span>
                                </td>
                                <td class="font-bold">{{ sopirServis(r) }}</td>
                                <td><span class="chip">{{ r.kategori }}</span></td>
                                <td class="cell-desc">{{ r.deskripsi }}</td>
                                <td class="font-bold text-blue num">{{ rupiah(r.harga_barang) }}</td>
                                <td class="font-bold text-jasa num">{{ rupiah(r.tarif_jasa) }}</td>
                                <td class="font-bold text-red num">{{ rupiah(totalServis(r)) }}</td>
                                <td>{{ r.keterangan || '-' }}</td>
                            </tr>
                            <tr v-if="servisTampil.length === 0">
                                <td colspan="10" class="empty-state">{{ siap ? 'Tidak ada servis pada periode ini.' : 'Memuat data...' }}</td>
                            </tr>
                        </tbody>
                        <tfoot v-if="servisTampil.length">
                            <tr>
                                <td colspan="6" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num text-blue">{{ rupiah(ringkas.barang) }}</td>
                                <td class="num text-jasa">{{ rupiah(ringkas.jasa) }}</td>
                                <td class="num text-red">{{ rupiah(ringkas.servis) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Catatan cara membaca (hanya tampil saat dicetak) -->
            <p class="print-note">
                Cara membaca: Pendapatan = ongkos mobil dikurangi uang jalan. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.
            </p>

            <div class="footer-note no-print">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/></svg>
                <span>Data digabung dari History Mobil dan Rekap Servis semua armada berdasarkan plat nomor. Halaman ini memuat ulang otomatis saat ada input baru, saat tab dibuka kembali, dan tiap 30 detik. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.</span>
            </div>

            <!-- 0. Rekap Histori: ringkasan, analisa, tabel, dan grafik -->
            <div class="rk-panel">
                <div class="rk-banner">
                    <div class="rk-banner-kiri">
                        <h3>Rekap Histori Mobil Kantor</h3>
                        <p>{{ labelArmada }} / {{ labelPeriode }}</p>
                    </div>
                    <div class="rk-banner-kanan">
                        <span class="rk-status" :class="analisa.status.kelas">{{ analisa.status.teks }}</span>
                        <p v-if="analisa.ada">Margin {{ pct(analisa.margin) }} · Servis {{ pct(analisa.rasio) }} dari pendapatan</p>
                    </div>
                </div>

                <!-- BAGIAN ATAS (cetak: halaman 1) -->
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
                            <small>Biaya servis ({{ ringkas.jumlahServis }} servis)</small>
                        </div>
                        <span class="rk-op">=</span>
                        <div class="rk-kpi" :class="ringkas.bersih < 0 ? 'k-rugi' : 'k-untung'">
                            <span class="rk-kpi-label">{{ ringkas.bersih < 0 ? 'Rugi' : 'Keuntungan' }}</span>
                            <strong>{{ rupiah(ringkas.bersih) }}</strong>
                            <small>{{ ringkas.bersih < 0 ? 'Servis lebih besar dari pendapatan' : 'Uang yang benar-benar didapat' }}</small>
                        </div>
                    </div>

                    <!-- B. Batang tegak + 4 info analisa -->
                    <div class="rk-row rk-dua">
                        <div class="chart-box chart-vertikal">
                            <div class="chart-title chart-title-v">Perbandingan Total</div>
                            <svg class="vsvg vsvg-layar" viewBox="0 0 420 190" role="img" aria-label="Perbandingan pendapatan, pengeluaran, dan keuntungan">
                                <line x1="10" y1="170" x2="410" y2="170" stroke="#94a3b8" stroke-width="2" />
                                <g v-for="(b, i) in grafikRingkas" :key="'l' + b.label">
                                    <rect :x="25 + i * 130" :y="170 - b.tinggi * 130" width="90" :height="b.tinggi * 130" :fill="b.warna" rx="4" />
                                    <text :x="70 + i * 130" :y="170 - b.tinggi * 130 - 7" text-anchor="middle" font-size="14" font-weight="800" fill="#0f172a">{{ rupiah(b.nilai) }}</text>
                                </g>
                            </svg>
                            <svg class="vsvg vsvg-cetak" viewBox="0 0 420 110" role="img" aria-hidden="true">
                                <line x1="10" y1="94" x2="410" y2="94" stroke="#475569" stroke-width="2" />
                                <g v-for="(b, i) in grafikRingkas" :key="'c' + b.label">
                                    <rect :x="25 + i * 130" :y="94 - b.tinggi * 64" width="90" :height="b.tinggi * 64" :fill="b.warna" />
                                    <text :x="70 + i * 130" :y="94 - b.tinggi * 64 - 4" text-anchor="middle" font-size="13" font-weight="800" fill="#0f172a">{{ rupiah(b.nilai) }}</text>
                                </g>
                            </svg>
                            <div class="vbar-legend">
                                <span v-for="b in grafikRingkas" :key="b.label" class="legend-item">
                                    <i class="legend-dot" :class="b.kelas"></i>{{ b.label }}
                                </span>
                            </div>
                        </div>

                        <div class="rk-wawasan">
                            <div v-for="w in wawasan" :key="w.label" class="rk-info" :class="w.kelas">
                                <span class="rk-info-label">{{ w.label }}</span>
                                <strong>{{ w.nilai }}</strong>
                                <div v-if="w.bar !== undefined" class="rk-gauge"><i :style="{ width: w.bar + '%' }"></i></div>
                                <small>{{ w.ket }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BAGIAN BAWAH (cetak: halaman 2, kertas sendiri) -->
                <div class="rk-isi rk-isi-hal2">
                    <!-- C. Tabel per armada + tiga grafik mendatar -->
                    <div class="rk-row rk-dua rk-bawah">
                        <div class="rk-kiri">
                            <div v-if="sorotArmada.length" class="rk-sorot">
                                <div v-for="x in sorotArmada" :key="x.jenis" class="rk-chip-sorot" :class="x.kelas">
                                    {{ x.jenis }}
                                    <b>{{ x.r.nama }} · {{ rupiah(x.r.bersih) }}</b>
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
                                        <tr v-for="r in tabelArmada" :key="r.plat">
                                            <td class="rk-nama">{{ r.nama }}<small>{{ r.plat }}</small></td>
                                            <td class="t-pend">{{ rupiah(r.pend) }}</td>
                                            <td class="t-servis">{{ rupiah(r.servis) }}</td>
                                            <td :class="r.bersih < 0 ? 't-rugi' : 't-untung'">{{ rupiah(r.bersih) }}</td>
                                            <td>{{ r.margin === null ? '-' : pct(r.margin) }}</td>
                                            <td><span class="rk-badge" :class="r.status.kelas">{{ r.status.teks }}</span></td>
                                        </tr>
                                        <tr v-if="tabelArmada.length === 0"><td colspan="6" class="rk-kosong">{{ siap ? 'Belum ada armada terdaftar.' : 'Memuat data...' }}</td></tr>
                                    </tbody>
                                    <tfoot v-if="tabelArmada.length">
                                        <tr>
                                            <td>Total</td>
                                            <td class="t-pend">{{ rupiah(ringkas.pend) }}</td>
                                            <td class="t-servis">{{ rupiah(ringkas.servis) }}</td>
                                            <td :class="ringkas.bersih < 0 ? 't-rugi' : 't-untung'">{{ rupiah(ringkas.bersih) }}</td>
                                            <td>{{ analisa.ada && ringkas.pend > 0 ? pct(analisa.margin) : '-' }}</td>
                                            <td><span class="rk-badge" :class="analisa.status.kelas">{{ analisa.status.teks }}</span></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="rk-kanan">
                            <div v-for="g in grafikArmada" :key="g.judul" class="chart-box">
                                <div class="chart-title">{{ g.judul }}</div>
                                <div v-for="b in g.baris" :key="b.plat" class="hbar-row">
                                    <span class="hbar-name" :title="b.nama">{{ b.nama }}</span>
                                    <div class="hbar-track">
                                        <div v-if="b.lebar > 0" class="hbar-fill" :class="[g.warna, { neg: b.nilai < 0, dalam: b.dalam }]" :style="{ width: b.lebar + '%' }">
                                            <span v-if="b.dalam" class="hbar-val">{{ rupiah(b.nilai) }}</span>
                                        </div>
                                        <span v-if="!b.dalam" class="hbar-val">{{ rupiah(b.nilai) }}</span>
                                    </div>
                                </div>
                                <div v-if="g.baris.length === 0" class="chart-kosong">{{ siap ? 'Belum ada data.' : 'Memuat data...' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- A2. Tiga tabel: Pendapatan dan Pengeluaran masuk ke Keuntungan -->
                    <div class="rk-row rk-tiga">
                        <div class="rk-tiga-judul">Rincian Pendapatan, Pengeluaran, dan Keuntungan per Sopir</div>
                        <div class="rk-flow">
                            <div class="rk-tabelkolom">
                                <div v-for="t in tabelRekap.slice(0, 2)" :key="t.judul" class="rk-tbl2">
                                    <div class="rk-tbl2-judul">{{ t.judul }}</div>
                                    <table>
                                        <thead><tr><th>Sopir</th><th class="rk-nom">Nominal</th></tr></thead>
                                        <tbody>
                                            <tr v-for="r in t.baris" :key="r.plat">
                                                <td>{{ r.nama }}</td>
                                                <td class="rk-nom" :class="r.nilai < 0 ? 't-rugi' : t.warna">{{ rupiah(r.nilai) }}</td>
                                            </tr>
                                            <tr v-if="t.baris.length === 0"><td colspan="2" class="rk-kosong">{{ siap ? 'Belum ada data.' : 'Memuat data...' }}</td></tr>
                                        </tbody>
                                        <tfoot><tr><td>Total {{ t.judul }}</td><td class="rk-nom" :class="t.total < 0 ? 't-rugi' : t.warna">{{ rupiah(t.total) }}</td></tr></tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="rk-join" aria-hidden="true"></div>

                            <div class="rk-untung">
                                <div v-for="t in tabelRekap.slice(2)" :key="t.judul" class="rk-tbl2">
                                    <div class="rk-tbl2-judul">{{ t.judul }}</div>
                                    <table>
                                        <thead><tr><th>Sopir</th><th class="rk-nom">Nominal</th></tr></thead>
                                        <tbody>
                                            <tr v-for="r in t.baris" :key="r.plat">
                                                <td>{{ r.nama }}</td>
                                                <td class="rk-nom" :class="r.nilai < 0 ? 't-rugi' : t.warna">{{ rupiah(r.nilai) }}</td>
                                            </tr>
                                            <tr v-if="t.baris.length === 0"><td colspan="2" class="rk-kosong">{{ siap ? 'Belum ada data.' : 'Memuat data...' }}</td></tr>
                                        </tbody>
                                        <tfoot><tr><td>Total {{ t.judul }}</td><td class="rk-nom" :class="t.total < 0 ? 't-rugi' : t.warna">{{ rupiah(t.total) }}</td></tr></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- D. Cara membaca warna -->
                    <div class="rk-catatan">
                        <span class="legend-item"><i class="legend-dot c-pend"></i>Pendapatan</span>
                        <span class="legend-item"><i class="legend-dot c-servis"></i>Pengeluaran (servis)</span>
                        <span class="legend-item"><i class="legend-dot c-bersih"></i>Untung</span>
                        <span class="legend-item"><i class="legend-dot c-bersih c-neg"></i>Rugi</span>
                        <span class="rk-catatan-teks">Untung tipis = biaya servis sudah lebih dari 25% pendapatan.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

// ===== Data mentah dari server =====
const armadas = ref([]);
const perjalanan = ref([]);
const servis = ref([]);
const siap = ref(false);
const memuat = ref(false);
const galat = ref('');
const terakhirDimuat = ref('');

const muatData = async () => {
    if (memuat.value) return;
    memuat.value = true;
    try {
        const [a, h, s] = await Promise.all([
            axios.get('/api/armadas'),
            axios.get('/api/history-mobil'),
            axios.get('/api/rekap-servis')
        ]);
        armadas.value = a.data || [];
        perjalanan.value = h.data || [];
        servis.value = s.data || [];
        galat.value = '';
        terakhirDimuat.value = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        siap.value = true;
    } catch (e) {
        console.error('Gagal memuat rincian keseluruhan:', e);
        galat.value = 'Gagal memuat data. Coba klik Segarkan.';
    } finally {
        memuat.value = false;
    }
};

// ===== Pembantu =====
const norm = (v) => (v || '').toString().toLowerCase().replace(/\s+/g, '');
const num = (v) => Number(v) || 0;
const potongTanggal = (t) => (t || '').toString().slice(0, 10);
const rupiah = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num(v));
const angka = (v) => num(v).toLocaleString('id-ID');
const tanggalPendek = (t) => {
    const p = potongTanggal(t).split('-');
    return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : (t || '-');
};
// "2026-10-15" -> { y: 2026, m: 10 }
const periodeDari = (tgl) => {
    const s = (tgl || '').toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};
// Biaya satu servis = harga barang + tarif jasa (sama dengan Rekap Servis)
const totalServis = (s) => num(s.total) || (num(s.harga_barang) + num(s.tarif_jasa));

const daftarArmada = computed(() => armadas.value);
const peta = computed(() => {
    const m = {};
    armadas.value.forEach(a => { m[norm(a.plat_nomor)] = a; });
    return m;
});

// Set plat nomor yang MASIH terdaftar di daftar armada.
// Dipakai untuk menyaring data lama supaya perjalanan/servis dari
// armada yang sudah dihapus tidak ikut masuk ke rincian & total.
const platTerdaftar = computed(() => new Set(Object.keys(peta.value)));

// Apakah item (perjalanan / servis) masih punya armada yang terdaftar
const armadaTerdaftar = (item) => platTerdaftar.value.has(norm(item.nopol));


const namaArmada = (nopol) => peta.value[norm(nopol)]?.nama_armada || 'Tidak Terdaftar';
// Nama field di data servis adalah nama_sopir (nama_supir dipertahankan sebagai cadangan)
const sopirServis = (r) => r.nama_sopir || r.nama_supir || peta.value[norm(r.nopol)]?.nama_sopir || '-';

// ===== Filter tahun, bulan, armada =====
const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan dalam tahun itu
const armadaDipilih = ref('semua');
let periodeSudahDiatur = false;

// Saat data pertama tiba, langsung buka bulan terbaru yang ada isinya (perjalanan atau servis)
watch([perjalanan, servis], () => {
    if (periodeSudahDiatur || !siap.value) return;
    periodeSudahDiatur = true;
    const tanggal = [...perjalanan.value, ...servis.value].map(i => potongTanggal(i.tanggal)).filter(Boolean).sort();
    if (tanggal.length) {
        const p = periodeDari(tanggal[tanggal.length - 1]);
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
    }
});

const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    [...perjalanan.value, ...servis.value]
        .filter(armadaTerdaftar)   // hanya armada yang masih terdaftar
        .forEach(i => { const p = periodeDari(i.tanggal); if (p.y) s.add(p.y); });
    return [...s].sort((a, b) => b - a);
});

const cocokArmada = (item) => {
    // Armada yang sudah dihapus dari daftar armada TIDAK ikut dihitung
    if (!armadaTerdaftar(item)) return false;
    // Lalu filter sesuai armada yang dipilih (semua atau salah satu)
    return armadaDipilih.value === 'semua' || norm(item.nopol) === armadaDipilih.value;
};

// Jumlah catatan (perjalanan + servis) per bulan pada tahun terpilih; indeks 0 = seluruh tahun
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    [...perjalanan.value, ...servis.value].filter(cocokArmada).forEach(i => {
        const p = periodeDari(i.tanggal);
        if (p.y === filterTahun.value && p.m >= 1 && p.m <= 12) { arr[p.m]++; arr[0]++; }
    });
    return arr;
});

const labelPeriode = computed(() =>
    filterBulan.value === 0
        ? `Semua Bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`
);
const labelArmada = computed(() => (armadaDipilih.value === 'semua' ? 'Semua Armada' : namaArmada(armadaDipilih.value)));

const lolos = (item) => {
    const p = periodeDari(item.tanggal);
    return p.y === filterTahun.value && (filterBulan.value === 0 || p.m === filterBulan.value) && cocokArmada(item);
};
const urut = (list) => [...list].sort((a, b) => {
    const ta = potongTanggal(a.tanggal), tb = potongTanggal(b.tanggal);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return num(a.id) - num(b.id);
});

const perjalananTampil = computed(() => urut(perjalanan.value.filter(lolos)));
const servisTampil = computed(() => urut(servis.value.filter(lolos)));

// ===== Ringkasan =====
const ringkas = computed(() => {
    const p = perjalananTampil.value, s = servisTampil.value;
    const jumlah = (list, fn) => list.reduce((a, i) => a + fn(i), 0);
    const pend = jumlah(p, i => num(i.pendapatan));
    const biayaServis = jumlah(s, totalServis);
    return {
        trip: p.length,
        tonase: jumlah(p, i => num(i.tonase)),
        ongkos: jumlah(p, i => num(i.ongkos)),
        uj: jumlah(p, i => num(i.uang_jalan)),
        pend,
        barang: jumlah(s, i => num(i.harga_barang)),
        jasa: jumlah(s, i => num(i.tarif_jasa)),
        servis: biayaServis,
        jumlahServis: s.length,
        bersih: pend - biayaServis
    };
});

// Ikon kartu (satu path per ikon) dan kelas warna kartu (lihat bagian CSS berwarna)
const IKON = {
    trip: 'M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z M12 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
    tonase: 'M21 8l-9-5-9 5 9 5z M3 8v8l9 5 9-5V8 M12 13v8',
    uj: 'M7 17L17 7 M8 7h9v9',
    pend: 'M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
    servis: 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z',
    bersih: 'M3 17l6-6 4 4 8-8 M15 7h6v6'
};

const kartu = computed(() => {
    const r = ringkas.value;
    return [
        { label: 'Total Perjalanan', nilai: `${r.trip} Ritase`, catatan: '', warna: '', kelas: 'kt-trip', ikon: IKON.trip },
        { label: 'Total Tonase', nilai: `${angka(r.tonase)} Kg`, catatan: `${(r.tonase / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} ton`, warna: '', kelas: 'kt-tonase', ikon: IKON.tonase },
        { label: 'Uang Jalan', nilai: rupiah(r.uj), catatan: '', warna: '', kelas: 'kt-uj', ikon: IKON.uj },
        { label: 'Pendapatan Perjalanan', nilai: rupiah(r.pend), catatan: 'Ongkos dikurangi uang jalan', warna: '', kelas: 'kt-pend', ikon: IKON.pend },
        { label: 'Biaya Servis', nilai: rupiah(r.servis), catatan: `${r.jumlahServis} servis`, warna: '', kelas: 'kt-servis', ikon: IKON.servis },
        { label: 'Pendapatan Bersih', nilai: rupiah(r.bersih), catatan: r.bersih < 0 ? 'Servis lebih besar dari pendapatan' : 'Setelah dikurangi servis', warna: '', kelas: r.bersih < 0 ? 'kt-bersih negatif' : 'kt-bersih', ikon: IKON.bersih }
    ];
});

// ===== Rekap per armada =====
const rekapArmada = computed(() => {
    const baris = {};
    const siapkan = (plat, nama, sopir) => {
        const k = norm(plat);
        if (!baris[k]) baris[k] = { plat, nama, sopir, trip: 0, tonase: 0, ongkos: 0, uj: 0, pend: 0, servis: 0, bersih: 0 };
        return baris[k];
    };
    armadas.value.forEach(a => {
        if (armadaDipilih.value === 'semua' || norm(a.plat_nomor) === armadaDipilih.value) siapkan(a.plat_nomor, a.nama_armada, a.nama_sopir);
    });
    perjalananTampil.value.forEach(h => {
        const r = siapkan(h.nopol, namaArmada(h.nopol), '');
        r.trip += 1; r.tonase += num(h.tonase); r.ongkos += num(h.ongkos); r.uj += num(h.uang_jalan); r.pend += num(h.pendapatan);
    });
    servisTampil.value.forEach(s => { siapkan(s.nopol, namaArmada(s.nopol), '').servis += totalServis(s); });
    return Object.values(baris)
        .map(r => ({ ...r, bersih: r.pend - r.servis }))
        .sort((a, b) => b.bersih - a.bersih);
});

// ===== Analisa, grafik & tabel rekap =====
// Pendapatan = pendapatan perjalanan, Pengeluaran = biaya servis, Keuntungan = pendapatan bersih
const pct = (v) => `${num(v).toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`;

// Status untung/rugi: rugi kalau servis > pendapatan, untung tipis kalau servis > 25% pendapatan
const nilaiStatus = (pend, biaya) => {
    if (pend === 0 && biaya === 0) return { teks: 'Belum ada data', kelas: 'st-nol' };
    if (pend - biaya < 0) return { teks: 'Rugi', kelas: 'st-rugi' };
    if (pend > 0 && (biaya / pend) * 100 > 25) return { teks: 'Untung tipis', kelas: 'st-tipis' };
    return { teks: 'Untung', kelas: 'st-untung' };
};

const analisa = computed(() => {
    const r = ringkas.value;
    const margin = r.pend > 0 ? (r.bersih / r.pend) * 100 : 0;
    const rasio = r.pend > 0 ? (r.servis / r.pend) * 100 : (r.servis > 0 ? 100 : 0);
    return { margin, rasio, ada: r.trip > 0 || r.jumlahServis > 0, status: nilaiStatus(r.pend, r.servis) };
});

// Pembanding: bulan sebelumnya (atau tahun sebelumnya kalau memilih "Semua Bulan"), armada filter yang sama
const pembanding = computed(() => {
    let y = filterTahun.value, m = filterBulan.value;
    if (m === 0) y -= 1;
    else if (m === 1) { y -= 1; m = 12; }
    else m -= 1;
    const cocok = (i) => {
        const p = periodeDari(i.tanggal);
        return p.y === y && (m === 0 || p.m === m) && cocokArmada(i);
    };
    const trip = perjalanan.value.filter(cocok);
    const srv = servis.value.filter(cocok);
    const pend = trip.reduce((a, i) => a + num(i.pendapatan), 0);
    const biaya = srv.reduce((a, i) => a + totalServis(i), 0);
    return { label: m === 0 ? `${y}` : `${NAMA_BULAN[m - 1]} ${y}`, bersih: pend - biaya, ada: trip.length + srv.length > 0 };
});

const perubahan = computed(() => {
    const b = pembanding.value;
    if (!b.ada) return null;
    const sel = ringkas.value.bersih - b.bersih;
    return { sel, naik: sel >= 0, label: b.label, persen: b.bersih !== 0 ? (sel / Math.abs(b.bersih)) * 100 : null };
});

const wawasan = computed(() => {
    const r = ringkas.value, a = analisa.value, p = perubahan.value;
    const rugi = r.bersih < 0;
    const kelasRasio = a.rasio <= 25 ? 'i-hijau' : (a.rasio <= 50 ? 'i-kuning' : 'i-merah');
    return [
        {
            label: 'Margin Keuntungan',
            nilai: a.ada ? pct(a.margin) : '-',
            ket: !a.ada ? 'Belum ada data' : (rugi ? 'Rugi: pengeluaran lebih besar dari pendapatan' : `Dari tiap Rp100 pendapatan, ${rupiah(Math.round(a.margin))} jadi untung`),
            kelas: rugi ? 'i-merah' : 'i-biru'
        },
        {
            label: 'Beban Servis',
            nilai: a.ada ? pct(a.rasio) : '-',
            bar: Math.min(Math.max(a.rasio, 0), 100),
            ket: 'Bagian pendapatan yang habis untuk servis (sehat kalau 25% ke bawah)',
            kelas: a.ada ? kelasRasio : 'i-abu'
        },
        p ? {
            label: `Dibanding ${p.label}`,
            nilai: `${p.naik ? '▲' : '▼'} ${p.persen === null ? rupiah(Math.abs(p.sel)) : pct(Math.abs(p.persen))}`,
            ket: `Keuntungan ${p.naik ? 'naik' : 'turun'} ${rupiah(Math.abs(p.sel))}`,
            kelas: p.naik ? 'i-hijau' : 'i-merah'
        } : {
            label: 'Dibanding Periode Lalu',
            nilai: '-',
            ket: 'Belum ada data pembanding',
            kelas: 'i-abu'
        }
    ];
});

const grafikRingkas = computed(() => {
    const r = ringkas.value;
    const maks = Math.max(Math.abs(r.pend), Math.abs(r.servis), Math.abs(r.bersih), 1);
    const tinggi = (v) => (v === 0 ? 0 : Math.max(Math.abs(v) / maks, 0.04));   // pecahan 0..1
    return [
        { label: 'Pendapatan', nilai: r.pend, tinggi: tinggi(r.pend), kelas: 'c-pend', warna: '#2563eb' },
        { label: 'Pengeluaran', nilai: r.servis, tinggi: tinggi(r.servis), kelas: 'c-servis', warna: '#ea580c' },
        { label: r.bersih < 0 ? 'Rugi' : 'Keuntungan', nilai: r.bersih, tinggi: tinggi(r.bersih), kelas: r.bersih < 0 ? 'c-bersih c-neg' : 'c-bersih', warna: r.bersih < 0 ? '#dc2626' : '#16a34a' }
    ];
});

// Tiga tabel gaya Excel: Pendapatan dan Pengeluaran per armada, Keuntungan di sebelahnya
const tabelRekap = computed(() => {
    const rows = rekapArmada.value;
    const r = ringkas.value;
    const buat = (judul, kunci, total, warna) => ({
        judul, total, warna,
        baris: rows.map(x => ({ plat: x.plat, nama: x.sopir || x.nama, nilai: x[kunci] }))
    });
    return [
        buat('Pendapatan', 'pend', r.pend, 't-pend'),
        buat('Pengeluaran', 'servis', r.servis, 't-servis'),
        buat('Keuntungan', 'bersih', r.bersih, 't-untung')
    ];
});

// Tabel per armada (urutan: keuntungan terbesar di atas, sama dengan grafik)
const tabelArmada = computed(() => rekapArmada.value.map(r => ({
    plat: r.plat, nama: r.nama, pend: r.pend, servis: r.servis, bersih: r.bersih,
    margin: r.pend > 0 ? (r.bersih / r.pend) * 100 : null,
    status: nilaiStatus(r.pend, r.servis)
})));

// Armada paling untung dan paling rendah (hanya yang punya data)
const sorotArmada = computed(() => {
    const ada = rekapArmada.value.filter(r => r.trip > 0 || r.servis > 0);
    if (!ada.length) return [];
    const atas = ada[0];
    const hasil = [{ jenis: 'Paling untung', r: atas, kelas: atas.bersih < 0 ? 'sorot-rugi' : 'sorot-baik' }];
    if (ada.length > 1) {
        const bawah = ada[ada.length - 1];
        hasil.push({
            jenis: bawah.bersih < 0 ? 'Perlu perhatian (rugi)' : 'Paling rendah',
            r: bawah,
            kelas: bawah.bersih < 0 ? 'sorot-rugi' : 'sorot-rendah'
        });
    }
    return hasil;
});

const grafikArmada = computed(() => {
    const rows = rekapArmada.value;
    const buat = (judul, kunci, warna) => {
        const maks = Math.max(...rows.map(r => Math.abs(r[kunci])), 1);
        return {
            judul, warna,
            baris: rows.map(r => {
                const lebar = r[kunci] === 0 ? 0 : Math.max((Math.abs(r[kunci]) / maks) * 100, 2);
                return {
                    plat: r.plat,
                    nama: r.sopir || r.nama,   // nama sopir tetap; kalau kosong pakai nama armada
                    nilai: r[kunci],
                    lebar,
                    dalam: lebar >= 40   // nominal di dalam batang kalau cukup panjang, kalau tidak di sampingnya
                };
            })
        };
    };
    return [
        buat('Keuntungan Global Armada', 'bersih', 'h-bersih'),
        buat('Pendapatan Global Armada', 'pend', 'h-pend'),
        buat('Pengeluaran Global Armada', 'servis', 'h-servis')
    ];
});

// ===== Cetak & Export =====
const tanggalCetak = computed(() => { const d = new Date(); return `${d.getDate()}/${d.getMonth() + 1}/${d.getFullYear()}`; });
const cetak = () => {
    // jaga-jaga kalau class cetak halaman Kuli masih menempel di <body>
    document.body.classList.remove('sedang-cetak');
    window.print();
};

// Export Excel (.xls): isi file berupa tabel berwarna yang tampilannya mengikuti halaman ini.
// Tidak butuh library tambahan. Angka disimpan sebagai angka asli supaya bisa dijumlah di Excel.
const exportExcel = () => {
    const h = (v) => (v ?? '').toString().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const r = ringkas.value;
    const KOL = 12;

    // Format angka Excel
    const F_RP = 'mso-number-format:"\\0022Rp \\0022\\#\\,\\#\\#0;\\-\\0022Rp \\0022\\#\\,\\#\\#0";';
    const F_KG = 'mso-number-format:"\\#\\,\\#\\#0\\ \\0022Kg\\0022";';
    const F_INT = 'mso-number-format:"0";';
    const F_TXT = 'mso-number-format:"\\@";';

    // Warna: disamakan dengan tampilan halaman
    const BIRU = 'color:#1d4ed8;font-weight:bold;';
    const MERAH = 'color:#dc2626;font-weight:bold;';
    const HIJAU = 'color:#16a34a;font-weight:bold;';
    const JASA = 'color:#b45309;font-weight:bold;';
    const ABU = 'color:#64748b;';
    const ZEBRA = 'background:#f5f9ff;';
    const BERSIH = (v) => (v < 0 ? MERAH : HIJAU);

    const GARIS = 'border:.5pt solid #cbd5e1;';
    const DASAR = 'font-family:Calibri,Arial,sans-serif;font-size:11pt;text-align:center;vertical-align:middle;';
    const td = (isi, gaya, span) => '<td' + (span > 1 ? ' colspan=' + span : '') + " style='" + GARIS + DASAR + (gaya || '') + "'>" + isi + '</td>';
    const baris = [];
    const tr = (sel, tinggi) => baris.push('<tr' + (tinggi ? " style='height:" + tinggi + "pt'" : '') + '>' + sel.join('') + '</tr>');
    const jeda = () => baris.push('<tr><td colspan=' + KOL + " style='border:none;height:10pt'></td></tr>");

    const judulTabel = (teks) => tr([td(h(teks), 'background:#1d4ed8;color:#ffffff;font-weight:bold;font-size:12pt;text-align:left;', KOL)], 22);
    const kepala = (daftar) => tr(daftar.map(([teks, warna, span]) => td(h(teks), 'background:#dbeafe;font-weight:bold;border-bottom:1.5pt solid #60a5fa;white-space:normal;color:' + (warna || '#1e3a8a') + ';', span)), 24);
    const barisKosong = (teks) => tr([td(h(teks), 'color:#64748b;height:28pt;', KOL)]);
    const totalSel = (isi, gaya, span) => td(isi, 'background:#dbeafe;font-weight:bold;color:#1e3a8a;border-top:1.5pt solid #60a5fa;' + (gaya || ''), span);

    // ----- Kop -----
    tr([td('RINCIAN KESELURUHAN ARMADA - CV AGENG REJEKI', 'background:#1e3a8a;color:#ffffff;font-weight:bold;font-size:16pt;text-align:left;', KOL)], 30);
    tr([td('Rincian Keseluruhan Perjalanan, Servis dan Pendapatan Armada', 'background:#1e3a8a;color:#dbeafe;text-align:left;', KOL)], 18);
    tr([td('Periode', 'background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;', 2), td(h(labelPeriode.value), 'text-align:left;font-weight:bold;', 10)]);
    tr([td('Armada', 'background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;', 2), td(h(labelArmada.value), 'text-align:left;font-weight:bold;', 10)]);
    tr([td('Tanggal Cetak', 'background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;', 2), td(h(tanggalCetak.value), F_TXT + 'text-align:left;font-weight:bold;', 10)]);
    jeda();

    // ----- Kartu ringkasan (6 kartu, warna sama dengan halaman) -----
    const WARNA_KARTU = {
        'kt-trip': ['#dbeafe', '#0f172a'],
        'kt-tonase': ['#1d4ed8', '#ffffff'],
        'kt-uj': ['#dc2626', '#ffffff'],
        'kt-pend': ['#15803d', '#ffffff'],
        'kt-servis': ['#d97706', '#ffffff'],
        'kt-bersih': ['#1e3a8a', '#ffffff'],
        'kt-bersih negatif': ['#9f1239', '#ffffff']
    };
    const kartuWarna = (k) => WARNA_KARTU[k.kelas] || ['#dbeafe', '#0f172a'];
    tr(kartu.value.map(k => td(h(k.label), 'background:' + kartuWarna(k)[0] + ';color:' + kartuWarna(k)[1] + ';font-weight:bold;', 2)), 20);
    tr(kartu.value.map(k => td(h(k.nilai), 'background:' + kartuWarna(k)[0] + ';color:' + kartuWarna(k)[1] + ';font-weight:bold;font-size:14pt;', 2)), 26);
    tr(kartu.value.map(k => td(h(k.catatan || ' '), 'background:' + kartuWarna(k)[0] + ';color:' + kartuWarna(k)[1] + ';font-size:9pt;white-space:normal;', 2)), 20);
    jeda();

    // ----- 1. Rekap per armada -----
    judulTabel('Rekap Per Armada · ' + labelPeriode.value);
    kepala([['No'], ['Plat Nomor'], ['Armada'], ['Sopir Tetap'], ['Ritase'], ['Tonase'], ['Ongkos Mobil', '#1d4ed8'], ['Uang Jalan', '#dc2626'], ['Pendapatan', '#16a34a'], ['Servis', '#b45309'], ['Pendapatan Bersih', '#16a34a', 2]]);
    if (rekapArmada.value.length === 0) barisKosong('Belum ada armada terdaftar.');
    rekapArmada.value.forEach((a, i) => {
        const z = i % 2 ? ZEBRA : '';
        tr([
            td(i + 1, z + ABU),
            td(h(a.plat), z + F_TXT + 'font-weight:bold;color:#1e3a8a;'),
            td(h(a.nama), z + 'font-weight:bold;'),
            td(h(a.sopir || '-'), z),
            td(a.trip, z + F_INT),
            td(num(a.tonase), z + F_KG + BIRU),
            td(num(a.ongkos), z + F_RP + BIRU),
            td(num(a.uj), z + F_RP + MERAH),
            td(num(a.pend), z + F_RP + HIJAU),
            td(num(a.servis), z + F_RP + JASA),
            td(num(a.bersih), z + F_RP + BERSIH(a.bersih), 2)
        ]);
    });
    if (rekapArmada.value.length) {
        tr([
            totalSel('Total ' + h(labelPeriode.value), 'text-align:right;', 4),
            totalSel(r.trip, F_INT),
            totalSel(num(r.tonase), F_KG),
            totalSel(num(r.ongkos), F_RP + 'color:#1d4ed8;'),
            totalSel(num(r.uj), F_RP + 'color:#dc2626;'),
            totalSel(num(r.pend), F_RP + 'color:#15803d;'),
            totalSel(num(r.servis), F_RP + 'color:#b45309;'),
            totalSel(num(r.bersih), F_RP + (r.bersih < 0 ? 'color:#dc2626;' : 'color:#15803d;'), 2)
        ]);
    }
    jeda();

    // ----- 2. Semua perjalanan -----
    judulTabel('Semua Perjalanan · ' + labelPeriode.value);
    kepala([['No'], ['Tanggal'], ['Armada'], ['Sopir'], ['Rute'], ['Muatan'], ['Tonase'], ['Ongkos Mobil', '#1d4ed8'], ['Uang Jalan', '#dc2626'], ['Sumber Uang Jalan'], ['Pendapatan', '#16a34a'], ['Keterangan']]);
    if (perjalananTampil.value.length === 0) barisKosong('Tidak ada perjalanan pada periode ini.');
    perjalananTampil.value.forEach((i, idx) => {
        const z = idx % 2 ? ZEBRA : '';
        tr([
            td(idx + 1, z + ABU),
            td(h(tanggalPendek(i.tanggal)), z + F_TXT + BIRU),
            td(h(namaArmada(i.nopol)) + ' · ' + h(i.nopol), z + 'font-weight:bold;'),
            td(h(i.nama_sopir || '-'), z + 'font-weight:bold;'),
            td(h(i.asal) + ' → ' + h(i.tujuan), z + 'font-weight:bold;'),
            td(h(i.muatan), z + 'color:#0f766e;'),
            td(num(i.tonase), z + F_KG + BIRU),
            td(num(i.ongkos), z + F_RP + BIRU),
            td(num(i.uang_jalan), z + F_RP + MERAH),
            td(h(i.sumber_uang_jalan), z + 'color:#3730a3;font-weight:bold;'),
            td(num(i.pendapatan), z + F_RP + HIJAU),
            td(h(i.keterangan || '-'), z + 'white-space:normal;')
        ]);
    });
    if (perjalananTampil.value.length) {
        tr([
            totalSel('Total ' + h(labelPeriode.value), 'text-align:right;', 6),
            totalSel(num(r.tonase), F_KG),
            totalSel(num(r.ongkos), F_RP + 'color:#1d4ed8;'),
            totalSel(num(r.uj), F_RP + 'color:#dc2626;'),
            totalSel(''),
            totalSel(num(r.pend), F_RP + 'color:#15803d;'),
            totalSel('')
        ]);
    }
    jeda();

    // ----- 3. Semua servis -----
    judulTabel('Semua Servis · ' + labelPeriode.value);
    kepala([['No'], ['Tanggal'], ['Armada'], ['Sopir'], ['Kategori'], ['Deskripsi / Perbaikan'], ['Harga Barang', '#1d4ed8'], ['Tarif Jasa', '#b45309'], ['Total Biaya', '#dc2626'], ['Keterangan', '', 3]]);
    if (servisTampil.value.length === 0) barisKosong('Tidak ada servis pada periode ini.');
    servisTampil.value.forEach((s, idx) => {
        const z = idx % 2 ? ZEBRA : '';
        tr([
            td(idx + 1, z + ABU),
            td(h(tanggalPendek(s.tanggal)), z + F_TXT + BIRU),
            td(h(namaArmada(s.nopol)) + ' · ' + h(s.nopol), z + 'font-weight:bold;'),
            td(h(sopirServis(s)), z + 'font-weight:bold;'),
            td(h(s.kategori), z + 'color:#0f766e;'),
            td(h(s.deskripsi), z + 'white-space:normal;'),
            td(num(s.harga_barang), z + F_RP + BIRU),
            td(num(s.tarif_jasa), z + F_RP + JASA),
            td(totalServis(s), z + F_RP + MERAH),
            td(h(s.keterangan || '-'), z + 'white-space:normal;', 3)
        ]);
    });
    if (servisTampil.value.length) {
        tr([
            totalSel('Total ' + h(labelPeriode.value), 'text-align:right;', 6),
            totalSel(num(r.barang), F_RP + 'color:#1d4ed8;'),
            totalSel(num(r.jasa), F_RP + 'color:#b45309;'),
            totalSel(num(r.servis), F_RP + 'color:#dc2626;'),
            totalSel('', '', 3)
        ]);
    }
    jeda();

    // ----- 4. Rekap Histori (ringkasan untung / rugi) -----
    const a = analisa.value;
    judulTabel('Rekap Histori Mobil Kantor · ' + labelArmada.value + ' / ' + labelPeriode.value);
    const labelRk = (teks) => td(h(teks), 'background:#eaf2ff;font-weight:bold;color:#1e3a8a;text-align:left;', 3);
    tr([labelRk('Pendapatan'), td(num(r.pend), F_RP + BIRU, 3)]);
    tr([labelRk('Pengeluaran (biaya servis)'), td(num(r.servis), F_RP + 'color:#c2410c;font-weight:bold;', 3)]);
    tr([labelRk(r.bersih < 0 ? 'Rugi' : 'Keuntungan'), td(num(r.bersih), F_RP + BERSIH(r.bersih), 3)]);
    tr([labelRk('Margin Keuntungan'), td(a.ada ? h(pct(a.margin)) : '-', 'font-weight:bold;', 3)]);
    tr([labelRk('Beban Servis'), td(a.ada ? h(pct(a.rasio)) : '-', 'font-weight:bold;', 3)]);
    tr([labelRk('Status'), td(h(a.status.teks), 'font-weight:bold;color:#ffffff;background:' + ({ 'st-untung': '#16a34a', 'st-tipis': '#d97706', 'st-rugi': '#dc2626' }[a.status.kelas] || '#64748b') + ';', 3)]);
    jeda();

    tr([td('Cara membaca: Pendapatan = ongkos mobil dikurangi uang jalan. Pendapatan bersih = pendapatan perjalanan dikurangi biaya servis.', 'background:#eff6ff;color:#1e3a8a;text-align:left;font-size:9pt;white-space:normal;', KOL)], 24);

    // Lebar kolom (piksel)
    const lebar = [45, 110, 200, 160, 210, 160, 140, 140, 140, 170, 140, 210];
    const colgroup = '<colgroup>' + lebar.map(w => '<col width=' + w + '>').join('') + '</colgroup>';

    const html = '\ufeff<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">'
        + '<head><meta charset="utf-8">'
        + '<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Rincian</x:Name><x:WorksheetOptions><x:Print><x:ValidPrinterInfo/></x:Print></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->'
        + '</head><body>'
        + "<table border=0 cellspacing=0 cellpadding=3 style='border-collapse:collapse'>" + colgroup + baris.join('') + '</table>'
        + '</body></html>';

    const url = URL.createObjectURL(new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = `rincian-keseluruhan-${filterTahun.value}${filterBulan.value ? '-' + String(filterBulan.value).padStart(2, '0') : ''}.xls`;
    link.click();
    URL.revokeObjectURL(url);
};

// ===== Pembaruan otomatis =====
// Saat halaman dibuka, saat ada input/hapus di halaman lain (event 'dataUpdated'),
// saat tab dibuka kembali, dan tiap 30 detik sebagai cadangan.
let timer = null;
const saatTabAktif = () => { if (document.visibilityState === 'visible') muatData(); };

onMounted(() => {
    muatData();
    window.addEventListener('dataUpdated', muatData);
    window.addEventListener('armadaUpdated', muatData);
    window.addEventListener('armada-updated', muatData);
    document.addEventListener('visibilitychange', saatTabAktif);
    timer = setInterval(() => { if (document.visibilityState === 'visible') muatData(); }, 30000);
});
onUnmounted(() => {
    window.removeEventListener('dataUpdated', muatData);
    window.removeEventListener('armadaUpdated', muatData);
    window.removeEventListener('armada-updated', muatData);
    document.removeEventListener('visibilitychange', saatTabAktif);
    clearInterval(timer);
});
</script>

<!-- Saat dicetak: sembunyikan sidebar dan atur kertas -->
<style>
/* Margin 0 membuat browser tidak mencetak tanggal, judul, dan alamat di tepi kertas.
   @page diberi nama supaya tidak bentrok dengan @page halaman lain (misalnya Kuli). */
@page { margin: 0; }
@page armada { size: A4 landscape; margin: 0; }
.page-container { page: armada; }

@media print {
    .sidebar { display: none !important; }

    html, body, * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    html, body,
    *:has(.page-container) {
        display: block !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        overflow: visible !important;
        position: static !important;
        margin-left: 0 !important;
        padding-left: 0 !important;
        float: none !important;
        break-before: auto !important;
        break-inside: auto !important;
        page-break-before: auto !important;
        page-break-inside: auto !important;
    }

    /* ===== HITAM PUTIH SAAT CETAK, KECUALI 6 KARTU RINGKASAN ===== */

    /* 1. Paksa SEMUA elemen halaman jadi hitam putih */
    .page-container *:not(.stats-grid):not(.stat-card):not(.stat-card *) {
        color: #000 !important;
        background: #fff !important;
        background-image: none !important;
        border-color: #999 !important;
        box-shadow: none !important;
        -webkit-text-fill-color: initial !important;
        
    }

    /* 2. Kembalikan warna asli 6 kartu ringkasan */
    .stats-grid,
    .stat-card,
    .stat-card * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        
    }

    /* ---- Warna solid untuk cetak (tanpa gradasi) ---- */
.print-kop { background: #1e3a8a !important; }
.stat-card.kt-trip   { background: #dbeafe !important; }
.stat-card.kt-tonase { background: #1d4ed8 !important; }
.stat-card.kt-uj     { background: #dc2626 !important; }
.stat-card.kt-pend   { background: #15803d !important; }
.stat-card.kt-servis { background: #d97706 !important; }
.stat-card.kt-bersih { background: #1e3a8a !important; }
.stat-card.kt-bersih.negatif { background: #9f1239 !important; }
.history-table thead th { background: #dbeafe !important; }
.history-table tfoot td { background: #dbeafe !important; }
.print-note { background: #eff6ff !important; }

    /* 4. Warna teks kartu gelap = putih, kartu trip = hitam */
    .stat-card.kt-tonase *, .stat-card.kt-uj *, .stat-card.kt-pend *,
    .stat-card.kt-servis *, .stat-card.kt-bersih * {
        color: #fff !important;
        background: transparent !important;
        background-image: none !important;
        border-color: transparent !important;
    }
    .stat-card.kt-trip * {
        color: #0f172a !important;
        background: transparent !important;
        background-image: none !important;
        border-color: transparent !important;
    }

    /* Pengganti margin kertas (margin @page = 0), ikut diulang di setiap halaman */
    .page-container.page-container.page-container.page-container {
        padding: 0.8cm !important;
        box-sizing: border-box !important;
        -webkit-box-decoration-break: clone;
        box-decoration-break: clone;
    }

    /* Semua Perjalanan dan Semua Servis masing-masing di kertas sendiri */
    .page-container.page-container.page-container.page-container .table-wrapper.tw-trip,
    .page-container.page-container.page-container.page-container .table-wrapper.tw-servis {
        break-before: page !important;
        page-break-before: always !important;
    }
}
</style>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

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
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--ink);
    width: 100%;
    max-width: calc(100vw - 260px); /* pas dengan lebar sidebar 260px */
    box-sizing: border-box;
    overflow-x: hidden;
}
.ico { width: 16px; height: 16px; flex-shrink: 0; }
.spin { animation: putar 0.9s linear infinite; }
@keyframes putar { to { transform: rotate(360deg); } }

/* Header */
.page-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; color: var(--ink); margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }
.header-actions { display: flex; gap: 10px; flex-wrap: wrap; }

/* Tombol */
.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.9rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.btn-primary:hover { background-color: var(--brand-dark); }
.btn-secondary { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; }
.btn-secondary:hover:not(:disabled) { background-color: #f1f5f9; }
.btn-secondary:disabled { opacity: 0.55; cursor: not-allowed; }
.btn-primary:focus-visible, .btn-secondary:focus-visible, .month-chip:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

/* Filter */
.filter-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 16px; }
.filter-bar { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
.filter-field label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.8rem; color: #334155; }
.filter-field select {
    min-width: 110px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;
    font-family: inherit; font-size: 0.9rem; font-weight: 700; color: var(--ink); cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.filter-field select.select-armada { min-width: 220px; }
.filter-field select:hover { border-color: #93c5fd; }
.filter-field select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.month-chips { display: flex; gap: 6px; flex-wrap: wrap; flex: 1; min-width: 0; }
.month-chip {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 10px;
    border: 1px solid var(--line); background: #fff; color: #475569; cursor: pointer;
    font-family: inherit; font-size: 0.82rem; font-weight: 600;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}
.month-chip:hover { border-color: #93c5fd; background: var(--brand-soft); }
.month-chip.empty { color: #94a3b8; }
.month-chip.active { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.chip-count {
    min-width: 18px; padding: 0 6px; border-radius: 999px; background: var(--brand-soft); color: var(--brand-dark);
    font-size: 0.72rem; font-weight: 700; text-align: center; line-height: 18px;
}
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.22); color: #fff; }

.filter-info { margin: 14px 0 0; font-size: 0.82rem; color: var(--muted); line-height: 1.5; }
.filter-info strong { color: var(--ink); }
.info-status { float: right; color: #94a3b8; font-size: 0.76rem; margin-left: 12px; }

/* Ringkasan */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 16px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--brand); border-radius: 12px;
    padding: 15px 18px; display: flex; flex-direction: column; gap: 6px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.stat-sub { font-size: 0.75rem; color: var(--muted); font-weight: 600; }

/* Kartu tabel */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 22px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); gap: 20px; width: 100%; box-sizing: border-box; overflow: hidden;
}
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; letter-spacing: 0.01em; }
.table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-track { background: #f8fafc; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #93c5fd; }

.history-table { width: 100%; border-collapse: separate; border-spacing: 0; text-align: left; }
.table-rekap { min-width: 1200px; }
.table-trip { min-width: 1700px; }
.table-servis { min-width: 1500px; }
.history-table thead th {
    background: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700;
    padding: 13px 20px; border-bottom: 1px solid var(--brand-line); white-space: nowrap;
}
.history-table td { padding: 14px 20px; border-bottom: 1px solid #eef2f9; font-size: 0.88rem; vertical-align: middle; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background: #f6f9ff; }
.history-table tbody tr:last-child td { border-bottom: none; }
.history-table tfoot td {
    padding: 14px 20px; background: var(--brand-soft); border-top: 2px solid var(--brand-line);
    font-size: 0.88rem; font-weight: 800; color: var(--brand-deep); white-space: nowrap;
}
.tfoot-label { text-align: right; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 260px; max-width: 360px; line-height: 1.45; }
.arrow { color: var(--brand); margin: 0 4px; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }
.badge-nopol { border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft); color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
.gap-left { margin-left: 8px; }
.chip { background: var(--brand-soft); color: var(--brand-dark); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 34px 20px !important; color: var(--muted); font-weight: 500; }

.footer-note {
    background: var(--brand-soft); padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 10px;
    font-size: 0.83rem; color: var(--brand-deep); border: 1px solid var(--brand-line); line-height: 1.5;
}

/* Kop cetak: tersembunyi di layar */
.print-kop, .print-note { display: none; }

/* Responsif */
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .info-status { float: none; display: block; margin: 6px 0 0; }
    .filter-field, .filter-field select, .filter-field select.select-armada { width: 100%; box-sizing: border-box; }
}

/* ===== TAMPILAN BERWARNA (disamakan dengan halaman History dan Rekap Servis) ===== */

/* Warna teks angka: biru = uang masuk/barang, merah = uang jalan & total servis,
   oranye = tarif jasa, hijau = pendapatan. Ubah di sini kalau mau ganti. */
.text-blue   { color: #1d4ed8 !important; font-weight: 800; }
.text-orange { color: #dc2626 !important; font-weight: 800; }
.text-jasa   { color: #b45309 !important; font-weight: 800; }
.text-red    { color: #dc2626 !important; font-weight: 800; }
.text-green  { color: #16a34a !important; font-weight: 800; }
.history-table tfoot td.text-green { color: #15803d !important; }
.history-table tbody td.text-gray { color: #64748b; }
.history-table tbody td.col-sumber { color: #3730a3; font-weight: 700; }
.link-blue { color: #1d4ed8; }
.chip { background: #ccfbf1; color: #0f766e; border: 1px solid #99f6e4; }
.badge-nopol { background: #dbeafe; border-color: #93c5fd; color: #1e3a8a; }

/* Kartu ringkasan: ikon + latar warna */
.card-head { display: flex; align-items: center; gap: 10px; }
.card-ico { width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
.card-ico svg { width: 18px; height: 18px; }

.stat-card.kt-trip { background: #eef4ff; border-color: #93c5fd; border-left-color: var(--brand); }
.stat-card.kt-trip .card-ico { background: #dbeafe; color: var(--brand-dark); }

.stat-card.kt-tonase  { background: var(--brand-dark); border-color: var(--brand-dark); border-left-color: var(--brand-deep); box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6); }
.stat-card.kt-uj      { background: #dc2626; border-color: #dc2626; border-left-color: #b91c1c; box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6); }
.stat-card.kt-pend    { background: #15803d; border-color: #15803d; border-left-color: #166534; box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6); }
.stat-card.kt-servis  { background: #d97706; border-color: #d97706; border-left-color: #b45309; box-shadow: 0 8px 24px -12px rgba(217, 119, 6, 0.6); }
.stat-card.kt-bersih  { background: var(--brand-deep); border-color: var(--brand-deep); border-left-color: #0f1f55; box-shadow: 0 8px 24px -12px rgba(30, 58, 138, 0.7); }
.stat-card.kt-bersih.negatif { background: #9f1239; border-color: #9f1239; border-left-color: #881337; box-shadow: 0 8px 24px -12px rgba(159, 18, 57, 0.7); }

.stat-card.kt-tonase .stat-label, .stat-card.kt-uj .stat-label, .stat-card.kt-pend .stat-label,
.stat-card.kt-servis .stat-label, .stat-card.kt-bersih .stat-label,
.stat-card.kt-tonase .stat-sub, .stat-card.kt-uj .stat-sub, .stat-card.kt-pend .stat-sub,
.stat-card.kt-servis .stat-sub, .stat-card.kt-bersih .stat-sub { color: rgba(255, 255, 255, 0.88); }
.stat-card.kt-tonase .stat-value, .stat-card.kt-uj .stat-value, .stat-card.kt-pend .stat-value,
.stat-card.kt-servis .stat-value, .stat-card.kt-bersih .stat-value { color: #fff !important; }
.stat-card.kt-tonase .card-ico, .stat-card.kt-uj .card-ico, .stat-card.kt-pend .card-ico,
.stat-card.kt-servis .card-ico, .stat-card.kt-bersih .card-ico { background: rgba(255, 255, 255, 0.2); color: #fff; }

/* Kartu utama dan filter */
.main-card { background: linear-gradient(180deg, #ffffff 0%, #f5f9ff 100%); border: 1.5px solid #bfdbfe; }
.filter-card { background: #eaf2ff; border: 1.5px solid #93c5fd; }
.filter-field label { color: #1e40af; }
.month-chip { background: #fff; border-color: #bfdbfe; color: #1e40af; }
.month-chip:hover { background: #dbeafe; border-color: #60a5fa; }
.month-chip.active { background: linear-gradient(135deg, #2563eb, #1d4ed8); border-color: #1d4ed8; color: #fff; }
.month-chip.empty { color: #94a3b8; background: #f8fafc; }
.month-chip.empty .chip-count { background: #e2e8f0; color: #64748b; }
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.25); color: #fff; }

/* Pembungkus dan judul tabel */
.table-wrapper { border: 1.5px solid #60a5fa; border-radius: 12px; background: #fff; box-shadow: 0 2px 10px -4px rgba(37, 99, 235, 0.25); }
.table-title { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6); color: #fff; }

/* Judul kolom */
.history-table thead th { background: #dbeafe; color: #1e3a8a; border-bottom: 2px solid #60a5fa; border-right: 1px solid #bfdbfe; }
.history-table thead th:last-child { border-right: none; }
.table-rekap thead th:nth-child(6), .table-trip thead th:nth-child(8), .table-servis thead th:nth-child(7) { color: #1d4ed8; }
.table-rekap thead th:nth-child(7), .table-trip thead th:nth-child(9), .table-servis thead th:nth-child(9) { color: #dc2626; }
.table-rekap thead th:nth-child(8), .table-rekap thead th:nth-child(10), .table-trip thead th:nth-child(11) { color: #16a34a; }
.table-rekap thead th:nth-child(9), .table-servis thead th:nth-child(8) { color: #b45309; }

/* Garis pembatas sel */
.history-table th, .history-table td { border-right: 1px solid #d6e4f7; border-bottom: 1px solid #d6e4f7; }
.history-table th:last-child, .history-table td:last-child { border-right: none; }
.history-table tbody tr:last-child td { border-bottom: 1px solid #d6e4f7; }

/* Isi tabel: zebra biru muda, tanpa latar merah/hijau */
.history-table tbody td { background: transparent !important; }
.history-table tbody tr { background: #ffffff !important; }
.history-table tbody tr:nth-child(even) { background: #f5f9ff !important; }
.history-table tbody tr:hover { background: #e8f1ff !important; }

/* Baris total */
.history-table tfoot td { background: #dbeafe !important; border-top: 2px solid #60a5fa; color: #1e3a8a; }

/* Catatan bawah */
.footer-note { background: #e0edff; border: 1.5px solid #93c5fd; }

/* Semua kolom rata tengah */
.history-table th, .history-table td, .history-table thead th.num { text-align: center !important; }
.tfoot-label { text-align: right !important; }
.cell-desc { text-align: center !important; }

/* ===== GRADASI (layar) ===== */
.stat-card.kt-trip   { background: linear-gradient(135deg, #eef4ff, #cfe0ff); }
.stat-card.kt-tonase { background: linear-gradient(135deg, #1e40af, #3b82f6); }
.stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #ef4444); }
.stat-card.kt-pend   { background: linear-gradient(135deg, #166534, #22a559); }
.stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #f59e0b); }
.stat-card.kt-bersih { background: linear-gradient(135deg, #0f1f55, #1d4ed8); }
.stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #881337, #e11d48); }

.filter-card { background: linear-gradient(135deg, #eaf2ff, #d3e4ff); }
.btn-primary { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
.btn-primary:hover { background: linear-gradient(135deg, #1d4ed8, #1e3a8a); }
.history-table thead th { background: linear-gradient(180deg, #eaf2ff, #cfe0ff); }
.history-table tfoot td { background: linear-gradient(180deg, #e3eeff, #c3d9fb) !important; }
.footer-note { background: linear-gradient(135deg, #eef5ff, #d6e6ff); }

/* =====================================================================
   ===== DISAMAKAN DENGAN HISTORY / REKAP SERVIS / LAPORAN (hanya layar) =====
   Latar gradasi, judul bergradasi, garis aksen, ikon besar, dan animasi
   timbul saat kursor mendekat. Tidak mengubah logika maupun hasil cetak.
   ===================================================================== */
@media screen {

    .page-container {
        --pop-ease: cubic-bezier(0.34, 1.56, 0.64, 1);
        --pop-dur: 0.28s;
        background-color: #f1f6ff;
        background-image:
            radial-gradient(900px 420px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 60%),
            radial-gradient(800px 380px at 100% 0%, rgba(59, 130, 246, 0.12), transparent 60%),
            linear-gradient(180deg, #f1f6ff 0%, #eaf1ff 55%, #f6f8ff 100%);
        background-attachment: local;
    }

    /* ----- Judul halaman: teks gradasi ----- */
    .header-text h1 {
        background-image: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #3b82f6 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    /* ----- Tombol header ----- */
    .btn-primary,
    .btn-secondary,
    .month-chip {
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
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
    .btn-secondary { background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%); }
    .btn-secondary:hover:not(:disabled) {
        background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 10px 18px -10px rgba(15, 23, 42, 0.35);
    }
    .btn-primary:active,
    .btn-secondary:active:not(:disabled) { transform: translateY(0) scale(0.97); transition-duration: 0.08s; }

    /* ----- Filter ----- */
    .filter-card {
        background: linear-gradient(135deg, #e6f0ff 0%, #d3e4ff 100%);
        border-color: #93c5fd;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, border-color 0.2s ease;
    }
    .filter-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 26px -16px rgba(37, 99, 235, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }
    .filter-field label { color: #1e40af; }
    .filter-field select { transition: transform var(--pop-dur) var(--pop-ease), border-color 0.2s ease, box-shadow 0.2s ease; }
    .filter-field select:hover { transform: translateY(-2px); box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.5); }

    .month-chip { background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%); }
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
    .month-chip.active:hover { box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.85); }
    .month-chip.empty { background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); }
    .month-chip:active { transform: scale(0.96); transition-duration: 0.08s; }
    .chip-count { background: linear-gradient(135deg, #dbeafe, #e0e7ff); }
    .month-chip.active .chip-count { background: rgba(255, 255, 255, 0.28); }

    /* ----- Kartu ringkasan: ikon lebih besar, kilau, dan timbul ----- */
    .stats-grid .stat-card {
        position: relative;
        overflow: hidden;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, filter var(--pop-dur) ease;
        will-change: transform;
        cursor: default;
    }
    .stats-grid .stat-card::after {
        content: '';
        position: absolute;
        right: -34px; top: -34px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.35) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
        transition: transform 0.4s ease;
    }
    .stats-grid .stat-card:hover {
        transform: translateY(-8px) scale(1.035);
        filter: saturate(1.08) brightness(1.03);
        z-index: 5;
    }
    .stats-grid .stat-card:hover::after { transform: scale(1.5); }
    .stats-grid .stat-card.kt-trip:hover   { box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.65); }
    .stats-grid .stat-card.kt-tonase:hover { box-shadow: 0 24px 40px -14px rgba(29, 78, 216, 0.85); }
    .stats-grid .stat-card.kt-uj:hover     { box-shadow: 0 24px 40px -14px rgba(220, 38, 38, 0.85); }
    .stats-grid .stat-card.kt-pend:hover   { box-shadow: 0 24px 40px -14px rgba(21, 128, 61, 0.85); }
    .stats-grid .stat-card.kt-servis:hover { box-shadow: 0 24px 40px -14px rgba(217, 119, 6, 0.85); }
    .stats-grid .stat-card.kt-bersih:hover { box-shadow: 0 24px 40px -14px rgba(30, 58, 138, 0.85); }
    .stats-grid .stat-card.kt-bersih.negatif:hover { box-shadow: 0 24px 40px -14px rgba(159, 18, 57, 0.85); }

    .stats-grid .card-head { gap: 12px; }
    .stats-grid .card-ico {
        width: 42px; height: 42px; border-radius: 13px;
        box-shadow: 0 4px 10px -3px rgba(15, 23, 42, 0.4);
        transition: transform var(--pop-dur) var(--pop-ease);
    }
    .stats-grid .card-ico svg { width: 24px; height: 24px; stroke-width: 2.3; }
    .stats-grid .stat-card:hover .card-ico { transform: scale(1.14) rotate(-6deg); }
    .stats-grid .stat-card .stat-label { font-size: 0.84rem; }
    .stats-grid .stat-card .stat-value { font-size: 1.35rem; }
    .stats-grid .stat-card.kt-trip .card-ico { background: linear-gradient(135deg, #2563eb, #1e40af); color: #fff; }

    /* ----- Kartu utama: garis aksen gradasi di atas ----- */
    .main-card {
        position: relative;
        background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 60%, #eef4ff 100%);
        border-color: #bfdbfe;
        box-shadow: 0 2px 4px rgba(15, 23, 42, 0.04), 0 22px 50px -26px rgba(37, 99, 235, 0.45);
        padding-top: 27px;
        transition: box-shadow 0.3s ease;
    }
    .main-card::before {
        content: '';
        position: absolute;
        left: 0; right: 0; top: 0;
        height: 5px;
        background: linear-gradient(90deg, #2563eb 0%, #3b82f6 50%, #38bdf8 100%);
    }
    .main-card:hover {
        box-shadow: 0 2px 4px rgba(15, 23, 42, 0.05), 0 30px 60px -28px rgba(37, 99, 235, 0.55);
    }

    /* ----- Tabel ----- */
    .table-wrapper {
        border-color: #3b82f6;
        box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55);
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .table-wrapper:hover { box-shadow: 0 22px 44px -22px rgba(37, 99, 235, 0.7); }
    .table-title {
        background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
        letter-spacing: 0.01em;
    }

    .history-table thead th {
        background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
        border-bottom: 2px solid #3b82f6;
    }
    .history-table tfoot td {
        background: linear-gradient(180deg, #dbe7ff 0%, #c3d9fb 100%) !important;
        border-top: 2px solid #3b82f6;
    }

    /* Zebra bergradasi + baris timbul saat kursor di atasnya */
    .history-table tbody tr {
        position: relative;
        background: linear-gradient(90deg, #ffffff 0%, #fafcff 100%) !important;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease, background 0.2s ease;
    }
    .history-table tbody tr:nth-child(even) { background: linear-gradient(90deg, #f3f8ff 0%, #eaf2ff 100%) !important; }
    .history-table tbody tr:hover {
        background: linear-gradient(90deg, #e4efff 0%, #dbeafe 100%) !important;
        transform: translateY(-3px) scale(1.006);
        box-shadow: 0 12px 22px -10px rgba(37, 99, 235, 0.55);
        z-index: 3;
    }

    /* Label kecil ikut menonjol saat baris di-hover */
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
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow 0.2s ease;
    }
    .history-table tbody tr:hover .badge-nopol,
    .history-table tbody tr:hover .chip {
        transform: scale(1.1);
        box-shadow: 0 6px 12px -6px rgba(37, 99, 235, 0.6);
    }

    /* Scrollbar tabel */
    .table-responsive::-webkit-scrollbar-track { background: #e8f0ff; }
    .table-responsive::-webkit-scrollbar-thumb { background: linear-gradient(90deg, #60a5fa, #818cf8); border-radius: 8px; }
    .table-responsive::-webkit-scrollbar-thumb:hover { background: linear-gradient(90deg, #3b82f6, #3b82f6); }

    /* ----- Catatan bawah ----- */
    .footer-note {
        background: linear-gradient(90deg, #e0edff 0%, #d6e6ff 100%);
        border-color: #93c5fd;
        transition: transform var(--pop-dur) var(--pop-ease), box-shadow var(--pop-dur) ease;
    }
    .footer-note:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 24px -14px rgba(37, 99, 235, 0.5);
    }
    .footer-note .ico {
        width: 30px; height: 30px; padding: 6px; box-sizing: border-box; border-radius: 9px;
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: #fff;
        box-shadow: 0 4px 10px -3px rgba(37, 99, 235, 0.6);
        transition: transform 0.3s ease;
    }
    .footer-note:hover .ico { transform: scale(1.1) rotate(-6deg); }
}

/* ===== KARTU RINGKASAN: gradasi seperti kartu di Dashboard (hanya layar) ===== */
@media screen {
    .stats-grid .stat-card {
        border: none;
        border-radius: 16px;
        padding: 20px;
        gap: 8px;
    }
    .stats-grid .stat-card::after { display: none; }
    .stats-grid .stat-card:hover { filter: none; }

    .stats-grid .stat-card.kt-trip   { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
    .stats-grid .stat-card.kt-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
    .stats-grid .stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #f87171); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3), 0 4px 6px -4px rgba(239, 68, 68, 0.3); }
    .stats-grid .stat-card.kt-pend   { background: linear-gradient(135deg, #15803d, #4ade80); box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3), 0 4px 6px -4px rgba(34, 197, 94, 0.3); }
    .stats-grid .stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #fbbf24); box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3), 0 4px 6px -4px rgba(245, 158, 11, 0.3); }
    .stats-grid .stat-card.kt-bersih { background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3), 0 4px 6px -4px rgba(59, 130, 246, 0.3); }
    .stats-grid .stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #9f1239, #fb7185); box-shadow: 0 10px 15px -3px rgba(244, 63, 94, 0.3), 0 4px 6px -4px rgba(244, 63, 94, 0.3); }

    .stats-grid .stat-card.kt-trip:hover   { box-shadow: 0 22px 36px -14px rgba(124, 58, 237, 0.65); }
    .stats-grid .stat-card.kt-tonase:hover { box-shadow: 0 22px 36px -14px rgba(3, 105, 161, 0.7); }
    .stats-grid .stat-card.kt-uj:hover     { box-shadow: 0 22px 36px -14px rgba(220, 38, 38, 0.7); }
    .stats-grid .stat-card.kt-pend:hover   { box-shadow: 0 22px 36px -14px rgba(21, 128, 61, 0.7); }
    .stats-grid .stat-card.kt-servis:hover { box-shadow: 0 22px 36px -14px rgba(217, 119, 6, 0.7); }
    .stats-grid .stat-card.kt-bersih:hover { box-shadow: 0 22px 36px -14px rgba(30, 58, 138, 0.75); }
    .stats-grid .stat-card.kt-bersih.negatif:hover { box-shadow: 0 22px 36px -14px rgba(159, 18, 57, 0.75); }

    /* Teks dan ikon putih, ikon berlatar putih transparan (seperti Dashboard) */
    .stats-grid .stat-card .stat-label,
    .stats-grid .stat-card .stat-sub { color: rgba(255, 255, 255, 0.9); }
    .stats-grid .stat-card .stat-value { color: #fff !important; }
    .stats-grid .stat-card .card-ico,
    .stats-grid .stat-card.kt-trip .card-ico { background: rgba(255, 255, 255, 0.2); color: #fff; box-shadow: none; }
}

/* ===== BARIS TOTAL (layar): dibuat serupa dengan isi tabel, tidak terlalu biru ===== */
@media screen {
    .history-table tfoot td {
        background: #eef4ff !important;
        border-top: 2px solid #bfdbfe !important;
        border-color: #d6e4f7;
        color: #1e3a8a;
    }
}

/* ===== KARTU PERJALANAN (layar): disamakan dengan tampilan cetak ===== */
@media screen {
    .page-container .stats-grid .stat-card.kt-trip {
        background: #dbeafe;
        background-image: none;
        border: 1px solid #93c5fd;
        border-left: 4px solid #2563eb;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -4px rgba(37, 99, 235, 0.2);
    }
    .page-container .stats-grid .stat-card.kt-trip:hover { box-shadow: 0 22px 36px -14px rgba(37, 99, 235, 0.55); }
    .page-container .stats-grid .stat-card.kt-trip .stat-label,
    .page-container .stats-grid .stat-card.kt-trip .stat-sub { color: #475569; }
    .page-container .stats-grid .stat-card.kt-trip .stat-value { color: #0f172a !important; }
    .page-container .stats-grid .stat-card.kt-trip .card-ico { background: #dbeafe; color: #1d4ed8; box-shadow: none; }
}

/* ===== REKAP HISTORI ===== */
.rk-panel { border: 1.5px solid #60a5fa; border-radius: 14px; overflow: hidden; background: #fff; box-shadow: 0 14px 34px -20px rgba(37, 99, 235, 0.55); }
.rk-banner {
    display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;
    padding: 16px 22px; color: #fff; background: linear-gradient(90deg, #1e3a8a 0%, #1d4ed8 60%, #3b82f6 100%);
}
.rk-banner h3 { margin: 0; font-size: 1.4rem; font-weight: 800; letter-spacing: -0.01em; }
.rk-banner p { margin: 3px 0 0; font-size: 0.92rem; font-weight: 600; }
.rk-banner-kanan { text-align: right; }
.rk-banner-kanan p { font-size: 0.78rem; opacity: 0.92; }
.rk-status { display: inline-block; padding: 5px 16px; border-radius: 999px; font-weight: 800; font-size: 0.9rem; color: #fff; box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.55); }
.st-untung { background: #16a34a; }
.st-tipis  { background: #d97706; }
.st-rugi   { background: #dc2626; }
.st-nol    { background: #64748b; }

.rk-isi { padding: 16px; display: flex; flex-direction: column; gap: 16px; background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 100%); }
.rk-row { min-width: 0; }

/* A. Persamaan */
.rk-persamaan { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(0, 1fr); align-items: center; gap: 12px; }
.rk-op { font-size: 2rem; font-weight: 800; color: #64748b; line-height: 1; }
.rk-kpi { border-radius: 14px; padding: 14px 18px; color: #fff; display: flex; flex-direction: column; gap: 3px; min-width: 0; box-shadow: 0 10px 18px -10px rgba(15, 23, 42, 0.45); }
.rk-kpi-label { font-size: 0.85rem; font-weight: 700; opacity: 0.95; }
.rk-kpi strong { font-size: 1.5rem; font-weight: 800; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.rk-kpi small { font-size: 0.75rem; font-weight: 600; opacity: 0.92; line-height: 1.35; }
.k-pend   { background: linear-gradient(135deg, #1d4ed8, #3b82f6); }
.k-servis { background: linear-gradient(135deg, #c2410c, #fb923c); }
.k-untung { background: linear-gradient(135deg, #166534, #22c55e); }
.k-rugi   { background: linear-gradient(135deg, #991b1b, #ef4444); }

/* B. Batang tegak + info */
.rk-dua { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr); gap: 16px; }
.rk-dua.rk-bawah { grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); }
.chart-box { background: #f1f5fa; border: 1px solid #d6e4f7; border-radius: 10px; padding: 12px 14px; min-width: 0; }
.chart-title { text-align: center; font-weight: 800; font-size: 0.92rem; color: #1e3a8a; margin-bottom: 10px; }
.chart-kosong { text-align: center; color: var(--muted); font-size: 0.82rem; padding: 12px 0; }

.vsvg { display: block; width: 100%; height: auto; }
.vsvg-cetak { display: none; }
.chart-vertikal { display: flex; flex-direction: column; justify-content: center; }
.c-pend   { background: #2563eb; }
.c-servis { background: #ea580c; }
.c-bersih { background: #16a34a; }
.c-bersih.c-neg { background: #dc2626; }
.vbar-legend { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; margin-top: 10px; font-size: 0.78rem; font-weight: 600; color: #475569; }
.legend-item { display: inline-flex; align-items: center; gap: 6px; }
.legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 2px; }

.rk-wawasan { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
.rk-info { background: #fff; border: 1px solid #d6e4f7; border-left: 5px solid #94a3b8; border-radius: 10px; padding: 12px 14px; display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.rk-info.i-hijau  { border-left-color: #16a34a; }
.rk-info.i-kuning { border-left-color: #d97706; }
.rk-info.i-merah  { border-left-color: #dc2626; }
.rk-info.i-biru   { border-left-color: #2563eb; }
.rk-info-label { font-size: 0.78rem; font-weight: 700; color: #475569; }
.rk-info strong { font-size: 1.3rem; font-weight: 800; color: #0f172a; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.i-hijau strong  { color: #15803d; }
.i-kuning strong { color: #b45309; }
.i-merah strong  { color: #b91c1c; }
.i-biru strong   { color: #1d4ed8; }
.rk-info small { font-size: 0.74rem; color: #64748b; font-weight: 600; line-height: 1.35; }
.rk-gauge { height: 8px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
.rk-gauge i { display: block; height: 100%; border-radius: 999px; background: #16a34a; transition: width 0.4s ease; }
.i-kuning .rk-gauge i { background: #d97706; }
.i-merah .rk-gauge i { background: #dc2626; }

/* C. Tabel + grafik mendatar */
.rk-kiri { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.rk-kanan { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.rk-sorot { display: flex; gap: 10px; flex-wrap: wrap; }
.rk-chip-sorot { flex: 1; min-width: 160px; border-radius: 10px; padding: 9px 12px; font-size: 0.76rem; font-weight: 700; border: 1px solid; }
.rk-chip-sorot b { display: block; font-size: 0.86rem; font-weight: 800; margin-top: 2px; }
.sorot-baik   { background: #dcfce7; border-color: #86efac; color: #166534; }
.sorot-rendah { background: #fef3c7; border-color: #fcd34d; color: #92400e; }
.sorot-rugi   { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

.rk-tbl { background: #fff; border: 1.5px solid #60a5fa; border-radius: 10px; overflow-x: auto; }
.rk-tbl table { width: 100%; border-collapse: collapse; min-width: 520px; }
.rk-tbl th { font-size: 0.74rem; font-weight: 800; padding: 9px 10px; text-align: right; white-space: nowrap; color: #1e3a8a; background: linear-gradient(180deg, #e6efff, #cfe0ff); border-bottom: 2px solid #3b82f6; }
.rk-tbl td { font-size: 0.82rem; padding: 8px 10px; text-align: right; white-space: nowrap; border-bottom: 1px solid #e2e8f0; font-variant-numeric: tabular-nums; color: #0f172a; }
.rk-tbl th:first-child, .rk-tbl td:first-child { text-align: left; }
.rk-tbl tbody tr:nth-child(even) td { background: #f6f9fd; }
.rk-tbl tfoot td { font-weight: 800; background: #eaf2ff; border-top: 2px solid #3b82f6; border-bottom: none; }
.rk-nama { font-weight: 700; }
.rk-nama small { display: block; font-size: 0.68rem; font-weight: 600; color: #64748b; }
.t-pend   { color: #1d4ed8 !important; font-weight: 700; }
.t-servis { color: #c2410c !important; font-weight: 700; }
.t-untung { color: #15803d !important; font-weight: 800; }
.t-rugi   { color: #b91c1c !important; font-weight: 800; }
.rk-badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.7rem; font-weight: 800; color: #fff; }
.rk-kosong { text-align: center !important; color: var(--muted); padding: 14px 8px !important; }

.hbar-row { display: flex; align-items: center; gap: 10px; margin-bottom: 7px; }
.hbar-name { width: 84px; flex-shrink: 0; text-align: right; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.hbar-track {
    flex: 1; display: flex; align-items: center; gap: 8px; min-width: 0; border-left: 2px solid #94a3b8; padding: 2px 0;
    background-image: repeating-linear-gradient(90deg, transparent 0, transparent calc(20% - 1px), #dbe4f0 calc(20% - 1px), #dbe4f0 20%);
}
.hbar-fill { height: 22px; border-radius: 0 4px 4px 0; transition: width 0.4s ease; flex-shrink: 0; display: flex; align-items: center; justify-content: flex-end; box-sizing: border-box; background: #94a3b8; }
.hbar-fill.dalam { padding-right: 8px; }
.hbar-fill.h-pend   { background: #2563eb; }
.hbar-fill.h-servis { background: #ea580c; }
.hbar-fill.h-bersih { background: #16a34a; }
.hbar-fill.neg      { background: #dc2626; }
.hbar-val { font-size: 0.74rem; font-weight: 800; color: #0f172a; white-space: nowrap; }
.hbar-fill .hbar-val { color: #fff; }

/* A2. Tiga tabel gaya Excel */
.rk-tiga { background: #fff; border: 1px solid #d6e4f7; border-radius: 12px; padding: 14px 16px; }
.rk-tiga-judul { text-align: center; font-weight: 800; font-size: 0.95rem; color: #1e3a8a; margin-bottom: 12px; }
.rk-flow { display: grid; grid-template-columns: minmax(0, 1fr) 40px minmax(0, 1fr); align-items: center; max-width: 960px; margin: 0 auto; }
.rk-tabelkolom { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.rk-untung { min-width: 0; margin-left: 18px; }
.rk-join { align-self: stretch; margin: 28px 0; border: 3px solid #1e293b; border-left: none; position: relative; }
.rk-join::after { content: ''; position: absolute; left: 100%; top: 50%; width: 18px; margin-top: -1.5px; border-top: 3px solid #1e293b; }
.rk-tbl2 { background: #fff; border: 1.5px solid #334155; border-radius: 3px; overflow: hidden; }
.rk-tbl2-judul { text-align: center; font-weight: 800; font-size: 0.95rem; padding: 6px 8px; color: #12395c; background: linear-gradient(180deg, #c3dcef, #9ec5e2); border-bottom: 1px solid #334155; }
.rk-tbl2 table { width: 100%; border-collapse: collapse; }
.rk-tbl2 th { font-size: 0.84rem; font-weight: 800; padding: 5px 10px; text-align: left; color: #0f172a; background: #f5f8fc; border-bottom: 1px solid #334155; }
.rk-tbl2 td { font-size: 0.88rem; padding: 5px 10px; border-bottom: 1px solid #cbd5e1; color: #0f172a; font-weight: 600; }
.rk-tbl2 th + th, .rk-tbl2 td + td { border-left: 1px solid #cbd5e1; }
.rk-tbl2 tbody tr:nth-child(even) td { background: #f8fafd; }
.rk-tbl2 tfoot td { font-weight: 800; background: #eaf2fb; border-top: 2px solid #334155; border-bottom: none; }
.rk-tbl2 .rk-nom { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
.rk-tbl2 td.rk-nom { font-weight: 800; }
@media (max-width: 700px) {
    .rk-flow { grid-template-columns: minmax(0, 1fr); gap: 16px; }
    .rk-join { display: none; }
    .rk-untung { margin-left: 0; }
}

/* D. Cara membaca */
.rk-catatan { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; padding: 10px 14px; border-radius: 10px; background: #e8f1ff; border: 1px solid #bfdbfe; font-size: 0.76rem; font-weight: 600; color: #1e3a8a; }
.rk-catatan-teks { color: #475569; }

@media (max-width: 1100px) {
    .rk-dua, .rk-dua.rk-bawah { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 800px) {
    .rk-persamaan { grid-template-columns: minmax(0, 1fr); }
    .rk-op { text-align: center; font-size: 1.5rem; }
}
@media (max-width: 600px) {
    .rk-wawasan { grid-template-columns: minmax(0, 1fr); }
}

@media print {
    .page-container .rk-panel { border-radius: 6px !important; margin: 0 0 10px !important; overflow: visible !important; }
    .page-container .rk-banner { display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; justify-content: space-between !important; align-items: center !important; gap: 10px !important; padding: 8px 14px !important; border-radius: 5px 5px 0 0 !important; }
    .page-container .rk-banner h3 { font-size: 13pt !important; line-height: 1.15 !important; }
    .page-container .rk-banner p { margin: 0 !important; font-size: 8.5pt !important; }
    .page-container .rk-banner-kanan { display: flex !important; flex-direction: row !important; align-items: center !important; gap: 8px !important; text-align: right !important; }
    .page-container .rk-banner-kanan p { font-size: 7.5pt !important; white-space: nowrap !important; }
    .page-container .rk-status { font-size: 8.5pt !important; padding: 3px 12px !important; box-shadow: none !important; }
    .page-container .rk-isi { display: flex !important; flex-direction: column !important; padding: 8px !important; gap: 8px !important; }
    .page-container .rk-row { break-inside: avoid !important; page-break-inside: avoid !important; }

    .page-container .rk-persamaan { display: grid !important; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(0, 1fr) !important; gap: 6px !important; }
    .page-container .rk-op { font-size: 15pt !important; }
    .page-container .rk-kpi { padding: 7px 11px !important; border-radius: 7px !important; gap: 1px !important; box-shadow: none !important; }
    .page-container .rk-kpi-label { font-size: 8pt !important; }
    .page-container .rk-kpi strong { font-size: 13pt !important; }
    .page-container .rk-kpi small { font-size: 7pt !important; }

    /* Tiga tabel gaya Excel */
    .page-container .rk-tiga { padding: 8px 10px !important; border-radius: 6px !important; }
    .page-container .rk-tiga-judul { font-size: 9pt !important; margin-bottom: 6px !important; }
    .page-container .rk-flow { display: grid !important; grid-template-columns: minmax(0, 1fr) 32px minmax(0, 1fr) !important; max-width: none !important; }
    .page-container .rk-tabelkolom { gap: 10px !important; }
    .page-container .rk-untung { margin-left: 14px !important; }
    .page-container .rk-join { margin: 18px 0 !important; border-width: 2px !important; }
    .page-container .rk-join::after { width: 14px !important; border-top-width: 2px !important; margin-top: -1px !important; }
    .page-container .rk-tbl2-judul { font-size: 8.5pt !important; padding: 3px 6px !important; }
    .page-container .rk-tbl2 th { font-size: 7.5pt !important; padding: 2px 7px !important; }
    .page-container .rk-tbl2 td { font-size: 8pt !important; padding: 2px 7px !important; }

    .page-container .rk-dua { display: grid !important; grid-template-columns: minmax(0, 1fr) minmax(0, 1.6fr) !important; gap: 8px !important; }
    .page-container .rk-wawasan { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 6px !important; }
    .page-container .rk-info { padding: 5px 9px !important; gap: 1px !important; }
    .page-container .rk-info-label { font-size: 7.5pt !important; }
    .page-container .rk-info strong { font-size: 11pt !important; }
    .page-container .rk-info small { font-size: 6.5pt !important; line-height: 1.25 !important; }
    .page-container .rk-gauge { height: 6px !important; }

    .page-container .chart-box { padding: 6px 8px !important; }
    .page-container .chart-title { font-size: 8.5pt !important; margin-bottom: 4px !important; }
    .page-container .vsvg-layar { display: none !important; }
    .page-container .vsvg-cetak { display: block !important; width: 100% !important; height: auto !important; }
    .page-container .vbar-legend { margin-top: 4px !important; gap: 10px !important; }
    .page-container .legend-item { font-size: 7pt !important; }

    /* Bagian bawah: tabel selebar halaman, tiga grafik berjajar. Pindah halaman hanya antar-bagian. */
    /* Urutan cetak: rumus, analisa, tabel per armada | tiga tabel Excel, grafik batang, keterangan warna */
    .page-container .rk-persamaan { order: 1; }
    .page-container .rk-dua:not(.rk-bawah) { order: 2; }
    .page-container .rk-bawah .rk-kiri { order: 3; }
    .page-container .rk-tiga { order: 4; }
    .page-container .rk-bawah .rk-kanan { order: 5; }
    .page-container .rk-catatan { order: 6; }
    .page-container .rk-dua.rk-bawah { display: contents !important; }
    .page-container .rk-bawah .rk-kiri { display: flex !important; flex-direction: column !important; gap: 5px !important; margin: 0 !important; break-inside: auto !important; page-break-inside: auto !important; }
    .page-container .rk-bawah .rk-kanan { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 8px !important; break-inside: avoid !important; page-break-inside: avoid !important; }
    .page-container .hbar-name { font-size: 6.5pt !important; width: 54px !important; }
    .page-container .hbar-val { font-size: 6.5pt !important; }
    .page-container .hbar-fill { height: 11px !important; }
    .page-container .hbar-row { margin-bottom: 2px !important; gap: 6px !important; }

    .page-container .rk-sorot { display: flex !important; gap: 6px !important; }
    .page-container .rk-chip-sorot { padding: 3px 8px !important; font-size: 7pt !important; min-width: 0 !important; }
    .page-container .rk-chip-sorot b { font-size: 7.5pt !important; margin: 0 !important; }
    .page-container .rk-tbl { overflow: visible !important; }
    .page-container .rk-tbl table { min-width: 0 !important; }
    .page-container .rk-tbl th { font-size: 7pt !important; padding: 3px 5px !important; }
    .page-container .rk-tbl td { font-size: 7.5pt !important; padding: 3px 5px !important; }
    .page-container .rk-nama small { display: inline !important; font-size: 6pt !important; margin-left: 6px !important; }
    .page-container .rk-badge { font-size: 6.5pt !important; padding: 1px 6px !important; }
    .page-container .rk-catatan { padding: 4px 8px !important; font-size: 7pt !important; gap: 4px 12px !important; break-inside: avoid !important; }
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .btn-primary, .btn-secondary, .month-chip, .filter-card, .filter-field select,
    .stats-grid .stat-card, .stats-grid .stat-card::after, .stats-grid .card-ico,
    .history-table tbody tr, .badge-nopol, .chip, .footer-note, .footer-note .ico,
    .vbar, .hbar-fill {
        transition: none !important;
        transform: none !important;
    }
}

/* ===== CETAK (BERWARNA) ===== */
@media print {
    .no-print { display: none !important; }

    /* Paksa warna latar ikut tercetak */
    .page-container, .page-container * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    .page-container { max-width: none !important; width: 100% !important; padding: 0 !important; background: #fff !important; min-height: 0; }

    /* Kop berwarna */
    .print-kop {
        display: flex; justify-content: space-between; align-items: flex-end; gap: 16px;
        background: #1d4ed8; color: #fff;
        border-bottom: 3px solid #f59e0b; border-radius: 6px 6px 0 0;
        padding: 10px 14px; margin-bottom: 10px;
    }
    .print-kop h2 { margin: 0; font-size: 14pt; font-weight: 800; letter-spacing: 0.04em; color: #fff; }
    .print-kop p { margin: 2px 0 0; font-size: 8pt; color: #dbeafe; }
    .print-kop p strong { color: #fff; }
    .print-kop-right { text-align: right; }

    /* Kartu ringkasan berwarna */
    .stats-grid { grid-template-columns: repeat(6, 1fr); gap: 6px; margin-bottom: 10px; }
    .stat-card { padding: 6px 8px; box-shadow: none !important; break-inside: avoid; border-left-width: 3px; gap: 3px; }
    .card-head { gap: 5px; }
    .card-ico { width: 14px; height: 14px; border-radius: 4px; }
    .card-ico svg { width: 9px; height: 9px; }
    .stat-value { font-size: 9pt; }
    .stat-label, .stat-sub { font-size: 6.5pt; }

    /* Tabel berwarna */
    .main-card { box-shadow: none; border: none; background: #fff; padding: 0; gap: 12px; }
    .table-wrapper { break-inside: auto; box-shadow: none; }
    .table-responsive { overflow: visible; }
    .history-table, .table-rekap, .table-trip, .table-servis { min-width: 0; }
    .history-table thead th, .history-table td, .history-table tfoot td { padding: 4px 6px; font-size: 7pt; white-space: normal; }
    .history-table thead { display: table-header-group; }
    .history-table tr { break-inside: avoid; }
    .table-title { padding: 6px 10px; font-size: 8.5pt; }

    /* ---- Warna cetak dengan !important ----
       Supaya menang atas aturan cetak global aplikasi yang memutihkan latar dan menghitamkan teks/garis. */

    /* Kop */
    .print-kop { background: linear-gradient(90deg, #1e3a8a, #1d4ed8 60%, #3b82f6) !important; color: #fff !important; border-bottom: 3px solid #f59e0b !important; }
    .print-kop h2, .print-kop p strong { color: #fff !important; }
    .print-kop p { color: #dbeafe !important; }

    /* Kartu ringkasan */
    .stat-card { border: 1px solid #cbd5e1 !important; border-left-width: 3px !important; }
    .stat-card.kt-trip   { background: #eef4ff !important; border-color: #93c5fd !important; border-left-color: #2563eb !important; }
    .stat-card.kt-tonase { background: #1d4ed8 !important; border-color: #1d4ed8 !important; border-left-color: #1e3a8a !important; }
    .stat-card.kt-uj     { background: #dc2626 !important; border-color: #dc2626 !important; border-left-color: #b91c1c !important; }
    .stat-card.kt-pend   { background: #15803d !important; border-color: #15803d !important; border-left-color: #166534 !important; }
    .stat-card.kt-servis { background: #d97706 !important; border-color: #d97706 !important; border-left-color: #b45309 !important; }
    .stat-card.kt-bersih { background: #1e3a8a !important; border-color: #1e3a8a !important; border-left-color: #0f1f55 !important; }
    .stat-card.kt-bersih.negatif { background: #9f1239 !important; border-color: #9f1239 !important; border-left-color: #881337 !important; }

    .stat-card.kt-trip .stat-label { color: #475569 !important; }
    .stat-card.kt-trip .stat-sub { color: #475569 !important; }
    .stat-card.kt-trip .stat-value { color: #0f172a !important; }
    .stat-card.kt-tonase .stat-label, .stat-card.kt-uj .stat-label, .stat-card.kt-pend .stat-label,
    .stat-card.kt-servis .stat-label, .stat-card.kt-bersih .stat-label,
    .stat-card.kt-tonase .stat-sub, .stat-card.kt-uj .stat-sub, .stat-card.kt-pend .stat-sub,
    .stat-card.kt-servis .stat-sub, .stat-card.kt-bersih .stat-sub,
    .stat-card.kt-tonase .stat-value, .stat-card.kt-uj .stat-value, .stat-card.kt-pend .stat-value,
    .stat-card.kt-servis .stat-value, .stat-card.kt-bersih .stat-value { color: #fff !important; }
    .stat-card.kt-trip .card-ico { background: #dbeafe !important; color: #1d4ed8 !important; }
    .stat-card.kt-tonase .card-ico, .stat-card.kt-uj .card-ico, .stat-card.kt-pend .card-ico,
    .stat-card.kt-servis .card-ico, .stat-card.kt-bersih .card-ico { background: rgba(255, 255, 255, 0.25) !important; color: #fff !important; }

    /* Tabel */
    .table-wrapper { border: 1.5px solid #60a5fa !important; }
    .table-title { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important; color: #fff !important; }
    .history-table thead th { background: #dbeafe !important; color: #1e3a8a !important; }
    .history-table th, .history-table td { border-color: #93c5fd !important; }
    .table-rekap thead th:nth-child(6), .table-trip thead th:nth-child(8), .table-servis thead th:nth-child(7) { color: #1d4ed8 !important; }
    .table-rekap thead th:nth-child(7), .table-trip thead th:nth-child(9), .table-servis thead th:nth-child(9) { color: #dc2626 !important; }
    .table-rekap thead th:nth-child(8), .table-rekap thead th:nth-child(10), .table-trip thead th:nth-child(11) { color: #16a34a !important; }
    .table-rekap thead th:nth-child(9), .table-servis thead th:nth-child(8) { color: #b45309 !important; }

    .history-table tbody td { background: #ffffff !important; }
    .history-table tbody tr:nth-child(even) td { background: #f5f9ff !important; }

    .history-table tfoot td { background: #dbeafe !important; color: #1e3a8a !important; border-top: 2px solid #60a5fa !important; }
    .history-table tfoot td.text-blue   { color: #1d4ed8 !important; }
    .history-table tfoot td.text-orange { color: #dc2626 !important; }
    .history-table tfoot td.text-red    { color: #dc2626 !important; }
    .history-table tfoot td.text-jasa   { color: #b45309 !important; }
    .history-table tfoot td.text-green  { color: #15803d !important; }

    .link-blue { color: #1d4ed8 !important; }
    .arrow { color: #2563eb !important; }
    .chip { background: #ccfbf1 !important; color: #0f766e !important; border: 1px solid #99f6e4 !important; }
    .badge-nopol { background: #dbeafe !important; color: #1e3a8a !important; border: 1px solid #93c5fd !important; }
    .history-table tbody td.col-sumber { color: #3730a3 !important; }
    .history-table tbody td.text-gray { color: #64748b !important; }

    /* ================= PERAPIAN & KETERBACAAN CETAK ================= */

    /* Tata letak halaman: semua jadi blok biasa supaya tabel bisa lanjut ke halaman berikutnya
       (grid + overflow hidden membuat tabel pertama dipaksa pindah halaman dan halaman 1 jadi kosong) */
    .page-container { overflow: visible !important; min-height: 0 !important; max-width: none !important; width: 100% !important; padding: 0 !important; }
    .main-card { display: block !important; overflow: visible !important; padding: 0 !important; border: none !important; background: #fff !important; box-shadow: none !important; }
    .table-wrapper { overflow: visible !important; margin: 0 0 14px !important; border-radius: 6px !important; }
    .table-wrapper { break-inside: auto; }
    .table-title { break-after: avoid; border-radius: 4px 4px 0 0; }
    .table-responsive { overflow: visible !important; }
    .history-table { width: 100% !important; min-width: 0 !important; }
    .history-table thead { display: table-header-group; }
    .history-table tfoot { display: table-row-group; }
    .history-table tr { break-inside: avoid; }

    /* Kop: warna polos (gradasi bisa rusak saat dicetak) dan teks putih terbaca */
    .print-kop {
        display: flex !important; justify-content: space-between !important; align-items: center !important;
        background: #1e3a8a !important; color: #fff !important; padding: 10px 16px !important;
        border-radius: 6px !important; border-bottom: 4px solid #f59e0b !important; margin-bottom: 10px !important;
    }
    /* Kotak putih di dalam kop (dari aturan global) dibuat transparan agar teks putih terbaca */
    .print-kop > div, .print-kop h2, .print-kop p { background: transparent !important; }
    .print-kop h2 { font-size: 16pt !important; line-height: 1.1; }
    .print-kop p { font-size: 9pt !important; line-height: 1.4; }
    .print-kop-right { text-align: right !important; }

    /* Kartu ringkasan: satu baris enam kartu, tulisan lebih besar */
    .stats-grid { display: grid !important; grid-template-columns: repeat(6, minmax(0, 1fr)) !important; gap: 8px !important; margin-bottom: 14px !important; }
    .stat-card { padding: 8px 10px !important; gap: 4px !important; border-radius: 8px !important; min-width: 0; }
    .stat-label { font-size: 8pt !important; font-weight: 700; }
    .stat-value { font-size: 12pt !important; line-height: 1.15; overflow-wrap: normal !important; }
    .stat-sub { font-size: 7pt !important; }
    .card-ico { width: 16px !important; height: 16px !important; }
    .card-ico svg { width: 10px !important; height: 10px !important; }

    /* Tabel: tulisan lebih besar dan jarak lega */
    .history-table thead th { font-size: 8pt !important; padding: 5px 7px !important; }
    .history-table td, .history-table tfoot td { font-size: 8.5pt !important; padding: 5px 7px !important; line-height: 1.35; }
    .table-title { font-size: 10pt !important; padding: 6px 10px !important; }

    /* Angka uang: rata kanan dan tidak terpotong ke baris baru supaya mudah dibandingkan */
    .history-table th.num, .history-table td.num { text-align: right !important; white-space: nowrap !important; }
    .history-table tfoot td.tfoot-label { text-align: right !important; }
    .link-blue { white-space: nowrap; }

    /* Nama armada di atas, plat nomor di bawahnya */
    .history-table td > .font-bold { display: block; }
    .history-table td > .badge-nopol.gap-left { display: inline-block; margin: 2px 0 0 !important; font-size: 7.5pt !important; padding: 1px 6px !important; }

    /* Teks panjang rata kiri supaya enak dibaca */
    .cell-desc { text-align: left !important; min-width: 0 !important; max-width: none !important; white-space: normal !important; }

    /* Catatan cara membaca di bagian bawah */
    .print-note {
        display: block !important; margin: 6px 0 0 !important; padding: 6px 10px;
        font-size: 8pt; line-height: 1.5; color: #1e3a8a !important;
        background: #eff6ff !important; border: 1px solid #bfdbfe !important; border-radius: 6px;
    }

    /* ---- Tabel naik ke halaman 1 (tidak dipaksa pindah halaman) ---- */
    /* Batalkan semua aturan "jangan dipecah" / "mulai halaman baru" dari aturan global aplikasi */
    .page-container, .stats-grid, .main-card, .table-wrapper, .table-responsive, .history-table, .history-table tbody, .print-kop {
        break-before: auto !important; page-break-before: auto !important;
        break-after: auto !important; page-break-after: auto !important;
    }
    .main-card, .table-wrapper, .table-responsive, .history-table, .history-table tbody {
        break-inside: auto !important; page-break-inside: auto !important;
    }
    .table-title { break-after: avoid !important; page-break-after: avoid !important; }
    .history-table tr { break-inside: avoid !important; page-break-inside: avoid !important; }

    /* Kop dan kartu dipadatkan supaya muat lebih banyak tabel di halaman 1 */
    .print-kop { padding: 7px 14px !important; margin-bottom: 8px !important; }
    .print-kop h2 { font-size: 14pt !important; }
    .print-kop p { font-size: 8pt !important; }
    .stats-grid { margin-bottom: 10px !important; }
    .stat-card { padding: 6px 9px !important; }
    .stat-value { font-size: 11pt !important; }
    .table-wrapper { margin-bottom: 10px !important; }

    /* ---- Gradasi untuk cetak ---- */
    .print-kop { background: linear-gradient(90deg, #1e3a8a, #1d4ed8 60%, #3b82f6) !important; }
    .stat-card.kt-trip   { background: linear-gradient(135deg, #eef4ff, #cfe0ff) !important; }
    .stat-card.kt-tonase { background: linear-gradient(135deg, #1e40af, #3b82f6) !important; }
    .stat-card.kt-uj     { background: linear-gradient(135deg, #b91c1c, #ef4444) !important; }
    .stat-card.kt-pend   { background: linear-gradient(135deg, #166534, #22a559) !important; }
    .stat-card.kt-servis { background: linear-gradient(135deg, #b45309, #f59e0b) !important; }
    .stat-card.kt-bersih { background: linear-gradient(135deg, #0f1f55, #1d4ed8) !important; }
    .stat-card.kt-bersih.negatif { background: linear-gradient(135deg, #881337, #e11d48) !important; }
    .history-table thead th { background: linear-gradient(180deg, #eaf2ff, #cfe0ff) !important; }
    .history-table tfoot td { background: linear-gradient(180deg, #e3eeff, #c3d9fb) !important; }
    .print-note { background: linear-gradient(135deg, #eef5ff, #d6e6ff) !important; }

    /* ---- Tabel hitam putih saat cetak (hemat tinta, jelas saat difotokopi); judul dan baris total tetap berwarna ----
       Selector diulang tiga kali agar menang atas aturan warna per kolom di atas. */
    .page-container.page-container.page-container .table-wrapper {
        border: 1px solid #000 !important; border-radius: 0 !important; box-shadow: none !important; background: #fff !important;
    }
    .page-container.page-container.page-container .table-wrapper * {
        color: #000 !important; background: #fff !important; background-image: none !important;
        border-color: #000 !important; box-shadow: none !important; text-shadow: none !important;
    }
    /* Judul tabel tetap berwarna */
    .page-container.page-container.page-container .table-wrapper .table-title {
        background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important;
        color: #fff !important; font-weight: 800 !important; border-bottom: none !important; border-radius: 0 !important;
    }
    .page-container.page-container.page-container .table-wrapper thead th {
        background: #e5e5e5 !important; font-weight: 800 !important; border-bottom: 1.5px solid #000 !important;
    }
    /* Baris total: warna sama dengan judul tabel (gradasi di baris, bukan per sel, agar tidak belang) */
    .page-container.page-container.page-container .table-wrapper tfoot tr {
        background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6) !important;
    }
    .page-container.page-container.page-container .table-wrapper tfoot td {
        background: transparent !important; color: #fff !important; font-weight: 800 !important;
        border-color: rgba(255, 255, 255, 0.35) !important; border-top: none !important;
    }
    .page-container.page-container.page-container .table-wrapper .badge-nopol,
    .page-container.page-container.page-container .table-wrapper .chip {
        border: 1px solid #000 !important; border-radius: 4px !important; background: #fff !important;
    }

    /* =====================================================================
       REVISI CETAK
       1) Armada / Muatan / Kategori servis: teks biasa tanpa kotak
       2) Kartu ringkasan: warna solid, tanpa gradasi
       3) Kop: warna permanen (tidak hilang saat cetak ulang)
       ===================================================================== */

    /* 1) Tanpa kotak: plat nomor (armada), muatan, dan kategori servis */
    .page-container.page-container.page-container .table-wrapper .badge-nopol,
    .page-container.page-container.page-container .table-wrapper .chip {
        border: none !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
        font-weight: 600 !important;
    }
    .page-container.page-container.page-container .table-wrapper td > .badge-nopol.gap-left {
        display: block !important;
        margin: 2px 0 0 !important;
        font-size: 7.5pt !important;
    }

    /* 2) Kartu ringkasan: warna solid.
       Trik box-shadow inset membuat warna tetap tercetak walau
       opsi "Background graphics" di dialog cetak browser mati/ter-reset. */
    .page-container.page-container.page-container .stats-grid .stat-card.kt-trip {
        background: #dbeafe !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dbeafe !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-tonase {
        background: #1d4ed8 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-uj {
        background: #dc2626 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #dc2626 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-pend {
        background: #15803d !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #15803d !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-servis {
        background: #d97706 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #d97706 !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-bersih {
        background: #1e3a8a !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1e3a8a !important;
    }
    .page-container.page-container.page-container .stats-grid .stat-card.kt-bersih.negatif {
        background: #9f1239 !important; background-image: none !important;
        box-shadow: inset 0 0 0 1000px #9f1239 !important;
    }

    /* 3) Kop: warna biru permanen */
    .page-container.page-container.page-container .print-kop {
        background: #1e3a8a !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1e3a8a !important;
        color: #fff !important;
        border-bottom: 4px solid #f59e0b !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .page-container.page-container.page-container .print-kop * {
        background: transparent !important;
        background-image: none !important;
        box-shadow: none !important;
        color: #fff !important;
    }
    .page-container.page-container.page-container .print-kop p { color: #dbeafe !important; }
    .page-container.page-container.page-container .print-kop p strong { color: #fff !important; }

    /* 4) Rekap Histori: warna tetap tercetak (solid).
       Selector diulang empat kali agar menang atas aturan hitam putih global di atas.
       Trik box-shadow inset menjaga warna tetap tercetak walau "Background graphics" mati. */
    .page-container.page-container.page-container.page-container .rk-banner { background: #1e3a8a !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #1e3a8a !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-banner * { background: transparent !important; background-image: none !important; box-shadow: none !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-banner .rk-status.st-untung { background: #16a34a !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #16a34a !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-badge.st-untung { background: #16a34a !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #16a34a !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-banner .rk-status.st-tipis { background: #d97706 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #d97706 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-badge.st-tipis { background: #d97706 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #d97706 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-banner .rk-status.st-rugi { background: #dc2626 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #dc2626 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-badge.st-rugi { background: #dc2626 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #dc2626 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-banner .rk-status.st-nol { background: #64748b !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #64748b !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-badge.st-nol { background: #64748b !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #64748b !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-kpi.k-pend { background: #1d4ed8 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #1d4ed8 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-kpi.k-servis { background: #ea580c !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #ea580c !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-kpi.k-untung { background: #16a34a !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #16a34a !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-kpi.k-rugi { background: #dc2626 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #dc2626 !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-kpi * { background: transparent !important; background-image: none !important; box-shadow: none !important; color: #fff !important; }
    .page-container.page-container.page-container.page-container .rk-op { color: #475569 !important; }
    .page-container.page-container.page-container.page-container .rk-panel { border: 1px solid #1e3a8a !important; }
    .page-container.page-container.page-container.page-container .rk-info, .page-container.page-container.page-container.page-container .chart-box, .page-container.page-container.page-container.page-container .rk-catatan { border-color: #cbd5e1 !important; }
    .page-container.page-container.page-container.page-container .rk-info.i-hijau { border-left-color: #16a34a !important; }
    .page-container.page-container.page-container.page-container .rk-info.i-kuning { border-left-color: #d97706 !important; }
    .page-container.page-container.page-container.page-container .rk-info.i-merah { border-left-color: #dc2626 !important; }
    .page-container.page-container.page-container.page-container .rk-info.i-biru { border-left-color: #2563eb !important; }
    .page-container.page-container.page-container.page-container .i-hijau strong { color: #15803d !important; }
    .page-container.page-container.page-container.page-container .i-kuning strong { color: #b45309 !important; }
    .page-container.page-container.page-container.page-container .i-merah strong { color: #b91c1c !important; }
    .page-container.page-container.page-container.page-container .i-biru strong { color: #1d4ed8 !important; }
    .page-container.page-container.page-container.page-container .rk-gauge { background: #e2e8f0 !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .rk-gauge i { background: #16a34a !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .i-kuning .rk-gauge i { background: #d97706 !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .i-merah .rk-gauge i { background: #dc2626 !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .rk-tbl { border: 1px solid #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl th { background: #dbe9f5 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #dbe9f5 !important; border-color: #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl tfoot td { background: #e8f1fa !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #e8f1fa !important; border-color: #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl td { border-color: #999 !important; }
    .page-container.page-container.page-container.page-container .t-pend { color: #1d4ed8 !important; }
    .page-container.page-container.page-container.page-container .t-servis { color: #c2410c !important; }
    .page-container.page-container.page-container.page-container .t-untung { color: #15803d !important; }
    .page-container.page-container.page-container.page-container .t-rugi { color: #b91c1c !important; }
    .page-container.page-container.page-container.page-container .rk-chip-sorot.sorot-baik { background: #dcfce7 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #dcfce7 !important; color: #166534 !important; border-color: #86efac !important; }
    .page-container.page-container.page-container.page-container .rk-chip-sorot.sorot-rendah { background: #fef3c7 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #fef3c7 !important; color: #92400e !important; border-color: #fcd34d !important; }
    .page-container.page-container.page-container.page-container .rk-chip-sorot.sorot-rugi { background: #fee2e2 !important; background-image: none !important; box-shadow: inset 0 0 0 1000px #fee2e2 !important; color: #991b1b !important; border-color: #fca5a5 !important; }
    .page-container.page-container.page-container.page-container .c-pend { background: #2563eb !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .c-servis { background: #ea580c !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .c-bersih { background: #16a34a !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .c-bersih.c-neg { background: #dc2626 !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .hbar-fill.h-pend { background: #2563eb !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .hbar-fill.h-servis { background: #ea580c !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .hbar-fill.h-bersih { background: #16a34a !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .hbar-fill.neg { background: #dc2626 !important; background-image: none !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .rk-tiga { border-color: #cbd5e1 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl2 { border: 1px solid #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl2-judul { background: #a9cbe3 !important; box-shadow: inset 0 0 0 1000px #a9cbe3 !important; color: #000 !important; border-color: #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl2 th { background: #eef4fa !important; box-shadow: inset 0 0 0 1000px #eef4fa !important; border-color: #000 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl2 td { border-color: #999 !important; }
    .page-container.page-container.page-container.page-container .rk-tbl2 tfoot td { background: #e3eefa !important; box-shadow: inset 0 0 0 1000px #e3eefa !important; border-color: #000 !important; }
    .page-container.page-container.page-container.page-container .rk-join { border-color: #1e293b !important; }
    .page-container.page-container.page-container.page-container .rk-join::after { border-color: #1e293b !important; }
    .page-container.page-container.page-container.page-container .rk-chip-sorot b { background: transparent !important; box-shadow: none !important; color: inherit !important; }
    .page-container.page-container.page-container.page-container .hbar-fill .hbar-val { color: #fff !important; background: transparent !important; box-shadow: none !important; }
    .page-container.page-container.page-container.page-container .hbar-track, .page-container.page-container.page-container.page-container .vbar-area { border-color: #475569 !important; }
}

/* =====================================================================
   TAMBAHAN: REKAP HISTORI, TAMPILAN UTAMA = CETAK (SAMA PERSIS)
   Tanpa @media screen/print supaya aturan yang sama dipakai di layar dan cetak.
   Susunan:
     baris 1  : Pendapatan - Pengeluaran = Keuntungan
     baris 2  : grafik batang tegak + 4 info analisa
     kolom kiri : chip Paling untung/rendah, tabel per armada, lalu tiga tabel
                  Pendapatan / Pengeluaran / Keuntungan (diperkecil)
     kolom kanan: tiga grafik mendatar ditumpuk
     baris akhir: keterangan warna
   ===================================================================== */
.page-container .rk-panel .rk-isi {
    display: grid !important;
    grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr) !important;
    gap: 8px 10px !important;
    align-items: start;
}
.page-container .rk-panel .rk-isi > .rk-persamaan { grid-column: 1 / -1; grid-row: 1; }
.page-container .rk-panel .rk-isi > .rk-dua:not(.rk-bawah) { grid-column: 1 / -1; grid-row: 2; }
.page-container .rk-panel .rk-isi > .rk-dua.rk-bawah { display: contents !important; }
.page-container .rk-panel .rk-isi .rk-bawah .rk-kiri {
    grid-column: 1; grid-row: 3; order: 0;
    display: flex !important; flex-direction: column !important; gap: 6px !important;
    min-width: 0 !important; margin: 0 !important;
}
.page-container .rk-panel .rk-isi > .rk-tiga { grid-column: 1; grid-row: 4; padding: 6px 8px !important; }
.page-container .rk-panel .rk-isi .rk-bawah .rk-kanan {
    grid-column: 2; grid-row: 3 / span 2; order: 0; align-self: start;
    display: flex !important; flex-direction: column !important; grid-template-columns: none !important;
    gap: 6px !important; min-width: 0 !important;
}
.page-container .rk-panel .rk-isi > .rk-catatan { grid-column: 1 / -1; grid-row: 5; }

/* ----- Grafik batang tegak: pakai gambar yang sama di layar dan cetak ----- */
.page-container .rk-isi .vsvg-layar { display: block !important; width: 100% !important; height: auto !important; max-height: 170px; }
.page-container .rk-isi .vsvg-cetak { display: none !important; }

/* ----- Tabel per armada + chip sorot (ukuran sama di layar dan cetak) ----- */
.page-container .rk-isi .rk-chip-sorot { padding: 3px 9px !important; font-size: 9px !important; min-width: 0 !important; }
.page-container .rk-isi .rk-chip-sorot b { font-size: 10.5px !important; margin: 0 !important; }
.page-container .rk-isi .rk-tbl { overflow-x: auto !important; }
.page-container .rk-isi .rk-tbl table { min-width: 0 !important; }
.page-container .rk-isi .rk-tbl th { font-size: 9.5px !important; padding: 4px 6px !important; }
.page-container .rk-isi .rk-tbl td { font-size: 10px !important; padding: 3px 6px !important; }
.page-container .rk-isi .rk-nama small { display: inline !important; font-size: 8px !important; margin-left: 5px !important; }
.page-container .rk-isi .rk-badge { font-size: 8.5px !important; padding: 1px 7px !important; }

/* ----- Tiga tabel Pendapatan / Pengeluaran / Keuntungan, diperkecil ----- */
.page-container .rk-isi .rk-tiga-judul { font-size: 10.5px !important; margin-bottom: 5px !important; }
.page-container .rk-isi .rk-flow { grid-template-columns: minmax(0, 1fr) 24px minmax(0, 1fr) !important; max-width: none !important; }
.page-container .rk-isi .rk-tabelkolom { gap: 8px !important; }
.page-container .rk-isi .rk-untung { margin-left: 12px !important; }
.page-container .rk-isi .rk-join { margin: 14px 0 !important; border-width: 2px !important; }
.page-container .rk-isi .rk-join::after { width: 12px !important; border-top-width: 2px !important; margin-top: -1px !important; }
.page-container .rk-isi .rk-tbl2-judul { font-size: 10px !important; padding: 2px 6px !important; }
.page-container .rk-isi .rk-tbl2 th { font-size: 9px !important; padding: 1px 6px !important; }
.page-container .rk-isi .rk-tbl2 td { font-size: 9.5px !important; padding: 1px 6px !important; line-height: 1.25; }

/* ----- Tiga grafik mendatar, ukuran sama di layar dan cetak ----- */
.page-container .rk-isi .rk-kanan .chart-box { padding: 6px 9px !important; overflow: hidden; }
.page-container .rk-isi .rk-kanan .chart-title { font-size: 10.5px !important; margin-bottom: 4px !important; }
.page-container .rk-isi .rk-kanan .hbar-row { margin-bottom: 3px !important; gap: 6px !important; }
.page-container .rk-isi .rk-kanan .hbar-name { width: 56px !important; font-size: 8.5px !important; }
.page-container .rk-isi .rk-kanan .hbar-fill { height: 13px !important; }
.page-container .rk-isi .rk-kanan .hbar-fill.dalam { padding-right: 5px !important; }
.page-container .rk-isi .rk-kanan .hbar-val { font-size: 8.5px !important; }
.page-container .rk-isi .rk-kanan .hbar-track { overflow: hidden; }
/* garis bantu di belakang batang tetap tercetak (aturan hitam putih global menghapusnya) */
.page-container.page-container.page-container.page-container.page-container .rk-kanan .hbar-track {
    background: transparent !important;
    background-image: repeating-linear-gradient(90deg, transparent 0, transparent calc(20% - 1px), #dbe4f0 calc(20% - 1px), #dbe4f0 20%) !important;
    border-left: 2px solid #475569 !important;
}
.page-container.page-container.page-container.page-container.page-container .rk-kanan .chart-box {
    background: #f1f5fa !important;
    box-shadow: inset 0 0 0 1000px #f1f5fa !important;
}

/* Layar sempit (HP/tablet kecil): semua ditumpuk. Tidak memengaruhi cetak. */
@media screen and (max-width: 900px) {
    .page-container .rk-panel .rk-isi { grid-template-columns: minmax(0, 1fr) !important; }
    .page-container .rk-panel .rk-isi > .rk-persamaan,
    .page-container .rk-panel .rk-isi > .rk-dua:not(.rk-bawah),
    .page-container .rk-panel .rk-isi .rk-bawah .rk-kiri,
    .page-container .rk-panel .rk-isi > .rk-tiga,
    .page-container .rk-panel .rk-isi .rk-bawah .rk-kanan,
    .page-container .rk-panel .rk-isi > .rk-catatan { grid-column: 1 / -1; grid-row: auto; }
}

/* =====================================================================
   PANJANG BATANG GRAFIK MENDATAR: DIKUNCI SUPAYA CETAK = TAMPILAN UTAMA
   Aturan cetak global aplikasi bisa memaksa lebar elemen menjadi penuh, sehingga batang
   Armada 8 ikut penuh walau nilainya lebih kecil. Aturan di bawah membaca lebar yang
   sudah dihitung di inline style (dibulatkan ke persen) dan menguncinya dengan !important.
   ===================================================================== */
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 2%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 2."] { width: 2% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 3%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 3."] { width: 3% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 4%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 4."] { width: 4% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 5%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 5."] { width: 5% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 6%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 6."] { width: 6% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 7%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 7."] { width: 7% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 8%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 8."] { width: 8% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 9%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 9."] { width: 9% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 10%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 10."] { width: 10% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 11%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 11."] { width: 11% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 12%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 12."] { width: 12% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 13%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 13."] { width: 13% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 14%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 14."] { width: 14% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 15%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 15."] { width: 15% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 16%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 16."] { width: 16% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 17%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 17."] { width: 17% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 18%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 18."] { width: 18% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 19%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 19."] { width: 19% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 20%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 20."] { width: 20% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 21%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 21."] { width: 21% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 22%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 22."] { width: 22% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 23%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 23."] { width: 23% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 24%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 24."] { width: 24% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 25%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 25."] { width: 25% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 26%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 26."] { width: 26% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 27%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 27."] { width: 27% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 28%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 28."] { width: 28% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 29%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 29."] { width: 29% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 30%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 30."] { width: 30% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 31%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 31."] { width: 31% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 32%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 32."] { width: 32% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 33%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 33."] { width: 33% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 34%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 34."] { width: 34% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 35%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 35."] { width: 35% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 36%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 36."] { width: 36% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 37%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 37."] { width: 37% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 38%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 38."] { width: 38% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 39%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 39."] { width: 39% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 40%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 40."] { width: 40% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 41%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 41."] { width: 41% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 42%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 42."] { width: 42% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 43%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 43."] { width: 43% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 44%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 44."] { width: 44% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 45%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 45."] { width: 45% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 46%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 46."] { width: 46% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 47%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 47."] { width: 47% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 48%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 48."] { width: 48% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 49%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 49."] { width: 49% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 50%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 50."] { width: 50% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 51%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 51."] { width: 51% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 52%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 52."] { width: 52% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 53%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 53."] { width: 53% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 54%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 54."] { width: 54% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 55%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 55."] { width: 55% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 56%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 56."] { width: 56% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 57%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 57."] { width: 57% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 58%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 58."] { width: 58% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 59%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 59."] { width: 59% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 60%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 60."] { width: 60% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 61%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 61."] { width: 61% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 62%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 62."] { width: 62% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 63%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 63."] { width: 63% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 64%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 64."] { width: 64% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 65%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 65."] { width: 65% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 66%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 66."] { width: 66% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 67%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 67."] { width: 67% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 68%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 68."] { width: 68% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 69%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 69."] { width: 69% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 70%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 70."] { width: 70% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 71%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 71."] { width: 71% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 72%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 72."] { width: 72% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 73%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 73."] { width: 73% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 74%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 74."] { width: 74% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 75%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 75."] { width: 75% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 76%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 76."] { width: 76% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 77%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 77."] { width: 77% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 78%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 78."] { width: 78% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 79%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 79."] { width: 79% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 80%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 80."] { width: 80% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 81%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 81."] { width: 81% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 82%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 82."] { width: 82% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 83%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 83."] { width: 83% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 84%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 84."] { width: 84% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 85%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 85."] { width: 85% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 86%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 86."] { width: 86% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 87%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 87."] { width: 87% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 88%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 88."] { width: 88% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 89%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 89."] { width: 89% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 90%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 90."] { width: 90% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 91%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 91."] { width: 91% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 92%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 92."] { width: 92% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 93%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 93."] { width: 93% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 94%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 94."] { width: 94% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 95%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 95."] { width: 95% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 96%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 96."] { width: 96% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 97%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 97."] { width: 97% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 98%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 98."] { width: 98% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 99%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 99."] { width: 99% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }
.page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 100%"], .page-container .rk-isi .rk-kanan .hbar-fill[style*="width: 100."] { width: 100% !important; flex: 0 0 auto !important; min-width: 0 !important; max-width: none !important; }

/* =====================================================================
   GARIS TABEL TIPIS & TUNGGAL (tabel per armada dan tiga tabel Excel)
   Satu garis luar tipis + garis tipis antar baris. Tidak ada garis dobel/tebal,
   sama di layar dan cetak. Selector diperkuat agar menang atas aturan cetak
   yang memberi garis hitam pada pembungkus, sel, dan judul sekaligus.
   ===================================================================== */
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 {
    border: 1px solid #475569 !important;
    border-radius: 3px !important;
    overflow-y: hidden !important;
    box-shadow: none !important;
}
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl table,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 table {
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    border: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td {
    border: 0 !important;
    border-bottom: 1px solid #cbd5e1 !important;
}
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 th + th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td + td { border-left: 1px solid #cbd5e1 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl thead th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 thead th { border-bottom: 1px solid #475569 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2-judul { border: 0 !important; border-bottom: 1px solid #475569 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl tfoot td, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 tfoot td { border-top: 1px solid #475569 !important; border-bottom: 0 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl tbody tr:last-child td, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 tbody tr:last-child td { border-bottom: 0 !important; }

/* =====================================================================
   GARIS TABEL BAWAH (Rekap Per Armada, Semua Perjalanan, Semua Servis)
   Judul kolom (No, Armada, dst) disamakan dengan isi tabel: satu garis tipis,
   tidak ada garis tebal/dobel. Sama di layar dan cetak.
   ===================================================================== */
.page-container.page-container.page-container.page-container.page-container .table-wrapper { border: 1px solid #475569 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table { border-collapse: collapse !important; border-spacing: 0 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th,
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td {
    border: 0 !important;
    border-right: 1px solid #cbd5e1 !important;
    border-bottom: 1px solid #cbd5e1 !important;
}
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th:last-child,
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td:last-child { border-right: 0 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th { border-bottom: 1px solid #475569 !important; font-weight: 700 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot td { border-top: 1px solid #475569 !important; border-bottom: 0 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tbody tr:last-child td { border-bottom: 0 !important; }

/* =====================================================================
   SEMUA GARIS DITIPISKAN (layar dan cetak sama)
   Garis luar tabel/kotak: 1px abu; garis dalam: 1px abu sangat muda; garis aksen dikurangi.
   ===================================================================== */
.page-container.page-container.page-container.page-container.page-container .rk-panel { border: 1px solid #94a3b8 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2,
.page-container.page-container.page-container.page-container.page-container .table-wrapper { border: 1px solid #94a3b8 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tiga,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-kanan .chart-box,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-dua .chart-box,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-info,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-catatan { border-width: 1px !important; border-color: #cbd5e1 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-info { border-left-width: 3px !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-chip-sorot { border-width: 1px !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td,
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th, .page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td { border-bottom-color: #e2e8f0 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 th + th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td + td,
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th, .page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td { border-right-color: #e2e8f0 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 th + th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td + td { border-left-color: #e2e8f0 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl thead th, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 thead th,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl tfoot td, .page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 tfoot td,
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2-judul,
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th { border-color: #94a3b8 !important; }
.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot td { border-top-color: #94a3b8 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-join { border-width: 1px !important; border-color: #64748b !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-join::after { border-top-width: 1px !important; border-color: #64748b !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-kanan .hbar-track { border-left-width: 1px !important; border-left-color: #94a3b8 !important; }
.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-kanan .hbar-name { width: 64px !important; }

/* =====================================================================
   PERBAIKAN: HALAMAN CETAK TERPISAH + GARIS TABEL TIPIS
   - Bagian bawah Rekap Histori (tabel per armada, tiga tabel sopir, tiga grafik
     mendatar, keterangan warna) dicetak di kertas sendiri (halaman 2)
   - Tabel Rekap Per Armada / Semua Perjalanan / Semua Servis mulai di kertas baru
   - Garis tepi tabel tipis dan tunggal (tidak dobel)
   ===================================================================== */

/* Layar: Rekap Histori tetap tampil paling atas walau di DOM diletakkan di bawah (untuk urutan cetak) */
@media screen { .main-card > .rk-panel { order: -1; } }

/* Layar: blok bawah menempel rapi di bawah blok atas */
.page-container .rk-panel .rk-isi.rk-isi-hal2 { padding-top: 0; }

/* Susunan grid blok bawah (baris 1-3 karena sudah dipisah dari blok atas) */
.page-container .rk-panel .rk-isi.rk-isi-hal2 .rk-bawah .rk-kiri { grid-column: 1; grid-row: 1; }
.page-container .rk-panel .rk-isi.rk-isi-hal2 > .rk-tiga        { grid-column: 1; grid-row: 2; }
.page-container .rk-panel .rk-isi.rk-isi-hal2 .rk-bawah .rk-kanan { grid-column: 2; grid-row: 1 / span 2; }
.page-container .rk-panel .rk-isi.rk-isi-hal2 > .rk-catatan     { grid-column: 1 / -1; grid-row: 3; }

@media screen and (max-width: 900px) {
    .page-container .rk-panel .rk-isi.rk-isi-hal2 .rk-bawah .rk-kiri,
    .page-container .rk-panel .rk-isi.rk-isi-hal2 > .rk-tiga,
    .page-container .rk-panel .rk-isi.rk-isi-hal2 .rk-bawah .rk-kanan,
    .page-container .rk-panel .rk-isi.rk-isi-hal2 > .rk-catatan { grid-column: 1 / -1; grid-row: auto; }
}

/* Garis tabel tipis: satu garis luar saja, garis dalam abu muda */
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper {
    border: 0.5pt solid #94a3b8 !important;
    border-radius: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .table-responsive,
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .table-title {
    border: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table {
    border: 0 !important;
    outline: 0 !important;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th,
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td {
    border: 0 !important;
    border-right: 0.5pt solid #d5dde8 !important;
    border-bottom: 0.5pt solid #d5dde8 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table th:last-child,
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table td:last-child {
    border-right: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th {
    border-bottom: 0.5pt solid #94a3b8 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tbody tr:last-child td {
    border-bottom: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot tr,
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot {
    border: 0 !important;
}
.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot td {
    border-top: 0.5pt solid #94a3b8 !important;
    border-bottom: 0 !important;
}

@media print {
    /* Halaman 2: bagian bawah Rekap Histori dicetak di kertas sendiri */
    .page-container.page-container.page-container .rk-panel .rk-isi.rk-isi-hal2 {
        break-before: page !important;
        page-break-before: always !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    /* Rekap Histori (gambar 1 dan 2) dicetak di kertas sendiri, setelah semua tabel */
    .page-container.page-container.page-container .rk-panel {
        break-before: page !important;
        page-break-before: always !important;
    }

    /* Baris total berwarna biru: garis dalamnya putih tipis */
    .page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot td {
        border-top: 0 !important;
        border-right: 0.5pt solid rgba(255, 255, 255, 0.45) !important;
    }
    .page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table tfoot td:last-child {
        border-right: 0 !important;
    }
}

/* =====================================================================
   ANGKA DI TABEL REKAP HISTORI: SEMUA HITAM (layar dan cetak)
   Berlaku untuk tabel per armada dan tiga tabel per sopir, termasuk baris Total.
   Badge status (Untung / Rugi / dst) tidak diubah.
   ===================================================================== */
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td.t-pend,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td.t-servis,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td.t-untung,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl td.t-rugi,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td.rk-nom,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td.t-pend,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td.t-servis,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td.t-untung,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 td.t-rugi,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl tfoot td,
.page-container.page-container.page-container.page-container.page-container.page-container .rk-isi .rk-tbl2 tfoot td {
    color: #000 !important;
}
/* Kartu analisa terakhir melebar penuh bila jumlahnya ganjil (tidak ada kotak kosong) */
.page-container .rk-wawasan .rk-info:last-child:nth-child(odd) { grid-column: 1 / -1; }
/* =====================================================================
   CETAK: JUDUL KOLOM TABEL (No, Armada, Sopir Tetap, dst) = BIRU, TEKS PUTIH
   Hanya thead di 3 tabel (Rekap Per Armada, Semua Perjalanan, Semua Servis).
   Isi tabel tetap hitam putih. Taruh PALING AKHIR.
   Trik box-shadow inset menjaga warna tetap tercetak walau
   "Background graphics" di dialog cetak mati.
   ===================================================================== */
@media print {

    .page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th,
    .page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th.num {
        background-color: #1d4ed8 !important;
        background-image: none !important;
        box-shadow: inset 0 0 0 1000px #1d4ed8 !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        text-align: center !important;
        border-right: 0.5pt solid rgba(255, 255, 255, 0.45) !important;
        border-bottom: 0.5pt solid #1e3a8a !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Sel terakhir: tanpa garis kanan */
    .page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th:last-child {
        border-right: 0 !important;
    }
}
/* =====================================================================
   CETAK: GARIS PEMBATAS ANTARA BAR JUDUL TABEL DAN JUDUL KOLOM
   Berlaku untuk 3 tabel: Rekap Per Armada, Semua Perjalanan, Semua Servis.
   Taruh PALING AKHIR.
   ===================================================================== */
@media print {

    /* Garis di bawah bar judul tabel */
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .table-title {
        border-bottom: 1pt solid rgba(255, 255, 255, 0.75) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Garis di atas judul kolom (cadangan, supaya garis tetap tampak walau tabel pindah halaman) */
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th {
        border-top: 1pt solid rgba(255, 255, 255, 0.75) !important;
    }

    /* Garis pemisah antar judul kolom tetap terlihat */
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table thead th:not(:last-child) {
        border-right: 0.75pt solid rgba(255, 255, 255, 0.75) !important;
    }
}
/* =====================================================================
   CETAK: KOLOM RITASE (Rekap Per Armada) = RATA TENGAH
   Taruh PALING AKHIR.
   ===================================================================== */
@media print {

    /* Isi kolom Ritase (kolom ke-4) */
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table.table-rekap tbody td:nth-child(4),
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table.table-rekap tbody td.num:nth-child(4) {
        text-align: center !important;
    }

    /* Angka total Ritase di baris Total.
       Kolom ke-4 di baris total adalah Ritase karena label "Total" memakai colspan 3 */
    .page-container.page-container.page-container.page-container.page-container.page-container.page-container .table-wrapper .history-table.table-rekap tfoot td:nth-child(2) {
        text-align: center !important;
    }
}
</style>