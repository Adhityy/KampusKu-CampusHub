<script setup>
import { useEvents } from '../composables/useEvents';

const props = defineProps({
    currentPage: { type: String, required: true }
});
const emit = defineEmits(['navigate']);

const { registrationCount } = useEvents();

const menuItems = [
    { id: 'dashboard', name: 'Dashboard', icon: '🏠' },
    { id: 'events', name: 'Events', icon: '📅' },
    { id: 'registrations', name: 'My Registrations', icon: '🎟️' },
    { id: 'calendar', name: 'Calendar', icon: '🗓️' },
    { id: 'profile', name: 'Profile', icon: '👤' },
    { id: 'settings', name: 'Settings', icon: '⚙️' },
];
</script>

<template>
    <aside class="sidebar">
        <div class="logo">
            <span>✨</span> KampusKu
        </div>
        <nav>
            <a
                v-for="item in menuItems"
                :key="item.id"
                href="#"
                :class="['nav-item', { active: currentPage === item.id }]"
                @click.prevent="emit('navigate', item.id)"
            >
                <span class="icon">{{ item.icon }}</span>
                <span class="text">{{ item.name }}</span>

                <span
                    v-if="item.id === 'registrations' && registrationCount > 0"
                    class="badge"
                >
                    {{ registrationCount }}
                </span>
            </a>
        </nav>

        <div class="promo-card">
            <h4>Discover Learn Connect</h4>
            <p>Join exciting events and grow your future</p>
            <button>Explore Events →</button>
        </div>
    </aside>
</template>

<style scoped>
.sidebar {
    width: 220px;
    background: var(--bg-secondary);
    padding: 1.2rem 1rem;
    display: flex;
    flex-direction: column;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    border-right: 1px solid var(--border-color);
    z-index: 50;
}
.logo {
    font-weight: 800;
    font-size: 1.1rem;
    color: var(--accent);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    letter-spacing: -0.3px;
}
.nav-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.6rem 0.8rem;
    border-radius: 8px;
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 0.2rem;
    cursor: pointer;
    transition: all 0.2s;
}
.nav-item:hover, .nav-item.active {
    background: var(--accent-light);
    color: var(--accent);
    font-weight: 600;
}
.badge {
    background: var(--danger);
    color: white;
    font-size: 0.6rem;
    padding: 2px 6px;
    border-radius: 50%;
    margin-left: auto;
    min-width: 18px;
    text-align: center;
    font-weight: 700;
}
.promo-card {
    margin-top: auto;
    background: var(--accent-light);
    padding: 0.8rem;
    border-radius: 10px;
    text-align: center;
}
.promo-card h4 { font-size: 0.8rem; margin-bottom: 0.2rem; color: var(--accent); }
.promo-card p { font-size: 0.65rem; color: var(--text-secondary); margin-bottom: 0.6rem; }
.promo-card button {
    background: var(--accent);
    color: white;
    border: none;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.7rem;
    cursor: pointer;
    width: 100%;
    font-family: inherit;
    font-weight: 600;
    transition: all 0.2s;
}
.promo-card button:hover { background: var(--accent-hover); }

@media (max-width: 768px) {
    .sidebar { display: none; }
}
</style>