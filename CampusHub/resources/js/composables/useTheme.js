import { ref, watch } from 'vue';

// State reaktif global
const theme = ref(localStorage.getItem('theme') || 'light');
const accent = ref(localStorage.getItem('accent') || '#e74c3c');
const accentLight = ref(localStorage.getItem('accentLight') || '#fdecea');
const accentHover = ref(localStorage.getItem('accentHover') || '#c0392b');
const fontSize = ref(localStorage.getItem('fontSize') || 'medium');
const compact = ref(localStorage.getItem('compact') === 'true');
const notifications = ref(localStorage.getItem('notifications') !== 'false');
const userName = ref(localStorage.getItem('userName') || 'Putri Hayati');

// Preset accent colors (coral jadi default)
export const accentPresets = [
    { name: 'Coral',  value: '#e74c3c', light: '#fdecea', hover: '#c0392b' },
    { name: 'Purple', value: '#6d28d9', light: '#ede9fe', hover: '#5b21b6' },
    { name: 'Blue',   value: '#2563eb', light: '#dbeafe', hover: '#1d4ed8' },
    { name: 'Green',  value: '#059669', light: '#d1fae5', hover: '#047857' },
    { name: 'Pink',   value: '#db2777', light: '#fce7f3', hover: '#be185d' },
    { name: 'Orange', value: '#ea580c', light: '#ffedd5', hover: '#c2410c' },
];

// Apply theme
function applyTheme(value) {
    let finalTheme = value;
    if (value === 'system') {
        finalTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    document.documentElement.setAttribute('data-theme', finalTheme);
}

function applyAccent() {
    document.documentElement.style.setProperty('--accent', accent.value);
    document.documentElement.style.setProperty('--accent-light', accentLight.value);
    document.documentElement.style.setProperty('--accent-hover', accentHover.value);
}

function applyFontSize(size) {
    document.documentElement.setAttribute('data-fontsize', size);
}

function applyCompact(value) {
    document.documentElement.setAttribute('data-compact', value.toString());
}

// Watchers
watch(theme, (val) => { localStorage.setItem('theme', val); applyTheme(val); }, { immediate: true });
watch([accent, accentLight, accentHover], () => {
    localStorage.setItem('accent', accent.value);
    localStorage.setItem('accentLight', accentLight.value);
    localStorage.setItem('accentHover', accentHover.value);
    applyAccent();
}, { immediate: true });
watch(fontSize, (val) => { localStorage.setItem('fontSize', val); applyFontSize(val); }, { immediate: true });
watch(compact, (val) => { localStorage.setItem('compact', val.toString()); applyCompact(val); }, { immediate: true });
watch(notifications, (val) => { localStorage.setItem('notifications', val.toString()); });
watch(userName, (val) => { localStorage.setItem('userName', val); });

// System theme change
if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (theme.value === 'system') applyTheme('system');
    });
}

// Helper buat ganti accent sekaligus light & hover
function setAccent(preset) {
    accent.value = preset.value;
    accentLight.value = preset.light;
    accentHover.value = preset.hover;
}

export function useTheme() {
    return {
        theme, accent, fontSize, compact, notifications, userName,
        accentPresets, setAccent
    };
}