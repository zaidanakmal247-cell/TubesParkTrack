<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CheckCircle2,
    Clock,
    CreditCard,
    Map,
    MapPin,
    Radio,
    ReceiptText,
    Settings2,
    SquareParking,
} from 'lucide-vue-next';
import { computed } from 'vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps({
    summary: {
        type: Object,
        required: true,
    },
    totalSensorAktif: {
        type: Number,
        default: 0,
    },
    slotPerluCek: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || null);
const isPetugas = computed(() => Boolean(user.value?.is_petugas));

const subtitle = computed(() =>
    isPetugas.value
        ? 'Ringkasan slot parkir dan status perangkat sensor'
        : 'Pantau ketersediaan slot Reguler dan VIP sebelum tiba',
);
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :title="isPetugas ? 'Dashboard Petugas' : 'Dashboard Pengendara'" :subtitle="subtitle">
        <section class="relative overflow-hidden rounded-xl border border-line bg-[#14171A]">
            <img
                src="/img/logo/summarecon_mall.jpg"
                alt="Summarecon Mall Bandung"
                class="absolute inset-0 h-full w-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#111417]/92 via-[#111417]/78 to-[#111417]/40" />

            <div class="relative z-10 flex min-h-[200px] flex-col justify-between gap-6 p-6 sm:p-7 lg:flex-row lg:items-end">
                <div class="space-y-2.5">
                    <div class="inline-flex items-center gap-1.5 rounded-md border border-white/20 bg-black/35 px-2.5 py-1 text-xs font-medium text-slate-100">
                        <MapPin class="h-3.5 w-3.5 text-[#5EC2D8]" />
                        <span>Summarecon Mall Bandung · Gedebage</span>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Halo, {{ user?.name }}
                    </h2>
                    <p class="max-w-xl text-sm leading-relaxed text-slate-200">
                        <template v-if="isPetugas">
                            Kelola 30 slot parkir di Lantai 1 sampai Lantai 3, pantau sensor aktif, dan tindak lanjuti slot yang bermasalah.
                        </template>
                        <template v-else>
                            Lihat ketersediaan 30 slot parkir Lantai 1 sampai Lantai 3 sebelum tiba di area gedung.
                        </template>
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <Link
                        href="/denah-slot"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover"
                    >
                        <Map class="h-4 w-4" />
                        <span>Buka Denah Slot</span>
                    </Link>
                    <Link
                        v-if="isPetugas"
                        href="/sensor-parkir"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-black/40 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black/60"
                    >
                        <Radio class="h-4 w-4" />
                        <span>Sensor Parkir</span>
                    </Link>
                    <Link
                        v-if="isPetugas"
                        href="/kelola-denda"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-black/40 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black/60"
                    >
                        <ReceiptText class="h-4 w-4" />
                        <span>Kelola Jenis Denda</span>
                    </Link>
                    <Link
                        v-else
                        href="/checkout-parkir"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-black/40 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black/60"
                    >
                        <CreditCard class="h-4 w-4" />
                        <span>Check-out & Bayar</span>
                    </Link>
                    <Link
                        v-if="!isPetugas"
                        href="/denda-pelanggaran"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-black/40 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-black/60"
                    >
                        <ReceiptText class="h-4 w-4" />
                        <span>Denda Pelanggaran</span>
                    </Link>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line border-l-4 border-l-brand bg-surface p-5">
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Total Slot Parkir</span>
                    <SquareParking class="h-4 w-4 text-brand" />
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-ink">{{ summary.total }}</p>
                <p class="mt-1 text-xs text-muted">Lantai 1, 2, dan 3</p>
            </div>

            <div class="rounded-xl border border-line border-l-4 border-l-[#15803D] bg-surface p-5">
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Slot Tersedia</span>
                    <CheckCircle2 class="h-4 w-4 text-[#15803D] dark:text-[#4ADE80]" />
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-[#15803D] dark:text-[#4ADE80]">{{ summary.tersedia }}</p>
                <p class="mt-1 text-xs text-muted">
                    Reguler: <strong class="font-mono text-ink">{{ summary.reguler_tersedia }}</strong> · VIP: <strong class="font-mono text-ink">{{ summary.vip_tersedia }}</strong>
                </p>
            </div>

            <div class="rounded-xl border border-line border-l-4 border-l-[#B91C1C] bg-surface p-5">
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Slot Terisi</span>
                    <SquareParking class="h-4 w-4 text-[#B91C1C] dark:text-[#F87171]" />
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-[#B91C1C] dark:text-[#F87171]">{{ summary.terisi }}</p>
                <p class="mt-1 text-xs text-muted">Terdeteksi kendaraan</p>
            </div>

            <div
                v-if="isPetugas"
                class="rounded-xl border border-line border-l-4 border-l-[#C2410C] bg-surface p-5"
            >
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Perlu Cek Sensor</span>
                    <AlertTriangle class="h-4 w-4 text-[#C2410C] dark:text-[#FDBA74]" />
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-[#C2410C] dark:text-[#FDBA74]">{{ summary.perlu_cek_sensor }}</p>
                <p class="mt-1 text-xs text-muted">Sensor aktif: <strong class="font-mono text-ink">{{ totalSensorAktif }}</strong></p>
            </div>

            <div
                v-else
                class="rounded-xl border border-line border-l-4 border-l-[#B45309] bg-surface p-5"
            >
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Slot Direservasi</span>
                    <Clock class="h-4 w-4 text-[#B45309] dark:text-[#FBBF24]" />
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-[#B45309] dark:text-[#FBBF24]">{{ summary.direservasi }}</p>
                <p class="mt-1 text-xs text-muted">Sedang dipesan</p>
            </div>
        </section>

        <section v-if="isPetugas" class="rounded-xl border border-line bg-surface">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h3 class="text-base font-bold text-ink">Slot yang perlu pengecekan sensor</h3>
                    <p class="text-xs text-muted">Status terakhir tetap ditampilkan sampai petugas menandai sensor normal kembali.</p>
                </div>
                <Link
                    href="/slot-parkir"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-line px-3 py-1.5 text-xs font-semibold text-ink transition hover:bg-surface-alt"
                >
                    <Settings2 class="h-3.5 w-3.5" />
                    <span>Kelola Semua Slot</span>
                </Link>
            </div>

            <div v-if="slotPerluCek.length === 0" class="p-8 text-center text-sm text-muted">
                Semua sensor berjalan normal. Tidak ada slot yang memerlukan pengecekan.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-alt text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Kode Slot</th>
                            <th class="px-5 py-3">Kode Sensor</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3">Status Terakhir</th>
                            <th class="px-5 py-3">Kondisi</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-for="slot in slotPerluCek" :key="slot.id" class="hover:bg-surface-alt/60">
                            <td class="px-5 py-3.5 font-mono font-bold text-ink">{{ slot.kode_slot }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ slot.kode_sensor || '-' }}</td>
                            <td class="px-5 py-3.5 text-muted">{{ slot.lokasi_zona }} · {{ slot.lantai }}</td>
                            <td class="px-5 py-3.5"><StatusBadge :status="slot.status_slot" size="xs" /></td>
                            <td class="px-5 py-3.5"><StatusBadge status="Perlu Cek Sensor" size="xs" /></td>
                            <td class="px-5 py-3.5 text-right">
                                <Link href="/denah-slot" class="text-xs font-semibold text-brand hover:underline">
                                    Periksa di Denah
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section v-else class="grid gap-4 md:grid-cols-2">
            <div class="overflow-hidden rounded-xl border border-line bg-surface">
                <img src="/img/reguler.jpg" alt="Area Parkir Reguler" class="h-40 w-full object-cover" />
                <div class="flex items-center justify-between gap-4 p-5">
                    <div>
                        <h3 class="text-base font-bold text-ink">Area Parkir Reguler</h3>
                        <p class="mt-1 text-xs text-muted">Zona A, B, C, dan E (Lantai 1–3)</p>
                    </div>
                    <p class="shrink-0 font-mono text-sm font-bold text-ink">Rp 4.000/jam</p>
                </div>
            </div>
            <div class="overflow-hidden rounded-xl border border-line bg-surface">
                <img src="/img/vip.jpg" alt="Area Parkir VIP" class="h-40 w-full object-cover" />
                <div class="flex items-center justify-between gap-4 p-5">
                    <div>
                        <h3 class="text-base font-bold text-ink">Area Parkir VIP</h3>
                        <p class="mt-1 text-xs text-muted">Zona D dan F (Lantai 2–3)</p>
                    </div>
                    <p class="shrink-0 font-mono text-sm font-bold text-brand">Rp 6.000/jam</p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
