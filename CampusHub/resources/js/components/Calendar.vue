<script setup>
import { ref, computed } from 'vue';

// Set bulan saat ini ke Oktober 2026 agar sesuai dengan tampilan
const currentDate = ref(new Date(2026, 9, 8)); // 9 = Oktober (index dimulai dari 0)
const selectedDate = ref(new Date(2026, 9, 8));

// DATA EVENT TEKNOLOGI (Disesuaikan dengan tanggal di kalender)
const events = ref([
    { 
        id: 1, 
        title: 'Web3 & Blockchain Workshop', 
        category: 'Technology', 
        date: '2026-10-08', 
        time: '10:00 - 16:00', 
        location: 'Auditorium B', 
        image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=200&q=80' 
    },
    { 
        id: 2, 
        title: 'AI & Machine Learning Summit', 
        category: 'Technology', 
        date: '2026-10-12', 
        time: '09:00 - 17:00', 
        location: 'Main Auditorium', 
        image: 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=200&q=80' 
    },
    { 
        id: 3, 
        title: 'Cyber Security Capture The Flag', 
        category: 'Technology', 
        date: '2026-10-15', 
        time: '10:00 - 16:00', 
        location: 'Lab Komputer D', 
        image: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=200&q=80' 
    },
    { 
        id: 4, 
        title: 'UI/UX Design for Tech Products', 
        category: 'Design', 
        date: '2026-10-20', 
        time: '13:00 - 17:00', 
        location: 'Creative Studio', 
        image: 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=200&q=80' 
    },
    { 
        id: 5, 
        title: 'Tech Startup Pitch Day', 
        category: 'Business', 
        date: '2026-10-25', 
        time: '09:00 - 15:00', 
        location: 'Innovation Hall', 
        image: 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=200&q=80' 
    }
]);

// Logika Kalender
const daysInMonth = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    return new Date(year, month + 1, 0).getDate();
});

const firstDayOfMonth = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    return new Date(year, month, 1).getDay();
});

const monthName = computed(() => {
    return currentDate.value.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});

const prevMonth = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1);
};

const nextMonth = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1);
};

const goToToday = () => {
    const today = new Date();
    currentDate.value = new Date(today.getFullYear(), today.getMonth(), 1);
    selectedDate.value = today;
};

const selectDate = (day) => {
    selectedDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth(), day);
};

const getEventsForDate = (day) => {
    const dateStr = `${currentDate.value.getFullYear()}-${String(currentDate.value.getMonth() + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    return events.value.filter(e => e.date === dateStr);
};

const isToday = (day) => {
    const today = new Date();
    return day === today.getDate() && 
           currentDate.value.getMonth() === today.getMonth() && 
           currentDate.value.getFullYear() === today.getFullYear();
};

const isSelected = (day) => {
    return day === selectedDate.value.getDate() && 
           currentDate.value.getMonth() === selectedDate.value.getMonth() && 
           currentDate.value.getFullYear() === selectedDate.value.getFullYear();
};

// Event untuk sidebar (berdasarkan bulan yang sedang dilihat)
const eventsThisMonth = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = String(currentDate.value.getMonth() + 1).padStart(2, '0');
    return events.value.filter(e => e.date.startsWith(`${year}-${month}`));
});
</script>

<template>
    <div class="calendar-page">
        <header class="page-header">
            <div>
                <h1>📅 Event Calendar</h1>
                <p>Lihat semua event dalam tampilan kalender bulanan.</p>
            </div>
            <button class="today-btn" @click="goToToday">Hari Ini</button>
        </header>

        <div class="calendar-layout">
            <!-- KALENDER -->
            <div class="calendar-card">
                <div class="calendar-header">
                    <button class="nav-btn" @click="prevMonth">‹</button>
                    <h2>{{ monthName }}</h2>
                    <button class="nav-btn" @click="nextMonth">›</button>
                </div>

                <div class="calendar-grid">
                    <!-- Nama Hari -->
                    <div class="day-name" v-for="day in ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB']" :key="day">
                        {{ day }}
                    </div>

                    <!-- Kosong untuk hari sebelum tanggal 1 -->
                    <div 
                        v-for="n in (firstDayOfMonth === 0 ? 6 : firstDayOfMonth - 1)" 
                        :key="'empty-' + n" 
                        class="empty-day"
                    ></div>

                    <!-- Tanggal -->
                    <div 
                        v-for="day in daysInMonth" 
                        :key="day"
                        :class="['day-cell', { 
                            'today': isToday(day), 
                            'selected': isSelected(day),
                            'has-event': getEventsForDate(day).length > 0
                        }]"
                        @click="selectDate(day)"
                    >
                        <span class="day-number">{{ day }}</span>
                        <div v-if="getEventsForDate(day).length > 0" class="event-dot"></div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR EVENT -->
            <div class="events-sidebar">
                <h3>Event di {{ currentDate.toLocaleDateString('id-ID', { month: 'long' }) }}</h3>
                
                <div v-if="eventsThisMonth.length > 0" class="event-list">
                    <div v-for="event in eventsThisMonth" :key="event.id" class="event-item">
                        <img :src="event.image" :alt="event.title" class="event-img" />
                        <div class="event-info">
                            <span class="badge">{{ event.category }}</span>
                            <h4>{{ event.title }}</h4>
                            <p>🕒 {{ event.time }}</p>
                            <p>📍 {{ event.location }}</p>
                        </div>
                    </div>
                </div>

                <div v-else class="empty-state">
                    <p>Tidak ada event bulan ini.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.calendar-page { padding: 0; }
.page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; }
.page-header h1 { font-size: 1.6rem; color: var(--text-primary); margin-bottom: 0.3rem; }
.page-header p { font-size: 0.9rem; color: var(--text-secondary); }

.today-btn {
    background: var(--accent);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.2s;
}
.today-btn:hover { background: var(--accent-hover); }

.calendar-layout {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 1.5rem;
    align-items: start;
}

/* KALENDER */
.calendar-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}
.calendar-header h2 { font-size: 1.1rem; color: var(--text-primary); font-weight: 700; }
.nav-btn {
    background: var(--bg-tertiary);
    border: 1px solid var(--border-color);
    color: var(--text-primary);
    width: 32px;
    height: 32px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.nav-btn:hover { background: var(--accent-light); color: var(--accent); border-color: var(--accent); }

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 0.5rem;
}

.day-name {
    text-align: center;
    font-size: 0.7rem;
    font-weight: 700;
    color: var(--text-secondary);
    padding-bottom: 0.5rem;
    text-transform: uppercase;
}

.empty-day {
    aspect-ratio: 1;
}

.day-cell {
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    cursor: pointer;
    background: var(--bg-tertiary);
    border: 2px solid transparent;
    transition: all 0.2s;
    position: relative;
}

.day-cell:hover { background: var(--accent-light); }
.day-cell.today { border-color: var(--accent); font-weight: 700; color: var(--accent); }
.day-cell.selected { background: var(--accent); color: white; border-color: var(--accent); }

.day-number { font-size: 0.85rem; font-weight: 500; }

.event-dot {
    width: 6px;
    height: 6px;
    background: var(--danger);
    border-radius: 50%;
    position: absolute;
    bottom: 6px;
}
.day-cell.selected .event-dot { background: white; }

/* SIDEBAR EVENT */
.events-sidebar {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
}
.events-sidebar h3 { font-size: 1rem; color: var(--text-primary); margin-bottom: 1rem; font-weight: 700; }

.event-list { display: flex; flex-direction: column; gap: 0.8rem; }

.event-item {
    display: flex;
    gap: 0.8rem;
    padding: 0.8rem;
    background: var(--bg-tertiary);
    border-radius: 10px;
    border: 1px solid var(--border-color);
    transition: transform 0.2s;
}
.event-item:hover { transform: translateY(-2px); border-color: var(--accent); }

.event-img {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
}

.event-info { display: flex; flex-direction: column; gap: 0.2rem; }
.badge {
    background: var(--accent-light);
    color: var(--accent);
    font-size: 0.55rem;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 4px;
    width: fit-content;
    text-transform: uppercase;
}
.event-info h4 { font-size: 0.8rem; color: var(--text-primary); font-weight: 700; margin: 0; }
.event-info p { font-size: 0.65rem; color: var(--text-secondary); margin: 0; }

.empty-state { text-align: center; color: var(--text-secondary); font-size: 0.8rem; padding: 2rem 0; }

/* RESPONSIVE */
@media (max-width: 900px) {
    .calendar-layout { grid-template-columns: 1fr; }
}
</style>