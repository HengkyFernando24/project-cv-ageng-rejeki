<template>
    <aside class="sidebar">
        <!-- Logo Area -->
        <div class="logo-area">
            <div class="logo-wrapper">
                <img
                    :src="'/images/logo-cvv.png'"
                    alt="Logo CV Ageng Rejeki"
                    class="logo-img"
                    @error="
                        $event.target.style.display = 'none';
                        $event.target.nextElementSibling.style.display = 'flex';
                    "
                />
                <!-- Fallback jika gambar gagal dimuat -->
                <div class="logo-fallback" style="display: none">AR</div>
            </div>
            <div class="logo-text">
                <h2>CV Ageng Rejeki</h2>
                <span>Manajemen Armada & Gaji Kuli</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="menu-container">
            <!-- 1. DASHBOARD -->
            <router-link
                to="/"
                class="menu-item"
                :class="{ active: isDashboardActive }"
            >
                <span class="menu-icon-tile">
                    <svg
                        class="menu-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                        ></path>
                    </svg>
                </span>
                Dashboard
            </router-link>

            <!-- 2. JUDUL DAFTAR ARMADA -->
            <div class="section-title">
                <span class="section-text">Daftar Armada</span>
                <span class="badge">{{ armadas.length }}</span>
            </div>

            <!-- LIST DAFTAR ARMADA (ACCORDION DENGAN EDIT & HAPUS) -->
            <div class="armada-list">
                <div
                    v-for="(item, index) in armadas"
                    :key="item.id"
                    :id="'armada-' + item.id"
                    class="armada-accordion-item"
                >
                    <!-- Kartu armada: seluruh kartu bisa diklik untuk buka/tutup -->
                    <div
                        class="armada-header"
                        :class="{ expanded: terbuka(item) }"
                        role="button"
                        tabindex="0"
                        :aria-expanded="terbuka(item)"
                        @click="toggleArmada(item.id)"
                        @keydown.enter.self.prevent="toggleArmada(item.id)"
                        @keydown.space.self.prevent="toggleArmada(item.id)"
                    >
                        <!-- Baris 1: ikon + nama armada + aksi -->
                        <div class="armada-top">
                            <div class="header-title">
                                <span class="armada-tile">
                                    <svg
                                        class="bus-icon"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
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
                                <span
                                    class="armada-nama"
                                    :title="
                                        item.nama_armada ||
                                        'Armada ' + (index + 1)
                                    "
                                    >{{
                                        item.nama_armada ||
                                        "Armada " + (index + 1)
                                    }}</span
                                >
                            </div>

                            <div class="header-actions">
                                <button
                                    class="btn-icon btn-edit"
                                    title="Edit Armada"
                                    @click.stop="bukaModalEdit(item)"
                                >
                                    <svg
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                                        ></path>
                                    </svg>
                                </button>
                                <button
                                    class="btn-icon btn-delete"
                                    title="Hapus Armada"
                                    @click.stop="konfirmasiHapus(item.id)"
                                >
                                    <svg
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        ></path>
                                    </svg>
                                </button>
                                <svg
                                    class="chevron"
                                    :class="{ rotate: terbuka(item) }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 9l-7 7-7-7"
                                    ></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Baris 2 & 3: plat nomor (lebar penuh) + sopir -->
                        <div class="armada-detail">
                            <span class="armada-plat">{{
                                item.plat_nomor
                            }}</span>
                            <span class="armada-sopir" v-if="item.nama_sopir">
                                <svg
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
                                <span class="sopir-text">{{
                                    item.nama_sopir
                                }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Sub-menu Dropdown (History Mobil, Rekap Servis, Laporan) -->
                    <transition
                        name="dropdown"
                        @before-enter="onBeforeEnter"
                        @enter="onEnter"
                        @after-enter="onAfterEnter"
                        @before-leave="onBeforeLeave"
                        @leave="onLeave"
                    >
                        <div v-if="terbuka(item)" class="sub-menu-dropdown">
                            <router-link
                                :to="`/armada/${item.id}/history`"
                                class="sub-link"
                                :class="{
                                    active:
                                        route.path ===
                                        `/armada/${item.id}/history`,
                                }"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                                History Mobil
                            </router-link>

                            <router-link
                                :to="`/armada/${item.id}/servis`"
                                class="sub-link"
                                :class="{
                                    active:
                                        route.path ===
                                        `/armada/${item.id}/servis`,
                                }"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path
                                        d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"
                                    />
                                </svg>
                                Rekap Servis
                            </router-link>

                            <router-link
                                :to="`/armada/${item.id}/laporan`"
                                class="sub-link"
                                :class="{
                                    active:
                                        route.path ===
                                        `/armada/${item.id}/laporan`,
                                }"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M18 20V10M12 20V4M6 20v-6" />
                                </svg>
                                Laporan
                            </router-link>
                        </div>
                    </transition>
                </div>

                <!-- Tombol Putus-Putus Tambah Armada Baru -->
                <button class="btn-add-dashed" @click="bukaModalTambah">
                    <svg
                        class="plus-circle"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"
                        ></path>
                    </svg>
                    Tambah Armada Baru
                </button>
            </div>

            <!-- 3. RINCIAN -->
            <router-link
                to="/rincian"
                class="menu-item margin-top"
                :class="{ active: route.path.startsWith('/rincian') }"
            >
                <span class="menu-icon-tile">
                    <svg
                        class="menu-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                        ></path>
                    </svg>
                </span>
                Rincian Global
            </router-link>

            <!-- 4. KULI (menu utama; sub-menu ada di dalam halaman Kuli) -->
            <router-link
                to="/kuli"
                class="menu-item menu-gap"
                :class="{ active: isKuliActive }"
            >
                <span class="menu-icon-tile">
                    <svg
                        class="menu-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                Gaji Kuli
            </router-link>
        </div>

        <!-- User Profile + Tombol Ganti Password & Logout -->
        <div class="user-profile">
            <div class="avatar">
                <img
                    :src="'/images/logo-cvv.png'"
                    alt="Logo CV Ageng Rejeki"
                    class="avatar-img"
                />
            </div>
            <div class="user-info">
                <h4>Administrator</h4>
                <span>CV Ageng Rejeki</span>
            </div>

            <div class="profile-actions">
                <!-- Tombol Ganti Password (ikon kunci) -->
                <router-link
                    to="/ganti-password"
                    class="btn-profile btn-password"
                    :class="{ active: route.path === '/ganti-password' }"
                    title="Ganti Password"
                    aria-label="Ganti Password"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="7.5" cy="15.5" r="4.5" />
                        <path d="M10.7 12.3L21 2" />
                        <path d="M16 7l3 3" />
                        <path d="M14 9l2 2" />
                    </svg>
                </router-link>

                <!-- Tombol Logout -->
                <button
                    class="btn-profile btn-logout"
                    title="Keluar"
                    aria-label="Keluar"
                    @click="konfirmasiLogout"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </button>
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

        <!-- ===== MODAL KONFIRMASI HAPUS ===== -->
        <div
            v-if="showConfirmModal"
            class="modal-overlay"
            @click.self="batalHapus"
        >
            <div class="modal-content confirm-modal">
                <div class="modal-header header-danger">
                    <span class="modal-icon icon-danger">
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
                    </span>
                    <div>
                        <h3>Konfirmasi Hapus</h3>
                        <p class="modal-sub">
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="text-confirm">
                        Yakin ingin menghapus armada ini dari sistem secara
                        permanen?
                    </p>
                </div>
                <div class="modal-actions">
                    <button class="btn-cancel" @click="batalHapus">
                        Batal
                    </button>
                    <button class="btn-danger" @click="prosesHapus">
                        Ya, Hapus Armada
                    </button>
                </div>
            </div>
        </div>

        <!-- ===== MODAL KONFIRMASI LOGOUT (DENGAN ANIMASI POP-UP) ===== -->
        <transition name="modal-fade">
            <div
                v-if="showLogoutModal"
                class="modal-overlay"
                @click.self="batalLogout"
            >
                <div class="modal-content logout-modal">
                    <div class="modal-header header-logout">
                        <span class="modal-icon icon-logout">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"
                                />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </span>
                        <div>
                            <h3>Konfirmasi Keluar</h3>
                            <p class="modal-sub">
                                Sesi Anda akan segera berakhir.
                            </p>
                        </div>
                    </div>
                    <div class="modal-body text-center py-4">
                        <div class="logout-illustration">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path
                                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"
                                />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </div>
                        <p class="text-confirm">
                            Apakah Anda yakin ingin keluar dari sistem CV Ageng
                            Rejeki?
                        </p>
                    </div>
                    <div class="modal-actions">
                        <button
                            class="btn-cancel"
                            @click="batalLogout"
                            :disabled="isLoadingLogout"
                        >
                            Batal
                        </button>
                        <button
                            class="btn-danger"
                            @click="prosesLogout"
                            :disabled="isLoadingLogout"
                        >
                            <span v-if="isLoadingLogout" class="btn-loading">
                                <span class="spinner"></span> Keluar...
                            </span>
                            <span v-else>Ya, Keluar</span>
                        </button>
                    </div>
                </div>
            </div>
        </transition>

        <!-- MODAL FORM (TAMBAH & EDIT) -->
        <div v-if="showModal" class="modal-overlay" @click.self="tutupModal">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-icon">
                        <svg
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
                            {{ isEdit ? "Edit armada" : "Tambah armada baru" }}
                        </h3>
                        <p class="modal-sub">
                            {{
                                isEdit
                                    ? "Perbarui data armada dan sopir tetapnya."
                                    : "Armada baru akan muncul di urutan paling bawah."
                            }}
                        </p>
                    </div>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama armada</label>
                        <input
                            type="text"
                            v-model="form.nama_armada"
                            placeholder="Contoh: Armada 1"
                        />
                    </div>

                    <div class="form-group">
                        <label>Plat nomor</label>
                        <input
                            type="text"
                            v-model="form.plat_nomor"
                            placeholder="Contoh: BG 1234 AB"
                        />
                    </div>

                    <div class="form-group">
                        <label>Nama sopir</label>
                        <input
                            type="text"
                            v-model="form.nama_sopir"
                            placeholder="Contoh: Budi"
                        />
                    </div>
                </div>

                <div class="modal-actions">
                    <button class="btn-cancel" @click="tutupModal">
                        Batal
                    </button>
                    <button class="btn-save" @click="simpanArmada">
                        {{ isEdit ? "Simpan perubahan" : "Simpan armada" }}
                    </button>
                </div>
            </div>
        </div>
    </aside>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from "vue";
import { useRoute, useRouter } from "vue-router";
import axios from "axios";

const route = useRoute();
const router = useRouter();
const isDashboardActive = computed(() => {
    return (
        route.path === "/" ||
        route.path === "/dashboard" ||
        route.name === "dashboard" ||
        route.name === "Dashboard"
    );
});

const armadas = ref([]);

// --- DROPDOWN ARMADA ---
// Daftar id armada yang dropdown-nya terbuka (disimpan sebagai string)
const bukaIds = ref(new Set());

const terbuka = (item) => bukaIds.value.has(String(item.id));

const toggleArmada = (id) => {
    const next = new Set(bukaIds.value);
    const key = String(id);
    if (next.has(key)) next.delete(key);
    else next.add(key);
    bukaIds.value = next;
};

// --- MENU KULI ---
// Menu Kuli aktif jika halaman yang dibuka berada di bawah /kuli
const isKuliActive = computed(() => route.path.startsWith("/kuli"));

// Animasi buka/tutup halus: tinggi dianimasikan dari 0 ke tinggi aslinya
const onBeforeEnter = (el) => {
    el.style.height = "0px";
};
const onEnter = (el) => {
    void el.offsetHeight; // paksa browser menghitung ulang sebelum animasi
    el.style.height = el.scrollHeight + "px";
};
const onAfterEnter = (el) => {
    el.style.height = ""; // kembali otomatis agar tinggi menyesuaikan isi
};
const onBeforeLeave = (el) => {
    el.style.height = el.scrollHeight + "px";
};
const onLeave = (el) => {
    void el.offsetHeight;
    el.style.height = "0px";
};

// Saat membuka halaman sebuah armada, dropdown-nya terbuka otomatis (sekali saja).
// Setelah itu dropdown bebas dibuka atau ditutup.
watch(
    () => route.params.id,
    (id) => {
        if (!id) return;
        const next = new Set(bukaIds.value);
        next.add(String(id));
        bukaIds.value = next;
    },
    { immediate: true },
);

const showModal = ref(false);
const isEdit = ref(false);
const form = ref({
    id: null,
    plat_nomor: "",
    nama_armada: "",
    nama_sopir: "",
    status: "JALAN",
});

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

// --- LOGIKA MODAL KONFIRMASI HAPUS ---
const showConfirmModal = ref(false);
const armadaToDelete = ref(null);

const konfirmasiHapus = (id) => {
    armadaToDelete.value = id;
    showConfirmModal.value = true;
};

const batalHapus = () => {
    showConfirmModal.value = false;
    armadaToDelete.value = null;
};

const prosesHapus = async () => {
    if (!armadaToDelete.value) return;

    try {
        await axios.delete(`/api/armadas/${armadaToDelete.value}`);

        // Bersihkan status dropdown armada yang sudah dihapus
        const next = new Set(bukaIds.value);
        next.delete(String(armadaToDelete.value));
        bukaIds.value = next;

        await fetchArmadas();
        kabarkanUpdate();
        tampilkanNotifikasi("Armada berhasil dihapus!", "success");
    } catch (error) {
        tampilkanNotifikasi(
            "Gagal menghapus armada karena suatu kesalahan.",
            "error",
        );
        console.error(error);
    } finally {
        showConfirmModal.value = false;
        armadaToDelete.value = null;
    }
};

// --- LOGIKA MODAL KONFIRMASI LOGOUT ---
const showLogoutModal = ref(false);
const isLoadingLogout = ref(false);

const konfirmasiLogout = () => {
    showLogoutModal.value = true;
};

const batalLogout = () => {
    if (isLoadingLogout.value) return;
    showLogoutModal.value = false;
};

const prosesLogout = async () => {
    isLoadingLogout.value = true;

    try {
        await axios.post("/api/logout");
    } catch (error) {
        console.warn(
            "Logout endpoint tidak tersedia, melanjutkan logout lokal.",
            error?.message,
        );
    } finally {
        try {
            localStorage.removeItem("token");
            localStorage.removeItem("auth_token");
            localStorage.removeItem("user_data");
            sessionStorage.clear();
        } catch (_) {
            /* noop */
        }

        isLoadingLogout.value = false;
        showLogoutModal.value = false;

        tampilkanNotifikasi("Anda telah berhasil keluar.", "success");

        setTimeout(() => {
            window.location.href = "/login";
        }, 900);
    }
};

const urutkan = (list) =>
    [...(list || [])].sort((a, b) => {
        const x = Number(a.id),
            y = Number(b.id);
        return isNaN(x) || isNaN(y) ? 0 : x - y;
    });

const fetchArmadas = async () => {
    try {
        const response = await axios.get("/api/armadas");
        armadas.value = urutkan(response.data);
    } catch (error) {
        console.error("Gagal mengambil data armada:", error);
    }
};

const kabarkanUpdate = () => {
    window.dispatchEvent(new CustomEvent("armada-updated"));
    window.dispatchEvent(new CustomEvent("armadaUpdated"));
};

const bukaModalTambah = () => {
    isEdit.value = false;
    form.value = {
        id: null,
        plat_nomor: "",
        nama_armada: "",
        nama_sopir: "",
        status: "JALAN",
    };
    showModal.value = true;
};

const bukaModalEdit = (item) => {
    isEdit.value = true;
    form.value = { ...item };
    showModal.value = true;
};

const tutupModal = () => {
    showModal.value = false;
};

const simpanArmada = async () => {
    if (
        !form.value.plat_nomor ||
        !form.value.nama_armada ||
        !form.value.nama_sopir
    ) {
        tampilkanNotifikasi(
            "Nama armada, Plat nomor, dan Nama sopir wajib diisi!",
            "error",
        );
        return;
    }

    try {
        if (isEdit.value) {
            await axios.put(`/api/armadas/${form.value.id}`, form.value);
            tutupModal();
            await fetchArmadas();
            kabarkanUpdate();
            tampilkanNotifikasi("Data armada berhasil diperbarui!", "success");
        } else {
            const response = await axios.post("/api/armadas", form.value);
            const armadaBaru = response.data.data;

            tutupModal();
            await fetchArmadas();
            kabarkanUpdate();

            if (armadaBaru) {
                // Buka dropdown armada baru
                const next = new Set(bukaIds.value);
                next.add(String(armadaBaru.id));
                bukaIds.value = next;

                // URL bersih: pakai id armada
                router.push(`/armada/${armadaBaru.id}/history`);

                await nextTick();
                document
                    .getElementById("armada-" + armadaBaru.id)
                    ?.scrollIntoView({ block: "nearest", behavior: "smooth" });
            }
            tampilkanNotifikasi("Armada baru berhasil ditambahkan!", "success");
        }
    } catch (error) {
        tampilkanNotifikasi(
            "Gagal menyimpan armada. Pastikan Plat Nomor tidak duplikat.",
            "error",
        );
        console.error(error);
    }
};

onMounted(() => {
    fetchArmadas();
    window.addEventListener("armada-updated", fetchArmadas);
});

onUnmounted(() => {
    window.removeEventListener("armada-updated", fetchArmadas);
});
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

.sidebar {
    --blue: #1d4ed8;
    --blue-soft: #eff6ff;
    --blue-line: #bfdbfe;

    width: 270px;
    height: 100vh;
    background-color: var(--blue);
    color: white;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, sans-serif;
    z-index: 100;
    box-sizing: border-box;
}

/* Logo Area */
.logo-area {
    display: flex;
    align-items: center;
    padding: 20px 18px;
    gap: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.15);
}
.logo-wrapper {
    background-color: white;
    color: var(--blue);
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 4px 10px -2px rgba(15, 23, 42, 0.3);
    flex-shrink: 0;
    overflow: hidden;
    padding: 3px;
}
.logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.logo-fallback {
    font-weight: 800;
    font-size: 1.05rem;
    letter-spacing: -0.02em;
}
.logo-text h2 {
    margin: 0;
    font-size: 1.02rem;
    font-weight: 800;
    letter-spacing: -0.01em;
}
.logo-text span {
    font-size: 0.75rem;
    opacity: 0.8;
    font-weight: 500;
}

/* Menu */
.menu-container {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 14px 12px;
    scrollbar-gutter: stable; /* tambahan */
}
.menu-container::-webkit-scrollbar {
    width: 4px;
}
.menu-container::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.25);
    border-radius: 10px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 10px;
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.92rem;
    transition:
        background-color 0.15s ease,
        color 0.15s ease;
}
.menu-item:hover {
    background-color: rgba(255, 255, 255, 0.14);
}
.menu-item.active {
    background-color: #fff;
    color: var(--blue);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
}

.menu-icon-tile {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background-color 0.15s ease;
}
.menu-item.active .menu-icon-tile {
    background-color: var(--blue-soft);
}
.menu-icon {
    width: 19px;
    height: 19px;
}

/* Jarak menu Kuli dari menu di atasnya */
.menu-gap {
    margin-top: 8px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 22px 6px 10px;
}
.section-text {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: 0.02em;
    cursor: default;
    user-select: none;
}
.badge {
    background-color: #fff;
    color: var(--blue);
    padding: 1px 9px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 800;
}

/* Daftar armada */
.armada-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.armada-accordion-item {
    display: flex;
    flex-direction: column;
}

.armada-header {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 11px 12px;
    background-color: rgba(255, 255, 255, 0.09);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 12px;
    transition: background-color 0.15s ease;
    cursor: pointer;
    user-select: none;
}
.armada-header:hover,
.armada-header.expanded {
    background-color: rgba(255, 255, 255, 0.18);
}
.armada-header:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}

/* Baris 1: ikon + nama + aksi */
.armada-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}
.header-title {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
}
.armada-tile {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background-color: #fff;
    color: var(--blue);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.bus-icon {
    width: 18px;
    height: 18px;
}
.armada-nama {
    font-weight: 700;
    font-size: 0.95rem;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 2px;
    flex-shrink: 0;
}
.btn-icon {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    opacity: 0.75;
    padding: 4px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition:
        opacity 0.15s ease,
        background-color 0.15s ease;
}
.btn-icon:hover {
    opacity: 1;
    background-color: rgba(255, 255, 255, 0.18);
}
.btn-delete:hover {
    background-color: rgba(254, 202, 202, 0.3);
}
.btn-icon svg {
    width: 15px;
    height: 15px;
}
.btn-icon:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 1px;
}

.chevron {
    width: 16px;
    height: 16px;
    margin-left: 2px;
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    opacity: 0.85;
    flex-shrink: 0;
}
.chevron.rotate {
    transform: rotate(180deg);
}

/* Baris 2 & 3: plat nomor lebar penuh, tidak pernah terpotong */
.armada-detail {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 7px;
}
.armada-plat {
    display: inline-block;
    white-space: nowrap;
    background-color: #fff;
    color: var(--blue);
    font-weight: 800;
    font-size: 0.85rem;
    letter-spacing: 0.04em;
    padding: 4px 12px;
    border-radius: 8px;
    font-variant-numeric: tabular-nums;
}
.armada-sopir {
    display: flex;
    align-items: center;
    gap: 6px;
    max-width: 100%;
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.85);
}
.armada-sopir svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}
.sopir-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Sub-menu */
.sub-menu-dropdown {
    display: flex;
    flex-direction: column;
    margin: 8px 0 2px 18px;
    padding-left: 10px;
    border-left: 2px solid rgba(255, 255, 255, 0.25);
    gap: 4px;
}
.sub-link {
    display: flex;
    align-items: center;
    gap: 9px;
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 600;
    padding: 8px 10px;
    border-radius: 9px;
    transition:
        background-color 0.15s ease,
        color 0.15s ease;
}
.sub-link svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}
.sub-link:hover {
    background-color: rgba(255, 255, 255, 0.14);
    color: #fff;
}
.sub-link.active {
    background-color: #ffffff !important;
    color: var(--blue) !important;
    font-weight: 700;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
}

/* Animasi dropdown: tinggi + fade + slide halus + isi muncul berurutan */
.sub-menu-dropdown {
    will-change: height, opacity;
}

/* Buka: easing "ease-out" yang lembut di akhir */
.dropdown-enter-active {
    overflow: hidden;
    transition:
        height 0.4s cubic-bezier(0.22, 1, 0.36, 1),
        margin 0.4s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.3s ease-out,
        transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}

/* Tutup: sedikit lebih cepat supaya terasa responsif */
.dropdown-leave-active {
    overflow: hidden;
    transition:
        height 0.3s cubic-bezier(0.4, 0, 0.2, 1),
        margin 0.3s cubic-bezier(0.4, 0, 0.2, 1),
        opacity 0.2s ease-in,
        transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    margin-top: 0;
    margin-bottom: 0;
    transform: translateY(-6px);
}

/* Sub-link muncul bergantian (stagger) saat dibuka */
.dropdown-enter-active .sub-link {
    transition:
        transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.3s ease-out,
        background-color 0.15s ease,
        color 0.15s ease;
}
.dropdown-leave-active .sub-link {
    transition:
        transform 0.2s ease-in,
        opacity 0.15s ease-in;
}
.dropdown-enter-from .sub-link,
.dropdown-leave-to .sub-link {
    opacity: 0;
    transform: translateX(-10px);
}
.dropdown-enter-active .sub-link:nth-child(1) {
    transition-delay: 0.04s;
}
.dropdown-enter-active .sub-link:nth-child(2) {
    transition-delay: 0.09s;
}
.dropdown-enter-active .sub-link:nth-child(3) {
    transition-delay: 0.14s;
}

@media (prefers-reduced-motion: reduce) {
    .dropdown-enter-active,
    .dropdown-leave-active,
    .dropdown-enter-active .sub-link,
    .dropdown-leave-active .sub-link,
    .chevron {
        transition: none !important;
    }
}

/* Tombol tambah */
.btn-add-dashed {
    width: 100%;
    background-color: transparent;
    color: white;
    border: 1.5px dashed rgba(255, 255, 255, 0.55);
    padding: 11px;
    border-radius: 12px;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
    transition:
        background-color 0.15s ease,
        color 0.15s ease,
        border-color 0.15s ease;
}
.btn-add-dashed:hover {
    background-color: #fff;
    color: var(--blue);
    border-color: #fff;
}
.plus-circle {
    width: 18px;
    height: 18px;
}

.margin-top {
    margin-top: 20px;
}

/* Profil */
.user-profile {
    padding: 14px 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    gap: 10px;
    background-color: rgba(15, 23, 42, 0.18);
}
.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background-color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    overflow: hidden;
    padding: 4px;
    box-sizing: border-box;
}
.avatar-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.user-info {
    flex: 1;
    min-width: 0;
}
.user-info h4 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.user-info span {
    font-size: 0.75rem;
    opacity: 0.8;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

/* ===== GRUP TOMBOL DI PROFIL (GANTI PASSWORD + LOGOUT) ===== */
.profile-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.btn-profile {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    padding: 0;
    text-decoration: none;
    transition:
        background-color 0.2s ease,
        border-color 0.2s ease,
        transform 0.2s ease,
        color 0.2s ease,
        box-shadow 0.2s ease;
}
.btn-profile svg {
    width: 17px;
    height: 17px;
}
.btn-profile:active {
    transform: scale(0.96);
}
.btn-profile:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}

/* Ganti Password */
.btn-password:hover {
    background-color: #fff;
    border-color: #fff;
    color: var(--blue);
    transform: translateY(-1px) scale(1.05);
    box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.4);
}
.btn-password.active {
    background-color: #fff;
    border-color: #fff;
    color: var(--blue);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
}

/* Logout */
.btn-logout:hover {
    background-color: #ef4444;
    border-color: #ef4444;
    color: #fff;
    transform: translateY(-1px) scale(1.05);
    box-shadow: 0 6px 14px -4px rgba(239, 68, 68, 0.55);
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
    will-change: transform, opacity;
    transform-origin: top right;
    backface-visibility: hidden;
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

.toast-anim-enter-active {
    transition:
        opacity 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275),
        transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.toast-anim-leave-active {
    transition:
        opacity 0.3s ease,
        transform 0.3s ease;
}
.toast-anim-enter-from {
    opacity: 0;
    transform: translateX(50px) scale(0.9);
}
.toast-anim-leave-to {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
}

/* ===== Modal Overlay Global ===== */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(3px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    color: #0f172a;
    padding: 16px;
    box-sizing: border-box;
}
.modal-content {
    background: white;
    border-radius: 18px;
    width: 400px;
    max-width: 100%;
    overflow: hidden;
    box-shadow: 0 28px 70px -14px rgba(30, 58, 138, 0.45);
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

/* ===== Modal Hapus (Danger) ===== */
.confirm-modal {
    width: 360px;
}
.header-danger {
    background: #fee2e2;
    border-bottom: 1px solid #fecdd3;
}
.icon-danger {
    background: #ef4444;
    box-shadow: 0 4px 10px -2px rgba(239, 68, 68, 0.5);
}
.header-danger h3 {
    color: #991b1b;
}
.header-danger .modal-sub {
    color: #b91c1c;
}

.py-4 {
    padding-top: 18px;
    padding-bottom: 18px;
}
.text-center {
    text-align: center;
}
.text-confirm {
    font-size: 0.9rem;
    color: #334155;
    line-height: 1.5;
    margin: 0;
    font-weight: 500;
}

.btn-danger {
    background-color: #ef4444;
    color: white;
    border: none;
    padding: 9px 18px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-family: inherit;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.35);
    transition:
        background-color 0.15s ease,
        transform 0.15s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-danger:hover:not(:disabled) {
    background-color: #dc2626;
}
.btn-danger:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

/* ===== Modal Logout (dengan animasi pop-up) ===== */
.logout-modal {
    width: 380px;
    animation: logout-pop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes logout-pop {
    0% {
        opacity: 0;
        transform: scale(0.7) translateY(28px);
    }
    55% {
        opacity: 1;
        transform: scale(1.04) translateY(-4px);
    }
    75% {
        transform: scale(0.985) translateY(1px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.header-logout {
    background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%);
    border-bottom: 1px solid #fca5a5;
}
.icon-logout {
    background: #ef4444;
    box-shadow: 0 4px 10px -2px rgba(239, 68, 68, 0.5);
    animation: logout-icon-pulse 1.8s ease-in-out infinite;
}
@keyframes logout-icon-pulse {
    0%,
    100% {
        box-shadow:
            0 4px 10px -2px rgba(239, 68, 68, 0.5),
            0 0 0 0 rgba(239, 68, 68, 0.4);
    }
    50% {
        box-shadow:
            0 4px 10px -2px rgba(239, 68, 68, 0.5),
            0 0 0 8px rgba(239, 68, 68, 0);
    }
}
.header-logout h3 {
    color: #991b1b;
}
.header-logout .modal-sub {
    color: #b91c1c;
}

.logout-illustration {
    width: 68px;
    height: 68px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: logout-illustration-float 2.4s ease-in-out infinite;
}
.logout-illustration svg {
    width: 32px;
    height: 32px;
}
@keyframes logout-illustration-float {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}

/* Transisi overlay (fade) untuk modal logout */
.modal-fade-enter-active {
    transition: opacity 0.25s ease;
}
.modal-fade-leave-active {
    transition: opacity 0.2s ease;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}
.modal-fade-leave-active .logout-modal {
    animation: logout-pop-out 0.2s ease forwards;
}
@keyframes logout-pop-out {
    to {
        opacity: 0;
        transform: scale(0.9) translateY(10px);
    }
}

/* Spinner loading */
.btn-loading {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.spinner {
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255, 255, 255, 0.35);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
    display: inline-block;
}
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* ===== Modal Tambah/Edit (Primary) ===== */
.modal-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 22px;
    background: var(--blue-soft);
    border-bottom: 1px solid var(--blue-line);
}
.modal-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #2563eb;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.5);
    flex-shrink: 0;
}
.modal-icon svg {
    width: 22px;
    height: 22px;
}
.modal-header h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #0f172a;
}
.modal-sub {
    margin: 2px 0 0;
    font-size: 0.8rem;
    color: #64748b;
}

.modal-body {
    padding: 20px 22px 4px;
}
.form-group {
    margin-bottom: 14px;
}
.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 0.8rem;
    color: #334155;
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
    color: #0f172a;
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
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 16px 22px;
    border-top: 1px solid #e2e8f0;
    margin-top: 8px;
}
.btn-cancel {
    background-color: #fff;
    color: #334155;
    border: 1px solid #cbd5e1;
    padding: 9px 16px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-family: inherit;
    transition: background-color 0.15s ease;
}
.btn-cancel:hover:not(:disabled) {
    background-color: #f1f5f9;
}
.btn-cancel:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.btn-save {
    background-color: #2563eb;
    color: white;
    border: none;
    padding: 9px 18px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-family: inherit;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.35);
    transition: background-color 0.15s ease;
}
.btn-save:hover {
    background-color: #1d4ed8;
}
</style>
