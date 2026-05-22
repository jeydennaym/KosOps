<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Building2, Search, Filter, MapPin, BedDouble, Users, TrendingUp, MoreVertical } from 'lucide-vue-next'
import { ref } from 'vue'

defineProps({
    kosList: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ totalKos: '0', totalKamar: '0', totalPenghuni: '0', tingkatHunian: '0%' }) }
})
const search = ref('')
const statusColor = (s) => ({ aktif: 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400', nonaktif: 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400', pending: 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400' })[s] ?? 'bg-gray-100 dark:bg-gray-800 text-gray-600'
</script>

<template>
    <Head title="Monitoring Kos — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Monitoring Kos</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pantau semua properti kos yang terdaftar di sistem</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div v-for="s in [
                { label: 'Total Kos', value: stats.totalKos, icon: Building2, from: 'from-violet-500', to: 'to-indigo-500' },
                { label: 'Total Kamar', value: stats.totalKamar, icon: BedDouble, from: 'from-sky-500', to: 'to-cyan-500' },
                { label: 'Total Penghuni', value: stats.totalPenghuni, icon: Users, from: 'from-emerald-500', to: 'to-teal-500' },
                { label: 'Tingkat Hunian', value: stats.tingkatHunian, icon: TrendingUp, from: 'from-amber-500', to: 'to-orange-500' },
            ]" :key="s.label" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <div class="flex items-start justify-between mb-3">
                    <div :class="`w-10 h-10 rounded-xl bg-gradient-to-br ${s.from} ${s.to} flex items-center justify-center`">
                        <component :is="s.icon" class="w-5 h-5 text-white" />
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ s.value }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ s.label }}</p>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-5 border-b border-gray-100 dark:border-gray-800">
                <div class="relative flex-1 w-full sm:max-w-xs">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Cari kos..."
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/10 transition-all" />
                </div>
                <button class="inline-flex items-center gap-2 px-3 py-2 text-sm text-gray-600 dark:text-gray-300 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <Filter class="w-4 h-4" /> Filter
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b border-gray-100 dark:border-gray-800">
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Kos</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Owner</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Lokasi</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kamar</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Hunian</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        <tr v-if="!kosList.length">
                            <td colspan="7" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                        <Building2 class="w-8 h-8 text-gray-400" />
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada data kos</p>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="kos in kosList" :key="kos.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ kos.nama }}</td>
                            <td class="px-5 py-4 text-gray-600 dark:text-gray-300">{{ kos.owner?.name }}</td>
                            <td class="px-5 py-4"><span class="flex items-center gap-1 text-gray-500 dark:text-gray-400"><MapPin class="w-3.5 h-3.5" /> {{ kos.kota }}</span></td>
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ kos.jumlah_kamar }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden max-w-[80px]">
                                        <div class="h-full bg-emerald-500 rounded-full" :style="`width:${kos.occupancy ?? 0}%`"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ kos.occupancy ?? 0 }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-4"><span :class="statusColor(kos.status)" class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize">{{ kos.status }}</span></td>
                            <td class="px-5 py-4"><button class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"><MoreVertical class="w-4 h-4" /></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
