<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { BadgeCheck, CircleOff, Pencil, Plus, Search, ShieldAlert } from 'lucide-vue-next';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    jenisPelanggaran: {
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
const status = ref(props.filters.status || '');

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}

function terapkanFilter() {
    router.get(
        '/kelola-denda',
        {
            search: search.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

function resetFilter() {
    search.value = '';
    status.value = '';
    terapkanFilter();
}

function ubahStatus(jenis) {
    router.patch(
        `/kelola-denda/${jenis.id}/status`,
        { status_aktif: !jenis.status_aktif },
        { preserveScroll: true },
    );
}

function bersihLabel(label) {
    return label.replace(/&laquo;\s*/g, '« ').replace(/\s*&raquo;/g, ' »');
}
</script>

<template>
    <Head title="Kelola Jenis Pelanggaran" />

    <AppLayout
        title="Kelola Jenis Pelanggaran"
        subtitle="Atur kategori pelanggaran dan nominal denda yang digunakan saat menerbitkan tagihan"
    >
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2 text-xs">
                <span class="rounded-md border border-line bg-surface px-3 py-1.5 font-medium text-muted">
                    Total: <strong class="font-mono text-ink">{{ summary.total }}</strong>
                </span>
                <span class="rounded-md border border-[#15803D]/25 bg-[#15803D]/10 px-3 py-1.5 font-medium text-[#15803D] dark:text-[#4ADE80]">
                    Aktif: <strong class="font-mono">{{ summary.aktif }}</strong>
                </span>
                <span class="rounded-md border border-line bg-surface-alt px-3 py-1.5 font-medium text-muted">
                    Nonaktif: <strong class="font-mono text-ink">{{ summary.nonaktif }}</strong>
                </span>
            </div>

            <Link
                href="/kelola-denda/create"
                class="inline-flex items-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover"
            >
                <Plus class="h-4 w-4" />
                Tambah Jenis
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
                        placeholder="Cari nama atau deskripsi..."
                        class="w-full rounded-lg border border-line bg-surface py-2 pr-3 pl-9 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                    />
                </div>
                <select
                    v-model="status"
                    class="rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                    @change="terapkanFilter"
                >
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
                <button
                    type="submit"
                    class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover"
                >
                    Cari
                </button>
                <button
                    v-if="search || status"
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
                            <th class="px-5 py-3">Jenis Pelanggaran</th>
                            <th class="px-5 py-3">Nominal Denda</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Dibuat</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-if="jenisPelanggaran.data.length === 0">
                            <td colspan="5" class="px-5 py-10 text-center text-muted">
                                Belum ada jenis pelanggaran. Tambahkan jenis pertama untuk memulai katalog denda.
                            </td>
                        </tr>
                        <tr
                            v-for="jenis in jenisPelanggaran.data"
                            :key="jenis.id"
                            class="align-top hover:bg-surface-alt/60"
                        >
                            <td class="max-w-xl px-5 py-4">
                                <p class="font-semibold text-ink">{{ jenis.nama }}</p>
                                <p v-if="jenis.deskripsi" class="mt-1 whitespace-pre-line text-xs leading-relaxed text-muted">
                                    {{ jenis.deskripsi }}
                                </p>
                            </td>
                            <td class="px-5 py-4 font-mono font-semibold text-ink">
                                {{ formatRupiah(jenis.nominal_denda) }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    :class="jenis.status_aktif
                                        ? 'border-[#15803D]/25 bg-[#15803D]/10 text-[#15803D] dark:text-[#4ADE80]'
                                        : 'border-line bg-surface-alt text-muted'"
                                    class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold"
                                >
                                    <BadgeCheck v-if="jenis.status_aktif" class="h-3.5 w-3.5" />
                                    <CircleOff v-else class="h-3.5 w-3.5" />
                                    {{ jenis.status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-muted">{{ jenis.dibuat_pada || '-' }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <Link
                                        :href="`/kelola-denda/${jenis.id}/edit`"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-surface-alt"
                                    >
                                        <Pencil class="h-3.5 w-3.5" />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        :title="jenis.status_aktif ? 'Nonaktifkan jenis' : 'Aktifkan jenis'"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line px-2.5 py-1.5 text-xs font-semibold text-muted transition hover:bg-surface-alt hover:text-ink"
                                        @click="ubahStatus(jenis)"
                                    >
                                        <ShieldAlert class="h-3.5 w-3.5" />
                                        {{ jenis.status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="jenisPelanggaran.links.length > 3"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3 text-xs text-muted"
            >
                <span>
                    Menampilkan {{ jenisPelanggaran.from || 0 }}–{{ jenisPelanggaran.to || 0 }}
                    dari {{ jenisPelanggaran.total }} jenis
                </span>
                <div class="flex flex-wrap gap-1">
                    <template v-for="(link, index) in jenisPelanggaran.links" :key="index">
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

        <p class="text-xs leading-relaxed text-muted">
            Jenis yang digunakan oleh denda sebelumnya tidak dihapus permanen. Perubahan nominal hanya berlaku untuk
            denda baru; nominal tagihan yang sudah terbit tetap tersimpan.
        </p>
    </AppLayout>
</template>
