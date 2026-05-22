<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
    LayoutDashboard, Building2, BedDouble, Users, Receipt,
    CreditCard, Wrench, BarChart3, Bell, UserCircle,
    LogOut, ChevronLeft, ChevronRight, Moon, Sun, Menu
} from 'lucide-vue-next'

const isDark = ref(localStorage.getItem('financekos-theme') === 'dark')
watch(isDark, (val) => {
    localStorage.setItem('financekos-theme', val ? 'dark' : 'light')
    document.documentElement.classList.toggle('dark', val)
})
onMounted(() => document.documentElement.classList.toggle('dark', isDark.value))
const toggleDark = () => { isDark.value = !isDark.value }

const collapsed  = ref(false)
const mobileOpen = ref(false)

const page = usePage()
const user = computed(() => page.props.auth.user)
const roles = computed(() => page.props.auth.roles || [])
const hasRole = (role) => roles.value.includes(role)
const isSuperAdmin = computed(() => hasRole('super_admin'))

const ownerNav = [
    { label: 'Dashboard',     icon: LayoutDashboard, route: 'dashboard' },
    { label: 'Data Kos',      icon: Building2,        route: 'owner.data-kos' },
    { label: 'Data Kamar',    icon: BedDouble,        route: 'owner.data-kamar' },
    { label: 'Data Penghuni', icon: Users,            route: 'owner.data-penghuni' },
    { label: 'Tagihan',       icon: Receipt,          route: 'owner.tagihan' },
    { label: 'Pembayaran',    icon: CreditCard,       route: 'owner.pembayaran' },
    { label: 'Maintenance',   icon: Wrench,           route: 'owner.maintenance' },
    { label: 'Laporan',       icon: BarChart3,        route: 'owner.laporan' },
    { label: 'Notifikasi',    icon: Bell,             route: 'owner.notifikasi' },
    { label: 'Profil',        icon: UserCircle,       route: 'owner.profil' },
]

const superAdminNav = [
    { label: 'Dashboard',          icon: LayoutDashboard, route: 'dashboard' },
    { label: 'Manajemen Owner',    icon: Users,           route: 'superadmin.manajemen-owner' },
    { label: 'Monitoring Kos',     icon: Building2,       route: 'superadmin.monitoring-kos' },
    { label: 'Monitoring Bayar',   icon: CreditCard,      route: 'superadmin.monitoring-pembayaran' },
    { label: 'Global Report',      icon: BarChart3,       route: 'superadmin.laporan-global' },
]

const navItems = computed(() => isSuperAdmin.value ? superAdminNav : ownerNav)

// Gunakan try-catch agar tidak layar putih jika route belum ada di web.php
const isActive = (r) => {
    try { return route().current(r) } catch(e) { return false }
}
const getRoute = (r) => {
    try { return route(r) } catch(e) { return '#' }
}
</script>

<template>
<div class="flex h-screen overflow-hidden bg-gray-50 dark:bg-gray-950 transition-colors duration-300">
    <div v-if="mobileOpen" class="fixed inset-0 z-20 bg-black/60 lg:hidden" @click="mobileOpen = false" />

    <!-- Sidebar -->
    <aside :class="[
        'fixed inset-y-0 left-0 z-30 flex flex-col transition-all duration-300',
        'bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800',
        collapsed ? 'w-[70px]' : 'w-64',
        mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
    ]">
        <!-- Logo -->
        <div class="flex items-center h-16 px-4 border-b border-gray-100 dark:border-gray-800 shrink-0">
            <img src="/images/logo_kosops.png" alt="KosOps Logo" class="w-9 h-auto shrink-0 drop-shadow-sm" />
            <span v-if="!collapsed" class="ml-3 font-bold text-lg text-gray-900 dark:text-white whitespace-nowrap">
                Kos<span class="text-violet-600">Ops</span>
            </span>
        </div>

        <!-- Nav -->
        <nav class="flex-1 py-4 space-y-0.5 overflow-y-auto px-2">
            <Link v-for="item in navItems" :key="item.route" :href="getRoute(item.route)" :class="[
                'group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200',
                isActive(item.route)
                    ? 'bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400'
                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800',
            ]">
                <component :is="item.icon" class="w-[18px] h-[18px] shrink-0" />
                <span v-if="!collapsed" class="truncate">{{ item.label }}</span>
                <span v-if="collapsed" class="absolute left-[74px] px-2 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 whitespace-nowrap z-50 shadow-lg pointer-events-none">
                    {{ item.label }}
                </span>
            </Link>
        </nav>

        <!-- Footer -->
        <div class="px-2 pb-4 pt-3 border-t border-gray-100 dark:border-gray-800">
            <Link href="/logout" method="post" as="button"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all">
                <LogOut class="w-[18px] h-[18px] shrink-0" />
                <span v-if="!collapsed">Logout</span>
            </Link>
        </div>

        <!-- Collapse toggle -->
        <button @click="collapsed = !collapsed"
            class="hidden lg:flex absolute -right-3 top-20 w-6 h-6 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow items-center justify-center text-gray-500 hover:text-violet-600 transition-colors z-10">
            <ChevronLeft v-if="!collapsed" class="w-3.5 h-3.5" />
            <ChevronRight v-else class="w-3.5 h-3.5" />
        </button>
    </aside>

    <!-- Main -->
    <div :class="['flex-1 flex flex-col min-h-0 transition-all duration-300', collapsed ? 'lg:ml-[70px]' : 'lg:ml-64']">
        <!-- Topbar -->
        <header class="h-16 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between px-4 lg:px-6 shrink-0">
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800">
                <Menu class="w-5 h-5" />
            </button>
            <p class="hidden lg:block text-sm text-gray-500 dark:text-gray-400">
                Selamat datang, <span class="font-semibold text-gray-800 dark:text-white">{{ user?.name }}</span>
            </p>
            <div class="flex items-center gap-2 ml-auto">
                <button @click="toggleDark" class="p-2 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">
                    <Sun v-if="isDark" class="w-5 h-5" />
                    <Moon v-else class="w-5 h-5" />
                </button>
                <div class="flex items-center gap-2 pl-2 border-l border-gray-200 dark:border-gray-700">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-indigo-500 flex items-center justify-center text-white text-sm font-bold shadow">
                        {{ user?.name?.charAt(0)?.toUpperCase() }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-medium text-gray-800 dark:text-white leading-none">{{ user?.name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 capitalize">{{ isSuperAdmin ? 'Super Admin' : 'Owner' }}</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 lg:p-6">
            <slot />
        </main>
    </div>
</div>
</template>
