import { ref, computed } from 'vue';

// Ambil data dari localStorage jika ada, atau mulai dengan array kosong
const registrations = ref(JSON.parse(localStorage.getItem('kampusku_registrations') || '[]'));

export function useEvents() {
    // Fungsi untuk mendaftar event
    const registerEvent = (event) => {
        // Cek apakah sudah pernah mendaftar
        if (registrations.value.find(r => r.eventId === event.id)) {
            return { success: false, message: 'Anda sudah terdaftar di event ini!' };
        }

        // Cek ketersediaan kursi
        if (event.seats <= 0) {
            return { success: false, message: 'Maaf, tiket sudah habis!' };
        }

        // Buat data registrasi baru
        const newReg = {
            id: Date.now(), // ID unik
            eventId: event.id,
            event: { ...event }, // Salin data event
            status: 'Confirmed',
            ticketCode: 'TIX-' + Math.random().toString(36).substr(2, 6).toUpperCase(),
            tickets: 1,
            registeredAt: new Date().toISOString()
        };

        registrations.value.push(newReg);
        event.seats--; // Kurangi kursi pada object event yang di-pass
        saveToLocalStorage();

        return { success: true, message: 'Berhasil mendaftar event!' };
    };

    // Fungsi untuk membatalkan registrasi
    const cancelRegistration = (regId) => {
        const index = registrations.value.findIndex(r => r.id === regId);
        if (index !== -1) {
            registrations.value.splice(index, 1);
            saveToLocalStorage();
            return { success: true, message: 'Registrasi berhasil dibatalkan.' };
        }
        return { success: false, message: 'Registrasi tidak ditemukan.' };
    };

    // Simpan ke localStorage
    const saveToLocalStorage = () => {
        localStorage.setItem('kampusku_registrations', JSON.stringify(registrations.value));
    };

    // Hitung total registrasi (untuk badge di sidebar)
    const registrationCount = computed(() => registrations.value.length);
    
    // Dapatkan detail registrasi (untuk halaman My Registrations)
    const getRegistrationDetails = computed(() => registrations.value);

    return {
        registrations,
        registerEvent,
        cancelRegistration,
        registrationCount,
        getRegistrationDetails
    };
}