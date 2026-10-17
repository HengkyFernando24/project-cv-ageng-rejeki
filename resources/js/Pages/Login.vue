<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
      <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Login CV Ageng</h2>
      
      <form @submit.prevent="handleLogin">
        <!-- Input Nama -->
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
            Nama
          </label>
          <input 
            v-model="form.name" 
            type="text" 
            id="name" 
            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan nama"
            required
          >
        </div>

        <!-- Input Password -->
        <div class="mb-6">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
            Password
          </label>
          <input 
            v-model="form.password" 
            type="password" 
            id="password" 
            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan password"
            required
          >
        </div>

        <!-- Tampilkan Error Jika Ada -->
        <div v-if="errorMessage" class="mb-4 text-red-500 text-sm text-center">
          {{ errorMessage }}
        </div>

        <!-- Tombol Submit -->
        <button 
          type="submit" 
          :disabled="isLoading"
          class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200 disabled:opacity-50"
        >
          {{ isLoading ? 'Memproses...' : 'Login' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();

const form = reactive({
  name: '', // Mengubah email menjadi name
  password: ''
});

const errorMessage = ref('');
const isLoading = ref(false);

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = '';

  try {
    const response = await axios.post('/api/login', {
      name: form.name, // Mengirimkan name, bukan email
      password: form.password
    });

    // Simpan token ke localStorage
    localStorage.setItem('auth_token', response.data.access_token);
    
    // Set default header authorization untuk request axios selanjutnya
    axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.access_token}`;

    // Arahkan ke halaman dashboard
    router.push('/dashboard'); 
    
  } catch (error) {
    if (error.response && error.response.status === 401) {
      errorMessage.value = error.response.data.message;
    } else {
      errorMessage.value = 'Terjadi kesalahan pada server.';
    }
  } finally {
    isLoading.value = false;
  }
};
</script>