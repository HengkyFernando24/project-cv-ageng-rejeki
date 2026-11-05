<template>
    <div class="login-wrapper">
        <!-- Background Network Grid & Floating Ambient Bubbles -->
        <div class="network-bg">
            <div class="wave wave-1"></div>
            <div class="wave wave-2"></div>
            <div class="grid-lines"></div>

            <!-- Gelembung Latar Belakang (Ambient Bubbles) -->
            <div class="ambient-bubbles">
                <span v-for="n in 12" :key="n" class="ambient-bubble"></span>
            </div>
        </div>

        <!-- Gelembung Bertaburan (Muncul Saat Login Berhasil) -->
        <div v-if="showSuccessBubbles" class="success-bubbles-container">
            <span
                v-for="(bubble, index) in successBubbles"
                :key="index"
                class="success-bubble"
                :style="bubble.style"
            ></span>
        </div>

        <div class="login-card" :class="{ 'card-success': showSuccessBubbles }">
            <!-- Logo / Branding Area -->
            <div class="login-logo-container">
                <div class="logo-box">
                    <img
                        :src="'/images/logo-cvv.png'"
                        alt="Logo CV Ageng Rejeki"
                        class="login-logo-img"
                        @error="
                            $event.target.style.display = 'none';
                            $event.target.nextElementSibling.style.display =
                                'flex';
                        "
                    />
                    <div class="logo-fallback" style="display: none">AR</div>
                </div>
                <h2 class="login-title">CV Ageng Rejeki</h2>
                <p class="login-subtitle">
                    Masukkan nama pengguna dan kata sandi untuk masuk ke
                    dashboard.
                </p>
            </div>

            <form @submit.prevent="handleLogin" class="login-form">
                <!-- Input Nama -->
                <div class="input-group">
                    <label class="input-label" for="name">
                        Nama Pengguna
                    </label>
                    <div class="input-field-wrapper">
                        <span class="input-icon">
                            <svg
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                ></path>
                            </svg>
                        </span>
                        <input
                            v-model="form.name"
                            type="text"
                            id="name"
                            class="custom-input"
                            placeholder="Masukkan nama anda"
                            required
                        />
                    </div>
                </div>

                <!-- Input Password dengan Toggle Mata -->
                <div class="input-group">
                    <label class="input-label" for="password"> Password </label>
                    <div class="input-field-wrapper">
                        <span class="input-icon">
                            <svg
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                ></path>
                            </svg>
                        </span>
                        <input
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            class="custom-input input-password"
                            placeholder="Masukkan password"
                            required
                        />
                        <!-- Tombol Ikon Mata -->
                        <button
                            type="button"
                            class="toggle-password-btn"
                            @click="showPassword = !showPassword"
                            :title="
                                showPassword
                                    ? 'Sembunyikan Password'
                                    : 'Tampilkan Password'
                            "
                        >
                            <svg
                                v-if="showPassword"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                />
                            </svg>
                            <svg
                                v-else
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.018 10.018 0 014.122-.863c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9.88 9.88a3 3 0 104.24 4.24"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Notifikasi Berhasil Login -->
                <transition name="fade">
                    <div v-if="showSuccessBubbles" class="success-alert">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            ></path>
                        </svg>
                        <span>Selamat, Anda Berhasil Login!</span>
                    </div>
                </transition>

                <!-- Tampilkan Error Jika Ada -->
                <transition name="fade">
                    <div v-if="errorMessage" class="error-alert">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                            ></path>
                        </svg>
                        <span>{{ errorMessage }}</span>
                    </div>
                </transition>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    :disabled="isLoading || showSuccessBubbles"
                    class="submit-btn"
                    :class="{ 'btn-success': showSuccessBubbles }"
                >
                    <span
                        v-if="isLoading && !showSuccessBubbles"
                        class="spinner"
                    ></span>
                    <span>{{
                        showSuccessBubbles
                            ? "Membuka Dashboard..."
                            : isLoading
                              ? "Memproses..."
                              : "Masuk ke Dashboard"
                    }}</span>
                </button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

const router = useRouter();

const form = reactive({
    name: "",
    password: "",
});

const showPassword = ref(false);
const errorMessage = ref("");
const isLoading = ref(false);
const showSuccessBubbles = ref(false);
const successBubbles = ref([]);

// Fungsi Generate Gelembung Saat Login Berhasil
const triggerSuccessBubbles = () => {
    const list = [];
    const colors = [
        "rgba(255, 255, 255, 0.95)",
        "rgba(56, 189, 248, 0.9)",
        "rgba(14, 165, 233, 0.9)",
        "rgba(186, 230, 253, 0.95)",
    ];

    for (let i = 0; i < 32; i++) {
        const size = Math.floor(Math.random() * 25) + 15;
        list.push({
            style: {
                left: Math.random() * 100 + "vw",
                width: size + "px",
                height: size + "px",
                backgroundColor:
                    colors[Math.floor(Math.random() * colors.length)],
                animationDuration: Math.random() * 1.5 + 1.2 + "s",
                animationDelay: Math.random() * 0.4 + "s",
            },
        });
    }
    successBubbles.value = list;
    showSuccessBubbles.value = true;
};

const handleLogin = async () => {
    isLoading.value = true;
    errorMessage.value = "";

    try {
        const response = await axios.post("/api/login", {
            name: form.name,
            password: form.password,
        });

        localStorage.setItem("auth_token", response.data.access_token);
        axios.defaults.headers.common["Authorization"] =
            `Bearer ${response.data.access_token}`;

        // Jalankan Efek Gelembung & Notifikasi Sukses
        triggerSuccessBubbles();

        // Jeda 1.5 detik agar pesan sukses & gelembung terlihat jelas sebelum masuk dashboard
        setTimeout(() => {
            router.push("/dashboard");
        }, 1500);
    } catch (error) {
        if (error.response?.status === 401 || error.response?.status === 422) {
            errorMessage.value = error.response.data.message;
        } else if (error.response?.status === 429) {
            errorMessage.value =
                "Terlalu banyak percobaan, coba lagi sebentar.";
        } else {
            errorMessage.value = "Terjadi kesalahan pada server.";
        }
    } finally {
        isLoading.value = false;
    }
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

/* ============ WRAPPER & BACKGROUND ============ */
.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: "Plus Jakarta Sans", sans-serif;
    position: relative;
    overflow: hidden;
    padding: 20px;
    background: linear-gradient(135deg, #0a2540 0%, #0b4a8f 45%, #0ea5e9 100%);
    background-size: 200% 200%;
    animation: bgShift 14s ease-in-out infinite alternate;
}

@keyframes bgShift {
    from {
        background-position: 0% 50%;
    }
    to {
        background-position: 100% 50%;
    }
}

.network-bg {
    position: absolute;
    inset: 0;
    overflow: hidden;
    z-index: 1;
}

.grid-lines {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(
            to right,
            rgba(255, 255, 255, 0.06) 1px,
            transparent 1px
        ),
        linear-gradient(
            to bottom,
            rgba(255, 255, 255, 0.06) 1px,
            transparent 1px
        );
    background-size: 40px 40px;
    -webkit-mask-image: radial-gradient(
        circle at center,
        #000 20%,
        transparent 75%
    );
    mask-image: radial-gradient(circle at center, #000 20%, transparent 75%);
    animation: gridDrift 20s linear infinite;
}

@keyframes gridDrift {
    to {
        background-position: 40px 40px;
    }
}

/* kurangi kabut agar warna tidak pudar */
.wave {
    position: absolute;
    width: 200%;
    height: 200%;
    opacity: 0.18;
    border-radius: 40%;
    top: -50%;
    left: -50%;
}

.wave-1 {
    background: radial-gradient(circle, #38bdf8 0%, transparent 70%);
    animation: rotateWave 18s infinite linear;
}

.wave-2 {
    background: radial-gradient(circle, #0ea5e9 0%, transparent 65%);
    animation: rotateWave 28s infinite linear reverse;
}

@keyframes rotateWave {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

/* ============ AMBIENT BUBBLES ============ */
.ambient-bubbles {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.ambient-bubble {
    position: absolute;
    bottom: -60px;
    background: radial-gradient(
        circle at 30% 30%,
        rgba(255, 255, 255, 0.6),
        rgba(56, 189, 248, 0.25)
    );
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 50%;
    box-shadow:
        0 0 20px rgba(125, 211, 252, 0.35),
        inset 0 0 10px rgba(255, 255, 255, 0.5);
    animation: floatAmbient 10s infinite ease-in-out;
}

.ambient-bubble:nth-child(1) {
    left: 8%;
    width: 44px;
    height: 44px;
    animation-duration: 9s;
    animation-delay: 0s;
}
.ambient-bubble:nth-child(2) {
    left: 18%;
    width: 24px;
    height: 24px;
    animation-duration: 13s;
    animation-delay: 2s;
}
.ambient-bubble:nth-child(3) {
    left: 32%;
    width: 52px;
    height: 52px;
    animation-duration: 10s;
    animation-delay: 4s;
}
.ambient-bubble:nth-child(4) {
    left: 48%;
    width: 32px;
    height: 32px;
    animation-duration: 12s;
    animation-delay: 1s;
}
.ambient-bubble:nth-child(5) {
    left: 62%;
    width: 58px;
    height: 58px;
    animation-duration: 14s;
    animation-delay: 3s;
}
.ambient-bubble:nth-child(6) {
    left: 74%;
    width: 28px;
    height: 28px;
    animation-duration: 8s;
    animation-delay: 5s;
}
.ambient-bubble:nth-child(7) {
    left: 84%;
    width: 48px;
    height: 48px;
    animation-duration: 11s;
    animation-delay: 2s;
}
.ambient-bubble:nth-child(8) {
    left: 93%;
    width: 36px;
    height: 36px;
    animation-duration: 9s;
    animation-delay: 6s;
}
.ambient-bubble:nth-child(9) {
    left: 4%;
    width: 28px;
    height: 28px;
    animation-duration: 15s;
    animation-delay: 3s;
}
.ambient-bubble:nth-child(10) {
    left: 40%;
    width: 22px;
    height: 22px;
    animation-duration: 10s;
    animation-delay: 7s;
}
.ambient-bubble:nth-child(11) {
    left: 56%;
    width: 40px;
    height: 40px;
    animation-duration: 12s;
    animation-delay: 4s;
}
.ambient-bubble:nth-child(12) {
    left: 78%;
    width: 26px;
    height: 26px;
    animation-duration: 8s;
    animation-delay: 1s;
}

@keyframes floatAmbient {
    0% {
        transform: translateY(0) translateX(0) scale(0.7);
        opacity: 0;
    }
    20% {
        opacity: 0.9;
    }
    50% {
        transform: translateY(-55vh) translateX(18px) scale(1);
    }
    80% {
        opacity: 0.9;
    }
    100% {
        transform: translateY(-110vh) translateX(-10px) scale(1.3);
        opacity: 0;
    }
}

/* ============ SUCCESS BUBBLES ============ */
.success-bubbles-container {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 9999;
}

.success-bubble {
    position: absolute;
    bottom: -50px;
    border-radius: 50%;
    box-shadow:
        0 0 25px rgba(255, 255, 255, 0.95),
        0 0 12px rgba(56, 189, 248, 0.9);
    animation: riseBubble ease-out forwards;
}

@keyframes riseBubble {
    0% {
        transform: translateY(0) scale(0.5);
        opacity: 1;
    }
    100% {
        transform: translateY(-110vh) scale(1.5);
        opacity: 0;
    }
}

/* ============ CARD (GLASSMORPHISM) ============ */
.login-card {
    position: relative;
    z-index: 10;
    background: #ffffff;
    padding: 44px 38px;
    border-radius: 28px;
    /* MODIFIKASI: Menghilangkan efek bayangan timbul, hanya menyisakan border tipis */
    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.4);
    width: 100%;
    max-width: 420px;
    /* MODIFIKASI: Menghapus transisi transform */
    transition: box-shadow 0.4s ease;
    animation: cardIn 0.7s cubic-bezier(0.22, 1, 0.36, 1);
}

.login-card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: inherit;
    padding: 3px;
    background: conic-gradient(
        from var(--angle, 0deg),
        #0ea5e9,
        #0a2540,
        #22d3ee,
        #0369a1,
        #0ea5e9
    );
    -webkit-mask:
        linear-gradient(#000 0 0) content-box,
        linear-gradient(#000 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events: none;
    animation: borderSpin 6s linear infinite;
}

@property --angle {
    syntax: "<angle>";
    initial-value: 0deg;
    inherits: false;
}

@keyframes borderSpin {
    to {
        --angle: 360deg;
    }
}

.login-card:hover {
    /* MODIFIKASI: Menghapus efek translate (naik) dan bayangan tambahan saat di-hover */
    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.4);
}

.card-success,
.card-success:hover {
    /* MODIFIKASI: Menghapus efek scale dan bayangan tebal */
    box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.4);
}

.card-success::before {
    background: conic-gradient(
        from var(--angle, 0deg),
        rgba(16, 185, 129, 0.2),
        #34d399,
        rgba(16, 185, 129, 0.2) 50%,
        #34d399,
        rgba(16, 185, 129, 0.2)
    );
}

@keyframes cardIn {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ============ LOGO & JUDUL ============ */
.login-logo-container {
    text-align: center;
    margin-bottom: 30px;
}

.logo-box {
    width: 78px;
    height: 78px;
    background: #f0f9ff;
    border-radius: 22px;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow:
        0 10px 24px -6px rgba(3, 105, 161, 0.45),
        0 0 0 4px #e0f2fe;
    overflow: hidden;
    padding: 6px;
    animation:
        logoPop 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s both,
        logoFloat 4s ease-in-out 1s infinite;
    transition: transform 0.3s ease;
}

.logo-box:hover {
    transform: rotate(-6deg) scale(1.08);
}

@keyframes logoPop {
    from {
        opacity: 0;
        transform: scale(0.4) rotate(-15deg);
    }
    to {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
}

@keyframes logoFloat {
    0%,
    100% {
        translate: 0 0;
    }
    50% {
        translate: 0 -6px;
    }
}

.login-logo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.logo-fallback {
    font-weight: 800;
    color: #0284c7;
    font-size: 1.3rem;
}

.login-title {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0;
    letter-spacing: -0.02em;
    background: linear-gradient(90deg, #0a2540 0%, #0284c7 50%, #0a2540 100%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation:
        titleShine 5s linear infinite,
        fadeUp 0.6s ease 0.25s both;
}

@keyframes titleShine {
    to {
        background-position: 200% center;
    }
}

.login-subtitle {
    font-size: 0.84rem;
    color: #475569;
    margin-top: 6px;
    font-weight: 500;
    animation: fadeUp 0.6s ease 0.35s both;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ============ FORM ============ */
.login-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    animation: fadeUp 0.6s ease both;
}

.input-group:nth-child(1) {
    animation-delay: 0.4s;
}
.input-group:nth-child(2) {
    animation-delay: 0.5s;
}

.input-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: 0.02em;
    transition: color 0.2s ease;
}

.input-group:focus-within .input-label {
    color: #0369a1;
}

.input-field-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 15px;
    z-index: 1; /* TAMBAH */
    color: #64748b;
    display: flex;
    align-items: center;
    transition:
        color 0.25s ease,
        transform 0.25s ease;
    pointer-events: none;
}

.input-icon svg {
    width: 18px;
    height: 18px;
}

.input-field-wrapper:focus-within .input-icon {
    color: #0284c7;
    transform: scale(1.15);
}

.custom-input {
    width: 100%;
    padding: 13px 14px 13px 44px;
    background: #f1f5f9;
    border: 2px solid #cbd5e1;
    border-radius: 14px;
    font-size: 0.9rem;
    color: #0f172a;
    font-family: inherit;
    transition: all 0.25s ease;
    box-sizing: border-box;
}

.custom-input::placeholder {
    color: #94a3b8;
    transition:
        transform 0.25s ease,
        opacity 0.25s ease;
}

.custom-input:focus::placeholder {
    transform: translateX(6px);
    opacity: 0.4;
}

.input-password {
    padding-right: 46px;
}

.custom-input:hover {
    border-color: #38bdf8;
    background: #ffffff;
}

.custom-input:focus {
    outline: none;
    background: #ffffff;
    border-color: #0284c7;
    box-shadow:
        0 0 0 4px rgba(2, 132, 199, 0.2),
        0 8px 20px -8px rgba(2, 132, 199, 0.5);
    /* transform: translateY(-1px);  <-- HAPUS */
}

/* Autofill browser agar tidak jadi putih/kuning */
.custom-input:-webkit-autofill,
.custom-input:-webkit-autofill:focus {
    -webkit-text-fill-color: #0f172a;
    -webkit-box-shadow: 0 0 0 1000px #f1f5f9 inset;
    transition: background-color 9999s ease-in-out 0s;
    caret-color: #0f172a;
}

.toggle-password-btn {
    position: absolute;
    right: 12px;
    z-index: 1;
    background: transparent;
    border: none;
    color: #64748b;
    cursor: pointer;
    padding: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.toggle-password-btn:hover {
    color: #0369a1;
    background-color: #e0f2fe;
    transform: scale(1.1);
}

.toggle-password-btn:active {
    transform: scale(0.92);
}

.toggle-password-btn svg {
    width: 18px;
    height: 18px;
}

/* ============ ALERT ============ */
.success-alert {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #ecfdf5;
    border: 1.5px solid #10b981;
    color: #065f46;
    padding: 11px 14px;
    border-radius: 12px;
    font-size: 0.84rem;
    font-weight: 700;
}

.success-alert svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    color: #059669;
}

.error-alert {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fef2f2;
    border: 1.5px solid #ef4444;
    color: #991b1b;
    padding: 11px 14px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 600;
    animation: shake 0.45s ease;
}

.error-alert svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: #dc2626;
}

@keyframes shake {
    0%,
    100% {
        transform: translateX(0);
    }
    20%,
    60% {
        transform: translateX(-6px);
    }
    40%,
    80% {
        transform: translateX(6px);
    }
}

/* ============ TOMBOL SUBMIT ============ */
.submit-btn {
    position: relative;
    overflow: hidden;
    width: 100%;
    background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 55%, #0a2540 100%);
    background-size: 200% 200%;
    color: #ffffff;
    font-weight: 700;
    padding: 14px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    font-size: 0.93rem;
    font-family: inherit;
    letter-spacing: 0.01em;
    box-shadow:
        0 10px 24px -6px rgba(3, 105, 161, 0.8),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 6px;
    animation: fadeUp 0.6s ease 0.6s both;
}

/* Efek kilau yang menyapu saat hover */
.submit-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -80%;
    width: 50%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255, 255, 255, 0.45),
        transparent
    );
    transform: skewX(-20deg);
    pointer-events: none;
}

.submit-btn:hover:not(:disabled) {
    background-position: 100% 100%;
    transform: translateY(-2px);
    box-shadow: 0 16px 30px -6px rgba(2, 132, 199, 0.85);
}

.submit-btn:hover:not(:disabled)::before {
    left: 130%;
    transition: left 0.7s ease;
}

.submit-btn:active:not(:disabled) {
    transform: translateY(0) scale(0.98);
}

.submit-btn.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    box-shadow: 0 8px 22px -6px rgba(16, 185, 129, 0.6) !important;
}

.submit-btn:disabled {
    opacity: 0.92;
    cursor: not-allowed;
}

.spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #ffffff;
    animation: spin 0.7s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* ============ TRANSISI VUE ============ */
.fade-enter-active,
.fade-leave-active {
    transition:
        opacity 0.3s ease,
        transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}

/* ============ RESPONSIF & AKSESIBILITAS ============ */
@media (max-width: 480px) {
    .login-card {
        padding: 34px 24px;
        border-radius: 24px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
