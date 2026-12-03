import { ref, watch } from 'vue';

const load = (key, fallback) => localStorage.getItem(key) || fallback;

const userName = ref(load('userName', 'Guest'));
const userEmail = ref(load('userEmail', 'guest@campushub.com'));
const userBio = ref(load('userBio', 'Selamat datang di EventHub!'));
const userNim = ref(load('userNim', '-'));
const userMajor = ref(load('userMajor', '-'));
const userRole = ref(load('userRole', 'Guest'));
const userAvatar = ref(load('userAvatar', 'https://i.pravatar.cc/150?img=5'));

watch(userName, v => localStorage.setItem('userName', v));
watch(userEmail, v => localStorage.setItem('userEmail', v));
watch(userBio, v => localStorage.setItem('userBio', v));
watch(userNim, v => localStorage.setItem('userNim', v));
watch(userMajor, v => localStorage.setItem('userMajor', v));
watch(userRole, v => localStorage.setItem('userRole', v));
watch(userAvatar, v => localStorage.setItem('userAvatar', v));

export function useUser() {
    return {
        userName, userEmail, userBio, userNim,
        userMajor, userRole, userAvatar
    };
}   