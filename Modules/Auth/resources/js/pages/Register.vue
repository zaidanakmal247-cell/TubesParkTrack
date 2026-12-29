<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import { ref } from 'vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

const showPassword = ref(false);
const showConfirmation = ref(false);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    plat_kendaraan: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Daftar Akun" />

    <AuthLayout
        heading="Buat Akun Pengendara"
        subheading="Daftarkan akun untuk melihat ketersediaan slot parkir."
    >
        <form class="space-y-4" novalidate @submit.prevent="submit">
            <div class="space-y-1.5">
                <label for="name" class="block text-sm font-semibold text-ink">
                    Nama Lengkap
                </label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    autofocus
                    placeholder="Nama lengkap"
                    :class="form.errors.name ? 'border-[#B91C1C]' : 'border-line focus:border-brand'"
                    class="w-full rounded-lg border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.name" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.name }}
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-sm font-semibold text-ink">
                    Alamat Email
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    placeholder="nama@email.com"
                    :class="form.errors.email ? 'border-[#B91C1C]' : 'border-line focus:border-brand'"
                    class="w-full rounded-lg border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
                />
                <p v-if="form.errors.email" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.email }}
                </p>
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
                        placeholder="081234567890"
                        :class="form.errors.phone ? 'border-[#B91C1C]' : 'border-line focus:border-brand'"
                        class="w-full rounded-lg border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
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
                        :class="form.errors.plat_kendaraan ? 'border-[#B91C1C]' : 'border-line focus:border-brand'"
                        class="w-full rounded-lg border bg-surface px-3.5 py-2.5 font-mono text-sm uppercase text-ink placeholder:font-sans placeholder:normal-case placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                    <p v-if="form.errors.plat_kendaraan" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                        {{ form.errors.plat_kendaraan }}
                    </p>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-sm font-semibold text-ink">
                    Kata Sandi
                </label>
                <div class="relative">
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Minimal 8 karakter"
                        :class="form.errors.password ? 'border-[#B91C1C]' : 'border-line focus:border-brand'"
                        class="w-full rounded-lg border bg-surface px-3.5 py-2.5 pr-11 text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                    <button
                        type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-muted hover:text-ink"
                        :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                        @click="showPassword = !showPassword"
                    >
                        <EyeOff v-if="showPassword" class="h-4 w-4" />
                        <Eye v-else class="h-4 w-4" />
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                    {{ form.errors.password }}
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-sm font-semibold text-ink">
                    Konfirmasi Kata Sandi
                </label>
                <div class="relative">
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showConfirmation ? 'text' : 'password'"
                        placeholder="Ulangi kata sandi"
                        class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 pr-11 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                    <button
                        type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-muted hover:text-ink"
                        :aria-label="showConfirmation ? 'Sembunyikan konfirmasi sandi' : 'Lihat konfirmasi sandi'"
                        @click="showConfirmation = !showConfirmation"
                    >
                        <EyeOff v-if="showConfirmation" class="h-4 w-4" />
                        <Eye v-else class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:opacity-60"
            >
                {{ form.processing ? 'Mendaftarkan...' : 'Daftar Akun' }}
            </button>

            <p class="pt-1 text-center text-sm text-muted">
                Sudah punya akun?
                <Link href="/login" class="font-semibold text-brand hover:text-brand-hover hover:underline">
                    Masuk di sini
                </Link>
            </p>
        </form>
    </AuthLayout>
</template>
