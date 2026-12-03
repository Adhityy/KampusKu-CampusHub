<script setup>
import { ref, computed } from 'vue';
import EventCard from './EventCard.vue';
import EventFilter from './EventFilter.vue';
import { useEvents } from '../composables/useEvents'; // Import useEvents

const { registerEvent } = useEvents(); // Ambil fungsi registerEvent

const searchQuery = ref('');
const selectedCategory = ref('All Categories');

const events = ref([
    { id: 1, title: 'AI & Machine Learning Summit 2026', category: 'Technology', date: '12 Nov 2026', time: '09:00 - 17:00', location: 'Main Auditorium', seats: 150, image: 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=500&q=80' },
    { id: 2, title: 'Cyber Security Capture The Flag', category: 'Technology', date: '15 Nov 2026', time: '10:00 - 16:00', location: 'Lab Komputer D', seats: 80, image: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=500&q=80' },
    { id: 3, title: 'UI/UX Design for Tech Products', category: 'Design', date: '20 Nov 2026', time: '13:00 - 17:00', location: 'Creative Studio', seats: 60, image: 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=500&q=80' },
    { id: 4, title: 'Tech Startup Pitch Day', category: 'Business', date: '25 Nov 2026', time: '09:00 - 15:00', location: 'Innovation Hall', seats: 200, image: 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=500&q=80' },
    { id: 5, title: 'Web3 & Blockchain Workshop', category: 'Technology', date: '01 Des 2026', time: '10:00 - 16:00', location: 'Auditorium B', seats: 120, image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=500&q=80' },
    { id: 6, title: 'IoT & Robotics Expo', category: 'Technology', date: '05 Des 2026', time: '08:00 - 18:00', location: 'Gedung Serbaguna', seats: 300, image: 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=500&q=80' }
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

// Fungsi handle register yang memanggil useEvents
const handleRegister = (event) => {
    const result = registerEvent(event);
    if (!result.success) {
        alert(result.message);
    } else {
        alert('🎉 Berhasil mendaftar! Cek di halaman My Registrations.');
    }
};
</script>

<template>
    <div class="events-page">
        <div class="page-header">
            <h1>Explore Tech Events</h1>
            <p>Find hackathons, tech talks, and coding workshops</p>
        </div>

        <div class="toolbar">
            <div class="search-bar">
                <span>🔍</span>
                <input v-model="searchQuery" placeholder="Search tech events..." />
            </div>
            <EventFilter :categories="categories" v-model="selectedCategory" />
        </div>

        <div v-if="filteredEvents.length > 0" class="event-grid">
            <!-- Gunakan handleRegister -->
            <EventCard 
                v-for="event in filteredEvents" 
                :key="event.id" 
                :event="event" 
                @register="handleRegister" 
            />
        </div>

        <div v-else class="empty-state">
            <p>No events match your search.</p>
        </div>
    </div>
</template>

<style scoped>
/* CSS sama seperti sebelumnya */
.events-page { padding: 0; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 1.6rem; color: var(--text-primary); margin-bottom: 0.3rem; }
.page-header p { font-size: 0.9rem; color: var(--text-secondary); }
.toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; }
.search-bar { display: flex; align-items: center; gap: 0.4rem; background: var(--bg-secondary); padding: 0.6rem 1rem; border-radius: 10px; border: 1px solid var(--border-color); flex: 1; max-width: 400px; }
.search-bar input { border: none; background: transparent; outline: none; width: 100%; font-size: 0.85rem; color: var(--text-primary); font-family: inherit; }
.event-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.2rem; }
.empty-state { text-align: center; color: var(--text-secondary); padding: 3rem; font-size: 0.9rem; }
</style>