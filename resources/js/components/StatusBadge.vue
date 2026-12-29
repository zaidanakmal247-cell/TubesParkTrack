<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
    size: {
        type: String,
        default: 'sm',
    },
});

const styleClass = computed(() => {
    if (props.status === 'Tersedia' || props.status === 'Aktif' || props.status === 'Berhasil') {
        return 'bg-[#15803D]/10 text-[#15803D] border-[#15803D]/25 dark:bg-[#22C55E]/15 dark:text-[#4ADE80] dark:border-[#22C55E]/30';
    }
    if (props.status === 'Terisi' || props.status === 'Sensor Tidak Valid' || props.status === 'Gagal') {
        return 'bg-[#B91C1C]/10 text-[#B91C1C] border-[#B91C1C]/25 dark:bg-[#EF4444]/15 dark:text-[#F87171] dark:border-[#EF4444]/30';
    }
    if (props.status === 'Direservasi') {
        return 'bg-[#B45309]/10 text-[#B45309] border-[#B45309]/25 dark:bg-[#F59E0B]/15 dark:text-[#FBBF24] dark:border-[#F59E0B]/30';
    }
    if (props.status === 'Perlu Cek Sensor' || props.status === 'Gangguan' || props.status === 'Gangguan Sensor') {
        return 'bg-[#C2410C]/10 text-[#C2410C] border-[#C2410C]/25 dark:bg-[#FB923C]/15 dark:text-[#FDBA74] dark:border-[#FB923C]/30';
    }
    return 'bg-surface-alt text-muted border-line';
});

const sizeClass = computed(() =>
    props.size === 'xs' ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-1 text-xs',
);
</script>

<template>
    <span
        :class="[styleClass, sizeClass]"
        class="inline-flex items-center rounded-md border font-semibold whitespace-nowrap"
    >
        {{ status }}
    </span>
</template>
