<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    AlertTriangle,
    CarFront,
    CheckCircle2,
    Clock3,
    CreditCard,
    MapPin,
    ReceiptText,
    Search,
    Ticket,
    XCircle,
} from 'lucide-vue-next';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    tiketAktif: {
        type: Array,
        required: true,
    },
    tiketTerpilih: {
        type: Object,
        default: null,
    },
    kodeTiketDicari: {
        type: String,
        default: '',
    },
    pesanTiket: {
        type: String,
        default: null,
    },
    pembayaranTerakhir: {
        type: Object,
        default: null,
    },
    simulasiAktif: {
        type: Boolean,
        required: true,
    },
});

const kodeTiket = ref(props.kodeTiketDicari);
const formPembayaran = useForm({
    hasil_simulasi: 'berhasil',
});

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function cariTiket() {
    router.get(
        '/checkout-parkir',
        { kode_tiket: kodeTiket.value.trim() || undefined },
        { preserveScroll: true, replace: true },
    );
}

function pilihTiket(tiket) {
    kodeTiket.value = tiket.kode_tiket;
    cariTiket();
}

function bayar() {
    if (!props.tiketTerpilih?.dapat_dibayar || !props.simulasiAktif) {
        return;
    }

    formPembayaran.post(`/checkout-parkir/${props.tiketTerpilih.id}/bayar`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Check-out & Pembayaran Parkir" />

    <AppLayout
        title="Check-out & Pembayaran Parkir"
        subtitle="Periksa tiket, lihat biaya parkir, lalu selesaikan pembayaran"
    >
        <section class="rounded-xl border border-line bg-surface p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <div class="rounded-lg bg-brand-soft p-2.5 text-brand">
                    <Ticket class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="text-lg font-bold text-ink">Cari tiket parkir</h2>
                    <p class="mt-1 text-sm text-muted">
                        Masukkan kode dari tiket QR Anda untuk melihat rincian check-out.
                    </p>
                </div>
            </div>

            <form class="mt-5 flex flex-col gap-2 sm:flex-row" @submit.prevent="cariTiket">
                <label class="sr-only" for="kode_tiket">Kode tiket parkir</label>
                <input
                    id="kode_tiket"
                    v-model="kodeTiket"
                    type="text"
                    maxlength="50"
                    autocomplete="off"
                    placeholder="Contoh: DEMO-UC10-001"
                    class="min-w-0 flex-1 rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                />
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover"
                >
                    <Search class="h-4 w-4" />
                    Cari Tiket
                </button>
            </form>

            <div
                v-if="pesanTiket"
                role="alert"
                class="mt-4 flex items-start gap-2 rounded-lg border border-[#B91C1C]/30 bg-[#B91C1C]/10 px-3.5 py-3 text-sm text-[#991B1B] dark:text-[#FCA5A5]"
            >
                <AlertTriangle class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ pesanTiket }}</span>
            </div>
        </section>

        <section
            v-if="tiketTerpilih"
            class="overflow-hidden rounded-xl border border-line bg-surface"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 class="font-bold text-ink">Rincian Tiket</h2>
                    <p class="mt-0.5 font-mono text-sm text-muted">{{ tiketTerpilih.kode_tiket }}</p>
                </div>
                <span
                    :class="
                        tiketTerpilih.status_pembayaran === 'lunas'
                            ? 'border-[#15803D]/30 bg-[#15803D]/10 text-[#15803D] dark:text-[#4ADE80]'
                            : 'border-[#B45309]/30 bg-[#B45309]/10 text-[#B45309] dark:text-[#FBBF24]'
                    "
                    class="rounded-full border px-3 py-1 text-xs font-semibold"
                >
                    {{ tiketTerpilih.status_pembayaran === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                </span>
            </div>

            <dl class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-start gap-2.5">
                    <CarFront class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Plat kendaraan</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ tiketTerpilih.plat_kendaraan }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <Clock3 class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Waktu masuk</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ tiketTerpilih.waktu_masuk }}</dd>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <MapPin class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Slot parkir</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">
                            {{ tiketTerpilih.slot?.kode_slot || 'Tidak tercatat' }}
                            <span v-if="tiketTerpilih.slot?.lokasi_zona" class="block text-xs font-normal text-muted">
                                {{ tiketTerpilih.slot.lokasi_zona }}
                            </span>
                        </dd>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <CreditCard class="mt-0.5 h-4 w-4 text-muted" />
                    <div>
                        <dt class="text-xs text-muted">Tarif per jam</dt>
                        <dd class="mt-1 text-sm font-semibold text-ink">{{ formatRupiah(tiketTerpilih.tarif_per_jam) }}</dd>
                    </div>
                </div>
            </dl>

            <div class="mx-5 mb-5 rounded-lg bg-surface-alt p-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-ink">
                            {{ tiketTerpilih.dapat_dibayar ? 'Total biaya parkir' : 'Total dibayar' }}
                        </p>
                        <p class="mt-1 text-xs text-muted">
                            {{ tiketTerpilih.dapat_dibayar ? 'Durasi dibulatkan per jam, minimal 1 jam.' : 'Status tiket check-out.' }}
                        </p>
                    </div>
                    <p class="font-mono text-xl font-bold text-brand">{{ formatRupiah(tiketTerpilih.total_biaya) }}</p>
                </div>
            </div>

            <div
                v-if="pembayaranTerakhir"
                class="mx-5 mb-5 flex flex-wrap items-center gap-2 rounded-lg border border-line px-4 py-3 text-sm"
            >
                <ReceiptText class="h-4 w-4 text-muted" />
                <span class="text-muted">Transaksi terakhir:</span>
                <strong class="font-mono text-ink">{{ pembayaranTerakhir.kode_transaksi }}</strong>
                <span
                    :class="pembayaranTerakhir.status === 'berhasil' ? 'text-[#15803D] dark:text-[#4ADE80]' : 'text-[#B91C1C] dark:text-[#F87171]'"
                    class="font-semibold"
                >
                    {{ pembayaranTerakhir.status }}
                </span>
                <span v-if="pembayaranTerakhir.waktu_dibayar" class="text-muted">
                    · {{ pembayaranTerakhir.waktu_dibayar }}
                </span>
            </div>

            <form
                v-if="tiketTerpilih.dapat_dibayar && simulasiAktif"
                class="flex flex-col gap-3 border-t border-line bg-surface-alt/60 px-5 py-4 sm:flex-row sm:items-end sm:justify-between"
                @submit.prevent="bayar"
            >
                <div class="max-w-md flex-1">
                    <label for="hasil_simulasi" class="block text-xs font-semibold text-ink">
                        Hasil simulasi pembayaran lokal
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
                    <p v-if="formPembayaran.errors.tiket" class="mt-1 text-xs text-[#B91C1C]">
                        {{ formPembayaran.errors.tiket }}
                    </p>
                    <p class="mt-1.5 text-xs text-muted">Mode demo, bukan transaksi uang sungguhan.</p>
                </div>
                <button
                    type="submit"
                    :disabled="formPembayaran.processing"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <CreditCard class="h-4 w-4" />
                    {{ formPembayaran.processing ? 'Memproses...' : 'Proses Pembayaran' }}
                </button>
            </form>

            <div
                v-else-if="tiketTerpilih.dapat_dibayar"
                class="border-t border-line px-5 py-4 text-sm text-muted"
            >
                Simulasi pembayaran hanya aktif pada lingkungan lokal.
            </div>

            <div
                v-else-if="tiketTerpilih.status_pembayaran === 'lunas'"
                class="flex items-center gap-2 border-t border-line px-5 py-4 text-sm font-medium text-[#15803D] dark:text-[#4ADE80]"
            >
                <CheckCircle2 class="h-4 w-4" />
                Pembayaran lunas. Tiket sudah check-out.
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-line bg-surface">
            <div class="border-b border-line px-5 py-4">
                <h2 class="font-bold text-ink">Tiket aktif Anda</h2>
                <p class="mt-1 text-xs text-muted">Pilih tiket untuk memeriksa biaya dan melanjutkan check-out.</p>
            </div>

            <div v-if="tiketAktif.length" class="divide-y divide-line">
                <button
                    v-for="tiket in tiketAktif"
                    :key="tiket.id"
                    type="button"
                    class="flex w-full flex-wrap items-center justify-between gap-3 px-5 py-4 text-left transition hover:bg-surface-alt"
                    @click="pilihTiket(tiket)"
                >
                    <div class="flex items-center gap-3">
                        <Ticket class="h-4 w-4 text-brand" />
                        <div>
                            <p class="font-mono text-sm font-bold text-ink">{{ tiket.kode_tiket }}</p>
                            <p class="mt-0.5 text-xs text-muted">
                                {{ tiket.plat_kendaraan }} · Masuk {{ tiket.waktu_masuk }}
                            </p>
                        </div>
                    </div>
                    <span class="font-mono text-sm font-semibold text-ink">{{ formatRupiah(tiket.total_biaya) }}</span>
                </button>
            </div>

            <div v-else class="flex flex-col items-center px-5 py-10 text-center">
                <div class="rounded-full bg-surface-alt p-3 text-muted">
                    <XCircle class="h-5 w-5" />
                </div>
                <p class="mt-3 text-sm font-semibold text-ink">Belum ada tiket parkir aktif</p>
                <p class="mt-1 max-w-md text-xs leading-relaxed text-muted">
                    Tiket aktif akan muncul setelah proses check-in. Untuk pengujian lokal, gunakan tiket demo
                    <span class="font-mono font-semibold">DEMO-UC10-001</span> setelah menjalankan seeder.
                </p>
            </div>
        </section>

        <Link href="/dashboard" class="inline-flex text-sm font-semibold text-brand hover:underline">
            Kembali ke dashboard
        </Link>
    </AppLayout>
</template>
