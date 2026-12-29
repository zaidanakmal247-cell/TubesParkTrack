<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    slots: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    summary: {
        type: Object,
        required: true,
    },
});

const search = ref(props.filters.search || '');
const tipe = ref(props.filters.tipe || '');
const status = ref(props.filters.status || '');
const deleting = ref(null);
const processingDelete = ref(false);

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function terapkanFilter() {
    router.get(
        '/slot-parkir',
        {
            search: search.value || undefined,
            tipe: tipe.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

function resetFilter() {
    search.value = '';
    tipe.value = '';
    status.value = '';
    terapkanFilter();
}

function hapusSlot() {
    if (!deleting.value) {
        return;
    }

    router.delete(`/slot-parkir/${deleting.value.id}`, {
        preserveScroll: true,
        onStart: () => {
            processingDelete.value = true;
        },
        onFinish: () => {
            processingDelete.value = false;
            deleting.value = null;
        },
    });
}

function bersihLabel(label) {
    return label.replace(/&laquo;\s*/g, '« ').replace(/\s*&raquo;/g, ' »');
}
</script>

<template>
    <Head title="Kelola Slot Parkir" />

    <AppLayout
        title="Kelola Slot Parkir"
        subtitle="Tambah, ubah, dan pantau data slot beserta sensor terhubung"
    >
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2 text-xs">
                <span class="rounded-md border border-line bg-surface px-3 py-1.5 font-medium text-muted">
                    Total: <strong class="font-mono text-ink">{{ summary.total }}</strong>
                </span>
                <span class="rounded-md border border-[#15803D]/25 bg-[#15803D]/10 px-3 py-1.5 font-medium text-[#15803D] dark:text-[#4ADE80]">
                    Tersedia: <strong class="font-mono">{{ summary.tersedia }}</strong>
                </span>
                <span class="rounded-md border border-[#C2410C]/25 bg-[#C2410C]/10 px-3 py-1.5 font-medium text-[#C2410C] dark:text-[#FDBA74]">
                    Perlu Cek: <strong class="font-mono">{{ summary.perlu_cek_sensor }}</strong>
                </span>
            </div>

            <Link
                href="/slot-parkir/create"
                class="inline-flex items-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover"
            >
                <Plus class="h-4 w-4" />
                <span>Tambah Slot</span>
            </Link>
        </div>

        <section class="overflow-hidden rounded-xl border border-line bg-surface">
            <form
                class="flex flex-wrap items-center gap-2.5 border-b border-line p-4"
                @submit.prevent="terapkanFilter"
            >
                <div class="relative min-w-[200px] flex-1">
                    <Search class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted" />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari kode slot, zona, atau lantai..."
                        class="w-full rounded-lg border border-line bg-surface py-2 pr-3 pl-9 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                    />
                </div>

                <select
                    v-model="tipe"
                    class="rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                    @change="terapkanFilter"
                >
                    <option value="">Semua Tipe</option>
                    <option value="Reguler">Reguler</option>
                    <option value="VIP">VIP</option>
                </select>

                <select
                    v-model="status"
                    class="rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                    @change="terapkanFilter"
                >
                    <option value="">Semua Status</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                    <option value="Direservasi">Direservasi</option>
                    <option value="PerluCek">Perlu Cek Sensor</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover"
                >
                    Cari
                </button>

                <button
                    v-if="search || tipe || status"
                    type="button"
                    class="rounded-lg border border-line px-3 py-2 text-sm font-semibold text-muted transition hover:text-ink"
                    @click="resetFilter"
                >
                    Reset
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-alt text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Kode Slot</th>
                            <th class="px-5 py-3">Kode Sensor</th>
                            <th class="px-5 py-3">Tipe</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3">Tarif / Jam</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-if="slots.data.length === 0">
                            <td colspan="7" class="px-5 py-10 text-center text-muted">
                                Data slot parkir tidak ditemukan.
                            </td>
                        </tr>
                        <tr v-for="slot in slots.data" :key="slot.id" class="hover:bg-surface-alt/60">
                            <td class="px-5 py-3.5 font-mono font-bold text-ink">{{ slot.kode_slot }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ slot.sensor?.kode_sensor || '-' }}</td>
                            <td class="px-5 py-3.5 font-medium text-ink">{{ slot.tipe_slot }}</td>
                            <td class="px-5 py-3.5 text-muted">{{ slot.lokasi_zona }} · {{ slot.lantai }}</td>
                            <td class="px-5 py-3.5 font-mono font-semibold text-ink">{{ formatRupiah(slot.tarif_per_jam) }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <StatusBadge :status="slot.status_slot" size="xs" />
                                    <StatusBadge v-if="slot.perlu_cek_sensor" status="Perlu Cek Sensor" size="xs" />
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <Link
                                        :href="`/slot-parkir/${slot.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-surface-alt"
                                    >
                                        <Pencil class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 rounded-lg border border-[#B91C1C]/30 bg-[#B91C1C]/10 px-2.5 py-1.5 text-xs font-semibold text-[#B91C1C] transition hover:bg-[#B91C1C] hover:text-white dark:text-[#F87171]"
                                        @click="deleting = slot"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="slots.links.length > 3"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3 text-xs text-muted"
            >
                <span>Menampilkan {{ slots.from || 0 }}–{{ slots.to || 0 }} dari {{ slots.total }} slot</span>
                <div class="flex flex-wrap gap-1">
                    <template v-for="(link, index) in slots.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            :class="link.active ? 'bg-brand text-white border-brand' : 'bg-surface text-ink border-line hover:bg-surface-alt'"
                            class="rounded-lg border px-2.5 py-1 font-semibold transition"
                        >
                            {{ bersihLabel(link.label) }}
                        </Link>
                        <span
                            v-else
                            class="rounded-lg border border-line bg-surface-alt px-2.5 py-1 text-muted/60"
                        >
                            {{ bersihLabel(link.label) }}
                        </span>
                    </template>
                </div>
            </div>
        </section>

        <ConfirmDialog
            :open="deleting !== null"
            title="Hapus slot parkir?"
            :message="deleting ? `Slot ${deleting.kode_slot} beserta sensor terkait akan dihapus permanen.` : ''"
            confirm-label="Ya, hapus"
            :processing="processingDelete"
            @confirm="hapusSlot"
            @cancel="deleting = null"
        />
    </AppLayout>
</template>
