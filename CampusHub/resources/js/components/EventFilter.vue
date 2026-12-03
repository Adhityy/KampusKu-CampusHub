<script setup>
defineProps({
    categories: {
        type: Array,
        required: true
    },
    modelValue: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <select 
        :value="modelValue" 
        @change="emit('update:modelValue', $event.target.value)"
    >
        <option v-for="category in categories" :key="category" :value="category">
            {{ category }}
        </option>
    </select>
</template>

<style scoped>
select {
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--bg-secondary);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 0.75rem;
    cursor: pointer;
    outline: none;
}   
</style>