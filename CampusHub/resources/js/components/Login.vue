<script setup>
import { ref } from 'vue';
import { useAuth } from '../composables/useAuth';

const { login, loginError, isLoggingIn, DEMO_USERS } = useAuth();

const email = ref('');
const password = ref('');
const remember = ref(false);
const showPassword = ref(false);

const handleLogin = async () => {
    if (!email.value || !password.value) {
        loginError.value = 'Email dan password wajib diisi!';
        return;
    }
    await login(email.value, password.value, remember.value);
};

const fillDemo = (user) => {
    email.value = user.email;
    password.value = user.password;
};
</script>

<template>
    <div class="login-page">
        <!-- LEFT: Hero Visual -->
        <div class="login-left">
            <div class="brand">
                <span>✨</span> KampusKu
            </div>

            <h1>
                Temukan Event<br />
                <span class="gradient-text">Impianmu</span> di Sini 🚀
            </h1>
            <p class="tagline">
                Dari workshop teknologi, kompetisi cosplay, sampai festival kuliner —
                semua ada dalam satu genggaman.
            </p>

            <!-- Floating event cards visual -->
            <div class="visual">
                <div class="float-card card-1">
                    <div class="card-icon">🎤</div>
                    <div class="card-info">
                        <strong>Tech Summit</strong>
                        <small>200+ hadir</small>
                    </div>
                </div>
                <div class="float-card card-2">
                    <div class="card-icon">🎨</div>
                    <div class="card-info">
                        <strong>Design Lab</strong>
                        <small>Live workshop</small>
                    </div>
                </div>
                <div class="float-card card-3">
                    <div class="card-icon">🏆</div>
                    <div class="card-info">
                        <strong>Competition</strong>
                        <small>Prizes ready!</small>
                    </div>
                </div>

                <div class="blob blob-1"></div>
                <div class="blob blob-2"></div>
            </div>

            <p class="quote">"Build Skills, Create Opportunities."</p>
        </div>

        <!-- RIGHT: Form -->
        <div class="login-right">
            <div class="login-card">
                <h2>Masuk ke Akunmu</h2>
                <p class="subtitle">Lanjutkan petualanganmu menjelajahi event.</p>

                <div v-if="loginError" class="error-box">
                    ⚠️ {{ loginError }}
                </div>

                <form @submit.prevent="handleLogin">
                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            v-model="email"
                            placeholder="nama@kampusku.com"
                            :disabled="isLoggingIn"
                        />
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="password-wrapper">
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                v-model="password"
                                placeholder="••••••••"
                                :disabled="isLoggingIn"
                            />
                            <button
                                type="button"
                                class="toggle-pw"
                                @click="showPassword = !showPassword"
                            >
                                {{ showPassword ? '🙈' : '👁️' }}
                            </button>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="remember" :disabled="isLoggingIn" />
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="forgot">Lupa password?</a>
                    </div>

                    <button type="submit" class="login-btn" :disabled="isLoggingIn">
                        <span v-if="!isLoggingIn">Sign In →</span>
                        <span v-else>⏳ Signing in...</span>
                    </button>
                </form>

                <div class="demo-box">
                    <p class="demo-title">🔑 Akun Demo (klik untuk auto-fill)</p>
                    <div class="demo-list">
                        <button
                            v-for="u in DEMO_USERS"
                            :key="u.email"
                            class="demo-btn"
                            @click="fillDemo(u)"
                            :disabled="isLoggingIn"
                        >
                            <div>
                                <strong>{{ u.role }}</strong>
                                <small>{{ u.email }}</small>
                            </div>
                            <span>{{ u.password }}</span>
                        </button>
                    </div>
                </div>

                <p class="signup-text">
                    Belum punya akun? <a href="#">Daftar gratis</a>
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.login-page {
    display: flex;
    min-height: 100vh;
    background: var(--bg-primary);
}

/* === LEFT: Hero === */
.login-left {
    flex: 1;
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
    color: white;
    padding: 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.brand {
    font-size: 1.3rem;
    font-weight: 800;
    margin-bottom: 3rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    letter-spacing: -0.5px;
}
.login-left h1 {
    font-size: 2.5rem;
    line-height: 1.2;
    margin-bottom: 1rem;
    font-weight: 800;
    letter-spacing: -1px;
}
.gradient-text {
    background: linear-gradient(90deg, #fff 0%, #ffd4cc 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.tagline {
    font-size: 0.95rem;
    opacity: 0.9;
    margin-bottom: 2rem;
    max-width: 420px;
    line-height: 1.6;
}

/* Floating cards visual */
.visual {
    position: relative;
    height: 220px;
    margin: 1rem 0 2rem;
}
.float-card {
    position: absolute;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 0.9rem 1.1rem;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    animation: floatCard 4s ease-in-out infinite;
}
.card-icon {
    font-size: 1.5rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem;
    border-radius: 10px;
    line-height: 1;
}
.card-info { display: flex; flex-direction: column; }
.card-info strong {
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 0.1rem;
}
.card-info small {
    font-size: 0.7rem;
    opacity: 0.8;
}

.card-1 { top: 0; left: 5%; animation-delay: 0s; }
.card-2 { top: 40%; right: 5%; animation-delay: 1s; }
.card-3 { bottom: 0; left: 20%; animation-delay: 2s; }

@keyframes floatCard {
    0%, 100% { transform: translateY(0) rotate(-1deg); }
    50% { transform: translateY(-12px) rotate(1deg); }
}

/* Decorative blobs */
.blob {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    filter: blur(40px);
    z-index: -1;
}
.blob-1 {
    width: 250px;
    height: 250px;
    top: -50px;
    right: -50px;
}
.blob-2 {
    width: 180px;
    height: 180px;
    bottom: -30px;
    left: -30px;
}

.quote {
    font-style: italic;
    opacity: 0.8;
    font-size: 0.85rem;
    margin-top: auto;
}

/* === RIGHT: Form === */
.login-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: var(--bg-primary);
}
.login-card {
    width: 100%;
    max-width: 420px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: var(--shadow-md);
}
.login-card h2 {
    font-size: 1.5rem;
    color: var(--text-primary);
    margin-bottom: 0.3rem;
    font-weight: 800;
    letter-spacing: -0.5px;
}
.subtitle {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
}

.error-box {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger);
    padding: 0.7rem 1rem;
    border-radius: 10px;
    font-size: 0.8rem;
    margin-bottom: 1rem;
    border-left: 3px solid var(--danger);
    animation: shake 0.4s;
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.form-group { margin-bottom: 1rem; }
.form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.4rem;
}
.form-group input {
    width: 100%;
    padding: 0.75rem 0.9rem;
    border: 1.5px solid var(--border-color);
    border-radius: 10px;
    background: var(--bg-tertiary);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 0.85rem;
    outline: none;
    transition: border-color 0.2s;
}
.form-group input:focus { border-color: var(--accent); }
.form-group input:disabled { opacity: 0.6; cursor: not-allowed; }

.password-wrapper { position: relative; }
.password-wrapper input { padding-right: 2.5rem; }
.toggle-pw {
    position: absolute;
    right: 0.7rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.form-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
    font-size: 0.75rem;
}
.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--text-secondary);
    cursor: pointer;
}
.checkbox-label input { cursor: pointer; }
.forgot {
    color: var(--accent);
    text-decoration: none;
    font-weight: 600;
}
.forgot:hover { text-decoration: underline; }

.login-btn {
    width: 100%;
    padding: 0.85rem;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
}
.login-btn:hover:not(:disabled) {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
}
.login-btn:disabled { opacity: 0.7; cursor: not-allowed; }

/* Demo Box */
.demo-box {
    margin-top: 1.5rem;
    padding-top: 1.2rem;
    border-top: 1px dashed var(--border-color);
}
.demo-title {
    font-size: 0.7rem;
    color: var(--text-secondary);
    margin-bottom: 0.6rem;
    text-align: center;
}
.demo-list { display: flex; flex-direction: column; gap: 0.4rem; }
.demo-btn {
    background: var(--bg-tertiary);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 0.55rem 0.8rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: left;
    font-family: inherit;
    color: var(--text-primary);
    font-size: 0.7rem;
    transition: all 0.2s;
}
.demo-btn:hover {
    border-color: var(--accent);
    background: var(--accent-light);
    transform: translateX(3px);
}
.demo-btn strong { display: block; color: var(--accent); font-size: 0.7rem; }
.demo-btn small { color: var(--text-secondary); font-size: 0.65rem; }
.demo-btn span {
    background: var(--accent);
    color: white;
    padding: 0.15rem 0.5rem;
    border-radius: 5px;
    font-size: 0.6rem;
    font-weight: 700;
}

.signup-text {
    text-align: center;
    font-size: 0.75rem;
    color: var(--text-secondary);
    margin-top: 1.2rem;
}
.signup-text a {
    color: var(--accent);
    font-weight: 700;
    text-decoration: none;
}

/* Responsive */
@media (max-width: 900px) {
    .login-left { display: none; }
    .login-right { padding: 1rem; }
}
</style>