<script setup>
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import {
    BedDouble, Home, Users, AlertCircle,
    TrendingUp, Wrench, Receipt
} from 'lucide-vue-next'
import VueApexCharts from 'vue3-apexcharts'

// ── Props from DashboardController ───────────────────────────────────────────
const props = defineProps({
    stats: {
        type: Object,
        default: () => ({})
    },
    chart: {
        type: Object,
        default: () => ({ labels: [], data: [] })
    },
    okupansi: {
        type: Array,
        default: () => []
    },
})

// ── KPI Cards ─────────────────────────────────────────────────────────────────
const cards = computed(() => [
    {
        label: 'Total Kamar',
        value: props.stats.total_kamar ?? 0,
        icon: BedDouble,
        color: 'violet',
        gradient: 'from-violet-500 to-indigo-500',
        bg: 'bg-violet-50 dark:bg-violet-500/10',
        text: 'text-violet-600 dark:text-violet-400',
    },
    {
        label: 'Kamar Kosong',
        value: props.stats.kamar_kosong ?? 0,
        icon: Home,
        color: 'emerald',
        gradient: 'from-emerald-500 to-teal-500',
        bg: 'bg-emerald-50 dark:bg-emerald-500/10',
        text: 'text-emerald-600 dark:text-emerald-400',
    },
    {
        label: 'Penghuni Aktif',
        value: props.stats.penghuni_aktif ?? 0,
        icon: Users,
        color: 'blue',
        gradient: 'from-blue-500 to-sky-500',
        bg: 'bg-blue-50 dark:bg-blue-500/10',
        text: 'text-blue-600 dark:text-blue-400',
    },
    {
        label: 'Penghuni Menunggak',
        value: props.stats.penghuni_menunggak ?? 0,
        icon: AlertCircle,
        color: 'rose',
        gradient: 'from-rose-500 to-pink-500',
        bg: 'bg-rose-50 dark:bg-rose-500/10',
        text: 'text-rose-600 dark:text-rose-400',
    },
    {
        label: 'Pemasukan Bulan Ini',
        value: formatRupiah(props.stats.pemasukan_bulan_ini ?? 0),
        icon: TrendingUp,
        color: 'amber',
        gradient: 'from-amber-500 to-orange-500',
        bg: 'bg-amber-50 dark:bg-amber-500/10',
        text: 'text-amber-600 dark:text-amber-400',
        wide: true,
    },
    {
        label: 'Tagihan Belum Lunas',
        value: props.stats.tagihan_belum_lunas ?? 0,
        icon: Receipt,
        color: 'orange',
        gradient: 'from-orange-500 to-red-500',
        bg: 'bg-orange-50 dark:bg-orange-500/10',
        text: 'text-orange-600 dark:text-orange-400',
    },
])

// ── Helpers ───────────────────────────────────────────────────────────────────
function formatRupiah(val) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val)
}

// ── ApexCharts: Pemasukan Bulanan (Area) ──────────────────────────────────────
const incomeChartOptions = computed(() => ({
    chart: {
        type: 'area',
        toolbar: { show: false },
        fontFamily: 'Inter, sans-serif',
        foreColor: 'currentColor',
        animations: { enabled: true, easing: 'easeinout', speed: 800 },
    },
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 2.5 },
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.45,
            opacityTo: 0.01,
            stops: [0, 100],
        },
    },
    colors: ['#7c3aed'],
    xaxis: {
        categories: props.chart.labels,
        labels: {
            style: { fontSize: '11px', fontFamily: 'Inter, sans-serif' },
        },
        axisBorder: { show: false },
        axisTicks: { show: false },
    },
    yaxis: {
        labels: {
            formatter: (v) => 'Rp ' + (v / 1_000_000).toFixed(1) + ' Jt',
            style: { fontSize: '11px' },
        },
    },
    grid: {
        borderColor: '#e5e7eb',
        strokeDashArray: 4,
        xaxis: { lines: { show: false } },
    },
    tooltip: {
        y: { formatter: (v) => formatRupiah(v) },
        theme: 'dark',
    },
    legend: { show: false },
}))

const incomeChartSeries = computed(() => [{
    name: 'Pemasukan',
    data: props.chart.data,
}])

// ── ApexCharts: Okupansi per Kos (Donut) ─────────────────────────────────────
const okupansiLabels = computed(() => props.okupansi.map(k => k.nama))
const okupansiData   = computed(() => props.okupansi.map(k => k.persen))

const donutOptions = computed(() => ({
    chart: {
        type: 'donut',
        fontFamily: 'Inter, sans-serif',
        animations: { enabled: true, speed: 600 },
    },
    labels: okupansiLabels.value,
    colors: ['#7c3aed', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'],
    legend: {
        position: 'bottom',
        fontSize: '12px',
        fontFamily: 'Inter, sans-serif',
    },
    plotOptions: {
        pie: {
            donut: {
                size: '70%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Avg Okupansi',
                        formatter: (w) => {
                            const avg = w.globals.seriesTotals.reduce((a, b) => a + b, 0) / (w.globals.series.length || 1)
                            return avg.toFixed(1) + '%'
                        },
                    },
                },
            },
        },
    },
    dataLabels: { enabled: false },
    tooltip: { y: { formatter: (v) => v + '%' } },
}))
</script>

<template>
<AppLayout>
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Ringkasan operasional kos Anda hari ini</p>
        </div>
        <div class="text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
            {{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <div
            v-for="card in cards"
            :key="card.label"
            :class="['bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5 shadow-sm hover:shadow-md transition-all duration-200 group', card.wide ? 'col-span-2 xl:col-span-2' : '']"
        >
            <div class="flex items-start justify-between mb-3">
                <div :class="['w-10 h-10 rounded-xl flex items-center justify-center transition-transform group-hover:scale-110', card.bg]">
                    <component :is="card.icon" :class="['w-5 h-5', card.text]" />
                </div>
                <div :class="['text-xs font-semibold px-2 py-0.5 rounded-full', card.bg, card.text]">
                    {{ stats.okupansi_persen ?? 0 }}% <span v-if="card.label === 'Total Kamar'">terisi</span>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ card.value }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">{{ card.label }}</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <!-- Income Chart — takes 2/3 width -->
        <div class="xl:col-span-2 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-white">Pemasukan Bulanan</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">12 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-violet-600 inline-block"></span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Pemasukan</span>
                </div>
            </div>
            <VueApexCharts
                v-if="chart.labels.length"
                type="area"
                height="280"
                :options="incomeChartOptions"
                :series="incomeChartSeries"
            />
            <div v-else class="h-[280px] flex items-center justify-center text-gray-400 dark:text-gray-600">
                <div class="text-center">
                    <TrendingUp class="w-12 h-12 mx-auto mb-2 opacity-30" />
                    <p class="text-sm">Belum ada data pemasukan</p>
                </div>
            </div>
        </div>

        <!-- Occupancy Donut — takes 1/3 width -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-semibold text-gray-900 dark:text-white">Okupansi per Kos</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Persentase kamar terisi</p>
            </div>
            <VueApexCharts
                v-if="okupansi.length"
                type="donut"
                height="260"
                :options="donutOptions"
                :series="okupansiData"
            />
            <div v-else class="h-[260px] flex items-center justify-center text-gray-400 dark:text-gray-600">
                <div class="text-center">
                    <BedDouble class="w-12 h-12 mx-auto mb-2 opacity-30" />
                    <p class="text-sm">Belum ada data kos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Occupancy Table -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Status Kamar per Kos</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">Nama Kos</th>
                        <th class="px-6 py-3 text-center font-semibold">Total</th>
                        <th class="px-6 py-3 text-center font-semibold">Terisi</th>
                        <th class="px-6 py-3 text-center font-semibold">Kosong</th>
                        <th class="px-6 py-3 text-left font-semibold">Okupansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <tr v-for="kos in okupansi" :key="kos.nama"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ kos.nama }}</td>
                        <td class="px-6 py-4 text-center text-gray-600 dark:text-gray-400">{{ kos.total }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400">
                                {{ kos.terisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400">
                                {{ kos.kosong }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full transition-all duration-500"
                                        :style="{ width: kos.persen + '%' }"
                                    />
                                </div>
                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 min-w-[38px]">{{ kos.persen }}%</span>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!okupansi.length">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-gray-600">
                            Belum ada data kos
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</AppLayout>
</template>
