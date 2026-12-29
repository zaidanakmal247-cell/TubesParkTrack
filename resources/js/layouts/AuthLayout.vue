<script setup>
import { Link } from '@inertiajs/vue3';
import { Radio, ShieldCheck } from 'lucide-vue-next';
import BrandLogo from '@/components/BrandLogo.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

defineProps({
    heading: {
        type: String,
        required: true,
    },
    subheading: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="grid min-h-screen grid-cols-1 bg-canvas lg:grid-cols-12">
        <div class="relative hidden overflow-hidden bg-[#14171A] lg:col-span-5 lg:flex lg:flex-col lg:justify-between lg:p-10">
            <img
                src="/img/logo/summarecon_mall.jpg"
                alt="Area Parkir Summarecon Mall Bandung"
                class="absolute inset-0 h-full w-full object-cover opacity-35"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#111417] via-[#111417]/75 to-[#111417]/55" />

            <div class="relative z-10">
                <Link href="/" class="inline-flex">
                    <BrandLogo light />
                </Link>
            </div>

            <div class="relative z-10 space-y-5">
                <div class="space-y-2.5">
                    <h2 class="text-3xl font-bold leading-tight text-white">
                        ParkTrack Summarecon Mall Bandung
                    </h2>
                    <p class="max-w-md text-sm leading-relaxed text-slate-300">
                        Sistem informasi ketersediaan lahan parkir Lantai 1 sampai Lantai 3 untuk zona Reguler dan VIP.
                    </p>
                </div>

                <div class="grid gap-3 pt-1">
                    <div class="flex items-start gap-3 rounded-lg border border-white/15 bg-black/25 p-3.5">
                        <Radio class="mt-0.5 h-4 w-4 shrink-0 text-[#5EC2D8]" />
                        <div>
                            <p class="text-sm font-semibold text-white">Terhubung sensor slot</p>
                            <p class="text-xs text-slate-300">Status tiap petak parkir tercatat otomatis oleh sistem.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-lg border border-white/15 bg-black/25 p-3.5">
                        <ShieldCheck class="mt-0.5 h-4 w-4 shrink-0 text-[#4ADE80]" />
                        <div>
                            <p class="text-sm font-semibold text-white">Akses sesuai peran</p>
                            <p class="text-xs text-slate-300">Menu Pengendara dan Petugas dipisahkan dengan aman.</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-slate-400">
                Gedebage, Kota Bandung
            </p>
        </div>

        <div class="relative flex flex-col justify-center px-5 py-8 sm:px-8 lg:col-span-7 lg:px-14">
            <div class="absolute top-5 right-5">
                <ThemeToggle />
            </div>

            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <Link href="/" class="inline-flex">
                        <BrandLogo />
                    </Link>
                </div>

                <div class="mb-6 space-y-1">
                    <h1 class="text-2xl font-bold tracking-tight text-ink">{{ heading }}</h1>
                    <p class="text-sm text-muted">{{ subheading }}</p>
                </div>

                <div class="rounded-xl border border-line bg-surface p-6 sm:p-7">
                    <slot />
                </div>

                <p class="mt-6 text-center text-xs text-muted">
                    <Link href="/" class="font-medium text-brand hover:text-brand-hover hover:underline">
                        Kembali ke beranda
                    </Link>
                </p>
            </div>
        </div>
    </div>
</template>
