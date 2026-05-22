<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { BarChart3, TrendingUp, Banknote, Users, Building2, Download, Calendar } from 'lucide-vue-next'

defineProps({ report: { type: Object, default: () => ({ totalPendapatan: 'Rp 0', totalOwner: '0', totalKos: '0', tingkatKoleksi: '0%', chartData: [], topKos: [] }) } })
</script>

<template>
    <Head title="Global Report — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Global Report</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Laporan finansial dan operasional seluruh sistem</p>
            </div>
            <div class="flex gap-2">
                <button class="inline-flex items-center gap-2 px-3 py-2.5 text-sm text-gray-600 dark:text-gray-300 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <Calendar class="w-4 h-4" /> Periode
                </button>
                <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:from-violet-700 hover:to-indigo-700 transition-all">
                    <Download class="w-4 h-4" /> Export
                </button>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div v-for="kpi in [
                { label: 'Total Pendapatan', value: report.totalPendapatan, change: '+12%', icon: Banknote, from: 'from-violet-500', to: 'to-indigo-500' },
                { label: 'Total Owner', value: report.totalOwner, change: '+3', icon: Users, from: 'from-sky-500', to: 'to-cyan-500' },
                { label: 'Total Kos', value: report.totalKos, change: '+8', icon: Building2, from: 'from-emerald-500', to: 'to-teal-500' },
                { label: 'Tingkat Koleksi', value: report.tingkatKoleksi, change: '+4%', icon: TrendingUp, from: 'from-amber-500', to: 'to-orange-500' },
            ]" :key="kpi.label"
                class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div :class="`w-10 h-10 rounded-xl bg-gradient-to-br ${kpi.from} ${kpi.to} flex items-center justify-center`">
                        <component :is="kpi.icon" class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-full">
                        {{ kpi.change }}
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ kpi.value }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ kpi.label }}</p>
            </div>
        </div>

        <!-- Chart Placeholder + Top Performers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Revenue Chart Placeholder -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white">Pendapatan Bulanan</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tren pendapatan 12 bulan terakhir</p>
                    </div>
                    <BarChart3 class="w-5 h-5 text-gray-400" />
                </div>
                <!-- Mock bar chart -->
                <div class="flex items-end gap-2 h-40">
                    <div v-for="(h, i) in report.chartData" :key="i"
                        class="flex-1 rounded-t-lg bg-gradient-to-t from-violet-600 to-indigo-400 opacity-80 hover:opacity-100 transition-opacity cursor-pointer"
                        :style="`height: ${h}%`"></div>
                </div>
                <div class="flex justify-between mt-2 text-xs text-gray-400 dark:text-gray-600">
                    <span v-for="m in ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']" :key="m">{{ m }}</span>
                </div>
            </div>

            <!-- Top Kos -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Top 5 Kos</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">Berdasarkan pendapatan</p>
                <div class="space-y-4">
                    <div v-for="(kos, i) in report.topKos" :key="kos.nama" class="flex items-center gap-3">
                        <span class="text-xs font-bold text-gray-400 w-4">{{ i + 1 }}</span>
                        <div class="flex-1">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ kos.nama }}</span>
                                <span class="text-sm font-bold text-violet-600 dark:text-violet-400">{{ kos.pct }}%</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full" :style="`width:${kos.pct}%`"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
