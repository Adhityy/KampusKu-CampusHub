<script setup>
import { useTheme, accentPresets } from '../composables/useTheme';

const {
    theme, accent, fontSize, compact, notifications, setAccent
} = useTheme();

const themeOptions = [
    { value: 'light', label: '☀️ Light' },
    { value: 'dark', label: '🌙 Dark' },
    { value: 'system', label: '💻 System' },
];

const resetAll = () => {
    if (confirm('Reset semua pengaturan ke default?')) {
        localStorage.clear();
        location.reload();
    }
};
</script>

<template>
    <div class="settings-page">
        <header class="page-header">
            <h1>⚙️ Settings</h1>
            <!-- Teks diubah menjadi KampusKu -->
            <p>Customize your KampusKu experience.</p>
        </header>

        <section class="settings-card">
            <h3>🎨 Appearance</h3>

            <div class="form-group">
                <label>Theme</label>
                <div class="theme-options">
                    <button
                        v-for="opt in themeOptions"
                        :key="opt.value"
                        :class="['theme-btn', { active: theme === opt.value }]"
                        @click="theme = opt.value"
                    >
                        {{ opt.label }}
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label>Accent Color</label>
                <div class="color-options">
                    <button
                        v-for="c in accentPresets"
                        :key="c.value"
                        :class="['color-dot', { active: accent === c.value }]"
                        :style="{ background: c.value }"
                        :title="c.name"
                        @click="setAccent(c)"
                    ></button>
                </div>
            </div>

            <div class="form-group">
                <label>Font Size</label>
                <div class="theme-options">
                    <button :class="['theme-btn', { active: fontSize === 'small' }]" @click="fontSize = 'small'">Small</button>
                    <button :class="['theme-btn', { active: fontSize === 'medium' }]" @click="fontSize = 'medium'">Medium</button>
                    <button :class="['theme-btn', { active: fontSize === 'large' }]" @click="fontSize = 'large'">Large</button>
                </div>
            </div>

            <div class="form-group toggle-row">
                <div>
                    <label>Compact Mode</label>
                    <p class="hint">Reduce spacing for more content on screen.</p>
                </div>
                <label class="switch">
                    <input type="checkbox" v-model="compact" />
                    <span class="slider"></span>
                </label>
            </div>
        </section>

        <section class="settings-card">
            <h3>🔔 Notifications</h3>
            <div class="form-group toggle-row">
                <div>
                    <label>Enable Notifications</label>
                    <p class="hint">Get alerts about new events and updates.</p>
                </div>
                <label class="switch">
                    <input type="checkbox" v-model="notifications" />
                    <span class="slider"></span>
                </label>
            </div>
        </section>

        <section class="settings-card">
            <h3>🔄 Reset</h3>
            <p class="hint" style="margin-bottom: 0.8rem;">Restore all settings to default.</p>
            <button class="danger-btn" @click="resetAll">Reset to Default</button>
        </section>
    </div>
</template>

<style scoped>
.settings-page { max-width: 700px; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 1.4rem; margin-bottom: 0.2rem; color: var(--text-primary); }
.page-header p { font-size: 0.8rem; color: var(--text-secondary); }

.settings-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.2rem;
    margin-bottom: 1rem;
    box-shadow: var(--shadow-sm);
}
.settings-card h3 {
    font-size: 0.95rem;
    margin-bottom: 1rem;
    color: var(--text-primary);
}
.form-group { margin-bottom: 1rem; }
.form-group:last-child { margin-bottom: 0; }
.form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.4rem;
}
.hint { font-size: 0.7rem; color: var(--text-secondary); }

.theme-options { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.theme-btn {
    flex: 1;
    min-width: 80px;
    padding: 0.6rem 0.8rem;
    border: 1px solid var(--border-color);
    background: var(--bg-tertiary);
    color: var(--text-primary);
    border-radius: 8px;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.8rem;
    transition: all 0.2s;
}
.theme-btn:hover { border-color: var(--accent); }
.theme-btn.active {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
}

.color-options { display: flex; gap: 0.6rem; flex-wrap: wrap; }
.color-dot {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 3px solid transparent;
    cursor: pointer;
    transition: transform 0.2s;
}
.color-dot:hover { transform: scale(1.1); }
.color-dot.active {
    border-color: var(--text-primary);
    transform: scale(1.15);
}

.toggle-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}
.switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 24px;
    flex-shrink: 0;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: var(--border-color);
    transition: 0.3s;
    border-radius: 24px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}
input:checked + .slider { background-color: var(--accent); }
input:checked + .slider:before { transform: translateX(22px); }

.danger-btn {
    background: var(--danger);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.8rem;
    font-weight: 600;
}
.danger-btn:hover { opacity: 0.9; }
</style>