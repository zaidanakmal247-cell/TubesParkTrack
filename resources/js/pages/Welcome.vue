<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Clock, MapPin, Radio, ShieldCheck } from 'lucide-vue-next';
import { computed } from 'vue';
import BrandLogo from '@/components/BrandLogo.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

const props = defineProps({
    summary: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || null);

const terisiPersen = computed(() => {
    if (!props.summary.total) {
        return 0;
    }
    return Math.round((props.summary.terisi / props.summary.total) * 100);
});
</script>

<template>
    <Head title="ParkTrack — Informasi Parkir" />

    <div class="min-h-screen bg-canvas text-ink">
        <header class="border-b border-line bg-surface">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
                <Link href="/" class="inline-flex">
                    <BrandLogo />
                </Link>

                <nav class="flex items-center gap-2.5">
                    <ThemeToggle />
                    <Link
                        v-if="user"
                        href="/dashboard"
                        class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover"
                    >
                        Buka Dashboard
                    </Link>
                    <template v-else>
                        <Link
                            href="/login"
                            class="rounded-lg border border-line bg-surface px-4 py-2 text-sm font-semibold text-ink transition hover:bg-surface-alt"
                        >
                            Masuk
                        </Link>
                        <Link
                            href="/register"
                            class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover"
                        >
                            Daftar Akun
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl space-y-10 px-4 py-10 sm:px-6 sm:py-12">
            <section class="grid items-center gap-8 lg:grid-cols-12">
                <div class="space-y-5 lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-md border border-brand-line bg-brand-soft px-3 py-1 text-xs font-semibold text-brand">
                        <MapPin class="h-3.5 w-3.5" />
                        <span>Summarecon Mall Bandung, Gedebage</span>
                    </div>

                    <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-5xl">
                        Cek slot parkir kosong sebelum masuk area gedung.
                    </h1>

                    <p class="max-w-xl text-base leading-relaxed text-muted">
                        Informasi ketersediaan 30 slot parkir di Lantai 1 sampai Lantai 3 untuk zona Reguler dan VIP, terhubung ke sensor pada tiap petak.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <Link
                            :href="user ? '/denah-slot' : '/register'"
                            class="rounded-lg bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-hover"
                        >
                            {{ user ? 'Lihat Denah Slot' : 'Daftar Pengendara' }}
                        </Link>
                        <Link
                            :href="user ? '/dashboard' : '/login'"
                            class="rounded-lg border border-line bg-surface px-5 py-3 text-sm font-semibold text-ink transition hover:bg-surface-alt"
                        >
                            {{ user ? 'Masuk Dashboard' : 'Masuk Akun' }}
                        </Link>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-xl border border-line bg-surface">
                        <div class="relative h-44 overflow-hidden">
                            <img
                                src="/img/logo/summarecon_mall.jpg"
                                alt="Summarecon Mall Bandung"
                                class="h-full w-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#111417]/90 via-[#111417]/35 to-transparent" />
                            <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                <p class="text-xs font-medium text-slate-200">Ketersediaan saat ini</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="font-mono text-4xl font-bold">{{ summary.tersedia }}</span>
                                    <span class="text-sm text-slate-200">kosong dari {{ summary.total }} slot</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 p-5">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-lg border border-line border-l-4 border-l-[#15803D] bg-surface-alt p-3.5">
                                    <p class="text-xs font-medium text-muted">Reguler kosong</p>
                                    <p class="mt-1 font-mono text-2xl font-bold text-[#15803D] dark:text-[#4ADE80]">{{ summary.reguler_tersedia }}</p>
                                </div>
                                <div class="rounded-lg border border-line border-l-4 border-l-brand bg-surface-alt p-3.5">
                                    <p class="text-xs font-medium text-muted">VIP kosong</p>
                                    <p class="mt-1 font-mono text-2xl font-bold text-brand">{{ summary.vip_tersedia }}</p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-xs font-medium text-muted">
                                    <span>Keterisian gedung</span>
                                    <span class="font-mono text-ink">{{ terisiPersen }}%</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-surface-alt">
                                    <div
                                        class="h-full rounded-full bg-brand transition-all duration-300"
                                        :style="{ width: `${terisiPersen}%` }"
                                    />
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-line pt-3 text-xs text-muted">
                                <span>Terisi: <strong class="font-mono text-[#B91C1C] dark:text-[#F87171]">{{ summary.terisi }}</strong></span>
                                <span>Direservasi: <strong class="font-mono text-[#B45309] dark:text-[#FBBF24]">{{ summary.direservasi }}</strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-5 md:grid-cols-2">
                <article class="overflow-hidden rounded-xl border border-line bg-surface">
                    <img
                        src="/img/reguler.jpg"
                        alt="Zona Parkir Reguler"
                        class="h-48 w-full object-cover"
                    />
                    <div class="flex items-center justify-between gap-4 p-5">
                        <div>
                            <h2 class="text-lg font-bold text-ink">Zona Reguler</h2>
                            <p class="mt-1 text-sm text-muted">Zona A, B, C, dan E di Lantai 1 sampai Lantai 3.</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-mono text-lg font-bold text-ink">Rp 4.000</p>
                            <p class="text-xs text-muted">per jam</p>
                        </div>
                    </div>
                </article>

                <article class="overflow-hidden rounded-xl border border-line bg-surface">
                    <img
                        src="/img/vip.jpg"
                        alt="Zona Parkir VIP"
                        class="h-48 w-full object-cover"
                    />
                    <div class="flex items-center justify-between gap-4 p-5">
                        <div>
                            <h2 class="text-lg font-bold text-ink">Zona VIP</h2>
                            <p class="mt-1 text-sm text-muted">Zona D dan F di Lantai 2 sampai Lantai 3 dekat lift.</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-mono text-lg font-bold text-brand">Rp 6.000</p>
                            <p class="text-xs text-muted">per jam</p>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-line bg-surface p-5">
                    <Radio class="h-5 w-5 text-brand" />
                    <h3 class="mt-3 text-sm font-bold text-ink">Sensor tiap petak</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Sinyal masuk atau keluar dari sensor langsung mengubah status slot di database.</p>
                </div>
                <div class="rounded-xl border border-line bg-surface p-5">
                    <Clock class="h-5 w-5 text-[#15803D] dark:text-[#4ADE80]" />
                    <h3 class="mt-3 text-sm font-bold text-ink">3 lantai terdata</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Denah menampilkan pembagian Zona A sampai F dengan filter tipe dan lantai.</p>
                </div>
                <div class="rounded-xl border border-line bg-surface p-5">
                    <ShieldCheck class="h-5 w-5 text-ink" />
                    <h3 class="mt-3 text-sm font-bold text-ink">Pemisahan akses</h3>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Petugas mengelola slot dan sensor, sedangkan pengendara memantau ketersediaan.</p>
                </div>
            </section>
        </main>

        <footer class="border-t border-line bg-surface py-6">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 text-xs text-muted sm:flex-row sm:px-6">
                <BrandLogo compact />
                <p>ParkTrack · Summarecon Mall Bandung</p>
            </div>
        </footer>
    </div>
</template>
