import { ref, computed } from 'vue';

// === Daftar user demo (nama beda per akun) ===
const DEMO_USERS = [
    { email: 'admin@campushub.com', password: 'admin123', name: 'Admin CampusHub', role: 'Administrator' },
    { email: 'dosen@campushub.com', password: 'dosen123', name: 'Dr. Dosen Pengampu', role: 'Lecturer' },
    { email: 'staff@campushub.com', password: 'staff123', name: 'Staff Event', role: 'Staff' },
    { email: 'student@campushub.com', password: 'student123', name: 'Aditya Pratama', role: 'Student' },
];

// === State reaktif ===
const isAuthenticated = ref(localStorage.getItem('isAuthenticated') === 'true');
const loggedUser = ref(JSON.parse(localStorage.getItem('loggedUser') || 'null'));
const loginError = ref('');
const isLoggingIn = ref(false);

// === Login ===
function login(email, password, remember = false) {
    isLoggingIn.value = true;
    loginError.value = '';

    return new Promise((resolve) => {
        setTimeout(() => {
            const found = DEMO_USERS.find(
                u => u.email.toLowerCase() === email.toLowerCase().trim() && u.password === password
            );

            if (found) {
                isAuthenticated.value = true;
                loggedUser.value = { email: found.email, name: found.name, role: found.role };

                localStorage.setItem('isAuthenticated', 'true');
                localStorage.setItem('loggedUser', JSON.stringify(loggedUser.value));

                // Sinkronkan dengan useUser
                localStorage.setItem('userName', found.name);
                localStorage.setItem('userRole', found.role);

                if (remember) {
                    localStorage.setItem('rememberMe', 'true');
                }

                isLoggingIn.value = false;
                resolve({ success: true });
            } else {
                loginError.value = 'Email atau password salah!';
                isLoggingIn.value = false;
                resolve({ success: false });
            }
        }, 800);
    });
}

// === Logout ===
function logout() {
    isAuthenticated.value = false;
    loggedUser.value = null;
    localStorage.removeItem('isAuthenticated');
    localStorage.removeItem('loggedUser');
    localStorage.removeItem('rememberMe');
}

// === Auto-login ===
function autoLogin() {
    const remember = localStorage.getItem('rememberMe') === 'true';
    if (remember && loggedUser.value) {
        isAuthenticated.value = true;
    }
}

export function useAuth() {
    return {
        isAuthenticated,
        loggedUser,
        loginError,
        isLoggingIn,
        login,
        logout,
        autoLogin,
        DEMO_USERS,
    };
}