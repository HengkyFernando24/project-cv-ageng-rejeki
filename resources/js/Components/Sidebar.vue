<template>
    <div class="sidebar">
        <!-- Logo Area -->
        <div class="logo-area">
            <div class="logo-icon">AR</div>
            <div class="logo-text">
                <h2>CV Ageng Rejeki</h2>
                <span>MANAJEMEN ARMADA</span>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <div class="menu-container">
            
            <!-- 1. DASHBOARD -->
            <router-link to="/" class="menu-item" :class="{ 'active': route.path === '/' }">
                <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </router-link>

            <!-- 2. JUDUL DAFTAR ARMADA (TEKS MATI / BUKAN LINK) -->
            <div class="section-title">
                <span class="section-text">DAFTAR ARMADA</span>
                <span class="badge">{{ armadas.length }}</span>
            </div>

            <!-- LIST DAFTAR ARMADA (ACCORDION DENGAN EDIT & HAPUS) -->
            <div class="armada-list">
                <div v-for="(item, index) in armadas" :key="item.id" class="armada-accordion-item">
                    <!-- Head Armada -->
                    <div 
                        class="armada-header" 
                        :class="{ 'expanded': activeArmadaId === item.id || route.query.plat === item.plat_nomor }"
                    >
                        <div class="header-title" @click="toggleArmada(item.id)">
                            <svg class="bus-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-9 4h10M5 3h14a2 2 0 012 2v11a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"></path></svg>
                            
                            <!-- SUSUNAN TEKS: NAMA ARMADA (ATAS), PLAT NOMOR (TENGAH), NAMA SOPIR (BAWAH) -->
                            <div class="armada-info">
                                <span class="armada-nama">{{ item.nama_armada || ('Armada ' + (index + 1)) }}</span>
                                <span class="armada-plat">{{ item.plat_nomor }}</span>
                                <span class="armada-sopir" v-if="item.nama_sopir">Sopir: {{ item.nama_sopir }}</span>
                            </div>
                        </div>

                        <!-- Action Icons (Edit, Hapus, dan Chevron Toggle) -->
                        <div class="header-actions">
                            <button class="btn-icon btn-edit" title="Edit Armada" @click.stop="bukaModalEdit(item)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <button class="btn-icon btn-delete" title="Hapus Armada" @click.stop="hapusArmada(item.id)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                            <svg class="chevron" :class="{ 'rotate': activeArmadaId === item.id || route.query.plat === item.plat_nomor }" fill="none" stroke="currentColor" viewBox="0 0 24 24" @click="toggleArmada(item.id)">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Sub-menu Dropdown (History Mobil & Rekap Servis) -->
                    <div v-if="activeArmadaId === item.id || route.query.plat === item.plat_nomor" class="sub-menu-dropdown">
                        <router-link 
                            :to="`/armada/history?plat=${item.plat_nomor}`" 
                            class="sub-link"
                            :class="{ 'active': route.path === '/armada/history' && route.query.plat === item.plat_nomor }"
                        >
                            History Mobil
                        </router-link>

                        <router-link 
                            :to="`/armada/servis?plat=${item.plat_nomor}`" 
                            class="sub-link"
                            :class="{ 'active': route.path === '/armada/servis' && route.query.plat === item.plat_nomor }"
                        >
                            Rekap Servis
                        </router-link>
                    </div>
                </div>

                <!-- Tombol Putus-Putus Tambah Armada Baru -->
                <button class="btn-add-dashed" @click="bukaModalTambah">
                    <svg class="plus-circle" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Tambah Armada Baru
                </button>
            </div>

            <!-- 3. RINCIAN -->
            <router-link to="/rincian" class="menu-item margin-top" :class="{ 'active': route.path.startsWith('/rincian') }">
                <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Rincian
            </router-link>

        </div>

        <!-- User Profile -->
        <div class="user-profile">
            <div class="avatar">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 22px; height: 22px;"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <div class="user-info">
                <h4>Administrator</h4>
                <span>CV Ageng Rejeki</span>
            </div>
        </div>

        <!-- MODAL FORM (TAMBAH & EDIT) -->
        <div v-if="showModal" class="modal-overlay" @click.self="tutupModal">
            <div class="modal-content">
                <h3>{{ isEdit ? 'Edit Armada' : 'Tambah Armada Baru' }}</h3>
                
                <div class="form-group">
                    <label>Nama Armada</label>
                    <input type="text" v-model="form.nama_armada" placeholder="Contoh: Armada 1" />
                </div>

                <div class="form-group">
                    <label>Plat Nomor</label>
                    <input type="text" v-model="form.plat_nomor" placeholder="Contoh: BG 1234 AB" />
                </div>
                
                <div class="form-group">
                    <label>Nama Sopir</label>
                    <input type="text" v-model="form.nama_sopir" placeholder="Contoh: Budi" />
                </div>

                <div class="modal-actions">
                    <button class="btn-cancel" @click="tutupModal">Batal</button>
                    <button class="btn-save" @click="simpanArmada">
                        {{ isEdit ? 'Simpan Perubahan' : 'Simpan Armada' }}
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const armadas = ref([]);
const activeArmadaId = ref(null);

const showModal = ref(false);
const isEdit = ref(false);
const form = ref({
    id: null,
    plat_nomor: '',
    nama_armada: '',
    nama_sopir: '',
    status: 'JALAN'
});

const toggleArmada = (id) => {
    if (activeArmadaId.value === id) {
        activeArmadaId.value = null;
    } else {
        activeArmadaId.value = id;
    }
};

const fetchArmadas = async () => {
    try {
        const response = await axios.get('/api/armadas');
        armadas.value = response.data;
    } catch (error) {
        console.error("Gagal mengambil data armada:", error);
    }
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

const tutupModal = () => {
    showModal.value = false;
};

const simpanArmada = async () => {
    if (!form.value.plat_nomor || !form.value.nama_armada || !form.value.nama_sopir) {
        alert('Nama armada, Plat nomor, dan Nama sopir wajib diisi!');
        return;
    }

    try {
        if (isEdit.value) {
            await axios.put(`/api/armadas/${form.value.id}`, form.value);
            tutupModal();
            await fetchArmadas();
            window.dispatchEvent(new CustomEvent('armada-updated'));
            alert('Data armada berhasil diperbarui!');
        } else {
            const response = await axios.post('/api/armadas', form.value);
            const armadaBaru = response.data.data;
            
            tutupModal();
            await fetchArmadas();
            window.dispatchEvent(new CustomEvent('armada-updated'));
            
            if (armadaBaru) {
                activeArmadaId.value = armadaBaru.id;
                router.push(`/armada/history?plat=${armadaBaru.plat_nomor}`);
            }
            alert('Armada baru berhasil ditambahkan!');
        }
    } catch (error) {
        alert('Gagal menyimpan armada. Pastikan Plat Nomor tidak duplikat.');
        console.error(error);
    }
};

const hapusArmada = async (id) => {
    if (confirm('Yakin ingin menghapus armada ini dari sistem?')) {
        try {
            await axios.delete(`/api/armadas/${id}`);
            await fetchArmadas();
            window.dispatchEvent(new CustomEvent('armada-updated'));
        } catch (error) {
            alert('Gagal menghapus armada.');
            console.error(error);
        }
    }
};

onMounted(() => {
    fetchArmadas();
    window.addEventListener('armada-updated', fetchArmadas);
});

onUnmounted(() => {
    window.removeEventListener('armada-updated', fetchArmadas);
});
</script>

<style scoped>
.sidebar {
    width: 270px;
    height: 100vh;
    background-color: #1d4ed8;
    color: white;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    z-index: 100;
}

.logo-area {
    display: flex;
    align-items: center;
    padding: 20px;
    gap: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.15);
}

.logo-icon {
    background-color: white;
    color: #1d4ed8;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 900;
    font-size: 1.1rem;
}

.logo-text h2 { margin: 0; font-size: 1.05rem; font-weight: 700; }
.logo-text span { font-size: 0.65rem; letter-spacing: 1px; opacity: 0.8; }

.menu-container {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
}

.menu-container::-webkit-scrollbar { width: 4px; }
.menu-container::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

.menu-item {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.2s;
}

.menu-item:hover, .menu-item.active {
    background-color: rgba(255, 255, 255, 0.18);
}

.menu-icon { margin-right: 12px; width: 20px; height: 20px; }

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0 10px 5px;
}

.section-text {
    color: rgba(255, 255, 255, 0.85);
    font-weight: bold;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    cursor: default;
    user-select: none;
}

.badge {
    background-color: rgba(0, 0, 0, 0.25);
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: bold;
}

/* Accordion Armada Items */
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
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 15px;
    background-color: rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    transition: background 0.2s;
}

.armada-header:hover, .armada-header.expanded {
    background-color: rgba(255, 255, 255, 0.2);
}

.header-title {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    cursor: pointer;
    flex: 1;
}

.bus-icon {
    width: 20px;
    height: 20px;
    margin-top: 2px;
    flex-shrink: 0;
}

/* KOTAK INFORMASI ARMADA (3 BARIS) */
.armada-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.armada-nama {
    font-weight: 700;
    font-size: 0.95rem;
    color: #ffffff;
}

.armada-plat {
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
}

.armada-sopir {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.75);
}

/* Header Action Icons (Edit & Delete) */
.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 2px;
}

.btn-icon {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    opacity: 0.7;
    padding: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.2s;
}

.btn-icon:hover { opacity: 1; }
.btn-icon svg { width: 16px; height: 16px; }

.chevron { width: 16px; height: 16px; transition: transform 0.2s; cursor: pointer; }
.chevron.rotate { transform: rotate(180deg); }

/* Sub-menu Dropdown */
.sub-menu-dropdown {
    display: flex;
    flex-direction: column;
    padding-left: 20px;
    margin-top: 8px;
    gap: 6px;
}

.sub-link {
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none;
    font-size: 0.88rem;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.2s;
}

.sub-link:hover {
    background-color: rgba(255, 255, 255, 0.12);
    color: white;
}

/* Kartu Putih untuk Sub-menu Aktif */
.sub-link.active {
    background-color: #ffffff !important;
    color: #1d4ed8 !important;
    font-weight: bold;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
}

/* Dashed Add Button */
.btn-add-dashed {
    width: 100%;
    background-color: transparent;
    color: white;
    border: 1px dashed rgba(255, 255, 255, 0.5);
    padding: 10px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 5px;
    transition: all 0.2s;
}

.btn-add-dashed:hover {
    background-color: white;
    color: #1d4ed8;
}

.plus-circle { width: 18px; height: 18px; }

.margin-top { margin-top: 20px; }

/* User Profile */
.user-profile {
    padding: 15px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: rgba(0, 0, 0, 0.1);
}

.avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background-color: #3b82f6;
    display: flex;
    justify-content: center;
    align-items: center;
    border: 2px solid white;
}

.user-info h4 { margin: 0; font-size: 0.9rem; }
.user-info span { font-size: 0.7rem; opacity: 0.8; }

/* Modal Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    color: #333;
}

.modal-content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 360px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.modal-content h3 { margin-top: 0; margin-bottom: 15px; color: #1e293b; }
.form-group { margin-bottom: 12px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.85rem; color: #475569; }
.form-group input, .form-group select {
    width: 100%;
    padding: 9px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 0.9rem;
}

.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
.btn-cancel { background-color: #e2e8f0; color: #475569; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
.btn-save { background-color: #1d4ed8; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
.btn-save:hover { background-color: #1e40af; }
</style>