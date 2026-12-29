<script setup>
import { Moon, Sun } from 'lucide-vue-next';
import { onMounted } from 'vue';
import { useTheme } from '@/composables/useTheme';

const { isDark, initTheme, toggleTheme } = useTheme();

onMounted(() => {
    initTheme();
});
</script>

<template>
    <button
        type="button"
        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-surface text-muted transition hover:bg-surface-alt hover:text-ink"
        :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
        :title="isDark ? 'Mode terang' : 'Mode gelap'"
        @click="toggleTheme"
    >
        <Sun v-if="isDark" class="h-4 w-4" />
        <Moon v-else class="h-4 w-4" />
    </button>
</template>
