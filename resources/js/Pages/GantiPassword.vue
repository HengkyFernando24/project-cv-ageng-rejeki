<template>
    <div class="cp-wrapper">
        <!-- Latar belakang: gelombang, grid, dan gelembung (sama seperti login) -->
        <div class="network-bg" aria-hidden="true">
            <div class="wave wave-1"></div>
            <div class="wave wave-2"></div>
            <div class="grid-lines"></div>

            <div class="ambient-bubbles">
                <span v-for="n in 12" :key="n" class="ambient-bubble"></span>
            </div>
        </div>

        <div class="cp-content" ref="contentEl">
            <div class="cp-card" :class="{ 'card-success': successMessage }">
                <!-- Header -->
                <div class="cp-header">
                    <div class="cp-icon-box">
                        <svg
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="7.5" cy="15.5" r="4.5" />
                            <path d="M10.7 12.3L21 2" />
                            <path d="M16 7l3 3" />
                            <path d="M14 9l2 2" />
                        </svg>
                    </div>
                    <h2 class="cp-title">Ganti Password</h2>
                    <p class="cp-subtitle">
                        Pastikan password baru sulit ditebak orang lain
                    </p>
                </div>

                <form @submit.prevent="handleSubmit" class="cp-form">
                    <div
                        v-for="(field, i) in fields"
                        :key="field.key"
                        class="input-group"
                        :style="{ animationDelay: 0.15 + i * 0.08 + 's' }"
                    >
                        <label class="input-label" :for="field.key">
                            {{ field.label }}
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
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    ></path>
                                </svg>
                            </span>

                            <input
                                :id="field.key"
                                v-model="form[field.key]"
                                :type="show[field.key] ? 'text' : 'password'"
                                :placeholder="field.placeholder"
                                :autocomplete="field.autocomplete"
                                class="custom-input input-password"
                                :class="{ 'has-error': errors[field.key] }"
                                required
                            />

                            <button
                                type="button"
                                class="toggle-password-btn"
                                @click="show[field.key] = !show[field.key]"
                                :title="
                                    show[field.key]
                                        ? 'Sembunyikan Password'
                                        : 'Tampilkan Password'
                                "
                            >
                                <svg
                                    v-if="show[field.key]"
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

                        <!-- Indikator kekuatan (khusus password baru) -->
                        <div
                            v-if="field.key === 'password' && form.password"
                            class="strength"
                        >
                            <div class="strength-bars">
                                <span
                                    v-for="n in 4"
                                    :key="n"
                                    class="bar"
                                    :class="
                                        n <= strength.score ? strength.cls : ''
                                    "
                                ></span>
                            </div>
                            <span class="strength-text" :class="strength.cls">
                                {{ strength.label }}
                            </span>
                        </div>

                        <!-- Kecocokan konfirmasi -->
                        <small
                            v-if="
                                field.key === 'password_confirmation' &&
                                form.password_confirmation &&
                                !errors.password_confirmation
                            "
                            class="match-hint"
                            :class="isMatch ? 'ok' : 'no'"
                        >
                            {{
                                isMatch
                                    ? "Password cocok"
                                    : "Password belum cocok"
                            }}
                        </small>

                        <small v-if="errors[field.key]" class="field-error">
                            {{ errors[field.key][0] }}
                        </small>
                    </div>

                    <!-- Notifikasi berhasil -->
                    <transition name="fade">
                        <div v-if="successMessage" class="success-alert">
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
                            <span>{{ successMessage }}</span>
                        </div>
                    </transition>

                    <!-- Notifikasi error -->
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

                    <!-- Tombol simpan -->
                    <button
                        type="submit"
                        class="submit-btn"
                        :disabled="isLoading"
                    >
                        <span v-if="isLoading" class="spinner"></span>
                        <span>{{
                            isLoading ? "Memproses..." : "Simpan Password Baru"
                        }}</span>
                    </button>

                    <!-- Tombol kembali -->
                    <router-link to="/" class="btn-secondary">
                        Kembali ke Dashboard
                    </router-link>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import {
    reactive,
    ref,
    computed,
    watch,
    nextTick,
    onMounted,
    onBeforeUnmount,
} from "vue";
import axios from "axios";

const fields = [
    {
        key: "current_password",
        label: "Password Lama",
        placeholder: "Masukkan password lama",
        autocomplete: "current-password",
    },
    {
        key: "password",
        label: "Password Baru",
        placeholder: "Minimal 8 karakter, huruf & angka",
        autocomplete: "new-password",
    },
    {
        key: "password_confirmation",
        label: "Konfirmasi Password Baru",
        placeholder: "Ulangi password baru",
        autocomplete: "new-password",
    },
];

const form = reactive({
    current_password: "",
    password: "",
    password_confirmation: "",
});
const show = reactive({
    current_password: false,
    password: false,
    password_confirmation: false,
});

const errors = ref({});
const errorMessage = ref("");
const successMessage = ref("");
const isLoading = ref(false);

// Pas satu layar: kartu diperkecil hanya sebesar yang dibutuhkan, tidak lebih
const contentEl = ref(null);
const SCREEN_GAP = 24; // jarak aman atas + bawah (px)
const MIN_SCALE = 0.5;

const fitToScreen = () => {
    const el = contentEl.value;
    if (!el) return;
    el.style.zoom = 1; // ukur tinggi asli dulu
    const natural = el.offsetHeight;
    const available = window.innerHeight - SCREEN_GAP;
    const scale = Math.max(MIN_SCALE, Math.min(1, available / natural));
    el.style.zoom = scale;
};

let fitFrame = 0;
const scheduleFit = () => {
    cancelAnimationFrame(fitFrame);
    fitFrame = requestAnimationFrame(fitToScreen);
};

onMounted(() => {
    document.documentElement.style.overflow = "hidden";
    document.body.style.overflow = "hidden";
    fitToScreen();
    window.addEventListener("resize", scheduleFit);
});
onBeforeUnmount(() => {
    document.documentElement.style.overflow = "";
    document.body.style.overflow = "";
    window.removeEventListener("resize", scheduleFit);
    cancelAnimationFrame(fitFrame);
});

// Ukur ulang hanya saat tinggi kartu berubah (error, indikator, notifikasi).
// Memakai boolean agar tidak terpicu di setiap ketikan.
watch(
    [
        errors,
        errorMessage,
        successMessage,
        () => !!form.password,
        () => !!form.password_confirmation,
    ],
    () => nextTick(scheduleFit),
    { deep: true },
);

// Kecocokan password baru & konfirmasi
const isMatch = computed(
    () => form.password !== "" && form.password === form.password_confirmation,
);

// Kekuatan password
const strength = computed(() => {
    const p = form.password;
    let score = 0;
    if (p.length >= 8) score++;
    if (/[a-zA-Z]/.test(p) && /\d/.test(p)) score++;
    if (/[A-Z]/.test(p) && /[a-z]/.test(p)) score++;
    if (/[^A-Za-z0-9]/.test(p) || p.length >= 12) score++;

    const map = [
        { label: "Terlalu lemah", cls: "weak" },
        { label: "Lemah", cls: "weak" },
        { label: "Cukup", cls: "medium" },
        { label: "Kuat", cls: "good" },
        { label: "Sangat kuat", cls: "strong" },
    ];
    return { score, ...map[score] };
});

// Cek yang jelas-jelas salah di browser, tanpa menunggu server
const validateLocally = () => {
    const found = {};
    const p = form.password;
    if (p.length < 8 || !/[a-zA-Z]/.test(p) || !/\d/.test(p)) {
        found.password = [
            "Password baru minimal 8 karakter, kombinasi huruf & angka.",
        ];
    }
    if (p !== form.password_confirmation) {
        found.password_confirmation = ["Konfirmasi password tidak cocok."];
    }
    return found;
};

const handleSubmit = async () => {
    if (isLoading.value) return;

    errors.value = {};
    errorMessage.value = "";
    successMessage.value = "";

    const localErrors = validateLocally();
    if (Object.keys(localErrors).length) {
        errors.value = localErrors;
        return;
    }

    isLoading.value = true;

    try {
        const { data } = await axios.post("/api/change-password", form);
        successMessage.value = data.message || "Password berhasil diubah.";

        form.current_password = "";
        form.password = "";
        form.password_confirmation = "";
        show.current_password = false;
        show.password = false;
        show.password_confirmation = false;
    } catch (error) {
        const status = error.response?.status;

        if (status === 422) {
            errors.value = error.response.data.errors || {};
        } else if (status === 401) {
            errorMessage.value = "Sesi berakhir, silakan login kembali.";
        } else if (status === 429) {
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

/* ============ WRAPPER & LATAR (SAMA SEPERTI LOGIN) ============ */
.cp-wrapper {
    position: relative;
    height: 100vh;
    height: 100dvh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, sans-serif;
    background: linear-gradient(135deg, #0a2540 0%, #0b4a8f 45%, #0ea5e9 100%);
    background-size: 200% 200%;
    animation: bgShift 14s ease-in-out infinite alternate;
    overflow: hidden;
    box-sizing: border-box;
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
    pointer-events: none;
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

.wave {
    position: absolute;
    width: 200%;
    height: 200%;
    opacity: 0.18;
    border-radius: 40%;
    top: -50%;
    left: -50%;
    will-change: transform;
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

/* ============ GELEMBUNG LATAR ============ */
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
    will-change: transform, opacity;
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

.cp-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 460px;
    display: flex;
    flex-direction: column;
}

/* ============ KARTU ============ */
.cp-card {
    position: relative;
    background: #ffffff;
    padding: 36px 34px;
    border-radius: 28px;
    box-shadow: 0 24px 50px -20px rgba(10, 37, 64, 0.35);
    animation: cardIn 0.7s cubic-bezier(0.22, 1, 0.36, 1);
}

.cp-card::before {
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

/* ============ HEADER ============ */
.cp-header {
    text-align: center;
    margin-bottom: 26px;
}
.cp-icon-box {
    width: 66px;
    height: 66px;
    margin: 0 auto 14px;
    border-radius: 20px;
    background: linear-gradient(135deg, #0ea5e9 0%, #1d4ed8 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow:
        0 10px 24px -6px rgba(3, 105, 161, 0.55),
        0 0 0 4px #e0f2fe;
    animation:
        logoPop 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s both,
        logoFloat 4s ease-in-out 1s infinite;
}
.cp-icon-box svg {
    width: 30px;
    height: 30px;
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
        translate: 0 -5px;
    }
}

.cp-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 800;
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
.cp-subtitle {
    margin: 6px 0 0;
    font-size: 0.84rem;
    color: #475569;
    font-weight: 500;
    animation: fadeUp 0.6s ease 0.35s both;
}

/* ============ FORM ============ */
.cp-form {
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
.input-password {
    padding-right: 46px;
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
}
.custom-input.has-error {
    border-color: #ef4444;
    background: #fff;
}
.custom-input.has-error:focus {
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.18);
}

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

/* Pesan error per field */
.field-error {
    color: #dc2626;
    font-size: 0.78rem;
    font-weight: 600;
}

/* Kekuatan password */
.strength {
    display: flex;
    align-items: center;
    gap: 10px;
}
.strength-bars {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 5px;
}
.bar {
    height: 5px;
    border-radius: 999px;
    background: #e2e8f0;
    transition: background-color 0.25s ease;
}
.bar.weak {
    background: #ef4444;
}
.bar.medium {
    background: #f59e0b;
}
.bar.good {
    background: #0ea5e9;
}
.bar.strong {
    background: #10b981;
}

.strength-text {
    font-size: 0.74rem;
    font-weight: 700;
    min-width: 76px;
    text-align: right;
}
.strength-text.weak {
    color: #dc2626;
}
.strength-text.medium {
    color: #d97706;
}
.strength-text.good {
    color: #0284c7;
}
.strength-text.strong {
    color: #059669;
}

.match-hint {
    font-size: 0.78rem;
    font-weight: 600;
}
.match-hint.ok {
    color: #059669;
}
.match-hint.no {
    color: #d97706;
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

/* ============ TOMBOL ============ */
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
    margin-top: 4px;
    animation: fadeUp 0.6s ease 0.5s both;
}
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
.submit-btn:disabled {
    opacity: 0.85;
    cursor: not-allowed;
}

.btn-secondary {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    border-radius: 14px;
    border: 2px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    animation: fadeUp 0.6s ease 0.6s both;
}
.btn-secondary:hover {
    border-color: #1d4ed8;
    color: #1d4ed8;
    background: #eff6ff;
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
    .cp-card {
        padding: 28px 22px;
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
