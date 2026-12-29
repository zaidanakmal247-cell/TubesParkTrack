<script setup>
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Camera, Trash2 } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user || {});

const fileInput = ref(null);
const previewUrl = ref('');
const deletingPhoto = ref(false);

const form = useForm({
    name: user.value.name || '',
    phone: user.value.phone || '',
    plat_kendaraan: user.value.plat_kendaraan || '',
    foto_profil: null,
});

const fotoTampil = computed(() => previewUrl.value || user.value.foto_profil_url || '');

const initials = computed(() => {
    const name = user.value.name || 'PT';
    return name
        .split(' ')
        .slice(0, 2)
        .map((part) => part[0] || '')
        .join('')
        .toUpperCase();
});

function pilihFoto(event) {
    const file = event.target.files?.[0];
    if (!file) {
        return;
    }

    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
    }

    form.foto_profil = file;
    previewUrl.value = URL.createObjectURL(file);
}

function submit() {
    form.post('/profil', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            if (previewUrl.value) {
                URL.revokeObjectURL(previewUrl.value);
                previewUrl.value = '';
            }
            form.foto_profil = null;
            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
}

function hapusFoto() {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
        previewUrl.value = '';
        form.foto_profil = null;
        if (fileInput.value) {
            fileInput.value.value = '';
        }
        return;
    }

    if (!user.value.foto_profil_url) {
        return;
    }

    deletingPhoto.value = true;
    router.delete('/profil/foto', {
        preserveScroll: true,
        onFinish: () => {
            deletingPhoto.value = false;
        },
    });
}

onBeforeUnmount(() => {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
    }
});
</script>

<template>
    <Head title="Profil Saya" />

    <AppLayout
        title="Profil Saya"
        subtitle="Atur foto profil, kontak, dan informasi kendaraan Anda"
    >
        <form
            class="grid gap-5 lg:grid-cols-12"
            novalidate
            @submit.prevent="submit"
        >
            <section class="flex flex-col items-center rounded-xl border border-line bg-surface p-6 text-center lg:col-span-4">
                <div class="relative">
                    <img
                        v-if="fotoTampil"
                        :src="fotoTampil"
                        :alt="user.name"
                        class="h-28 w-28 rounded-2xl border border-line object-cover"
                    />
                    <div
                        v-else
                        :class="user.is_petugas ? 'bg-brand' : 'bg-[#181A1B] dark:bg-[#374151]'"
                        class="flex h-28 w-28 items-center justify-center rounded-2xl text-2xl font-bold text-white"
                    >
                        {{ initials }}
                    </div>
                </div>

                <h2 class="mt-4 text-base font-bold text-ink">{{ user.name }}</h2>
                <p class="text-xs text-muted">{{ user.role_label }} · {{ user.email }}</p>

                <input
                    ref="fileInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                    @change="pilihFoto"
                />

                <div class="mt-5 flex w-full flex-col gap-2">
                    <button
                        type="button"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-line bg-surface-alt px-4 py-2 text-sm font-semibold text-ink transition hover:border-brand hover:text-brand"
                        @click="fileInput?.click()"
                    >
                        <Camera class="h-4 w-4" />
                        <span>Pilih Foto Profil</span>
                    </button>

                    <button
                        v-if="fotoTampil"
                        type="button"
                        :disabled="deletingPhoto"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-[#B91C1C]/30 px-4 py-2 text-sm font-semibold text-[#B91C1C] transition hover:bg-[#B91C1C]/10 disabled:opacity-60 dark:text-[#F87171]"
                        @click="hapusFoto"
                    >
                        <Trash2 class="h-4 w-4" />
                        <span>{{ deletingPhoto ? 'Menghapus...' : 'Hapus Foto' }}</span>
                    </button>
                </div>

                <p class="mt-3 text-xs text-muted">JPG, PNG, atau WEBP maksimal 2 MB.</p>
                <p v-if="form.errors.foto_profil" class="mt-2 text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.foto_profil }}
                </p>
            </section>

            <section class="space-y-5 rounded-xl border border-line bg-surface p-6 lg:col-span-8">
                <div class="border-b border-line pb-3">
                    <h3 class="text-base font-bold text-ink">Data Akun</h3>
                    <p class="text-xs text-muted">Perubahan akan langsung tersimpan pada akun Anda.</p>
                </div>

                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-semibold text-ink">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                        />
                        <p v-if="form.errors.name" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-ink">
                            Email
                        </label>
                        <input
                            id="email"
                            :value="user.email"
                            type="email"
                            disabled
                            class="w-full rounded-lg border border-line bg-surface-alt px-3.5 py-2.5 text-sm text-muted"
                        />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="phone" class="block text-sm font-semibold text-ink">
                                Nomor HP
                            </label>
                            <input
                                id="phone"
                                v-model="form.phone"
                                type="tel"
                                class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                            />
                            <p v-if="form.errors.phone" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                                {{ form.errors.phone }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="plat_kendaraan" class="block text-sm font-semibold text-ink">
                                Plat Kendaraan <span class="font-normal text-muted">(Opsional)</span>
                            </label>
                            <input
                                id="plat_kendaraan"
                                v-model="form.plat_kendaraan"
                                type="text"
                                placeholder="D 1234 ABC"
                                class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm uppercase text-ink placeholder:font-sans placeholder:normal-case placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                            />
                            <p v-if="form.errors.plat_kendaraan" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                                {{ form.errors.plat_kendaraan }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end border-t border-line pt-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:opacity-60"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Profil' }}
                    </button>
                </div>
            </section>
        </form>
    </AppLayout>
</template>
