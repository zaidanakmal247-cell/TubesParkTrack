<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import { ref } from 'vue';
import FlashBanner from '@/components/FlashBanner.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

const showPassword = ref(false);

const form = useForm({
    identifier: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Masuk" />

    <AuthLayout
        heading="Masuk ke ParkTrack"
        subheading="Gunakan email atau nomor HP yang sudah terdaftar."
    >
        <div class="space-y-5">
            <FlashBanner />

            <form class="space-y-4" novalidate @submit.prevent="submit">
                <div class="space-y-1.5">
                    <label for="identifier" class="block text-sm font-semibold text-ink">
                        Email atau Nomor HP
                    </label>
                    <input
                        id="identifier"
                        v-model="form.identifier"
                        type="text"
                        autocomplete="username"
                        autofocus
                        placeholder="nama@email.com atau 081234567890"
                        :class="form.errors.identifier ? 'border-[#B91C1C] focus:border-[#B91C1C]' : 'border-line focus:border-brand'"
                        class="w-full rounded-lg border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                    <p v-if="form.errors.identifier" class="text-xs font-medium text-[#B91C1C] dark:text-[#F87171]">
                        {{ form.errors.identifier }}
                    </p>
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
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            :class="form.errors.password ? 'border-[#B91C1C] focus:border-[#B91C1C]' : 'border-line focus:border-brand'"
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

                <label class="flex items-center gap-2 text-xs text-muted">
                    <input
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-line text-brand focus:ring-brand"
                    />
                    <span>Ingat sesi masuk saya</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover disabled:opacity-60"
                >
                    {{ form.processing ? 'Memverifikasi...' : 'Masuk' }}
                </button>
            </form>

            <p class="text-center text-sm text-muted">
                Belum punya akun?
                <Link href="/register" class="font-semibold text-brand hover:text-brand-hover hover:underline">
                    Daftar akun
                </Link>
            </p>
        </div>
    </AuthLayout>
</template>
