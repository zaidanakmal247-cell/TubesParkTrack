<script setup>
defineProps({
    light: {
        type: Boolean,
        default: false,
    },
    compact: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div class="inline-flex items-center gap-2.5 select-none">
        <img
            src="/img/logo/Logo_new_crop.png"
            alt="Logo ParkTrack"
            :class="compact ? 'h-8 w-auto' : 'h-9 w-auto'"
            class="object-contain shrink-0"
        />
        <span
            v-if="!compact"
            :class="light ? 'text-white' : 'text-ink'"
            class="text-lg font-extrabold tracking-tight"
        >
            ParkTrack
        </span>
    </div>
</template>
