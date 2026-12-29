import { ref } from 'vue';

const STORAGE_KEY = 'parktrack_theme';
const isDark = ref(false);

function applyTheme(dark) {
    isDark.value = dark;
    if (typeof document !== 'undefined') {
        document.documentElement.classList.toggle('dark', dark);
    }
}

export function useTheme() {
    function initTheme() {
        if (typeof window === 'undefined') {
            return;
        }
        try {
            const saved = window.localStorage.getItem(STORAGE_KEY);
            applyTheme(saved ? saved === 'dark' : document.documentElement.classList.contains('dark'));
        } catch {
            applyTheme(document.documentElement.classList.contains('dark'));
        }
    }

    function toggleTheme() {
        const next = !isDark.value;
        applyTheme(next);
        try {
            window.localStorage.setItem(STORAGE_KEY, next ? 'dark' : 'light');
        } catch {}
    }

    return {
        isDark,
        initTheme,
        toggleTheme,
    };
}
