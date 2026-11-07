<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Uang Makan Kuli</h1>
                <p>
                    Pencatatan uang makan harian pekerja. Data ini terpisah dan
                    tidak memengaruhi perhitungan Gaji Kuli maupun Armada.
                </p>
            </div>
        </header>

        <!-- Ringkasan -->
        <p class="stats-caption">
            Ringkasan untuk <strong>{{ labelPeriode }}</strong>
        </p>
        <section class="stats-grid">
            <div class="stat-card sc-kerja">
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
                            <path d="M9 11l3 3L22 4" />
                            <path
                                d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"
                            />
                        </svg>
                    </span>
                    <span class="stat-label">Total Catatan</span>
                </div>
                <strong class="stat-value"
                    >{{ ringkasan.jumlah }} Catatan</strong
                >
                <span class="stat-sub"
                    >Dalam {{ ringkasan.hari }} hari makan</span
                >
            </div>

            <div class="stat-card sc-tonase">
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
                        </svg>
                    </span>
                    <span class="stat-label">Total Uang Makan</span>
                </div>
                <strong class="stat-value">{{ rp(ringkasan.total) }}</strong>
                <span class="stat-sub">Akumulasi seluruh nominal</span>
            </div>

            <div class="stat-card sc-upah">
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
                                d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                            />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </span>
                    <span class="stat-label">Jumlah Pekerja</span>
                </div>
                <strong class="stat-value"
                    >{{ ringkasan.pekerja }} Orang</strong
                >
                <span class="stat-sub">Pekerja berbeda pada periode ini</span>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>Uang Makan Kuli</h2>
                        <span class="badge-blue">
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
                                    d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"
                                />
                                <path d="M7 2v20" />
                                <path
                                    d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"
                                />
                            </svg>
                            Periode: {{ labelPeriode }}
                        </span>
                    </div>
                    <p class="subtitle">
                        Riwayat uang makan pekerja per tanggal beserta
                        nominalnya.
                    </p>
                </div>
                <div class="head-actions">
                    <button
                        class="btn-secondary btn-invoice"
                        :disabled="!uangMakans.length"
                        @click="openInvoice"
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
                            <path
                                d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                            />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="8" y1="13" x2="16" y2="13" />
                            <line x1="8" y1="17" x2="14" y2="17" />
                        </svg>
                        Invoice
                    </button>
                    <button class="btn-primary" @click="openTambah">
                        <svg
                            class="ico"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                        >
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Data
                    </button>
                </div>
            </div>

            <!-- Filter periode: tahun + bulan -->
            <div class="filter-bar">
                <div class="filter-year">
                    <label for="um-filter-tahun">Tahun</label>
                    <div class="select-row">
                        <select
                            id="um-filter-tahun"
                            v-model.number="filterTahun"
                        >
                            <option
                                v-for="t in tahunTersedia"
                                :key="t"
                                :value="t"
                            >
                                {{ t }}
                            </option>
                        </select>
                        <button
                            type="button"
                            class="btn-manage"
                            title="Tambah atau hapus pilihan tahun"
                            @click="showKelolaTahun = true"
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
                                <path d="M12 20h9" />
                                <path
                                    d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"
                                />
                            </svg>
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
                Menampilkan <strong>{{ dataTampil.length }}</strong> catatan
                pada <strong>{{ labelTampil }}</strong
                >, diurutkan dari tanggal terlama di atas sampai terbaru di
                bawah.
            </p>

            <div class="table-wrapper">
                <div class="table-title">
                    <span class="table-title-text">
                        <svg
                            class="ico"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M3 10h18M8 3v4M16 3v4" />
                        </svg>
                        Daftar Uang Makan · {{ labelTampil }}
                    </span>
                    <div class="table-title-right">
                        <div class="row-search">
                            <svg
                                class="ico"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <circle cx="11" cy="11" r="7" />
                                <path d="M20 20l-3.5-3.5" />
                            </svg>
                            <input
                                type="text"
                                v-model="cari"
                                placeholder="Cari nama, tanggal, keterangan..."
                                autocomplete="off"
                            />
                            <button
                                v-if="cari"
                                type="button"
                                class="search-clear"
                                @click="cari = ''"
                                aria-label="Hapus pencarian"
                            >
                                &times;
                            </button>
                        </div>
                        <span class="table-count"
                            >{{ dataTampil.length }} data</span
                        >
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="history-table">
                        <colgroup>
                            <col style="width: 6%" />
                            <col style="width: 16%" />
                            <col style="width: 22%" />
                            <col style="width: 18%" />
                            <col style="width: 26%" />
                            <col style="width: 12%" />
                        </colgroup>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pekerja</th>
                                <th class="th-upah">Nominal</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in dataTampil"
                                :key="item.id ?? index"
                            >
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        tanggalTampil(item.tanggal)
                                    }}</span>
                                </td>
                                <td class="font-bold">{{ item.nama_kuli }}</td>
                                <td class="font-bold text-green">
                                    {{ rp(item.nominal) }}
                                </td>
                                <td class="text-muted cell-desc">
                                    {{ item.keterangan || "-" }}
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button
                                            class="btn-icon btn-edit-sm"
                                            title="Edit"
                                            aria-label="Edit"
                                            @click="openEdit(item)"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="M12 20h9" />
                                                <path
                                                    d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"
                                                />
                                            </svg>
                                        </button>
                                        <button
                                            class="btn-icon btn-delete-sm"
                                            title="Hapus"
                                            aria-label="Hapus"
                                            @click="hapusData(item.id)"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <polyline
                                                    points="3 6 5 6 21 6"
                                                />
                                                <path
                                                    d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"
                                                />
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path
                                                    d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!isLoading && dataTampil.length === 0">
                                <td colspan="6" class="empty-state">
                                    <template v-if="cari.trim()"
                                        >Tidak ada catatan yang cocok dengan "{{
                                            cari
                                        }}".</template
                                    >
                                    <template
                                        v-else-if="uangMakans.length === 0"
                                        >Belum ada data uang makan. Klik "Tambah
                                        Data" untuk mencatat yang
                                        pertama.</template
                                    >
                                    <template v-else
                                        >Belum ada catatan pada
                                        {{ labelTampil }}. Pilih bulan lain di
                                        atas, atau klik "Tambah Data".</template
                                    >
                                </td>
                            </tr>
                            <tr v-if="isLoading && dataTampil.length === 0">
                                <td colspan="6" class="empty-state">
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataTampil.length">
                            <tr>
                                <td colspan="3" class="tfoot-label">
                                    Total
                                    {{
                                        cari.trim()
                                            ? "hasil pencarian"
                                            : labelPeriode
                                    }}
                                </td>
                                <td class="text-green">
                                    {{ rp(totalTampil) }}
                                </td>
                                <td colspan="2"></td>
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
                    <rect x="5" y="11" width="14" height="10" rx="2" />
                    <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                </svg>
                <span
                    >Uang makan dicatat per pekerja dan per tanggal. Total di
                    sini belum dikaitkan dengan upah kuli maupun pengeluaran
                    armada.</span
                >
            </div>
        </div>

        <!-- ===== MODAL TAMBAH / EDIT UANG MAKAN ===== -->
        <Teleport to="body">
            <div
                v-if="isModalOpen"
                class="modal-overlay"
                @click.self="tutupForm"
            >
                <div
                    class="modal-content wide-modal"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="judul-form-um"
                >
                    <form class="modal-form" @submit.prevent="simpanForm">
                        <div class="modal-header">
                            <div class="modal-title-wrap">
                                <span class="modal-icon">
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
                                            d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"
                                        />
                                        <path d="M7 2v20" />
                                        <path
                                            d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"
                                        />
                                    </svg>
                                </span>
                                <div>
                                    <h3 id="judul-form-um">
                                        {{
                                            isEditing
                                                ? "Edit data uang makan"
                                                : "Tambah data uang makan"
                                        }}
                                    </h3>
                                    <p class="modal-sub">
                                        Catat uang makan harian pekerja.
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="close-btn"
                                @click="tutupForm"
                                aria-label="Tutup"
                            >
                                &times;
                            </button>
                        </div>

                        <div class="modal-body">
                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg
                                            class="ico"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <rect
                                                x="3"
                                                y="5"
                                                width="18"
                                                height="16"
                                                rx="2"
                                            />
                                            <path d="M3 10h18M8 3v4M16 3v4" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">
                                            Pekerja dan tanggal
                                        </h4>
                                        <p class="section-desc">
                                            Siapa penerima uang makan dan kapan
                                            dicatat.
                                        </p>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group span-2">
                                        <label
                                            >Nama Pekerja
                                            <span class="req">*</span></label
                                        >
                                        <input
                                            v-model="form.nama_kuli"
                                            type="text"
                                            required
                                            placeholder="Masukkan nama pekerja"
                                        />
                                    </div>
                                    <div class="form-group span-2">
                                        <label
                                            >Tanggal
                                            <span class="req">*</span></label
                                        >
                                        <input
                                            v-model="form.tanggal"
                                            type="date"
                                            required
                                        />
                                    </div>
                                </div>
                            </section>

                            <section class="form-section">
                                <div class="section-head">
                                    <span class="section-ico">
                                        <svg
                                            class="ico"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <rect
                                                x="2"
                                                y="6"
                                                width="20"
                                                height="12"
                                                rx="2"
                                            />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4 class="section-title">Nominal</h4>
                                        <p class="section-desc">
                                            Jumlah uang makan yang diberikan.
                                        </p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label
                                        >Nominal (Rp)
                                        <span class="req">*</span></label
                                    >
                                    <div class="input-rp">
                                        <span class="rp-text">Rp</span>
                                        <input
                                            type="text"
                                            inputmode="numeric"
                                            :value="
                                                formatInputNominal(form.nominal)
                                            "
                                            @input="onInputNominal"
                                            required
                                            placeholder="Contoh: 15.000"
                                        />
                                    </div>
                                    <p class="field-hint">
                                        Isi angka saja. Titik pemisah ribuan
                                        ditambahkan otomatis.
                                    </p>
                                </div>
                            </section>

                            <section class="form-section">
                                <div class="form-group">
                                    <label
                                        >Keterangan
                                        <span class="opt"
                                            >(boleh dikosongkan)</span
                                        ></label
                                    >
                                    <input
                                        v-model="form.keterangan"
                                        type="text"
                                        placeholder="Catatan tambahan"
                                    />
                                </div>
                            </section>
                        </div>

                        <div class="modal-actions">
                            <span class="actions-note"
                                ><span class="req">*</span> wajib diisi</span
                            >
                            <button
                                type="button"
                                class="btn-secondary"
                                @click="tutupForm"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="btn-primary"
                                :disabled="isSubmitting"
                            >
                                {{
                                    isSubmitting
                                        ? "Menyimpan..."
                                        : isEditing
                                          ? "Simpan Perubahan"
                                          : "Simpan Data"
                                }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- ===== MODAL KELOLA TAHUN ===== -->
        <Teleport to="body">
            <div
                v-if="showKelolaTahun"
                class="modal-overlay overlay-top"
                @click.self="showKelolaTahun = false"
            >
                <div
                    class="modal-content small-modal"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="judul-kelola-tahun-um"
                >
                    <div class="modal-header">
                        <div>
                            <h3 id="judul-kelola-tahun-um">
                                Kelola pilihan tahun
                            </h3>
                            <p class="modal-sub">
                                Tambahkan tahun baru agar bisa dipilih di filter
                                uang makan.
                            </p>
                        </div>
                        <button
                            type="button"
                            class="close-btn"
                            @click="showKelolaTahun = false"
                            aria-label="Tutup"
                        >
                            &times;
                        </button>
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
                            <button
                                type="button"
                                class="btn-primary"
                                @click="tambahTahun()"
                            >
                                Tambah
                            </button>
                        </div>
                        <button
                            v-if="!tahunSaranSudahAda"
                            type="button"
                            class="btn-secondary"
                            @click="tambahTahun(tahunSaran)"
                        >
                            + Tambah tahun {{ tahunSaran }} sekarang
                        </button>

                        <ul class="kelola-list">
                            <li
                                v-for="t in daftarTahunKelola"
                                :key="t.nama"
                                class="kelola-item"
                                :class="{
                                    'item-removing': tahunMenghapus === t.nama,
                                }"
                            >
                                <span class="kelola-name">
                                    {{ t.nama }}
                                    <span
                                        v-if="Number(t.nama) === filterTahun"
                                        class="chip chip-aktif"
                                        >Sedang dipilih</span
                                    >
                                </span>
                                <div class="kelola-actions">
                                    <span
                                        v-if="t.alasan"
                                        class="tahun-alasan"
                                        >{{ t.alasan }}</span
                                    >
                                    <button
                                        v-else
                                        type="button"
                                        class="btn-delete-sm"
                                        @click="hapusTahun(t)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </li>
                        </ul>
                        <p class="tahun-note">
                            Tahun berjalan dan tahun yang sudah punya data tidak
                            bisa dihapus, supaya data tetap aman.
                        </p>
                    </div>

                    <div class="modal-actions">
                        <button
                            type="button"
                            class="btn-primary"
                            @click="showKelolaTahun = false"
                        >
                            Selesai
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== MODAL KONFIRMASI HAPUS DATA ===== -->
        <Teleport to="body">
            <div
                v-if="showConfirm"
                class="modal-overlay overlay-confirm"
                @click.self="batalHapus"
            >
                <div
                    class="modal-content confirm-modal"
                    role="alertdialog"
                    aria-modal="true"
                    aria-labelledby="judul-hapus-um"
                >
                    <div class="header-confirm">
                        <div class="icon-confirm">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"
                                />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg>
                        </div>
                        <div>
                            <h3 id="judul-hapus-um" class="title-confirm">
                                Konfirmasi Hapus
                            </h3>
                            <p class="sub-confirm">
                                Tindakan ini tidak dapat dibatalkan.
                            </p>
                        </div>
                    </div>
                    <div class="body-confirm">
                        <p class="text-confirm">
                            Yakin ingin menghapus data uang makan ini dari
                            sistem<br />secara permanen?
                        </p>
                    </div>
                    <div class="actions-confirm">
                        <button
                            type="button"
                            class="btn-cancel"
                            :disabled="isDeleting"
                            @click="batalHapus"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="btn-danger"
                            :disabled="isDeleting"
                            @click="prosesHapus"
                        >
                            {{ isDeleting ? "Menghapus..." : "Ya, Hapus Data" }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== MODAL KONFIRMASI HAPUS TAHUN ===== -->
        <Teleport to="body">
            <div
                v-if="showConfirmTahun"
                class="modal-overlay overlay-confirm"
                @click.self="batalHapusTahun"
            >
                <div
                    class="modal-content confirm-modal"
                    role="alertdialog"
                    aria-modal="true"
                    aria-labelledby="judul-hapus-tahun-um"
                >
                    <div class="header-confirm">
                        <div class="icon-confirm">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"
                                />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg>
                        </div>
                        <div>
                            <h3 id="judul-hapus-tahun-um" class="title-confirm">
                                Hapus Pilihan Tahun
                            </h3>
                            <p class="sub-confirm">
                                Tindakan ini tidak dapat dibatalkan.
                            </p>
                        </div>
                    </div>
                    <div class="body-confirm">
                        <span class="tahun-chip">{{
                            tahunToDelete ? tahunToDelete.nama : ""
                        }}</span>
                        <p class="text-confirm">
                            Yakin ingin menghapus tahun ini dari pilihan
                            filter?<br />Data uang makan tidak ikut terhapus.
                        </p>
                    </div>
                    <div class="actions-confirm">
                        <button
                            type="button"
                            class="btn-cancel"
                            @click="batalHapusTahun"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="btn-danger"
                            @click="prosesHapusTahun"
                        >
                            Ya, Hapus Tahun
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- ===== PRATINJAU INVOICE ===== -->
        <Teleport to="body">
            <div
                v-if="isInvoiceOpen"
                class="modal-overlay overlay-top invoice-overlay"
                @click.self="isInvoiceOpen = false"
            >
                <div class="inv-shell">
                    <div class="inv-toolbar">
                        <div class="inv-period">
                            <label
                                >Dari <input type="date" v-model="invoice.dari"
                            /></label>
                            <label
                                >Sampai
                                <input type="date" v-model="invoice.sampai"
                            /></label>
                            <button
                                type="button"
                                class="btn-secondary btn-semua"
                                @click="setSemuaPeriode"
                            >
                                Semua data
                            </button>
                        </div>
                        <div class="inv-tool-actions">
                            <button
                                type="button"
                                class="btn-primary btn-cetak"
                                :disabled="!invoiceItems.length"
                                @click="cetakInvoice"
                            >
                                Cetak & Simpan PDF
                            </button>
                            <button
                                type="button"
                                class="btn-secondary btn-tutup"
                                @click="isInvoiceOpen = false"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                    <iframe
                        class="inv-frame"
                        :srcdoc="htmlInvoice"
                        title="Pratinjau invoice"
                    ></iframe>
                </div>
            </div>
        </Teleport>

        <!-- ===== NOTIFIKASI TOAST ===== -->
        <Teleport to="body">
            <transition name="toast-anim">
                <div v-if="toast.show" class="custom-toast" :class="toast.type">
                    <div class="toast-icon">
                        <svg
                            v-if="toast.type === 'success'"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        <svg
                            v-else
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <div class="toast-content">
                        <span class="toast-title">{{
                            toast.type === "success" ? "Berhasil" : "Perhatian"
                        }}</span>
                        <span class="toast-message">{{ toast.message }}</span>
                    </div>
                    <button
                        type="button"
                        class="toast-close"
                        aria-label="Tutup"
                        @click="toast.show = false"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </transition>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from "vue";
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

// ===== State =====
const uangMakans = ref([]);
const isLoading = ref(false);
const isSubmitting = ref(false);
const isDeleting = ref(false);
const isModalOpen = ref(false);
const isEditing = ref(false);
const editId = ref(null);
const showConfirm = ref(false);
const idHapus = ref(null);
const cari = ref("");
const isInvoiceOpen = ref(false);
const invoice = ref({ dari: "", sampai: "" });

const toast = ref({ show: false, message: "", type: "success" });
let toastTimer = null;
const tampilkanNotifikasi = (message, type = "success") => {
    toast.value = { show: true, message, type };
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.value.show = false;
    }, 3500);
};

// ===== Helper tanggal, angka, teks =====
const pad = (n) => String(n).padStart(2, "0");

const hariIni = () => {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
};

// Normalisasi ke "YYYY-MM-DD" dua digit agar pengurutan teks benar
const isoTanggal = (tgl) => {
    const s = String(tgl ?? "").trim();
    if (!s) return "";
    let m = s.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})/);
    if (m) return `${m[1]}-${pad(m[2])}-${pad(m[3])}`;
    m = s.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})/);
    if (m) return `${m[3]}-${pad(m[2])}-${pad(m[1])}`;
    return s.substring(0, 10);
};

const periodeDari = (tgl) => {
    const s = isoTanggal(tgl);
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};

const tanggalTampil = (tgl) => isoTanggal(tgl).split("-").reverse().join("/");

const parseTanggal = (t) => {
    const [y, m, d] = isoTanggal(t).split("-").map(Number);
    return new Date(y, (m || 1) - 1, d || 1);
};
const fmtTglPanjang = (t) =>
    parseTanggal(t).toLocaleDateString("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    });

const num = (v) => Number(v) || 0;
const rp = (n) => "Rp " + new Intl.NumberFormat("id-ID").format(num(n));
const normNama = (s) =>
    String(s ?? "")
        .trim()
        .replace(/\s+/g, " ")
        .toLowerCase();

const esc = (v) =>
    (v ?? "")
        .toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");

// Urut: tanggal, nama pekerja, id
const urutCatatan = (a, b) => {
    const ta = isoTanggal(a.tanggal),
        tb = isoTanggal(b.tanggal);
    if (ta !== tb) return ta < tb ? -1 : 1;
    const c = String(a.nama_kuli ?? "").localeCompare(
        String(b.nama_kuli ?? ""),
        "id",
    );
    if (c !== 0) return c;
    return num(a.id) - num(b.id);
};

// ===== Data =====
const periodeSudahDiatur = ref(false);

const fetchData = async () => {
    isLoading.value = true;
    try {
        const { data } = await axios.get("/api/kuli/uang-makan");
        uangMakans.value = (data || []).map((i) => ({
            ...i,
            tanggal: isoTanggal(i.tanggal),
        }));

        if (!periodeSudahDiatur.value && uangMakans.value.length) {
            periodeSudahDiatur.value = true;
            const terbaru = uangMakans.value
                .map((i) => i.tanggal)
                .sort()
                .pop();
            const p = periodeDari(terbaru);
            if (p.y) {
                filterTahun.value = p.y;
                filterBulan.value = p.m;
            }
        }
    } catch (e) {
        console.error("Gagal mengambil data uang makan:", e);
        tampilkanNotifikasi("Gagal memuat data uang makan.", "error");
    } finally {
        isLoading.value = false;
    }
};

const pesanError = (error, bawaan) => {
    const errs = error.response?.data?.errors;
    if (errs) return Object.values(errs)[0][0];
    return error.response?.data?.message || bawaan;
};

// ===== Filter tahun & bulan =====
const sekarang = new Date();
const TAHUN_INI = sekarang.getFullYear();
const filterTahun = ref(TAHUN_INI);
const filterBulan = ref(sekarang.getMonth() + 1);

const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    uangMakans.value.forEach((i) => {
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
        ? `Semua bulan ${filterTahun.value}`
        : `${NAMA_BULAN[filterBulan.value - 1]} ${filterTahun.value}`,
);

const dataPeriode = computed(() =>
    uangMakans.value
        .filter((i) => {
            const p = periodeDari(i.tanggal);
            return (
                p.y === filterTahun.value &&
                (filterBulan.value === 0 || p.m === filterBulan.value)
            );
        })
        .sort(urutCatatan),
);

const cocokCari = (item, q) =>
    [
        item.nama_kuli,
        item.keterangan,
        item.tanggal,
        tanggalTampil(item.tanggal),
        item.nominal,
        rp(item.nominal),
    ].some((v) => (v ?? "").toString().toLowerCase().includes(q));

const dataTampil = computed(() => {
    const q = cari.value.trim().toLowerCase();
    if (!q) return dataPeriode.value;
    return uangMakans.value.filter((i) => cocokCari(i, q)).sort(urutCatatan);
});

const labelTampil = computed(() =>
    cari.value.trim() ? "semua periode (hasil pencarian)" : labelPeriode.value,
);

// ===== Ringkasan =====
const ringkasan = computed(() => {
    const list = dataPeriode.value;
    return {
        jumlah: list.length,
        hari: new Set(list.map((i) => i.tanggal)).size,
        pekerja: new Set(list.map((i) => normNama(i.nama_kuli))).size,
        total: list.reduce((a, i) => a + num(i.nominal), 0),
    };
});

const totalTampil = computed(() =>
    dataTampil.value.reduce((a, i) => a + num(i.nominal), 0),
);

// ===== Form tambah / edit =====
const emptyForm = () => ({
    nama_kuli: "",
    tanggal: hariIni(),
    nominal: "",
    keterangan: "",
});
const form = ref(emptyForm());

const openTambah = () => {
    isEditing.value = false;
    editId.value = null;
    form.value = emptyForm();
    isModalOpen.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    editId.value = item.id;
    form.value = {
        nama_kuli: item.nama_kuli || "",
        tanggal: isoTanggal(item.tanggal),
        nominal: num(item.nominal) || "",
        keterangan: item.keterangan || "",
    };
    isModalOpen.value = true;
};

const tutupForm = () => {
    if (isSubmitting.value) return;
    isModalOpen.value = false;
};

const formatInputNominal = (n) => {
    if (n === "" || n === null || n === undefined) return "";
    return new Intl.NumberFormat("id-ID").format(num(n));
};

const onInputNominal = (e) => {
    const digits = e.target.value.replace(/\D/g, "");
    form.value.nominal = digits === "" ? "" : Number(digits);
    e.target.value = formatInputNominal(form.value.nominal);
};

const payload = () => ({
    nama_kuli: form.value.nama_kuli.trim(),
    tanggal: isoTanggal(form.value.tanggal),
    nominal: num(form.value.nominal),
    keterangan: (form.value.keterangan || "").trim(),
});

const simpanForm = async () => {
    if (!form.value.nama_kuli.trim())
        return tampilkanNotifikasi("Nama pekerja wajib diisi.", "error");
    if (!(num(form.value.nominal) > 0))
        return tampilkanNotifikasi("Nominal harus lebih dari nol.", "error");

    isSubmitting.value = true;
    try {
        if (isEditing.value) {
            await axios.put(`/api/kuli/uang-makan/${editId.value}`, payload());
        } else {
            await axios.post("/api/kuli/uang-makan", payload());
        }
        const pesan = isEditing.value
            ? "Data berhasil diperbarui."
            : "Data berhasil disimpan.";
        isModalOpen.value = false;
        const p = periodeDari(form.value.tanggal);
        if (p.y) {
            filterTahun.value = p.y;
            filterBulan.value = p.m;
        }
        await fetchData();
        tampilkanNotifikasi(pesan);
    } catch (e) {
        console.error("Gagal menyimpan uang makan:", e);
        tampilkanNotifikasi(pesanError(e, "Gagal menyimpan data."), "error");
    } finally {
        isSubmitting.value = false;
    }
};

// ===== Hapus =====
const hapusData = (id) => {
    idHapus.value = id;
    showConfirm.value = true;
};

const batalHapus = () => {
    if (isDeleting.value) return;
    showConfirm.value = false;
    idHapus.value = null;
};

const prosesHapus = async () => {
    if (!idHapus.value || isDeleting.value) return;
    isDeleting.value = true;
    try {
        await axios.delete(`/api/kuli/uang-makan/${idHapus.value}`);
        showConfirm.value = false;
        idHapus.value = null;
        await fetchData();
        tampilkanNotifikasi("Data berhasil dihapus.");
    } catch (e) {
        console.error("Gagal menghapus uang makan:", e);
        tampilkanNotifikasi(pesanError(e, "Gagal menghapus data."), "error");
    } finally {
        isDeleting.value = false;
    }
};

// ===== Kelola tahun =====
const listTahun = ref([]);
const showKelolaTahun = ref(false);
const tahunBaru = ref("");
const showConfirmTahun = ref(false);
const tahunToDelete = ref(null);
const tahunMenghapus = ref(null);

const jeda = (ms) => new Promise((r) => setTimeout(r, ms));

const fetchTahun = async () => {
    try {
        const res = await axios.get("/api/tahun");
        listTahun.value = res.data || [];
    } catch (e) {
        console.error("Gagal mengambil daftar tahun:", e);
    }
};

const tahunTersedia = computed(() => {
    const set = new Set([filterTahun.value, TAHUN_INI]);
    listTahun.value.forEach((t) => {
        const y = parseInt(t.nama, 10);
        if (y) set.add(y);
    });
    uangMakans.value.forEach((i) => {
        const p = periodeDari(i.tanggal);
        if (p.y) set.add(p.y);
    });
    return [...set].sort((a, b) => b - a);
});

const jumlahTahun = (y) =>
    uangMakans.value.filter((i) => periodeDari(i.tanggal).y === y).length;

const daftarTahunKelola = computed(() =>
    tahunTersedia.value.map((y) => {
        const tersimpan = listTahun.value.find(
            (t) => parseInt(t.nama, 10) === y,
        );
        const jumlah = jumlahTahun(y);
        let alasan = "";
        if (y === TAHUN_INI) alasan = "Tahun berjalan";
        else if (jumlah > 0) alasan = `${jumlah} catatan`;
        else if (!tersimpan) alasan = "Otomatis";
        return { nama: String(y), id: tersimpan ? tersimpan.id : null, alasan };
    }),
);

const tahunSaran = computed(() => Math.max(...tahunTersedia.value) + 1);
const tahunSaranSudahAda = computed(() =>
    listTahun.value.some((t) => parseInt(t.nama, 10) === tahunSaran.value),
);

const tambahTahun = async (nilai) => {
    const teks = String(nilai ?? tahunBaru.value).trim();
    const y = parseInt(teks, 10);
    if (!/^\d{4}$/.test(teks) || y < 2000 || y > 2100)
        return tampilkanNotifikasi(
            "Masukkan tahun 4 angka, misalnya 2027.",
            "error",
        );
    if (listTahun.value.some((t) => parseInt(t.nama, 10) === y))
        return tampilkanNotifikasi(`Tahun ${y} sudah ada di daftar.`, "error");
    try {
        await axios.post("/api/tahun", { nama: String(y) });
        tahunBaru.value = "";
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${y} berhasil ditambahkan!`);
    } catch (e) {
        tampilkanNotifikasi("Gagal menambah tahun.", "error");
    }
};

const hapusTahun = async (t) => {
    if (!t.id || tahunMenghapus.value) return;
    tahunToDelete.value = t;
    showConfirmTahun.value = true;
    await nextTick();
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
        tampilkanNotifikasi(`Tahun ${t.nama} berhasil dihapus.`);
    } catch (e) {
        tampilkanNotifikasi("Gagal menghapus tahun.", "error");
    } finally {
        tahunMenghapus.value = null;
    }
};

// ===== Invoice =====
const invoiceItems = computed(() =>
    uangMakans.value
        .filter((i) => {
            const t = isoTanggal(i.tanggal);
            return t >= invoice.value.dari && t <= invoice.value.sampai;
        })
        .sort(urutCatatan),
);

const invoiceTotal = computed(() =>
    invoiceItems.value.reduce((a, i) => a + num(i.nominal), 0),
);

const rekapPekerja = computed(() => {
    const peta = new Map();
    invoiceItems.value.forEach((i) => {
        const nama = String(i.nama_kuli ?? "")
            .trim()
            .replace(/\s+/g, " ");
        const key = normNama(nama);
        if (!peta.has(key))
            peta.set(key, { nama, tanggal: new Set(), catatan: 0, total: 0 });
        const r = peta.get(key);
        r.tanggal.add(isoTanggal(i.tanggal));
        r.catatan += 1;
        r.total += num(i.nominal);
    });
    return [...peta.values()]
        .map((r) => ({
            nama: r.nama,
            hari: r.tanggal.size,
            catatan: r.catatan,
            total: r.total,
        }))
        .sort((a, b) => a.nama.localeCompare(b.nama, "id"));
});

const noInvoice = computed(
    () => `INV/UM/${(invoice.value.sampai || hariIni()).replaceAll("-", "")}`,
);

// Label periode untuk nama file, bulan selalu berupa huruf.
// Contoh: "Oktober 2026", "Tahun 2026", "Agustus - Oktober 2026",
// "01 Oktober 2026 sd 15 Oktober 2026", "Semua Waktu"
const labelPeriodeFile = computed(() => {
    const { dari, sampai } = invoice.value;
    if (!dari && !sampai) return "Semua Waktu";

    const parse = (s) => {
        const [y, m, d] = s.split("-").map(Number);
        return { y, m, d };
    };
    const hariTerakhir = (y, m) => new Date(y, m, 0).getDate();
    const tglHuruf = (s) => {
        const { y, m, d } = parse(s);
        return `${pad(d)} ${NAMA_BULAN[m - 1]} ${y}`;
    };

    if (dari && sampai) {
        const a = parse(dari);
        const b = parse(sampai);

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
        return `${tglHuruf(dari)} sd ${tglHuruf(sampai)}`;
    }

    if (dari) return `Mulai ${tglHuruf(dari)}`;
    return `Sampai ${tglHuruf(sampai)}`;
});

// Nama file bersih: "Invoice Uang Makan - Oktober 2026"
const namaFileInvoice = computed(() =>
    `Invoice Uang Makan - ${labelPeriodeFile.value}`
        .replace(/[\\/:*?"<>|]/g, "")
        .replace(/\s+/g, " ")
        .trim(),
);

const openInvoice = () => {
    const terbaru =
        uangMakans.value
            .map((i) => i.tanggal)
            .sort()
            .pop() || hariIni();
    const [y, m] = terbaru.split("-").map(Number);
    const akhir = new Date(y, m, 0).getDate();
    invoice.value = {
        dari: `${y}-${pad(m)}-01`,
        sampai: `${y}-${pad(m)}-${pad(akhir)}`,
    };
    isInvoiceOpen.value = true;
};

const setSemuaPeriode = () => {
    const tgl = uangMakans.value.map((i) => i.tanggal).sort();
    if (!tgl.length) return;
    invoice.value = { dari: tgl[0], sampai: tgl[tgl.length - 1] };
};

// HTML invoice. Dipakai untuk pratinjau (srcdoc) dan cetak, jadi keduanya selalu sama.
const buatHtmlInvoice = () => {
    const items = invoiceItems.value;
    const rekap = rekapPekerja.value;
    const total = invoiceTotal.value;
    const totalHari = new Set(items.map((i) => i.tanggal)).size;
    const tglCetak = new Date().toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
    const periodeTeks = `${fmtTglPanjang(invoice.value.dari)} – ${fmtTglPanjang(invoice.value.sampai)}`;

    const kosong = (cols, teks) =>
        `<tr><td colspan="${cols}" class="kosong">${esc(teks)}</td></tr>`;

    // Satu tabel utuh: judul di baris pertama thead, lalu header kolom
    const tabel = (judul, meta, head, body, foot, widths = []) => `
        <table>
            ${widths.length ? `<colgroup>${widths.map((w) => `<col style="width:${w}%">`).join("")}</colgroup>` : ""}
            <thead>
                <tr><th colspan="${head.length}" class="tt">
                    <div class="tt-inner"><span>${esc(judul)}</span><span class="tt-meta">${esc(meta)}</span></div>
                </th></tr>
                <tr>${head.map((h) => `<th>${h}</th>`).join("")}</tr>
            </thead>
            ${body}
            ${foot}
        </table>`;

    const kartu = [
        {
            label: "Jumlah Pekerja",
            nilai: `${rekap.length} Orang`,
            sub: "Pekerja berbeda",
        },
        {
            label: "Hari Makan",
            nilai: `${totalHari} Hari`,
            sub: "Tanggal yang berbeda",
        },
        {
            label: "Jumlah Catatan",
            nilai: `${items.length} Catatan`,
            sub: "Dalam periode ini",
        },
        {
            label: "Total Uang Makan",
            nilai: rp(total),
            sub: "Sebelum potongan lain",
        },
    ];
    const kartuHtml = kartu
        .map(
            (k) => `
        <div class="kc">
            <div class="kc-label">${esc(k.label)}</div>
            <div class="kc-val">${esc(k.nilai)}</div>
            <div class="kc-sub">${esc(k.sub)}</div>
        </div>`,
        )
        .join("");

    const rekapRows = rekap.length
        ? rekap
              .map(
                  (r, i) => `
            <tr>
                <td>${i + 1}</td>
                <td class="b">${esc(r.nama)}</td>
                <td>${r.hari} Hari</td>
                <td>${r.catatan} Catatan</td>
                <td>${rp(r.total)}</td>
            </tr>`,
              )
              .join("")
        : kosong(5, "Tidak ada data pada periode ini.");
    const rekapFoot = rekap.length
        ? `
        <tfoot><tr>
            <td colspan="2">Total Keseluruhan</td>
            <td>${totalHari} Hari</td>
            <td>${items.length} Catatan</td>
            <td>${rp(total)}</td>
        </tr></tfoot>`
        : "";

    const detailRows = items.length
        ? items
              .map(
                  (r, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${esc(fmtTglPanjang(r.tanggal))}</td>
                <td class="b">${esc(r.nama_kuli)}</td>
                <td class="ket">${esc(r.keterangan || "-")}</td>
                <td>${rp(r.nominal)}</td>
            </tr>`,
              )
              .join("")
        : kosong(5, "Tidak ada data pada periode ini.");
    const detailFoot = items.length
        ? `
        <tfoot><tr>
            <td colspan="4">Total Keseluruhan</td>
            <td>${rp(total)}</td>
        </tr></tfoot>`
        : "";

    const css = `
        @page { size: A4 landscape; margin: 8mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #fff; color: #0f172a;
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-size: 7.5pt; }

        /* Kop */
        .kop { display: flex; justify-content: space-between; align-items: center; color: #fff;
    background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6);
    padding: 10px 14px; margin-bottom: 10px; border-radius: 6px; }
        .kop h1 { margin: 0; font-size: 15pt; letter-spacing: .02em; }
        .kop p { margin: 2px 0 0; font-size: 7.5pt; color: #cbd5e1; }
        .kop-r { text-align: right; font-size: 7.5pt; line-height: 1.6; }

        /* Kartu ringkasan: putih dengan garis tipis */
        .kc-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin-bottom: 12px; }
        .kc { border: 1px solid #000; padding: 8px 10px; }
        .kc-label { font-size: 7pt; font-weight: 700; color: #475569; }
        .kc-val { font-size: 11pt; font-weight: 800; margin-top: 4px; color: #0f172a; white-space: nowrap; }
        .kc-sub { font-size: 6.5pt; margin-top: 2px; color: #64748b; }

        /* Judul tabel: satu warna */
        table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 12px; border: 1px solid #000; }
th, td { border: 1px solid #000; padding: 3px 5px; text-align: center; vertical-align: middle;
    font-size: 7pt; color: #0f172a; background: #fff; overflow-wrap: anywhere; word-break: break-word; }
        thead { display: table-header-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }

        .tt { background: linear-gradient(90deg, #1d4ed8, #2563eb 60%, #3b82f6); color: #fff; font-weight: 800;
    font-size: 9pt; padding: 5px 9px; text-align: left; border: 1px solid #000; }
        .tt-inner { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; }
        .tt-meta { font-size: 8pt; font-weight: 800; color: #fff; white-space: nowrap; }

        thead tr:nth-child(2) th { background: #f1f5f9; color: #1e3a8a; font-weight: 800; font-size: 6.8pt; padding: 4px 3px; }

        tbody td { font-weight: 600; }
        tfoot td { background: #f1f5f9; color: #0f172a; font-weight: 800; padding: 4px 3px; white-space: nowrap; }

        td.b { font-weight: 800; }
        td.ket { font-size: 6.2pt; line-height: 1.2; font-weight: 500; text-align: left; white-space: normal; }
        .kosong { text-align: center; color: #64748b; padding: 8px; }

        /* Tanda tangan: dua kolom dengan struktur identik agar garis sejajar */
        .sign { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-top: 24px; break-inside: avoid; }
        .sign-col { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .sign-head { height: 32px; display: flex; align-items: flex-end; justify-content: center;
            font-size: 8pt; font-weight: 600; line-height: 1.3; }
        .sign-line { margin-top: 48px; width: 80%; border-top: 1px solid #0f172a; padding-top: 4px; font-size: 8pt; }

        .foot { margin-top: 14px; font-size: 6.5pt; color: #64748b; text-align: center; border: none; }
    `;

    return `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>${esc(namaFileInvoice.value)}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>${css}</style>
</head>
<body>
    <div class="kop">
        <div>
            <h1>CV AGENG REJEKI</h1>
            <p>Invoice Rekap Uang Makan Pekerja</p>
        </div>
        <div class="kop-r">
            <div><b>No Invoice:</b> ${esc(noInvoice.value)}</div>
            <div><b>Periode:</b> ${esc(periodeTeks)}</div>
            <div><b>Tanggal Cetak:</b> ${esc(tglCetak)}</div>
        </div>
    </div>

    <div class="kc-grid">${kartuHtml}</div>

    ${tabel(
        "Ringkasan per Pekerja",
        `${rekap.length} orang`,
        ["No", "Nama Pekerja", "Jumlah Hari", "Catatan", "Subtotal"],
        `<tbody>${rekapRows}</tbody>`,
        rekapFoot,
        [6, 36, 16, 18, 24],
    )}

    ${tabel(
        "Rincian Pencatatan",
        `${items.length} catatan`,
        ["No", "Tanggal", "Pekerja", "Keterangan", "Nominal"],
        `<tbody>${detailRows}</tbody>`,
        detailFoot,
        [5, 17, 22, 36, 20],
    )}

    <div class="sign">
        <div class="sign-col">
            <div class="sign-head">Dibuat oleh,</div>
        </div>
        <div class="sign-col">
            <div class="sign-head">Disetujui,<br>Bagian Keuangan</div>
        </div>
    </div>
</body>
</html>`;
};
const htmlInvoice = computed(() => buatHtmlInvoice());

const cetakInvoice = async () => {
    if (!invoiceItems.value.length)
        return tampilkanNotifikasi("Tidak ada data pada periode ini.", "error");

    // Browser memakai judul halaman utama sebagai nama file saat "Simpan sebagai PDF"
    const judulAsli = document.title;
    document.title = namaFileInvoice.value;
    const pulihkan = () => {
        document.title = judulAsli;
        window.removeEventListener("afterprint", pulihkan);
    };
    window.addEventListener("afterprint", pulihkan);
    setTimeout(pulihkan, 30000);

    document.getElementById("print-frame-uang-makan")?.remove();

    const frame = document.createElement("iframe");
    frame.id = "print-frame-uang-makan";
    frame.style.cssText =
        "position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;";
    document.body.appendChild(frame);

    const win = frame.contentWindow;
    win.document.open();
    win.document.write(buatHtmlInvoice());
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

// ===== Keyboard & lifecycle =====
const pintasanKeyboard = (e) => {
    if (e.key !== "Escape") return;
    if (showConfirm.value) batalHapus();
    else if (showConfirmTahun.value) batalHapusTahun();
    else if (showKelolaTahun.value) showKelolaTahun.value = false;
    else if (isInvoiceOpen.value) isInvoiceOpen.value = false;
    else if (isModalOpen.value) tutupForm();
};

onMounted(() => {
    fetchData();
    fetchTahun();
    window.addEventListener("keydown", pintasanKeyboard);
});

onUnmounted(() => {
    window.removeEventListener("keydown", pintasanKeyboard);
    clearTimeout(toastTimer);
});
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

/* Variabel dipasang juga di overlay karena modal dipindah ke <body> lewat Teleport */
.page-container,
.modal-overlay {
    --ink: #0f172a;
    --ink-soft: #334155;
    --muted: #64748b;
    --line: #e2e8f0;
    --line-soft: #f1f5f9;
    --brand: #2563eb;
    --brand-dark: #1d4ed8;
    --brand-deep: #1e3a8a;
    --brand-soft: #eff6ff;
    --brand-line: #bfdbfe;
    --money-out: #be123c;
    --money-in: #15803d;

    font-family:
        "Plus Jakarta Sans",
        "Inter",
        system-ui,
        -apple-system,
        "Segoe UI",
        sans-serif;
    -webkit-font-smoothing: antialiased;
    color: var(--ink);
}

.page-container {
    padding: 28px 32px 40px;
    min-height: 100vh;
    width: 100%;
    max-width: calc(100vw - 260px);
    box-sizing: border-box;
    overflow-x: hidden;
    background-color: #e0edff;
    background-image: linear-gradient(180deg, #e0edff 0%, #d4e6ff 100%);
    background-attachment: fixed;
}

.ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

/* ===== Header ===== */
.page-header {
    margin-bottom: 22px;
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
    display: inline-block;
    background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #7c3aed 100%);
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

/* ===== Kartu ringkasan ===== */
.stats-caption {
    margin: 0 0 10px;
    font-size: 0.85rem;
    color: var(--muted);
}
.stats-caption strong {
    color: var(--brand-deep);
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
    padding: 16px 18px;
    border-radius: 12px;
    border: 1px solid var(--line);
    border-left: 4px solid var(--brand);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}
.stat-card::after {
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
    transition: transform 0.45s ease;
}
.stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    z-index: 2;
}
.stat-card:hover::after {
    transform: scale(1.5);
}

.card-head {
    display: flex;
    align-items: center;
    gap: 12px;
}
.card-ico {
    width: 36px;
    height: 36px;
    border-radius: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 8px -3px rgba(15, 23, 42, 0.35);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}
.card-ico svg {
    width: 26px;
    height: 26px;
    stroke-width: 2.4;
}
.stat-card:hover .card-ico {
    transform: scale(1.12) rotate(-6deg);
}

.stat-label {
    font-size: 1.15rem;
    font-weight: 600;
}
.stat-value {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}
.stat-sub {
    font-size: 0.78rem;
    font-weight: 600;
}

/* Catatan = biru muda */
.sc-kerja {
    background: linear-gradient(135deg, #e0ecff 0%, #c7dbff 55%, #b4cdff 100%);
    border-color: #93c5fd;
    border-left-color: #2563eb;
    box-shadow: 0 10px 26px -14px rgba(37, 99, 235, 0.55);
}
.sc-kerja:hover {
    box-shadow: 0 26px 40px -18px rgba(37, 99, 235, 0.7);
}
.sc-kerja .stat-label {
    color: #1e40af;
}
.sc-kerja .stat-value {
    color: #1e3a8a;
}
.sc-kerja .stat-sub {
    color: #1e40af;
}
.sc-kerja .card-ico {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
}

/* Total = biru tua */
.sc-tonase {
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 55%, #3b82f6 100%);
    border-color: #1d4ed8;
    border-left-color: #1e3a8a;
    color: #fff;
    box-shadow: 0 14px 30px -14px rgba(29, 78, 216, 0.75);
}
.sc-tonase:hover {
    box-shadow: 0 26px 40px -18px rgba(29, 78, 216, 0.85);
}

/* Pekerja = hijau */
.sc-upah {
    background: linear-gradient(135deg, #166534 0%, #15803d 55%, #22c55e 100%);
    border-color: #15803d;
    border-left-color: #14532d;
    color: #fff;
    box-shadow: 0 14px 30px -14px rgba(21, 128, 61, 0.75);
}
.sc-upah:hover {
    box-shadow: 0 26px 40px -18px rgba(21, 128, 61, 0.85);
}

.sc-tonase .stat-label,
.sc-upah .stat-label {
    color: rgba(255, 255, 255, 0.9);
}
.sc-tonase .stat-sub,
.sc-upah .stat-sub {
    color: rgba(255, 255, 255, 0.88);
}
.sc-tonase .card-ico {
    background: #fff;
    color: #1d4ed8;
}
.sc-upah .card-ico {
    background: #fff;
    color: #15803d;
}

/* ===== Kartu utama ===== */
.main-card {
    position: relative;
    background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 60%, #eef4ff 100%);
    border: 2px solid #60a5fa;
    border-radius: 14px;
    padding: 24px;
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
    box-shadow:
        0 0 0 1px #bfdbfe,
        0 2px 4px rgba(15, 23, 42, 0.04),
        0 22px 50px -26px rgba(37, 99, 235, 0.45);
    transition: box-shadow 0.3s ease;
}
.main-card::before {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    height: 5px;
    background: linear-gradient(90deg, #2563eb 0%, #7c3aed 50%, #06b6d4 100%);
}
.main-card:hover {
    border-color: #3b82f6;
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
    flex-wrap: wrap;
    min-height: 38px;
}
.title-row h2 {
    margin: 0;
    font-size: 1.45rem;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}
.badge-blue {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 34px;
    box-sizing: border-box;
    padding: 0 14px 0 6px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    line-height: 1;
    background: linear-gradient(90deg, #dbeafe 0%, #e0e7ff 100%);
    color: #1e3a8a;
    border: 1px solid #a5b4fc;
    box-shadow: 0 4px 12px -6px rgba(79, 70, 229, 0.5);
}
.badge-blue .ico {
    width: 26px;
    height: 26px;
    padding: 5px;
    border-radius: 50%;
    box-sizing: border-box;
    stroke-width: 2.4;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #fff;
}
.subtitle {
    margin: 0;
    color: var(--muted);
    font-size: 0.9rem;
    line-height: 1.5;
}
.head-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* ===== Tombol ===== */
.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    box-sizing: border-box;
    padding: 0 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    line-height: 1;
    font-family: inherit;
    cursor: pointer;
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        background-position 0.3s ease;
}
.btn-primary {
    border: none;
    color: #fff;
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
    background-size: 140% 100%;
    background-position: 0 0;
    box-shadow: 0 8px 18px -8px rgba(79, 70, 229, 0.7);
}
.btn-primary:hover:not(:disabled) {
    background-position: 100% 0;
    transform: translateY(-3px);
    box-shadow: 0 14px 24px -8px rgba(79, 70, 229, 0.8);
}
.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
.btn-primary .ico {
    width: 20px;
    height: 20px;
    stroke-width: 3;
}
.btn-secondary {
    background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
    color: var(--ink-soft);
    border: 1px solid #cbd5e1;
}
.btn-secondary:hover:not(:disabled) {
    background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
    transform: translateY(-3px);
    box-shadow: 0 12px 22px -12px rgba(15, 23, 42, 0.4);
}
.btn-secondary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.btn-primary:active,
.btn-secondary:active {
    transform: translateY(-1px);
}

.btn-primary:focus-visible,
.btn-secondary:focus-visible,
.btn-manage:focus-visible,
.close-btn:focus-visible,
.btn-delete-sm:focus-visible,
.btn-icon:focus-visible,
.month-chip:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}
/* ===== Tombol Invoice (oranye) ===== */
.head-actions .btn-invoice {
    border: none;
    color: #fff;
    background: linear-gradient(135deg, #c2410c 0%, #f97316 100%);
    box-shadow: 0 8px 16px -8px rgba(194, 65, 12, 0.7);
}
.head-actions .btn-invoice:hover:not(:disabled) {
    background: linear-gradient(135deg, #9a3412 0%, #ea580c 100%);
    box-shadow: 0 14px 22px -10px rgba(194, 65, 12, 0.8);
    transform: translateY(-3px);
}
.head-actions .btn-invoice:active:not(:disabled) {
    transform: translateY(-1px);
}
.head-actions .btn-invoice:disabled {
    opacity: 0.5;
    filter: grayscale(0.4);
    box-shadow: none;
}
/* ===== Filter periode ===== */
.filter-bar {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
    padding: 12px 14px;
    border: 1.5px solid #a5b4fc;
    border-radius: 12px;
    box-sizing: border-box;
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
.select-row {
    display: flex;
    gap: 8px;
    align-items: stretch;
}
.select-row select {
    flex: 1;
    min-width: 0;
}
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
    color: var(--ink);
    cursor: pointer;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}
.filter-year select:hover {
    border-color: #93c5fd;
}
.filter-year select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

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
    transition:
        transform 0.28s ease,
        box-shadow 0.28s ease,
        background 0.2s ease;
}
.btn-manage .ico {
    width: 18px;
    height: 18px;
    color: #7c3aed;
}
.btn-manage:hover {
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -8px rgba(124, 58, 237, 0.55);
}

.month-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    flex: 1;
    min-width: 0;
    align-items: center;
}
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
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        background 0.2s ease,
        border-color 0.2s ease;
}
.month-chip:hover {
    background: linear-gradient(180deg, #eaf2ff 0%, #dbeafe 100%);
    border-color: #60a5fa;
    transform: translateY(-3px);
    box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.6);
}
.month-chip.empty {
    color: #94a3b8;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
}
.month-chip.active {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 60%, #7c3aed 100%);
    border-color: #4f46e5;
    color: #fff;
    box-shadow: 0 6px 14px -6px rgba(79, 70, 229, 0.7);
}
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
.month-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.28);
    color: #fff;
}

.filter-info {
    margin: 12px 0 0;
    height: 38px;
    line-height: 38px;
    font-size: 0.82rem;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}
.filter-info strong {
    margin: 0 0.25em;
    color: var(--ink);
}

/* ===== Tabel ===== */
/* ⟵ DIUBAH: overflow: clip = tidak bisa di-scroll sama sekali (beda dengan hidden) */
.table-wrapper {
    margin-top: 18px;
    width: 100%;
    max-width: 100%;
    overflow: hidden; /* fallback browser lama */
    overflow: clip;
    background: #fff;
    border: 1.5px solid #6366f1;
    border-radius: 10px;
    box-shadow: 0 14px 34px -20px rgba(79, 70, 229, 0.55);
}
.table-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    height: 67px;
    box-sizing: border-box;
    padding: 0 20px;
    color: #fff;
    font-size: 0.95rem;
    font-weight: 700;
    background: linear-gradient(
        90deg,
        #1e3a8a 0%,
        #2563eb 45%,
        #4f46e5 75%,
        #7c3aed 100%
    );
}
.table-title-text {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.table-title-text .ico {
    width: 30px;
    height: 30px;
    padding: 6px;
    border-radius: 9px;
    box-sizing: border-box;
    background: #fff;
    color: #1d4ed8;
    stroke-width: 2.4;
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
    width: 260px;
    max-width: 100%;
    height: 36px;
    box-sizing: border-box;
    padding: 0 10px;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 10px;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}
.row-search:focus-within {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
}
.row-search .ico {
    color: var(--brand);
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
    color: var(--ink);
}
.row-search input::placeholder {
    color: #94a3b8;
}
.search-clear {
    width: 22px;
    height: 22px;
    border: none;
    border-radius: 50%;
    background: var(--line-soft);
    color: var(--ink-soft);
    cursor: pointer;
    font-size: 1rem;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}
.search-clear:hover {
    background: var(--line);
}
.table-count {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
    color: #fff;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.45);
}

/* ⟵ DIUBAH: dikunci, tidak ada scroll horizontal/vertikal */
.table-responsive {
    width: 100%;
    max-width: 100%;
    display: block;
    overflow: hidden; /* fallback */
    overflow: clip;
    min-height: 256px;
    touch-action: pan-y;
    overscroll-behavior-x: none;
}

/* ⟵ DIUBAH: layout tabel tegak, lebar kolom dipatok */
.history-table {
    width: 100%;
    max-width: 100%;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
}

/* Urutan kolom: No | Tanggal | Pekerja | Nominal | Keterangan | Aksi */
.history-table thead th:nth-child(1) {
    width: 7%;
}
.history-table thead th:nth-child(2) {
    width: 16%;
}
.history-table thead th:nth-child(3) {
    width: 21%;
}
.history-table thead th:nth-child(4) {
    width: 20%;
}
.history-table thead th:nth-child(5) {
    width: 22%;
}
.history-table thead th:nth-child(6) {
    width: 14%;
}

.history-table th,
.history-table td {
    text-align: center;
    border-right: 1px solid #d6e4f7;
    border-bottom: 1px solid #d6e4f7;
}
.history-table th:last-child,
.history-table td:last-child {
    border-right: none;
}
.history-table thead tr {
    height: 52px;
}
.history-table thead th {
    height: 52px;
    box-sizing: border-box;
    padding: 13px 12px;
    vertical-align: middle;
    font-size: 0.78rem;
    font-weight: 700;
    color: #1e3a8a;
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
    border-bottom: 2px solid #6366f1;
    border-right: 1px solid #bfdbfe;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.history-table thead th:last-child {
    border-right: none;
}
.history-table thead th.th-upah {
    color: #16a34a;
}

.history-table tbody tr {
    height: 72px;
    background: linear-gradient(90deg, #ffffff 0%, #fafcff 100%);
    transition: background 0.2s ease;
}
.history-table tbody tr:nth-child(even) {
    background: linear-gradient(90deg, #f3f8ff 0%, #eef0ff 100%);
}
.history-table tbody tr:hover {
    background: linear-gradient(90deg, #e4efff 0%, #e8e6ff 100%);
}
.history-table td {
    padding: 14px 12px;
    font-size: 0.88rem;
    vertical-align: middle;
    color: var(--ink-soft);
    background: transparent;
    overflow-wrap: anywhere;
}

/* ⟵ DIUBAH: keterangan panjang dipotong "…", tinggi baris tetap */
.history-table tbody td.cell-desc {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ⟵ DIUBAH: sticky dimatikan, tabel sudah muat penuh jadi tidak perlu */
.sticky-col {
    position: static;
    box-shadow: none;
}
.history-table thead th.sticky-col {
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
}
.history-table tbody td.sticky-col {
    background: transparent;
}

.font-bold {
    font-weight: 700;
    color: var(--ink);
}
.text-gray {
    color: #64748b;
    font-weight: 600;
}
.text-muted {
    color: var(--muted);
}
.link-blue {
    color: #1d4ed8;
    font-weight: 600;
}
.history-table tbody td.text-green {
    color: #16a34a;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
/* kolom ke-3 = Pekerja */
.history-table tbody td:nth-child(3) {
    font-weight: 800;
    color: var(--ink);
}

.empty-state {
    padding: 36px 20px !important;
    color: var(--muted);
    font-weight: 500;
    background: #fff !important;
}

.history-table tfoot tr {
    height: 60px;
}
.history-table tfoot td {
    height: 60px;
    box-sizing: border-box;
    padding: 14px 12px;
    vertical-align: middle;
    font-size: 0.88rem;
    font-weight: 800;
    color: #1e3a8a;
    background: linear-gradient(180deg, #dbe7ff 0%, #c7d6ff 100%) !important;
    border-top: 2px solid #6366f1;
    border-bottom: none;
}
.history-table tfoot td.text-green {
    color: #15803d;
    white-space: nowrap;
}
.tfoot-label {
    text-align: right !important;
}

/* Tombol aksi */
.action-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
}
.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 6px 9px;
    border: none;
    border-radius: 8px;
    color: #fff;
    cursor: pointer;
    font-family: inherit;
    transition:
        background-color 0.15s ease,
        transform 0.2s ease,
        box-shadow 0.2s ease;
}
.btn-icon.btn-edit-sm {
    background: #3b82f6;
}
.btn-icon.btn-edit-sm:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
}
.btn-icon.btn-delete-sm {
    background: #ef4444;
}
.btn-icon.btn-delete-sm:hover {
    background: #dc2626;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
}
.btn-icon:active {
    transform: translateY(0);
}

/* Catatan bawah */
.footer-note {
    margin-top: 18px;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 0.86rem;
    color: #1e3a8a;
    display: flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(90deg, #e0edff 0%, #ebe7ff 100%);
    border: 1.5px solid #a5b4fc;
}
.footer-note .ico {
    width: 30px;
    height: 30px;
    padding: 6px;
    border-radius: 9px;
    box-sizing: border-box;
    stroke-width: 2.4;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #fff;
    box-shadow: 0 4px 10px -3px rgba(79, 70, 229, 0.6);
}

/* ===== Modal umum ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9000;
    padding: 16px;
    box-sizing: border-box;
    display: flex;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(3px);
    background:
        radial-gradient(
            700px 400px at 20% 10%,
            rgba(79, 70, 229, 0.25),
            transparent 60%
        ),
        rgba(15, 23, 42, 0.55);
}
.overlay-top {
    z-index: 9050;
}
.overlay-confirm {
    z-index: 9100;
    animation: overlay-fade 0.2s ease-out;
}
.invoice-overlay {
    align-items: flex-start;
    overflow-y: auto;
}
@keyframes overlay-fade {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.modal-content {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    max-height: 92vh;
    max-height: 92dvh;
    border: 1px solid #c7d2fe;
    border-radius: 18px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    animation: modal-in 0.18s ease-out;
}
@keyframes modal-in {
    from {
        opacity: 0;
        transform: translateY(8px) scale(0.99);
    }
    to {
        opacity: 1;
        transform: none;
    }
}
.wide-modal {
    width: 750px;
    max-width: 95vw;
}
.small-modal {
    width: 460px;
    max-width: 95vw;
}

/* <form> membungkus header + isi + tombol; hanya isi yang scroll */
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
.modal-icon .ico {
    width: 22px;
    height: 22px;
}
.modal-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #fff;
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
    color: #fff;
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
    color: #fff;
    box-shadow: 0 5px 12px -4px rgba(79, 70, 229, 0.6);
}
.section-ico .ico {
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
    color: var(--muted);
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
    min-width: 0;
}
.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 0.82rem;
    color: var(--ink-soft);
}
.req {
    color: var(--money-out);
    font-weight: 700;
}
.opt {
    color: #94a3b8;
    font-weight: 500;
}
.form-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 0.9rem;
    color: var(--ink);
    background: #fff;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}
.form-group input:hover {
    border-color: #93c5fd;
}
.form-group input:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}
.field-hint {
    margin: 6px 0 0;
    font-size: 0.78rem;
    line-height: 1.4;
    color: var(--muted);
}

.input-rp {
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}
.input-rp:hover {
    border-color: #93c5fd;
}
.input-rp:focus-within {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}
.rp-text {
    flex-shrink: 0;
    padding: 10px 14px;
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e3a8a;
    background: linear-gradient(180deg, #f1f6ff 0%, #e2ebff 100%);
    border-right: 1px solid var(--line);
}
.input-rp input {
    flex: 1;
    min-width: 0;
    width: 100%;
    border: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 10px 14px !important;
    outline: none;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--ink);
    font-variant-numeric: tabular-nums;
}
.input-rp input::placeholder {
    font-weight: 500;
    color: #94a3b8;
}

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
    color: var(--muted);
}

/* ===== Kelola tahun ===== */
.kelola-body {
    padding: 20px 26px 16px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
    background: linear-gradient(180deg, #f5f8ff 0%, #ffffff 100%);
}
.kelola-add {
    display: flex;
    gap: 8px;
}
.kelola-add input {
    flex: 1;
    min-width: 0;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.9rem;
    color: var(--ink);
    outline: none;
}
.kelola-add input:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}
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
    border-bottom: 1px solid var(--line-soft);
    overflow: hidden;
    transition: background 0.2s ease;
}
.kelola-item:last-child {
    border-bottom: none;
}
.kelola-item:hover {
    background: linear-gradient(90deg, #f1f6ff 0%, #f0ecff 100%);
}
.kelola-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--ink);
}
.kelola-actions {
    display: flex;
    gap: 6px;
    flex-shrink: 0;
}
.tahun-alasan {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--muted);
    white-space: nowrap;
}
.tahun-note {
    margin: 0;
    font-size: 0.78rem;
    line-height: 1.5;
    color: var(--muted);
}
.chip {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 600;
    background: linear-gradient(135deg, #dbeafe 0%, #c7d2fe 100%);
    border: 1px solid #a5b4fc;
    color: #3730a3;
}
.chip-aktif {
    margin-left: 8px;
}
.kelola-item .btn-delete-sm {
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%);
    color: #b91c1c;
    transition: background 0.15s ease;
}
.kelola-item .btn-delete-sm:hover {
    background: linear-gradient(135deg, #fecaca 0%, #fda4af 100%);
}

/* ===== Modal konfirmasi hapus ===== */
.confirm-modal {
    width: 420px;
    max-width: 95vw;
    border: none;
    border-radius: 14px;
    animation: confirm-pop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes confirm-pop {
    from {
        opacity: 0;
        transform: translateY(16px) scale(0.94);
    }
    to {
        opacity: 1;
        transform: none;
    }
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
.icon-confirm svg {
    width: 24px;
    height: 24px;
}
@keyframes icon-goyang {
    0% {
        transform: scale(1);
    }
    35% {
        transform: scale(1.18) rotate(-8deg);
    }
    65% {
        transform: scale(0.96) rotate(5deg);
    }
    100% {
        transform: none;
    }
}
.title-confirm {
    margin: 0 0 6px;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--ink);
}
.sub-confirm {
    margin: 0;
    font-size: 0.85rem;
    color: #ef4444;
}
.body-confirm {
    padding: 32px 28px;
    text-align: center;
    background: #fff;
    border-bottom: 1px solid var(--line);
}
.text-confirm {
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.6;
    font-weight: 500;
    color: #475569;
}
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
.actions-confirm {
    display: flex;
    justify-content: center;
    gap: 14px;
    padding: 18px 28px;
    background: #fff;
}
.btn-cancel {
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
.btn-cancel:hover {
    background: var(--line-soft);
}
.btn-danger {
    padding: 10px 24px;
    border: none;
    border-radius: 8px;
    background: #ef4444;
    color: #fff;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35);
    transition: background-color 0.15s ease;
}
.btn-danger:hover {
    background: #dc2626;
}
.btn-cancel:disabled,
.btn-danger:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* ===== Pratinjau invoice ===== */
.inv-shell {
    width: 960px;
    max-width: 100%;
    margin: 24px auto;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.inv-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 12px 14px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px -18px rgba(15, 23, 42, 0.5);
}
.inv-period {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.inv-period label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #1e3a8a;
}
.inv-period input {
    padding: 8px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-family: inherit;
    font-size: 0.85rem;
    color: var(--ink);
}
.inv-period input:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}
.inv-tool-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.inv-frame {
    width: 100%;
    height: 1000px;
    max-height: 80vh;
    border: none;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 20px 50px -24px rgba(15, 23, 42, 0.6);
}
/* ===== Toolbar invoice: satu baris, ringkas, berwarna ===== */
.inv-toolbar {
    flex-wrap: nowrap;
    gap: 10px;
    padding: 8px 12px;
}
.inv-period {
    flex-wrap: nowrap;
    gap: 8px;
    min-width: 0;
}
.inv-tool-actions {
    flex-wrap: nowrap;
    flex-shrink: 0;
    gap: 6px;
}
.inv-period label {
    gap: 5px;
    font-size: 0.74rem;
    white-space: nowrap;
}
.inv-period input {
    height: 30px;
    box-sizing: border-box;
    padding: 0 6px;
    font-size: 0.76rem;
    font-weight: 700;
    border-radius: 7px;
}

/* Ukuran tombol dikecilkan */
.inv-toolbar .btn-primary,
.inv-toolbar .btn-secondary {
    height: 30px;
    padding: 0 12px;
    font-size: 0.76rem;
    border-radius: 7px;
    white-space: nowrap;
    border: none;
    color: #fff;
}

/* Semua data = teal */
.inv-toolbar .btn-semua {
    background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
    box-shadow: 0 6px 12px -8px rgba(15, 118, 110, 0.7);
}
.inv-toolbar .btn-semua:hover:not(:disabled) {
    background: linear-gradient(135deg, #115e59 0%, #0d9488 100%);
    box-shadow: 0 10px 16px -10px rgba(15, 118, 110, 0.8);
    transform: translateY(-2px);
}

/* Cetak & Simpan PDF = hijau */
.inv-toolbar .btn-cetak {
    background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
    box-shadow: 0 6px 12px -8px rgba(21, 128, 61, 0.7);
}
.inv-toolbar .btn-cetak:hover:not(:disabled) {
    background: linear-gradient(135deg, #166534 0%, #16a34a 100%);
    box-shadow: 0 10px 16px -10px rgba(21, 128, 61, 0.8);
    transform: translateY(-2px);
}

/* Tutup = merah */
.inv-toolbar .btn-tutup {
    background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
    box-shadow: 0 6px 12px -8px rgba(185, 28, 28, 0.7);
}
.inv-toolbar .btn-tutup:hover:not(:disabled) {
    background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);
    box-shadow: 0 10px 16px -10px rgba(185, 28, 28, 0.8);
    transform: translateY(-2px);
}

.inv-toolbar .btn-primary:disabled {
    opacity: 0.5;
    filter: grayscale(0.4);
    box-shadow: none;
}

/* ===== Toast ===== */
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
    font-family: "Plus Jakarta Sans", "Inter", system-ui, sans-serif;
}
.custom-toast.success {
    border-left-color: #10b981;
}
.custom-toast.error {
    border-left-color: #ef4444;
}
.toast-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.custom-toast.success .toast-icon {
    background: #d1fae5;
    color: #10b981;
}
.custom-toast.error .toast-icon {
    background: #fee2e2;
    color: #ef4444;
}
.toast-icon svg {
    width: 16px;
    height: 16px;
}
.toast-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.toast-title {
    margin-bottom: 2px;
    font-size: 0.9rem;
    font-weight: 800;
    color: #0f1c35;
}
.toast-message {
    font-size: 0.82rem;
    line-height: 1.4;
    color: #64748b;
}
.toast-close {
    display: flex;
    align-items: center;
    padding: 4px;
    border: none;
    border-radius: 6px;
    background: transparent;
    color: #94a3b8;
    cursor: pointer;
    transition: background 0.2s;
}
.toast-close:hover {
    background: #f1f5f9;
    color: #0f1c35;
}
.toast-close svg {
    width: 16px;
    height: 16px;
}
.toast-anim-enter-active,
.toast-anim-leave-active {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.toast-anim-enter-from {
    opacity: 0;
    transform: translateX(50px) scale(0.9);
}
.toast-anim-leave-to {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
}

/* ===== Responsif ===== */
@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 700px) {
    .page-container {
        padding: 18px 14px 32px;
        max-width: 100vw;
    }
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .main-card {
        padding: 18px 14px;
    }
    .table-title {
        height: auto;
        padding: 12px 16px;
        flex-wrap: wrap;
    }
    .table-title-right {
        width: 100%;
    }
    .row-search {
        flex: 1;
        width: auto;
    }

    /* ⟵ DIUBAH: tabel tetap tegak di HP, tidak melebar, tidak bisa digeser */
    .history-table thead th:nth-child(1) {
        width: 8%;
    }
    .history-table thead th:nth-child(2) {
        width: 19%;
    }
    .history-table thead th:nth-child(3) {
        width: 21%;
    }
    .history-table thead th:nth-child(4) {
        width: 22%;
    }
    .history-table thead th:nth-child(5) {
        width: 14%;
    }
    .history-table thead th:nth-child(6) {
        width: 16%;
    }
    .history-table thead th,
    .history-table td,
    .history-table tfoot td {
        padding: 8px 4px;
        font-size: 0.72rem;
    }
    .history-table tbody tr {
        height: 64px;
    }
    .btn-icon {
        padding: 5px 6px;
    }
    .action-buttons {
        gap: 4px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
    .span-2 {
        grid-column: auto;
    }
    .modal-header,
    .modal-body,
    .modal-actions,
    .kelola-body {
        padding-left: 16px;
        padding-right: 16px;
    }
    .form-section {
        padding: 14px;
    }
    .actions-note {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .stat-card,
    .stat-card::after,
    .card-ico,
    .btn-primary,
    .btn-secondary,
    .btn-manage,
    .month-chip,
    .history-table tbody tr {
        transition: none !important;
    }
    .stat-card:hover,
    .btn-primary:hover,
    .btn-secondary:hover,
    .btn-manage:hover,
    .month-chip:hover,
    .history-table tbody tr:hover,
    .stat-card:hover .card-ico {
        transform: none !important;
    }
    .modal-content,
    .confirm-modal,
    .icon-confirm,
    .overlay-confirm {
        animation-duration: 0.01s !important;
        animation-delay: 0s !important;
    }
}
</style>
