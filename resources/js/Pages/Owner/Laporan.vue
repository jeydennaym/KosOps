<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { BarChart3, TrendingUp, Banknote, Users, Download, Calendar } from 'lucide-vue-next'

defineProps({ report: { type: Object, default: () => ({}) } })
</script>

<template>
    <Head title="Laporan — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Laporan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ringkasan keuangan dan operasional kos Anda</p>
            </div>
            <div class="flex gap-2">
                <button class="inline-flex items-center gap-2 px-3 py-2.5 text-sm text-gray-600 dark:text-gray-300 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <Calendar class="w-4 h-4" /> Pilih Periode
                </button>
                <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:from-violet-700 hover:to-indigo-700 transition-all">
                    <Download class="w-4 h-4" /> Export PDF
                </button>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div v-for="kpi in [
                { label: 'Pendapatan Bulan Ini', value: report?.kpi?.pendapatanBulanIni ?? 'Rp 0', icon: Banknote, from: 'from-violet-500', to: 'to-indigo-500' },
                { label: 'Penghuni Aktif', value: report?.kpi?.penghuniAktif ?? '0', icon: Users, from: 'from-emerald-500', to: 'to-teal-500' },
                { label: 'Tingkat Hunian', value: report?.kpi?.tingkatHunian ?? '0%', icon: TrendingUp, from: 'from-sky-500', to: 'to-cyan-500' },
                { label: 'Tagihan Tertunggak', value: report?.kpi?.tagihanTertunggak ?? '0', icon: BarChart3, from: 'from-amber-500', to: 'to-orange-500' },
            ]" :key="kpi.label"
                class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
                <div :class="`w-10 h-10 rounded-xl bg-gradient-to-br ${kpi.from} ${kpi.to} flex items-center justify-center mb-3`">
                    <component :is="kpi.icon" class="w-5 h-5 text-white" />
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ kpi.value }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ kpi.label }}</p>
            </div>
        </div>

        <!-- Chart + Table -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Revenue Chart -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Tren Pendapatan</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">12 bulan terakhir</p>
                <div class="flex items-end gap-2 h-40">
                    <div v-for="(h, i) in [50, 65, 45, 80, 60, 85, 70, 90, 55, 95, 80, 100]" :key="i"
                        class="flex-1 rounded-t-lg bg-gradient-to-t from-violet-600 to-indigo-400 opacity-75 hover:opacity-100 transition-opacity cursor-pointer"
                        :style="`height: ${h}%`"></div>
                </div>
                <div class="flex justify-between mt-2 text-xs text-gray-400 dark:text-gray-600">
                    <span v-for="m in ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']" :key="m">{{ m }}</span>
                </div>
            </div>

            <!-- Monthly Summary -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-5">Ringkasan Bulan Ini</h3>
                <div class="space-y-4">
                    <div v-for="item in [
                        { label: 'Pemasukan Sewa', value: report?.ringkasan?.pemasukanSewa ?? 'Rp 0', color: 'text-emerald-600 dark:text-emerald-400' },
                        { label: 'Penghuni Baru', value: report?.ringkasan?.penghuniBaru ?? '0', color: 'text-violet-600 dark:text-violet-400' },
                        { label: 'Penghuni Keluar', value: report?.ringkasan?.penghuniKeluar ?? '0', color: 'text-red-600 dark:text-red-400' },
                        { label: 'Biaya Maintenance', value: report?.ringkasan?.biayaMaintenance ?? 'Rp 0', color: 'text-amber-600 dark:text-amber-400' },
                        { label: 'Tagihan Belum Lunas', value: report?.ringkasan?.tagihanBelumLunas ?? '0', color: 'text-sky-600 dark:text-sky-400' },
                    ]" :key="item.label" class="flex items-center justify-between py-2.5 border-b border-gray-50 dark:border-gray-800 last:border-0">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ item.label }}</span>
                        <span :class="[item.color, 'text-sm font-bold']">{{ item.value }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
