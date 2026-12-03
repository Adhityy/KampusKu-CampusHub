<script setup>
import { ref } from 'vue';
import { useEvents } from '../composables/useEvents';

const { getRegistrationDetails, cancelRegistration } = useEvents();
const toast = ref({ show: false, message: '', type: 'success' });

const handleCancel = (regId, title) => {
    if (!confirm(`Batalkan registrasi "${title}"?`)) return;
    const result = cancelRegistration(regId);
    toast.value = { show: true, message: result.message, type: result.success ? 'success' : 'error' };
    setTimeout(() => { toast.value.show = false; }, 3000);
};

const fmtDate = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
const fmtDateTime = (d) => d ? new Date(d).toLocaleDateString('id-ID', {
    weekday: 'short', day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
}) : '-';
</script>

<template>
    <div class="reg-page">
        <h1>🎟️ My Registrations</h1>
        <p class="sub">View, present, or manage your event passes and entry codes.</p>

        <div v-if="getRegistrationDetails.length > 0" class="reg-grid">
            <div v-for="reg in getRegistrationDetails" :key="reg.id" class="reg-card">
                <div class="header">
                    <span class="status">{{ reg.status }}</span>
                    <span class="code">🎫 {{ reg.ticketCode }}</span>
                </div>
                <h3>{{ reg.event.title }}</h3>
                <div class="meta">
                    <span>📅 {{ fmtDateTime(reg.event.date) }}</span>
                    <span>📍 {{ reg.event.location }}</span>
                    <span>🎟️ {{ reg.tickets }} Ticket(s)</span>
                </div>
                <div class="footer">
                    <p>Registered on: {{ fmtDate(reg.registeredAt) }}</p>
                    <button @click="handleCancel(reg.id, reg.event.title)">✕ Cancel Registration</button>
                </div>
            </div>
        </div>

        <div v-else class="empty">
            <div class="icon">🎫</div>
            <h3>Belum ada registrasi</h3>
            <p>Yuk jelajahi event teknologi dan reserve tiket pertamamu!</p>
        </div>

        <div v-if="toast.show" class="toast" :class="toast.type">{{ toast.message }}</div>
    </div>
</template>

<style scoped>
.reg-page { padding: 0; }
h1 { font-size: 1.6rem; color: var(--text-primary); margin-bottom: 0.3rem; }
.sub { font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.5rem; }

.reg-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 1.2rem;
}
.reg-card {
    background: var(--bg-secondary);
    border: 1.5px dashed var(--border-color);
    border-radius: 14px; padding: 1.3rem;
}
.header { display: flex; justify-content: space-between; margin-bottom: 1rem; }
.status {
    background: var(--accent-light);
    color: var(--accent);
    font-size: 0.7rem; font-weight: 700;
    padding: 0.3rem 0.7rem; border-radius: 6px;
}
.code {
    font-size: 0.75rem; font-weight: 700;
    color: var(--accent);
    font-family: monospace;
}
.reg-card h3 { font-size: 1.05rem; color: var(--text-primary); margin-bottom: 0.8rem; }
.meta { display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem; }
.footer {
    border-top: 1px dashed var(--border-color);
    padding-top: 0.9rem;
    display: flex; justify-content: space-between; align-items: center;
    gap: 0.8rem; flex-wrap: wrap;
}
.footer p { font-size: 0.7rem; color: var(--text-secondary); }
.footer button {
    background: transparent;
    color: var(--danger);
    border: 1.5px solid var(--danger);
    padding: 0.45rem 0.9rem; border-radius: 8px;
    font-size: 0.75rem; font-weight: 600;
    cursor: pointer; font-family: inherit;
    transition: all 0.2s;
}
.footer button:hover { background: var(--danger); color: white; }

.empty { text-align: center; padding: 4rem 1rem; color: var(--text-secondary); }
.icon { font-size: 3.5rem; margin-bottom: 0.5rem; }
.empty h3 { color: var(--text-primary); margin-bottom: 0.3rem; }

.toast {
    position: fixed; bottom: 30px; right: 30px;
    padding: 1rem 1.5rem; border-radius: 10px;
    color: white; font-weight: 600; font-size: 0.85rem;
    z-index: 9999;
}
.toast.success { background: #10b981; }
.toast.error { background: #ef4444; }
</style>