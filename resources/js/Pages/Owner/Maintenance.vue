<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Wrench, Plus, Search, Filter, MoreVertical, Clock, CheckCircle, AlertTriangle } from 'lucide-vue-next'
import { ref } from 'vue'

defineProps({ maintenance: { type: Array, default: () => [] } })
const search = ref('')

const statusMap = {
    open:        'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400',
    in_progress: 'bg-sky-50 dark:bg-sky-500/10 text-sky-700 dark:text-sky-400',
    selesai:     'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400',
}

const prioritasMap = {
    tinggi:  'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400',
    sedang:  'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400',
    rendah:  'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400',
}
</script>

<template>
    <Head title="Maintenance — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Maintenance</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola laporan kerusakan dan perbaikan fasilitas</p>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:from-violet-700 hover:to-indigo-700 transition-all">
                <Plus class="w-4 h-4" /> Buat Laporan
            </button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center">
                    <AlertTriangle class="w-5 h-5 text-amber-600 dark:text-amber-400" />
                </div>
                <div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ maintenance.filter(m => m.status === 'open').length }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Open</p>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center">
                    <Clock class="w-5 h-5 text-sky-600 dark:text-sky-400" />
                </div>
                <div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ maintenance.filter(m => m.status === 'in_progress').length }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">In Progress</p>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center">
                    <CheckCircle class="w-5 h-5 text-emerald-600 dark:text-emerald-400" />
                </div>
                <div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ maintenance.filter(m => m.status === 'selesai').length }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Selesai</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
            <div class="flex items-center gap-3 p-5 border-b border-gray-100 dark:border-gray-800">
                <div class="relative flex-1 max-w-xs">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Cari laporan..."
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
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Judul</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kamar</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Dilaporkan oleh</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Prioritas</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tgl Lapor</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        <tr v-if="!maintenance.length">
                            <td colspan="7" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                        <Wrench class="w-8 h-8 text-gray-400" />
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Tidak ada laporan maintenance</p>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="m in maintenance" :key="m.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ m.judul }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ m.kamar?.nomor_kamar }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ m.penghuni?.name }}</td>
                            <td class="px-5 py-4">
                                <span :class="prioritasMap[m.prioritas] ?? 'bg-gray-100 text-gray-600'" class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize">{{ m.prioritas }}</span>
                            </td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ m.created_at }}</td>
                            <td class="px-5 py-4">
                                <span :class="statusMap[m.status] ?? 'bg-gray-100 text-gray-600'" class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize">{{ m.status?.replace('_', ' ') }}</span>
                            </td>
                            <td class="px-5 py-4"><button class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"><MoreVertical class="w-4 h-4" /></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
