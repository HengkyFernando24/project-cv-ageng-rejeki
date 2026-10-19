import axios from 'axios';
import { ref, computed } from 'vue';

// Samakan kunci dengan Login.vue dan router/index.js
const KUNCI_TOKEN = 'auth_token';
const KUNCI_USER = 'user_data';

// ===== Penyimpanan browser =====
const baca = (kunci) => {
  try { return localStorage.getItem(kunci); } catch { return null; }
};
const tulis = (kunci, nilai) => {
  try {
    if (nilai === null) localStorage.removeItem(kunci);
    else localStorage.setItem(kunci, nilai);
  } catch { }
};
const urai = (teks) => {
  try { return JSON.parse(teks); } catch { return null; }
};

// ===== Status login =====
export const token = ref(baca(KUNCI_TOKEN) || '');
export const pengguna = ref(urai(baca(KUNCI_USER)));
export const sudahLogin = computed(() => token.value !== '');

// ===== Header axios otomatis =====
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
export const login = async (name, password) => {
  const { data } = await axios.post('/api/login', { name, password });
  token.value = data.access_token;
  pengguna.value = data.user;
  tulis(KUNCI_TOKEN, data.access_token);
  tulis(KUNCI_USER, JSON.stringify(data.user));
  pasangHeader();
};

export const logout = async () => {
  try {
    await axios.post('/api/logout');
  } catch { }
  hapus();
};

// ===== Interceptor Axios =====
export const pasangInterceptor = (router) => {
  routerAktif = router;

  // Selalu ambil token terbaru dari localStorage
  axios.interceptors.request.use(
  (config) => {
    // Jangan kirim token ke endpoint login
    if (config.url && config.url.includes('/api/login')) {
      delete config.headers.Authorization;
      return config;
    }
    const tokenSekarang = baca(KUNCI_TOKEN);
    if (tokenSekarang) {
      config.headers.Authorization = `Bearer ${tokenSekarang}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

  // Jika token ditolak server (401), arahkan ke halaman login
axios.interceptors.response.use(
  (respons) => respons,
  (galat) => {
    const urlLogin = galat.config?.url?.includes('/api/login');
    if (galat.response?.status === 401 && sudahLogin.value && !urlLogin) {
      keHalamanLogin();
    }
    return Promise.reject(galat);
  }
);
};