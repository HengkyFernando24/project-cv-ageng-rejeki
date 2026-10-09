<template>
    <div class="sidebar">
        <!-- Logo -->
        <div class="logo-area">
            <div class="logo-icon">AR</div>
            <div class="logo-text">
                <h2>CV Ageng Rejeki</h2>
                <span>Manajemen Armada</span>
            </div>
        </div>

        <div class="menu-container">
            <!-- Dashboard -->
            <router-link to="/" class="menu-item" :class="{ active: route.path === '/' }">
                <span class="menu-icon-tile">
                    <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </span>
                Dashboard
            </router-link>

            <!-- Judul daftar -->
            <div class="section-title">
                <span class="section-text">Daftar armada</span>
                <span class="badge">{{ armadas.length }}</span>
            </div>

            <div class="armada-list">
                <div
                    v-for="(item, index) in armadas"
                    :key="item.id"
                    :id="'armada-' + item.id"
                    class="armada-item"
                    :class="{ open: terbuka(item), aktif: aktif(item) }"
                >
                    <!-- Header: seluruh area ini = tombol buka/tutup -->
                    <button
                        type="button"
                        class="armada-toggle"
                        :aria-expanded="terbuka(item)"
                        :aria-controls="'sub-' + item.id"
                        @click="toggleArmada(item.id)"
                    >
                        <span class="armada-tile">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
                        </span>
                        <span class="armada-info">
                            <span class="armada-nama">{{ namaTampil(item, index) }}</span>
                            <span class="armada-meta">
                                <span class="meta-row">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h.01M6 14h.01M10 12h8"/></svg>
                                    <span class="armada-plat">{{ item.plat_nomor }}</span>
                                </span>
                                <span v-if="item.nama_sopir" class="meta-row">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                                    <span class="armada-sopir">{{ item.nama_sopir }}</span>
                                </span>
                            </span>
                        </span>
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </button>

                    <!-- Dropdown: selalu ada di DOM supaya bisa dianimasikan -->
                    <div :id="'sub-' + item.id" class="sub-wrap">
                        <div class="sub-inner" :inert="terbuka(item) ? null : ''">
                            <div class="sub-menu">
                                <router-link
                                    :to="{ path: '/armada/history', query: { plat: item.plat_nomor } }"
                                    class="sub-link"
                                    :class="{ active: route.path === '/armada/history' && aktif(item) }"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    History Mobil
                                </router-link>

                                <router-link
                                    :to="{ path: '/armada/servis', query: { plat: item.plat_nomor } }"
                                    class="sub-link"
                                    :class="{ active: route.path === '/armada/servis' && aktif(item) }"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                    Rekap Servis
                                </router-link>

                                <div class="sub-actions">
                                    <button type="button" class="btn-aksi" @click="bukaModalEdit(item)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15.2 5.2l3.6 3.6M16.7 3.7a2.5 2.5 0 113.6 3.6L6.5 21H3v-3.5L16.7 3.7z"/></svg>
                                        Edit
                                    </button>
                                    <button type="button" class="btn-aksi btn-hapus" @click="hapusArmada(item)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7l-.9 12.1A2 2 0 0116.1 21H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-add-dashed" @click="bukaModalTambah">
                    <svg class="plus-circle" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tambah Armada Baru
                </button>
            </div>

            <!-- Rincian -->
            <router-link to="/rincian" class="menu-item margin-top" :class="{ active: route.path.startsWith('/rincian') }">
                <span class="menu-icon-tile">
                    <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                Rincian
            </router-link>
        </div>

        <!-- Profil -->
        <div class="user-profile">
            <div class="avatar">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 22px; height: 22px;"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
            </div>
            <div class="user-info">
                <h4>Administrator</h4>
                <span>CV Ageng Rejeki</span>
            </div>
        </div>

        <!-- Modal dipindah ke <body> supaya tidak terjebak z-index sidebar -->
        <Teleport to="body">
            <div v-if="showModal" class="modal-overlay" @click.self="tutupModal">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="modal-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
                        </span>
                        <div>
                            <h3>{{ isEdit ? 'Edit armada' : 'Tambah armada baru' }}</h3>
                            <p class="modal-sub">{{ isEdit ? 'Perbarui data armada dan sopir tetapnya.' : 'Armada baru akan muncul di urutan paling bawah.' }}</p>
                        </div>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama armada</label>
                            <input type="text" v-model="form.nama_armada" placeholder="Contoh: Armada 1" />
                        </div>
                        <div class="form-group">
                            <label>Plat nomor</label>
                            <input type="text" v-model="form.plat_nomor" placeholder="Contoh: BG 1234 AB" />
                        </div>
                        <div class="form-group">
                            <label>Nama sopir</label>
                            <input type="text" v-model="form.nama_sopir" placeholder="Contoh: Budi" />
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button class="btn-cancel" @click="tutupModal">Batal</button>
                        <button class="btn-save" @click="simpanArmada">
                            {{ isEdit ? 'Simpan perubahan' : 'Simpan armada' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const armadas = ref([]);

// Satu-satunya sumber kebenaran untuk dropdown: armada mana yang terbuka.
const bukaId = ref(null);

const showModal = ref(false);
const isEdit = ref(false);
const form = ref({ id: null, plat_nomor: '', nama_armada: '', nama_sopir: '', status: 'JALAN' });

const terbuka = (item) => bukaId.value === item.id;
const aktif = (item) => route.query.plat === item.plat_nomor; // armada yang sedang dibuka halamannya
const namaTampil = (item, index) => item.nama_armada || `Armada ${index + 1}`;

// Klik = buka; klik lagi = tutup. Membuka satu otomatis menutup yang lain.
const toggleArmada = (id) => {
    bukaId.value = bukaId.value === id ? null : id;
};

// Saat URL berubah (atau halaman di-refresh), buka armada yang sesuai plat di URL.
const syncDariRoute = () => {
    const plat = route.query.plat;
    if (!plat) return;
    const cocok = armadas.value.find((a) => a.plat_nomor === plat);
    if (cocok) bukaId.value = cocok.id;
};
watch(() => route.query.plat, syncDariRoute);

// Armada lama di atas, armada baru di bawah
const urutkan = (list) => [...(list || [])].sort((a, b) => {
    const x = Number(a.id), y = Number(b.id);
    return (isNaN(x) || isNaN(y)) ? 0 : x - y;
});

const fetchArmadas = async () => {
    try {
        const response = await axios.get('/api/armadas');
        armadas.value = urutkan(response.data);
        syncDariRoute();
    } catch (error) {
        console.error('Gagal mengambil data armada:', error);
    }
};

// Kabari halaman lain. Ditandai dari sidebar supaya sidebar tidak fetch ulang dirinya sendiri.
const kabarkanUpdate = () => {
    window.dispatchEvent(new CustomEvent('armada-updated', { detail: { dari: 'sidebar' } }));
    window.dispatchEvent(new CustomEvent('armadaUpdated')); // didengar halaman History
};
const onArmadaUpdated = (e) => {
    if (e.detail?.dari === 'sidebar') return;
    fetchArmadas();
};

const bukaModalTambah = () => {
    isEdit.value = false;
    form.value = { id: null, plat_nomor: '', nama_armada: '', nama_sopir: '', status: 'JALAN' };
    showModal.value = true;
};

const bukaModalEdit = (item) => {
    isEdit.value = true;
    form.value = { ...item };
    showModal.value = true;
};

const tutupModal = () => { showModal.value = false; };

const simpanArmada = async () => {
    if (!form.value.plat_nomor || !form.value.nama_armada || !form.value.nama_sopir) {
        alert('Nama armada, Plat nomor, dan Nama sopir wajib diisi!');
        return;
    }

    try {
        if (isEdit.value) {
            const platLama = armadas.value.find((a) => a.id === form.value.id)?.plat_nomor;
            await axios.put(`/api/armadas/${form.value.id}`, form.value);
            tutupModal();

            // Kalau plat diganti saat halamannya sedang dibuka, URL ikut diperbarui
            if (platLama && route.query.plat === platLama && platLama !== form.value.plat_nomor) {
                router.replace({ path: route.path, query: { ...route.query, plat: form.value.plat_nomor } });
            }

            await fetchArmadas();
            kabarkanUpdate();
            alert('Data armada berhasil diperbarui!');
        } else {
            const response = await axios.post('/api/armadas', form.value);
            const armadaBaru = response.data.data;

            tutupModal();
            await fetchArmadas();
            kabarkanUpdate();

            if (armadaBaru) {
                bukaId.value = armadaBaru.id;
                router.push({ path: '/armada/history', query: { plat: armadaBaru.plat_nomor } });

                await nextTick();
                document.getElementById('armada-' + armadaBaru.id)?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
            alert('Armada baru berhasil ditambahkan!');
        }
    } catch (error) {
        alert('Gagal menyimpan armada. Pastikan Plat Nomor tidak duplikat.');
        console.error(error);
    }
};

const hapusArmada = async (item) => {
    if (!confirm(`Yakin ingin menghapus ${item.nama_armada || item.plat_nomor} dari sistem?`)) return;

    try {
        await axios.delete(`/api/armadas/${item.id}`);
        if (bukaId.value === item.id) bukaId.value = null;
        if (aktif(item)) router.push('/'); // jangan biarkan user menatap halaman armada yang sudah terhapus
        await fetchArmadas();
        kabarkanUpdate();
    } catch (error) {
        alert('Gagal menghapus armada.');
        console.error(error);
    }
};

onMounted(() => {
    fetchArmadas();
    window.addEventListener('armada-updated', onArmadaUpdated);
});

onUnmounted(() => {
    window.removeEventListener('armada-updated', onArmadaUpdated);
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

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
    font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
    z-index: 100;
    box-sizing: border-box;
}

/* ===== Logo ===== */
.logo-area {
    display: flex;
    align-items: center;
    padding: 20px 18px;
    gap: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.15);
}
.logo-icon {
    background-color: white;
    color: var(--blue);
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 800;
    font-size: 1.05rem;
    letter-spacing: -0.02em;
    flex-shrink: 0;
}
.logo-text h2 { margin: 0; font-size: 1.02rem; font-weight: 800; letter-spacing: -0.01em; }
.logo-text span { font-size: 0.75rem; opacity: 0.8; font-weight: 500; }

/* ===== Menu ===== */
.menu-container {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 14px 12px;
}
.menu-container::-webkit-scrollbar { width: 4px; }
.menu-container::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.25); border-radius: 10px; }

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
    transition: background-color 0.15s ease, color 0.15s ease;
}
.menu-item:hover { background-color: rgba(255, 255, 255, 0.12); }
.menu-item.active { background-color: #fff; color: var(--blue); }
.menu-icon-tile {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.menu-item.active .menu-icon-tile { background-color: var(--blue-soft); }
.menu-icon { width: 19px; height: 19px; }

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

/* ===== Daftar armada ===== */
.armada-list { display: flex; flex-direction: column; gap: 4px; }

.armada-item {
    border-radius: 12px;
    transition: background-color 0.15s ease;
}
.armada-item:hover { background-color: rgba(255, 255, 255, 0.07); }
.armada-item.open { background-color: rgba(255, 255, 255, 0.12); }

.armada-toggle {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: transparent;
    border: none;
    border-radius: 12px;
    color: inherit;
    font: inherit;
    text-align: left;
    cursor: pointer;
}
.armada-toggle:focus-visible { outline: 2px solid #fff; outline-offset: -2px; }

.armada-tile {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.14);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.armada-tile svg { width: 19px; height: 19px; }
/* Ikon putih = armada yang halamannya sedang dibuka */
.armada-item.aktif .armada-tile { background-color: #fff; color: var(--blue); }

.armada-info { display: flex; flex-direction: column; gap: 2px; flex: 1; min-width: 0; }
.armada-nama {
    font-weight: 700;
    font-size: 0.92rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.armada-meta { display: flex; flex-direction: column; gap: 3px; min-width: 0; margin-top: 2px; font-size: 0.78rem; }
.meta-row { display: flex; align-items: center; gap: 7px; min-width: 0; color: rgba(255, 255, 255, 0.75); }
.meta-row svg { width: 14px; height: 14px; flex-shrink: 0; opacity: 0.85; }
.armada-plat { white-space: nowrap; font-weight: 700; letter-spacing: 0.03em; color: #fff; }
.armada-sopir {
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chevron { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.8; transition: transform 0.22s ease; }
.armada-item.open .chevron { transform: rotate(180deg); }

/* ===== Dropdown (animasi tinggi tanpa JS) ===== */
.sub-wrap {
    display: grid;
    grid-template-rows: 0fr;
    transition: grid-template-rows 0.22s ease;
}
.armada-item.open .sub-wrap { grid-template-rows: 1fr; }
.sub-inner { overflow: hidden; min-height: 0; }
.sub-menu { display: flex; flex-direction: column; gap: 2px; padding: 0 8px 8px; }

.sub-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 9px;
    color: rgba(255, 255, 255, 0.92);
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 600;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.sub-link svg { width: 16px; height: 16px; flex-shrink: 0; }
.sub-link:hover { background-color: rgba(255, 255, 255, 0.14); color: #fff; }
.sub-link.active { background-color: #fff; color: var(--blue); }
.sub-link:focus-visible, .btn-aksi:focus-visible { outline: 2px solid #fff; outline-offset: 1px; }

.sub-actions {
    display: flex;
    gap: 6px;
    margin-top: 6px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.16);
}
.btn-aksi {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 8px;
    border: none;
    border-radius: 9px;
    background-color: rgba(255, 255, 255, 0.1);
    color: #fff;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.btn-aksi svg { width: 14px; height: 14px; }
.btn-aksi:hover { background-color: rgba(255, 255, 255, 0.2); }
.btn-hapus { color: #fecaca; }
.btn-hapus:hover { background-color: rgba(254, 202, 202, 0.22); }

/* Tombol tambah */
.btn-add-dashed {
    width: 100%;
    background-color: transparent;
    color: white;
    border: 1.5px dashed rgba(255, 255, 255, 0.5);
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
    margin-top: 4px;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.btn-add-dashed:hover { background-color: #fff; color: var(--blue); border-color: #fff; }
.btn-add-dashed:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }
.plus-circle { width: 18px; height: 18px; }

.margin-top { margin-top: 20px; }

/* ===== Profil ===== */
.user-profile {
    padding: 14px 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: rgba(15, 23, 42, 0.18);
}
.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background-color: #fff;
    color: var(--blue);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
}
.user-info h4 { margin: 0; font-size: 0.9rem; font-weight: 700; }
.user-info span { font-size: 0.75rem; opacity: 0.8; }

/* ===== Modal (di-teleport ke body, jadi variabel & font didefinisikan ulang di sini) ===== */
.modal-overlay {
    --blue-soft: #eff6ff;
    --blue-line: #bfdbfe;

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
    font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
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
@keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(0.99); } to { opacity: 1; transform: none; } }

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
    flex-shrink: 0;
}
.modal-icon svg { width: 22px; height: 22px; }
.modal-header h3 { margin: 0; font-size: 1.1rem; font-weight: 800; letter-spacing: -0.01em; color: #0f172a; }
.modal-sub { margin: 2px 0 0; font-size: 0.8rem; color: #64748b; }

.modal-body { padding: 20px 22px 4px; }
.form-group { margin-bottom: 14px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.8rem; color: #334155; }
.form-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 0.9rem;
    color: #0f172a;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.form-group input:hover { border-color: #93c5fd; }
.form-group input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18); }

.modal-actions { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #e2e8f0; margin-top: 8px; }
.btn-cancel { background-color: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 9px 16px; border-radius: 10px; cursor: pointer; font-weight: 600; font-family: inherit; }
.btn-cancel:hover { background-color: #f1f5f9; }
.btn-save { background-color: #2563eb; color: white; border: none; padding: 9px 18px; border-radius: 10px; cursor: pointer; font-weight: 600; font-family: inherit; }
.btn-save:hover { background-color: #1d4ed8; }
.btn-save:focus-visible, .btn-cancel:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }

@media (prefers-reduced-motion: reduce) {
    .modal-content { animation: none; }
    .sub-wrap, .chevron { transition: none; }
}
</style>