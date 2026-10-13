<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login } from '../auth';

// Dashboard berada di alamat utama "/"
const HALAMAN_SETELAH_LOGIN = '/';

const router = useRouter();
const route = useRoute();

const username = ref('');
const password = ref('');
const lihatPassword = ref(false);
const memuat = ref(false);
const galat = ref('');

// Setelah login, kembali ke halaman yang tadi dituju (kalau ada), selain itu ke dashboard
const tujuan = computed(() => {
  const n = route.query.next;
  const aman = typeof n === 'string' && n.startsWith('/') && !n.startsWith('//') && !n.startsWith('/login');
  return aman ? n : HALAMAN_SETELAH_LOGIN;
});

const kirim = async () => {
  if (memuat.value) return;
  galat.value = '';

  if (!username.value.trim() || !password.value) {
    galat.value = 'Isi username dan password terlebih dahulu.';
    return;
  }

  memuat.value = true;
  try {
    await login(username.value.trim(), password.value);
    router.replace(tujuan.value);
  } catch (e) {
    const status = e.response?.status;
    if (status === 422) {
      galat.value = e.response.data?.errors?.username?.[0] || 'Username atau password salah. Periksa lagi lalu coba kembali.';
    } else if (status === 429) {
      galat.value = 'Terlalu banyak percobaan masuk. Tunggu satu menit, lalu coba lagi.';
    } else {
      galat.value = 'Tidak dapat terhubung ke server. Periksa koneksi, lalu coba lagi.';
    }
    password.value = '';
  } finally {
    memuat.value = false;
  }
};
</script>

<template>
  <div class="min-h-screen bg-[#f4f7fb] font-sans flex items-center justify-center p-4 md:p-6">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden grid grid-cols-1 md:grid-cols-2">

      <!-- Panel biru: identitas perusahaan, sama dengan banner dashboard -->
      <div class="bg-[#1e3a8a] text-white p-6 md:p-10 flex flex-col justify-between gap-6 md:gap-10">
        <div class="space-y-4">
          <span class="inline-block bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full">
            Desa Sidomulyo | BK 9, Belitang
          </span>

          <div class="flex items-center gap-3">
            <div class="bg-white/10 p-2.5 rounded-xl">
              <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" /><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z" /></svg>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide">CV Ageng Rejeki</h1>
          </div>

          <p class="text-blue-200 text-sm md:text-base max-w-sm">
            Disiplin Hari Ini Adalah Keberhasilan di Masa Depan. Lakukan yang Terbaik, Meski Tak Ada yang Melihat.
          </p>
        </div>

        <p class="hidden md:block text-xs text-blue-200">
          Pantau perjalanan, tonase, servis, dan pendapatan setiap armada dalam satu tempat.
        </p>
      </div>

      <!-- Formulir login -->
      <div class="p-6 md:p-10 flex flex-col justify-center">
        <h2 class="text-lg font-bold text-[#1e3a8a] pl-3 border-l-[3px] border-[#2563eb]">Masuk ke dashboard</h2>
        <p class="text-sm text-gray-500 mt-1.5 mb-6 ml-[15px]">Gunakan username dan password yang diberikan admin.</p>

        <form @submit.prevent="kirim" class="space-y-4" novalidate>
          <div>
            <label for="login-username" class="block text-xs font-bold text-gray-500 mb-1.5">Username</label>
            <input
              id="login-username"
              v-model="username"
              type="text"
              autocomplete="username"
              autocapitalize="none"
              spellcheck="false"
              autofocus
              :disabled="memuat"
              class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-[#2563eb] disabled:bg-gray-50"
              placeholder="Masukkan username"
            />
          </div>

          <div>
            <label for="login-password" class="block text-xs font-bold text-gray-500 mb-1.5">Password</label>
            <div class="relative">
              <input
                id="login-password"
                v-model="password"
                :type="lihatPassword ? 'text' : 'password'"
                autocomplete="current-password"
                :disabled="memuat"
                class="w-full rounded-lg border border-gray-200 bg-white pl-3 pr-11 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-[#2563eb] disabled:bg-gray-50"
                placeholder="Masukkan password"
              />
              <button
                type="button"
                @click="lihatPassword = !lihatPassword"
                :aria-label="lihatPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                :aria-pressed="lihatPassword"
                class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-[#2563eb] focus:outline-none focus-visible:text-[#2563eb] cursor-pointer"
              >
                <svg v-if="!lihatPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
              </button>
            </div>
          </div>

          <p v-if="galat" role="alert" class="text-sm font-semibold text-red-600 bg-red-50 border border-red-200 rounded-xl px-4 py-2">{{ galat }}</p>

          <button
            type="submit"
            :disabled="memuat"
            class="w-full flex items-center justify-center gap-2 bg-[#2563eb] hover:bg-blue-700 text-white font-bold text-sm rounded-lg py-2.5 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-300 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer"
          >
            <svg v-if="memuat" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
            {{ memuat ? 'Memeriksa...' : 'Masuk' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>