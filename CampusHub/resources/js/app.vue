<script setup>
import { ref, computed } from 'vue';
import Sidebar from './components/Sidebar.vue';
import StatCard from './components/StatCard.vue';
import EventCard from './components/EventCard.vue';
import EventFilter from './components/EventFilter.vue';
import Settings from './components/Settings.vue';
import Profile from './components/Profile.vue';
import Login from './components/Login.vue';
import Events from './components/Events.vue';
import MyRegistrations from './components/MyRegistrations.vue';
import Calendar from './components/Calendar.vue';
import { useTheme } from './composables/useTheme';
import { useUser } from './composables/useUser';
import { useAuth } from './composables/useAuth';

useTheme();
const { isAuthenticated, logout } = useAuth();

const currentPage = ref('dashboard');
const searchQuery = ref('');
const selectedCategory = ref('All Categories');
const showUserMenu = ref(false);

const { userName, userAvatar, userRole } = useUser();

const stats = [
    { title: 'Upcoming Events', value: 12, percentage: '20%', icon: '📅', color: '#8b5cf6' },
    { title: 'My Registrations', value: 4, percentage: '33%', icon: '🎟️', color: '#3b82f6' },
    { title: 'This Month', value: 7, percentage: '33%', icon: '📊', color: '#10b981' },
    { title: 'Popular Events', value: 24, percentage: '18%', icon: '⭐', color: '#ec4899' },
];

const events = ref([
    { id: 1, title: 'AI & Data Summit', category: 'Technology', date: '12 Oct 2026', time: '09:00 - 17:00', location: 'Main Auditorium', seats: 186, image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=500&q=80' },
    { id: 2, title: 'UI/UX Design Lab', category: 'Design', date: '16 Oct 2026', time: '10:00 - 16:00', location: 'Creative Class Room', seats: 74, image: 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=500&q=80' },
    { id: 3, title: 'Startup Pitch Day', category: 'Business', date: '22 Oct 2026', time: '13:00 - 17:00', location: 'Innovation Hall', seats: 120, image: 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=500&q=80' }
]);

const categories = ['All Categories', 'Technology', 'Design', 'Business'];

const filteredEvents = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return events.value.filter(event => {
        const categoryOK = selectedCategory.value === 'All Categories' || event.category === selectedCategory.value;
        const searchOK = !query || event.title.toLowerCase().includes(query);
        return categoryOK && searchOK;
    });
});

const registerEvent = (event) => {
    if (event.seats > 0) event.seats--;
};

const navigate = (page) => {
    currentPage.value = page;
    showUserMenu.value = false;
};

const toggleUserMenu = () => {
    showUserMenu.value = !showUserMenu.value;
};

const closeUserMenu = () => {
    showUserMenu.value = false;
};

const handleLogout = () => {
    showUserMenu.value = false;
    if (confirm('Yakin mau logout manies? 🥺')) {
        logout();
        currentPage.value = 'dashboard';
    }
};
</script>

<template>
    <Login v-if="!isAuthenticated" />

    <div v-else class="app-layout" @click="closeUserMenu">
        <Sidebar
            :current-page="currentPage"
            @navigate="navigate"
        />

        <main class="main-content">
            <header class="top-header">
                <div class="mobile-logo">✨ KampusKu</div>
                <div class="search-bar" v-if="currentPage === 'dashboard'">
                    <span>🔍</span>
                    <input v-model="searchQuery" placeholder="Search events..." />
                </div>
                <div class="user-profile" @click.stop>
                    <span class="bell">🔔</span>
                    <div class="profile-trigger" @click="toggleUserMenu">
                        <img :src="userAvatar" alt="User" />
                        <div class="info">
                            <p class="name">{{ userName }}</p>
                            <p class="role">{{ userRole }}</p>
                        </div>
                        <span class="chevron" :class="{ open: showUserMenu }">▾</span>
                    </div>

                    <div v-if="showUserMenu" class="dropdown">
                        <button class="dropdown-item" @click="navigate('profile')">
                            <span>👤</span> My Profile
                        </button>
                        <div class="dropdown-divider"></div>
                        <button class="dropdown-item danger" @click="handleLogout">
                            <span>🚪</span> Logout
                        </button>
                    </div>
                </div>
            </header>

            <!-- DASHBOARD -->
            <div v-if="currentPage === 'dashboard'">
                <div class="greeting">
                    <div>
                        <h1>Good morning, {{ userName.split(' ')[0] }}! 👋</h1>
                        <p>Discover events, register, and build your skills.</p>
                    </div>
                    <div class="date-box">📅 12 Oct 2026</div>
                </div>

                <div class="stats-grid">
                    <StatCard v-for="stat in stats" :key="stat.title" v-bind="stat" />
                </div>

                <div class="section-header">
                    <div>
                        <h2>Featured Events</h2>
                        <p>Explore the latest events from various categories.</p>
                    </div>
                    <div class="section-actions">
                        <EventFilter :categories="categories" v-model="selectedCategory" />
                        <a href="#" class="view-all">View All →</a>
                    </div>
                </div>

                <div class="event-grid">
                    <EventCard v-for="event in filteredEvents" :key="event.id" :event="event" @register="registerEvent" />
                </div>

                <p v-if="filteredEvents.length === 0" class="empty-state">No events match your search.</p>

                <div class="community-banner">
                    <div>
                        <h3>Join the KampusKu Community</h3>
                        <p>Get updates about upcoming events, workshops, and opportunities.</p>
                    </div>
                    <button>Explore More Events →</button>
                </div>
            </div>

            <Events v-else-if="currentPage === 'events'" />
            <MyRegistrations v-else-if="currentPage === 'registrations'" />
            <Calendar v-else-if="currentPage === 'calendar'" />
            <Profile v-else-if="currentPage === 'profile'" />
            <Settings v-else-if="currentPage === 'settings'" />

            <div v-else class="coming-soon">
                <h1>🚧 {{ currentPage.toUpperCase() }}</h1>
                <p>Halaman ini akan segera hadir!</p>
                <button @click="navigate('dashboard')">← Back to Dashboard</button>
            </div>
        </main>

        <nav class="mobile-nav">
            <a href="#" :class="{ active: currentPage === 'dashboard' }" @click.prevent="navigate('dashboard')">
                🏠<span>Home</span>
            </a>
            <a href="#" :class="{ active: currentPage === 'events' }" @click.prevent="navigate('events')">
                📅<span>Events</span>
            </a>
            <a href="#" :class="{ active: currentPage === 'registrations' }" @click.prevent="navigate('registrations')">
                🎟️<span>Tickets</span>
            </a>
            <a href="#" :class="{ active: currentPage === 'profile' }" @click.prevent="navigate('profile')">
                👤<span>Profile</span>
            </a>
            <a href="#" :class="{ active: currentPage === 'settings' }" @click.prevent="navigate('settings')">
                ⚙️<span>Settings</span>
            </a>
        </nav>
    </div>
</template>

<style scoped>
.app-layout { display: flex; min-height: 100vh; }
.main-content { flex: 1; margin-left: 220px; padding: 1.2rem 1.5rem; padding-bottom: 80px; }

.top-header {
    display: flex; justify-content: space-between; align-items: center;
    background: var(--bg-secondary); padding: 0.6rem 1rem;
    border-radius: 12px; margin-bottom: 1.2rem;
    border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);
}
.mobile-logo { display: none; font-weight: 800; color: var(--accent); letter-spacing: -0.3px; }
.search-bar {
    display: flex; align-items: center; gap: 0.4rem;
    background: var(--bg-tertiary); padding: 0.4rem 0.8rem;
    border-radius: 8px; width: 35%;
}
.search-bar input {
    border: none; background: transparent; outline: none;
    width: 100%; font-size: 0.8rem;
    color: var(--text-primary); font-family: inherit;
}

.user-profile { display: flex; align-items: center; gap: 0.8rem; position: relative; }
.bell { font-size: 1rem; cursor: pointer; }

.profile-trigger {
    display: flex; align-items: center; gap: 0.5rem;
    padding: 0.3rem 0.6rem; border-radius: 10px;
    cursor: pointer; transition: background 0.2s;
}
.profile-trigger:hover { background: var(--bg-tertiary); }
.profile-trigger img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
.profile-trigger .info { line-height: 1.2; }
.profile-trigger .name { font-size: 0.78rem; font-weight: 700; color: var(--text-primary); }
.profile-trigger .role { font-size: 0.65rem; color: var(--text-secondary); }
.chevron {
    font-size: 0.7rem; color: var(--text-secondary);
    transition: transform 0.2s;
}
.chevron.open { transform: rotate(180deg); }

.dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    min-width: 180px;
    padding: 0.4rem;
    z-index: 200;
    animation: dropdownIn 0.15s ease;
}
@keyframes dropdownIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.dropdown-item {
    display: flex; align-items: center; gap: 0.6rem;
    width: 100%; padding: 0.6rem 0.8rem;
    background: transparent; border: none;
    border-radius: 8px; cursor: pointer;
    font-family: inherit; font-size: 0.8rem; font-weight: 600;
    color: var(--text-primary); text-align: left;
    transition: background 0.15s;
}
.dropdown-item:hover { background: var(--bg-tertiary); }
.dropdown-item.danger { color: var(--danger); }
.dropdown-item.danger:hover { background: var(--accent-light); }
.dropdown-divider {
    height: 1px; background: var(--border-color);
    margin: 0.3rem 0;
}

.greeting { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
.greeting h1 { font-size: 1.2rem; margin-bottom: 0.1rem; color: var(--text-primary); font-weight: 800; }
.greeting p { font-size: 0.75rem; color: var(--text-secondary); }
.date-box {
    background: var(--accent-light); color: var(--accent);
    padding: 0.4rem 0.8rem; border-radius: 8px;
    font-size: 0.7rem; font-weight: 600;
}
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.8rem; margin-bottom: 1.5rem; }
.section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 0.8rem; }
.section-header h2 { font-size: 1rem; color: var(--text-primary); font-weight: 700; }
.section-header p { font-size: 0.7rem; color: var(--text-secondary); }
.section-actions { display: flex; align-items: center; gap: 1rem; }
.view-all { font-size: 0.75rem; color: var(--accent); text-decoration: none; font-weight: 700; }
.event-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
.empty-state { text-align: center; color: var(--text-secondary); padding: 1rem; font-size: 0.8rem; }
.community-banner {
    background: var(--accent-light); border-radius: 12px;
    padding: 1rem 1.5rem; display: flex;
    justify-content: space-between; align-items: center;
}
.community-banner h3 { font-size: 0.9rem; color: var(--accent); margin-bottom: 0.1rem; font-weight: 700; }
.community-banner p { font-size: 0.7rem; color: var(--text-secondary); }
.community-banner button {
    background: var(--accent); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: 8px;
    font-size: 0.7rem; cursor: pointer; white-space: nowrap;
    font-family: inherit; font-weight: 600;
}
.coming-soon {
    background: var(--bg-secondary); border: 1px solid var(--border-color);
    border-radius: 12px; padding: 3rem; text-align: center; box-shadow: var(--shadow-sm);
}
.coming-soon h1 { font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-primary); }
.coming-soon p { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem; }
.coming-soon button {
    background: var(--accent); color: white; border: none;
    padding: 0.6rem 1.2rem; border-radius: 8px;
    font-size: 0.8rem; cursor: pointer; font-family: inherit; font-weight: 600;
}

.mobile-nav {
    display: none; position: fixed; bottom: 0; left: 0; width: 100%;
    background: var(--bg-secondary); border-top: 1px solid var(--border-color);
    justify-content: space-around; padding: 0.4rem 0; z-index: 100;
}
.mobile-nav a {
    display: flex; flex-direction: column; align-items: center;
    text-decoration: none; color: var(--text-secondary);
    font-size: 0.6rem; gap: 0.1rem; cursor: pointer;
}
.mobile-nav a.active { color: var(--accent); }
.mobile-nav a span { font-size: 0.55rem; }

@media (max-width: 992px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .event-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 1rem; padding-bottom: 80px; }
    .top-header { padding: 0.6rem; }
    .search-bar { display: none; }
    .mobile-logo { display: block; }
    .profile-trigger .info { display: none; }
    .greeting { flex-direction: column; gap: 0.4rem; }
    .section-header { flex-direction: column; align-items: flex-start; gap: 0.4rem; }
    .section-actions { width: 100%; justify-content: space-between; }
    .community-banner { flex-direction: column; text-align: center; gap: 0.8rem; padding: 1rem; }
    .mobile-nav { display: flex; }
}
</style>