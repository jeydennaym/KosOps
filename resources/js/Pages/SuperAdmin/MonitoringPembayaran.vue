<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { CreditCard, Search, Filter, CheckCircle, Clock, XCircle, MoreVertical, TrendingUp, Banknote } from 'lucide-vue-next'
import { ref } from 'vue'

defineProps({
    pembayaran: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ pemasukanBulanIni: 'Rp 0', transaksiLunas: '0', tagihanMenunggak: '0' }) }
})
const search = ref('')

const statusMap = {
    lunas: { class: 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400', icon: CheckCircle },
    telat: { class: 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400', icon: XCircle },
    pending: { class: 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400', icon: Clock },
}
</script>

<template>
    <Head title="Monitoring Pembayaran — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Monitoring Pembayaran</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pantau seluruh transaksi pembayaran di semua kos</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div v-for="s in [
                { label: 'Total Pemasukan Bulan Ini', value: stats.pemasukanBulanIni, icon: Banknote, color: 'violet' },
                { label: 'Transaksi Lunas', value: stats.transaksiLunas, icon: CheckCircle, color: 'emerald' },
                { label: 'Tagihan Menunggak', value: stats.tagihanMenunggak, icon: XCircle, color: 'red' },
            ]" :key="s.label" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5 flex items-center gap-4">
                <div :class="`w-12 h-12 rounded-xl bg-${s.color}-50 dark:bg-${s.color}-500/10 flex items-center justify-center`">
                    <component :is="s.icon" :class="`w-6 h-6 text-${s.color}-600 dark:text-${s.color}-400`" />
                </div>
                <div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ s.value }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ s.label }}</p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-5 border-b border-gray-100 dark:border-gray-800">
                <div class="relative flex-1 w-full sm:max-w-xs">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Cari pembayaran..."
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
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Penghuni</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kos</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nominal</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tgl Bayar</th>
                            <th class="px-5 py-3.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        <tr v-if="!pembayaran.length">
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                        <CreditCard class="w-8 h-8 text-gray-400" />
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada data pembayaran</p>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="p in pembayaran" :key="p.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ p.penghuni?.name }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ p.kos?.nama }}</td>
                            <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white">{{ p.nominal_formatted }}</td>
                            <td class="px-5 py-4 text-gray-500 dark:text-gray-400">{{ p.tanggal_bayar }}</td>
                            <td class="px-5 py-4">
                                <span :class="statusMap[p.status]?.class ?? 'bg-gray-100 text-gray-600'" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold capitalize">
                                    <component :is="statusMap[p.status]?.icon" class="w-3 h-3" />
                                    {{ p.status }}
                                </span>
                            </td>
                            <td class="px-5 py-4"><button class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"><MoreVertical class="w-4 h-4" /></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
