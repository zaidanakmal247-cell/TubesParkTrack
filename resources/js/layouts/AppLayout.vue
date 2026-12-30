<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    LogOut,
    Map,
    Menu,
    Radio,
    CreditCard,
    ReceiptText,
    Settings2,
    User,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import BrandLogo from '@/components/BrandLogo.vue';
import FlashBanner from '@/components/FlashBanner.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
    subtitle: {
        type: String,
        default: '',
    },
});

const page = usePage();
const mobileOpen = ref(false);

const user = computed(() => page.props.auth?.user || null);
const isPetugas = computed(() => Boolean(user.value?.is_petugas));

const menuItems = computed(() => {
    const items = [
        {
            label: 'Dashboard',
            href: '/dashboard',
            icon: LayoutDashboard,
            match: (url) => url === '/dashboard',
        },
        {
            label: 'Denah & Status Slot',
            href: '/denah-slot',
            icon: Map,
            match: (url) => url.startsWith('/denah-slot'),
        },
    ];

    if (isPetugas.value) {
        items.push(
            {
                label: 'Kelola Slot Parkir',
                href: '/slot-parkir',
                icon: Settings2,
                match: (url) => url.startsWith('/slot-parkir'),
            },
            {
                label: 'Kelola Jenis Denda',
                href: '/kelola-denda',
                icon: ReceiptText,
                match: (url) => url.startsWith('/kelola-denda'),
            },
            {
                label: 'Sensor Parkir',
                href: '/sensor-parkir',
                icon: Radio,
                match: (url) => url.startsWith('/sensor-parkir'),
            },
        );
    } else {
        items.push({
            label: 'Check-out & Bayar',
            href: '/checkout-parkir',
            icon: CreditCard,
            match: (url) => url.startsWith('/checkout-parkir'),
        }, {
            label: 'Denda Pelanggaran',
            href: '/denda-pelanggaran',
            icon: ReceiptText,
            match: (url) => url.startsWith('/denda-pelanggaran'),
        });
    }

    items.push({
        label: 'Profil Saya',
        href: '/profil',
        icon: User,
        match: (url) => url.startsWith('/profil'),
    });

    return items;
});

const initials = computed(() => {
    const name = user.value?.name || 'PT';
    return name
        .split(' ')
        .slice(0, 2)
        .map((part) => part[0] || '')
        .join('')
        .toUpperCase();
});

function isActive(item) {
    return item.match(page.url);
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div class="min-h-screen bg-canvas text-ink">
        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-40 bg-black/45 lg:hidden"
            @click="mobileOpen = false"
        />

        <aside
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-line bg-surface transition-transform duration-200"
        >
            <div class="flex h-16 items-center justify-between border-b border-line px-5">
                <Link href="/dashboard" class="inline-flex">
                    <BrandLogo />
                </Link>
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-muted hover:bg-surface-alt lg:hidden"
                    aria-label="Tutup menu"
                    @click="mobileOpen = false"
                >
                    <X class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <Link
                    v-for="item in menuItems"
                    :key="item.href"
                    :href="item.href"
                    :class="
                        isActive(item)
                            ? 'bg-brand-soft text-brand border-brand-line'
                            : 'text-muted border-transparent hover:bg-surface-alt hover:text-ink'
                    "
                    class="flex items-center gap-3 rounded-lg border px-3 py-2.5 text-sm font-semibold transition"
                    @click="mobileOpen = false"
                >
                    <component :is="item.icon" class="h-4 w-4 shrink-0" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="border-t border-line p-3">
                <Link
                    href="/profil"
                    class="mb-2 flex items-center gap-3 rounded-lg border border-transparent bg-surface-alt px-3 py-2.5 transition hover:border-line"
                    @click="mobileOpen = false"
                >
                    <img
                        v-if="user?.foto_profil_url"
                        :src="user.foto_profil_url"
                        :alt="user.name"
                        class="h-9 w-9 shrink-0 rounded-lg object-cover border border-line"
                    />
                    <div
                        v-else
                        :class="isPetugas ? 'bg-brand' : 'bg-[#181A1B] dark:bg-[#374151]'"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold text-white"
                    >
                        {{ initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-ink">{{ user?.name }}</p>
                        <p class="truncate text-xs text-muted">{{ user?.role_label }}</p>
                    </div>
                </Link>
                <button
                    type="button"
                    class="flex w-full items-center justify-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-sm font-semibold text-[#B91C1C] transition hover:bg-[#B91C1C]/10 hover:border-[#B91C1C]/30 dark:text-[#F87171]"
                    @click="logout"
                >
                    <LogOut class="h-4 w-4" />
                    <span>Keluar</span>
                </button>
            </div>
        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-line bg-surface/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="rounded-lg border border-line p-2 text-ink hover:bg-surface-alt lg:hidden"
                        aria-label="Buka menu"
                        @click="mobileOpen = true"
                    >
                        <Menu class="h-5 w-5" />
                    </button>
                    <Link href="/dashboard" class="inline-flex lg:hidden">
                        <BrandLogo compact />
                    </Link>
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-bold text-ink sm:text-lg">{{ title }}</h1>
                        <p v-if="subtitle" class="hidden truncate text-xs text-muted sm:block">{{ subtitle }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <ThemeToggle />
                    <span
                        :class="
                            isPetugas
                                ? 'bg-brand-soft text-brand border-brand-line'
                                : 'bg-surface-alt text-muted border-line'
                        "
                        class="hidden rounded-md border px-2.5 py-1 text-xs font-semibold sm:inline-flex"
                    >
                        {{ user?.role_label }}
                    </span>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl space-y-5 px-4 py-6 sm:px-6 lg:px-8">
                <FlashBanner />
                <slot />
            </main>
        </div>
    </div>
</template>
