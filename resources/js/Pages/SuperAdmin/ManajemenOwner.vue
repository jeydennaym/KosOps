<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Users, Plus, Search, Filter, MoreVertical, CheckCircle, XCircle, Building2 } from 'lucide-vue-next'
import { ref, computed } from 'vue'

const props = defineProps({
    totalOwners: { type: Number, default: 0 },
    activeOwners: { type: Number, default: 0 },
    totalProperties: { type: Number, default: 0 },
    owners: { type: Array, default: () => [] },
})

const search = ref('')

const stats = computed(() => [
    { label: 'Total Owner', value: props.totalOwners, icon: Users, color: 'violet' },
    { label: 'Owner Aktif', value: props.activeOwners, icon: CheckCircle, color: 'emerald' },
    { label: 'Total Properti', value: props.totalProperties, icon: Building2, color: 'sky' },
])

const filteredOwners = computed(() => {
    if (!search.value) return props.owners
    const q = search.value.toLowerCase()
    return props.owners.filter(o =>
        o.name?.toLowerCase().includes(q) ||
        o.email?.toLowerCase().includes(q)
    )
})
</script>

<template>
    <Head title="Manajemen Owner — FinanceKos" />
    <AppLayout>
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Owner</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola semua owner dan admin kos yang terdaftar</p>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:shadow-violet-500/40 hover:from-violet-700 hover:to-indigo-700 transition-all">
                <Plus class="w-4 h-4" />
                Tambah Owner
            </button>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div v-for="stat in stats" :key="stat.label"
                class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5 flex items-center gap-4">
                <div :class="`w-12 h-12 rounded-xl flex items-center justify-center bg-${stat.color}-50 dark:bg-${stat.color}-500/10`">
                    <component :is="stat.icon" :class="`w-6 h-6 text-${stat.color}-600 dark:text-${stat.color}-400`" />
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ stat.value }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ stat.label }}</p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
            <!-- Table Toolbar -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-5 border-b border-gray-100 dark:border-gray-800">
                <div class="relative flex-1 w-full sm:max-w-xs">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Cari owner..."
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/10 transition-all" />
                </div>
                <button class="inline-flex items-center gap-2 px-3 py-2 text-sm text-gray-600 dark:text-gray-300 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <Filter class="w-4 h-4" /> Filter
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b border-gray-100 dark:border-gray-800">
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Owner</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jml. Kos</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Terdaftar</th>
                            <th class="px-5 py-3.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        <!-- Empty state -->
                        <tr v-if="!filteredOwners.length">
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                        <Users class="w-8 h-8 text-gray-400" />
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada owner terdaftar</p>
                                    <p class="text-sm text-gray-400 dark:text-gray-500">Tambahkan owner pertama untuk memulai</p>
                                </div>
                            </td>
                        </tr>
                        <!-- Data rows -->
                        <tr v-for="owner in filteredOwners" :key="owner.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-500 flex items-center justify-center text-white text-sm font-bold">
                                        {{ owner.name?.charAt(0)?.toUpperCase() }}
                                    </div>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ owner.name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ owner.email }}</td>
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ owner.kos_count ?? 0 }}</td>
                            <td class="px-5 py-4">
                                <span :class="owner.is_active ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400'"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <CheckCircle v-if="owner.is_active" class="w-3 h-3" />
                                    <XCircle v-else class="w-3 h-3" />
                                    {{ owner.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ owner.created_at }}</td>
                            <td class="px-5 py-4">
                                <button class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                    <MoreVertical class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
