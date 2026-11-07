<template>
    <div class="page-container">
        <!-- Header halaman -->
        <header class="page-header">
            <div class="header-text">
                <h1>Dashboard Manajemen Armada</h1>
                <p>
                    Perjalanan, sopir tetap, dan biaya operasional dalam satu
                    tempat.
                </p>
            </div>

            <!-- Pencarian supir / plat -->
            <div class="search-box" ref="searchRef">
                <div class="search-field" :class="{ 'is-focus': searchOpen }">
                    <svg
                        class="ico search-ico"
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
                        ref="searchInput"
                        type="text"
                        v-model="searchQuery"
                        placeholder="Cari nama supir atau plat nomor"
                        autocomplete="off"
                        @focus="searchOpen = true"
                        @input="
                            activeIndex = 0;
                            searchOpen = true;
                        "
                        @keydown.down.prevent="geserPilihan(1)"
                        @keydown.up.prevent="geserPilihan(-1)"
                        @keydown.enter.prevent="pilihDenganEnter"
                        @keydown.esc="tutupSearch"
                    />
                    <button
                        v-if="searchQuery"
                        class="search-clear"
                        @click="bersihkanSearch"
                        aria-label="Hapus pencarian"
                    >
                        &times;
                    </button>
                    <kbd v-else class="search-kbd">Ctrl K</kbd>
                </div>

                <div
                    v-if="searchOpen && searchQuery.trim()"
                    class="search-results"
                    role="listbox"
                >
                    <template v-if="hasilCari.length">
                        <div class="search-group-title">Armada</div>
                        <button
                            v-for="(a, i) in hasilCari"
                            :key="'a-' + a.plat_nomor"
                            class="search-item"
                            :class="{ active: i === activeIndex }"
                            role="option"
                            @mousedown.prevent="pilihArmada(a)"
                            @mouseenter="activeIndex = i"
                        >
                            <span class="search-avatar">{{
                                (a.nama_sopir || "?")
                                    .trim()
                                    .charAt(0)
                                    .toUpperCase()
                            }}</span>
                            <span class="search-info">
                                <span class="search-name">
                                    <template
                                        v-for="(part, k) in pecah(a.nama_sopir)"
                                        :key="k"
                                        ><mark v-if="part.hit">{{
                                            part.t
                                        }}</mark
                                        ><template v-else>{{
                                            part.t
                                        }}</template></template
                                    >
                                </span>
                                <span class="search-meta">{{
                                    a.nama_armada
                                }}</span>
                            </span>
                            <span class="badge-nopol">
                                <template
                                    v-for="(part, k) in pecah(a.plat_nomor)"
                                    :key="k"
                                    ><mark v-if="part.hit">{{ part.t }}</mark
                                    ><template v-else>{{
                                        part.t
                                    }}</template></template
                                >
                            </span>
                        </button>
                    </template>
                    <template v-if="hasilRekam.length">
                        <div class="search-group-title">
                            Data perjalanan · {{ hasilRekam.length
                            }}{{
                                totalRekam > hasilRekam.length
                                    ? " dari " + totalRekam
                                    : ""
                            }}
                        </div>
                        <button
                            v-for="(h, j) in hasilRekam"
                            :key="'h-' + h.id + '-' + j"
                            class="search-item search-item-rekam"
                            :class="{
                                active: hasilCari.length + j === activeIndex,
                            }"
                            role="option"
                            @mousedown.prevent="fokusRekam(h)"
                            @mouseenter="activeIndex = hasilCari.length + j"
                        >
                            <span class="search-avatar search-avatar-rekam">{{
                                formatTanggal(h.tanggal).slice(0, 5)
                            }}</span>
                            <span class="search-info">
                                <span class="search-name"
                                    >{{ h.nama_sopir || "-" }} · {{ h.asal }} →
                                    {{ h.tujuan }}</span
                                >
                                <span class="search-meta"
                                    >{{ formatTanggal(h.tanggal) }} ·
                                    {{ h.muatan }} ·
                                    {{ formatRupiah(h.ongkos) }} ·
                                    {{ namaArmadaDari(h.nopol) }}</span
                                >
                            </span>
                            <span class="badge-nopol">{{ h.nopol }}</span>
                        </button>
                    </template>
                    <div
                        v-if="hasilCari.length === 0 && hasilRekam.length === 0"
                        class="search-empty"
                    >
                        Tidak ada data yang cocok dengan "{{ searchQuery }}".
                    </div>
                </div>
            </div>
        </header>

        <!-- Ringkasan -->
        <p class="stats-caption">
            Ringkasan untuk <strong>{{ labelPeriode }}</strong>
        </p>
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
                            <path
                                d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"
                            />
                            <path d="M3 7l3-3h11" />
                            <circle cx="16.5" cy="13.5" r="1.2" />
                        </svg>
                    </span>
                    <span class="stat-label">Total Ongkos Mobil</span>
                </div>
                <strong class="stat-value">{{
                    formatRupiah(ringkas.ongkos)
                }}</strong>
            </div>
            <div class="stat-card stat-amber">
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
                    <span class="stat-label">Total Uang Jalan</span>
                </div>
                <strong class="stat-value">{{
                    formatRupiah(ringkas.uj)
                }}</strong>
            </div>
            <div class="stat-card stat-green">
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
                    <span class="stat-label">Total Pendapatan</span>
                </div>
                <strong class="stat-value">{{
                    formatRupiah(ringkas.pend)
                }}</strong>
            </div>
        </section>

        <div class="main-card">
            <div class="card-top">
                <div class="title-section">
                    <div class="title-row">
                        <h2>History {{ armadaSekarang.nama_armada }}</h2>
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
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                            </svg>
                            Sopir tetap: {{ armadaSekarang.nama_sopir }} -
                            {{ armadaSekarang.plat_nomor || "" }}
                        </span>
                    </div>
                    <p class="subtitle">
                        Riwayat perjalanan khusus mobil dan sopir penanggung
                        jawab tetap ini.
                    </p>
                </div>
                <button class="btn-primary" @click="bukaModalTambah">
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
                    Tambah Perjalanan
                </button>
            </div>

            <!-- Filter periode: tahun + bulan -->
            <div class="filter-bar">
                <div class="filter-year">
                    <label for="filter-tahun">Tahun</label>
                    <div class="select-row">
                        <select id="filter-tahun" v-model.number="filterTahun">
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
                Menampilkan <strong>{{ dataTampil.length }}</strong> perjalanan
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
                        History Mobil {{ armadaSekarang.nama_armada }} ·
                        {{ armadaSekarang.plat_nomor }} · {{ labelTampil }}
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
                                placeholder="Cari sopir, nopol, asal, tujuan..."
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
                                <th class="num">Ongkos Mobil</th>
                                <th class="num">Uang Jalan</th>
                                <th>Sumber Uang Jalan</th>
                                <th class="num">Pendapatan</th>
                                <th>Keterangan</th>
                                <th class="sticky-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in dataTampil"
                                :key="item.id"
                                :data-id="item.id"
                                :class="{
                                    'row-removing':
                                        item.id === idBarisMenghapus,
                                }"
                            >
                                <td class="text-gray">{{ index + 1 }}</td>
                                <td>
                                    <span class="link-blue">{{
                                        formatTanggal(item.tanggal)
                                    }}</span>
                                </td>
                                <td class="font-bold">{{ item.nama_sopir }}</td>
                                <td>
                                    <span class="badge-nopol">{{
                                        item.nopol
                                    }}</span>
                                </td>
                                <td>{{ item.asal }}</td>
                                <td>
                                    <span class="link-blue"
                                        >{{ item.tonase }} Kg</span
                                    >
                                </td>
                                <td>{{ item.tujuan }}</td>
                                <td>
                                    <span class="chip">{{ item.muatan }}</span>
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
                                <td
                                    class="font-bold num"
                                    :class="
                                        Number(item.pendapatan) < 0
                                            ? 'text-orange'
                                            : 'text-green'
                                    "
                                >
                                    {{ formatRupiah(item.pendapatan) }}
                                </td>

                                <td>{{ item.keterangan || "-" }}</td>
                                <td class="sticky-col">
                                    <div class="action-buttons">
                                        <button
                                            class="btn-icon btn-edit-sm"
                                            @click="bukaModalEdit(item)"
                                            title="Edit"
                                            aria-label="Edit"
                                        >
                                            <!-- Icon Pencil -->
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
                                            @click="konfirmasiHapus(item.id)"
                                            title="Hapus"
                                            aria-label="Hapus"
                                        >
                                            <!-- Icon Trash -->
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
                            <tr v-if="dataTampil.length === 0 && siapTampil">
                                <td colspan="14" class="empty-state">
                                    <template v-if="cari.trim()">
                                        Tidak ada perjalanan yang cocok dengan
                                        "{{ cari }}" pada {{ labelTampil }}.
                                    </template>
                                    <template
                                        v-else-if="dataHistory.length === 0"
                                    >
                                        Belum ada perjalanan untuk armada ini.
                                        Klik "Tambah perjalanan" untuk mencatat
                                        yang pertama.
                                    </template>
                                    <template v-else>
                                        Belum ada perjalanan pada
                                        {{ labelTampil }}. Pilih bulan lain di
                                        atas, atau klik "Tambah perjalanan".
                                    </template>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="dataTampil.length > 0">
                            <tr>
                                <td colspan="5" class="tfoot-label">
                                    Total
                                    {{
                                        cari.trim()
                                            ? "hasil pencarian"
                                            : labelPeriode
                                    }}
                                </td>
                                <td class="num">
                                    {{ formatNumber(totalTampil.tonase) }} Kg
                                </td>
                                <td colspan="2"></td>
                                <td class="num">
                                    {{ formatRupiah(totalTampil.ongkos) }}
                                </td>
                                <td class="num text-orange">
                                    {{ formatRupiah(totalTampil.uj) }}
                                </td>
                                <td></td>
                                <td class="num text-green">
                                    {{ formatRupiah(totalTampil.pend) }}
                                </td>
                                <td></td>
                                <td class="sticky-col"></td>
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
                    >Plat nomor terkunci sesuai armada ini. Nama sopir terisi
                    otomatis dan hanya diubah jika ada sopir pengganti.</span
                >
            </div>
        </div>

        <!-- ===== CUSTOM TOAST NOTIFICATION ===== -->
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
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <svg
                        v-if="toast.type === 'error'"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </div>
                <div class="toast-content">
                    <span class="toast-title">{{
                        toast.type === "success" ? "Berhasil" : "Perhatian"
                    }}</span>
                    <span class="toast-message">{{ toast.message }}</span>
                </div>
                <button class="toast-close" @click="toast.show = false">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </transition>

        <!-- ===== MODAL KONFIRMASI HAPUS HISTORY ===== -->
        <div
            v-if="showConfirmModal"
            class="modal-overlay overlay-confirm"
            @click.self="batalHapus"
        >
            <div class="modal-content confirm-modal">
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
                            ></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 class="title-confirm">Konfirmasi Hapus</h3>
                        <p class="sub-confirm">
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
                <div class="body-confirm">
                    <p class="text-confirm">
                        Yakin ingin menghapus perjalanan ini dari sistem<br />secara
                        permanen?
                    </p>
                </div>
                <div class="actions-confirm">
                    <button class="btn-cancel" @click="batalHapus">
                        Batal
                    </button>
                    <button class="btn-danger" @click="prosesHapus">
                        Ya, Hapus Data
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL TAMBAH / EDIT PERJALANAN ===== -->
        <div v-if="showModal" class="modal-overlay">
            <div
                class="modal-content wide-modal"
                role="dialog"
                aria-modal="true"
            >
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
                                <path d="M3 7h11v9H3z" />
                                <path d="M14 10h4l3 3v3h-7z" />
                                <circle cx="7" cy="18" r="1.8" />
                                <circle cx="17" cy="18" r="1.8" />
                            </svg>
                        </span>
                        <div>
                            <h3>
                                {{
                                    isEdit
                                        ? "Edit data perjalanan"
                                        : "Tambah data perjalanan"
                                }}
                            </h3>
                            <p class="modal-sub">
                                {{ armadaSekarang.nama_armada }} ·
                                {{ armadaSekarang.plat_nomor }}
                            </p>
                        </div>
                    </div>
                    <button
                        class="close-btn"
                        @click="tutupModal"
                        aria-label="Tutup"
                    >
                        &times;
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Waktu & sopir -->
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
                                <h4 class="section-title">Waktu dan sopir</h4>
                                <p class="section-desc">
                                    Kapan perjalanan dilakukan dan siapa yang
                                    membawa mobil.
                                </p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.tanggal }"
                            >
                                <label
                                    >Tanggal <span class="req">*</span></label
                                >
                                <input type="date" v-model="form.tanggal" />
                                <p v-if="errors.tanggal" class="field-error">
                                    {{ errors.tanggal }}
                                </p>
                                <p
                                    v-else-if="labelTanggalForm"
                                    class="field-hint"
                                >
                                    {{ labelTanggalForm }}
                                </p>
                            </div>
                            <div class="form-group">
                                <label>Plat Nomor</label>
                                <input
                                    type="text"
                                    v-model="form.nopol"
                                    readonly
                                    class="input-locked"
                                />
                                <p class="field-hint">
                                    Terkunci sesuai armada.
                                </p>
                            </div>
                            <div class="form-group span-2">
                                <label>Nama Sopir</label>
                                <input
                                    type="text"
                                    v-model="form.nama_sopir"
                                    placeholder="Nama sopir yang membawa mobil"
                                />
                                <p
                                    v-if="sopirBerbeda"
                                    class="field-hint hint-warn"
                                >
                                    Berbeda dari sopir tetap ({{
                                        armadaSekarang.nama_sopir
                                    }}).
                                    <button
                                        type="button"
                                        class="link-btn"
                                        @click="
                                            form.nama_sopir =
                                                armadaSekarang.nama_sopir
                                        "
                                    >
                                        Kembalikan ke sopir tetap
                                    </button>
                                </p>
                                <p v-else class="field-hint">
                                    Terisi otomatis dengan sopir tetap. Ganti
                                    hanya jika dibawa sopir pengganti.
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Rute -->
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
                                    <path
                                        d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"
                                    />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                            </span>
                            <div>
                                <h4 class="section-title">Rute perjalanan</h4>
                                <p class="section-desc">
                                    Dari mana barang diangkut dan ke mana
                                    dikirim.
                                </p>
                            </div>
                        </div>
                        <div class="route-grid">
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.asal }"
                            >
                                <label
                                    >Asal Barang
                                    <span class="req">*</span></label
                                >
                                <div class="select-row">
                                    <select v-model="form.asal">
                                        <option value="" disabled>
                                            Pilih Asal
                                        </option>
                                        <option
                                            v-for="a in listAsal"
                                            :key="a.id"
                                            :value="a.nama"
                                        >
                                            {{ a.nama }}
                                        </option>
                                    </select>
                                    <button
                                        type="button"
                                        class="btn-manage"
                                        title="Tambah, ubah, atau hapus pilihan asal"
                                        @click="bukaKelola('asal')"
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
                                <p v-if="errors.asal" class="field-error">
                                    {{ errors.asal }}
                                </p>
                            </div>

                            <span class="route-arrow" aria-hidden="true">
                                <svg
                                    class="ico"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>

                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.tujuan }"
                            >
                                <label
                                    >Tujuan Barang
                                    <span class="req">*</span></label
                                >
                                <div class="select-row">
                                    <select v-model="form.tujuan">
                                        <option value="" disabled>
                                            Pilih Tujuan
                                        </option>
                                        <option
                                            v-for="t in listTujuan"
                                            :key="t.id"
                                            :value="t.nama"
                                        >
                                            {{ t.nama }}
                                        </option>
                                    </select>
                                    <button
                                        type="button"
                                        class="btn-manage"
                                        title="Tambah, ubah, atau hapus pilihan tujuan"
                                        @click="bukaKelola('tujuan')"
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
                                <p v-if="errors.tujuan" class="field-error">
                                    {{ errors.tujuan }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Muatan -->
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
                                    <path d="M21 8l-9-5-9 5 9 5z" />
                                    <path d="M3 8v8l9 5 9-5V8" />
                                    <path d="M12 13v8" />
                                </svg>
                            </span>
                            <div>
                                <h4 class="section-title">Muatan</h4>
                                <p class="section-desc">
                                    Jenis barang yang dibawa dan beratnya.
                                </p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.muatan }"
                            >
                                <label
                                    >Jenis Muatan
                                    <span class="req">*</span></label
                                >
                                <div class="select-row">
                                    <select v-model="form.muatan">
                                        <option value="" disabled>
                                            Pilih Muatan
                                        </option>
                                        <option
                                            v-for="m in listMuatan"
                                            :key="m.id"
                                            :value="m.nama"
                                        >
                                            {{ m.nama }}
                                        </option>
                                    </select>
                                    <button
                                        type="button"
                                        class="btn-manage"
                                        title="Tambah, ubah, atau hapus pilihan muatan"
                                        @click="bukaKelola('muatan')"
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
                                <p v-if="errors.muatan" class="field-error">
                                    {{ errors.muatan }}
                                </p>
                            </div>
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.tonase }"
                            >
                                <label
                                    >Berat Muatan
                                    <span class="req">*</span></label
                                >
                                <div class="input-rp">
                                    <input
                                        type="number"
                                        min="0"
                                        v-model="form.tonase"
                                        placeholder="0"
                                    />
                                    <span class="suffix-text">Kg</span>
                                </div>
                                <p v-if="errors.tonase" class="field-error">
                                    {{ errors.tonase }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Biaya -->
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
                                        y="6"
                                        width="18"
                                        height="13"
                                        rx="2"
                                    />
                                    <path d="M3 10h18" />
                                    <path d="M7 15h3" />
                                </svg>
                            </span>
                            <div>
                                <h4 class="section-title">Biaya</h4>
                                <p class="section-desc">
                                    Isi angka saja, titik pemisah ribuan
                                    ditambahkan otomatis.
                                </p>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.ongkos }"
                            >
                                <label
                                    >Ongkos Mobil
                                    <span class="req">*</span></label
                                >
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        v-model="ongkosDisplay"
                                        placeholder="0"
                                    />
                                </div>
                                <p v-if="errors.ongkos" class="field-error">
                                    {{ errors.ongkos }}
                                </p>
                                <p v-else class="field-hint">
                                    Uang yang diterima dari pengiriman.
                                </p>
                            </div>
                            <div
                                class="form-group"
                                :class="{ 'has-error': errors.uang_jalan }"
                            >
                                <label
                                    >Uang Jalan
                                    <span class="req">*</span></label
                                >
                                <div class="input-rp">
                                    <span class="rp-text">Rp</span>
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        v-model="uangJalanDisplay"
                                        placeholder="0"
                                    />
                                </div>
                                <p v-if="errors.uang_jalan" class="field-error">
                                    {{ errors.uang_jalan }}
                                </p>
                                <p v-else class="field-hint">
                                    Uang untuk sopir selama perjalanan. Isi 0
                                    jika tidak ada.
                                </p>
                            </div>

                            <div
                                class="form-group span-2"
                                :class="{
                                    'has-error': errors.sumber_uang_jalan,
                                }"
                            >
                                <label
                                    >Sumber Uang Jalan
                                    <span class="req">*</span></label
                                >
                                <select v-model="form.sumber_uang_jalan">
                                    <option value="" disabled>
                                        Pilih sumber uang jalan
                                    </option>
                                    <option value="Keuangan Kendaraan">
                                        Keuangan Kendaraan
                                    </option>
                                    <option value="CV Ageng Rejeki">
                                        CV Ageng Rejeki
                                    </option>
                                    <option value="Keuangan Besar">
                                        Keuangan Besar
                                    </option>
                                    <option value="Rental">Rental</option>
                                    <option value="Lainnya (Cek Keterangan)">
                                        Lainnya (Tambahkan Keterangan)
                                    </option>
                                </select>
                                <p
                                    v-if="errors.sumber_uang_jalan"
                                    class="field-error"
                                >
                                    {{ errors.sumber_uang_jalan }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="result-card"
                            :class="{ 'is-negative': form.pendapatan < 0 }"
                        >
                            <div>
                                <span class="result-label"
                                    >Pendapatan Bersih</span
                                >
                                <span
                                    class="result-hint"
                                    v-if="form.pendapatan < 0"
                                    >Uang jalan lebih besar dari ongkos
                                    mobil.</span
                                >
                                <span class="result-hint" v-else
                                    >{{ formatRupiah(form.ongkos) }} dikurangi
                                    {{ formatRupiah(form.uang_jalan) }},
                                    dihitung otomatis.</span
                                >
                            </div>
                            <div class="input-rp input-readonly-wrapper">
                                <span class="rp-text">Rp</span>
                                <input
                                    type="text"
                                    :value="pendapatanDisplay"
                                    readonly
                                    class="input-readonly"
                                    placeholder="0"
                                />
                            </div>
                        </div>
                    </section>

                    <!-- Catatan -->
                    <section class="form-section">
                        <div class="form-group">
                            <label
                                >Keterangan
                                <span class="opt"
                                    >(boleh dikosongkan)</span
                                ></label
                            >
                            <input
                                type="text"
                                v-model="form.keterangan"
                                placeholder="Contoh: muatan dititip, jalan macet, ganti ban"
                            />
                        </div>
                    </section>
                </div>

                <div class="modal-actions">
                    <span class="actions-note"
                        ><span class="req">*</span> wajib diisi</span
                    >
                    <button class="btn-secondary" @click="tutupModal">
                        Batal
                    </button>
                    <button class="btn-primary" @click="simpanData">
                        Simpan Data
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KELOLA PILIHAN (asal / tujuan / muatan) ===== -->
        <div v-if="kelolaAktif" class="modal-overlay overlay-top">
            <div
                class="modal-content small-modal"
                role="dialog"
                aria-modal="true"
            >
                <div class="modal-header">
                    <div>
                        <h3>Kelola pilihan {{ cfg.label }}</h3>
                        <p class="modal-sub">
                            Perubahan di sini langsung muncul di formulir.
                        </p>
                    </div>
                    <button
                        class="close-btn"
                        @click="tutupKelola"
                        aria-label="Tutup"
                    >
                        &times;
                    </button>
                </div>

                <div class="kelola-body">
                    <div class="kelola-add">
                        <input
                            type="text"
                            v-model="namaBaru"
                            :placeholder="`Ketik ${cfg.label} baru`"
                            @keyup.enter="tambahPilihan"
                        />
                        <button
                            type="button"
                            class="btn-primary"
                            @click="tambahPilihan"
                        >
                            Tambah
                        </button>
                    </div>

                    <ul class="kelola-list">
                        <li
                            v-for="item in daftarKelola"
                            :key="item.id"
                            class="kelola-item"
                        >
                            <template v-if="editId === item.id">
                                <input
                                    type="text"
                                    class="kelola-edit-input"
                                    v-model="editNama"
                                    @keyup.enter="simpanEdit(item)"
                                    @keyup.esc="editId = null"
                                />
                                <div class="kelola-actions">
                                    <button
                                        type="button"
                                        class="btn-edit-sm"
                                        @click="simpanEdit(item)"
                                    >
                                        Simpan
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-plain-sm"
                                        @click="editId = null"
                                    >
                                        Batal
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <span class="kelola-name">{{ item.nama }}</span>
                                <div class="kelola-actions">
                                    <button
                                        type="button"
                                        class="btn-edit-sm"
                                        @click="mulaiEdit(item)"
                                    >
                                        Ubah nama
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-delete-sm"
                                        @click="konfirmasiHapusPilihan(item)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </template>
                        </li>
                        <li
                            v-if="daftarKelola.length === 0"
                            class="kelola-empty"
                        >
                            Belum ada pilihan {{ cfg.label }}. Ketik namanya di
                            atas lalu klik "Tambah".
                        </li>
                    </ul>
                </div>

                <div class="modal-actions">
                    <button class="btn-primary" @click="tutupKelola">
                        Selesai
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== POP UP: DATA BELUM LENGKAP ===== -->
        <div
            v-if="showPeringatan"
            class="modal-overlay overlay-alert"
            @click.self="tutupPeringatan"
        >
            <div
                class="modal-content alert-modal"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="judul-peringatan"
            >
                <div class="alert-body">
                    <span class="alert-icon">
                        <svg
                            class="ico"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M12 3l10 18H2z" />
                            <path d="M12 10v5" />
                            <path d="M12 18.5v.01" />
                        </svg>
                    </span>
                    <h3 id="judul-peringatan">Data belum lengkap</h3>
                    <p class="alert-desc">
                        Data berikut wajib diisi sebelum perjalanan bisa
                        disimpan:
                    </p>
                    <ul class="alert-list">
                        <li v-for="label in daftarKurang" :key="label">
                            {{ label }}
                        </li>
                    </ul>
                </div>
                <div class="modal-actions alert-actions">
                    <button
                        type="button"
                        class="btn-primary"
                        ref="tombolPeringatan"
                        @click="tutupPeringatan"
                    >
                        Oke, saya lengkapi
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KONFIRMASI HAPUS PILIHAN (ASAL/TUJUAN/MUATAN) ===== -->
        <div
            v-if="showConfirmPilihan"
            class="modal-overlay overlay-confirm"
            @click.self="batalHapusPilihan"
        >
            <div
                class="modal-content confirm-modal"
                role="alertdialog"
                aria-modal="true"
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
                            ></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 class="title-confirm">
                            Hapus Pilihan {{ cfg?.label }}
                        </h3>
                        <p class="sub-confirm">
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
                <div class="body-confirm">
                    <span class="tahun-chip">{{
                        pilihanToDelete ? pilihanToDelete.nama : ""
                    }}</span>
                    <p class="text-confirm">
                        Yakin ingin menghapus pilihan ini dari daftar?<br />Data
                        perjalanan tidak akan ikut terhapus.
                    </p>
                </div>
                <div class="actions-confirm">
                    <button class="btn-cancel" @click="batalHapusPilihan">
                        Batal
                    </button>
                    <button class="btn-danger" @click="prosesHapusPilihan">
                        Ya, Hapus Pilihan
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KELOLA TAHUN ===== -->
        <div v-if="showKelolaTahun" class="modal-overlay overlay-top">
            <div
                class="modal-content small-modal"
                role="dialog"
                aria-modal="true"
            >
                <div class="modal-header">
                    <div>
                        <h3>Kelola pilihan tahun</h3>
                        <p class="modal-sub">
                            Tambahkan tahun baru agar bisa dipilih di filter
                            laporan.
                        </p>
                    </div>
                    <button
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
                                <span v-if="t.alasan" class="tahun-alasan">{{
                                    t.alasan
                                }}</span>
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
                        Tahun berjalan dan tahun yang sudah punya perjalanan
                        tidak bisa dihapus, supaya data laporan tetap aman.
                    </p>
                </div>

                <div class="modal-actions">
                    <button
                        class="btn-primary"
                        @click="showKelolaTahun = false"
                    >
                        Selesai
                    </button>
                </div>
            </div>
        </div>
        <!-- ===== MODAL KONFIRMASI HAPUS TAHUN ===== -->
        <div
            v-if="showConfirmTahun"
            class="modal-overlay overlay-confirm"
            @click.self="batalHapusTahun"
        >
            <div
                class="modal-content confirm-modal"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="judul-hapus-tahun"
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
                            ></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 id="judul-hapus-tahun" class="title-confirm">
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
                        Yakin ingin menghapus tahun ini dari pilihan filter?<br />Data
                        perjalanan tidak ikut terhapus.
                    </p>
                </div>
                <div class="actions-confirm">
                    <button class="btn-cancel" @click="batalHapusTahun">
                        Batal
                    </button>
                    <button
                        class="btn-danger"
                        ref="tombolHapusTahun"
                        @click="prosesHapusTahun"
                    >
                        Ya, Hapus Tahun
                    </button>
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
import { ref, watch, onMounted, onUnmounted, computed, nextTick } from "vue";
import { useRoute, useRouter } from "vue-router";
import axios from "axios";

const route = useRoute();
const router = useRouter();

// --- STATE & FUNGSI NOTIFIKASI TOAST ---
const toast = ref({
    show: false,
    message: "",
    type: "success",
});
let toastTimeout = null;

const tampilkanNotifikasi = (pesan, tipe = "success") => {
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
const idBarisMenghapus = ref(null);
const jeda = (ms) => new Promise((r) => setTimeout(r, ms));

const konfirmasiHapus = (id) => {
    historyToDelete.value = id;
    showConfirmModal.value = true;
};

const batalHapus = () => {
    showConfirmModal.value = false;
    historyToDelete.value = null;
};

const prosesHapus = async () => {
    const id = historyToDelete.value;
    if (!id || idBarisMenghapus.value) return;

    showConfirmModal.value = false;
    idBarisMenghapus.value = id;

    try {
        await Promise.all([
            axios.delete(`/api/history-mobil/${id}`),
            jeda(550),
        ]);
        await fetchData(true);
        tampilkanNotifikasi("Data perjalanan berhasil dihapus!", "success");
    } catch (error) {
        tampilkanNotifikasi(
            "Gagal menghapus history perjalanan karena suatu kesalahan.",
            "error",
        );
        console.error(error);
    } finally {
        idBarisMenghapus.value = null;
        historyToDelete.value = null;
    }
};

// ===== URL bersih: /armada/:id/history, yang dibaca adalah id armada =====
const getIdFromRoute = () => String(route.params.id ?? "").trim();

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

// Perjalanan dicocokkan lewat plat milik armada tersebut
const getCachedHistory = (id) => {
    if (!globalHistory) return [];
    const plat = (getCachedArmada(id).plat_nomor || "").trim().toLowerCase();
    if (!plat) return [];
    return globalHistory.filter(
        (h) => h.nopol && h.nopol.trim().toLowerCase() === plat,
    );
};

// --- INISIALISASI STATE (langsung dari cache, 0 kedipan) ---
const currentId = getIdFromRoute();
const armadaSekarang = ref(getCachedArmada(currentId));
const dataHistory = ref(getCachedHistory(currentId));
const daftarArmada = ref(globalArmadas || []);
const semuaHistory = ref(globalHistory || []);
const siapTampil = ref(!!globalHistory);

const showModal = ref(false);
const isEdit = ref(false);
const errors = ref({});
const form = ref({
    id: null,
    tanggal: "",
    nama_sopir: "",
    nopol: "",
    asal: "",
    tonase: "",
    tujuan: "",
    muatan: "",
    ongkos: 0,
    uang_jalan: 0,
    sumber_uang_jalan: "Keuangan Kendaraan",
    pendapatan: 0,
    keterangan: "",
});

// ===== Urutan tanggal & filter periode (bulan / tahun) =====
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

const tabelRef = ref(null);
const sekarang = new Date();
const filterTahun = ref(sekarang.getFullYear());
const filterBulan = ref(sekarang.getMonth() + 1);
let periodeSudahDiatur = false;

const periodeDari = (tgl) => {
    const s = (tgl || "").toString();
    return { y: parseInt(s.slice(0, 4), 10), m: parseInt(s.slice(5, 7), 10) };
};

const urutkan = (list) =>
    [...list].sort((a, b) => {
        const ta = (a.tanggal || "").toString().slice(0, 10);
        const tb = (b.tanggal || "").toString().slice(0, 10);
        if (ta !== tb) return ta < tb ? -1 : 1;
        return (Number(a.id) || 0) - (Number(b.id) || 0);
    });

watch(
    dataHistory,
    (list) => {
        if (periodeSudahDiatur || !siapTampil.value) return;
        periodeSudahDiatur = true;
        const tanggal = (list || [])
            .map((h) => (h.tanggal || "").toString().slice(0, 10))
            .filter(Boolean)
            .sort();
        if (tanggal.length) {
            const p = periodeDari(tanggal[tanggal.length - 1]);
            if (p.y) {
                filterTahun.value = p.y;
                filterBulan.value = p.m;
            }
        }
    },
    { immediate: true },
);

// ----- Kelola tahun (CRUD) -----
const TAHUN_INI = sekarang.getFullYear();
const listTahun = ref([]);
const showKelolaTahun = ref(false);
const tahunBaru = ref("");

const fetchTahun = async () => {
    try {
        const res = await axios.get("/api/tahun");
        listTahun.value = res.data;
    } catch (e) {
        console.error("Gagal mengambil daftar tahun:", e);
    }
};

const tahunTersedia = computed(() => {
    const s = new Set([filterTahun.value, TAHUN_INI]);
    (listTahun.value || []).forEach((t) => {
        const y = parseInt(t.nama, 10);
        if (y) s.add(y);
    });
    (dataHistory.value || []).forEach((h) => {
        const p = periodeDari(h.tanggal);
        if (p.y) s.add(p.y);
    });
    return [...s].sort((a, b) => b - a);
});

const jumlahTahun = (y) =>
    (dataHistory.value || []).filter((h) => periodeDari(h.tanggal).y === y)
        .length;

const daftarTahunKelola = computed(() =>
    tahunTersedia.value.map((y) => {
        const tersimpan = (listTahun.value || []).find(
            (t) => parseInt(t.nama, 10) === y,
        );
        const jumlah = jumlahTahun(y);
        let alasan = "";
        if (y === TAHUN_INI) alasan = "Tahun berjalan";
        else if (jumlah > 0) alasan = `${jumlah} perjalanan`;
        else if (!tersimpan) alasan = "Otomatis";
        return { nama: String(y), id: tersimpan ? tersimpan.id : null, alasan };
    }),
);

const tahunSaran = computed(() => Math.max(...tahunTersedia.value) + 1);
const tahunSaranSudahAda = computed(() =>
    (listTahun.value || []).some(
        (t) => parseInt(t.nama, 10) === tahunSaran.value,
    ),
);

const tambahTahun = async (nilai) => {
    const teks = String(nilai ?? tahunBaru.value).trim();
    const y = parseInt(teks, 10);
    if (!/^\d{4}$/.test(teks) || y < 2000 || y > 2100) {
        tampilkanNotifikasi("Masukkan tahun 4 angka, misalnya 2027.", "error");
        return;
    }
    if ((listTahun.value || []).some((t) => parseInt(t.nama, 10) === y)) {
        tampilkanNotifikasi(`Tahun ${y} sudah ada di daftar.`, "error");
        return;
    }
    try {
        await axios.post("/api/tahun", { nama: String(y) });
        tahunBaru.value = "";
        await fetchTahun();
        tampilkanNotifikasi(`Tahun ${y} berhasil ditambahkan!`, "success");
    } catch (e) {
        tampilkanNotifikasi(
            "Gagal menambah tahun. Pastikan API tersedia.",
            "error",
        );
    }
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
        tampilkanNotifikasi(`Tahun ${t.nama} berhasil dihapus.`, "success");
    } catch (e) {
        tampilkanNotifikasi("Gagal menghapus tahun.", "error");
    } finally {
        tahunMenghapus.value = null;
    }
};

const jumlahPerBulan = computed(() => {
    const arr = Array(13).fill(0);
    (dataHistory.value || []).forEach((h) => {
        const p = periodeDari(h.tanggal);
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
    urutkan(
        (dataHistory.value || []).filter((h) => {
            const p = periodeDari(h.tanggal);
            return (
                p.y === filterTahun.value &&
                (filterBulan.value === 0 || p.m === filterBulan.value)
            );
        }),
    ),
);

const cari = ref("");
const cocokCari = (h, q) =>
    [
        h.nama_sopir,
        h.nopol,
        h.asal,
        h.tonase,
        h.tujuan,
        h.muatan,
        h.ongkos,
        h.uang_jalan,
        h.sumber_uang_jalan,
        h.pendapatan,
        h.keterangan,
        formatTanggal(h.tanggal),
        formatNumber(h.ongkos),
        formatNumber(h.uang_jalan),
        formatNumber(h.pendapatan),
    ].some((v) => (v ?? "").toString().toLowerCase().includes(q));

const dataTampil = computed(() => {
    const q = cari.value.trim().toLowerCase();
    if (!q) return dataPeriode.value;
    return urutkan((dataHistory.value || []).filter((h) => cocokCari(h, q)));
});

const labelTampil = computed(() =>
    cari.value.trim() ? "semua periode (hasil pencarian)" : labelPeriode.value,
);

const totalTampil = computed(() => {
    const list = dataTampil.value || [];
    const sum = (k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
    return {
        ongkos: sum("ongkos"),
        uj: sum("uang_jalan"),
        pend: sum("pendapatan"),
        tonase: sum("tonase"),
    };
});

const sorotBaris = (id) => {
    const el = tabelRef.value?.querySelector(`tr[data-id="${id}"]`);
    if (!el) return;
    el.scrollIntoView({ behavior: "smooth", block: "center" });
    el.classList.add("row-flash");
    setTimeout(() => el.classList.remove("row-flash"), 2200);
};

// ===== Daftar pilihan: asal, tujuan, muatan =====
const listAsal = ref([]);
const listTujuan = ref([]);
const listMuatan = ref([]);

const kelolaConfig = {
    asal: {
        label: "asal",
        endpoint: "/api/asal",
        list: listAsal,
        field: "asal",
    },
    tujuan: {
        label: "tujuan",
        endpoint: "/api/tujuan",
        list: listTujuan,
        field: "tujuan",
    },
    muatan: {
        label: "muatan",
        endpoint: "/api/muatan",
        list: listMuatan,
        field: "muatan",
    },
};

const kelolaAktif = ref(null);
const namaBaru = ref("");
const editId = ref(null);
const editNama = ref("");

const cfg = computed(() =>
    kelolaAktif.value ? kelolaConfig[kelolaAktif.value] : null,
);
const daftarKelola = computed(() => (cfg.value ? cfg.value.list.value : []));

const muatUlang = async (kunci) => {
    try {
        const res = await axios.get(kelolaConfig[kunci].endpoint);
        kelolaConfig[kunci].list.value = res.data;
    } catch (e) {
        console.error(e);
    }
};

const bukaKelola = (kunci) => {
    kelolaAktif.value = kunci;
    namaBaru.value = "";
    editId.value = null;
};
const tutupKelola = () => {
    kelolaAktif.value = null;
    editId.value = null;
};

const tambahPilihan = async () => {
    const nama = namaBaru.value.trim();
    if (!nama || !cfg.value) return;
    try {
        await axios.post(cfg.value.endpoint, { nama });
        namaBaru.value = "";
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi(
            `Berhasil menambah pilihan ${cfg.value.label}!`,
            "success",
        );
    } catch (e) {
        tampilkanNotifikasi("Gagal menambah, mungkin nama sudah ada!", "error");
    }
};

const mulaiEdit = (item) => {
    editId.value = item.id;
    editNama.value = item.nama;
};

const simpanEdit = async (item) => {
    const nama = editNama.value.trim();
    if (!nama || nama === item.nama) {
        editId.value = null;
        return;
    }
    try {
        await axios.put(`${cfg.value.endpoint}/${item.id}`, { nama });
        if (form.value[cfg.value.field] === item.nama)
            form.value[cfg.value.field] = nama;
        editId.value = null;
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi(
            `Pilihan ${cfg.value.label} berhasil diubah.`,
            "success",
        );
    } catch (e) {
        tampilkanNotifikasi("Gagal mengedit data.", "error");
    }
};

// ----- LOGIKA HAPUS PILIHAN -----
const showConfirmPilihan = ref(false);
const pilihanToDelete = ref(null);

const konfirmasiHapusPilihan = (item) => {
    pilihanToDelete.value = item;
    showConfirmPilihan.value = true;
};

const batalHapusPilihan = () => {
    showConfirmPilihan.value = false;
    pilihanToDelete.value = null;
};

const prosesHapusPilihan = async () => {
    const item = pilihanToDelete.value;
    if (!item || !cfg.value) return;

    showConfirmPilihan.value = false;

    try {
        await axios.delete(`${cfg.value.endpoint}/${item.id}`);
        if (form.value[cfg.value.field] === item.nama)
            form.value[cfg.value.field] = "";
        await muatUlang(kelolaAktif.value);
        tampilkanNotifikasi(
            `Pilihan ${cfg.value.label} berhasil dihapus.`,
            "success",
        );
    } catch (e) {
        tampilkanNotifikasi(
            `Gagal menghapus data pilihan ${cfg.value.label}.`,
            "error",
        );
    } finally {
        pilihanToDelete.value = null;
    }
};

// TARIK DATA BACKGROUND
const fetchData = async (forceRefresh = false) => {
    const idParam = getIdFromRoute();
    if (!idParam) return;

    if (!globalArmadas || !globalHistory || forceRefresh) {
        try {
            const [resArmada, resHistory] = await Promise.all([
                axios.get("/api/armadas"),
                axios.get("/api/history-mobil"),
            ]);
            globalArmadas = resArmada.data;
            globalHistory = resHistory.data;
            daftarArmada.value = globalArmadas;
            semuaHistory.value = globalHistory;

            armadaSekarang.value = getCachedArmada(idParam);
            dataHistory.value = getCachedHistory(idParam);
            siapTampil.value = true;
        } catch (error) {
            console.error("Gagal sinkron data:", error);
        }
    }
};

// DETEKSI KLIK DI SIDEBAR (id armada berganti)
watch(
    () => route.params.id,
    () => {
        const newId = getIdFromRoute();
        if (!pendingFokus) {
            periodeSudahDiatur = false;
            cari.value = "";
        }

        if (globalArmadas) {
            armadaSekarang.value = getCachedArmada(newId);
            dataHistory.value = getCachedHistory(newId);
        }

        terapkanFokus();
        fetchData();
    },
);

const handleArmadaUpdate = () => fetchData(true);

watch(
    [() => form.value.ongkos, () => form.value.uang_jalan],
    ([ongkosBaru, ujBaru]) => {
        form.value.pendapatan =
            (Number(ongkosBaru) || 0) - (Number(ujBaru) || 0);
    },
);

// ===== Kolom wajib isi =====
const aturanWajib = [
    {
        key: "tanggal",
        label: "Tanggal",
        pesan: "Tanggal belum diisi.",
        ok: (f) => !!f.tanggal,
    },
    {
        key: "asal",
        label: "Asal barang",
        pesan: "Pilih asal barang.",
        ok: (f) => !!f.asal,
    },
    {
        key: "tujuan",
        label: "Tujuan barang",
        pesan: "Pilih tujuan barang.",
        ok: (f) => !!f.tujuan,
    },
    {
        key: "muatan",
        label: "Jenis muatan",
        pesan: "Pilih jenis muatan.",
        ok: (f) => !!f.muatan,
    },
    {
        key: "tonase",
        label: "Berat muatan (Kg)",
        pesan: "Isi berat muatan, harus lebih dari 0.",
        ok: (f) => Number(f.tonase) > 0,
    },
    {
        key: "ongkos",
        label: "Ongkos mobil",
        pesan: "Isi ongkos mobil (isi 0 jika tidak ada).",
        ok: (f) => f.ongkos !== "" && f.ongkos != null,
    },
    {
        key: "uang_jalan",
        label: "Uang jalan",
        pesan: "Isi uang jalan (isi 0 jika tidak ada).",
        ok: (f) => f.uang_jalan !== "" && f.uang_jalan != null,
    },
    {
        key: "sumber_uang_jalan",
        label: "Sumber uang jalan",
        pesan: "Pilih sumber uang jalan.",
        ok: (f) => !!f.sumber_uang_jalan,
    },
];

watch(
    () => aturanWajib.map((a) => form.value[a.key]),
    () => {
        aturanWajib.forEach((a) => {
            if (errors.value[a.key] && a.ok(form.value))
                delete errors.value[a.key];
        });
    },
);

const showPeringatan = ref(false);
const daftarKurang = ref([]);
const tombolPeringatan = ref(null);

const tutupPeringatan = async () => {
    showPeringatan.value = false;
    await nextTick();
    const el = document.querySelector(".modal-body .has-error");
    if (el) {
        el.scrollIntoView({ behavior: "smooth", block: "center" });
        el.querySelector("input, select")?.focus({ preventScroll: true });
    }
};

const sopirBerbeda = computed(
    () =>
        (form.value.nama_sopir || "").trim() !==
        (armadaSekarang.value.nama_sopir || "").trim(),
);

// Modal Handlers
const bukaModalTambah = () => {
    isEdit.value = false;
    errors.value = {};
    form.value = {
        id: null,
        tanggal: tanggalHariIni(),
        nama_sopir: armadaSekarang.value.nama_sopir,
        nopol: armadaSekarang.value.plat_nomor,
        asal: "",
        tonase: "",
        tujuan: "",
        muatan: "",
        ongkos: "",
        uang_jalan: "",
        sumber_uang_jalan: "Keuangan Kendaraan",
        pendapatan: 0,
        keterangan: "",
    };
    showPeringatan.value = false;
    showModal.value = true;
};
const bukaModalEdit = (item) => {
    isEdit.value = true;
    errors.value = {};
    // Angka dari API bisa berupa string desimal ("150000.00"); dinormalkan agar
    // tampilan ribuan dan perhitungan pendapatan tidak rusak.
    form.value = {
        ...item,
        tanggal: (item.tanggal || "").toString().slice(0, 10),
        tonase: Number(item.tonase) || 0,
        ongkos: Number(item.ongkos) || 0,
        uang_jalan: Number(item.uang_jalan) || 0,
        pendapatan: (Number(item.ongkos) || 0) - (Number(item.uang_jalan) || 0),
    };
    showModal.value = true;
};
const tutupModal = () => {
    showModal.value = false;
};

const simpanData = async () => {
    const kurang = aturanWajib.filter((a) => !a.ok(form.value));
    const e = {};
    kurang.forEach((a) => {
        e[a.key] = a.pesan;
    });
    errors.value = e;
    if (kurang.length) {
        daftarKurang.value = kurang.map((a) => a.label);
        showPeringatan.value = true;
        await nextTick();
        tombolPeringatan.value?.focus();
        return;
    }

    if (!(form.value.nama_sopir || "").trim())
        form.value.nama_sopir = armadaSekarang.value.nama_sopir;
    form.value.tonase = Number(form.value.tonase) || 0;
    form.value.ongkos = Number(form.value.ongkos) || 0;
    form.value.uang_jalan = Number(form.value.uang_jalan) || 0;
    form.value.pendapatan = form.value.ongkos - form.value.uang_jalan;

    try {
        if (isEdit.value) {
            await axios.put(`/api/history-mobil/${form.value.id}`, form.value);
            tampilkanNotifikasi(
                "Data perjalanan berhasil diperbarui!",
                "success",
            );
        } else {
            await axios.post("/api/history-mobil", form.value);
            tampilkanNotifikasi(
                "Data perjalanan baru berhasil ditambahkan!",
                "success",
            );
        }

        const baruDitambah = !isEdit.value;
        const idEdit = form.value.id;
        const p = periodeDari(form.value.tanggal);
        tutupModal();

        // Kosongkan pencarian tabel agar baris yang baru disimpan pasti terlihat
        cari.value = "";
        if (p.y) {
            filterTahun.value = p.y;
            filterBulan.value = p.m;
        }
        await fetchData(true);
        await nextTick();

        const idSorot = baruDitambah
            ? dataPeriode.value.reduce(
                  (mx, h) => Math.max(mx, Number(h.id) || 0),
                  0,
              )
            : idEdit;
        if (idSorot) sorotBaris(idSorot);
    } catch (error) {
        tampilkanNotifikasi(
            "Terjadi kesalahan saat menyimpan data perjalanan.",
            "error",
        );
        console.error(error);
    }
};

// Formatter & Computed Rupiah
const formatRupiah = (angka) =>
    new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(angka || 0);
const formatTanggal = (tgl) => {
    if (!tgl) return "-";
    // Ambil hanya bagian tanggal (YYYY-MM-DD) supaya aman jika API mengirim jam
    const split = tgl.toString().slice(0, 10).split("-");
    return split.length < 3 ? tgl : `${split[2]}/${split[1]}/${split[0]}`;
};
// Tanggal hari ini menurut jam perangkat (bukan UTC), format YYYY-MM-DD
const tanggalHariIni = () => {
    const d = new Date();
    const p = (n) => String(n).padStart(2, "0");
    return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}`;
};

// Tampilan tanggal di formulir: "Kamis, 5 November 2026"
const labelTanggalForm = computed(() => {
    const t = (form.value.tanggal || "").toString().slice(0, 10);
    const [y, m, d] = t.split("-").map(Number);
    if (!y || !m || !d) return "";
    return new Intl.DateTimeFormat("id-ID", {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric",
    }).format(new Date(y, m - 1, d));
});
const formatNumber = (num) =>
    num == null || num === ""
        ? ""
        : num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
const parseNumber = (str) => {
    if (!str) return 0;
    return parseInt(str.toString().replace(/[^0-9]/g, ""), 10) || 0;
};

// Ongkos & uang jalan diperlakukan sama: kosong tetap "" agar validasi "wajib diisi" bekerja
const ongkosDisplay = computed({
    get: () => formatNumber(form.value.ongkos),
    set: (val) => {
        form.value.ongkos = val === "" || val == null ? "" : parseNumber(val);
    },
});

const uangJalanDisplay = computed({
    get: () => formatNumber(form.value.uang_jalan),
    set: (val) => {
        form.value.uang_jalan =
            val === "" || val == null ? "" : parseNumber(val);
    },
});

const pendapatanDisplay = computed(() => formatNumber(form.value.pendapatan));

const ringkas = computed(() => {
    const list = dataPeriode.value || [];
    const sum = (k) => list.reduce((a, i) => a + (Number(i[k]) || 0), 0);
    return {
        trip: list.length,
        ongkos: sum("ongkos"),
        uj: sum("uang_jalan"),
        pend: sum("pendapatan"),
    };
});

// ===== Pencarian supir / plat =====
const searchQuery = ref("");
const searchOpen = ref(false);
const activeIndex = ref(0);
const searchRef = ref(null);
const searchInput = ref(null);

const normal = (v) => (v || "").toString().toLowerCase().replace(/\s+/g, "");

const hasilCari = computed(() => {
    const q = normal(searchQuery.value);
    if (!q) return [];
    return (daftarArmada.value || [])
        .filter(
            (a) =>
                normal(a.nama_sopir).includes(q) ||
                normal(a.plat_nomor).includes(q),
        )
        .slice(0, 8);
});

const pecah = (text) => {
    const t = (text || "").toString();
    const q = searchQuery.value.trim().toLowerCase();
    const i = q ? t.toLowerCase().indexOf(q) : -1;
    if (i < 0) return [{ t, hit: false }];
    return [
        { t: t.slice(0, i), hit: false },
        { t: t.slice(i, i + q.length), hit: true },
        { t: t.slice(i + q.length), hit: false },
    ].filter((p) => p.t);
};

const tutupSearch = () => {
    searchOpen.value = false;
};
const bersihkanSearch = () => {
    searchQuery.value = "";
    activeIndex.value = 0;
    searchInput.value?.focus();
};

const jumlahHasilCari = () => hasilCari.value.length + hasilRekam.value.length;
const geserPilihan = (arah) => {
    const n = jumlahHasilCari();
    if (!n) return;
    activeIndex.value = (activeIndex.value + arah + n) % n;
};
const pilihDenganEnter = () => {
    const i = activeIndex.value;
    if (i < hasilCari.value.length) {
        pilihArmada(hasilCari.value[i]);
        return;
    }
    const h = hasilRekam.value[i - hasilCari.value.length];
    if (h) fokusRekam(h);
};

// Pindah armada: tetap di halaman yang sama, hanya id yang berganti
const navigasiKeArmada = (id) =>
    router.push({ name: route.name, params: { ...route.params, id } });

const pilihArmada = (a) => {
    if (!a.id) return;
    searchQuery.value = "";
    searchOpen.value = false;
    searchInput.value?.blur();
    navigasiKeArmada(a.id);
};

const hasilRekamSemua = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return [];
    return (semuaHistory.value || [])
        .filter((h) => cocokCari(h, q))
        .sort((a, b) =>
            (b.tanggal || "")
                .toString()
                .localeCompare((a.tanggal || "").toString()),
        );
});
const totalRekam = computed(() => hasilRekamSemua.value.length);
const hasilRekam = computed(() => hasilRekamSemua.value.slice(0, 30));

const namaArmadaDari = (plat) => {
    const a = (daftarArmada.value || []).find(
        (x) =>
            (x.plat_nomor || "").trim().toLowerCase() ===
            (plat || "").trim().toLowerCase(),
    );
    return a ? a.nama_armada : "";
};

let pendingFokus = null;
const terapkanFokus = () => {
    if (!pendingFokus) return;
    const f = pendingFokus;
    pendingFokus = null;
    filterTahun.value = f.y;
    filterBulan.value = f.m;
    periodeSudahDiatur = true;
    cari.value = "";
    nextTick(() => nextTick(() => sorotBaris(f.id)));
};

const fokusRekam = (h) => {
    const plat = (h.nopol || "").trim().toLowerCase();
    const arm = (daftarArmada.value || []).find(
        (x) => (x.plat_nomor || "").trim().toLowerCase() === plat,
    );
    if (!arm) return;
    const p = periodeDari(h.tanggal);
    searchQuery.value = "";
    searchOpen.value = false;
    searchInput.value?.blur();
    pendingFokus = { id: h.id, y: p.y, m: p.m };
    if (String(arm.id) === String(armadaSekarang.value.id)) {
        terapkanFokus();
        return;
    }
    navigasiKeArmada(arm.id);
};

const klikLuarSearch = (e) => {
    if (searchRef.value && !searchRef.value.contains(e.target))
        searchOpen.value = false;
};
const pintasanKeyboard = (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
        e.preventDefault();
        searchInput.value?.focus();
        return;
    }
    if (e.key === "Escape") {
        if (showConfirmPilihan.value) batalHapusPilihan();
        else if (showConfirmTahun.value) batalHapusTahun();
        else if (showPeringatan.value) tutupPeringatan();
        else if (kelolaAktif.value) tutupKelola();
        else if (showKelolaTahun.value) showKelolaTahun.value = false;
        else if (showModal.value) tutupModal();
        else if (showConfirmModal.value) batalHapus();
    }
};

// ===== Siklus hidup =====
onMounted(() => {
    fetchData();
    muatUlang("asal");
    muatUlang("tujuan");
    muatUlang("muatan");
    fetchTahun();
    window.addEventListener("armadaUpdated", handleArmadaUpdate);
    document.addEventListener("mousedown", klikLuarSearch);
    window.addEventListener("keydown", pintasanKeyboard);
});
onUnmounted(() => {
    if (toastTimeout) clearTimeout(toastTimeout);
    window.removeEventListener("armadaUpdated", handleArmadaUpdate);
    document.removeEventListener("mousedown", klikLuarSearch);
    window.removeEventListener("keydown", pintasanKeyboard);
});
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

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
    --money-out: #be123c;
    /* uang jalan */
    --money-in: #15803d;
    /* pendapatan */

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
    /* pas dengan lebar sidebar 260px */
    box-sizing: border-box;
    overflow-x: hidden;
}

.ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

/* Header */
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

/* ===== Ringkasan (kartu atas) ===== */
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
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    border-left: 4px solid var(--brand);
}

.stat-label {
    color: var(--muted);
    font-size: 0.8rem;
    font-weight: 600;
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    color: var(--ink);
}

/* ===== Kartu utama (History) ===== */
.main-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 26px 26px 22px;
    box-shadow:
        0 1px 2px rgba(15, 23, 42, 0.04),
        0 10px 30px -18px rgba(30, 58, 138, 0.25);
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
    box-sizing: border-box;
    overflow: hidden;
}

/* Judul & tombol */
.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--line-soft);
}

.title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
    flex-wrap: wrap;
}

.title-row h2 {
    margin: 0;
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ink);
}

.badge-blue {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--surface-alt);
    color: var(--ink-soft);
    border: 1px solid var(--line);
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge-blue .ico {
    color: var(--brand);
}

.subtitle {
    margin: 0;
    color: var(--muted);
    font-size: 0.9rem;
    line-height: 1.5;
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
    font-size: 0.88rem;
    cursor: pointer;
    font-family: inherit;
    transition:
        background-color 0.15s ease,
        box-shadow 0.15s ease;
}

.btn-primary {
    background-color: var(--brand);
    color: #fff;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.3);
}

.btn-primary:hover {
    background-color: var(--brand-dark);
}

.btn-secondary {
    background-color: #fff;
    color: var(--ink-soft);
    border: 1px solid #cbd5e1;
}

.btn-secondary:hover {
    background-color: var(--surface-alt);
}

.btn-primary:focus-visible,
.btn-secondary:focus-visible,
.btn-edit-sm:focus-visible,
.btn-delete-sm:focus-visible,
.btn-plain-sm:focus-visible,
.btn-manage:focus-visible,
.link-btn:focus-visible,
.close-btn:focus-visible,
.btn-danger:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

.btn-danger:focus-visible {
    outline: 2px solid #ef4444;
}

/* ===== Filter periode ===== */
.filter-bar {
    display: flex;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
}

.filter-year label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 0.78rem;
    color: var(--muted);
}

.filter-year select {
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

.filter-year select:hover {
    border-color: #93c5fd;
}

.filter-year select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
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

.btn-manage {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0 12px;
    border-radius: 10px;
    cursor: pointer;
    background: #fff;
    color: var(--brand-dark);
    border: 1px solid var(--brand-line);
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 700;
    white-space: nowrap;
    transition: background-color 0.15s ease;
}

.btn-manage:hover {
    background: var(--brand-soft);
}

/* Pilihan bulan berbentuk segmen */
.month-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    flex: 1;
    min-width: 0;
    background: var(--surface-alt);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 4px;
}

.month-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 9px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--ink-soft);
    cursor: pointer;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    transition:
        background-color 0.15s ease,
        color 0.15s ease;
}

.month-chip:hover {
    background: #fff;
    border-color: var(--line);
}

.month-chip.empty {
    color: #94a3b8;
}

.month-chip.active {
    background: var(--brand);
    color: #fff;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.3);
}

.month-chip:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

.chip-count {
    min-width: 18px;
    padding: 0 6px;
    border-radius: 999px;
    background: var(--brand-soft);
    color: var(--brand-dark);
    font-size: 0.7rem;
    font-weight: 700;
    text-align: center;
    line-height: 18px;
}

.month-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.25);
    color: #fff;
}

.filter-info {
    margin: -6px 0 0;
    font-size: 0.82rem;
    color: var(--muted);
    line-height: 1.5;
}

.filter-info strong {
    color: var(--ink);
}

/* ===== Tabel ===== */
.table-wrapper {
    border: 1px solid var(--line);
    border-radius: 12px;
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    background: #fff;
}

.table-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: var(--surface-alt);
    color: var(--ink);
    padding: 12px 18px;
    border-bottom: 1px solid var(--line);
    font-size: 0.86rem;
    font-weight: 700;
}

.table-title-text {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.table-title-text .ico {
    color: var(--brand);
}

.table-count {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--muted);
    background: #fff;
    border: 1px solid var(--line);
    padding: 3px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

.table-responsive {
    width: 100%;
    max-width: 100%;
    display: block;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: var(--surface-alt);
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 8px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.history-table {
    width: 100%;
    min-width: 1800px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.history-table thead th {
    background: #fff;
    color: var(--muted);
    font-size: 0.74rem;
    font-weight: 700;
    padding: 11px 18px;
    border-bottom: 1px solid var(--line);
    white-space: nowrap;
}

.history-table td {
    padding: 13px 18px;
    border-bottom: 1px solid var(--line-soft);
    font-size: 0.87rem;
    vertical-align: middle;
    white-space: nowrap;
    background: #fff;
    color: var(--ink-soft);
}

.history-table tbody tr:hover td {
    background-color: var(--surface-alt);
}

.history-table tbody tr:last-child td {
    border-bottom: none;
}

.num {
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.history-table thead th.num {
    text-align: right;
}

.sticky-col {
    position: sticky;
    right: 0;
    box-shadow: -8px 0 8px -8px rgba(15, 23, 42, 0.12);
}

.history-table thead th.sticky-col {
    background: #fff;
}

.history-table tbody tr:hover td.sticky-col {
    background-color: var(--surface-alt);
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
    color: var(--brand-dark);
    font-weight: 600;
}

.col-sumber {
    color: var(--ink-soft);
    font-weight: 600;
}

/* Uang jalan & pendapatan: warna teks saja, tanpa latar */
.text-orange,
.history-table tbody td.text-orange,
.history-table tfoot td.text-orange {
    color: var(--money-out) !important;
    font-weight: 700;
    background: transparent !important;
}

.text-green,
.history-table tbody td.text-green,
.history-table tfoot td.text-green {
    color: var(--money-in) !important;
    font-weight: 700;
    background: transparent !important;
}

.history-table tbody tr:hover td.text-orange,
.history-table tbody tr:hover td.text-green {
    background: var(--surface-alt) !important;
}

.badge-nopol {
    border: 1px solid var(--brand-line);
    padding: 3px 9px;
    border-radius: 6px;
    background: var(--brand-soft);
    color: var(--brand-deep);
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
}

.chip {
    background: var(--surface-alt);
    color: var(--ink-soft);
    border: 1px solid var(--line);
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
}

.empty-state {
    text-align: center;
    padding: 36px 20px !important;
    color: var(--muted);
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 6px;
}

.btn-edit-sm,
.btn-delete-sm,
.btn-plain-sm {
    border: none;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.78rem;
    font-family: inherit;
    transition: background-color 0.15s ease;
    white-space: nowrap;
}

.btn-edit-sm {
    background: var(--brand-soft);
    color: var(--brand-dark);
}

.btn-edit-sm:hover {
    background: #dbeafe;
}

.btn-delete-sm {
    background: #fff1f2;
    color: var(--money-out);
}

.btn-delete-sm:hover {
    background: #ffe4e6;
}

.btn-plain-sm {
    background: var(--line-soft);
    color: var(--ink-soft);
}

.btn-plain-sm:hover {
    background: var(--line);
}

/* Baris total */
.history-table tfoot td {
    padding: 13px 18px;
    background: var(--surface-alt) !important;
    border-top: 1px solid #cbd5e1;
    font-size: 0.87rem;
    font-weight: 800;
    color: var(--ink);
    white-space: nowrap;
}

.tfoot-label {
    text-align: right;
}

/* Catatan bawah */
.footer-note {
    background: var(--surface-alt);
    padding: 12px 16px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8rem;
    color: var(--muted);
    border: 1px solid var(--line);
}

.footer-note .ico {
    color: var(--brand);
}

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
    font-family: "Plus Jakarta Sans", sans-serif;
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
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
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
    font-weight: 800;
    font-size: 0.9rem;
    color: #0f1c35;
    margin-bottom: 2px;
}

.toast-message {
    font-size: 0.82rem;
    color: #64748b;
    line-height: 1.4;
}

.toast-close {
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    display: flex;
    align-items: center;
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

/* Animasi Masuk/Keluar Toast */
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

/* ===== Modal Umum & Overlay ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(3px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    padding: 16px;
    box-sizing: border-box;
}

.overlay-top {
    z-index: 1100;
}

.modal-content {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 28px 70px -14px rgba(15, 23, 42, 0.4);
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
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

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 20px 26px;
    background: var(--surface-alt);
    border-bottom: 1px solid var(--line);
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
    background: var(--brand);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.5);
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
    color: var(--ink);
}

.modal-sub {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: var(--muted);
}

.close-btn {
    background: none;
    border: none;
    font-size: 1.6rem;
    line-height: 1;
    cursor: pointer;
    color: var(--muted);
    border-radius: 8px;
    padding: 2px 10px;
}

.close-btn:hover {
    background: var(--line-soft);
    color: var(--ink);
}

.modal-body {
    padding: 22px 26px 8px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* ===== Modal Hapus (Desain Baru) ===== */
.confirm-modal {
    width: 420px;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
}

.header-confirm {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px 28px;
    background: #f5f9ff;
    border-bottom: 1px solid #bfdbfe;
}

.icon-confirm {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #2563eb;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.4);
    flex-shrink: 0;
}

.icon-confirm svg {
    width: 24px;
    height: 24px;
}

.title-confirm {
    margin: 0 0 6px 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
}

.sub-confirm {
    margin: 0;
    font-size: 0.85rem;
    color: #ef4444;
}

.body-confirm {
    padding: 32px 28px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
    background: #fff;
}

.text-confirm {
    font-size: 0.95rem;
    color: #475569;
    line-height: 1.6;
    margin: 0;
    font-weight: 500;
}

.actions-confirm {
    padding: 18px 28px;
    display: flex;
    justify-content: center;
    gap: 14px;
    background: #fff;
}

.btn-cancel {
    background-color: #fff;
    color: #334155;
    border: 1px solid #cbd5e1;
    padding: 10px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-family: inherit;
    font-size: 0.92rem;
    transition: background-color 0.15s ease;
}

.btn-cancel:hover {
    background-color: #f1f5f9;
}

.btn-cancel:focus-visible {
    outline: 2px solid #2563eb;
    outline-offset: 2px;
}

.btn-danger {
    background-color: #ef4444;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 700;
    font-family: inherit;
    font-size: 0.92rem;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35);
    transition: background-color 0.15s ease;
}

.btn-danger:hover {
    background-color: #dc2626;
}

.btn-danger:focus-visible {
    outline: 2px solid #ef4444;
    outline-offset: 2px;
}

/* ==================================== */

.form-section {
    display: flex;
    flex-direction: column;
    gap: 14px;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 16px 18px 18px;
    background: #fff;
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
    background: var(--brand-soft);
    color: var(--brand);
    border: 1px solid var(--brand-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.section-ico .ico {
    width: 18px;
    height: 18px;
}

.section-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--ink);
    letter-spacing: -0.01em;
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

.form-group input,
.form-group select {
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

.form-group input:hover,
.form-group select:hover {
    border-color: #93c5fd;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.input-locked {
    background: var(--line-soft) !important;
    color: var(--muted) !important;
    cursor: not-allowed;
}

.field-hint {
    margin: 6px 0 0;
    font-size: 0.76rem;
    color: var(--muted);
    line-height: 1.4;
}

.hint-warn {
    color: #b45309;
}

.field-error {
    margin: 6px 0 0;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--money-out);
}

.has-error input,
.has-error select {
    border-color: #f43f5e;
    background: #fff8f9;
}

.has-error input:focus,
.has-error select:focus {
    box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18);
    border-color: #f43f5e;
}

.has-error .input-rp {
    border-color: #f43f5e;
    background: #fff8f9;
}

.has-error .input-rp:focus-within {
    border-color: #f43f5e;
    box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.18);
}

.has-error .rp-text,
.has-error .suffix-text {
    background: #ffe4e6;
    color: var(--money-out);
    border-color: #fecdd3;
}

.link-btn {
    background: none;
    border: none;
    padding: 0;
    margin-left: 4px;
    font: inherit;
    font-weight: 700;
    color: var(--brand-dark);
    cursor: pointer;
    text-decoration: underline;
    text-underline-offset: 2px;
}

/* Rute: asal -> tujuan */
.route-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
    gap: 0 12px;
    align-items: start;
}

.route-arrow {
    margin-top: 30px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--brand-soft);
    color: var(--brand);
    border: 1px solid var(--brand-line);
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Input dengan awalan Rp / akhiran Kg */
.input-rp {
    display: flex;
    align-items: center;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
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
    background-color: var(--surface-alt);
    padding: 10px 14px;
    color: var(--ink-soft);
    font-weight: 700;
    border-right: 1px solid var(--line);
    font-size: 0.88rem;
}

.suffix-text {
    background-color: var(--surface-alt);
    padding: 10px 14px;
    color: var(--ink-soft);
    font-weight: 700;
    border-left: 1px solid var(--line);
    font-size: 0.88rem;
}

.input-rp input {
    border: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    width: 100%;
    padding: 10px 14px !important;
    outline: none;
    font-weight: 700;
    color: var(--ink);
    font-size: 0.95rem;
    font-variant-numeric: tabular-nums;
}

/* Kartu hasil pendapatan */
.result-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    background: var(--surface-alt);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 14px 16px;
}

.result-label {
    display: block;
    font-weight: 800;
    font-size: 0.92rem;
    color: var(--ink);
}

.result-hint {
    display: block;
    font-size: 0.78rem;
    color: var(--muted);
    margin-top: 2px;
}

.input-readonly-wrapper {
    background-color: #fff;
    border-color: var(--line);
    min-width: 220px;
}

.input-readonly-wrapper:hover {
    border-color: var(--line);
}

.input-readonly {
    background-color: transparent !important;
    color: var(--money-in) !important;
    font-size: 1.1rem !important;
}

.result-card.is-negative {
    background: #fff1f2;
    border-color: #fecdd3;
}

.result-card.is-negative .result-label {
    color: var(--money-out);
}

.result-card.is-negative .result-hint {
    color: var(--money-out);
}

.result-card.is-negative .input-readonly {
    color: var(--money-out) !important;
}

.result-card.is-negative .input-readonly-wrapper {
    border-color: #fecdd3;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
    padding: 16px 26px;
    border-top: 1px solid var(--line);
    background: #fff;
}

.actions-note {
    margin-right: auto;
    font-size: 0.78rem;
    color: var(--muted);
}

/* ===== Kelola pilihan ===== */
.kelola-body {
    padding: 20px 26px 4px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.kelola-add {
    display: flex;
    gap: 8px;
}

.kelola-add input,
.kelola-edit-input {
    flex: 1;
    min-width: 0;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 0.9rem;
    color: var(--ink);
}

.kelola-add input:focus,
.kelola-edit-input:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.kelola-list {
    list-style: none;
    margin: 0;
    padding: 0;
    border: 1px solid var(--line);
    border-radius: 12px;
    max-height: 280px;
    overflow-y: auto;
}

.kelola-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-bottom: 1px solid var(--line-soft);
}

.kelola-item:last-child {
    border-bottom: none;
}

.kelola-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--ink);
    overflow-wrap: anywhere;
}

.kelola-actions {
    display: flex;
    gap: 6px;
    flex-shrink: 0;
}

.kelola-empty {
    padding: 22px 14px;
    text-align: center;
    font-size: 0.85rem;
    color: var(--muted);
}

/* ===== Pencarian ===== */
.search-box {
    position: relative;
    width: 380px;
    max-width: 100%;
}

.search-field {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 0 12px;
    height: 44px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}

.search-field:hover {
    border-color: #93c5fd;
}

.search-field.is-focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.search-ico {
    width: 18px;
    height: 18px;
    color: var(--brand);
}

.search-field input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.9rem;
    color: var(--ink);
    height: 100%;
}

.search-field input::placeholder {
    color: #94a3b8;
}

.search-kbd {
    font-family: inherit;
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--muted);
    background: var(--surface-alt);
    border: 1px solid var(--line);
    border-radius: 6px;
    padding: 2px 7px;
    white-space: nowrap;
}

.search-clear {
    border: none;
    background: var(--line-soft);
    color: var(--ink-soft);
    width: 22px;
    height: 22px;
    border-radius: 50%;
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

.search-clear:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

.search-results {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    right: 0;
    z-index: 50;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 6px;
    box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.25);
    max-height: 340px;
    overflow-y: auto;
}

.search-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: left;
    background: transparent;
    border: none;
    border-radius: 9px;
    padding: 9px 10px;
    cursor: pointer;
    font-family: inherit;
}

.search-item.active {
    background: var(--brand-soft);
}

.search-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--brand);
    color: #fff;
    font-weight: 700;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.search-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 1px;
}

.search-name {
    font-weight: 700;
    font-size: 0.88rem;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.search-meta {
    font-size: 0.78rem;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.search-item mark,
.search-results mark {
    background: #dbeafe;
    color: var(--brand-deep);
    border-radius: 3px;
    padding: 0 1px;
}

.search-empty {
    padding: 18px 12px;
    text-align: center;
    font-size: 0.85rem;
    color: var(--muted);
}

/* ===== Pop up data belum lengkap ===== */
.overlay-alert {
    z-index: 1200;
}

.alert-modal {
    width: 420px;
    max-width: 95vw;
}

.alert-body {
    padding: 28px 26px 8px;
    text-align: center;
    overflow-y: auto;
}

.alert-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    margin: 0 auto 14px;
    background: #fff1f2;
    color: var(--money-out);
    border: 1px solid #fecdd3;
    display: flex;
    align-items: center;
    justify-content: center;
}

.alert-icon .ico {
    width: 26px;
    height: 26px;
}

.alert-body h3 {
    margin: 0 0 6px;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--ink);
}

.alert-desc {
    margin: 0 0 14px;
    font-size: 0.88rem;
    color: var(--muted);
    line-height: 1.5;
}

.alert-list {
    list-style: none;
    margin: 0 0 8px;
    padding: 12px 14px;
    text-align: left;
    background: #fff8f9;
    border: 1px solid #fecdd3;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.alert-list li {
    position: relative;
    padding-left: 20px;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--ink);
}

.alert-list li::before {
    content: "";
    position: absolute;
    left: 4px;
    top: 7px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #f43f5e;
}

.alert-actions {
    justify-content: center;
    border-top: none;
    margin-top: 0;
    padding-top: 12px;
}

.alert-actions .btn-primary {
    width: 100%;
}

/* Kelola tahun */
.tahun-alasan {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--muted);
    white-space: nowrap;
}

.chip-aktif {
    margin-left: 8px;
    font-size: 0.7rem;
}

.tahun-note {
    margin: 0;
    font-size: 0.78rem;
    color: var(--muted);
    line-height: 1.5;
}

/* Sorotan sebentar pada baris yang baru disimpan.
   Memakai inset box-shadow (bukan background) karena background sel tabel
   dikunci "transparent !important" sehingga animasi background tidak terlihat. */
@keyframes flash-row {
    from {
        box-shadow: inset 0 0 0 999px rgba(99, 102, 241, 0.28);
    }

    to {
        box-shadow: inset 0 0 0 999px rgba(99, 102, 241, 0);
    }
}

.row-flash td {
    animation: flash-row 2s ease-out;
}

@media (prefers-reduced-motion: reduce) {
    .row-flash td,
    .modal-content {
        animation: none;
    }
}

/* ===== Kartu ringkasan: ikon + latar ===== */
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

/* Total perjalanan = biru muda */
.stats-grid .stat-card:first-child {
    background: #eef4ff;
    border-color: #93c5fd;
    border-left-color: var(--brand);
}

.stats-grid .stat-card:first-child .card-ico {
    background: #dbeafe;
    color: var(--brand-dark);
}

/* Total ongkos mobil = biru tua, teks putih */
.stats-grid .stat-card:nth-child(2) {
    background: var(--brand-dark);
    border-color: var(--brand-dark);
    border-left-color: var(--brand-deep);
    box-shadow: 0 8px 24px -12px rgba(29, 78, 216, 0.6);
}

.stats-grid .stat-card:nth-child(2) .stat-label {
    color: rgba(255, 255, 255, 0.85);
}

.stats-grid .stat-card:nth-child(2) .stat-value {
    color: #fff;
}

/* Total uang jalan = merah, teks putih */
.stats-grid .stat-card.stat-amber {
    background: #dc2626;
    border-color: #dc2626;
    border-left-color: #b91c1c;
    box-shadow: 0 8px 24px -12px rgba(220, 38, 38, 0.6);
}

.stats-grid .stat-card.stat-amber .stat-label {
    color: rgba(255, 255, 255, 0.85);
}

.stats-grid .stat-card.stat-amber .stat-value {
    color: #fff;
}

/* Total pendapatan = hijau, teks putih */
.stats-grid .stat-card.stat-green {
    background: #15803d;
    border-color: #15803d;
    border-left-color: #166534;
    box-shadow: 0 8px 24px -12px rgba(21, 128, 61, 0.6);
}

.stats-grid .stat-card.stat-green .stat-label {
    color: rgba(255, 255, 255, 0.85);
}

.stats-grid .stat-card.stat-green .stat-value {
    color: #fff;
}

.stats-grid .stat-card:nth-child(2) .card-ico,
.stats-grid .stat-card.stat-amber .card-ico,
.stats-grid .stat-card.stat-green .card-ico {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}

/* Responsif */
@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .page-container {
        padding: 18px 14px 32px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .search-box {
        width: 100%;
    }

    .search-kbd {
        display: none;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .span-2 {
        grid-column: auto;
    }

    .route-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .route-arrow {
        display: none;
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

    .input-readonly-wrapper {
        min-width: 0;
        width: 100%;
    }

    .actions-note {
        display: none;
    }

    .main-card {
        padding: 18px 14px;
    }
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

.filter-year label {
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
}

.month-chip.empty {
    color: #94a3b8;
    background: #f8fafc;
}

.month-chip.empty .chip-count {
    background: #e2e8f0;
    color: #64748b;
}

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

.history-table thead th:last-child {
    border-right: none;
}

.history-table thead th:nth-child(9) {
    color: #1d4ed8;
}

/* Ongkos mobil */
.history-table thead th:nth-child(10) {
    color: #dc2626;
}

/* Uang jalan */
.history-table thead th:nth-child(12) {
    color: #16a34a;
}

/* Pendapatan */

/* Garis pembatas sel (kolom dan baris) */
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

/* Isi tabel: tanpa background merah/hijau, pakai zebra biru muda */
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

.history-table tbody td.sticky-col {
    background: #ffffff !important;
}

.history-table tbody tr:nth-child(even) td.sticky-col {
    background: #f5f9ff !important;
}

.history-table tbody tr:hover td.sticky-col {
    background: #e8f1ff !important;
}

/* Warna teks tetap dipertahankan, hanya latarnya yang dihapus */
.history-table tbody td.text-orange {
    color: #dc2626;
    font-weight: 800;
}

.history-table tbody td.text-green {
    color: #16a34a;
    font-weight: 800;
}

/* Warna isi kolom lain agar lebih berwarna */
.link-blue {
    color: #1d4ed8;
}

.chip {
    background: #ccfbf1;
    color: #0f766e;
    border: 1px solid #99f6e4;
}

.badge-nopol {
    background: #dbeafe;
    border-color: #93c5fd;
    color: #1e3a8a;
}

.history-table tbody td.col-sumber {
    color: #3730a3;
    font-weight: 700;
}

.history-table tbody td.font-bold.num:nth-child(9) {
    color: #1d4ed8;
}

.history-table tbody td.text-gray {
    color: #64748b;
}

/* Baris total */
.history-table tfoot td {
    background: #dbeafe !important;
    border-top: 2px solid #60a5fa;
    color: #1e3a8a;
}

.history-table tfoot td:nth-child(10) {
    color: #dc2626 !important;
}

.history-table tfoot td:nth-child(12) {
    color: #15803d !important;
}

/* Tombol aksi lebih berwarna */
.btn-edit-sm {
    background: #dbeafe;
    color: #1d4ed8;
}

.btn-edit-sm:hover {
    background: #bfdbfe;
}

.btn-delete-sm {
    background: #fee2e2;
    color: #b91c1c;
}

.btn-delete-sm:hover {
    background: #fecaca;
}

/* Catatan bawah */
.footer-note {
    background: #e0edff;
    border: 1.5px solid #93c5fd;
}

/* ===== RATA TENGAH SELURUH KOLOM TABEL + ASAL & TUJUAN TEBAL ===== */
.history-table th,
.history-table td {
    text-align: center !important;
}

.history-table tbody td.sticky-col {
    text-align: center !important;
}

.action-buttons {
    justify-content: center;
}

/* Asal (kolom ke-5) dan Tujuan (kolom ke-7) dibuat tebal */
.history-table tbody td:nth-child(5),
.history-table tbody td:nth-child(7) {
    font-weight: 800;
    color: var(--ink);
}

/* ===== IKON HISTORY: LEBIH BESAR & KONTRAS ===== */

.stats-grid .card-head {
    gap: 12px;
}

.stats-grid .card-ico {
    width: 36px !important;
    height: 36px !important;
    border-radius: 14px !important;
    box-shadow: 0 3px 8px -3px rgba(15, 23, 42, 0.35);
}

.stats-grid .card-ico svg {
    width: 26px !important;
    height: 26px !important;
    stroke-width: 2.4 !important;
}

/* Kartu 1 (biru muda): ikon biru solid */
.stats-grid .stat-card:nth-child(1) .card-ico {
    background: #1d4ed8 !important;
    color: #ffffff !important;
}

/* Kartu 2 (biru tua): ikon biru di kotak putih */
.stats-grid .stat-card:nth-child(2) .card-ico {
    background: #ffffff !important;
    color: #1d4ed8 !important;
}

/* Kartu 3 (merah): ikon merah di kotak putih */
.stats-grid .stat-card.stat-amber .card-ico {
    background: #ffffff !important;
    color: #dc2626 !important;
}

/* Kartu 4 (hijau): ikon hijau di kotak putih */
.stats-grid .stat-card.stat-green .card-ico {
    background: #ffffff !important;
    color: #15803d !important;
}

.stats-grid .stat-card .stat-label {
    font-size: 1.15rem;
}

.stats-grid .stat-card .stat-value {
    font-size: 1.4rem;
}

/* Ikon judul tabel: kotak putih dengan ikon biru tua */
.table-title-text {
    gap: 10px;
    font-size: 0.95rem;
}

.table-title-text .ico {
    width: 30px !important;
    height: 30px !important;
    padding: 6px;
    border-radius: 9px;
    background: #ffffff;
    color: #1d4ed8 !important;
    box-sizing: border-box;
    stroke-width: 2.4;
}

/* Badge sopir tetap: ikon di lingkaran biru solid */
.badge-blue {
    background: #dbeafe !important;
    color: #1e3a8a !important;
    border: 1px solid #93c5fd !important;
    font-size: 0.88rem !important;
    padding: 6px 14px 6px 6px !important;
}

.badge-blue .ico {
    width: 26px !important;
    height: 26px !important;
    padding: 5px;
    border-radius: 50%;
    background: #1d4ed8;
    color: #ffffff !important;
    box-sizing: border-box;
    stroke-width: 2.4;
}

/* Ikon tombol Tambah perjalanan & Kelola */
.btn-primary .ico {
    width: 20px !important;
    height: 20px !important;
    stroke-width: 3;
}

.btn-manage .ico {
    width: 18px !important;
    height: 18px !important;
    color: #7c3aed;
}

.btn-manage {
    border-color: #c4b5fd;
    color: #6d28d9;
    background: #f5f3ff;
}

.btn-manage:hover {
    background: #ede9fe;
}

/* Ikon catatan bawah: kotak biru solid */
.footer-note .ico {
    width: 30px !important;
    height: 30px !important;
    padding: 6px;
    border-radius: 9px;
    background: #1d4ed8;
    color: #ffffff !important;
    box-sizing: border-box;
    stroke-width: 2.4;
}

.footer-note {
    font-size: 0.86rem !important;
    color: #1e3a8a !important;
}

.btn-edit-sm,
.btn-delete-sm {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

/* ===== TATA LETAK & UKURAN SAMA DENGAN REKAP SERVIS ===== */
.main-card {
    padding: 24px;
    border-radius: 14px;
    gap: 0;
}

.card-top {
    padding: 0;
    border-bottom: none;
    margin-bottom: 20px;
}

.title-row h2 {
    font-size: 1.45rem;
}

.filter-bar {
    gap: 16px;
}

.filter-year label {
    font-size: 0.8rem;
}

.month-chips {
    gap: 6px;
    padding: 0;
    background: transparent;
    border: none;
    border-radius: 0;
}

.month-chip {
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 0.82rem;
}

.filter-info {
    margin: 12px 0 14px;
    min-height: 38px;
    display: flex;
    align-items: center;
    font-size: 0.82rem;
}

.table-wrapper {
    border-radius: 10px;
    margin-bottom: 4px;
}

.table-title {
    padding: 13px 20px;
    font-size: 0.88rem;
}

.history-table {
    min-width: 1500px;
}

.history-table thead th {
    padding: 13px 20px;
    font-size: 0.78rem;
}

.history-table td {
    padding: 14px 20px;
    font-size: 0.88rem;
}

.history-table tfoot td {
    padding: 14px 20px;
    font-size: 0.88rem;
}

.btn-primary,
.btn-secondary {
    padding: 10px 18px;
    font-size: 0.9rem;
    border-radius: 10px;
}

.btn-edit-sm,
.btn-delete-sm,
.btn-plain-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
}

.footer-note {
    margin-top: 16px;
    padding: 12px 18px;
    border-radius: 10px;
}

/* ===== UKURAN TABEL & AREA FILTER SAMA PERSIS (SERVIS & HISTORY) ===== */
.table-title {
    height: 67px;
    box-sizing: border-box;
    padding-top: 0;
    padding-bottom: 0;
    display: flex;
    align-items: center;
}

.table-responsive {
    min-height: 256px;
}

.history-table thead tr {
    height: 52px;
}

.history-table thead th {
    height: 52px;
    box-sizing: border-box;
    vertical-align: middle;
}

.history-table tbody tr {
    height: 72px;
}

.history-table tbody td {
    vertical-align: middle;
}

.history-table tfoot tr {
    height: 60px;
}

.history-table tfoot td {
    height: 60px;
    box-sizing: border-box;
    vertical-align: middle;
}

.filter-info {
    height: 38px;
    line-height: 38px;
    margin: -6px 0 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}

/* ===== POSISI VERTIKAL TABEL SAMA PERSIS (SERVIS & HISTORY) ===== */
.main-card > .card-top {
    height: 86px;
    box-sizing: border-box;
    margin: 0;
    padding-bottom: 18px;
    align-items: flex-start;
}

.main-card > .filter-bar {
    height: 111px;
    box-sizing: border-box;
    margin: 18px 0 0;
}

.main-card > .filter-info {
    margin: 12px 0 0;
}

.main-card > .table-wrapper {
    margin: 18px 0 0;
}

.main-card > .footer-note {
    margin: 18px 0 0;
}

.filter-info strong {
    margin: 0 0.25em;
}

/* ===== TIPOGRAFI & UKURAN ELEMEN FILTER SAMA PERSIS (SERVIS & HISTORY) ===== */
.title-row {
    min-height: 38px;
}

.title-row h2 {
    font-size: 1.35rem;
    line-height: 1.2;
    margin: 0;
}

.badge-blue {
    height: 34px;
    box-sizing: border-box;
    font-size: 0.8rem;
    line-height: 1;
    padding: 0 14px 0 6px;
}

.subtitle {
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0;
}

.btn-primary {
    height: 42px;
    box-sizing: border-box;
    font-size: 0.88rem;
    line-height: 1;
}

.filter-year label {
    font-size: 0.78rem;
    line-height: 16px;
    height: 16px;
    margin: 0 0 6px;
}

.filter-year select {
    height: 40px;
    box-sizing: border-box;
    font-size: 0.9rem;
    padding: 0 12px;
}

.btn-manage {
    height: 40px;
    box-sizing: border-box;
    font-size: 0.8rem;
    line-height: 1;
}

.month-chips {
    height: 46px;
    box-sizing: border-box;
    align-items: center;
    padding: 4px;
}

.month-chip {
    height: 36px;
    box-sizing: border-box;
    padding: 0 11px;
    font-size: 0.8rem;
    line-height: 1;
    border-radius: 9px;
}

.filter-info {
    font-size: 0.82rem;
    line-height: 38px;
}

.row-search {
    height: 38px;
    box-sizing: border-box;
    font-size: 0.85rem;
}

/* ===== PENCARIAN DI JUDUL TABEL (KANAN ATAS, SEBELAH JUMLAH DATA) ===== */
.table-title-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-title .row-search {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 260px;
    max-width: 100%;
    height: 36px;
    box-sizing: border-box;
    padding: 0 10px;
    background: #fff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    color: var(--brand);
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
}

.table-title .row-search:hover {
    border-color: #93c5fd;
}

.table-title .row-search:focus-within {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.table-title .row-search .ico {
    color: var(--brand);
}

.table-title .row-search input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 500;
    color: var(--ink);
    height: 100%;
}

.table-title .row-search input::placeholder {
    color: #94a3b8;
}

/* ===== PENCARIAN HEADER: HASIL ARMADA + DATA PERJALANAN (SEMUA ARMADA) ===== */
.search-results {
    max-height: 440px;
}

.search-group-title {
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--brand-dark);
    padding: 8px 10px 4px;
}

.search-item-rekam {
    align-items: center;
}

.search-avatar-rekam {
    width: 46px;
    height: 34px;
    border-radius: 9px;
    font-size: 0.72rem;
    background: #dbeafe;
    color: var(--brand-deep);
}

.search-item-rekam .search-name {
    font-size: 0.85rem;
}

.search-item-rekam .search-meta {
    font-size: 0.74rem;
}

/* =====================================================================
   ===== TAMBAHAN: WARNA GRADASI (hanya tampilan, logika tidak diubah) =====
   Blok ini sengaja ditaruh paling bawah agar menimpa gaya sebelumnya.
   ===================================================================== */

/* ----- Latar halaman: gradasi lembut dengan cahaya biru/ungu di sudut ----- */
.page-container {
    background-color: #f1f6ff;
    background-image:
        radial-gradient(
            900px 420px at 0% 0%,
            rgba(59, 130, 246, 0.16),
            transparent 60%
        ),
        radial-gradient(
            800px 380px at 100% 0%,
            rgba(124, 58, 237, 0.12),
            transparent 60%
        ),
        linear-gradient(180deg, #f1f6ff 0%, #eaf1ff 55%, #f6f8ff 100%);
    background-attachment: fixed;
}

/* ----- Judul halaman: teks gradasi ----- */
.header-text h1 {
    background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #7c3aed 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    display: inline-block;
}

/* ----- Kolom pencarian header ----- */
.search-field {
    background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 100%);
    border-color: #bfdbfe;
    box-shadow: 0 6px 18px -10px rgba(37, 99, 235, 0.45);
}

.search-ico {
    color: #4f46e5;
}

.search-kbd {
    background: linear-gradient(180deg, #ffffff, #e8f0ff);
    border-color: #bfdbfe;
    color: #1e40af;
}

.search-avatar {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    box-shadow: 0 3px 8px -3px rgba(79, 70, 229, 0.6);
}

.search-avatar-rekam {
    background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
    color: #1e3a8a;
}

.search-item.active {
    background: linear-gradient(90deg, #eaf2ff 0%, #f1ecff 100%);
}

.search-group-title {
    background: linear-gradient(90deg, #1d4ed8, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.search-results {
    border-color: #bfdbfe;
    box-shadow: 0 22px 46px -14px rgba(37, 99, 235, 0.35);
}

.search-item mark,
.search-results mark {
    background: linear-gradient(90deg, #fde68a, #fcd34d);
    color: #78350f;
}

/* ----- Kartu ringkasan: gradasi diagonal + kilau halus ----- */
.stats-grid .stat-card {
    position: relative;
    overflow: hidden;
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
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
}

.stats-grid .stat-card:hover {
    transform: translateY(-3px);
}

.stats-grid .stat-card:nth-child(1) {
    background: linear-gradient(135deg, #e0ecff 0%, #c7dbff 55%, #b4cdff 100%);
    border-color: #93c5fd;
    border-left-color: #2563eb;
    box-shadow: 0 10px 26px -14px rgba(37, 99, 235, 0.55);
}

.stats-grid .stat-card:nth-child(1) .stat-label {
    color: #1e40af;
}

.stats-grid .stat-card:nth-child(1) .stat-value {
    color: #1e3a8a;
}

.stats-grid .stat-card:nth-child(1) .card-ico {
    background: linear-gradient(135deg, #2563eb, #1e40af) !important;
}

.stats-grid .stat-card:nth-child(2) {
    background: linear-gradient(135deg, #1e40af 0%, #2563eb 55%, #3b82f6 100%);
    border-color: #1d4ed8;
    border-left-color: #1e3a8a;
    box-shadow: 0 14px 30px -14px rgba(29, 78, 216, 0.75);
}

.stats-grid .stat-card.stat-amber {
    background: linear-gradient(135deg, #b91c1c 0%, #dc2626 55%, #f97316 100%);
    border-color: #dc2626;
    border-left-color: #991b1b;
    box-shadow: 0 14px 30px -14px rgba(220, 38, 38, 0.75);
}

.stats-grid .stat-card.stat-green {
    background: linear-gradient(135deg, #166534 0%, #15803d 55%, #22c55e 100%);
    border-color: #15803d;
    border-left-color: #14532d;
    box-shadow: 0 14px 30px -14px rgba(21, 128, 61, 0.75);
}

.stats-grid .stat-card .card-ico {
    box-shadow: 0 4px 10px -3px rgba(15, 23, 42, 0.4);
}

/* ----- Kartu utama: garis aksen gradasi di atas ----- */
.main-card {
    position: relative;
    background: linear-gradient(180deg, #ffffff 0%, #f3f8ff 60%, #eef4ff 100%);
    border-color: #bfdbfe;
    box-shadow:
        0 2px 4px rgba(15, 23, 42, 0.04),
        0 22px 50px -26px rgba(37, 99, 235, 0.45);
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

/* ----- Judul kartu & badge sopir tetap ----- */
.title-row h2 {
    background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

.badge-blue {
    background: linear-gradient(90deg, #dbeafe 0%, #e0e7ff 100%) !important;
    border-color: #a5b4fc !important;
    box-shadow: 0 4px 12px -6px rgba(79, 70, 229, 0.5);
}

.badge-blue .ico {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
}

/* ----- Tombol utama: gradasi biru-ungu ----- */
.btn-primary {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
    background-size: 140% 100%;
    background-position: 0% 0;
    box-shadow: 0 8px 18px -8px rgba(79, 70, 229, 0.7);
    transition:
        background-position 0.3s ease,
        box-shadow 0.2s ease,
        transform 0.15s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
    background-size: 140% 100%;
    background-position: 100% 0;
    box-shadow: 0 12px 24px -8px rgba(79, 70, 229, 0.8);
    transform: translateY(-1px);
}

.btn-secondary {
    background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
}

.btn-secondary:hover {
    background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
}

.btn-manage {
    background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
}

.btn-manage:hover {
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
}

/* ----- Filter periode ----- */
.filter-bar {
    background: linear-gradient(135deg, #e6f0ff 0%, #eae8ff 100%);
    border-color: #a5b4fc;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
}

.filter-year label {
    color: #3730a3;
}

.month-chip {
    background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%);
}

.month-chip:hover {
    background: linear-gradient(180deg, #eaf2ff 0%, #dbeafe 100%);
}

.month-chip.active {
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 60%, #7c3aed 100%);
    border-color: #4f46e5;
    box-shadow: 0 6px 14px -6px rgba(79, 70, 229, 0.7);
}

.month-chip.empty {
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
}

.chip-count {
    background: linear-gradient(135deg, #dbeafe, #e0e7ff);
}

.month-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.28);
}

/* ----- Judul tabel ----- */
.table-wrapper {
    border-color: #6366f1;
    box-shadow: 0 14px 34px -20px rgba(79, 70, 229, 0.55);
}

.table-title {
    background: linear-gradient(
        90deg,
        #1e3a8a 0%,
        #2563eb 45%,
        #4f46e5 75%,
        #7c3aed 100%
    );
}

.table-title .row-search {
    border-color: rgba(255, 255, 255, 0.6);
    background: rgba(255, 255, 255, 0.96);
}

.table-count {
    background: rgba(255, 255, 255, 0.18);
    border-color: rgba(255, 255, 255, 0.45);
    color: #ffffff;
}

/* ----- Header kolom tabel ----- */
.history-table thead th {
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
    border-bottom: 2px solid #6366f1;
    color: #1e3a8a;
}

.history-table thead th.sticky-col {
    background: linear-gradient(180deg, #e6efff 0%, #cfe0ff 100%);
}

/* ----- Zebra baris dengan gradasi tipis ----- */
.history-table tbody tr {
    background: linear-gradient(90deg, #ffffff 0%, #fafcff 100%) !important;
}

.history-table tbody tr:nth-child(even) {
    background: linear-gradient(90deg, #f3f8ff 0%, #eef0ff 100%) !important;
}

.history-table tbody tr:hover {
    background: linear-gradient(90deg, #e4efff 0%, #e8e6ff 100%) !important;
}

.history-table tbody td.sticky-col {
    background: #ffffff !important;
}

.history-table tbody tr:nth-child(even) td.sticky-col {
    background: #f3f8ff !important;
}

.history-table tbody tr:hover td.sticky-col {
    background: #e4efff !important;
}

/* ----- Isi kolom ----- */
.badge-nopol {
    background: linear-gradient(135deg, #dbeafe 0%, #c7d2fe 100%);
    border-color: #a5b4fc;
    color: #1e3a8a;
    box-shadow: 0 2px 6px -3px rgba(79, 70, 229, 0.5);
}

.chip {
    background: linear-gradient(135deg, #ccfbf1 0%, #a7f3d0 100%);
    border-color: #6ee7b7;
    color: #065f46;
}

.chip-aktif {
    background: linear-gradient(135deg, #dbeafe 0%, #c7d2fe 100%);
    border-color: #a5b4fc;
    color: #3730a3;
}

/* ----- Tombol aksi di tabel ----- */
.btn-edit-sm {
    background: linear-gradient(135deg, #dbeafe 0%, #c7d2fe 100%);
    color: #1e40af;
}

.btn-edit-sm:hover {
    background: linear-gradient(135deg, #bfdbfe 0%, #a5b4fc 100%);
}

.btn-delete-sm {
    background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%);
    color: #b91c1c;
}

.btn-delete-sm:hover {
    background: linear-gradient(135deg, #fecaca 0%, #fda4af 100%);
}

.btn-plain-sm {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
}

/* ----- Baris total ----- */
.history-table tfoot td {
    background: linear-gradient(180deg, #dbe7ff 0%, #c7d6ff 100%) !important;
    border-top: 2px solid #6366f1;
    color: #1e3a8a;
}

/* ----- Catatan bawah ----- */
.footer-note {
    background: linear-gradient(90deg, #e0edff 0%, #ebe7ff 100%);
    border-color: #a5b4fc;
}

.footer-note .ico {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    box-shadow: 0 4px 10px -3px rgba(79, 70, 229, 0.6);
}

/* ----- Modal ----- */
.modal-overlay {
    background:
        radial-gradient(
            700px 400px at 20% 10%,
            rgba(79, 70, 229, 0.25),
            transparent 60%
        ),
        rgba(15, 23, 42, 0.55);
}

.modal-content {
    border: 1px solid #c7d2fe;
}

.modal-header {
    background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 50%, #7c3aed 100%);
    border-bottom: none;
}

.modal-header h3 {
    color: #ffffff;
}

.modal-header .modal-sub {
    color: rgba(255, 255, 255, 0.82);
}

.modal-header .close-btn {
    color: rgba(255, 255, 255, 0.9);
}

.modal-header .close-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.modal-icon {
    background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
    color: #4f46e5;
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.5);
}

.modal-body {
    background: linear-gradient(180deg, #f5f8ff 0%, #ffffff 100%);
}

.form-section {
    background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
    border-color: #c7d9f7;
    box-shadow: 0 8px 20px -16px rgba(37, 99, 235, 0.5);
}

.section-ico {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 5px 12px -4px rgba(79, 70, 229, 0.6);
}

.section-title {
    color: #1e3a8a;
}

.route-arrow {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 5px 12px -4px rgba(79, 70, 229, 0.6);
}

.rp-text,
.suffix-text {
    background: linear-gradient(180deg, #f1f6ff 0%, #e2ebff 100%);
    color: #1e3a8a;
}

.has-error .rp-text,
.has-error .suffix-text {
    background: linear-gradient(180deg, #fff1f2 0%, #ffe4e6 100%);
    color: #be123c;
}

.result-card {
    background: linear-gradient(135deg, #e8f7ee 0%, #dff3ff 100%);
    border-color: #86efac;
}

.result-card .result-label {
    color: #14532d;
}

.result-card.is-negative {
    background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
    border-color: #fda4af;
}

.modal-actions {
    background: linear-gradient(180deg, #ffffff 0%, #f1f6ff 100%);
    border-top-color: #c7d9f7;
}

/* ----- Kelola pilihan & tahun ----- */
.kelola-body {
    background: linear-gradient(180deg, #f5f8ff 0%, #ffffff 100%);
}

.kelola-list {
    border-color: #c7d9f7;
    background: #ffffff;
}

.kelola-item:hover {
    background: linear-gradient(90deg, #f1f6ff 0%, #f0ecff 100%);
}

/* ----- Pop up data belum lengkap ----- */
.alert-icon {
    background: linear-gradient(135deg, #fecdd3 0%, #fda4af 100%);
    color: #be123c;
    border-color: #fda4af;
    box-shadow: 0 8px 18px -8px rgba(225, 29, 72, 0.6);
}

.alert-list {
    background: linear-gradient(180deg, #fff8f9 0%, #ffeef0 100%);
}

.alert-list li::before {
    background: linear-gradient(135deg, #f43f5e, #f97316);
}

.alert-body {
    background: linear-gradient(180deg, #fff7f8 0%, #ffffff 60%);
}

/* ----- Scrollbar tabel ----- */
.table-responsive::-webkit-scrollbar-track {
    background: #e8f0ff;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, #60a5fa, #818cf8);
    border-radius: 8px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(90deg, #3b82f6, #6366f1);
}

@media (prefers-reduced-motion: reduce) {
    .stats-grid .stat-card,
    .btn-primary {
        transition: none;
    }

    .stats-grid .stat-card:hover,
    .btn-primary:hover {
        transform: none;
    }
}

/* =====================================================================
   ===== TAMBAHAN BARU: ANIMASI TIMBUL SAAT KURSOR MENDEKAT =====
   Hanya efek hover (transform + bayangan). Logika & isi halaman tidak berubah.
   Ditaruh paling bawah supaya menimpa efek hover sebelumnya.
   ===================================================================== */

/* ----- Transisi halus untuk semua kotak yang bisa timbul ----- */
.stats-grid .stat-card,
.main-card,
.filter-bar,
.table-wrapper,
.footer-note,
.form-section,
.result-card,
.alert-list,
.kelola-list,
.badge-blue,
.search-field,
.btn-primary,
.btn-secondary,
.btn-manage,
.month-chip,
.btn-edit-sm,
.btn-delete-sm,
.btn-plain-sm,
.chip,
.badge-nopol {
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        border-color 0.2s ease,
        background-color 0.2s ease,
        background-position 0.3s ease;
}

/* ----- Kartu ringkasan (4 kartu atas): paling menonjol ----- */
.stats-grid .stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 26px 40px -18px rgba(15, 23, 42, 0.55);
    z-index: 2;
}

.stats-grid .stat-card:nth-child(1):hover {
    box-shadow: 0 26px 40px -18px rgba(37, 99, 235, 0.7);
}

.stats-grid .stat-card:nth-child(2):hover {
    box-shadow: 0 26px 40px -18px rgba(29, 78, 216, 0.85);
}

.stats-grid .stat-card.stat-amber:hover {
    box-shadow: 0 26px 40px -18px rgba(220, 38, 38, 0.85);
}

.stats-grid .stat-card.stat-green:hover {
    box-shadow: 0 26px 40px -18px rgba(21, 128, 61, 0.85);
}

/* Ikon di kartu ringkasan ikut membesar & miring sedikit */
.stats-grid .card-ico {
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

.stats-grid .stat-card:hover .card-ico {
    transform: scale(1.12) rotate(-6deg);
}

/* Kilau di pojok kartu ikut melebar */
.stats-grid .stat-card::after {
    transition: transform 0.45s ease;
}

.stats-grid .stat-card:hover::after {
    transform: scale(1.5);
}

/* ----- Kartu besar, filter, tabel, catatan ----- */
.main-card:hover {
    transform: translateY(-4px);
    box-shadow:
        0 2px 4px rgba(15, 23, 42, 0.05),
        0 30px 60px -26px rgba(37, 99, 235, 0.6);
}

.filter-bar:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 28px -16px rgba(79, 70, 229, 0.5);
    border-color: #818cf8;
}

.table-wrapper:hover {
    transform: translateY(-4px);
    box-shadow: 0 22px 40px -20px rgba(79, 70, 229, 0.7);
    border-color: #4f46e5;
}

.footer-note:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 22px -14px rgba(79, 70, 229, 0.55);
}

.footer-note .ico {
    transition: transform 0.3s ease;
}

.footer-note:hover .ico {
    transform: scale(1.1) rotate(-6deg);
}

/* ----- Badge sopir tetap & kolom pencarian ----- */
.badge-blue:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 18px -8px rgba(79, 70, 229, 0.65);
}

.search-field:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 24px -12px rgba(37, 99, 235, 0.6);
}

.search-field.is-focus {
    transform: translateY(-2px);
}

/* ----- Tombol ----- */
.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 24px -8px rgba(79, 70, 229, 0.8);
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 22px -12px rgba(15, 23, 42, 0.4);
}

.btn-manage:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -8px rgba(124, 58, 237, 0.55);
}

.btn-primary:active,
.btn-secondary:active,
.btn-manage:active {
    transform: translateY(-1px);
}

/* ----- Chip bulan ----- */
.month-chip:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 14px -8px rgba(37, 99, 235, 0.6);
}

.month-chip.active:hover {
    box-shadow: 0 10px 18px -8px rgba(79, 70, 229, 0.8);
}

/* ----- Tombol aksi di tabel & label kecil ----- */
.btn-edit-sm:hover,
.btn-delete-sm:hover,
.btn-plain-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px -6px rgba(15, 23, 42, 0.4);
}

.chip:hover,
.badge-nopol:hover {
    transform: translateY(-2px);
}

/* ----- Isi jendela pop up ----- */
.form-section:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 28px -16px rgba(37, 99, 235, 0.55);
    border-color: #93c5fd;
}

.section-ico {
    transition: transform 0.3s ease;
}

.form-section:hover .section-ico {
    transform: scale(1.1) rotate(-5deg);
}

.result-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 24px -14px rgba(21, 128, 61, 0.55);
}

.result-card.is-negative:hover {
    box-shadow: 0 14px 24px -14px rgba(190, 18, 60, 0.55);
}

.alert-list:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 22px -14px rgba(225, 29, 72, 0.5);
}

/* ----- Baris pada daftar hasil pencarian ----- */
.search-item {
    transition:
        transform 0.2s ease,
        background-color 0.2s ease;
}

.search-item:hover {
    transform: translateX(4px);
}

/* ----- Baris tabel: sorotan bergradasi + bayangan tipis (tanpa menggeser tabel) ----- */
.history-table tbody tr {
    transition: box-shadow 0.2s ease;
}

.history-table tbody tr:hover {
    box-shadow:
        inset 4px 0 0 #6366f1,
        0 6px 14px -10px rgba(79, 70, 229, 0.6);
}

/* Hormati pengguna yang mematikan animasi di perangkatnya */
@media (prefers-reduced-motion: reduce) {
    .stats-grid .stat-card,
    .main-card,
    .filter-bar,
    .table-wrapper,
    .footer-note,
    .form-section,
    .result-card,
    .alert-list,
    .kelola-list,
    .badge-blue,
    .search-field,
    .btn-primary,
    .btn-secondary,
    .btn-manage,
    .month-chip,
    .btn-edit-sm,
    .btn-delete-sm,
    .btn-plain-sm,
    .chip,
    .badge-nopol,
    .search-item,
    .kelola-item,
    .card-ico,
    .section-ico,
    .footer-note .ico,
    .stats-grid .stat-card::after {
        transition: none !important;
        transform: none !important;
    }
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA TABEL HISTORY ARMADA =====
   Ditaruh paling bawah agar menimpa efek hover sebelumnya.
   ===================================================================== */

/* 1. Pembungkus tabel (table-wrapper) tidak lagi terangkat saat di-hover */
.table-wrapper:hover {
    transform: none !important;
    box-shadow: 0 14px 34px -20px rgba(79, 70, 229, 0.55) !important;
    /* kembalikan ke bayangan awal */
    border-color: #6366f1 !important;
}

/* 2. Baris tabel (tr) tidak lagi memunculkan garis & bayangan samping saat di-hover */
.history-table tbody tr:hover {
    box-shadow: none !important;
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA PEMBUNGKUS BESAR HISTORY ARMADA 1 =====
   Disamakan dengan gaya Rekap Servis (kode ke-2):
   hanya bayangan yang berubah, tanpa transform / translateY.
   ===================================================================== */
.main-card {
    transition: box-shadow 0.3s ease;
}

.main-card:hover {
    transform: none !important;
    box-shadow:
        0 2px 4px rgba(15, 23, 42, 0.04),
        0 30px 60px -28px rgba(37, 99, 235, 0.55);
}

/* =====================================================================
   ===== EFEK TIMBUL BARIS TABEL HISTORY ARMADA 1 =====
   Disamakan persis dengan Rekap Servis: baris tabel terangkat
   saat kursor mendekat, tanpa mengubah struktur / logika.
   ===================================================================== */

/* Transisi pada baris tabel agar pergerakan halus & memantul */
.history-table tbody tr {
    position: relative;
    transition:
        transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.28s ease,
        background 0.2s ease;
}

/* Baris tabel terangkat + bayangan ungu lembut saat di-hover */
.history-table tbody tr:hover {
    transform: translateY(-3px) scale(1.006) !important;
    box-shadow: 0 12px 22px -10px rgba(79, 70, 229, 0.55) !important;
    z-index: 3;
}

/* Badge nopol & chip di dalam baris ikut membesar saat baris di-hover */
.history-table tbody tr .badge-nopol,
.history-table tbody tr .chip {
    display: inline-block;
    transition:
        transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.2s ease;
}

.history-table tbody tr:hover .badge-nopol,
.history-table tbody tr:hover .chip {
    transform: scale(1.1);
    box-shadow: 0 6px 12px -6px rgba(79, 70, 229, 0.6);
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA MENU KELOLA PILIHAN TAHUN =====
   ===================================================================== */
.kelola-list {
    transition: none !important;
}

.kelola-list:hover {
    transform: none !important;
    box-shadow: none !important;
}

.kelola-item {
    transition: background 0.2s ease !important;
    /* Biarkan transisi warna latar saja */
}

.kelola-item:hover {
    transform: none !important;
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA BADGE SOPIR TETAP =====
   ===================================================================== */
.badge-blue {
    transition: none !important;
}

.badge-blue:hover {
    transform: none !important;
    box-shadow: 0 4px 12px -6px rgba(79, 70, 229, 0.5) !important;
    /* kembali ke bayangan awal */
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA JENDELA TAMBAH/EDIT PERJALANAN =====
   Hanya isi modal. Tombol "Tambah Perjalanan" di halaman utama tidak disentuh.
   ===================================================================== */

/* Kotak section (Waktu & sopir, Rute, Muatan, Biaya, Catatan) */
.form-section {
    transition: none !important;
}

.form-section:hover {
    transform: none !important;
    box-shadow: 0 8px 20px -16px rgba(37, 99, 235, 0.5) !important;
    /* bayangan awal */
    border-color: #c7d9f7 !important;
    /* border awal */
}

/* Ikon section tidak membesar/miring lagi */
.section-ico {
    transition: none !important;
}

.form-section:hover .section-ico {
    transform: none !important;
}

/* Kartu "Pendapatan Bersih" */
.result-card {
    transition: none !important;
}

.result-card:hover,
.result-card.is-negative:hover {
    transform: none !important;
    box-shadow: none !important;
}

/* =====================================================================
   ===== ANIMASI HAPUS: MODAL KONFIRMASI, BARIS TABEL, BARIS TAHUN =====
   ===================================================================== */

/* ----- Modal konfirmasi (hapus perjalanan & hapus tahun & hapus pilihan) ----- */
.overlay-confirm {
    z-index: 1300;
    /* di atas modal Kelola tahun (1100) dan pop up peringatan (1200) */
    animation: overlay-fade 0.2s ease-out;
}

@keyframes overlay-fade {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.confirm-modal {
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

/* Ikon peringatan bergoyang sekali saat modal muncul */
.confirm-modal .icon-confirm {
    animation: icon-goyang 0.7s ease 0.2s both;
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

/* Label tahun/pilihan di modal konfirmasi */
.tahun-chip {
    display: inline-block;
    margin-bottom: 12px;
    padding: 4px 16px;
    border-radius: 999px;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: 0.02em;
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecdd3;
}

/* ----- Baris tabel yang dihapus: memerah, bergeser, memudar ----- */
.history-table tbody tr.row-removing {
    pointer-events: none;
}

.history-table tbody tr.row-removing td {
    animation: row-hapus 0.55s cubic-bezier(0.55, 0, 0.7, 0.2) forwards;
}

@keyframes row-hapus {
    0% {
        opacity: 1;
        transform: none;
        box-shadow: inset 0 0 0 999px rgba(244, 63, 94, 0);
    }

    35% {
        opacity: 1;
        transform: translateX(-6px);
        box-shadow: inset 0 0 0 999px rgba(244, 63, 94, 0.22);
    }

    100% {
        opacity: 0;
        transform: translateX(70px);
        box-shadow: inset 0 0 0 999px rgba(244, 63, 94, 0.22);
    }
}

/* ----- Baris tahun di modal Kelola tahun: meluncur keluar lalu menciut ----- */
.kelola-item {
    overflow: hidden;
}

.kelola-item.item-removing {
    pointer-events: none;
    animation: item-hapus 0.5s ease forwards;
}

@keyframes item-hapus {
    0% {
        opacity: 1;
        transform: none;
        max-height: 64px;
        background: #fff;
    }

    40% {
        opacity: 0.6;
        transform: translateX(24px);
        max-height: 64px;
        background: #fee2e2;
    }

    100% {
        opacity: 0;
        transform: translateX(70px);
        max-height: 0;
        padding-top: 0;
        padding-bottom: 0;
        border-bottom-width: 0;
        background: #fee2e2;
    }
}

/* Hormati pengguna yang mematikan animasi */
@media (prefers-reduced-motion: reduce) {
    .overlay-confirm,
    .confirm-modal,
    .confirm-modal .icon-confirm,
    .history-table tbody tr.row-removing td,
    .kelola-item.item-removing {
        animation-duration: 0.01s !important;
        animation-delay: 0s !important;
    }
}

/* =====================================================================
   ===== IKON PERINGATAN MODAL KONFIRMASI HAPUS: MERAH =====
   ===================================================================== */
.icon-confirm {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 4px 12px -2px rgba(220, 38, 38, 0.45);
}

/* Header modal ikut kemerahan supaya serasi dengan ikonnya */
.header-confirm {
    background: #fff5f5;
    border-bottom-color: #fecdd3;
}

/* =====================================================================
   ===== HAPUS EFEK TIMBUL PADA FILTER BAR (Tahun & Bulan) =====
   ===================================================================== */
.filter-bar:hover {
    transform: none !important;
    /* Menghapus efek naik ke atas */
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7) !important;
    /* Mengembalikan bayangan awal */
    border-color: #a5b4fc !important;
    /* Mengembalikan warna border awal */
}

/* =====================================================================
   ===== BORDER BIRU MUDA LEBIH TEGAS PADA KARTU UTAMA (HISTORY MOBIL) =====
   ===================================================================== */
.main-card {
    /* Mengubah border menjadi biru muda yang lebih pekat dan tebal */
    border: 2px solid #60a5fa !important;
    /* Menambahkan sedikit pendaran (glow) tipis di luar border agar terlihat tegas */
    box-shadow:
        0 0 0 1px #bfdbfe,
        0 2px 4px rgba(15, 23, 42, 0.04),
        0 22px 50px -26px rgba(37, 99, 235, 0.45) !important;
}

/* Opsional: Membuat border sedikit lebih gelap saat kursor mendekat */
.main-card:hover {
    border-color: #3b82f6 !important;
}

/* =====================================================================
   ===== LATAR BELAKANG BIRU MUDA LEBIH JELAS (TANPA GARIS TEPI) =====
   ===================================================================== */
.page-container {
    /* Mengubah warna latar menjadi biru muda yang lebih solid dan jelas */
    background-color: #e0edff !important;
    background-image: linear-gradient(
        180deg,
        #e0edff 0%,
        #d4e6ff 100%
    ) !important;

    /* Memastikan background menempel dengan benar */
    background-attachment: fixed !important;
}

/* Tombol Edit - biru */
.btn-icon.btn-edit-sm {
    background: #3b82f6 !important;
    background-image: none !important;
    /* Menghapus gradasi pastel lama */
    color: #ffffff !important;
}

.btn-icon.btn-edit-sm:hover {
    background: #2563eb !important;
    background-image: none !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.4);
}

/* Tombol Hapus - merah */
.btn-icon.btn-delete-sm {
    background: #ef4444 !important;
    background-image: none !important;
    /* Menghapus gradasi pastel lama */
    color: #ffffff !important;
}

.btn-icon.btn-delete-sm:hover {
    background: #dc2626 !important;
    background-image: none !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
}

.btn-icon:active {
    transform: translateY(0);
}
</style>
