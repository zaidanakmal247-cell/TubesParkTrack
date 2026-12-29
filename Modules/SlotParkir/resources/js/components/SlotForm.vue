<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    form: {
        type: Object,
        required: true,
    },
    submitLabel: {
        type: String,
        default: 'Simpan Slot',
    },
});

const emit = defineEmits(['submit']);

const lantaiOptions = ['Lantai 1', 'Lantai 2', 'Lantai 3', 'Basement'];
const tipeOptions = ['Reguler', 'VIP'];
const statusOptions = ['Tersedia', 'Terisi', 'Direservasi'];
</script>

<template>
    <form
        class="max-w-2xl space-y-5 rounded-xl border border-line bg-surface p-6"
        novalidate
        @submit.prevent="emit('submit')"
    >
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="kode_slot" class="block text-sm font-semibold text-ink">
                    Kode Slot
                </label>
                <input
                    id="kode_slot"
                    v-model="form.kode_slot"
                    type="text"
                    placeholder="A-06"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm uppercase text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.kode_slot" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.kode_slot }}
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="kode_sensor" class="block text-sm font-semibold text-ink">
                    Kode Sensor <span class="font-normal text-muted">(Opsional)</span>
                </label>
                <input
                    id="kode_sensor"
                    v-model="form.kode_sensor"
                    type="text"
                    placeholder="Otomatis: SNS-A06"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm uppercase text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.kode_sensor" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.kode_sensor }}
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="tipe_slot" class="block text-sm font-semibold text-ink">
                    Tipe Slot
                </label>
                <select
                    id="tipe_slot"
                    v-model="form.tipe_slot"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option v-for="opsi in tipeOptions" :key="opsi" :value="opsi">
                        {{ opsi }}
                    </option>
                </select>
                <p v-if="form.errors.tipe_slot" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.tipe_slot }}
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="lantai" class="block text-sm font-semibold text-ink">
                    Lantai
                </label>
                <select
                    id="lantai"
                    v-model="form.lantai"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option v-for="opsi in lantaiOptions" :key="opsi" :value="opsi">
                        {{ opsi }}
                    </option>
                </select>
                <p v-if="form.errors.lantai" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.lantai }}
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="lokasi_zona" class="block text-sm font-semibold text-ink">
                    Lokasi Zona
                </label>
                <input
                    id="lokasi_zona"
                    v-model="form.lokasi_zona"
                    type="text"
                    placeholder="Zona A - Reguler"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.lokasi_zona" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.lokasi_zona }}
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="tarif_per_jam" class="block text-sm font-semibold text-ink">
                    Tarif per Jam (Rp)
                </label>
                <input
                    id="tarif_per_jam"
                    v-model="form.tarif_per_jam"
                    type="number"
                    min="1000"
                    step="500"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.tarif_per_jam" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.tarif_per_jam }}
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label for="status_slot" class="block text-sm font-semibold text-ink">
                    Status Slot
                </label>
                <select
                    id="status_slot"
                    v-model="form.status_slot"
                    class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option v-for="opsi in statusOptions" :key="opsi" :value="opsi">
                        {{ opsi }}
                    </option>
                </select>
                <p v-if="form.errors.status_slot" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.status_slot }}
                </p>
            </div>

            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2.5 text-sm font-medium text-ink">
                    <input
                        v-model="form.perlu_cek_sensor"
                        type="checkbox"
                        class="h-4 w-4 rounded border-line text-[#C2410C] focus:ring-[#C2410C]"
                    />
                    <span>Tandai perlu cek sensor</span>
                </label>
            </div>
        </div>

        <div class="flex flex-wrap gap-2.5 border-t border-line pt-4">
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:opacity-60"
            >
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </button>
            <Link
                href="/slot-parkir"
                class="rounded-lg border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-ink transition hover:bg-surface-alt"
            >
                Batal
            </Link>
        </div>
    </form>
</template>
