<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    BadgeCheck,
    CalendarClock,
    CheckCircle2,
    Clock3,
    CreditCard,
    ReceiptText,
    Ticket,
    XCircle,
} from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    denda: {
        type: Object,
        required: true,
    },
    pembayaran: {
        type: Array,
        required: true,
    },
    buktiLunas: {
        type: Object,
        default: null,
    },
    simulasiAktif: {
        type: Boolean,
        required: true,
    },
});

const formPembayaran = useForm({
    hasil_simulasi: 'berhasil',
});

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function bayar() {
    if (props.denda.status_pembayaran !== 'belum_lunas' || !props.simulasiAktif) {
        return;
    }

    formPembayaran.post(`/pembayaran-denda/${props.denda.id}/bayar`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Pembayaran Denda" />

    <AppLayout
        title="Pembayaran Denda"
        subtitle="Periksa tagihan dan selesaikan denda pelanggaran parkir"
    >
        <section class="overflow-hidden rounded-xl border border-line bg-surface">
            <div class="border-b border-line px-5 py-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand">UC-12 · Pembayaran Denda</p>
                <h2 class="mt-1 text-lg font-bold text-ink">{{ denda.nama_pelanggaran }}</h2>
                <p v-if="denda.keterangan" class="mt-1 text-sm text-muted">{{ denda.keterangan }}</p>
            </div>

            <dl class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex items-start gap-2.5">
                    <CreditCard class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Nominal tagihan</dt>
                        <dd class="mt-1 font-mono text-lg font-bold text-ink">{{ formatRupiah(denda.nominal) }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <CalendarClock class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Dikeluarkan</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ denda.waktu_dikeluarkan || '-' }}</dd>
                    </div>
                </div>
                <div v-if="denda.kode_tiket" class="flex items-start gap-2.5">
                    <Ticket class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Tiket parkir</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ denda.kode_tiket }}</dd>
                    </div>
                </div>
                <div v-if="denda.jatuh_tempo" class="flex items-start gap-2.5">
                    <Clock3 class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Jatuh tempo</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ denda.jatuh_tempo }}</dd>
                    </div>
                </div>
            </dl>

            <div
                v-if="denda.status_pembayaran === 'lunas'"
                class="border-t border-line bg-[#15803D]/5 p-5 dark:bg-[#22C55E]/5"
            >
                <div class="flex items-start gap-3">
                    <BadgeCheck class="mt-0.5 h-5 w-5 shrink-0 text-[#15803D] dark:text-[#4ADE80]" />
                    <div>
                        <h3 class="font-semibold text-[#166534] dark:text-[#86EFAC]">Denda sudah lunas</h3>
                        <p class="mt-1 text-sm text-muted">
                            Status tagihan telah diperbarui. Denda ini tidak lagi termasuk tagihan aktif.
                        </p>
                    </div>
                </div>

                <div
                    v-if="buktiLunas"
                    class="mt-4 rounded-lg border border-[#15803D]/20 bg-surface px-4 py-3"
                >
                    <div class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <ReceiptText class="h-4 w-4 text-[#15803D] dark:text-[#4ADE80]" />
                        Bukti pelunasan
                    </div>
                    <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-xs text-muted">Kode transaksi</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-ink">{{ buktiLunas.kode_transaksi }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Jumlah</dt>
                            <dd class="mt-0.5 font-mono font-semibold text-ink">{{ formatRupiah(buktiLunas.jumlah) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Waktu pembayaran</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ buktiLunas.waktu_dibayar || '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <form
                v-else-if="simulasiAktif"
                class="border-t border-line bg-surface-alt/60 p-5"
                @submit.prevent="bayar"
            >
                <div class="flex items-start gap-2.5">
                    <AlertCircle class="mt-0.5 h-4 w-4 shrink-0 text-[#B45309] dark:text-[#FBBF24]" />
                    <div>
                        <h3 class="text-sm font-semibold text-ink">Tagihan belum lunas</h3>
                        <p class="mt-1 text-xs text-muted">
                            Pembayaran di sini adalah simulasi lokal dan tidak memproses uang sungguhan.
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="max-w-sm flex-1">
                        <label for="hasil_simulasi" class="block text-xs font-semibold text-ink">
                            Hasil simulasi
                        </label>
                        <select
                            id="hasil_simulasi"
                            v-model="formPembayaran.hasil_simulasi"
                            class="mt-1.5 w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                        >
                            <option value="berhasil">Berhasil</option>
                            <option value="gagal">Gagal</option>
                        </select>
                        <p v-if="formPembayaran.errors.hasil_simulasi" class="mt-1 text-xs text-[#B91C1C]">
                            {{ formPembayaran.errors.hasil_simulasi }}
                        </p>
                        <p v-if="formPembayaran.errors.denda" class="mt-1 text-xs text-[#B91C1C]">
                            {{ formPembayaran.errors.denda }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        :disabled="formPembayaran.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <CreditCard class="h-4 w-4" />
                        {{ formPembayaran.processing ? 'Memproses...' : 'Bayar Denda' }}
                    </button>
                </div>
            </form>

            <div v-else class="border-t border-line p-5 text-sm text-muted">
                Simulasi pembayaran hanya aktif di lingkungan lokal.
            </div>
        </section>

        <section v-if="pembayaran.length" class="overflow-hidden rounded-xl border border-line bg-surface">
            <div class="border-b border-line px-5 py-4">
                <h2 class="font-bold text-ink">Riwayat transaksi</h2>
            </div>
            <ul class="divide-y divide-line">
                <li
                    v-for="transaksi in pembayaran"
                    :key="transaksi.kode_transaksi"
                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5"
                >
                    <div class="flex items-center gap-2.5">
                        <CheckCircle2
                            v-if="transaksi.status === 'berhasil'"
                            class="h-4 w-4 text-[#15803D] dark:text-[#4ADE80]"
                        />
                        <XCircle v-else class="h-4 w-4 text-[#B91C1C] dark:text-[#F87171]" />
                        <div>
                            <p class="font-mono text-sm font-semibold text-ink">{{ transaksi.kode_transaksi }}</p>
                            <p class="mt-0.5 text-xs text-muted">
                                {{ transaksi.metode_pembayaran || 'Metode tidak tercatat' }} ·
                                {{ transaksi.dibuat_pada || '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-mono text-sm font-semibold text-ink">{{ formatRupiah(transaksi.jumlah) }}</p>
                        <p
                            :class="transaksi.status === 'berhasil' ? 'text-[#15803D] dark:text-[#4ADE80]' : 'text-[#B91C1C] dark:text-[#F87171]'"
                            class="text-xs font-semibold capitalize"
                        >
                            {{ transaksi.status }}
                        </p>
                    </div>
                </li>
            </ul>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-muted">
                {{ denda.status_pembayaran === 'lunas' ? 'Simpan kode transaksi sebagai bukti pelunasan.' : 'Jika simulasi gagal, status denda tetap belum lunas dan Anda dapat mencoba lagi.' }}
            </p>
            <Link href="/denda-pelanggaran" class="text-sm font-semibold text-brand hover:underline">
                Kembali ke riwayat denda
            </Link>
        </div>
    </AppLayout>
</template>
