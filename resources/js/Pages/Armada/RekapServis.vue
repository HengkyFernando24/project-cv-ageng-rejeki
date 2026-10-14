<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Rekap Servis Kendaraan</h1>
                <p>Catatan perawatan, perbaikan, dan suku cadang dalam satu tempat.</p>
            </div>

            <!-- Pencarian supir / plat -->
            <div class="search-box" ref="searchRef">
                <div class="search-field" :class="{ 'is-focus': searchOpen }">
                    <svg class="ico search-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input
                        ref="searchInput"
                        type="text"
                        v-model="searchQuery"
                        placeholder="Cari nama supir atau plat nomor"
                        autocomplete="off"
                        @focus="searchOpen = true"
                        @input="activeIndex = 0; searchOpen = true"
                        @keydown.down.prevent="geserPilihan(1)"
                        @keydown.up.prevent="geserPilihan(-1)"
                        @keydown.enter.prevent="pilihDenganEnter"
                        @keydown.esc="tutupSearch"
                    />
                    <button v-if="searchQuery" class="search-clear" @click="bersihkanSearch" aria-label="Hapus pencarian">&times;</button>
                    <kbd v-else class="search-kbd">Ctrl K</kbd>
                </div>

                <div v-if="searchOpen && searchQuery.trim()" class="search-results" role="listbox">
                    <button
                        v-for="(a, i) in hasilCari"
                        :key="a.plat_nomor"
                        class="search-item"
                        :class="{ active: i === activeIndex }"
                        role="option"
                        @mousedown.prevent="pilihArmada(a)"
                        @mouseenter="activeIndex = i"
                    >
                        <span class="search-avatar">{{ (a.nama_sopir || '?').trim().charAt(0).toUpperCase() }}</span>
                        <span class="search-info">
                            <span class="search-name">
                                <template v-for="(part, k) in pecah(a.nama_sopir)" :key="k"><mark v-if="part.hit">{{ part.t }}</mark><template v-else>{{ part.t }}</template></template>
                            </span>
                            <span class="search-meta">{{ a.nama_armada }}</span>
                        </span>
                        <span class="badge-nopol">
                            <template v-for="(part, k) in pecah(a.plat_nomor)" :key="k"><mark v-if="part.hit">{{ part.t }}</mark><template v-else>{{ part.t }}</template></template>
                        </span>
                    </button>
                    <div v-if="hasilCari.length === 0" class="search-empty">
                        Tidak ada supir atau plat yang cocok dengan "{{ searchQuery }}".
                    </div>
                </div>
            </div>
        </header>

        <!-- Ringkasan -->
        <p class="stats-caption">Ringkasan untuk <strong>{{ labelPeriode }}</strong></p>
        <section class="stats-grid">
            <div class="stat-card stat-servis">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    </span>
                    <span class="stat-label">Jumlah servis</span>
                </div>
                <strong class="stat-value">{{ ringkas.jumlah }}</strong>
            </div>
            <div class="stat-card stat-barang">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                    </span>
                    <span class="stat-label">Total harga barang</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.barang) }}</strong>
            </div>
            <div class="stat-card stat-jasa">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>
                    </span>
                    <span class="stat-label">Total tarif jasa</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.jasa) }}</strong>
            </div>
            <div class="stat-card stat-green">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/></svg>
                    </span>
                    <span class="stat-label">Total biaya servis</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.total) }}</strong>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>Servis {{ armadaSekarang.nama_armada }}</h2>
                        <span class="badge-blue">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            Servis {{ armadaSekarang.nama_armada }} - Sopir: {{ armadaSekarang.nama_sopir }} ({{ armadaSekarang.plat_nomor || '' }})
                        </span>
                    </div>
                    <p class="subtitle">Riwayat servis dan perbaikan khusus mobil dan sopir penanggung jawab tetap ini.</p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah servis
                </button>
            </div>

            <!-- Filter periode: tahun + bulan -->
            <div class="filter-bar">
                <div class="filter-year">
                    <label for="filter-tahun">Tahun</label>
                    <div class="select-row">
                        <select id="filter-tahun" v-model.number="filterTahun">
                            <option v-for="t in tahunTersedia" :key="t" :value="t">{{ t }}</option>
                        </select>
                        <button type="button" class="btn-manage" title="Tambah atau hapus pilihan tahun" @click="showKelolaTahun = true">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                            Kelola
                        </button>
                    </div>
                </div>
                <div class="month-chips" role="group" aria-label="Pilih bulan">
                    <button
                        type="button"
                        class="month-chip"
                        :class="{ active: filterBulan === 0 }"
                        @click="filterBulan = 0"
                    >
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

            <div class="filter-sub">
                <p class="filter-info">
                    Menampilkan <strong>{{ dataTampil.length }}</strong> servis pada <strong>{{ labelPeriode }}</strong>,
                    diurutkan dari tanggal terlama di atas sampai terbaru di bawah.
                </p>
                <div class="row-search">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input type="text" v-model="cari" placeholder="Cari deskripsi atau kategori servis" />
                    <button v-if="cari" type="button" class="search-clear" @click="cari = ''" aria-label="Hapus pencarian">&times;</button>
                </div>
            </div>

            <div class="table-wrapper">
                <div class="table-title">
                    Rekap servis {{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }} · {{ labelPeriode }}
                </div>
                <div class="table-responsive" ref="tabelRef">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Nopol</th>
                                <th>Kategori</th>
                                <th>Deskripsi / perbaikan</th>
                                <th class="num">Harga barang</th>
                                <th class="num">Tarif jasa</th>
                                <th class="num">Total biaya</th>
                                <th>Keterangan</th>
                                <th class="sticky-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataTampil" :key="item.id" :data-id="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ namaSopirDari(item) }}</td>
                                <td><span class="badge-nopol">{{ item.nopol }}</span></td>
                                <td><span class="chip">{{ item.kategori }}</span></td>
                                <td class="cell-desc">{{ item.deskripsi }}</td>
                                <td class="font-bold num">{{ formatRupiah(item.harga_barang) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.tarif_jasa) }}</td>
                                <td class="font-bold text-green num">{{ formatRupiah(item.total) }}</td>
                                <td>{{ item.keterangan || '-' }}</td>
                                <td class="sticky-col">
                                    <div class="action-buttons">
                                        <button class="btn-edit-sm" @click="bukaModalEdit(item)">Edit</button>
                                        <button class="btn-delete-sm" @click="konfirmasiHapus(item.id)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="dataTampil.length === 0 && siapTampil">
                                <td colspan="11" class="empty-state">
                                    <template v-if="dataServis.length === 0">
                                        Belum ada catatan servis untuk armada ini. Klik "Tambah servis" untuk mencatat yang pertama.
                                    </template>
                                    <template v-else-if="cari.trim()">
                                        Tidak ada servis yang cocok dengan "{{ cari }}" pada {{ labelPeriode }}.
                                    </template>
                                    <template v-else>
                                        Belum ada servis pada {{ labelPeriode }}. Pilih bulan lain di atas, atau klik "Tambah servis".
                                    </template>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataTampil.length > 0">
                            <tr>
                                <td colspan="6" class="tfoot-label">Total {{ cari.trim() ? 'hasil pencarian' : labelPeriode }}</td>
                                <td class="num">{{ formatRupiah(totalTampil.barang) }}</td>
                                <td class="num text-orange">{{ formatRupiah(totalTampil.jasa) }}</td>
                                <td class="num text-green">{{ formatRupiah(totalTampil.total) }}</td>
                                <td></td>
                                <td class="sticky-col"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <span>Plat nomor terkunci sesuai armada ini. Nama sopir terisi otomatis dan hanya diubah jika ada sopir pengganti.</span>
            </div>
        </div>

        <!-- ===== CUSTOM TOAST NOTIFICATION ===== -->
        <transition name="toast-anim">
            <div v-if="toast.show" class="custom-toast" :class="toast.type">
                <div class="toast-icon">
                    <svg v-if="toast.type === 'success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <svg v-if="toast.type === 'error'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                </div>
                <div class="toast-content">
                    <span class="toast-title">{{ toast.type === 'success' ? 'Berhasil' : 'Perhatian' }}</span>
                    <span class="toast-message">{{ toast.message }}</span>
                </div>
                <button class="toast-close" @click="toast.show = false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        </transition>

        <!-- ===== MODAL KONFIRMASI HAPUS SERVIS ===== -->
        <div v-if="showConfirmModal" class="modal-overlay" @click.self="batalHapus">
            <div class="modal-content confirm-modal">
                <div class="header-confirm">
                    <div class="icon-confirm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 class="title-confirm">Konfirmasi Hapus</h3>
                        <p class="sub-confirm">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
                <div class="body-confirm">
                    <p class="text-confirm">Yakin ingin menghapus catatan servis ini dari sistem<br>secara permanen?</p>
                </div>
                <div class="actions-confirm">
                    <button class="btn-cancel" @click="batalHapus">Batal</button>
                    <button class="btn-danger" @click="prosesHapus">Ya, Hapus Data</button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL TAMBAH / EDIT SERVIS ===== -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content wide-modal" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <span class="modal-icon">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                        </span>
                        <div>
                            <h3>{{ isEdit ? 'Edit data servis' : 'Tambah data servis' }}</h3>
                            <p class="modal-sub">{{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }}</p>
                        </div>
                    </div>
                    <button class="close-btn" @click="tutupModal" aria-label="Tutup">&times;</button>
                </div>

                <div class="modal-body">
                    <!-- Waktu & sopir -->
                    <section class="form-section">
                        <div class="section-head">
                            <span class="section-ico">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                            </span>
                            <div>
                                <h4 class="section-title">Waktu dan sopir</h4>
                                <p class="section-desc">Kapan servis dilakukan dan siapa sopir yang bertanggung jawab.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group" :class="{ 'has-error': errors.tanggal }">
                                <label>Tanggal <span class="req">*</span></label>
                                <input type="date" v-model="form.tanggal" />
                                <p v-if="errors.tanggal" class="field-error">{{ errors.tanggal }}</p>
                            </div>
                            <div class="form-group">
                                <label>Plat nomor</label>
                                <input type="text" v-model="form.nopol" readonly class="input-locked" />
                                <p class="field-hint">Terkunci sesuai armada.</p>
                            </div>
                            <div class="form-group span-2">
                                <label>Nama sopir</label>
                                <input type="text" v-model="form.nama_sopir" placeholder="Nama sopir yang bertanggung jawab" />
                                <p v-if="sopirBerbeda" class="field-hint hint-warn">
                                    Berbeda dari sopir tetap ({{ armadaSekarang.nama_sopir }}).
                                    <button type="button" class="link-btn" @click="form.nama_sopir = armadaSekarang.nama_sopir">Kembalikan ke sopir tetap</button>
                                </p>
                                <p v-else class="field-hint">Terisi otomatis dengan sopir tetap. Ganti hanya jika ada sopir pengganti.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Detail servis -->
                    <section class="form-section">
                        <div class="section-head">
                            <span class="section-ico">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/><path d="M8 13h8M8 17h5"/></svg>
                            </span>
                            <div>
                                <h4 class="section-title">Detail servis</h4>
                                <p class="section-desc">Jenis kategori dan apa yang diperbaiki atau diganti.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group span-2" :class="{ 'has-error': errors.kategori }">
                                <label>Kategori servis <span class="req">*</span></label>
                                <div class="select-row">
                                    <select v-model="form.kategori">
                                        <option value="" disabled>Pilih kategori</option>
                                        <option v-for="k in listKategori" :key="k.id" :value="k.nama">{{ k.nama }}</option>
                                    </select>
                                    <button type="button" class="btn-manage" title="Tambah, ubah, atau hapus pilihan kategori" @click="bukaKelola">
                                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        Kelola
                                    </button>
                                </div>
                                <p v-if="errors.kategori" class="field-error">{{ errors.kategori }}</p>
                            </div>
                            <div class="form-group span-2" :class="{ 'has-error': errors.deskripsi }">
                                <label>Deskripsi / perbaikan <span class="req">*</span></label>
                                <input type="text" v-model="form.deskripsi" placeholder="Contoh: Ganti oli mesin dan filter oli" />
                                <p v-if="errors.deskripsi" class="field-error">{{ errors.deskripsi }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Biaya -->
                    <section class="form-section">
                        <div class="section-head">
                            <span class="section-ico">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/></svg>
                            </span>
                            <div>
                                <h4 class="section-title">Biaya</h4>
                                <p class="section-desc">Isi angka saja, titik pemisah ribuan ditambahkan otomatis.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group" :class="{ 'has-error': errors.harga_barang }">
                                <label>Harga barang / sparepart <span class="req">*</span></label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="hargaDisplay" placeholder="0" />
                                </div>
                                <p v-if="errors.harga_barang" class="field-error">{{ errors.harga_barang }}</p>
                                <p v-else class="field-hint">Isi 0 jika tidak ada penggantian barang.</p>
                            </div>
                            <div class="form-group" :class="{ 'has-error': errors.tarif_jasa }">
                                <label>Tarif jasa <span class="req">*</span></label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="jasaDisplay" placeholder="0" />
                                </div>
                                <p v-if="errors.tarif_jasa" class="field-error">{{ errors.tarif_jasa }}</p>
                                <p v-else class="field-hint">Isi 0 jika tidak ada biaya jasa.</p>
                            </div>
                        </div>

                        <div :class="{ 'has-error': errors.total }">
                            <div class="result-card">
                                <div>
                                    <span class="result-label">Total biaya servis</span>
                                    <span class="result-hint">{{ formatRupiah(form.harga_barang) }} ditambah {{ formatRupiah(form.tarif_jasa) }}, dihitung otomatis.</span>
                                </div>
                                <div class="input-rp input-readonly-wrapper">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" :value="totalDisplay" readonly class="input-readonly" placeholder="0" />
                                </div>
                            </div>
                            <p v-if="errors.total" class="field-error">{{ errors.total }}</p>
                        </div>
                    </section>

                    <!-- Catatan -->
                    <section class="form-section">
                        <div class="form-group">
                            <label>Keterangan <span class="opt">(boleh dikosongkan)</span></label>
                            <input type="text" v-model="form.keterangan" placeholder="Contoh: garansi 3 bulan, servis berikutnya 5.000 km lagi" />
                        </div>
                    </section>
                </div>

                <div class="modal-actions">
                    <span class="actions-note"><span class="req">*</span> wajib diisi</span>
                    <button class="btn-secondary" @click="tutupModal">Batal</button>
                    <button class="btn-primary" :disabled="menyimpan" @click="simpanData">{{ menyimpan ? 'Menyimpan...' : 'Simpan data' }}</button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KELOLA KATEGORI ===== -->
        <div v-if="kelolaAktif" class="modal-overlay overlay-top">
            <div class="modal-content small-modal" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <h3>Kelola kategori servis</h3>
                        <p class="modal-sub">Perubahan di sini langsung muncul di formulir.</p>
                    </div>
                    <button class="close-btn" @click="tutupKelola" aria-label="Tutup">&times;</button>
                </div>

                <div class="kelola-body">
                    <div class="kelola-add">
                        <input
                            type="text"
                            v-model="namaBaru"
                            placeholder="Ketik kategori baru"
                            @keyup.enter="tambahKategori"
                        />
                        <button type="button" class="btn-primary" @click="tambahKategori">Tambah</button>
                    </div>

                    <ul class="kelola-list">
                        <li v-for="item in listKategori" :key="item.id" class="kelola-item">
                            <template v-if="editId === item.id">
                                <input
                                    type="text"
                                    class="kelola-edit-input"
                                    v-model="editNama"
                                    @keyup.enter="simpanEdit(item)"
                                    @keyup.esc="editId = null"
                                />
                                <div class="kelola-actions">
                                    <button type="button" class="btn-edit-sm" @click="simpanEdit(item)">Simpan</button>
                                    <button type="button" class="btn-plain-sm" @click="editId = null">Batal</button>
                                </div>
                            </template>
                            <template v-else>
                                <span class="kelola-name">{{ item.nama }}</span>
                                <div class="kelola-actions">
                                    <button type="button" class="btn-edit-sm" @click="mulaiEdit(item)">Ubah nama</button>
                                    <button type="button" class="btn-delete-sm" @click="hapusKategori(item)">Hapus</button>
                                </div>
                            </template>
                        </li>
                        <li v-if="listKategori.length === 0" class="kelola-empty">
                            Belum ada kategori. Ketik namanya di atas lalu klik "Tambah".
                        </li>
                    </ul>
                    <p class="tahun-note">Mengubah nama kategori ikut mengubah semua catatan servis yang memakainya. Menghapus kategori tidak menghapus catatan servis.</p>
                </div>

                <div class="modal-actions">
                    <button class="btn-primary" @click="tutupKelola">Selesai</button>
                </div>
            </div>
        </div>

        <!-- ===== POP UP: DATA BELUM LENGKAP ===== -->
        <div v-if="showPeringatan" class="modal-overlay overlay-alert" @click.self="tutupPeringatan">
            <div class="modal-content alert-modal" role="alertdialog" aria-modal="true" aria-labelledby="judul-peringatan">
                <div class="alert-body">
                    <span class="alert-icon">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l10 18H2z"/><path d="M12 10v5"/><path d="M12 18.5v.01"/></svg>
                    </span>
                    <h3 id="judul-peringatan">Data belum lengkap</h3>
                    <p class="alert-desc">Data berikut wajib diisi sebelum servis bisa disimpan:</p>
                    <ul class="alert-list">
                        <li v-for="label in daftarKurang" :key="label">{{ label }}</li>
                    </ul>
                </div>
                <div class="modal-actions alert-actions">
                    <button type="button" class="btn-primary" ref="tombolPeringatan" @click="tutupPeringatan">Oke, saya lengkapi</button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KELOLA TAHUN ===== -->
        <div v-if="showKelolaTahun" class="modal-overlay overlay-top">
            <div class="modal-content small-modal" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <h3>Kelola pilihan tahun</h3>
                        <p class="modal-sub">Tambahkan tahun baru agar bisa dipilih di filter laporan.</p>
                    </div>
                    <button class="close-btn" @click="showKelolaTahun = false" aria-label="Tutup">&times;</button>
                </div>

                <div class="kelola-body">
                    <div class="kelola-add">
                        <input
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            v-model="tahunBaru"
                            placeholder="Contoh: 2027"
                            @keyup.enter="tambahTahun()"
                        />
                        <button type="button" class="btn-primary" @click="tambahTahun()">Tambah</button>
                    </div>
                    <button v-if="!tahunSaranSudahAda" type="button" class="btn-secondary" @click="tambahTahun(tahunSaran)">
                        + Tambah tahun {{ tahunSaran }} sekarang
                    </button>

                    <ul class="kelola-list">
                        <li v-for="t in daftarTahunKelola" :key="t.nama" class="kelola-item">
                            <span class="kelola-name">
                                {{ t.nama }}
                                <span v-if="Number(t.nama) === filterTahun" class="chip chip-aktif">Sedang dipilih</span>
                            </span>
                            <div class="kelola-actions">
                                <span v-if="t.alasan" class="tahun-alasan">{{ t.alasan }}</span>
                                <button v-else type="button" class="btn-delete-sm" @click="hapusTahun(t)">Hapus</button>
                            </div>
                        </li>
                    </ul>
                    <p class="tahun-note">Tahun berjalan dan tahun yang sudah punya catatan servis tidak bisa dihapus, supaya data laporan tetap aman.</p>
                </div>

                <div class="modal-actions">
                    <button class="btn-primary" @click="showKelolaTahun = false">Selesai</button>
                </div>
            </div>
        </div>
    </div>
</template>

<!--
    Cache di <script> biasa (level modul), BUKAN di <script setup>, agar tidak ikut reset
    setiap pindah menu -> halaman langsung tampil tanpa loading.
-->
<script>
let globalArmadas = null;
let globalServis = null;
</script>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed, nextTick } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();

// --- STATE & FUNGSI NOTIFIKASI TOAST ---
const toast = ref({
    show: false,
    message: '',
    type: 'success'
});
let toastTimeout = null;

const tampilkanNotifikasi = (pesan, tipe = 'success') => {
    toast.value.message = pesan;
    toast.value.type = tipe;
    toast.value.show = true;

    if (toastTimeout) clearTimeout(toastTimeout);
    
    toastTimeout = setTimeout(() => {
        toast.value.show = false;
    }, 3500);
};

// --- LOGIKA MODAL KONFIRMASI HAPUS SERVIS ---
const showConfirmModal = ref(false);
const itemToDelete = ref(null);

const konfirmasiHapus = (id) => {
    itemToDelete.value = id;
    showConfirmModal.value = true;
};

const batalHapus = () => {
    showConfirmModal.value = false;
    itemToDelete.value = null;
};

const prosesHapus = async () => {
    if (!itemToDelete.value) return;
    try {
        await axios.delete(`/api/rekap-servis/${itemToDelete.value}`);
        fetchData(true);
        tampilkanNotifikasi('Data servis berhasil dihapus!', 'success');
    } catch (error) {
        tampilkanNotifikasi(pesanServer(error, 'Gagal menghapus data servis.'), 'error');
    } finally {
        showConfirmModal.value = false;
        itemToDelete.value = null;
    }
};
// ----------------------------------------

// Plat diambil dari URL (?plat=...) -> penghubung armada, sopir, dan data servis
const getNopolFromRoute = () => {
    let nopol = route.params.nopol || route.query.plat || '';
    if (nopol === 'servis') nopol = route.query.plat || '';
    return nopol ? decodeURIComponent(nopol).trim() : '';
};

// Fungsi SINKRON: ambil data dari cache tanpa delay
const getCachedArmada = (nopol) => {
    if (!globalArmadas) return { nama_armada: '', plat_nomor: nopol, nama_sopir: '' };
    return globalArmadas.find(a => (a.plat_nomor || '').trim().toLowerCase() === nopol.toLowerCase())
        || { nama_armada: 'Tidak Ditemukan', plat_nomor: nopol, nama_sopir: '-' };
};

const getCachedServis = (nopol) => {
    if (!globalServis) return [];
    return globalServis.filter(s => s.nopol && s.nopol.trim().toLowerCase() === nopol.toLowerCase());
};

// --- STATE AWAL (langsung dari cache, 0 kedipan) ---
const currentNopol = getNopolFromRoute();
const armadaSekarang = ref(getCachedArmada(currentNopol));
const dataServis = ref(getCachedServis(currentNopol));
const daftarArmada = ref(globalArmadas || []); // untuk pencarian armada
const siapTampil = ref(!!globalServis);        // supaya "data kosong" tidak muncul sebelum data pertama tiba

const showModal = ref(false);
const isEdit = ref(false);
const menyimpan = ref(false);
const errors = ref({});
const cari = ref('');
const form = ref({
    id: null, nopol: '', tanggal: '', nama_sopir: '', deskripsi: '', kategori: '',
    harga_barang: 0, tarif_jasa: 0, total: 0, keterangan: ''
});

// ===== Urutan tanggal & filter periode (bulan / tahun) =====
const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const tabelRef = ref(null);
const sekarang = new Date();
const filterTahun = ref(sekarang.getFullYear());
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan dalam tahun itu
let periodeSudahDiatur = false;

// "2026-10-15" -> { y: 2026, m: 10 }
const periodeDari = (tgl) => {
    const s = (tgl || '').toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};

// Urut tanggal naik (terlama di atas, terbaru di bawah). Tanggal sama -> id kecil di atas.
const urutkan = (list) => [...list].sort((a, b) => {
    const ta = (a.tanggal || '').toString().slice(0, 10);
    const tb = (b.tanggal || '').toString().slice(0, 10);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return (Number(a.id) || 0) - (Number(b.id) || 0);
});

// Saat data pertama tiba (atau pindah armada), langsung buka bulan terbaru yang ada isinya
watch(dataServis, (list) => {
    if (periodeSudahDiatur || !siapTampil.value) return;
    periodeSudahDiatur = true;
    const tanggal = (list || []).map(s => (s.tanggal || '').toString().slice(0, 10)).filter(Boolean).sort();
    if (tanggal.length) {
        const p = periodeDari(tanggal[tanggal.length - 1]);
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
    }
}, { immediate: true });

// ----- Kelola tahun (memakai /api/tahun yang sama dengan halaman History) -----
const TAHUN_INI = sekarang.getFullYear();
const listTahun = ref([]);
const showKelolaTahun = ref(false);
const tahunBaru = ref('');

const fetchTahun = async () => {
    try {
        const res = await axios.get('/api/tahun');
        listTahun.value = res.data;
    } catch (e) { console.error('Gagal mengambil daftar tahun:', e); }
};

const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    (listTahun.value || []).forEach(t => { const y = parseInt(t.nama, 10); if (y) s.add(y); });
    (dataServis.value || []).forEach(h => { const p = periodeDari(h.tanggal); if (p.y) s.add(p.y); });
    return [...s].sort((a, b) => b - a);
});

const jumlahTahun = (y) => (dataServis.value || []).filter(h => periodeDari(h.tanggal).y === y).length;

const daftarTahunKelola = computed(() => tahunTersedia.value.map(y => {
    const tersimpan = (listTahun.value || []).find(t => parseInt(t.nama, 10) === y);
    const jumlah = jumlahTahun(y);
    let alasan = '';
    if (y === TAHUN_INI) alasan = 'Tahun berjalan';
    else if (jumlah > 0) alasan = `${jumlah} servis`;
    else if (!tersimpan) alasan = 'Otomatis';
    return { nama: String(y), id: tersimpan ? tersimpan.id : null, alasan };
}));

const tahunSaran = computed(() => Math.max(...tahunTersedia.value) + 1);
const tahunSaranSudahAda = computed(() => (listTahun.value || []).some(t => parseInt(t.nama, 10) === tahunSaran.value));

const tambahTahun = async (nilai) => {
    const teks = String(nilai ?? tahunBaru.value).trim();
    const y = parseInt(teks, 10);
    if (!/^\d{4}$/.test(teks) || y < 2000 || y > 2100) {
        tampilkanNotifikasi('Masukkan tahun 4 angka, misalnya 2027.', 'error'); return;
    }
    if ((listTahun.value || []).some(t => parseInt(t.nama, 10) === y)) {
        tampilkanNotifikasi(`Tahun ${y} sudah ada di daftar.`, 'error'); return;
    }
    try {
        await axios.post('/api/tahun', { nama: String(y) });
        tahunBaru.value = '';
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${y} berhasil ditambahkan!`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menambah tahun. Pastikan API tersedia di server.', 'error'); }
};

const hapusTahun = async (t) => {
    if (!t.id) return;
    if (!confirm(`Yakin hapus tahun ${t.nama} dari pilihan?`)) return;
    try {
        await axios.delete(`/api/tahun/${t.id}`);
        if (filterTahun.value === Number(t.nama)) filterTahun.value = TAHUN_INI;
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${t.nama} berhasil dihapus.`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menghapus tahun.', 'error'); }
};

// Jumlah servis per bulan pada tahun terpilih (indeks 0 = seluruh tahun)
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    (dataServis.value || []).forEach(h => {
        const p = periodeDari(h.tanggal);
        if (p.y === filterTahun.value && p.m >= 1 && p.m <= 12) { arr[p.m]++; arr[0]++; }
    });
    return arr;
});

const labelPeriode = computed(() =>
    filterBulan.value === 0
        ? `Semua bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`
);

// Data pada periode terpilih (sudah urut), dipakai untuk kartu ringkasan
const dataPeriode = computed(() => urutkan(
    (dataServis.value || []).filter(h => {
        const p = periodeDari(h.tanggal);
        return p.y === filterTahun.value && (filterBulan.value === 0 || p.m === filterBulan.value);
    })
));

const namaSopirDari = (item) => item.nama_sopir || armadaSekarang.value.nama_sopir || '-';

// Data yang tampil di tabel: periode + pencarian deskripsi/kategori
const dataTampil = computed(() => {
    const q = cari.value.trim().toLowerCase();
    if (!q) return dataPeriode.value;
    return dataPeriode.value.filter(s =>
        [s.deskripsi, s.kategori, s.keterangan, namaSopirDari(s)].some(v => (v || '').toString().toLowerCase().includes(q))
    );
});

const jumlahkan = (list, k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
const ringkas = computed(() => ({
    jumlah: dataPeriode.value.length,
    barang: jumlahkan(dataPeriode.value, 'harga_barang'),
    jasa: jumlahkan(dataPeriode.value, 'tarif_jasa'),
    total: jumlahkan(dataPeriode.value, 'total')
}));
const totalTampil = computed(() => ({
    barang: jumlahkan(dataTampil.value, 'harga_barang'),
    jasa: jumlahkan(dataTampil.value, 'tarif_jasa'),
    total: jumlahkan(dataTampil.value, 'total')
}));

// Gulir ke baris yang baru disimpan dan beri sorotan sebentar
const sorotBaris = (id) => {
    const el = tabelRef.value?.querySelector(`tr[data-id="${id}"]`);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    el.classList.add('row-flash');
    setTimeout(() => el.classList.remove('row-flash'), 2200);
};

// ===== Kelola kategori servis (CRUD ke /api/kategori-servis) =====
const KATEGORI_API = '/api/kategori-servis';
const listKategori = ref([]);
const kelolaAktif = ref(false);
const namaBaru = ref('');
const editId = ref(null);
const editNama = ref('');

const muatKategori = async () => {
    try {
        const res = await axios.get(KATEGORI_API);
        listKategori.value = res.data;
    } catch (e) { console.error('Gagal mengambil kategori servis:', e); }
};

const bukaKelola = () => { kelolaAktif.value = true; namaBaru.value = ''; editId.value = null; };
const tutupKelola = () => { kelolaAktif.value = false; editId.value = null; };

const tambahKategori = async () => {
    const nama = namaBaru.value.trim();
    if (!nama) return;
    try {
        await axios.post(KATEGORI_API, { nama });
        namaBaru.value = '';
        await muatKategori();
        tampilkanNotifikasi('Kategori berhasil ditambahkan!', 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menambah, mungkin nama sudah ada!', 'error'); }
};

const mulaiEdit = (item) => { editId.value = item.id; editNama.value = item.nama; };

const simpanEdit = async (item) => {
    const nama = editNama.value.trim();
    if (!nama || nama === item.nama) { editId.value = null; return; }
    try {
        await axios.put(`${KATEGORI_API}/${item.id}`, { nama });
        if (form.value.kategori === item.nama) form.value.kategori = nama;
        editId.value = null;
        await muatKategori();
        await fetchData(true); // server ikut mengganti nama kategori di catatan servis
        tampilkanNotifikasi('Nama kategori berhasil diperbarui.', 'success');
    } catch (e) { tampilkanNotifikasi('Gagal mengedit data, mungkin nama sudah ada!', 'error'); }
};

const hapusKategori = async (item) => {
    if (!confirm(`Yakin hapus kategori "${item.nama}"?`)) return;
    try {
        await axios.delete(`${KATEGORI_API}/${item.id}`);
        if (form.value.kategori === item.nama) form.value.kategori = '';
        await muatKategori();
        tampilkanNotifikasi('Kategori berhasil dihapus.', 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menghapus data kategori.', 'error'); }
};

// ===== Tarik data di background =====
const fetchData = async (forceRefresh = false) => {
    const nopolParam = getNopolFromRoute();
    if (!nopolParam) return;

    // Ke database HANYA JIKA memori kosong atau dipaksa refresh
    if (!globalArmadas || !globalServis || forceRefresh) {
        try {
            const [resArmada, resServis] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/rekap-servis')
            ]);
            globalArmadas = resArmada.data;
            globalServis = resServis.data;
            daftarArmada.value = globalArmadas;

            armadaSekarang.value = getCachedArmada(nopolParam);
            dataServis.value = getCachedServis(nopolParam);
            siapTampil.value = true;
        } catch (error) {
            console.error('Gagal sinkron data servis:', error);
        }
    }
};

// Klik armada di sidebar -> tampilan langsung berganti dari cache
watch(() => [route.params.nopol, route.query.plat], () => {
    const newNopol = getNopolFromRoute();
    periodeSudahDiatur = false; // armada berganti -> buka bulan terbaru milik armada ini
    cari.value = '';

    if (globalArmadas) {
        armadaSekarang.value = getCachedArmada(newNopol);
        dataServis.value = getCachedServis(newNopol);
    }
    fetchData();
});

const handleArmadaUpdate = () => fetchData(true);

// Total otomatis = harga barang + tarif jasa
watch([() => form.value.harga_barang, () => form.value.tarif_jasa], ([h, j]) => {
    form.value.total = (Number(h) || 0) + (Number(j) || 0);
});

// ===== Kolom wajib isi (satu sumber untuk validasi, pesan error, dan pop up) =====
const adaIsi = (v) => v !== '' && v != null;
const aturanWajib = [
    { key: 'tanggal',      label: 'Tanggal',                               pesan: 'Tanggal belum diisi.',                            ok: f => !!f.tanggal },
    { key: 'kategori',     label: 'Kategori servis',                       pesan: 'Pilih kategori servis.',                          ok: f => !!f.kategori },
    { key: 'deskripsi',    label: 'Deskripsi / perbaikan',                 pesan: 'Isi deskripsi perbaikan.',                        ok: f => !!(f.deskripsi || '').trim() },
    { key: 'harga_barang', label: 'Harga barang (isi 0 jika tidak ada)',  pesan: 'Isi harga barang (isi 0 jika tidak ada).',        ok: f => adaIsi(f.harga_barang) },
    { key: 'tarif_jasa',   label: 'Tarif jasa (isi 0 jika tidak ada)',    pesan: 'Isi tarif jasa (isi 0 jika tidak ada).',          ok: f => adaIsi(f.tarif_jasa) },
    { key: 'total',        label: 'Total biaya harus lebih dari 0',       pesan: 'Harga barang atau tarif jasa harus lebih dari 0.',
      ok: f => !adaIsi(f.harga_barang) || !adaIsi(f.tarif_jasa) || (Number(f.harga_barang) || 0) + (Number(f.tarif_jasa) || 0) > 0 }
];

// Hapus pesan error begitu kolomnya sudah diisi
watch(() => JSON.stringify(form.value), () => {
    aturanWajib.forEach(a => { if (errors.value[a.key] && a.ok(form.value)) delete errors.value[a.key]; });
});

// Pop up "Data belum lengkap"
const showPeringatan = ref(false);
const daftarKurang = ref([]);
const tombolPeringatan = ref(null);

const tutupPeringatan = async () => {
    showPeringatan.value = false;
    await nextTick();
    const el = document.querySelector('.modal-body .has-error');
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.querySelector('input, select')?.focus({ preventScroll: true });
    }
};

// Penanda kalau sopir yang diisi berbeda dari sopir tetap
const sopirBerbeda = computed(() =>
    (form.value.nama_sopir || '').trim() !== (armadaSekarang.value.nama_sopir || '').trim()
);

// ===== Modal tambah / edit =====
const bukaModalTambah = () => {
    isEdit.value = false;
    errors.value = {};
    const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    form.value = {
        id: null, nopol: armadaSekarang.value.plat_nomor, tanggal: today,
        nama_sopir: armadaSekarang.value.nama_sopir || '',
        deskripsi: '', kategori: '', harga_barang: '', tarif_jasa: '', total: 0, keterangan: ''
    };
    showPeringatan.value = false;
    showModal.value = true;
};

const bukaModalEdit = (item) => {
    isEdit.value = true;
    errors.value = {};
    form.value = {
        ...item,
        tanggal: (item.tanggal || '').toString().slice(0, 10),
        nama_sopir: item.nama_sopir || armadaSekarang.value.nama_sopir || '',
        keterangan: item.keterangan || ''
    };
    showModal.value = true;
};

const tutupModal = () => { showModal.value = false; };

// Ambil pesan error dari server (validasi Laravel) kalau ada
const pesanServer = (error, bawaan) => {
    const err = error?.response?.data?.errors;
    if (err) return Object.values(err).flat().join('\n');
    return error?.response?.data?.message || bawaan;
};

const simpanData = async () => {
    // Cek semua kolom wajib. Yang kosong ditandai merah dan dimunculkan di pop up.
    const kurang = aturanWajib.filter(a => !a.ok(form.value));
    const e = {};
    kurang.forEach(a => { e[a.key] = a.pesan; });
    errors.value = e;
    if (kurang.length) {
        daftarKurang.value = kurang.map(a => a.label);
        showPeringatan.value = true;
        await nextTick();
        tombolPeringatan.value?.focus();
        return;
    }

    // Kalau nama sopir dikosongkan, pakai sopir tetap
    if (!(form.value.nama_sopir || '').trim()) form.value.nama_sopir = armadaSekarang.value.nama_sopir;
    form.value.harga_barang = Number(form.value.harga_barang) || 0;
    form.value.tarif_jasa = Number(form.value.tarif_jasa) || 0;
    form.value.total = form.value.harga_barang + form.value.tarif_jasa;

    menyimpan.value = true;
    try {
        if (isEdit.value) {
            await axios.put(`/api/rekap-servis/${form.value.id}`, form.value);
            tampilkanNotifikasi('Data servis berhasil diperbarui!', 'success');
        } else {
            await axios.post('/api/rekap-servis', form.value);
            tampilkanNotifikasi('Data servis baru berhasil ditambahkan!', 'success');
        }

        const baruDitambah = !isEdit.value;
        const idEdit = form.value.id;
        const p = periodeDari(form.value.tanggal);
        tutupModal();

        // Pindah ke bulan & tahun servis yang baru disimpan, supaya langsung terlihat
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
        cari.value = '';
        await fetchData(true);
        await nextTick();

        // Servis baru = id terbesar di periode itu (posisinya paling bawah)
        const idSorot = baruDitambah
            ? dataTampil.value.reduce((mx, h) => Math.max(mx, Number(h.id) || 0), 0)
            : idEdit;
        if (idSorot) sorotBaris(idSorot);
    } catch (error) {
        tampilkanNotifikasi(pesanServer(error, 'Terjadi kesalahan saat menyimpan data.'), 'error');
    } finally {
        menyimpan.value = false;
    }
};

// ===== Formatter & Rupiah =====
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return '-';
    const split = tgl.toString().slice(0, 10).split('-');
    return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
const formatNumber = (num) => (num == null || num === '') ? '' : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
const parseNumber = (str) => (!str) ? 0 : parseInt(str.toString().replace(/[^0-9]/g, ''), 10) || 0;

// Kosong tetap '' (belum diisi), supaya bisa dibedakan dari angka 0 yang sengaja diketik
const hargaDisplay = computed({ get: () => formatNumber(form.value.harga_barang), set: (val) => { form.value.harga_barang = (val === '' || val == null) ? '' : parseNumber(val); } });
const jasaDisplay = computed({ get: () => formatNumber(form.value.tarif_jasa), set: (val) => { form.value.tarif_jasa = (val === '' || val == null) ? '' : parseNumber(val); } });
const totalDisplay = computed(() => formatNumber(form.value.total));

// ===== Pencarian supir / plat (pindah ke Rekap Servis armada yang dipilih) =====
const searchQuery = ref('');
const searchOpen = ref(false);
const activeIndex = ref(0);
const searchRef = ref(null);
const searchInput = ref(null);

const normal = (v) => (v || '').toString().toLowerCase().replace(/\s+/g, '');

const hasilCari = computed(() => {
    const q = normal(searchQuery.value);
    if (!q) return [];
    return (daftarArmada.value || [])
        .filter(a => normal(a.nama_sopir).includes(q) || normal(a.plat_nomor).includes(q))
        .slice(0, 8);
});

// Pecah teks jadi bagian biasa & bagian yang cocok (highlight tanpa v-html)
const pecah = (text) => {
    const t = (text || '').toString();
    const q = searchQuery.value.trim().toLowerCase();
    const i = q ? t.toLowerCase().indexOf(q) : -1;
    if (i < 0) return [{ t, hit: false }];
    return [
        { t: t.slice(0, i), hit: false },
        { t: t.slice(i, i + q.length), hit: true },
        { t: t.slice(i + q.length), hit: false }
    ].filter(p => p.t);
};

const tutupSearch = () => { searchOpen.value = false; };
const bersihkanSearch = () => { searchQuery.value = ''; activeIndex.value = 0; searchInput.value?.focus(); };

const geserPilihan = (arah) => {
    const n = hasilCari.value.length;
    if (!n) return;
    activeIndex.value = (activeIndex.value + arah + n) % n;
};
const pilihDenganEnter = () => {
    const a = hasilCari.value[activeIndex.value];
    if (a) pilihArmada(a);
};

const pilihArmada = (a) => {
    const plat = (a.plat_nomor || '').trim();
    if (!plat) return;
    const lama = route.params.nopol;
    searchQuery.value = '';
    searchOpen.value = false;
    searchInput.value?.blur();

    if (lama && lama !== 'servis') {
        if (route.name) router.push({ name: route.name, params: { ...route.params, nopol: plat }, query: route.query });
        else router.push({ path: route.path.replace(encodeURIComponent(lama), encodeURIComponent(plat)), query: route.query });
    } else {
        router.push({ path: route.path, query: { ...route.query, plat } });
    }
};

const klikLuarSearch = (e) => {
    if (searchRef.value && !searchRef.value.contains(e.target)) searchOpen.value = false;
};
const pintasanKeyboard = (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        searchInput.value?.focus();
        return;
    }
    // Esc menutup jendela paling atas
    if (e.key === 'Escape') {
        if (showPeringatan.value) tutupPeringatan();
        else if (kelolaAktif.value) tutupKelola();
        else if (showKelolaTahun.value) showKelolaTahun.value = false;
        else if (showModal.value) tutupModal();
        else if (showConfirmModal.value) batalHapus();
    }
};

// ===== Siklus hidup =====
onMounted(() => {
    fetchData();
    muatKategori();
    fetchTahun();
    window.addEventListener('armadaUpdated', handleArmadaUpdate);
    document.addEventListener('mousedown', klikLuarSearch);
    window.addEventListener('keydown', pintasanKeyboard);
});
onUnmounted(() => {
    window.removeEventListener('armadaUpdated', handleArmadaUpdate);
    document.removeEventListener('mousedown', klikLuarSearch);
    window.removeEventListener('keydown', pintasanKeyboard);
});
</script>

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

    /* Warna dikumpulkan di sini */
    --jasa: #b45309;
    --jasa-accent: #d97706;
    --jasa-soft: #fffbeb;
    --jasa-line: #fde68a;

    --total: #dc2626;
    --total-dark: #b91c1c;
    --total-soft: #fef2f2;
    --total-line: #fecaca;

    padding: 28px 32px 40px;
    background-color: var(--bg);
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--ink);
    width: 100%;
    max-width: calc(100vw - 260px); /* sama dengan halaman History */
    box-sizing: border-box;
    overflow-x: hidden;
}

.ico { width: 16px; height: 16px; flex-shrink: 0; }

/* Header */
.page-header { margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; color: var(--ink); margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }

/* Ringkasan */
.stats-caption { margin: 0 0 10px; font-size: 0.85rem; color: var(--muted); }
.stats-caption strong { color: var(--brand-deep); }
.stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
.stat-card {
    background: #fff; border: 1px solid var(--line); border-radius: 12px;
    padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;
    border-left: 4px solid var(--brand);
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; color: var(--ink); }
.stat-green .stat-value { color: var(--brand-dark); }

/* ===== IKON + LATAR WARNA KARTU RINGKASAN ===== */
.card-head { display: flex; align-items: center; gap: 10px; }
.card-ico {
    width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.card-ico svg { width: 18px; height: 18px; }

/* Jumlah servis */
.stats-grid .stat-card.stat-servis { background: #eef4ff; border-color: #93c5fd; border-left-color: var(--brand); }
.stats-grid .stat-card.stat-servis .card-ico { background: #dbeafe; color: var(--brand-dark); }

/* Total harga barang */
.stats-grid .stat-card.stat-barang {
    background: var(--brand-dark); border-color: var(--brand-dark); border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}
.stats-grid .stat-card.stat-barang .stat-label { color: rgba(255, 255, 255, 0.85); }
.stats-grid .stat-card.stat-barang .stat-value { color: #fff; }

/* Total tarif jasa */
.stats-grid .stat-card.stat-jasa {
    background: var(--jasa-accent); border-color: var(--jasa-accent); border-left-color: var(--jasa);
    box-shadow: 0 8px 24px -12px rgba(217, 119, 6, 0.6);
}
.stats-grid .stat-card.stat-jasa .stat-label { color: rgba(255, 255, 255, 0.9); }
.stats-grid .stat-card.stat-jasa .stat-value { color: #fff; }

/* Total biaya servis */
.stats-grid .stat-card.stat-green {
    background: var(--total); border-color: var(--total); border-left-color: var(--total-dark);
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}
.stats-grid .stat-card.stat-green .stat-label { color: rgba(255, 255, 255, 0.85); }
.stats-grid .stat-card.stat-green .stat-value { color: #fff; }

.stats-grid .stat-card.stat-barang .card-ico,
.stats-grid .stat-card.stat-jasa .card-ico,
.stats-grid .stat-card.stat-green .card-ico { background: rgba(255, 255, 255, 0.2); color: #fff; }

/* Kartu utama */
.main-card {
    background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 24px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05), 0 8px 24px -12px rgba(37, 99, 235, 0.18);
    display: grid; grid-template-columns: minmax(0, 1fr); width: 100%; box-sizing: border-box; overflow: hidden;
}

.card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
.title-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; flex-wrap: wrap; }
.title-row h2 { margin: 0; font-size: 1.45rem; font-weight: 800; letter-spacing: -0.02em; color: var(--ink); }
.badge-blue {
    display: inline-flex; align-items: center; gap: 6px;
    background-color: var(--brand-soft); color: var(--brand-dark); border: 1px solid var(--brand-line);
    padding: 5px 12px; border-radius: 999px; font-size: 0.82rem; font-weight: 600;
}
.subtitle { margin: 0; color: var(--muted); font-size: 0.92rem; }

/* Tombol */
.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.9rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease, box-shadow 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35); }
.btn-primary:hover:not(:disabled) { background-color: var(--brand-dark); }
.btn-primary:disabled { opacity: 0.65; cursor: wait; }
.btn-secondary { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; }
.btn-secondary:hover { background-color: #f1f5f9; }
.btn-primary:focus-visible, .btn-secondary:focus-visible,
.btn-edit-sm:focus-visible, .btn-delete-sm:focus-visible, .btn-plain-sm:focus-visible,
.btn-manage:focus-visible, .link-btn:focus-visible, .close-btn:focus-visible, .btn-danger:focus-visible {
    outline: 2px solid var(--brand); outline-offset: 2px;
}
.btn-danger:focus-visible { outline: 2px solid #EF4444; }

/* Tabel */
.table-wrapper { border: 1px solid var(--line); border-radius: 10px; margin-bottom: 4px; width: 100%; max-width: 100%; overflow: hidden; }
.table-title { background: var(--brand-dark); color: #fff; padding: 13px 20px; font-size: 0.88rem; font-weight: 700; letter-spacing: 0.01em; }

.table-responsive { width: 100%; max-width: 100%; display: block; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; }
.table-responsive::-webkit-scrollbar { height: 10px; }
.table-responsive::-webkit-scrollbar-track { background: #f8fafc; }
.table-responsive::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 8px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #93c5fd; }

.history-table { width: 100%; min-width: 1500px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table thead th {
    background-color: var(--brand-soft); color: var(--brand-deep); font-size: 0.78rem; font-weight: 700;
    padding: 13px 20px; border-bottom: 1px solid var(--brand-line); white-space: nowrap;
}
.history-table td { padding: 14px 20px; border-bottom: 1px solid #e2e8f0; font-size: 0.88rem; vertical-align: middle; white-space: nowrap; background: #fff; }
.history-table tbody tr:hover td { background-color: #f6f9ff; }
.history-table tbody tr:last-child td { border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.cell-desc { white-space: normal !important; min-width: 260px; max-width: 360px; line-height: 1.45; }

.sticky-col { position: sticky; right: 0; box-shadow: -8px 0 8px -8px rgba(30, 58, 138, 0.18); }
.history-table thead th.sticky-col { background-color: var(--brand-soft); }
.history-table tbody tr:hover td.sticky-col { background-color: #f6f9ff; }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #64748b; font-weight: 600; }
.link-blue { color: var(--brand); font-weight: 600; }

.badge-nopol { border: 1px solid #93c5fd; padding: 3px 9px; border-radius: 6px; background: #dbeafe; color: var(--brand-deep); font-size: 0.8rem; font-weight: 700; white-space: nowrap; }
.chip { background: #dbeafe; color: var(--brand-deep); padding: 3px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
.empty-state { text-align: center; padding: 36px 20px !important; color: var(--muted); font-weight: 500; white-space: normal !important; }

.action-buttons { display: flex; gap: 6px; }
.btn-edit-sm, .btn-delete-sm, .btn-plain-sm {
    border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.8rem; font-family: inherit;
    transition: background-color 0.15s ease; white-space: nowrap;
}
.btn-edit-sm { background: var(--brand-soft); color: var(--brand-dark); }
.btn-edit-sm:hover { background: #dbeafe; }
.btn-delete-sm { background: #fff1f2; color: var(--danger); }
.btn-delete-sm:hover { background: #ffe4e6; }
.btn-plain-sm { background: #f1f5f9; color: #475569; }
.btn-plain-sm:hover { background: #e2e8f0; }

.footer-note {
    background-color: var(--brand-soft); padding: 12px 18px; border-radius: 10px;
    display: flex; align-items: center; gap: 10px; font-size: 0.83rem; color: var(--brand-deep);
    border: 1px solid var(--brand-line); margin-top: 16px;
}

/* Pewarnaan Harga, Jasa, Total pada tabel */
.history-table tbody td.font-bold.num:not(.text-orange):not(.text-green) { color: var(--brand-dark); }
.history-table tbody td.text-orange { color: var(--jasa); font-weight: 800; background: var(--jasa-soft) !important; }
.history-table tbody td.text-green { color: var(--total); font-weight: 800; background: var(--total-soft) !important; }

.history-table tbody tr:hover td.text-orange { background: #fef3c7 !important; }
.history-table tbody tr:hover td.text-green  { background: #fee2e2 !important; }

/* Hilangkan latar merah/hijau/oranye fallback */
.history-table tbody td.text-red, .history-table tbody td.cell-desc ~ td.text-orange { background: #fff !important; }
.history-table tbody tr:hover td.text-red, .history-table tbody tr:hover td.cell-desc ~ td.text-orange { background: #f6f9ff !important; }

/* Baris total di bawah tabel */
.history-table tfoot td {
    padding: 14px 20px; background: var(--brand-soft) !important; border-top: 2px solid var(--brand-line);
    font-size: 0.88rem; font-weight: 800; color: var(--brand-deep); white-space: nowrap;
}
.history-table tfoot td.num:not(.text-orange):not(.text-green) { color: var(--brand-dark); }
.history-table tfoot td.text-orange { color: var(--jasa); background: #fef3c7 !important; }
.history-table tfoot td.text-green  { color: var(--total-dark); background: #fee2e2 !important; }
.tfoot-label { text-align: right; }

/* ===== Filter periode ===== */
.filter-bar { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
.filter-year label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.8rem; color: #334155; }
.filter-year select {
    min-width: 110px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;
    font-family: inherit; font-size: 0.9rem; font-weight: 700; color: var(--ink); cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.filter-year select:hover { border-color: #93c5fd; }
.filter-year select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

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
.month-chip:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
.chip-count {
    min-width: 18px; padding: 0 6px; border-radius: 999px; background: var(--brand-soft); color: var(--brand-dark);
    font-size: 0.72rem; font-weight: 700; text-align: center; line-height: 18px;
}
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.22); color: #fff; }

.filter-sub { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin: 12px 0 14px; }
.filter-info { margin: 0; font-size: 0.82rem; color: var(--muted); line-height: 1.5; flex: 1; min-width: 240px; }
.filter-info strong { color: var(--ink); }

/* Pencarian di dalam tabel */
.row-search {
    display: flex; align-items: center; gap: 8px; width: 280px; max-width: 100%; height: 38px; box-sizing: border-box;
    padding: 0 10px; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; color: var(--brand);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.row-search:hover { border-color: #93c5fd; }
.row-search:focus-within { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.row-search input { flex: 1; min-width: 0; border: none; outline: none; background: transparent; font-family: inherit; font-size: 0.85rem; color: var(--ink); height: 100%; }
.row-search input::placeholder { color: #94a3b8; }

/* ===== NOTIFIKASI TOAST CUSTOM ===== */
.custom-toast {
    position: fixed; top: 24px; right: 24px; z-index: 9999; display: flex; align-items: center; gap: 14px;
    background: #fff; padding: 16px 20px; border-radius: 14px; box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.2);
    min-width: 280px; max-width: 380px; border-left: 5px solid; font-family: 'Plus Jakarta Sans', sans-serif;
}
.custom-toast.success { border-left-color: #10B981; }
.custom-toast.error { border-left-color: #EF4444; }

.toast-icon { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.custom-toast.success .toast-icon { background: #D1FAE5; color: #10B981; }
.custom-toast.error .toast-icon { background: #FEE2E2; color: #EF4444; }
.toast-icon svg { width: 16px; height: 16px; }

.toast-content { flex: 1; display: flex; flex-direction: column; }
.toast-title { font-weight: 800; font-size: 0.9rem; color: #0F1C35; margin-bottom: 2px; }
.toast-message { font-size: 0.82rem; color: #64748B; line-height: 1.4; }

.toast-close { background: transparent; border: none; color: #94A3B8; cursor: pointer; padding: 4px; border-radius: 6px; display: flex; align-items: center; transition: background 0.2s; }
.toast-close:hover { background: #F1F5F9; color: #0F1C35; }
.toast-close svg { width: 16px; height: 16px; }

.toast-anim-enter-active, .toast-anim-leave-active { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.toast-anim-enter-from { opacity: 0; transform: translateX(50px) scale(0.9); }
.toast-anim-leave-to { opacity: 0; transform: translateY(-20px) scale(0.95); }


/* ===== Modal ===== */
.modal-overlay {
    position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(3px);
    display: flex; justify-content: center; align-items: center; z-index: 1000; padding: 16px; box-sizing: border-box;
}
.overlay-top { z-index: 1100; }
.overlay-alert { z-index: 1200; }
.modal-content {
    background: #fff; border-radius: 18px; box-shadow: 0 28px 70px -14px rgba(30, 58, 138, 0.45);
    max-height: 92vh; display: flex; flex-direction: column; overflow: hidden;
    animation: modal-in 0.18s ease-out;
}
@keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(0.99); } to { opacity: 1; transform: none; } }
.wide-modal { width: 750px; max-width: 95vw; }
.small-modal { width: 460px; max-width: 95vw; }
.alert-modal { width: 420px; max-width: 95vw; }

.modal-header {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 20px 26px; background: var(--brand-soft); border-bottom: 1px solid var(--brand-line);
}
.modal-title-wrap { display: flex; align-items: center; gap: 14px; }
.modal-icon {
    width: 42px; height: 42px; border-radius: 12px; background: var(--brand); color: #fff;
    display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.5);
}
.modal-icon .ico { width: 22px; height: 22px; }
.modal-header h3 { margin: 0; font-size: 1.15rem; font-weight: 800; letter-spacing: -0.01em; color: var(--ink); }
.modal-sub { margin: 2px 0 0; font-size: 0.82rem; color: var(--muted); }
.close-btn { background: none; border: none; font-size: 1.6rem; line-height: 1; cursor: pointer; color: var(--muted); border-radius: 8px; padding: 2px 10px; }
.close-btn:hover { background: #dbeafe; color: var(--brand-deep); }

.modal-body { padding: 22px 26px 8px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; }

/* ===== Modal Hapus (Desain Baru) ===== */
.confirm-modal { width: 420px; border-radius: 14px; overflow: hidden; background: #fff; }
.header-confirm {
    display: flex; align-items: center; gap: 16px;
    padding: 24px 28px; background: #f5f9ff; border-bottom: 1px solid #bfdbfe;
}
.icon-confirm {
    width: 48px; height: 48px; border-radius: 12px; background: #2563eb; color: #fff;
    display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.4);
    flex-shrink: 0;
}
.icon-confirm svg { width: 24px; height: 24px; }
.title-confirm { margin: 0 0 6px 0; font-size: 1.15rem; font-weight: 800; color: #0f172a; }
.sub-confirm { margin: 0; font-size: 0.85rem; color: #ef4444; }

.body-confirm { padding: 32px 28px; text-align: center; border-bottom: 1px solid #e2e8f0; background: #fff; }
.text-confirm { font-size: 0.95rem; color: #475569; line-height: 1.6; margin: 0; font-weight: 500; }

.actions-confirm { padding: 18px 28px; display: flex; justify-content: center; gap: 14px; background: #fff; }
.btn-cancel {
    background-color: #fff; color: #334155; border: 1px solid #cbd5e1;
    padding: 10px 24px; border-radius: 8px; cursor: pointer; font-weight: 600; font-family: inherit; font-size: 0.92rem;
    transition: background-color 0.15s ease;
}
.btn-cancel:hover { background-color: #f1f5f9; }
.btn-cancel:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }

.btn-danger {
    background-color: #ef4444; color: white; border: none;
    padding: 10px 24px; border-radius: 8px; cursor: pointer; font-weight: 700; font-family: inherit; font-size: 0.92rem;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35); transition: background-color 0.15s ease;
}
.btn-danger:hover { background-color: #dc2626; }
.btn-danger:focus-visible { outline: 2px solid #ef4444; outline-offset: 2px; }

/* Bagian-bagian formulir */
.form-section {
    display: flex; flex-direction: column; gap: 14px;
    border: 1px solid var(--line); border-radius: 14px; padding: 16px 18px 18px; background: #fff;
}
.section-head { display: flex; align-items: center; gap: 12px; }
.section-ico {
    width: 34px; height: 34px; border-radius: 10px; background: var(--brand-soft); color: var(--brand);
    border: 1px solid var(--brand-line); display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.section-ico .ico { width: 18px; height: 18px; }
.section-title { margin: 0; font-size: 0.95rem; font-weight: 800; color: var(--ink); letter-spacing: -0.01em; }
.section-desc { margin: 1px 0 0; font-size: 0.8rem; color: var(--muted); }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 16px; }
.span-2 { grid-column: span 2; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.82rem; color: #334155; }
.req { color: var(--danger); font-weight: 700; }
.opt { color: #94a3b8; font-weight: 500; }
.form-group input, .form-group select {
    width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;
    font-family: inherit; font-size: 0.9rem; color: var(--ink); background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.form-group input:hover, .form-group select:hover { border-color: #93c5fd; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.input-locked { background: #f1f5f9 !important; color: var(--muted) !important; cursor: not-allowed; }

.field-hint { margin: 6px 0 0; font-size: 0.76rem; color: var(--muted); line-height: 1.4; }
.hint-warn { color: var(--amber); }
.field-error { margin: 6px 0 0; font-size: 0.78rem; font-weight: 600; color: var(--danger); }
.has-error input, .has-error select { border-color: #f43f5e; background: #fff8f9; }
.has-error input:focus, .has-error select:focus { box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18); border-color: #f43f5e; }
.has-error .input-rp { border-color: #f43f5e; background: #fff8f9; }
.has-error .input-rp:focus-within { border-color: #f43f5e; box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18); }
.has-error .rp-text { background: #ffe4e6; color: var(--danger); border-color: #fecdd3; }
.link-btn { background: none; border: none; padding: 0; margin-left: 4px; font: inherit; font-weight: 700; color: var(--brand-dark); cursor: pointer; text-decoration: underline; text-underline-offset: 2px; }

/* Pilihan + tombol kelola */
.select-row { display: flex; gap: 8px; align-items: stretch; }
.select-row select { flex: 1; min-width: 0; }
.btn-manage {
    display: inline-flex; align-items: center; gap: 6px; padding: 0 12px; border-radius: 10px; cursor: pointer;
    background: #fff; color: var(--brand-dark); border: 1px solid var(--brand-line); font-family: inherit;
    font-size: 0.8rem; font-weight: 700; white-space: nowrap; transition: background-color 0.15s ease;
}
.btn-manage:hover { background: var(--brand-soft); }

/* Input dengan awalan Rp */
.input-rp { display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; transition: border-color 0.15s ease, box-shadow 0.15s ease; }
.input-rp:hover { border-color: #93c5fd; }
.input-rp:focus-within { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.rp-text { background-color: var(--brand-soft); padding: 10px 14px; color: var(--brand-dark); font-weight: 700; border-right: 1px solid var(--brand-line); font-size: 0.88rem; }
.input-rp input { border: none !important; box-shadow: none !important; border-radius: 0 !important; width: 100%; padding: 10px 14px !important; outline: none; font-weight: 700; color: var(--ink); font-size: 0.95rem; font-variant-numeric: tabular-nums; }

/* Kartu hasil total di formulir */
.result-card {
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    background: var(--total-soft); border: 1px solid var(--total-line); border-radius: 12px; padding: 14px 16px;
}
.result-card .result-label { display: block; font-weight: 800; font-size: 0.95rem; color: var(--total-dark); }
.result-card .result-hint { display: block; font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
.result-card .input-readonly-wrapper { background-color: #fff; border-color: var(--total-line); min-width: 220px; }
.result-card .input-readonly-wrapper:hover { border-color: var(--total-line); }
.result-card .rp-text { background: #fee2e2; color: var(--total-dark); border-right-color: var(--total-line); }
.result-card .input-readonly { background-color: transparent !important; color: var(--total) !important; font-size: 1.1rem !important; }

.modal-actions {
    display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 8px;
    padding: 16px 26px; border-top: 1px solid var(--line); background: #fff;
}
.actions-note { margin-right: auto; font-size: 0.78rem; color: var(--muted); }

/* ===== Kelola pilihan ===== */
.kelola-body { padding: 20px 26px 4px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; }
.kelola-add { display: flex; gap: 8px; }
.kelola-add input, .kelola-edit-input {
    flex: 1; min-width: 0; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;
    font-family: inherit; font-size: 0.9rem; color: var(--ink);
}
.kelola-add input:focus, .kelola-edit-input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.kelola-list { list-style: none; margin: 0; padding: 0; border: 1px solid var(--line); border-radius: 12px; max-height: 280px; overflow-y: auto; }
.kelola-item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-bottom: 1px solid #eef2f9; }
.kelola-item:last-child { border-bottom: none; }
.kelola-name { font-weight: 600; font-size: 0.9rem; color: var(--ink); overflow-wrap: anywhere; }
.kelola-actions { display: flex; gap: 6px; flex-shrink: 0; }
.kelola-empty { padding: 22px 14px; text-align: center; font-size: 0.85rem; color: var(--muted); }
.tahun-alasan { font-size: 0.78rem; font-weight: 600; color: var(--muted); white-space: nowrap; }
.chip-aktif { margin-left: 8px; font-size: 0.72rem; }
.tahun-note { margin: 0; font-size: 0.78rem; color: var(--muted); line-height: 1.5; }

/* ===== Pencarian armada ===== */
.search-box { position: relative; width: 380px; max-width: 100%; }
.search-field {
    display: flex; align-items: center; gap: 10px; background: #fff;
    border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 12px; height: 44px;
    box-shadow: 0 1px 2px rgba(30, 58, 138, 0.05);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.search-field:hover { border-color: #93c5fd; }
.search-field.is-focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.search-ico { width: 18px; height: 18px; color: var(--brand); }
.search-field input {
    flex: 1; min-width: 0; border: none; outline: none; background: transparent;
    font-family: inherit; font-size: 0.9rem; color: var(--ink); height: 100%;
}
.search-field input::placeholder { color: #94a3b8; }
.search-kbd {
    font-family: inherit; font-size: 0.7rem; font-weight: 600; color: var(--muted);
    background: var(--brand-soft); border: 1px solid var(--brand-line); border-radius: 6px; padding: 2px 7px; white-space: nowrap;
}
.search-clear {
    border: none; background: var(--brand-soft); color: var(--brand-dark); width: 22px; height: 22px; border-radius: 50%;
    cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center;
}
.search-clear:hover { background: #dbeafe; }
.search-clear:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

.search-results {
    position: absolute; top: calc(100% + 8px); left: 0; right: 0; z-index: 50;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 6px;
    box-shadow: 0 18px 40px -12px rgba(30, 58, 138, 0.3);
    max-height: 340px; overflow-y: auto;
}
.search-item {
    width: 100%; display: flex; align-items: center; gap: 12px; text-align: left;
    background: transparent; border: none; border-radius: 9px; padding: 9px 10px; cursor: pointer; font-family: inherit;
}
.search-item.active { background: var(--brand-soft); }
.search-avatar {
    width: 34px; height: 34px; border-radius: 50%; background: var(--brand); color: #fff; font-weight: 700; font-size: 0.85rem;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.search-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1px; }
.search-name { font-weight: 700; font-size: 0.88rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.search-meta { font-size: 0.78rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.search-item mark, .search-results mark { background: #dbeafe; color: var(--brand-deep); border-radius: 3px; padding: 0 1px; }
.search-empty { padding: 18px 12px; text-align: center; font-size: 0.85rem; color: var(--muted); }

/* ===== Pop up data belum lengkap ===== */
.alert-body { padding: 28px 26px 8px; text-align: center; overflow-y: auto; }
.alert-icon {
    width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 14px;
    background: #fff1f2; color: var(--danger); border: 1px solid #fecdd3;
    display: flex; align-items: center; justify-content: center;
}
.alert-icon .ico { width: 26px; height: 26px; }
.alert-body h3 { margin: 0 0 6px; font-size: 1.15rem; font-weight: 800; color: var(--ink); }
.alert-desc { margin: 0 0 14px; font-size: 0.88rem; color: var(--muted); line-height: 1.5; }
.alert-list {
    list-style: none; margin: 0 0 8px; padding: 12px 14px; text-align: left;
    background: #fff8f9; border: 1px solid #fecdd3; border-radius: 12px;
    display: flex; flex-direction: column; gap: 8px;
}
.alert-list li { position: relative; padding-left: 20px; font-size: 0.88rem; font-weight: 600; color: var(--ink); }
.alert-list li::before { content: ''; position: absolute; left: 4px; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: #f43f5e; }
.alert-actions { justify-content: center; border-top: none; margin-top: 0; padding-top: 12px; }
.alert-actions .btn-primary { width: 100%; }

/* Sorotan sebentar pada baris yang baru disimpan */
@keyframes flash-row { from { background-color: #bfdbfe; } to { background-color: #fff; } }
.row-flash td { animation: flash-row 2s ease-out; }
@media (prefers-reduced-motion: reduce) { .row-flash td { animation: none; } }

/* Responsif */
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .stats-grid { grid-template-columns: 1fr; }
    .search-box { width: 100%; }
    .search-kbd { display: none; }
    .row-search { width: 100%; }
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .modal-header, .modal-body, .modal-actions, .kelola-body { padding-left: 16px; padding-right: 16px; }
    .form-section { padding: 14px; }
    .input-readonly-wrapper { min-width: 0; width: 100%; }
    .actions-note { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    .modal-content { animation: none; }
}
</style>