<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CheckCircle2,
    Search,
    WifiOff,
    X,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    initialSlots: {
        type: Array,
        required: true,
    },
    initialSummary: {
        type: Object,
        required: true,
    },
    daftarLantai: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const isPetugas = computed(() => Boolean(page.props.auth?.user?.is_petugas));

const slots = ref([...props.initialSlots]);
const summary = ref({ ...props.initialSummary });
const fetchError = ref('');

const filterTipe = ref('');
const filterLantai = ref('');
const filterStatus = ref('');
const searchQuery = ref('');
const selectedSlotId = ref(null);
const markingNormal = ref(false);

let pollTimer = null;

const selectedSlot = computed(() =>
    slots.value.find((item) => item.id === selectedSlotId.value) || null,
);

const groupedSlots = computed(() => {
    const groups = new Map();

    for (const slot of slots.value) {
        const key = `${slot.lantai}__${slot.lokasi_zona}`;
        if (!groups.has(key)) {
            groups.set(key, {
                key,
                lantai: slot.lantai,
                lokasi_zona: slot.lokasi_zona,
                tipe_slot: slot.tipe_slot,
                items: [],
            });
        }
        groups.get(key).items.push(slot);
    }

    return Array.from(groups.values());
});

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function slotCardClass(slot) {
    if (isPetugas.value && slot.perlu_cek_sensor) {
        return 'border-[#C2410C]/45 bg-[#C2410C]/8 text-[#9A3412] hover:border-[#C2410C] dark:border-[#FB923C]/40 dark:bg-[#FB923C]/12 dark:text-[#FDBA74]';
    }
    if (slot.status_slot === 'Tersedia') {
        return 'border-[#15803D]/35 bg-[#15803D]/6 text-[#166534] hover:border-[#15803D] dark:border-[#22C55E]/35 dark:bg-[#22C55E]/10 dark:text-[#4ADE80]';
    }
    if (slot.status_slot === 'Terisi') {
        return 'border-[#B91C1C]/35 bg-[#B91C1C]/6 text-[#991B1B] hover:border-[#B91C1C] dark:border-[#EF4444]/35 dark:bg-[#EF4444]/10 dark:text-[#F87171]';
    }
    return 'border-[#B45309]/35 bg-[#B45309]/8 text-[#92400E] hover:border-[#B45309] dark:border-[#F59E0B]/35 dark:bg-[#F59E0B]/10 dark:text-[#FBBF24]';
}

function dotColorClass(slot) {
    if (isPetugas.value && slot.perlu_cek_sensor) {
        return 'bg-[#C2410C] dark:bg-[#FB923C]';
    }
    if (slot.status_slot === 'Tersedia') {
        return 'bg-[#15803D] dark:bg-[#4ADE80]';
    }
    if (slot.status_slot === 'Terisi') {
        return 'bg-[#B91C1C] dark:bg-[#F87171]';
    }
    return 'bg-[#B45309] dark:bg-[#FBBF24]';
}

async function muatDataSlot() {
    try {
        const response = await window.axios.get('/slot-parkir/realtime', {
            params: {
                tipe: filterTipe.value || undefined,
                lantai: filterLantai.value || undefined,
                status: filterStatus.value || undefined,
                search: searchQuery.value.trim() || undefined,
            },
        });

        slots.value = response.data.slots;
        summary.value = response.data.summary;
        fetchError.value = '';
    } catch {
        fetchError.value = 'Gagal memuat data denah slot. Periksa koneksi lalu coba lagi.';
    }
}

function pilihFilterTipe(tipe) {
    filterTipe.value = tipe;
    muatDataSlot();
}

function resetFilter() {
    filterTipe.value = '';
    filterLantai.value = '';
    filterStatus.value = '';
    searchQuery.value = '';
    muatDataSlot();
}

function tandaiSensorNormal(slot) {
    markingNormal.value = true;
    router.patch(
        `/slot-parkir/${slot.id}/cek-sensor`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => muatDataSlot(),
            onFinish: () => {
                markingNormal.value = false;
            },
        },
    );
}

onMounted(() => {
    pollTimer = window.setInterval(() => {
        if (!document.hidden) {
            muatDataSlot();
        }
    }, 2000);
});

onBeforeUnmount(() => {
    if (pollTimer !== null) {
        window.clearInterval(pollTimer);
        pollTimer = null;
    }
});
</script>

<template>
    <Head title="Denah & Status Slot" />

    <AppLayout
        title="Denah & Status Slot"
        subtitle="Status ketersediaan slot parkir Lantai 1 sampai Lantai 3"
    >
        <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line border-l-4 border-l-[#15803D] bg-surface p-4">
                <p class="text-xs font-medium text-muted">Reguler Tersedia</p>
                <p class="mt-1.5 font-mono text-2xl font-bold text-[#15803D] dark:text-[#4ADE80]">{{ summary.reguler_tersedia }}</p>
            </div>
            <div class="rounded-xl border border-line border-l-4 border-l-brand bg-surface p-4">
                <p class="text-xs font-medium text-muted">VIP Tersedia</p>
                <p class="mt-1.5 font-mono text-2xl font-bold text-brand">{{ summary.vip_tersedia }}</p>
            </div>
            <div class="rounded-xl border border-line border-l-4 border-l-[#B91C1C] bg-surface p-4">
                <p class="text-xs font-medium text-muted">Terisi</p>
                <p class="mt-1.5 font-mono text-2xl font-bold text-[#B91C1C] dark:text-[#F87171]">{{ summary.terisi }}</p>
            </div>
            <div
                v-if="isPetugas"
                class="rounded-xl border border-line border-l-4 border-l-[#C2410C] bg-surface p-4"
            >
                <p class="text-xs font-medium text-muted">Perlu Cek Sensor</p>
                <p class="mt-1.5 font-mono text-2xl font-bold text-[#C2410C] dark:text-[#FDBA74]">{{ summary.perlu_cek_sensor }}</p>
            </div>
            <div
                v-else
                class="rounded-xl border border-line border-l-4 border-l-[#B45309] bg-surface p-4"
            >
                <p class="text-xs font-medium text-muted">Direservasi</p>
                <p class="mt-1.5 font-mono text-2xl font-bold text-[#B45309] dark:text-[#FBBF24]">{{ summary.direservasi }}</p>
            </div>
        </section>

        <section
            v-if="fetchError"
            role="alert"
            class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#B91C1C]/30 bg-[#B91C1C]/10 px-4 py-3 text-sm text-[#991B1B] dark:text-[#FCA5A5]"
        >
            <div class="flex items-center gap-2.5">
                <WifiOff class="h-4 w-4 shrink-0" />
                <span class="font-medium">{{ fetchError }}</span>
            </div>
            <button
                type="button"
                class="rounded-lg bg-[#B91C1C] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#991B1B]"
                @click="muatDataSlot"
            >
                Coba lagi
            </button>
        </section>

        <section class="rounded-xl border border-line bg-surface p-4 sm:p-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        v-for="opsi in [
                            { label: 'Semua Tipe', value: '' },
                            { label: 'Reguler', value: 'Reguler' },
                            { label: 'VIP', value: 'VIP' },
                        ]"
                        :key="opsi.value"
                        type="button"
                        :class="
                            filterTipe === opsi.value
                                ? 'bg-brand text-white border-brand'
                                : 'bg-surface text-muted border-line hover:text-ink'
                        "
                        class="rounded-lg border px-3.5 py-2 text-xs font-semibold transition"
                        @click="pilihFilterTipe(opsi.value)"
                    >
                        {{ opsi.label }}
                    </button>

                    <select
                        v-model="filterLantai"
                        class="rounded-lg border border-line bg-surface px-3 py-2 text-xs font-semibold text-ink focus:border-brand focus:outline-none"
                        @change="muatDataSlot"
                    >
                        <option value="">Semua Lantai</option>
                        <option v-for="lantai in daftarLantai" :key="lantai" :value="lantai">
                            {{ lantai }}
                        </option>
                    </select>

                    <select
                        v-model="filterStatus"
                        class="rounded-lg border border-line bg-surface px-3 py-2 text-xs font-semibold text-ink focus:border-brand focus:outline-none"
                        @change="muatDataSlot"
                    >
                        <option value="">Semua Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Direservasi">Direservasi</option>
                        <option v-if="isPetugas" value="PerluCek">Perlu Cek Sensor</option>
                    </select>
                </div>

                <form class="relative w-full lg:w-64" @submit.prevent="muatDataSlot">
                    <Search class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-muted" />
                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Cari kode slot..."
                        class="w-full rounded-lg border border-line bg-surface py-2 pr-3 pl-8 text-xs text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                        @input="muatDataSlot"
                    />
                </form>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-4 border-t border-line pt-3 text-xs text-muted">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#15803D] dark:bg-[#4ADE80]" />
                    Tersedia
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#B91C1C] dark:bg-[#F87171]" />
                    Terisi
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#B45309] dark:bg-[#FBBF24]" />
                    Direservasi
                </span>
                <span v-if="isPetugas" class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#C2410C] dark:bg-[#FB923C]" />
                    Perlu Cek Sensor
                </span>
            </div>
        </section>

        <section
            v-if="groupedSlots.length === 0"
            class="rounded-xl border border-line bg-surface p-10 text-center"
        >
            <p class="text-sm font-semibold text-ink">Tidak ada slot yang sesuai filter.</p>
            <p class="mt-1 text-xs text-muted">Ubah filter atau tampilkan semua slot parkir.</p>
            <button
                type="button"
                class="mt-4 rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-hover"
                @click="resetFilter"
            >
                Tampilkan semua slot
            </button>
        </section>

        <div v-else class="grid gap-5 lg:grid-cols-2">
            <section
                v-for="group in groupedSlots"
                :key="group.key"
                class="rounded-xl border border-line bg-surface p-5"
            >
                <div class="mb-4 flex items-center justify-between gap-2 border-b border-line pb-3">
                    <div>
                        <h2 class="text-sm font-bold text-ink">{{ group.lokasi_zona }}</h2>
                        <p class="text-xs text-muted">{{ group.lantai }}</p>
                    </div>
                    <span
                        :class="
                            group.tipe_slot === 'VIP'
                                ? 'bg-brand-soft text-brand border-brand-line'
                                : 'bg-surface-alt text-muted border-line'
                        "
                        class="rounded-md border px-2.5 py-0.5 text-xs font-semibold"
                    >
                        {{ group.tipe_slot }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    <button
                        v-for="slot in group.items"
                        :key="slot.id"
                        type="button"
                        :class="[
                            slotCardClass(slot),
                            selectedSlotId === slot.id ? 'ring-2 ring-brand ring-offset-2 ring-offset-surface' : '',
                        ]"
                        class="relative flex flex-col justify-between rounded-lg border-2 border-dashed p-3 text-left transition"
                        @click="selectedSlotId = slot.id"
                    >
                        <div class="flex items-center justify-between gap-1">
                            <span :class="dotColorClass(slot)" class="h-2.5 w-2.5 rounded-full" />
                            <AlertTriangle
                                v-if="isPetugas && slot.perlu_cek_sensor"
                                class="h-3.5 w-3.5 text-[#C2410C] dark:text-[#FDBA74]"
                            />
                        </div>
                        <div class="mt-4">
                            <p class="font-mono text-base font-bold tracking-tight">{{ slot.kode_slot }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold">
                                {{ isPetugas && slot.perlu_cek_sensor ? 'Cek Sensor' : slot.status_slot }}
                            </p>
                        </div>
                    </button>
                </div>

                <div class="mt-3 flex items-center justify-center rounded-md bg-surface-alt py-1.5 text-[11px] font-medium text-muted">
                    Jalur kendaraan
                </div>
            </section>
        </div>

        <div
            v-if="selectedSlot"
            class="fixed inset-0 z-50 flex items-end justify-center bg-black/50 p-0 sm:items-center sm:p-4"
            role="dialog"
            aria-modal="true"
            @click.self="selectedSlotId = null"
        >
            <div class="w-full max-w-md rounded-t-xl border border-line bg-surface p-6 shadow-xl sm:rounded-xl">
                <div class="flex items-start justify-between gap-3 border-b border-line pb-4">
                    <div>
                        <p class="font-mono text-2xl font-bold text-ink">{{ selectedSlot.kode_slot }}</p>
                        <p class="text-xs text-muted">{{ selectedSlot.lokasi_zona }} · {{ selectedSlot.lantai }}</p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-muted hover:bg-surface-alt hover:text-ink"
                        aria-label="Tutup rincian slot"
                        @click="selectedSlotId = null"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Tipe Slot</dt>
                        <dd class="font-semibold text-ink">{{ selectedSlot.tipe_slot }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Tarif per Jam</dt>
                        <dd class="font-mono font-bold text-ink">{{ formatRupiah(selectedSlot.tarif_per_jam) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Status Keterisian</dt>
                        <dd><StatusBadge :status="selectedSlot.status_slot" size="xs" /></dd>
                    </div>
                </dl>

                <div
                    v-if="isPetugas"
                    class="mt-5 space-y-3 rounded-lg border border-line bg-surface-alt p-4"
                >
                    <p class="text-xs font-bold text-ink">Informasi Sensor (Petugas)</p>
                    <dl class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <dt class="text-muted">Kode Sensor</dt>
                            <dd class="font-mono font-semibold text-ink">{{ selectedSlot.sensor?.kode_sensor || '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-muted">Kondisi Deteksi</dt>
                            <dd class="font-semibold text-ink">
                                {{ selectedSlot.sensor?.status_deteksi ? 'Kendaraan terdeteksi' : 'Kosong' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-muted">Status Perangkat</dt>
                            <dd>
                                <StatusBadge
                                    :status="selectedSlot.perlu_cek_sensor ? 'Perlu Cek Sensor' : (selectedSlot.sensor?.status_perangkat || 'Aktif')"
                                    size="xs"
                                />
                            </dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-muted">Update Terakhir</dt>
                            <dd class="font-mono text-ink">{{ selectedSlot.sensor?.waktu_update || '-' }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <button
                            v-if="selectedSlot.perlu_cek_sensor"
                            type="button"
                            :disabled="markingNormal"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#15803D] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#166534] disabled:opacity-60"
                            @click="tandaiSensorNormal(selectedSlot)"
                        >
                            <CheckCircle2 class="h-3.5 w-3.5" />
                            <span>{{ markingNormal ? 'Menyimpan...' : 'Tandai Sensor Normal' }}</span>
                        </button>
                        <Link
                            :href="`/slot-parkir/${selectedSlot.id}/edit`"
                            class="inline-flex flex-1 items-center justify-center rounded-lg border border-line bg-surface px-3 py-2 text-xs font-semibold text-ink transition hover:bg-canvas"
                        >
                            Edit Slot
                        </Link>
                    </div>
                </div>

                <div class="mt-5">
                    <button
                        type="button"
                        class="w-full rounded-lg border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-surface-alt"
                        @click="selectedSlotId = null"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
