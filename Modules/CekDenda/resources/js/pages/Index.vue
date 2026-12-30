<script setup>
import { Head, Link } from '@inertiajs/vue3';
import {
    AlertCircle,
    BadgeCheck,
    CalendarClock,
    CreditCard,
    Ticket,
} from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps({
    dendas: {
        type: Object,
        required: true,
    },
    ringkasan: {
        type: Object,
        required: true,
    },
});

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function bersihLabel(label) {
    return label.replace(/&laquo;\s*/g, '« ').replace(/\s*&raquo;/g, ' »');
}
</script>

<template>
    <Head title="Denda Pelanggaran" />

    <AppLayout
        title="Denda Pelanggaran"
        subtitle="Riwayat pelanggaran parkir dan status pelunasan pada akun Anda"
    >
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <article class="rounded-xl border border-line border-l-4 border-l-brand bg-surface p-5">
                <p class="text-xs font-medium text-muted">Total riwayat denda</p>
                <p class="mt-3 font-mono text-3xl font-bold text-ink">{{ ringkasan.total }}</p>
            </article>
            <article class="rounded-xl border border-line border-l-4 border-l-[#B45309] bg-surface p-5">
                <p class="text-xs font-medium text-muted">Belum lunas</p>
                <p class="mt-3 font-mono text-3xl font-bold text-[#B45309] dark:text-[#FBBF24]">
                    {{ ringkasan.belum_lunas }}
                </p>
            </article>
            <article class="rounded-xl border border-line border-l-4 border-l-[#15803D] bg-surface p-5">
                <p class="text-xs font-medium text-muted">Lunas</p>
                <p class="mt-3 font-mono text-3xl font-bold text-[#15803D] dark:text-[#4ADE80]">
                    {{ ringkasan.lunas }}
                </p>
            </article>
            <article class="rounded-xl border border-line border-l-4 border-l-[#B91C1C] bg-surface p-5">
                <p class="text-xs font-medium text-muted">Total tagihan aktif</p>
                <p class="mt-3 font-mono text-2xl font-bold text-[#B91C1C] dark:text-[#F87171]">
                    {{ formatRupiah(ringkasan.nominal_belum_lunas) }}
                </p>
            </article>
        </section>

        <section class="overflow-hidden rounded-xl border border-line bg-surface">
            <div class="border-b border-line px-5 py-4">
                <h2 class="font-bold text-ink">Riwayat pelanggaran</h2>
                <p class="mt-1 text-xs text-muted">
                    Daftar ini hanya menampilkan denda yang tercatat pada akun Anda.
                </p>
            </div>

            <div v-if="dendas.data.length" class="divide-y divide-line">
                <article v-for="denda in dendas.data" :key="denda.id" class="p-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-ink">{{ denda.nama_pelanggaran }}</h3>
                                <span
                                    :class="
                                        denda.status_pembayaran === 'lunas'
                                            ? 'border-[#15803D]/30 bg-[#15803D]/10 text-[#15803D] dark:text-[#4ADE80]'
                                            : 'border-[#B45309]/30 bg-[#B45309]/10 text-[#B45309] dark:text-[#FBBF24]'
                                    "
                                    class="rounded-full border px-2.5 py-1 text-xs font-semibold"
                                >
                                    {{ denda.status_pembayaran === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                                </span>
                            </div>

                            <p v-if="denda.keterangan" class="mt-1.5 text-sm text-muted">
                                {{ denda.keterangan }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <CalendarClock class="h-3.5 w-3.5" />
                                    Dicatat {{ denda.waktu_dikeluarkan || '-' }}
                                </span>
                                <span v-if="denda.kode_tiket" class="inline-flex items-center gap-1.5">
                                    <Ticket class="h-3.5 w-3.5" />
                                    Tiket {{ denda.kode_tiket }}
                                </span>
                                <span v-if="denda.jatuh_tempo" class="inline-flex items-center gap-1.5">
                                    Jatuh tempo {{ denda.jatuh_tempo }}
                                </span>
                                <span v-if="denda.waktu_dibayar" class="inline-flex items-center gap-1.5">
                                    Dilunasi {{ denda.waktu_dibayar }}
                                </span>
                            </div>
                        </div>

                        <div class="shrink-0 sm:text-right">
                            <p class="text-xs text-muted">Nominal denda</p>
                            <p class="mt-1 font-mono text-lg font-bold text-ink">{{ formatRupiah(denda.nominal) }}</p>
                            <Link
                                v-if="denda.status_pembayaran !== 'lunas'"
                                :href="`/pembayaran-denda/${denda.id}`"
                                class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-brand/30 bg-brand-soft px-3 py-2 text-xs font-semibold text-brand transition hover:border-brand/50"
                            >
                                <CreditCard class="h-3.5 w-3.5" />
                                Bayar denda
                            </Link>
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="flex flex-col items-center px-5 py-12 text-center">
                <div class="rounded-full bg-[#15803D]/10 p-3 text-[#15803D] dark:text-[#4ADE80]">
                    <BadgeCheck class="h-6 w-6" />
                </div>
                <h3 class="mt-3 text-sm font-semibold text-ink">Tidak ada denda pelanggaran</h3>
                <p class="mt-1 max-w-md text-xs leading-relaxed text-muted">
                    Riwayat dan tagihan denda akan muncul di halaman ini jika tercatat pada akun Anda.
                </p>
            </div>

            <div
                v-if="dendas.links.length > 3"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3 text-xs text-muted"
            >
                <span>Menampilkan {{ dendas.from || 0 }}–{{ dendas.to || 0 }} dari {{ dendas.total }} denda</span>
                <div class="flex flex-wrap gap-1">
                    <template v-for="(link, index) in dendas.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            :class="
                                link.active
                                    ? 'border-brand bg-brand text-white'
                                    : 'border-line bg-surface text-muted hover:bg-surface-alt hover:text-ink'
                            "
                            class="rounded-md border px-2.5 py-1.5 font-medium transition"
                        >
                            {{ bersihLabel(link.label) }}
                        </Link>
                        <span
                            v-else
                            class="cursor-not-allowed rounded-md border border-line bg-surface-alt px-2.5 py-1.5 opacity-50"
                        >
                            {{ bersihLabel(link.label) }}
                        </span>
                    </template>
                </div>
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="inline-flex items-center gap-2 text-xs text-muted">
                <AlertCircle class="h-4 w-4" />
                Pembayaran denda memakai simulasi lokal dan tidak memproses uang sungguhan.
            </p>
            <Link href="/dashboard" class="text-sm font-semibold text-brand hover:underline">
                Kembali ke dashboard
            </Link>
        </div>
    </AppLayout>
</template>
