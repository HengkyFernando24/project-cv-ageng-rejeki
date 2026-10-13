import axios from 'axios';
import { ref, computed } from 'vue';

const KUNCI_TOKEN = 'ageng_rejeki_token';
const KUNCI_USER = 'ageng_rejeki_user';

// ===== Penyimpanan browser (aman bila localStorage tidak tersedia) =====
const baca = (kunci) => {
  try { return localStorage.getItem(kunci); } catch { return null; }
};
const tulis = (kunci, nilai) => {
  try {
    if (nilai === null) localStorage.removeItem(kunci);
    else localStorage.setItem(kunci, nilai);
  } catch { /* penyimpanan browser tidak tersedia */ }
};
const urai = (teks) => {
  try { return JSON.parse(teks); } catch { return null; }
};

// ===== Status login =====
export const token = ref(baca(KUNCI_TOKEN) || '');
export const pengguna = ref(urai(baca(KUNCI_USER)));
export const sudahLogin = computed(() => token.value !== '');

// ===== Header axios: semua request /api otomatis membawa token =====
axios.defaults.headers.common.Accept = 'application/json';

const pasangHeader = () => {
  if (token.value) axios.defaults.headers.common.Authorization = `Bearer ${token.value}`;
  else delete axios.defaults.headers.common.Authorization;
};
pasangHeader();

const hapus = () => {
  token.value = '';
  pengguna.value = null;
  tulis(KUNCI_TOKEN, null);
  tulis(KUNCI_USER, null);
  pasangHeader();
};

// ===== Kembali ke halaman login saat sesi habis =====
let routerAktif = null;

const keHalamanLogin = () => {
  hapus();
  if (!routerAktif) return;
  const sekarang = routerAktif.currentRoute.value;
  if (sekarang.path === '/login') return;
  routerAktif.replace({ path: '/login', query: { next: sekarang.fullPath } });
};

// ===== Dukungan fetch() bawaan browser =====
// Bila ada halaman yang memakai fetch() (bukan axios), request ke /api tetap membawa token.
const fetchAsli = window.fetch.bind(window);

const alamatFetch = (input) => {
  if (typeof input === 'string') return input;
  if (input instanceof URL) return input.href;
  return input?.url || '';
};

window.fetch = async (input, init = {}) => {
  const alamat = alamatFetch(input);
  const keApi = alamat.startsWith('/api') || alamat.startsWith(`${window.location.origin}/api`);

  if (keApi && token.value) {
    const headers = new Headers(init.headers ?? (input instanceof Request ? input.headers : undefined));
    headers.set('Authorization', `Bearer ${token.value}`);
    if (!headers.has('Accept')) headers.set('Accept', 'application/json');
    init = { ...init, headers };
  }

  const respons = await fetchAsli(input, init);
  if (keApi && respons.status === 401 && sudahLogin.value) keHalamanLogin();
  return respons;
};

// ===== Aksi =====
export const login = async (username, password) => {
  const { data } = await axios.post('/api/login', { username, password });
  token.value = data.token;
  pengguna.value = data.user;
  tulis(KUNCI_TOKEN, data.token);
  tulis(KUNCI_USER, JSON.stringify(data.user));
  pasangHeader();
};

export const logout = async () => {
  try {
    await axios.post('/api/logout');
  } catch { /* token mungkin sudah kedaluwarsa, tetap lanjut keluar */ }
  hapus();
};

// Bila server menjawab 401 (token tidak valid / kedaluwarsa), kembalikan ke halaman login
export const pasangInterceptor = (router) => {
  routerAktif = router;
  axios.interceptors.response.use(
    (respons) => respons,
    (galat) => {
      if (galat.response?.status === 401 && sudahLogin.value) keHalamanLogin();
      return Promise.reject(galat);
    }
  );
};