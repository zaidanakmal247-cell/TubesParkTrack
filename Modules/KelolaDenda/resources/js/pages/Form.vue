<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    jenisPelanggaran: {
        type: Object,
        default: null,
    },
});

const editing = Boolean(props.jenisPelanggaran);
const form = useForm({
    nama: props.jenisPelanggaran?.nama || '',
    deskripsi: props.jenisPelanggaran?.deskripsi || '',
    nominal_denda: props.jenisPelanggaran?.nominal_denda || 1000,
    status_aktif: props.jenisPelanggaran?.status_aktif ?? true,
});

function submit() {
    if (editing) {
        form.put(`/kelola-denda/${props.jenisPelanggaran.id}`);
        return;
    }

    form.post('/kelola-denda');
}

function formatRupiah(nominal) {
    return `Rp ${Number(nominal || 0).toLocaleString('id-ID')}`;
}
</script>

<template>
    <Head :title="editing ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran'" />

    <AppLayout
        :title="editing ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran'"
        subtitle="Atur nama kategori dan nominal denda untuk pelanggaran parkir"
    >
        <div class="mx-auto max-w-3xl space-y-4">
            <Link
                href="/kelola-denda"
                class="inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-ink"
            >
                <ArrowLeft class="h-4 w-4" />
                Kembali ke katalog
            </Link>

            <form
                class="space-y-5 rounded-xl border border-line bg-surface p-5 sm:p-6"
                @submit.prevent="submit"
            >
                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-semibold text-ink">
                        Nama jenis pelanggaran
                    </label>
                    <input
                        id="nama"
                        v-model="form.nama"
                        type="text"
                        maxlength="100"
                        required
                        autofocus
                        placeholder="Contoh: Parkir melebihi batas waktu"
                        class="w-full rounded-lg border border-line bg-surface px-3 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                    />
                    <p v-if="form.errors.nama" class="mt-1 text-xs font-medium text-red-600">
                        {{ form.errors.nama }}
                    </p>
                </div>

                <div>
                    <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-ink">
                        Deskripsi <span class="font-normal text-muted">(opsional)</span>
                    </label>
                    <textarea
                        id="deskripsi"
                        v-model="form.deskripsi"
                        rows="4"
                        maxlength="5000"
                        placeholder="Jelaskan kondisi pelanggaran ini..."
                        class="w-full resize-y rounded-lg border border-line bg-surface px-3 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none"
                    />
                    <p v-if="form.errors.deskripsi" class="mt-1 text-xs font-medium text-red-600">
                        {{ form.errors.deskripsi }}
                    </p>
                </div>

                <div>
                    <label for="nominal_denda" class="mb-1.5 block text-sm font-semibold text-ink">
                        Nominal denda (Rupiah)
                    </label>
                    <div class="relative">
                        <span class="absolute top-1/2 left-3 -translate-y-1/2 text-sm font-semibold text-muted">
                            Rp
                        </span>
                        <input
                            id="nominal_denda"
                            v-model.number="form.nominal_denda"
                            type="number"
                            min="1"
                            step="1"
                            required
                            class="w-full rounded-lg border border-line bg-surface py-2.5 pr-3 pl-10 text-sm text-ink focus:border-brand focus:outline-none"
                        />
                    </div>
                    <p class="mt-1 text-xs text-muted">
                        Pratinjau nominal: <strong class="text-ink">{{ formatRupiah(form.nominal_denda) }}</strong>
                    </p>
                    <p v-if="form.errors.nominal_denda" class="mt-1 text-xs font-medium text-red-600">
                        {{ form.errors.nominal_denda }}
                    </p>
                </div>

                <label class="flex items-start gap-3 rounded-lg border border-line bg-surface-alt/60 p-3">
                    <input
                        v-model="form.status_aktif"
                        type="checkbox"
                        class="mt-0.5 h-4 w-4 rounded border-line text-brand focus:ring-brand"
                    />
                    <span>
                        <span class="block text-sm font-semibold text-ink">Jenis pelanggaran aktif</span>
                        <span class="mt-0.5 block text-xs text-muted">
                            Kategori nonaktif tetap tersimpan dan tidak mengubah denda yang sudah diterbitkan.
                        </span>
                    </span>
                </label>

                <div class="flex flex-wrap justify-end gap-2 border-t border-line pt-4">
                    <Link
                        href="/kelola-denda"
                        class="rounded-lg border border-line px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-surface-alt"
                    >
                        Batal
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Menyimpan...' : editing ? 'Simpan Perubahan' : 'Simpan Jenis' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
