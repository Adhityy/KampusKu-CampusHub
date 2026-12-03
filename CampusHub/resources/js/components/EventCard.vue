<script setup>
const props = defineProps({
    event: { type: Object, required: true }
});
const emit = defineEmits(['register']);

const handleRegister = () => {
    emit('register', props.event);
};
</script>

<template>
    <div class="event-card">
        <div class="card-image">
            <img :src="event.image" :alt="event.title" />
            <span class="category-badge">{{ event.category }}</span>
        </div>
        
        <div class="card-content">
            <h3 class="event-title">{{ event.title }}</h3>
            
            <div class="event-meta">
                <div class="meta-item">
                    <span class="icon">📅</span>
                    <span>{{ event.date }} • {{ event.time }}</span>
                </div>
                <div class="meta-item">
                    <span class="icon">📍</span>
                    <span>{{ event.location }}</span>
                </div>
            </div>

            <div class="card-footer">
                <span class="seats">{{ event.seats }} seats left</span>
                <!-- Tombol diubah menjadi Reserve Ticket -->
                <button class="register-btn" @click="handleRegister">
                    Reserve Ticket →
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Gunakan CSS yang sama seperti sebelumnya */
.event-card { background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; height: 100%; transition: transform 0.2s, box-shadow 0.2s; }
.event-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
.card-image { position: relative; width: 100%; height: 160px; overflow: hidden; }
.card-image img { width: 100%; height: 100%; object-fit: cover; }
.category-badge { position: absolute; top: 10px; left: 10px; background: rgba(0, 0, 0, 0.7); color: white; padding: 4px 8px; border-radius: 6px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; }
.card-content { padding: 1rem; display: flex; flex-direction: column; flex-grow: 1; }
.event-title { font-size: 0.95rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.8rem; line-height: 1.3; }
.event-meta { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1rem; flex-grow: 1; }
.meta-item { display: flex; align-items: flex-start; gap: 0.4rem; font-size: 0.75rem; color: var(--text-secondary); }
.meta-item .icon { font-size: 0.8rem; }
.card-footer { display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-top: auto; padding-top: 0.8rem; border-top: 1px solid var(--border-color); }
.seats { font-size: 0.7rem; color: var(--text-secondary); white-space: nowrap; }
.register-btn { background: var(--accent); color: white; border: none; padding: 0.5rem 0.8rem; border-radius: 6px; font-size: 0.7rem; font-weight: 600; cursor: pointer; font-family: inherit; transition: background 0.2s; white-space: nowrap; }
.register-btn:hover { background: var(--accent-hover); }
</style>