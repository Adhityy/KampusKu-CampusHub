<script setup>
defineProps({
    title: String,
    value: Number,
    percentage: String,
    icon: String,
    color: String
});
</script>

<template>
    <div class="stat-card">
        <div class="icon-box" :style="{ background: color + '20', color: color }">
            {{ icon }}
        </div>
        <div class="info">
            <p class="title">{{ title }}</p>
            <div class="value-row">
                <h3 class="value">{{ value }}</h3>
                <span class="percentage">↑ {{ percentage }}</span>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    background: var(--bg-secondary);
    padding: 0.8rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}
.icon-box {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
.title { font-size: 0.65rem; color: var(--text-secondary); margin-bottom: 0.1rem; }
.value { font-size: 1.2rem; font-weight: 700; color: var(--text-primary); line-height: 1; }
.percentage { font-size: 0.6rem; color: var(--success); font-weight: 600; }
</style>