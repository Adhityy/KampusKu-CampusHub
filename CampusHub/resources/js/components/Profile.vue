<script setup>
import { ref } from 'vue';
import { useUser } from '../composables/useUser';

const {
    userName, userEmail, userBio, userNim,
    userMajor, userRole, userAvatar
} = useUser();

const saved = ref(false);
const fileInput = ref(null);

// Handle upload avatar
const handleAvatarUpload = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB ya manies! 😅');
        return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
        userAvatar.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

// Trigger file input
const triggerUpload = () => fileInput.value.click();

// Save handler
const saveProfile = () => {
    saved.value = true;
    setTimeout(() => saved.value = false, 2500);
};

// Stats dummy
const stats = [
    { label: 'Events Joined', value: 12, icon: '🎟️' },
    { label: 'Favorites', value: 8, icon: '💜' },
    { label: 'Certificates', value: 5, icon: '🏆' },
];
</script>

<template>
    <div class="profile-page">
        <header class="page-header">
            <h1>👤 My Profile</h1>
            <p>Kelola informasi pribadi kamu.</p>
        </header>

        <!-- Profile Header Card -->
        <section class="profile-hero">
            <div class="avatar-wrapper">
                <img :src="userAvatar" alt="Avatar" class="avatar" />
                <button class="edit-avatar" @click="triggerUpload" title="Ganti foto">📷</button>
                <input
                    type="file"
                    ref="fileInput"
                    accept="image/*"
                    @change="handleAvatarUpload"
                    hidden
                />
            </div>
            <div class="hero-info">
                <h2>{{ userName }}</h2>
                <p class="role">🎓 {{ userRole }} • {{ userMajor }}</p>
                <p class="nim">NIM: {{ userNim }}</p>
            </div>
        </section>

        <!-- Stats Mini -->
        <div class="profile-stats">
            <div v-for="s in stats" :key="s.label" class="stat-item">
                <span class="stat-icon">{{ s.icon }}</span>
                <div>
                    <h4>{{ s.value }}</h4>
                    <p>{{ s.label }}</p>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <section class="form-card">
            <h3>✏️ Edit Informasi</h3>

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" v-model="userName" placeholder="Nama lengkap..." />
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" v-model="userEmail" placeholder="email@example.com" />
                </div>

                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" v-model="userNim" placeholder="Nomor Induk Mahasiswa" />
                </div>

                <div class="form-group">
                    <label>Major</label>
                    <input type="text" v-model="userMajor" placeholder="Jurusan..." />
                </div>

                <div class="form-group full-width">
                    <label>Role</label>
                    <select v-model="userRole">
                        <option value="Student">Student</option>
                        <option value="Lecturer">Lecturer</option>
                        <option value="Staff">Staff</option>
                        <option value="Alumni">Alumni</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Bio</label>
                    <textarea v-model="userBio" rows="3" placeholder="Ceritakan sedikit tentang kamu..."></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="save-btn" @click="saveProfile">
                    💾 Save Changes
                </button>
                <span v-if="saved" class="saved-msg">✅ Profile saved!</span>
            </div>
        </section>
    </div>
</template>

<style scoped>
.profile-page { max-width: 750px; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 1.4rem; margin-bottom: 0.2rem; color: var(--text-primary); }
.page-header p { font-size: 0.8rem; color: var(--text-secondary); }

/* Hero */
.profile-hero {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: var(--shadow-sm);
}
.avatar-wrapper { position: relative; }
.avatar {
    width: 90px; height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--accent);
}
.edit-avatar {
    position: absolute;
    bottom: 0; right: 0;
    background: var(--accent);
    color: white;
    border: 2px solid var(--bg-secondary);
    width: 30px; height: 30px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 0.75rem;
    display: flex; align-items: center; justify-content: center;
}
.hero-info h2 { font-size: 1.2rem; color: var(--text-primary); margin-bottom: 0.2rem; }
.hero-info .role { font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.2rem; }
.hero-info .nim { font-size: 0.75rem; color: var(--accent); font-weight: 600; }

/* Stats */
.profile-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.8rem;
    margin-bottom: 1rem;
}
.stat-item {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    box-shadow: var(--shadow-sm);
}
.stat-icon { font-size: 1.4rem; }
.stat-item h4 { font-size: 1.1rem; color: var(--text-primary); }
.stat-item p { font-size: 0.65rem; color: var(--text-secondary); }

/* Form */
.form-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.2rem;
    box-shadow: var(--shadow-sm);
}
.form-card h3 {
    font-size: 0.95rem;
    margin-bottom: 1rem;
    color: var(--text-primary);
}
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.8rem;
}
.form-group { display: flex; flex-direction: column; }
.form-group.full-width { grid-column: 1 / -1; }
.form-group label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.3rem;
}
.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.55rem 0.8rem;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--bg-tertiary);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 0.8rem;
    outline: none;
    resize: vertical;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--accent);
}

/* Actions */
.form-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-top: 1.2rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}
.save-btn {
    background: var(--accent);
    color: white;
    border: none;
    padding: 0.6rem 1.4rem;
    border-radius: 8px;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.15s;
}
.save-btn:hover { transform: translateY(-1px); }
.save-btn:active { transform: translateY(0); }
.saved-msg {
    font-size: 0.8rem;
    color: var(--success);
    font-weight: 600;
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateX(-5px); }
    to { opacity: 1; transform: translateX(0); }
}

/* Responsive */
@media (max-width: 600px) {
    .profile-hero { flex-direction: column; text-align: center; }
    .profile-stats { grid-template-columns: 1fr; }
    .form-grid { grid-template-columns: 1fr; }
}
</style>