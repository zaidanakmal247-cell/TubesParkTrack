<script setup>
import { usePage } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle2, X } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const page = usePage();
const dismissedKey = ref('');

const success = computed(() => page.props.flash?.success || null);
const error = computed(() => page.props.flash?.error || null);

const currentKey = computed(() => `${success.value || ''}|${error.value || ''}`);
const isVisible = computed(() => Boolean(success.value || error.value) && dismissedKey.value !== currentKey.value);

watch(currentKey, () => {
    dismissedKey.value = '';
});

function close() {
    dismissedKey.value = currentKey.value;
}
</script>

<template>
    <div
        v-if="isVisible"
        role="status"
        :class="
            error
                ? 'bg-[#B91C1C]/10 border-[#B91C1C]/30 text-[#991B1B] dark:bg-[#EF4444]/15 dark:border-[#EF4444]/35 dark:text-[#FCA5A5]'
                : 'bg-[#15803D]/10 border-[#15803D]/30 text-[#166534] dark:bg-[#22C55E]/15 dark:border-[#22C55E]/35 dark:text-[#86EFAC]'
        "
        class="flex items-start justify-between gap-3 rounded-lg border px-4 py-3 text-sm"
    >
        <div class="flex items-start gap-2.5">
            <AlertCircle v-if="error" class="mt-0.5 h-4 w-4 shrink-0" />
            <CheckCircle2 v-else class="mt-0.5 h-4 w-4 shrink-0" />
            <p class="font-medium leading-snug">{{ error || success }}</p>
        </div>
        <button
            type="button"
            class="rounded-md p-0.5 opacity-70 transition hover:opacity-100"
            aria-label="Tutup pemberitahuan"
            @click="close"
        >
            <X class="h-4 w-4" />
        </button>
    </div>
</template>
