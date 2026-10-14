<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Dashboard Manajemen Armada</h1>
                <p>Perjalanan, sopir tetap, dan biaya operasional dalam satu tempat.</p>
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
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2-7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <span class="stat-label">Total perjalanan</span>
                </div>
                <strong class="stat-value">{{ ringkas.trip }}</strong>
            </div>
            <div class="stat-card">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 7l3-3h11"/><circle cx="16.5" cy="13.5" r="1.2"/></svg>
                    </span>
                    <span class="stat-label">Total ongkos mobil</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.ongkos) }}</strong>
            </div>
            <div class="stat-card stat-amber">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg>
                    </span>
                    <span class="stat-label">Total uang jalan</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.uj) }}</strong>
            </div>
            <div class="stat-card stat-green">
                <div class="card-head">
                    <span class="card-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/></svg>
                    </span>
                    <span class="stat-label">Total pendapatan</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkas.pend) }}</strong>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>History {{ armadaSekarang.nama_armada }}</h2>
                        <span class="badge-blue">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                            Sopir tetap: {{ armadaSekarang.nama_sopir }} ({{ armadaSekarang.plat_nomor || '' }})
                        </span>
                    </div>
                    <p class="subtitle">Riwayat perjalanan khusus mobil dan sopir penanggung jawab tetap ini.</p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah perjalanan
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
            <p class="filter-info">
                Menampilkan <strong>{{ dataTampil.length }}</strong> perjalanan pada <strong>{{ labelPeriode }}</strong>,
                diurutkan dari tanggal terlama di atas sampai terbaru di bawah.
            </p>

            <div class="table-wrapper">
                <div class="table-title">
                    <span class="table-title-text">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                        Histori mobil {{ armadaSekarang.nama_armada }} · {{ armadaSekarang.plat_nomor }} · {{ labelPeriode }}
                    </span>
                    <span class="table-count">{{ dataTampil.length }} data</span>
                </div>
                <div class="table-responsive" ref="tabelRef">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Sopir</th>
                                <th>Nopol</th>
                                <th>Asal</th>
                                <th>Tonase</th>
                                <th>Tujuan</th>
                                <th>Muatan</th>
                                <th class="num">Ongkos mobil</th>
                                <th class="num">Uang jalan</th>
                                <th>Sumber uang jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                                <th class="sticky-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in dataTampil" :key="item.id" :data-id="item.id">
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td><span class="link-blue">{{ formatTanggal(item.tanggal) }}</span></td>
                                <td class="font-bold">{{ item.nama_sopir }}</td>
                                <td><span class="badge-nopol">{{ item.nopol }}</span></td>
                                <td>{{ item.asal }}</td>
                                <td><span class="link-blue">{{ item.tonase }} Kg</span></td>
                                <td>{{ item.tujuan }}</td>
                                <td><span class="chip">{{ item.muatan }}</span></td>
                                <td class="font-bold num">{{ formatRupiah(item.ongkos) }}</td>
                                <td class="font-bold text-orange num">{{ formatRupiah(item.uang_jalan) }}</td>
                                <td class="col-sumber">{{ item.sumber_uang_jalan }}</td>
                                <td class="font-bold num" :class="Number(item.pendapatan) < 0 ? 'text-orange' : 'text-green'">{{ formatRupiah(item.pendapatan) }}</td>

                                <td>{{ item.keterangan || '-' }}</td>
                                <td class="sticky-col">
                                    <div class="action-buttons">
                                        <button class="btn-edit-sm" @click="bukaModalEdit(item)">Edit</button>
                                        <button class="btn-delete-sm" @click="konfirmasiHapus(item.id)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="dataTampil.length === 0 && siapTampil">
                                <td colspan="14" class="empty-state">
                                    <template v-if="dataHistory.length === 0">
                                        Belum ada perjalanan untuk armada ini. Klik "Tambah perjalanan" untuk mencatat yang pertama.
                                    </template>
                                    <template v-else>
                                        Belum ada perjalanan pada {{ labelPeriode }}. Pilih bulan lain di atas, atau klik "Tambah perjalanan".
                                    </template>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataTampil.length > 0">
                            <tr>
                                <td colspan="5" class="tfoot-label">Total {{ labelPeriode }}</td>
                                <td class="num">{{ formatNumber(ringkas.tonase) }} Kg</td>
                                <td colspan="2"></td>
                                <td class="num">{{ formatRupiah(ringkas.ongkos) }}</td>
                                <td class="num text-orange">{{ formatRupiah(ringkas.uj) }}</td>
                                <td></td>
                                <td class="num text-green">{{ formatRupiah(ringkas.pend) }}</td>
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

        <!-- ===== MODAL KONFIRMASI HAPUS HISTORY ===== -->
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
                    <p class="text-confirm">Yakin ingin menghapus perjalanan ini dari sistem<br>secara permanen?</p>
                </div>
                <div class="actions-confirm">
                    <button class="btn-cancel" @click="batalHapus">Batal</button>
                    <button class="btn-danger" @click="prosesHapus">Ya, Hapus Data</button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL TAMBAH / EDIT PERJALANAN ===== -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content wide-modal" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <span class="modal-icon">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
                        </span>
                        <div>
                            <h3>{{ isEdit ? 'Edit data perjalanan' : 'Tambah data perjalanan' }}</h3>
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
                                <p class="section-desc">Kapan perjalanan dilakukan dan siapa yang membawa mobil.</p>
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
                                <input type="text" v-model="form.nama_sopir" placeholder="Nama sopir yang membawa mobil" />
                                <p v-if="sopirBerbeda" class="field-hint hint-warn">
                                    Berbeda dari sopir tetap ({{ armadaSekarang.nama_sopir }}).
                                    <button type="button" class="link-btn" @click="form.nama_sopir = armadaSekarang.nama_sopir">Kembalikan ke sopir tetap</button>
                                </p>
                                <p v-else class="field-hint">Terisi otomatis dengan sopir tetap. Ganti hanya jika dibawa sopir pengganti.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Rute -->
                    <section class="form-section">
                        <div class="section-head">
                            <span class="section-ico">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            </span>
                            <div>
                                <h4 class="section-title">Rute perjalanan</h4>
                                <p class="section-desc">Dari mana barang diangkut dan ke mana dikirim.</p>
                            </div>
                        </div>
                        <div class="route-grid">
                            <div class="form-group" :class="{ 'has-error': errors.asal }">
                                <label>Asal barang <span class="req">*</span></label>
                                <div class="select-row">
                                    <select v-model="form.asal">
                                        <option value="" disabled>Pilih asal</option>
                                        <option v-for="a in listAsal" :key="a.id" :value="a.nama">{{ a.nama }}</option>
                                    </select>
                                    <button type="button" class="btn-manage" title="Tambah, ubah, atau hapus pilihan asal" @click="bukaKelola('asal')">
                                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        Kelola
                                    </button>
                                </div>
                                <p v-if="errors.asal" class="field-error">{{ errors.asal }}</p>
                            </div>

                            <span class="route-arrow" aria-hidden="true">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </span>

                            <div class="form-group" :class="{ 'has-error': errors.tujuan }">
                                <label>Tujuan barang <span class="req">*</span></label>
                                <div class="select-row">
                                    <select v-model="form.tujuan">
                                        <option value="" disabled>Pilih tujuan</option>
                                        <option v-for="t in listTujuan" :key="t.id" :value="t.nama">{{ t.nama }}</option>
                                    </select>
                                    <button type="button" class="btn-manage" title="Tambah, ubah, atau hapus pilihan tujuan" @click="bukaKelola('tujuan')">
                                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        Kelola
                                    </button>
                                </div>
                                <p v-if="errors.tujuan" class="field-error">{{ errors.tujuan }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Muatan -->
                    <section class="form-section">
                        <div class="section-head">
                            <span class="section-ico">
                                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                            </span>
                            <div>
                                <h4 class="section-title">Muatan</h4>
                                <p class="section-desc">Jenis barang yang dibawa dan beratnya.</p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group" :class="{ 'has-error': errors.muatan }">
                                <label>Jenis muatan <span class="req">*</span></label>
                                <div class="select-row">
                                    <select v-model="form.muatan">
                                        <option value="" disabled>Pilih muatan</option>
                                        <option v-for="m in listMuatan" :key="m.id" :value="m.nama">{{ m.nama }}</option>
                                    </select>
                                    <button type="button" class="btn-manage" title="Tambah, ubah, atau hapus pilihan muatan" @click="bukaKelola('muatan')">
                                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        Kelola
                                    </button>
                                </div>
                                <p v-if="errors.muatan" class="field-error">{{ errors.muatan }}</p>
                            </div>
                            <div class="form-group" :class="{ 'has-error': errors.tonase }">
                                <label>Berat muatan <span class="req">*</span></label>
                                <div class="input-rp">
                                    <input type="number" min="0" v-model="form.tonase" placeholder="0" />
                                    <span class="suffix-text">Kg</span>
                                </div>
                                <p v-if="errors.tonase" class="field-error">{{ errors.tonase }}</p>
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

                            <div class="form-group" :class="{ 'has-error': errors.ongkos }">
                                <label>Ongkos mobil <span class="req">*</span></label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="ongkosDisplay" placeholder="0" />
                                </div>
                                <p v-if="errors.ongkos" class="field-error">{{ errors.ongkos }}</p>
                                <p v-else class="field-hint">Uang yang diterima dari pengiriman.</p>
                            </div>
                            <div class="form-group" :class="{ 'has-error': errors.uang_jalan }">
                                <label>Uang jalan <span class="req">*</span></label>
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input type="text" inputmode="numeric" v-model="uangJalanDisplay" placeholder="0" />
                                </div>
                                <p v-if="errors.uang_jalan" class="field-error">{{ errors.uang_jalan }}</p>
                                <p v-else class="field-hint">Uang untuk sopir selama perjalanan. Isi 0 jika tidak ada.</p>
                            </div>

                            <div class="form-group span-2" :class="{ 'has-error': errors.sumber_uang_jalan }">
                                <label>Sumber uang jalan <span class="req">*</span></label>
                                <select v-model="form.sumber_uang_jalan">
                                    <option value="" disabled>Pilih sumber uang jalan</option>
                                    <option value="KEU BESAR">KEU BESAR</option>
                                    <option value="CV.Ageng Rejeki">CV.Ageng Rejeki</option>
                                    <option value="Keuangan Kendaraan">Keuangan Kendaraan</option>
                                </select>
                                <p v-if="errors.sumber_uang_jalan" class="field-error">{{ errors.sumber_uang_jalan }}</p>
                            </div>
                        </div>

                        <div class="result-card" :class="{ 'is-negative': form.pendapatan < 0 }">
                            <div>
                                <span class="result-label">Pendapatan bersih</span>
                                <span class="result-hint" v-if="form.pendapatan < 0">Uang jalan lebih besar dari ongkos mobil.</span>
                                <span class="result-hint" v-else>{{ formatRupiah(form.ongkos) }} dikurangi {{ formatRupiah(form.uang_jalan) }}, dihitung otomatis.</span>
                            </div>
                            <div class="input-rp input-readonly-wrapper">
                                <span class="rp-text">Rp</span>
                                <input type="text" :value="pendapatanDisplay" readonly class="input-readonly" placeholder="0" />
                            </div>
                        </div>
                    </section>

                    <!-- Catatan -->
                    <section class="form-section">
                        <div class="form-group">
                            <label>Keterangan <span class="opt">(boleh dikosongkan)</span></label>
                            <input type="text" v-model="form.keterangan" placeholder="Contoh: muatan dititip, jalan macet, ganti ban" />
                        </div>
                    </section>
                </div>

                <div class="modal-actions">
                    <span class="actions-note"><span class="req">*</span> wajib diisi</span>
                    <button class="btn-secondary" @click="tutupModal">Batal</button>
                    <button class="btn-primary" @click="simpanData">Simpan data</button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KELOLA PILIHAN (asal / tujuan / muatan) ===== -->
        <div v-if="kelolaAktif" class="modal-overlay overlay-top">
            <div class="modal-content small-modal" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <h3>Kelola pilihan {{ cfg.label }}</h3>
                        <p class="modal-sub">Perubahan di sini langsung muncul di formulir.</p>
                    </div>
                    <button class="close-btn" @click="tutupKelola" aria-label="Tutup">&times;</button>
                </div>

                <div class="kelola-body">
                    <div class="kelola-add">
                        <input
                            type="text"
                            v-model="namaBaru"
                            :placeholder="`Ketik ${cfg.label} baru`"
                            @keyup.enter="tambahPilihan"
                        />
                        <button type="button" class="btn-primary" @click="tambahPilihan">Tambah</button>
                    </div>

                    <ul class="kelola-list">
                        <li v-for="item in daftarKelola" :key="item.id" class="kelola-item">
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
                                    <button type="button" class="btn-delete-sm" @click="hapusPilihan(item)">Hapus</button>
                                </div>
                            </template>
                        </li>
                        <li v-if="daftarKelola.length === 0" class="kelola-empty">
                            Belum ada pilihan {{ cfg.label }}. Ketik namanya di atas lalu klik "Tambah".
                        </li>
                    </ul>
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
                    <p class="alert-desc">Data berikut wajib diisi sebelum perjalanan bisa disimpan:</p>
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
                    <p class="tahun-note">Tahun berjalan dan tahun yang sudah punya perjalanan tidak bisa dihapus, supaya data laporan tetap aman.</p>
                </div>

                <div class="modal-actions">
                    <button class="btn-primary" @click="showKelolaTahun = false">Selesai</button>
                </div>
            </div>
        </div>
    </div>
</template>

<!--
    PENTING: cache ditaruh di <script> biasa (level modul), BUKAN di <script setup>.
    Kode di <script setup> dijalankan ulang setiap komponen dibuat, sehingga "memori global"
    sebelumnya ikut reset tiap pindah menu dan memicu tampilan "Memuat...".
    Di level modul, cache hidup selama aplikasi berjalan -> pindah halaman langsung tampil.
-->
<script>
let globalArmadas = null;
let globalHistory = null;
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

// --- LOGIKA MODAL KONFIRMASI HAPUS HISTORY ---
const showConfirmModal = ref(false);
const historyToDelete = ref(null);

const konfirmasiHapus = (id) => {
    historyToDelete.value = id;
    showConfirmModal.value = true;
};

const batalHapus = () => {
    showConfirmModal.value = false;
    historyToDelete.value = null;
};

const prosesHapus = async () => {
    if (!historyToDelete.value) return;
    
    try {
        await axios.delete(`/api/history-mobil/${historyToDelete.value}`);
        fetchData(true);
        tampilkanNotifikasi('Data perjalanan berhasil dihapus!', 'success');
    } catch (error) {
        tampilkanNotifikasi('Gagal menghapus history perjalanan karena suatu kesalahan.', 'error');
        console.error(error);
    } finally {
        showConfirmModal.value = false;
        historyToDelete.value = null;
    }
};
// ----------------------------------------

// Fungsi SINKRON untuk ambil plat dari URL
const getNopolFromRoute = () => {
    let nopol = route.params.nopol || route.query.plat || '';
    if (nopol === 'history') nopol = route.query.plat || '';
    return nopol ? decodeURIComponent(nopol).trim() : '';
};

// Fungsi SINKRON untuk ambil data tanpa delay Async
const getCachedArmada = (nopol) => {
    if (!globalArmadas) return { nama_armada: '', plat_nomor: nopol, nama_sopir: '' };
    return globalArmadas.find(a => a.plat_nomor.trim().toLowerCase() === nopol.toLowerCase()) || { nama_armada: 'Tidak Ditemukan', plat_nomor: nopol, nama_sopir: '-' };
};

const getCachedHistory = (nopol) => {
    if (!globalHistory) return [];
    return globalHistory.filter(h => h.nopol && h.nopol.trim().toLowerCase() === nopol.toLowerCase());
};

// --- INISIALISASI STATE (langsung dari cache, 0 kedipan) ---
const currentNopol = getNopolFromRoute();
const armadaSekarang = ref(getCachedArmada(currentNopol));
const dataHistory = ref(getCachedHistory(currentNopol));
const daftarArmada = ref(globalArmadas || []); // untuk pencarian
const siapTampil = ref(!!globalHistory); // supaya "data kosong" tidak muncul sebelum data pertama tiba

const showModal = ref(false);
const isEdit = ref(false);
const errors = ref({});
const form = ref({
    id: null, tanggal: '', nama_sopir: '', nopol: '', asal: '', tonase: '', tujuan: '',
    muatan: '', ongkos: 0, uang_jalan: 0, sumber_uang_jalan: 'KEU BESAR', pendapatan: 0, keterangan: ''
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

// Urut tanggal naik (terlama di atas, terbaru di bawah).
// Kalau tanggalnya sama, data yang diinput lebih dulu (id lebih kecil) tetap di atas,
// sehingga perjalanan baru selalu muncul di paling bawah.
const urutkan = (list) => [...list].sort((a, b) => {
    const ta = (a.tanggal || '').toString().slice(0, 10);
    const tb = (b.tanggal || '').toString().slice(0, 10);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return (Number(a.id) || 0) - (Number(b.id) || 0);
});

// Saat data pertama tiba (atau pindah armada), langsung buka bulan terbaru yang ada isinya
watch(dataHistory, (list) => {
    if (periodeSudahDiatur || !siapTampil.value) return;
    periodeSudahDiatur = true;
    const tanggal = (list || []).map(h => (h.tanggal || '').toString().slice(0, 10)).filter(Boolean).sort();
    if (tanggal.length) {
        const p = periodeDari(tanggal[tanggal.length - 1]);
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
    }
}, { immediate: true });

// ----- Kelola tahun (CRUD) -----
const TAHUN_INI = sekarang.getFullYear();
const listTahun = ref([]);            // tahun yang disimpan di database: [{ id, nama: '2027' }]
const showKelolaTahun = ref(false);
const tahunBaru = ref('');

const fetchTahun = async () => {
    try {
        const res = await axios.get('/api/tahun');
        listTahun.value = res.data;
    } catch (e) { console.error('Gagal mengambil daftar tahun:', e); }
};

// Pilihan tahun di filter = tahun dari database + tahun yang sudah punya data + tahun berjalan.
// Jadi data lama tidak pernah "hilang" walau tahunnya belum didaftarkan.
const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    (listTahun.value || []).forEach(t => { const y = parseInt(t.nama, 10); if (y) s.add(y); });
    (dataHistory.value || []).forEach(h => { const p = periodeDari(h.tanggal); if (p.y) s.add(p.y); });
    return [...s].sort((a, b) => b - a);
});

const jumlahTahun = (y) => (dataHistory.value || []).filter(h => periodeDari(h.tanggal).y === y).length;

// Daftar di jendela Kelola tahun, lengkap dengan alasan kalau tidak boleh dihapus
const daftarTahunKelola = computed(() => tahunTersedia.value.map(y => {
    const tersimpan = (listTahun.value || []).find(t => parseInt(t.nama, 10) === y);
    const jumlah = jumlahTahun(y);
    let alasan = '';
    if (y === TAHUN_INI) alasan = 'Tahun berjalan';
    else if (jumlah > 0) alasan = `${jumlah} perjalanan`;
    else if (!tersimpan) alasan = 'Otomatis';
    return { nama: String(y), id: tersimpan ? tersimpan.id : null, alasan };
}));

// Saran tahun berikutnya (tahun terbesar + 1)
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
    } catch (e) { tampilkanNotifikasi('Gagal menambah tahun. Pastikan API tersedia.', 'error'); }
};

const hapusTahun = async (t) => {
    if (!t.id) return;
    if (!confirm(`Yakin hapus tahun ${t.nama} dari pilihan?`)) return;
    try {
        await axios.delete(`/api/tahun/${t.id}`);
        if (filterTahun.value === Number(t.nama)) filterTahun.value = TAHUN_INI; // kembali ke tahun berjalan
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${t.nama} berhasil dihapus.`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menghapus tahun.', 'error'); }
};

// Jumlah perjalanan per bulan pada tahun terpilih (indeks 0 = seluruh tahun)
const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    (dataHistory.value || []).forEach(h => {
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

// Data yang tampil di tabel: sudah difilter dan sudah diurutkan
const dataTampil = computed(() => urutkan(
    (dataHistory.value || []).filter(h => {
        const p = periodeDari(h.tanggal);
        return p.y === filterTahun.value && (filterBulan.value === 0 || p.m === filterBulan.value);
    })
));

// Gulir ke baris yang baru disimpan dan beri sorotan sebentar
const sorotBaris = (id) => {
    const el = tabelRef.value?.querySelector(`tr[data-id="${id}"]`);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    el.classList.add('row-flash');
    setTimeout(() => el.classList.remove('row-flash'), 2200);
};

// ===== Daftar pilihan: asal, tujuan, muatan =====
const listAsal = ref([]);
const listTujuan = ref([]);
const listMuatan = ref([]);

// Satu pengaturan untuk ketiga daftar, supaya logikanya tidak diulang
const kelolaConfig = {
    asal:   { label: 'asal',   endpoint: '/api/asal',   list: listAsal,   field: 'asal' },
    tujuan: { label: 'tujuan', endpoint: '/api/tujuan', list: listTujuan, field: 'tujuan' },
    muatan: { label: 'muatan', endpoint: '/api/muatan', list: listMuatan, field: 'muatan' }
};

const kelolaAktif = ref(null);   // 'asal' | 'tujuan' | 'muatan' | null
const namaBaru = ref('');
const editId = ref(null);
const editNama = ref('');

const cfg = computed(() => (kelolaAktif.value ? kelolaConfig[kelolaAktif.value] : null));
const daftarKelola = computed(() => (cfg.value ? cfg.value.list.value : []));

const muatUlang = async (kunci) => {
    try {
        const res = await axios.get(kelolaConfig[kunci].endpoint);
        kelolaConfig[kunci].list.value = res.data;
    } catch (e) { console.error(e); }
};

const bukaKelola = (kunci) => { kelolaAktif.value = kunci; namaBaru.value = ''; editId.value = null; };
const tutupKelola = () => { kelolaAktif.value = null; editId.value = null; };

const tambahPilihan = async () => {
    const nama = namaBaru.value.trim();
    if (!nama || !cfg.value) return;
    try {
        await axios.post(cfg.value.endpoint, { nama });
        namaBaru.value = '';
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi(`Berhasil menambah pilihan ${cfg.value.label}!`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menambah, mungkin nama sudah ada!', 'error'); }
};

const mulaiEdit = (item) => { editId.value = item.id; editNama.value = item.nama; };

const simpanEdit = async (item) => {
    const nama = editNama.value.trim();
    if (!nama || nama === item.nama) { editId.value = null; return; }
    try {
        await axios.put(`${cfg.value.endpoint}/${item.id}`, { nama });
        // Jika yang diedit sedang dipilih di form, ikut diperbarui
        if (form.value[cfg.value.field] === item.nama) form.value[cfg.value.field] = nama;
        editId.value = null;
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi(`Pilihan ${cfg.value.label} berhasil diubah.`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal mengedit data.', 'error'); }
};

const hapusPilihan = async (item) => {
    if (!confirm(`Yakin hapus pilihan "${item.nama}"?`)) return;
    try {
        await axios.delete(`${cfg.value.endpoint}/${item.id}`);
        if (form.value[cfg.value.field] === item.nama) form.value[cfg.value.field] = '';
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi('Pilihan berhasil dihapus.', 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menghapus data pilihan.', 'error'); }
};

// TARIK DATA BACKGROUND
const fetchData = async (forceRefresh = false) => {
    const nopolParam = getNopolFromRoute();
    if (!nopolParam) return;

    // Cek database HANYA JIKA memori kosong atau dipaksa refresh
    if (!globalArmadas || !globalHistory || forceRefresh) {
        try {
            const [resArmada, resHistory] = await Promise.all([
                axios.get('/api/armadas'),
                axios.get('/api/history-mobil')
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            daftarArmada.value = globalArmadas;

            // Update state setelah database ditarik
            armadaSekarang.value = getCachedArmada(nopolParam);
            dataHistory.value = getCachedHistory(nopolParam);
            siapTampil.value = true;
        } catch (error) {
            console.error("Gagal sinkron data:", error);
        }
    }
};

// DETEKSI KLIK DI SIDEBAR (seketika update state)
watch(() => [route.params.nopol, route.query.plat], () => {
    const newNopol = getNopolFromRoute();
    periodeSudahDiatur = false; // armada berganti -> buka bulan terbaru milik armada ini

    if (globalArmadas) {
        armadaSekarang.value = getCachedArmada(newNopol);
        dataHistory.value = getCachedHistory(newNopol);
    }

    fetchData(); // jalan di background
});

const handleArmadaUpdate = () => fetchData(true);

// Hitung otomatis pendapatan
watch([() => form.value.ongkos, () => form.value.uang_jalan], ([ongkosBaru, ujBaru]) => {
    form.value.pendapatan = (ongkosBaru || 0) - (ujBaru || 0);
});

// ===== Kolom wajib isi (satu sumber untuk validasi, pesan error, dan pop up) =====
const aturanWajib = [
    { key: 'tanggal',           label: 'Tanggal',             pesan: 'Tanggal belum diisi.',                       ok: f => !!f.tanggal },
    { key: 'asal',              label: 'Asal barang',         pesan: 'Pilih asal barang.',                         ok: f => !!f.asal },
    { key: 'tujuan',            label: 'Tujuan barang',       pesan: 'Pilih tujuan barang.',                       ok: f => !!f.tujuan },
    { key: 'muatan',            label: 'Jenis muatan',        pesan: 'Pilih jenis muatan.',                        ok: f => !!f.muatan },
    { key: 'tonase',            label: 'Berat muatan (Kg)',   pesan: 'Isi berat muatan, harus lebih dari 0.',      ok: f => Number(f.tonase) > 0 },
    { key: 'ongkos',            label: 'Ongkos mobil',        pesan: 'Isi ongkos mobil (isi 0 jika tidak ada).',   ok: f => f.ongkos !== '' && f.ongkos != null },
    { key: 'uang_jalan',        label: 'Uang jalan',          pesan: 'Isi uang jalan (isi 0 jika tidak ada).',     ok: f => f.uang_jalan !== '' && f.uang_jalan != null },
    { key: 'sumber_uang_jalan', label: 'Sumber uang jalan',   pesan: 'Pilih sumber uang jalan.',                   ok: f => !!f.sumber_uang_jalan }
];

// Hapus pesan error begitu kolomnya sudah diisi
watch(
    () => aturanWajib.map(a => form.value[a.key]),
    () => {
        aturanWajib.forEach(a => { if (errors.value[a.key] && a.ok(form.value)) delete errors.value[a.key]; });
    }
);

// Pop up "Data belum lengkap"
const showPeringatan = ref(false);
const daftarKurang = ref([]);
const tombolPeringatan = ref(null);

const tutupPeringatan = async () => {
    showPeringatan.value = false;
    await nextTick();
    // Gulir ke kolom pertama yang belum diisi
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

// Modal Handlers
const bukaModalTambah = () => {
    isEdit.value = false;
    errors.value = {};
    const today = new Date().toISOString().split('T')[0];
    form.value = {
        id: null, tanggal: today, nama_sopir: armadaSekarang.value.nama_sopir, nopol: armadaSekarang.value.plat_nomor,
        asal: '', tonase: '', tujuan: '', muatan: '', ongkos: '', uang_jalan: '', sumber_uang_jalan: 'KEU BESAR', pendapatan: 0, keterangan: ''
    };
    showPeringatan.value = false;
    showModal.value = true;
};
const bukaModalEdit = (item) => { isEdit.value = true; errors.value = {}; form.value = { ...item }; showModal.value = true; };
const tutupModal = () => { showModal.value = false; };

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
    form.value.ongkos = Number(form.value.ongkos) || 0;
    form.value.uang_jalan = Number(form.value.uang_jalan) || 0;
    form.value.pendapatan = form.value.ongkos - form.value.uang_jalan;

    try {
        if (isEdit.value) {
            await axios.put(`/api/history-mobil/${form.value.id}`, form.value);
            tampilkanNotifikasi('Data perjalanan berhasil diperbarui!', 'success');
        } else {
            await axios.post('/api/history-mobil', form.value);
            tampilkanNotifikasi('Data perjalanan baru berhasil ditambahkan!', 'success');
        }

        const baruDitambah = !isEdit.value;
        const idEdit = form.value.id;
        const p = periodeDari(form.value.tanggal);
        tutupModal();

        // Pindah ke bulan & tahun perjalanan yang baru disimpan, supaya langsung terlihat
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
        await fetchData(true);
        await nextTick();

        // Perjalanan baru = id terbesar di periode itu (posisinya paling bawah)
        const idSorot = baruDitambah
            ? dataTampil.value.reduce((mx, h) => Math.max(mx, Number(h.id) || 0), 0)
            : idEdit;
        if (idSorot) sorotBaris(idSorot);
    } catch (error) { 
        tampilkanNotifikasi('Terjadi kesalahan saat menyimpan data perjalanan.', 'error');
        console.error(error); 
    }
};

// Formatter & Computed Rupiah
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return '-'; const split = tgl.split('-'); return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
const formatNumber = (num) => (num == null || num === '') ? '' : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
const parseNumber = (str) => {
    if (!str) return 0;
    return parseInt(str.toString().replace(/[^0-9]/g, ''), 10) || 0;
};

// Kosong tetap '' (belum diisi), supaya bisa dibedakan dari angka 0 yang sengaja diketik
const ongkosDisplay = computed({ 
    get: () => {
        if (form.value.ongkos === 0) return '0';
        return formatNumber(form.value.ongkos);
    }, 
    set: (val) => { 
        if (val === '' || val === null) {
            form.value.ongkos = 0; // Jika dikosongkan, otomatis jadi 0 agar tidak error
        } else {
            form.value.ongkos = parseNumber(val);
        }
    } 
});


const uangJalanDisplay = computed({ get: () => formatNumber(form.value.uang_jalan), set: (val) => { form.value.uang_jalan = (val === '' || val == null) ? '' : parseNumber(val); } });

const pendapatanDisplay = computed(() => formatNumber(form.value.pendapatan));

// Ringkasan angka (hanya tampilan, dihitung dari data yang sudah ada)
const ringkas = computed(() => {
    const list = dataTampil.value || [];
    const sum = (k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
    return { trip: list.length, ongkos: sum('ongkos'), uj: sum('uang_jalan'), pend: sum('pendapatan'), tonase: sum('tonase') };
});

// ===== Pencarian supir / plat =====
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

// Pecah teks jadi bagian biasa & bagian yang cocok (untuk di-highlight tanpa v-html)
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

// Pindah ke history armada yang dipilih (watch route yang sudah ada akan langsung update tampilan)
const pilihArmada = (a) => {
    const plat = (a.plat_nomor || '').trim();
    if (!plat) return;
    const lama = route.params.nopol;
    searchQuery.value = '';
    searchOpen.value = false;
    searchInput.value?.blur();

    if (lama && lama !== 'history') {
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

// ===== Siklus hidup (semua dijadikan satu) =====
onMounted(() => {
    fetchData();
    muatUlang('asal');
    muatUlang('tujuan');
    muatUlang('muatan');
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
    --ink-soft: #334155;
    --muted: #64748b;
    --line: #e2e8f0;
    --line-soft: #f1f5f9;
    --surface: #ffffff;
    --surface-alt: #f8fafc;
    --brand: #2563eb;
    --brand-dark: #1d4ed8;
    --brand-deep: #1e3a8a;
    --brand-soft: #eff6ff;
    --brand-line: #bfdbfe;
    --bg: #f5f8fe;

    /* Warna angka di tabel: hanya teks, tanpa latar */
    --money-out: #be123c;   /* uang jalan */
    --money-in: #15803d;    /* pendapatan */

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

/* Header */
.page-header { margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.header-text h1 { font-size: 1.6rem; color: var(--ink); margin: 0 0 4px; font-weight: 800; letter-spacing: -0.02em; }
.header-text p { margin: 0; color: var(--muted); font-size: 0.92rem; }

/* ===== Ringkasan (kartu atas) ===== */
.stats-caption { margin: 0 0 10px; font-size: 0.85rem; color: var(--muted); }
.stats-caption strong { color: var(--brand-deep); }
.stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
.stat-card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 12px;
    padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;
    border-left: 4px solid var(--brand);
}
.stat-label { color: var(--muted); font-size: 0.8rem; font-weight: 600; }
.stat-value { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.01em; font-variant-numeric: tabular-nums; color: var(--ink); }

/* ===== Kartu utama (History) ===== */
.main-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 26px 26px 22px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 30px -18px rgba(30, 58, 138, 0.25);
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
}

/* Judul & tombol */
.card-top {
    display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;
    padding-bottom: 18px; border-bottom: 1px solid var(--line-soft);
}
.title-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; flex-wrap: wrap; }
.title-row h2 { margin: 0; font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; color: var(--ink); }
.badge-blue {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--surface-alt); color: var(--ink-soft); border: 1px solid var(--line);
    padding: 5px 12px; border-radius: 999px; font-size: 0.8rem; font-weight: 600;
}
.badge-blue .ico { color: var(--brand); }
.subtitle { margin: 0; color: var(--muted); font-size: 0.9rem; line-height: 1.5; }

/* Tombol */
.btn-primary, .btn-secondary {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.88rem;
    cursor: pointer; font-family: inherit; transition: background-color 0.15s ease, box-shadow 0.15s ease;
}
.btn-primary { background-color: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.3); }
.btn-primary:hover { background-color: var(--brand-dark); }
.btn-secondary { background-color: #fff; color: var(--ink-soft); border: 1px solid #cbd5e1; }
.btn-secondary:hover { background-color: var(--surface-alt); }
.btn-primary:focus-visible, .btn-secondary:focus-visible,
.btn-edit-sm:focus-visible, .btn-delete-sm:focus-visible, .btn-plain-sm:focus-visible,
.btn-manage:focus-visible, .link-btn:focus-visible, .close-btn:focus-visible, .btn-danger:focus-visible {
    outline: 2px solid var(--brand); outline-offset: 2px;
}
.btn-danger:focus-visible { outline: 2px solid #EF4444; }

/* ===== Filter periode ===== */
.filter-bar { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
.filter-year label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.78rem; color: var(--muted); }
.filter-year select {
    min-width: 110px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;
    font-family: inherit; font-size: 0.9rem; font-weight: 700; color: var(--ink); cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.filter-year select:hover { border-color: #93c5fd; }
.filter-year select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.select-row { display: flex; gap: 8px; align-items: stretch; }
.select-row select { flex: 1; min-width: 0; }
.btn-manage {
    display: inline-flex; align-items: center; gap: 6px; padding: 0 12px; border-radius: 10px; cursor: pointer;
    background: #fff; color: var(--brand-dark); border: 1px solid var(--brand-line); font-family: inherit;
    font-size: 0.8rem; font-weight: 700; white-space: nowrap; transition: background-color 0.15s ease;
}
.btn-manage:hover { background: var(--brand-soft); }

/* Pilihan bulan berbentuk segmen */
.month-chips {
    display: flex; flex-wrap: wrap; gap: 4px; flex: 1; min-width: 0;
    background: var(--surface-alt); border: 1px solid var(--line); border-radius: 12px; padding: 4px;
}
.month-chip {
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 11px; border-radius: 9px;
    border: 1px solid transparent; background: transparent; color: var(--ink-soft); cursor: pointer;
    font-family: inherit; font-size: 0.8rem; font-weight: 600;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.month-chip:hover { background: #fff; border-color: var(--line); }
.month-chip.empty { color: #94a3b8; }
.month-chip.active { background: var(--brand); color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.3); }
.month-chip:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
.chip-count {
    min-width: 18px; padding: 0 6px; border-radius: 999px; background: var(--brand-soft); color: var(--brand-dark);
    font-size: 0.7rem; font-weight: 700; text-align: center; line-height: 18px;
}
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.25); color: #fff; }

.filter-info { margin: -6px 0 0; font-size: 0.82rem; color: var(--muted); line-height: 1.5; }
.filter-info strong { color: var(--ink); }

/* ===== Tabel ===== */
.table-wrapper { border: 1px solid var(--line); border-radius: 12px; width: 100%; max-width: 100%; overflow: hidden; background: #fff; }
.table-title {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    background: var(--surface-alt); color: var(--ink); padding: 12px 18px; border-bottom: 1px solid var(--line);
    font-size: 0.86rem; font-weight: 700;
}
.table-title-text { display: inline-flex; align-items: center; gap: 8px; }
.table-title-text .ico { color: var(--brand); }
.table-count {
    font-size: 0.75rem; font-weight: 600; color: var(--muted); background: #fff;
    border: 1px solid var(--line); padding: 3px 10px; border-radius: 999px; white-space: nowrap;
}

.table-responsive { width: 100%; max-width: 100%; display: block; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; }
.table-responsive::-webkit-scrollbar { height: 8px; }
.table-responsive::-webkit-scrollbar-track { background: var(--surface-alt); }
.table-responsive::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

.history-table { width: 100%; min-width: 1800px; border-collapse: separate; border-spacing: 0; text-align: left; }
.history-table thead th {
    background: #fff; color: var(--muted); font-size: 0.74rem; font-weight: 700;
    padding: 11px 18px; border-bottom: 1px solid var(--line); white-space: nowrap;
}
.history-table td {
    padding: 13px 18px; border-bottom: 1px solid var(--line-soft); font-size: 0.87rem;
    vertical-align: middle; white-space: nowrap; background: #fff; color: var(--ink-soft);
}
.history-table tbody tr:hover td { background-color: var(--surface-alt); }
.history-table tbody tr:last-child td { border-bottom: none; }
.num { text-align: right; font-variant-numeric: tabular-nums; }
.history-table thead th.num { text-align: right; }

.sticky-col { position: sticky; right: 0; box-shadow: -8px 0 8px -8px rgba(15, 23, 42, 0.12); }
.history-table thead th.sticky-col { background: #fff; }
.history-table tbody tr:hover td.sticky-col { background-color: var(--surface-alt); }

.font-bold { font-weight: 700; color: var(--ink); }
.text-gray { color: #94a3b8; font-weight: 600; }
.link-blue { color: var(--brand-dark); font-weight: 600; }
.col-sumber { color: var(--ink-soft); font-weight: 600; }

/* Uang jalan & pendapatan: warna teks saja, tanpa latar */
.text-orange, .history-table tbody td.text-orange, .history-table tfoot td.text-orange {
    color: var(--money-out) !important; font-weight: 700; background: transparent !important;
}
.text-green, .history-table tbody td.text-green, .history-table tfoot td.text-green {
    color: var(--money-in) !important; font-weight: 700; background: transparent !important;
}
.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-green { background: var(--surface-alt) !important; }

.badge-nopol {
    border: 1px solid var(--brand-line); padding: 3px 9px; border-radius: 6px; background: var(--brand-soft);
    color: var(--brand-deep); font-size: 0.78rem; font-weight: 700; white-space: nowrap;
}
.chip {
    background: var(--surface-alt); color: var(--ink-soft); border: 1px solid var(--line);
    padding: 3px 10px; border-radius: 999px; font-size: 0.78rem; font-weight: 600;
}
.empty-state { text-align: center; padding: 36px 20px !important; color: var(--muted); font-weight: 500; }

.action-buttons { display: flex; gap: 6px; }
.btn-edit-sm, .btn-delete-sm, .btn-plain-sm {
    border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.78rem; font-family: inherit;
    transition: background-color 0.15s ease; white-space: nowrap;
}
.btn-edit-sm { background: var(--brand-soft); color: var(--brand-dark); }
.btn-edit-sm:hover { background: #dbeafe; }
.btn-delete-sm { background: #fff1f2; color: var(--money-out); }
.btn-delete-sm:hover { background: #ffe4e6; }
.btn-plain-sm { background: var(--line-soft); color: var(--ink-soft); }
.btn-plain-sm:hover { background: var(--line); }

/* Baris total */
.history-table tfoot td {
    padding: 13px 18px; background: var(--surface-alt) !important; border-top: 1px solid #cbd5e1;
    font-size: 0.87rem; font-weight: 800; color: var(--ink); white-space: nowrap;
}
.tfoot-label { text-align: right; }

/* Catatan bawah */
.footer-note {
    background: var(--surface-alt); padding: 12px 16px; border-radius: 10px;
    display: flex; align-items: center; gap: 10px; font-size: 0.8rem; color: var(--muted);
    border: 1px solid var(--line);
}
.footer-note .ico { color: var(--brand); }

/* ===== NOTIFIKASI TOAST CUSTOM ===== */
.custom-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fff;
    padding: 16px 20px;
    border-radius: 14px;
    box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.2);
    min-width: 280px;
    max-width: 380px;
    border-left: 5px solid;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.custom-toast.success { border-left-color: #10B981; }
.custom-toast.error { border-left-color: #EF4444; }

.toast-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.custom-toast.success .toast-icon { background: #D1FAE5; color: #10B981; }
.custom-toast.error .toast-icon { background: #FEE2E2; color: #EF4444; }
.toast-icon svg { width: 16px; height: 16px; }

.toast-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.toast-title { font-weight: 800; font-size: 0.9rem; color: #0F1C35; margin-bottom: 2px; }
.toast-message { font-size: 0.82rem; color: #64748B; line-height: 1.4; }

.toast-close {
    background: transparent;
    border: none;
    color: #94A3B8;
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    transition: background 0.2s;
}
.toast-close:hover { background: #F1F5F9; color: #0F1C35; }
.toast-close svg { width: 16px; height: 16px; }

/* Animasi Masuk/Keluar Toast */
.toast-anim-enter-active, .toast-anim-leave-active { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.toast-anim-enter-from { opacity: 0; transform: translateX(50px) scale(0.9); }
.toast-anim-leave-to { opacity: 0; transform: translateY(-20px) scale(0.95); }

/* ===== Modal Umum & Overlay ===== */
.modal-overlay {
    position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(3px);
    display: flex; justify-content: center; align-items: center; z-index: 1000; padding: 16px; box-sizing: border-box;
}
.overlay-top { z-index: 1100; }
.modal-content {
    background: #fff; border-radius: 18px; box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    max-height: 92vh; display: flex; flex-direction: column; overflow: hidden;
    animation: modal-in 0.18s ease-out;
}
@keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(0.99); } to { opacity: 1; transform: none; } }
.wide-modal { width: 750px; max-width: 95vw; }
.small-modal { width: 460px; max-width: 95vw; }

.modal-header {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 20px 26px; background: var(--surface-alt); border-bottom: 1px solid var(--line);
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
.close-btn:hover { background: var(--line-soft); color: var(--ink); }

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

.actions-confirm {
    padding: 18px 28px; display: flex; justify-content: center; gap: 14px; background: #fff;
}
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

/* ==================================== */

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
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.82rem; color: var(--ink-soft); }
.req { color: var(--money-out); font-weight: 700; }
.opt { color: #94a3b8; font-weight: 500; }
.form-group input, .form-group select {
    width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;
    font-family: inherit; font-size: 0.9rem; color: var(--ink); background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.form-group input:hover, .form-group select:hover { border-color: #93c5fd; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.input-locked { background: var(--line-soft) !important; color: var(--muted) !important; cursor: not-allowed; }

.field-hint { margin: 6px 0 0; font-size: 0.76rem; color: var(--muted); line-height: 1.4; }
.hint-warn { color: #b45309; }
.field-error { margin: 6px 0 0; font-size: 0.78rem; font-weight: 600; color: var(--money-out); }
.has-error input, .has-error select { border-color: #f43f5e; background: #fff8f9; }
.has-error input:focus, .has-error select:focus { box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18); border-color: #f43f5e; }
.has-error .input-rp { border-color: #f43f5e; background: #fff8f9; }
.has-error .input-rp:focus-within { border-color: #f43f5e; box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18); }
.has-error .rp-text, .has-error .suffix-text { background: #ffe4e6; color: var(--money-out); border-color: #fecdd3; }
.link-btn { background: none; border: none; padding: 0; margin-left: 4px; font: inherit; font-weight: 700; color: var(--brand-dark); cursor: pointer; text-decoration: underline; text-underline-offset: 2px; }

/* Rute: asal -> tujuan */
.route-grid { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); gap: 0 12px; align-items: start; }
.route-arrow {
    margin-top: 30px; width: 32px; height: 32px; border-radius: 50%; background: var(--brand-soft); color: var(--brand);
    border: 1px solid var(--brand-line); display: flex; align-items: center; justify-content: center;
}

/* Input dengan awalan Rp / akhiran Kg */
.input-rp { display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; transition: border-color 0.15s ease, box-shadow 0.15s ease; }
.input-rp:hover { border-color: #93c5fd; }
.input-rp:focus-within { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }
.rp-text { background-color: var(--surface-alt); padding: 10px 14px; color: var(--ink-soft); font-weight: 700; border-right: 1px solid var(--line); font-size: 0.88rem; }
.suffix-text { background-color: var(--surface-alt); padding: 10px 14px; color: var(--ink-soft); font-weight: 700; border-left: 1px solid var(--line); font-size: 0.88rem; }
.input-rp input { border: none !important; box-shadow: none !important; border-radius: 0 !important; width: 100%; padding: 10px 14px !important; outline: none; font-weight: 700; color: var(--ink); font-size: 0.95rem; font-variant-numeric: tabular-nums; }

/* Kartu hasil pendapatan */
.result-card {
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    background: var(--surface-alt); border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px;
}
.result-label { display: block; font-weight: 800; font-size: 0.92rem; color: var(--ink); }
.result-hint { display: block; font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
.input-readonly-wrapper { background-color: #fff; border-color: var(--line); min-width: 220px; }
.input-readonly-wrapper:hover { border-color: var(--line); }
.input-readonly { background-color: transparent !important; color: var(--money-in) !important; font-size: 1.1rem !important; }
.result-card.is-negative { background: #fff1f2; border-color: #fecdd3; }
.result-card.is-negative .result-label { color: var(--money-out); }
.result-card.is-negative .result-hint { color: var(--money-out); }
.result-card.is-negative .input-readonly { color: var(--money-out) !important; }
.result-card.is-negative .input-readonly-wrapper { border-color: #fecdd3; }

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
.kelola-item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-bottom: 1px solid var(--line-soft); }
.kelola-item:last-child { border-bottom: none; }
.kelola-name { font-weight: 600; font-size: 0.9rem; color: var(--ink); overflow-wrap: anywhere; }
.kelola-actions { display: flex; gap: 6px; flex-shrink: 0; }
.kelola-empty { padding: 22px 14px; text-align: center; font-size: 0.85rem; color: var(--muted); }

/* ===== Pencarian ===== */
.search-box { position: relative; width: 380px; max-width: 100%; }
.search-field {
    display: flex; align-items: center; gap: 10px; background: #fff;
    border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 12px; height: 44px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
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
    background: var(--surface-alt); border: 1px solid var(--line); border-radius: 6px; padding: 2px 7px; white-space: nowrap;
}
.search-clear {
    border: none; background: var(--line-soft); color: var(--ink-soft); width: 22px; height: 22px; border-radius: 50%;
    cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center;
}
.search-clear:hover { background: var(--line); }
.search-clear:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

.search-results {
    position: absolute; top: calc(100% + 8px); left: 0; right: 0; z-index: 50;
    background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 6px;
    box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.25);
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
.overlay-alert { z-index: 1200; }
.alert-modal { width: 420px; max-width: 95vw; }
.alert-body { padding: 28px 26px 8px; text-align: center; overflow-y: auto; }
.alert-icon {
    width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 14px;
    background: #fff1f2; color: var(--money-out); border: 1px solid #fecdd3;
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
.alert-list li::before {
    content: ''; position: absolute; left: 4px; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: #f43f5e;
}
.alert-actions { justify-content: center; border-top: none; margin-top: 0; padding-top: 12px; }
.alert-actions .btn-primary { width: 100%; }

/* Kelola tahun */
.filter-year .select-row { align-items: stretch; }
.tahun-alasan { font-size: 0.78rem; font-weight: 600; color: var(--muted); white-space: nowrap; }
.chip-aktif { margin-left: 8px; font-size: 0.7rem; }
.tahun-note { margin: 0; font-size: 0.78rem; color: var(--muted); line-height: 1.5; }

/* Sorotan sebentar pada baris yang baru disimpan */
@keyframes flash-row { from { background-color: #dbeafe; } to { background-color: #fff; } }
.row-flash td { animation: flash-row 2s ease-out; }
@media (prefers-reduced-motion: reduce) {
    .row-flash td, .modal-content { animation: none; }
}

/* ===== Kartu ringkasan: ikon + latar ===== */
.card-head { display: flex; align-items: center; gap: 10px; }
.card-ico {
    width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.card-ico svg { width: 18px; height: 18px; }

/* Total perjalanan = biru muda */
.stats-grid .stat-card:first-child {
    background: #eef4ff;
    border-color: #93c5fd;
    border-left-color: var(--brand);
}
.stats-grid .stat-card:first-child .card-ico { background: #dbeafe; color: var(--brand-dark); }

/* Total ongkos mobil = biru tua, teks putih */
.stats-grid .stat-card:nth-child(2) {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}
.stats-grid .stat-card:nth-child(2) .stat-label { color: rgba(255, 255, 255, 0.85); }
.stats-grid .stat-card:nth-child(2) .stat-value { color: #fff; }

/* Total uang jalan = merah, teks putih */
.stats-grid .stat-card.stat-amber {
    background: #dc2626;
    border-color: #dc2626;
    border-left-color: #b91c1c;
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}
.stats-grid .stat-card.stat-amber .stat-label { color: rgba(255, 255, 255, 0.85); }
.stats-grid .stat-card.stat-amber .stat-value { color: #fff; }

/* Total pendapatan = hijau, teks putih */
.stats-grid .stat-card.stat-green {
    background: #15803d;
    border-color: #15803d;
    border-left-color: #166534;
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}
.stats-grid .stat-card.stat-green .stat-label { color: rgba(255, 255, 255, 0.85); }
.stats-grid .stat-card.stat-green .stat-value { color: #fff; }

.stats-grid .stat-card:nth-child(2) .card-ico,
.stats-grid .stat-card.stat-amber .card-ico,
.stats-grid .stat-card.stat-green .card-ico {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}

/* Responsif */
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) {
    .page-container { padding: 18px 14px 32px; }
    .stats-grid { grid-template-columns: 1fr; }
    .search-box { width: 100%; }
    .search-kbd { display: none; }
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .route-grid { grid-template-columns: 1fr; gap: 14px; }
    .route-arrow { display: none; }
    .modal-header, .modal-body, .modal-actions, .kelola-body { padding-left: 16px; padding-right: 16px; }
    .form-section { padding: 14px; }
    .input-readonly-wrapper { min-width: 0; width: 100%; }
    .actions-note { display: none; }
    .main-card { padding: 18px 14px; }
}

/* ===== TAMPILAN BERWARNA + GARIS PEMBATAS TABEL ===== */

/* Kartu utama dan filter */
.main-card {
    background: linear-gradient(180deg, #ffffff 0%, #f5f9ff 100%);
    border: 1.5px solid #bfdbfe;
}
.filter-bar {
    background: #eaf2ff;
    border: 1.5px solid #93c5fd;
    border-radius: 12px;
    padding: 12px 14px;
}
.filter-year label { color: #1e40af; }
.month-chip { background: #fff; border-color: #bfdbfe; color: #1e40af; }
.month-chip:hover { background: #dbeafe; border-color: #60a5fa; }
.month-chip.active { background: linear-gradient(135deg, #2563eb, #1d4ed8); border-color: #1d4ed8; }
.month-chip.empty { color: #94a3b8; background: #f8fafc; }
.month-chip.empty .chip-count { background: #e2e8f0; color: #64748b; }

/* Pembungkus tabel */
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
.history-table thead th:last-child { border-right: none; }
.history-table thead th:nth-child(9) { color: #1d4ed8; }         /* Ongkos mobil */
.history-table thead th:nth-child(10) { color: #dc2626; }         /* Uang jalan */
.history-table thead th:nth-child(12) { color: #16a34a; }         /* Pendapatan */

/* Garis pembatas sel (kolom dan baris) */
.history-table th,
.history-table td {
    border-right: 1px solid #d6e4f7;
    border-bottom: 1px solid #d6e4f7;
}
.history-table th:last-child,
.history-table td:last-child { border-right: none; }
.history-table tbody tr:last-child td { border-bottom: 1px solid #d6e4f7; }

/* Isi tabel: tanpa background merah/hijau, pakai zebra biru muda */
.history-table tbody td { background: transparent !important; }
.history-table tbody tr { background: #ffffff !important; }
.history-table tbody tr:nth-child(even) { background: #f5f9ff !important; }
.history-table tbody tr:hover { background: #e8f1ff !important; }

.history-table tbody td.sticky-col { background: #ffffff !important; }
.history-table tbody tr:nth-child(even) td.sticky-col { background: #f5f9ff !important; }
.history-table tbody tr:hover td.sticky-col { background: #e8f1ff !important; }

/* Warna teks tetap dipertahankan, hanya latarnya yang dihapus */
.history-table tbody td.text-orange { color: #dc2626; font-weight: 800; }
.history-table tbody td.text-green { color: #16a34a; font-weight: 800; }

/* Warna isi kolom lain agar lebih berwarna */
.link-blue { color: #1d4ed8; }
.chip { background: #ccfbf1; color: #0f766e; border: 1px solid #99f6e4; }
.badge-nopol { background: #dbeafe; border-color: #93c5fd; color: #1e3a8a; }
.history-table tbody td.col-sumber { color: #3730a3; font-weight: 700; }
.history-table tbody td.font-bold.num:nth-child(9) { color: #1d4ed8; }
.history-table tbody td.text-gray { color: #64748b; }

/* Baris total */
.history-table tfoot td {
    background: #dbeafe !important;
    border-top: 2px solid #60a5fa;
    color: #1e3a8a;
}
.history-table tfoot td:nth-child(10) { color: #dc2626 !important; }
.history-table tfoot td:nth-child(12) { color: #15803d !important; }

/* Tombol aksi lebih berwarna */
.btn-edit-sm { background: #dbeafe; color: #1d4ed8; }
.btn-edit-sm:hover { background: #bfdbfe; }
.btn-delete-sm { background: #fee2e2; color: #b91c1c; }
.btn-delete-sm:hover { background: #fecaca; }

/* Catatan bawah */
.footer-note { background: #e0edff; border: 1.5px solid #93c5fd; }


/* ===== RATA TENGAH SELURUH KOLOM TABEL + ASAL & TUJUAN TEBAL ===== */
.history-table th,
.history-table td {
    text-align: center !important;
}
.history-table tbody td.action-cell,
.history-table tbody td.sticky-col {
    text-align: center !important;
}
.action-buttons { justify-content: center; }

/* Asal (kolom ke-5) dan Tujuan (kolom ke-7) dibuat tebal */
.history-table tbody td:nth-child(5),
.history-table tbody td:nth-child(7) {
    font-weight: 800;
    color: var(--ink);
}

</style>