<script setup>
import { AlertTriangle } from 'lucide-vue-next';

defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Konfirmasi tindakan',
    },
    message: {
        type: String,
        default: '',
    },
    confirmLabel: {
        type: String,
        default: 'Ya, hapus',
    },
    processing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['confirm', 'cancel']);
</script>

<template>
    <div
        v-if="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-[1px]"
        role="dialog"
        aria-modal="true"
    >
        <div class="w-full max-w-md rounded-xl border border-line bg-surface p-6 shadow-xl">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#B91C1C]/10 text-[#B91C1C] dark:bg-[#EF4444]/15 dark:text-[#F87171]">
                    <AlertTriangle class="h-5 w-5" />
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-ink">{{ title }}</h3>
                    <p class="text-sm leading-relaxed text-muted">{{ message }}</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <button
                    type="button"
                    :disabled="processing"
                    class="rounded-lg border border-line bg-surface px-4 py-2 text-sm font-semibold text-ink transition hover:bg-surface-alt disabled:opacity-50"
                    @click="emit('cancel')"
                >
                    Batal
                </button>
                <button
                    type="button"
                    :disabled="processing"
                    class="rounded-lg bg-[#B91C1C] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#991B1B] disabled:opacity-50"
                    @click="emit('confirm')"
                >
                    {{ processing ? 'Memproses...' : confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>
