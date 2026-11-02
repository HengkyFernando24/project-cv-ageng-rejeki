<template>
    <div class="gaji-kuli-page">
        <!-- Header Section -->
        <div class="page-header">
            <div class="header-left">
                <span class="header-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </span>
                <div>
                    <h2 class="page-title">Manajemen Gaji Kuli</h2>
                    <p class="page-subtitle">Daftar rincian pekerjaan dan perhitungan upah kuli.</p>
                </div>
            </div>
            <button @click="openModal()" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Data
            </button>
        </div>

        <!-- Ringkasan -->
        <p class="stats-caption">Ringkasan untuk <strong>{{ labelPeriode }}</strong></p>
        <section class="stats-grid">
            <div class="stat-card sc-kerja">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </span>
                    <span class="stat-label">Total Pekerjaan</span>
                </div>
                <strong class="stat-value">{{ ringkasan.jumlah }} Pekerjaan</strong>
                <span class="stat-sub">Dalam {{ ringkasan.hari }} Hari Kerja</span>
            </div>

            <div class="stat-card sc-tonase">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>
                    </span>
                    <span class="stat-label">Total Tonase</span>
                </div>
                <strong class="stat-value">{{ formatRupiah(ringkasan.tonase) }} Kg</strong>
                <span class="stat-sub">{{ (ringkasan.tonase / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) }} Ton</span>
            </div>

            <div class="stat-card sc-upah">
                <div class="stat-head">
                    <span class="stat-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                    </span>
                    <span class="stat-label">Total Upah</span>
                </div>
                <strong class="stat-value">Rp {{ formatRupiah(ringkasan.upah) }}</strong>
                <span class="stat-sub">Tonase × Tarif atau Upah Tetap</span>
            </div>
        </section>

        <!-- Filter periode: tahun + bulan -->
        <div class="filter-wrap">
            <div class="filter-bar">
                <div class="filter-year">
                    <label for="filter-tahun">Tahun</label>
                    <div class="select-row">
                        <select id="filter-tahun" v-model.number="filterTahun">
                            <option v-for="t in tahunTersedia" :key="t" :value="t">{{ t }}</option>
                        </select>
                        <button type="button" class="btn-manage" title="Tambah atau hapus pilihan tahun" @click="showKelolaTahun = true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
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
                Menampilkan <strong>{{ dataTampil.length }}</strong> pekerjaan pada <strong>{{ labelTampil }}</strong>,
                diurutkan dari tanggal terlama di atas sampai terbaru di bawah.
            </p>
        </div>

        <!--
            ===== MODAL TAMBAH / EDIT PEKERJAAN KULI (gaya History Mobil) =====
            Dibungkus <Teleport to="body"> supaya overlay selalu menutupi SELURUH layar
            (tidak terjebak di dalam kontainer halaman / tab), dan tidak ikut terpotong.
            Susunan: header tetap di atas, isi form bisa di-scroll sendiri, tombol tetap di bawah.
        -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay overlay-form" @click.self="closeModal">
                <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="judul-form-kuli">
                    <form class="modal-form" @submit.prevent="submitData">
                        <div class="modal-header">
                            <div class="modal-title-wrap">
                                <span class="modal-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </span>
                                <div>
                                    <h3 id="judul-form-kuli">{{ isEditing ? 'Edit Pekerjaan Kuli' : 'Tambah Pekerjaan Kuli' }}</h3>
                                    <p class="modal-sub">Catat rincian pekerjaan dan upah kuli.</p>
                                </div>
                            </div>
                            <button type="button" class="close-btn" @click="closeModal" aria-label="Tutup">&times;</button>
                        </div>

                        <div class="modal-body">
                            <!-- Pekerjaan & tanggal -->
                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">Pekerjaan dan tanggal</h4>
                                        <p class="section-desc">Apa yang dikerjakan dan kapan dilakukan.</p>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group span-2">
                                        <label>Pekerjaan <span class="req">*</span></label>
                                        <input v-model="form.pekerjaan" type="text" required class="form-input">
                                    </div>
                                    <div class="form-group span-2">
                                        <label>Tanggal <span class="req">*</span></label>
                                        <input v-model="form.tanggal" type="date" required class="form-input">
                                    </div>
                                </div>
                            </section>

                            <!-- Tonase & upah -->
                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">Tonase dan upah</h4>
                                        <p class="section-desc">Isi tonase untuk hitungan per Kg, atau kosongkan untuk upah tetap.</p>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label>Tonase <span class="label-opsional">opsional</span></label>
                                        <div class="input-rp">
                                            <input v-model="form.tonase" type="number" step="0.01" min="0" class="form-input" placeholder="Kosongkan jika tidak ada">
                                            <span class="suffix-text">Kg</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ formAdaTonase ? 'Tarif / Kg (Rp)' : 'Upah Tetap (Rp)' }} <span class="req">*</span></label>
                                        <input
                                            :value="formatInputRupiah(form.tarif)"
                                            @input="onInputRupiah($event, 'tarif')"
                                            type="text"
                                            inputmode="numeric"
                                            required
                                            :placeholder="formAdaTonase ? 'Contoh: Rp 50' : 'Contoh: Rp 150.000'"
                                            class="form-input"
                                        >
                                    </div>
                                    <p v-if="!formAdaTonase" class="field-hint hint-warn span-2">
                                        Tonase kosong: nilai di kanan dihitung sebagai upah tetap untuk pekerjaan ini.
                                    </p>
                                </div>

                                <!-- Perkiraan hitungan (hanya tampilan; total asli dihitung server) -->
                                <div class="result-card">
                                    <div>
                                        <span class="result-label">Perkiraan total upah</span>
                                        <span class="result-hint">{{ formAdaTonase ? 'Tonase × tarif per Kg.' : 'Sama dengan upah tetap.' }} Total akhir dihitung server.</span>
                                    </div>
                                    <div class="input-rp input-readonly-wrapper">
                                        <span class="rp-text">Rp</span>
                                        <input type="text" :value="formatRupiah(perkiraanTotal)" readonly tabindex="-1" class="input-readonly" placeholder="0">
                                    </div>
                                </div>
                            </section>

                            <!-- Catatan -->
                            <section class="form-section">
                                <div class="form-group">
                                    <label>Keterangan <span class="label-opsional">opsional</span></label>
                                    <input v-model="form.keterangan" type="text" class="form-input" placeholder="Catatan atau nama kuli">
                                </div>
                            </section>
                        </div>

                        <div class="modal-actions">
                            <span class="actions-note"><span class="req">*</span> wajib diisi</span>
                            <button type="button" @click="closeModal" class="btn-secondary">Batal</button>
                            <button type="submit" class="btn-primary" :disabled="isLoading">
                                {{ isLoading ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Simpan Data') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- Table Container -->
        <div class="table-container">
            <div class="table-title">
                <span class="table-title-text">
                    <svg class="title-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Daftar Pekerjaan Kuli · {{ labelTampil }}
                </span>
                <div class="table-title-right">
                    <div class="row-search">
                        <svg class="search-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        <input type="text" v-model="cari" placeholder="Cari tanggal, pekerjaan, keterangan..." autocomplete="off" />
                        <button v-if="cari" type="button" class="search-clear" @click="cari = ''" aria-label="Hapus pencarian">&times;</button>
                    </div>
                    <span class="title-count">{{ dataTampil.length }} data</span>
                </div>
            </div>

            <div class="table-scroll">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pekerjaan</th>
                            <th>Keterangan</th>
                            <th>Tonase (Kg)</th>
                            <th>Tarif / Kg</th>
                            <th class="th-upah">Total Upah</th>
                            <th class="sticky-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in dataTampil" :key="item.id">
                            <td class="text-gray"><span class="cell-pop">{{ index + 1 }}</span></td>
                            <td><span class="link-blue cell-pop">{{ tanggalTampil(item.tanggal) }}</span></td>
                            <td class="font-bold"><span class="cell-pop">{{ item.pekerjaan }}</span></td>
                            <td class="text-muted cell-desc"><span class="cell-pop">{{ item.keterangan || '-' }}</span></td>
                            <td>
                                <span class="link-blue cell-pop">{{ punyaTonase(item) ? formatRupiah(item.tonase) + ' Kg' : '-' }}</span>
                            </td>
                            <td class="text-muted">
                                <span class="cell-pop">Rp {{ formatRupiah(item.tarif) }}<template v-if="!punyaTonase(item)"> (tetap)</template></span>
                            </td>
                            <td class="font-bold text-primary"><span class="cell-pop">Rp {{ formatRupiah(item.total) }}</span></td>
                            <td class="sticky-col">
                                <div class="action-buttons cell-pop">
                                    <!-- Edit -->
                                    <button @click="openModal(item)" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                    </button>
                                    <!-- Hapus -->
                                    <button @click="deleteData(item.id)" class="btn-icon btn-danger" title="Hapus" aria-label="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!isLoadingData && dataTampil.length === 0">
                            <td colspan="8" class="empty-cell">
                                <template v-if="cari.trim()">Tidak ada pekerjaan yang cocok dengan "{{ cari }}" pada {{ labelTampil }}.</template>
                                <template v-else-if="dataKuli.length === 0">Belum ada data pekerjaan kuli. Klik "Tambah Data" untuk mencatat pekerjaan pertama.</template>
                                <template v-else>Belum ada pekerjaan pada {{ labelTampil }}. Pilih bulan lain di atas, atau klik "Tambah Data".</template>
                            </td>
                        </tr>
                        <tr v-if="isLoadingData && dataTampil.length === 0">
                            <td colspan="8" class="empty-cell">Memuat data...</td>
                        </tr>
                    </tbody>
                    <tfoot v-if="dataTampil.length">
                        <tr>
                            <td colspan="4" class="tfoot-label">Total {{ cari.trim() ? 'hasil pencarian' : labelPeriode }}</td>
                            <td>{{ formatRupiah(totalTampil.tonase) }} Kg</td>
                            <td></td>
                            <td class="text-primary">Rp {{ formatRupiah(totalTampil.upah) }}</td>
                            <td class="sticky-col"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!--
            ===== MODAL KELOLA TAHUN (gaya sama dengan pop up Tambah Pekerjaan Kuli) =====
            Dibungkus <Teleport to="body"> agar overlay menutupi seluruh layar dan tidak terpotong.
        -->
        <Teleport to="body">
            <div v-if="showKelolaTahun" class="modal-overlay overlay-form overlay-top" @click.self="showKelolaTahun = false">
                <div class="modal-content small-modal" role="dialog" aria-modal="true" aria-labelledby="judul-kelola-tahun">
                    <div class="modal-header">
                        <div class="modal-title-wrap">
                            <span class="modal-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                            </span>
                            <div>
                                <h3 id="judul-kelola-tahun">Kelola Pilihan Tahun</h3>
                                <p class="modal-sub">Tambahkan tahun baru agar bisa dipilih di filter laporan.</p>
                            </div>
                        </div>
                        <button type="button" class="close-btn" @click="showKelolaTahun = false" aria-label="Tutup">&times;</button>
                    </div>

                    <div class="modal-body">
                        <!-- Tambah tahun -->
                        <section class="form-section">
                            <div class="section-head">
                                <span class="section-ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                                <div>
                                    <h4 class="section-title">Tambah tahun</h4>
                                    <p class="section-desc">Ketik tahun 4 angka, atau pakai saran tahun berikutnya.</p>
                                </div>
                            </div>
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
                        </section>

                        <!-- Daftar tahun -->
                        <section class="form-section">
                            <div class="section-head">
                                <span class="section-ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                                </span>
                                <div>
                                    <h4 class="section-title">Pilihan tahun</h4>
                                    <p class="section-desc">Tahun yang tersedia di filter laporan.</p>
                                </div>
                            </div>
                            <ul class="kelola-list">
                                <li v-for="t in daftarTahunKelola" :key="t.nama" class="kelola-item" :class="{ 'item-removing': tahunMenghapus === t.nama }">
                                    <span class="kelola-name">
                                        {{ t.nama }}
                                        <span v-if="Number(t.nama) === filterTahun" class="chip-aktif">Sedang dipilih</span>
                                    </span>
                                    <div class="kelola-actions">
                                        <span v-if="t.alasan" class="tahun-alasan">{{ t.alasan }}</span>
                                        <button v-else type="button" class="btn-delete-sm" @click="hapusTahun(t)">Hapus</button>
                                    </div>
                                </li>
                            </ul>
                            <p class="tahun-note">Tahun berjalan dan tahun yang sudah punya data pekerjaan tidak bisa dihapus, supaya data laporan tetap aman.</p>
                        </section>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn-primary" @click="showKelolaTahun = false">Selesai</button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== MODAL KONFIRMASI HAPUS DATA ===== -->
        <Teleport to="body">
            <div v-if="showConfirmData" class="modal-overlay overlay-confirm" @click.self="batalHapusData">
                <div class="confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="judul-hapus-data">
                    <div class="header-confirm">
                        <div class="icon-confirm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h3 id="judul-hapus-data" class="title-confirm">Konfirmasi Hapus</h3>
                            <p class="sub-confirm">Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                    <div class="body-confirm">
                        <p class="text-confirm">Yakin ingin menghapus data pekerjaan kuli ini dari sistem secara permanen?</p>
                    </div>
                    <div class="actions-confirm">
                        <button type="button" class="btn-batal" @click="batalHapusData" :disabled="isDeletingData">Batal</button>
                        <button type="button" class="btn-hapus-konfirm" @click="prosesHapusData" :disabled="isDeletingData">
                            {{ isDeletingData ? 'Menghapus...' : 'Ya, Hapus Data' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== MODAL KONFIRMASI HAPUS TAHUN ===== -->
        <Teleport to="body">
            <div v-if="showConfirmTahun" class="modal-overlay overlay-confirm" @click.self="batalHapusTahun">
                <div class="confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="judul-hapus-tahun">
                    <div class="header-confirm">
                        <div class="icon-confirm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h3 id="judul-hapus-tahun" class="title-confirm">Hapus Pilihan Tahun</h3>
                            <p class="sub-confirm">Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                    <div class="body-confirm">
                        <span class="tahun-chip">{{ tahunToDelete ? tahunToDelete.nama : '' }}</span>
                        <p class="text-confirm">Yakin ingin menghapus tahun ini dari pilihan filter?<br>Data pekerjaan tidak ikut terhapus.</p>
                    </div>
                    <div class="actions-confirm">
                        <button type="button" class="btn-batal" @click="batalHapusTahun">Batal</button>
                        <button type="button" class="btn-hapus-konfirm" ref="tombolHapusTahun" @click="prosesHapusTahun">Ya, Hapus Tahun</button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== NOTIFIKASI TOAST ===== -->
        <Teleport to="body">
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
                    <button type="button" class="toast-close" @click="toast.show = false" aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
            </transition>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import axios from 'axios';

// ===== State =====
const dataKuli = ref([]);
const showModal = ref(false);
const isLoading = ref(false);
const isLoadingData = ref(false);
const isEditing = ref(false);
const editId = ref(null);
const cari = ref('');
const showConfirmData = ref(false);
const dataToDelete = ref(null);
const isDeletingData = ref(false);

const emptyForm = () => ({
    tanggal: '',
    pekerjaan: '',
    tonase: '',
    tarif: '',
    keterangan: ''
});

const form = ref(emptyForm());

// ===== Notifikasi toast =====
const toast = ref({ show: false, message: '', type: 'success' });
let toastTimeout = null;
const tampilkanNotifikasi = (pesan, tipe = 'success') => {
    toast.value = { show: true, message: pesan, type: tipe };
    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => { toast.value.show = false; }, 3500);
};

// Ambil pesan error pertama dari Laravel (422) atau pesan umum
const pesanError = (error, bawaan) => {
    const errs = error.response?.data?.errors;
    if (errs) return Object.values(errs)[0][0];
    return error.response?.data?.message || bawaan;
};

// ===== Helper format =====
// Ambil 10 karakter pertama (YYYY-MM-DD), aman jika API mengirim format ISO
const formatTanggal = (tgl) => (tgl ? String(tgl).substring(0, 10) : '');

// Tampilan tanggal di tabel: DD/MM/YYYY
const tanggalTampil = (tgl) => formatTanggal(tgl).split('-').reverse().join('/');

const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

// Input uang: ketik angka saja, otomatis tampil "Rp 50.000" (tanpa desimal)
const formatInputRupiah = (nilai) => {
    if (nilai === '' || nilai === null || nilai === undefined) return '';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(nilai));
};

const onInputRupiah = (event, field) => {
    const digits = event.target.value.replace(/\D/g, '');
    form.value[field] = digits === '' ? '' : Number(digits);
    event.target.value = formatInputRupiah(form.value[field]);
};

// Tonase dianggap ada jika bukan null / string kosong
const adaNilai = (v) => v !== null && v !== undefined && v !== '';
const punyaTonase = (item) => adaNilai(item.tonase);

// ===== Form: tonase opsional =====
const formAdaTonase = computed(() => adaNilai(form.value.tonase));

// Tonase terisi: tonase x tarif. Tonase kosong: tarif = upah tetap.
const perkiraanTotal = computed(() => {
    const tarif = Number(form.value.tarif) || 0;
    return formAdaTonase.value ? (Number(form.value.tonase) || 0) * tarif : tarif;
});

// ===== Filter periode (tahun + bulan) =====
const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1); // 0 = semua bulan
let periodeSudahDiatur = false;

const periodeDari = (tgl) => {
    const s = formatTanggal(tgl);
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};

// ===== Ambil data dari API =====
// Respons: { 'YYYY-MM-DD': { daftar_pekerjaan: [...], total_harian } }
const fetchData = async () => {
    isLoadingData.value = true;
    try {
        const response = await axios.get('/api/gaji-kuli');
        const grouped = response.data.data;
        const flat = Object.values(grouped).flatMap((hari) => hari.daftar_pekerjaan);

        dataKuli.value = flat;

        // Pertama kali dibuka: langsung tampilkan bulan dari data terbaru
        if (!periodeSudahDiatur) {
            periodeSudahDiatur = true;
            const tgls = flat.map(i => formatTanggal(i.tanggal)).filter(Boolean).sort();
            if (tgls.length) {
                const p = periodeDari(tgls[tgls.length - 1]);
                if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
            }
        }
    } catch (error) {
        console.error('Gagal mengambil data:', error);
        tampilkanNotifikasi('Gagal memuat data kuli.', 'error');
    } finally {
        isLoadingData.value = false;
    }
};

// Simpan: POST jika tambah, PUT jika edit
const submitData = async () => {
    isLoading.value = true;
    try {
        // Tonase kosong dikirim sebagai null; total dihitung server
        const payload = {
            tanggal: form.value.tanggal,
            pekerjaan: form.value.pekerjaan.trim(),
            tonase: formAdaTonase.value ? form.value.tonase : null,
            tarif: form.value.tarif,
            keterangan: form.value.keterangan?.trim() || null
        };

        if (isEditing.value) {
            await axios.put(`/api/gaji-kuli/${editId.value}`, payload);
        } else {
            await axios.post('/api/gaji-kuli', payload);
        }

        const p = periodeDari(form.value.tanggal);
        const pesan = isEditing.value ? 'Data berhasil diperbarui.' : 'Data berhasil disimpan.';
        closeModal();
        // Pindah ke bulan data yang baru disimpan supaya langsung terlihat
        if (p.y) { filterTahun.value = p.y; filterBulan.value = p.m; }
        await fetchData();
        tampilkanNotifikasi(pesan, 'success');
    } catch (error) {
        console.error('Gagal menyimpan data:', error);
        tampilkanNotifikasi(pesanError(error, 'Gagal menyimpan data.'), 'error');
    } finally {
        isLoading.value = false;
    }
};

// Membuka konfirmasi hapus data
const deleteData = (id) => {
    dataToDelete.value = id;
    showConfirmData.value = true;
};

// Membatalkan penghapusan data
const batalHapusData = () => {
    if (isDeletingData.value) return;
    showConfirmData.value = false;
    dataToDelete.value = null;
};

// Menghapus data setelah pengguna menekan tombol konfirmasi
const prosesHapusData = async () => {
    if (!dataToDelete.value || isDeletingData.value) return;

    const id = dataToDelete.value;
    isDeletingData.value = true;

    try {
        await axios.delete(`/api/gaji-kuli/${id}`);
        showConfirmData.value = false;
        dataToDelete.value = null;
        await fetchData();
        tampilkanNotifikasi('Data berhasil dihapus.', 'success');
    } catch (error) {
        console.error('Gagal menghapus data:', error);
        tampilkanNotifikasi(pesanError(error, 'Gagal menghapus data.'), 'error');
    } finally {
        isDeletingData.value = false;
    }
};

// Modal: openModal() = tambah, openModal(item) = edit
const openModal = (item = null) => {
    if (item) {
        isEditing.value = true;
        editId.value = item.id;
        form.value = {
            tanggal: formatTanggal(item.tanggal),
            pekerjaan: item.pekerjaan,
            tonase: punyaTonase(item) ? item.tonase : '',
            tarif: Number(item.tarif),
            keterangan: item.keterangan ?? ''
        };
    } else {
        isEditing.value = false;
        editId.value = null;
        form.value = emptyForm();
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    isEditing.value = false;
    editId.value = null;
    form.value = emptyForm();
};

// ===== Urutan & pencarian =====
const urutkan = (list) => [...list].sort((a, b) => {
    const ta = formatTanggal(a.tanggal);
    const tb = formatTanggal(b.tanggal);
    if (ta !== tb) return ta < tb ? -1 : 1;
    return (Number(a.id) || 0) - (Number(b.id) || 0);
});

const cocokCari = (item, q) => [
    item.pekerjaan, tanggalTampil(item.tanggal), formatTanggal(item.tanggal), item.keterangan,
    item.tonase, item.tarif, item.total,
    punyaTonase(item) ? formatRupiah(item.tonase) : '',
    formatRupiah(item.tarif), formatRupiah(item.total)
].some(v => (v ?? '').toString().toLowerCase().includes(q));

const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    dataKuli.value.forEach(i => {
        const p = periodeDari(i.tanggal);
        if (p.y === filterTahun.value && p.m >= 1 && p.m <= 12) { arr[p.m]++; arr[0]++; }
    });
    return arr;
});

const labelPeriode = computed(() =>
    filterBulan.value === 0
        ? `Semua bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`
);

const dataPeriode = computed(() => urutkan(
    dataKuli.value.filter(i => {
        const p = periodeDari(i.tanggal);
        return p.y === filterTahun.value && (filterBulan.value === 0 || p.m === filterBulan.value);
    })
));

// Tanpa pencarian: data periode terpilih. Dengan pencarian: cari di semua periode.
const dataTampil = computed(() => {
    const q = cari.value.trim().toLowerCase();
    if (!q) return dataPeriode.value;
    return urutkan(dataKuli.value.filter(i => cocokCari(i, q)));
});

const labelTampil = computed(() => cari.value.trim() ? 'semua periode (hasil pencarian)' : labelPeriode.value);

// ===== Total =====
const jumlahkan = (list, kolom) => list.reduce((a, i) => a + (Number(i[kolom]) || 0), 0);

// Kartu ringkasan (mengikuti periode terpilih)
const ringkasan = computed(() => {
    const list = dataPeriode.value;
    return {
        jumlah: list.length,
        hari: new Set(list.map(i => formatTanggal(i.tanggal))).size,
        tonase: jumlahkan(list, 'tonase'),
        upah: jumlahkan(list, 'total')
    };
});

// Baris total di tabel (mengikuti hasil pencarian)
const totalTampil = computed(() => ({
    tonase: jumlahkan(dataTampil.value, 'tonase'),
    upah: jumlahkan(dataTampil.value, 'total')
}));

// ===== Kelola tahun (tambah / hapus pilihan tahun) =====
const jeda = (ms) => new Promise(r => setTimeout(r, ms));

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
    const set = new Set([filterTahun.value, TAHUN_INI]);
    listTahun.value.forEach(t => { const y = parseInt(t.nama, 10); if (y) set.add(y); });
    dataKuli.value.forEach(i => { const p = periodeDari(i.tanggal); if (p.y) set.add(p.y); });
    return [...set].sort((a, b) => b - a);
});

const jumlahTahun = (y) => dataKuli.value.filter(i => periodeDari(i.tanggal).y === y).length;

const daftarTahunKelola = computed(() => tahunTersedia.value.map(y => {
    const tersimpan = listTahun.value.find(t => parseInt(t.nama, 10) === y);
    const jumlah = jumlahTahun(y);
    let alasan = '';
    if (y === TAHUN_INI) alasan = 'Tahun berjalan';
    else if (jumlah > 0) alasan = `${jumlah} pekerjaan`;
    else if (!tersimpan) alasan = 'Otomatis';
    return { nama: String(y), id: tersimpan ? tersimpan.id : null, alasan };
}));

const tahunSaran = computed(() => Math.max(...tahunTersedia.value) + 1);
const tahunSaranSudahAda = computed(() => listTahun.value.some(t => parseInt(t.nama, 10) === tahunSaran.value));

const tambahTahun = async (nilai) => {
    const teks = String(nilai ?? tahunBaru.value).trim();
    const y = parseInt(teks, 10);
    if (!/^\d{4}$/.test(teks) || y < 2000 || y > 2100) {
        tampilkanNotifikasi('Masukkan tahun 4 angka, misalnya 2027.', 'error'); return;
    }
    if (listTahun.value.some(t => parseInt(t.nama, 10) === y)) {
        tampilkanNotifikasi(`Tahun ${y} sudah ada di daftar.`, 'error'); return;
    }
    try {
        await axios.post('/api/tahun', { nama: String(y) });
        tahunBaru.value = '';
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${y} berhasil ditambahkan!`, 'success');
    } catch (e) { tampilkanNotifikasi('Gagal menambah tahun. Pastikan API tersedia.', 'error'); }
};

const showConfirmTahun = ref(false);
const tahunToDelete = ref(null);
const tahunMenghapus = ref(null);
const tombolHapusTahun = ref(null);

const hapusTahun = async (t) => {
    if (!t.id || tahunMenghapus.value) return;
    tahunToDelete.value = t;
    showConfirmTahun.value = true;
    await nextTick();
    tombolHapusTahun.value?.focus();
};

const batalHapusTahun = () => {
    showConfirmTahun.value = false;
    tahunToDelete.value = null;
};

const prosesHapusTahun = async () => {
    const t = tahunToDelete.value;
    if (!t) return;
    showConfirmTahun.value = false;
    tahunToDelete.value = null;
    tahunMenghapus.value = t.nama;

    try {
        await Promise.all([axios.delete(`/api/tahun/${t.id}`), jeda(500)]);
        if (filterTahun.value === Number(t.nama)) filterTahun.value = TAHUN_INI;
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${t.nama} berhasil dihapus.`, 'success');
    } catch (e) {
        tampilkanNotifikasi('Gagal menghapus tahun.', 'error');
    } finally {
        tahunMenghapus.value = null;
    }
};

// ===== Keyboard & lifecycle =====
const pintasanKeyboard = (e) => {
    if (e.key !== 'Escape') return;
    if (showConfirmData.value) batalHapusData();
    else if (showConfirmTahun.value) batalHapusTahun();
    else if (showKelolaTahun.value) showKelolaTahun.value = false;
    else if (showModal.value) closeModal();
};

onMounted(() => {
    fetchData();
    fetchTahun();
    window.addEventListener('keydown', pintasanKeyboard);
});

onUnmounted(() => {
    window.removeEventListener('keydown', pintasanKeyboard);
    if (toastTimeout) clearTimeout(toastTimeout);
});
</script>

<style scoped>
/*
    Variabel & font dipasang juga di .overlay-form dan .overlay-confirm, karena semua pop up
    (Tambah/Edit, Kelola Tahun, Konfirmasi Hapus Data & Tahun) dan toast dipindah ke <body>
    lewat Teleport (di luar .gaji-kuli-page) sehingga tidak mewarisi variabel dari halaman.
*/
.gaji-kuli-page,
.overlay-form,
.overlay-confirm {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --brand-deep: #1e3a8a;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --bg-surface: #ffffff;
    --border-color: #e2e8f0;
    --line-blue: #d6e4f7;

    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

.gaji-kuli-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* ===== Header ===== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-ico {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin: 0 0 2px 0;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

/* ===== Tombol ===== */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.7);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.8);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn-secondary {
    background-color: #f1f5f9;
    color: #475569;
    padding: 10px 18px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.btn-secondary:hover {
    background-color: #e2e8f0;
}

/* ===== Kartu ringkasan ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.stat-card {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    padding: 18px 20px;
    border-radius: 16px;
    color: #fff;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.sc-kerja  { background: linear-gradient(135deg, #6d28d9, #a78bfa); box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.3), 0 4px 6px -4px rgba(168, 85, 247, 0.3); }
.sc-tonase { background: linear-gradient(135deg, #0369a1, #38bdf8); box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3), 0 4px 6px -4px rgba(14, 165, 233, 0.3); }
.sc-upah   { background: linear-gradient(135deg, #1e3a8a, #3b82f6); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3), 0 4px 6px -4px rgba(59, 130, 246, 0.3); }


.stat-head {
    display: flex;
    align-items: center;
    gap: 10px;
}

.stat-ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
}

.stat-ico svg {
    width: 20px;
    height: 20px;
}

.stat-label {
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.stat-sub {
    font-size: 0.76rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.88);
}

/* =====================================================================
   ===== MODAL TAMBAH / EDIT PEKERJAAN KULI (gaya History Mobil) =====
   Header gradasi tetap di atas, isi form scroll sendiri, tombol tetap di bawah.
   ===================================================================== */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    box-sizing: border-box;
    z-index: 50;
    backdrop-filter: blur(4px);
}

/* Overlay khusus form: menutupi seluruh layar, di atas sidebar & tab */
.overlay-form {
    z-index: 9000;
    backdrop-filter: blur(3px);
    background:
        radial-gradient(700px 400px at 20% 10%, rgba(79, 70, 229, 0.25), transparent 60%),
        rgba(15, 23, 42, 0.55);
}

.modal-content {
    width: 620px;
    max-width: 95vw;
    max-height: 92vh;
    max-height: 92dvh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    border: 1px solid #c7d2fe;
    border-radius: 18px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    animation: modal-pop 0.18s ease-out;
}

/* Pop up Kelola Tahun: lebih ramping dari form Tambah/Edit */
.small-modal {
    width: 480px;
}

/* <form> membungkus header + isi + tombol; dibuat kolom agar hanya isi yang scroll */
.modal-form {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
}

.modal-header {
    flex-shrink: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 20px 26px;
    background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 50%, #7c3aed 100%);
}

.modal-title-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
}

.modal-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    color: #4f46e5;
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.5);
}

.modal-icon svg {
    width: 22px;
    height: 22px;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #ffffff;
}

.modal-sub {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.82);
}

.close-btn {
    background: none;
    border: none;
    border-radius: 8px;
    padding: 2px 10px;
    font-size: 1.6rem;
    line-height: 1;
    color: rgba(255, 255, 255, 0.9);
    cursor: pointer;
}

.close-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.close-btn:focus-visible {
    outline: 2px solid #ffffff;
    outline-offset: 2px;
}

.modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 22px 26px 20px;
    background: linear-gradient(180deg, #f5f8ff 0%, #ffffff 100%);
}

.form-section {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 16px 18px 18px;
    border: 1px solid #c7d9f7;
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
    box-shadow: 0 8px 20px -16px rgba(37, 99, 235, 0.5);
}

.section-head {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #ffffff;
    box-shadow: 0 5px 12px -4px rgba(79, 70, 229, 0.6);
}

.section-ico svg {
    width: 18px;
    height: 18px;
}

.section-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #1e3a8a;
}

.section-desc {
    margin: 1px 0 0;
    font-size: 0.8rem;
    color: var(--text-muted);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px 16px;
}

.span-2 {
    grid-column: span 2;
}

.form-group {
    margin-bottom: 16px;
}

.form-section .form-group {
    margin-bottom: 0;
    min-width: 0;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #1e3a8a;
}

.req {
    color: #be123c;
    font-weight: 700;
}

.label-opsional {
    font-weight: 500;
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-left: 4px;
}

.form-input {
    width: 100%;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.9rem;
    font-family: inherit;
    color: var(--text-dark);
    background: #fff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-input:hover {
    border-color: #93c5fd;
}

.form-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.field-hint {
    margin: 0;
    font-size: 0.78rem;
    line-height: 1.4;
    color: var(--text-muted);
}

.hint-warn {
    color: #b45309;
}

/* Input dengan awalan Rp / akhiran Kg */
.input-rp {
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.input-rp:hover {
    border-color: #93c5fd;
}

.input-rp:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.rp-text,
.suffix-text {
    flex-shrink: 0;
    padding: 10px 14px;
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e3a8a;
    background: linear-gradient(180deg, #f1f6ff 0%, #e2ebff 100%);
}

.rp-text { border-right: 1px solid #e2e8f0; }
.suffix-text { border-left: 1px solid #e2e8f0; }

.input-rp input {
    flex: 1;
    min-width: 0;
    width: 100%;
    border: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 10px 14px !important;
    outline: none;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--text-dark);
    font-variant-numeric: tabular-nums;
}

.input-rp input::placeholder {
    font-weight: 500;
    color: #94a3b8;
}

/* Kartu hasil perkiraan total upah */
.result-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding: 14px 16px;
    background: linear-gradient(135deg, #e8f7ee 0%, #dff3ff 100%);
    border: 1px solid #86efac;
    border-radius: 12px;
}

.result-label {
    display: block;
    font-size: 0.92rem;
    font-weight: 800;
    color: #14532d;
}

.result-hint {
    display: block;
    margin-top: 2px;
    font-size: 0.78rem;
    color: var(--text-muted);
}

.input-readonly-wrapper {
    min-width: 220px;
    background: #fff;
    border-color: #e2e8f0;
}

.input-readonly-wrapper:hover {
    border-color: #e2e8f0;
}

.input-readonly {
    background: transparent !important;
    color: #15803d !important;
    font-size: 1.1rem !important;
}

/* Tombol tetap terlihat di bawah modal */
.modal-actions {
    flex-shrink: 0;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 16px 26px;
    border-top: 1px solid #c7d9f7;
    background: linear-gradient(180deg, #ffffff 0%, #f1f6ff 100%);
}

.actions-note {
    margin-right: auto;
    font-size: 0.78rem;
    color: var(--text-muted);
}

/* ===== Pembungkus tabel (gaya History Mobil) ===== */
.table-container {
    background: var(--bg-surface);
    border-radius: 10px;
    border: 1.5px solid #6366f1;
    box-shadow: 0 14px 34px -20px rgba(79, 70, 229, 0.55);
    overflow: hidden;
}

/* Judul tabel: gradasi biru-ungu, ikon kotak putih, pencarian + jumlah data */
.table-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    height: 67px;
    box-sizing: border-box;
    padding: 0 20px;
    font-size: 0.95rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 45%, #4f46e5 75%, #7c3aed 100%);
}

.table-title-text {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.title-ico {
    width: 30px;
    height: 30px;
    padding: 6px;
    border-radius: 9px;
    background: #ffffff;
    color: #1d4ed8;
    box-sizing: border-box;
    flex-shrink: 0;
}

.table-title-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.row-search {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 240px;
    max-width: 100%;
    height: 36px;
    box-sizing: border-box;
    padding: 0 10px;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 10px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.row-search:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
}

.search-ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: var(--primary);
}

.row-search input {
    flex: 1;
    min-width: 0;
    height: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 500;
    color: var(--text-dark);
}

.row-search input::placeholder {
    color: #94a3b8;
}

.search-clear {
    width: 22px;
    height: 22px;
    border: none;
    border-radius: 50%;
    background: #f1f5f9;
    color: #334155;
    cursor: pointer;
    font-size: 1rem;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-clear:hover {
    background: #e2e8f0;
}

.title-count {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.45);
}

/* ===== Tabel ===== */
.table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table-scroll::-webkit-scrollbar { height: 8px; }
.table-scroll::-webkit-scrollbar-track { background: #e8f0ff; }
.table-scroll::-webkit-scrollbar-thumb { background: linear-gradient(90deg, #60a5fa, #818cf8); border-radius: 8px; }
.table-scroll::-webkit-scrollbar-thumb:hover { background: linear-gradient(90deg, #3b82f6, #6366f1); }

/* "separate" supaya kolom sticky (Aksi) stabil dan garis sel tetap tampil */
.modern-table {
    width: 100%;
    min-width: 900px; /* hanya jadi batas bawah; di laptop tabel pas tanpa geser */
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
}

/* Semua kolom rata tengah + garis pembatas kolom dan baris */
.modern-table th,
.modern-table td {
    text-align: center;
    border-right: 1px solid #d6e4f7;
    border-bottom: 1px solid #d6e4f7;
}

.modern-table th:last-child,
.modern-table td:last-child {
    border-right: none;
}

.modern-table thead th {
    height: 46px;
    box-sizing: border-box;
    padding: 10px 8px;
    white-space: normal;
    line-height: 1.25;
    font-size: 0.74rem;
    font-weight: 700;
    vertical-align: middle;
    color: #1e3a8a;
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
    border-bottom: 2px solid #6366f1;
    border-right: 1px solid #bfdbfe;
}

.modern-table thead th:last-child { border-right: none; }
.modern-table thead th.th-upah { color: #1d4ed8; }


/* Baris tabel tanpa efek timbul/transisi transform pada wadah baris */
.modern-table tbody tr {
    height: 60px;
    position: relative;
}

.modern-table td {
    padding: 10px 8px;
    font-size: 0.82rem;
    vertical-align: middle;
    color: var(--text-dark);
    background-color: #ffffff;
}

/* Zebra biru muda */
.modern-table tbody tr:nth-child(even) td {
    background-color: #f5f9ff;
}

.modern-table tbody tr:hover td {
    background-color: #e8f1ff;
}

/* ===== EFEK TIMBUL KHUSUS PADA DATA (ISI SEL) ===== */
.cell-pop {
    display: inline-block;
    transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.28s ease;
    will-change: transform;
}

/* Saat baris di-hover, konten di dalam sel akan terangkat (timbul) */
.modern-table tbody tr:hover .cell-pop {
    transform: translateY(-5px) scale(1.05);
    filter: drop-shadow(0 6px 8px rgba(79, 70, 229, 0.45));
}

/* Khusus untuk div action buttons agar tetap flex */
.action-buttons.cell-pop {
    display: flex;
}

/* Keterangan pekerjaan yang panjang turun ke baris berikutnya */
.modern-table td.cell-desc {
    white-space: normal;
    min-width: 150px;
    max-width: 220px;
    line-height: 1.35;
}

/* Baris total */
.modern-table tfoot tr { height: 52px; }

.modern-table tfoot td {
    height: 52px;
    box-sizing: border-box;
    padding: 10px 8px;
    font-size: 0.82rem;
    font-weight: 800;
    vertical-align: middle;
    background: #d9e6ff;
    border-top: 2px solid #6366f1;
    border-bottom: none;
    color: #1e3a8a;
}

.tfoot-label {
    text-align: right !important;
}

/* ===== Kolom Aksi: menempel di kanan, tidak ikut bergeser ===== */
.modern-table .sticky-col {
    position: sticky;
    right: 0;
    z-index: 2;
    box-shadow: -8px 0 8px -8px rgba(15, 23, 42, 0.18);
}

.modern-table thead th.sticky-col {
    z-index: 3;
    background: #dbe8ff;
}

.modern-table tbody td.sticky-col { background-color: #ffffff; }
.modern-table tbody tr:nth-child(even) td.sticky-col { background-color: #f5f9ff; }
.modern-table tbody tr:hover td.sticky-col { background-color: #e8f1ff; }
.modern-table tfoot td.sticky-col { background: #d9e6ff; }

/* Baris total: rata/datar, tanpa efek timbul, bayangan, atau animasi */
.modern-table tfoot tr,
.modern-table tfoot tr:hover,
.modern-table tfoot td,
.modern-table tfoot tr:hover td,
.modern-table tfoot td.sticky-col {
    transform: none !important;
    box-shadow: none !important;
    transition: none !important;
    background: #d9e6ff !important;
}

/* ===== Isi kolom ===== */
.font-bold { font-weight: 700; color: var(--text-dark); }
.text-gray { color: #64748b; font-weight: 600; }
.text-muted { color: var(--text-muted); }
.link-blue { color: #1d4ed8; font-weight: 600; }
.text-primary { color: #1d4ed8 !important; }


.empty-cell {
    padding: 36px 20px !important;
    color: var(--text-muted);
    font-weight: 500;
    background: #ffffff !important;
}

/* ===== Tombol aksi (sama seperti History Mobil) ===== */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 5px;
}

.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 6px 9px;
    border: none;
    border-radius: 8px;
    color: #ffffff;
    cursor: pointer;
    font-family: inherit;
    transition: background-color 0.15s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-icon:focus-visible {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}

.btn-icon.btn-edit { background: #3b82f6; }
.btn-icon.btn-edit:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
}

.btn-icon.btn-danger { background: #ef4444; }
.btn-icon.btn-danger:hover {
    background: #dc2626;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
}

.btn-icon:active { transform: translateY(0); }

@media (max-width: 700px) {
    .table-title { height: auto; padding: 12px 16px; flex-wrap: wrap; }
    .table-title-right { width: 100%; }
    .row-search { flex: 1; width: auto; }
}

@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .span-2 { grid-column: auto; }
    .modal-header,
    .modal-body,
    .modal-actions { padding-left: 16px; padding-right: 16px; }
    .form-section { padding: 14px; }
    .input-readonly-wrapper { min-width: 0; width: 100%; }
    .actions-note { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .stat-card, .btn-primary, .btn-icon { transition: none; }
    .stat-card:hover, .btn-icon:hover, .btn-primary:hover:not(:disabled) { transform: none; }
    .cell-pop, .modern-table tbody tr:hover .cell-pop { transition: none; transform: none; filter: none; }
}

/* ===== Ringkasan periode ===== */
.stats-caption { margin: 0 0 -10px; font-size: 0.85rem; color: var(--text-muted); }
.stats-caption strong { color: var(--brand-deep); }

/* ===== Filter periode: tahun + bulan (gaya History Mobil) ===== */
.filter-wrap { display: flex; flex-direction: column; gap: 10px; }

.filter-bar {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
    padding: 12px 14px;
    border: 1.5px solid #a5b4fc;
    border-radius: 12px;
    background: linear-gradient(135deg, #e6f0ff 0%, #eae8ff 100%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
}

.filter-year label {
    display: block;
    height: 16px;
    margin: 0 0 6px;
    font-size: 0.78rem;
    line-height: 16px;
    font-weight: 600;
    color: #3730a3;
}

.select-row { display: flex; gap: 8px; align-items: stretch; }

.filter-year select {
    min-width: 110px;
    height: 40px;
    box-sizing: border-box;
    padding: 0 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--text-dark);
    cursor: pointer;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.filter-year select:hover { border-color: #93c5fd; }
.filter-year select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.btn-manage {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 40px;
    box-sizing: border-box;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid #c4b5fd;
    background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
    color: #6d28d9;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background 0.15s ease, transform 0.2s ease, box-shadow 0.2s ease;
}
.btn-manage svg { color: #7c3aed; }
.btn-manage:hover {
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -8px rgba(124, 58, 237, 0.55);
}
.btn-manage:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

.month-chips { display: flex; flex-wrap: wrap; gap: 6px; flex: 1; min-width: 0; }

.month-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    box-sizing: border-box;
    padding: 0 11px;
    border-radius: 9px;
    border: 1px solid #bfdbfe;
    background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%);
    color: #1e40af;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    line-height: 1;
    cursor: pointer;
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, background 0.2s ease, border-color 0.2s ease;
}
.month-chip:hover {
    background: linear-gradient(180deg, #eaf2ff 0%, #dbeafe 100%);
    border-color: #60a5fa;
    transform: translateY(-3px);
    box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.6);
}
.month-chip.empty { color: #94a3b8; background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); }
.month-chip.active {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 60%, #7c3aed 100%);
    border-color: #4f46e5;
    color: #fff;
    box-shadow: 0 6px 14px -6px rgba(79, 70, 229, 0.7);
}
.month-chip:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

.chip-count {
    min-width: 18px;
    padding: 0 6px;
    border-radius: 999px;
    background: linear-gradient(135deg, #dbeafe, #e0e7ff);
    color: #1d4ed8;
    font-size: 0.7rem;
    font-weight: 700;
    line-height: 18px;
    text-align: center;
}
.month-chip.active .chip-count { background: rgba(255, 255, 255, 0.28); color: #fff; }

.filter-info { margin: 0; font-size: 0.82rem; line-height: 1.5; color: var(--text-muted); }
.filter-info strong { margin: 0 0.25em; color: var(--text-dark); }

/* ===== Modal kelola tahun ===== */
.overlay-top { z-index: 9050; }
.overlay-confirm { z-index: 9100; animation: overlay-fade 0.2s ease-out; }
@keyframes overlay-fade { from { opacity: 0; } to { opacity: 1; } }

@keyframes modal-pop { from { opacity: 0; transform: translateY(8px) scale(0.99); } to { opacity: 1; transform: none; } }

.kelola-add { display: flex; gap: 8px; }
.kelola-add input {
    flex: 1;
    min-width: 0;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.9rem;
    color: var(--text-dark);
    outline: none;
}
.kelola-add input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.kelola-list {
    list-style: none;
    margin: 0;
    padding: 0;
    max-height: 280px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #c7d9f7;
    border-radius: 12px;
}
.kelola-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-bottom: 1px solid #f1f5f9;
    overflow: hidden;
    transition: background 0.2s ease;
}
.kelola-item:last-child { border-bottom: none; }
.kelola-item:hover { background: linear-gradient(90deg, #f1f6ff 0%, #f0ecff 100%); }
.kelola-name { font-size: 0.9rem; font-weight: 600; color: var(--text-dark); }
.kelola-actions { display: flex; gap: 6px; flex-shrink: 0; }
.tahun-alasan { font-size: 0.78rem; font-weight: 600; color: var(--text-muted); white-space: nowrap; }
.tahun-note { margin: 0; font-size: 0.78rem; line-height: 1.5; color: var(--text-muted); }
.chip-aktif {
    display: inline-block;
    margin-left: 8px;
    padding: 3px 10px;
    border-radius: 999px;
    border: 1px solid #a5b4fc;
    background: linear-gradient(135deg, #dbeafe 0%, #c7d2fe 100%);
    color: #3730a3;
    font-size: 0.7rem;
    font-weight: 600;
}

.btn-delete-sm {
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%);
    color: #b91c1c;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease;
}
.btn-delete-sm:hover { background: linear-gradient(135deg, #fecaca 0%, #fda4af 100%); }

/* Animasi baris tahun yang dihapus: meluncur keluar lalu menciut */
.kelola-item.item-removing { pointer-events: none; animation: item-hapus 0.5s ease forwards; }
@keyframes item-hapus {
    0%   { opacity: 1; transform: none; max-height: 64px; background: #fff; }
    40%  { opacity: 0.6; transform: translateX(24px); max-height: 64px; background: #fee2e2; }
    100% { opacity: 0; transform: translateX(70px); max-height: 0; padding-top: 0; padding-bottom: 0; border-bottom-width: 0; background: #fee2e2; }
}

/* ===== Modal konfirmasi hapus tahun ===== */
.confirm-modal {
    width: 420px;
    max-width: 95vw;
    overflow: hidden;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    animation: confirm-pop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes confirm-pop {
    from { opacity: 0; transform: translateY(16px) scale(0.94); }
    to   { opacity: 1; transform: none; }
}
.header-confirm {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px 28px;
    background: #fff5f5;
    border-bottom: 1px solid #fecdd3;
}
.icon-confirm {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 4px 12px -2px rgba(220, 38, 38, 0.45);
    animation: icon-goyang 0.7s ease 0.2s both;
}
.icon-confirm svg { width: 24px; height: 24px; }
@keyframes icon-goyang {
    0%   { transform: scale(1); }
    35%  { transform: scale(1.18) rotate(-8deg); }
    65%  { transform: scale(0.96) rotate(5deg); }
    100% { transform: none; }
}
.title-confirm { margin: 0 0 6px; font-size: 1.15rem; font-weight: 800; color: var(--text-dark); }
.sub-confirm { margin: 0; font-size: 0.85rem; color: #ef4444; }
.btn-batal:disabled,
.btn-hapus-konfirm:disabled { opacity: 0.65; cursor: not-allowed; }
.body-confirm { padding: 32px 28px; text-align: center; background: #fff; border-bottom: 1px solid #e2e8f0; }
.text-confirm { margin: 0; font-size: 0.95rem; line-height: 1.6; font-weight: 500; color: #475569; }
.tahun-chip {
    display: inline-block;
    margin-bottom: 12px;
    padding: 4px 16px;
    border-radius: 999px;
    border: 1px solid #fecdd3;
    background: #fee2e2;
    color: #b91c1c;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: 0.02em;
}
.actions-confirm { display: flex; justify-content: center; gap: 14px; padding: 18px 28px; background: #fff; }
.btn-batal {
    padding: 10px 24px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #334155;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.btn-batal:hover { background: #f1f5f9; }
.btn-hapus-konfirm {
    padding: 10px 24px;
    border: none;
    border-radius: 8px;
    background: #ef4444;
    color: #fff;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35);
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.btn-hapus-konfirm:hover { background: #dc2626; }
.btn-batal:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
.btn-hapus-konfirm:focus-visible { outline: 2px solid #ef4444; outline-offset: 2px; }

/* ===== Notifikasi toast ===== */
.custom-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 280px;
    max-width: 380px;
    padding: 16px 20px;
    background: #fff;
    border-left: 5px solid;
    border-radius: 14px;
    box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.2);
    font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
}
.custom-toast.success { border-left-color: #10b981; }
.custom-toast.error { border-left-color: #ef4444; }
.toast-icon { width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
.custom-toast.success .toast-icon { background: #d1fae5; color: #10b981; }
.custom-toast.error .toast-icon { background: #fee2e2; color: #ef4444; }
.toast-icon svg { width: 16px; height: 16px; }
.toast-content { flex: 1; display: flex; flex-direction: column; }
.toast-title { margin-bottom: 2px; font-size: 0.9rem; font-weight: 800; color: #0f1c35; }
.toast-message { font-size: 0.82rem; line-height: 1.4; color: #64748b; }
.toast-close { display: flex; align-items: center; padding: 4px; border: none; border-radius: 6px; background: transparent; color: #94a3b8; cursor: pointer; transition: background 0.2s; }
.toast-close:hover { background: #f1f5f9; color: #0f1c35; }
.toast-close svg { width: 16px; height: 16px; }
.toast-anim-enter-active, .toast-anim-leave-active { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.toast-anim-enter-from { opacity: 0; transform: translateX(50px) scale(0.9); }
.toast-anim-leave-to { opacity: 0; transform: translateY(-20px) scale(0.95); }

@media (prefers-reduced-motion: reduce) {
    .modal-content, .confirm-modal, .icon-confirm, .overlay-confirm, .kelola-item.item-removing { animation-duration: 0.01s !important; animation-delay: 0s !important; }
    .month-chip, .btn-manage { transition: none; }
    .month-chip:hover, .btn-manage:hover { transform: none; }
}
/* ===== HAPUS EFEK BLUR DAN TIMBUL PADA TEKS TABEL ===== */
.cell-pop {
    transform: none !important;
    filter: none !important;
    will-change: auto !important;
}

.modern-table tbody tr:hover .cell-pop {
    transform: none !important;
    filter: none !important;
}

/* Tetap pertahankan warna hover baris */
.modern-table tbody tr:hover td {
    background-color: #e8f1ff;
}

/* Kolom aksi tetap mempertahankan posisinya */
.action-buttons.cell-pop {
    display: flex;
    transform: none !important;
    filter: none !important;
}
</style>