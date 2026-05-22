<script setup>
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import {
    Users, Building2, BedDouble, UserCheck, CreditCard, AlertCircle
} from 'lucide-vue-next'

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    owners: { type: Array, default: () => [] },
})

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val)
}

const cards = computed(() => [
    { label: 'Total Owner', value: props.stats.total_owner ?? 0, icon: Users, color: 'blue', bg: 'bg-blue-50 dark:bg-blue-500/10', text: 'text-blue-600 dark:text-blue-400' },
    { label: 'Total Kos', value: props.stats.total_kos ?? 0, icon: Building2, color: 'violet', bg: 'bg-violet-50 dark:bg-violet-500/10', text: 'text-violet-600 dark:text-violet-400' },
    { label: 'Total Kamar', value: props.stats.total_kamar ?? 0, icon: BedDouble, color: 'emerald', bg: 'bg-emerald-50 dark:bg-emerald-500/10', text: 'text-emerald-600 dark:text-emerald-400' },
    { label: 'Total Penghuni', value: props.stats.total_penghuni ?? 0, icon: UserCheck, color: 'teal', bg: 'bg-teal-50 dark:bg-teal-500/10', text: 'text-teal-600 dark:text-teal-400' },
    { label: 'Pemasukan Sistem', value: formatRupiah(props.stats.total_pembayaran ?? 0), icon: CreditCard, color: 'amber', bg: 'bg-amber-50 dark:bg-amber-500/10', text: 'text-amber-600 dark:text-amber-400', wide: true },
    { label: 'Tagihan Telat', value: props.stats.total_tagihan_telat ?? 0, icon: AlertCircle, color: 'rose', bg: 'bg-rose-50 dark:bg-rose-500/10', text: 'text-rose-600 dark:text-rose-400' },
])
</script>

<template>
<AppLayout>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Super Admin Dashboard</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Ringkasan global seluruh operasional kos</p>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
        <div v-for="card in cards" :key="card.label" :class="['bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5 shadow-sm hover:shadow-md transition-all duration-200 group', card.wide ? 'col-span-2 xl:col-span-2' : '']">
            <div class="flex items-start justify-between mb-3">
                <div :class="['w-10 h-10 rounded-xl flex items-center justify-center transition-transform group-hover:scale-110', card.bg]">
                    <component :is="card.icon" :class="['w-5 h-5', card.text]" />
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ card.value }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">{{ card.label }}</p>
        </div>
    </div>

    <!-- Owners Table -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Performa Kinerja Owner</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">Nama Owner</th>
                        <th class="px-6 py-3 text-center font-semibold">Jumlah Kos</th>
                        <th class="px-6 py-3 text-center font-semibold">Total Kamar</th>
                        <th class="px-6 py-3 text-center font-semibold">Status (Terisi/Kosong)</th>
                        <th class="px-6 py-3 text-left font-semibold">Okupansi Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <tr v-for="owner in owners" :key="owner.id" class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900 dark:text-white">{{ owner.nama }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ owner.email }}</p>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-600 dark:text-gray-400 font-medium">{{ owner.jumlah_kos }}</td>
                        <td class="px-6 py-4 text-center text-gray-600 dark:text-gray-400">{{ owner.total_kamar }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 mr-2">
                                {{ owner.kamar_terisi }} Terisi
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400">
                                {{ owner.kamar_kosong }} Kosong
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full transition-all duration-500" :style="{ width: owner.okupansi + '%' }" />
                                </div>
                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 min-w-[38px]">{{ owner.okupansi }}%</span>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!owners.length">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-gray-600">
                            Belum ada data owner yang terdaftar
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</AppLayout>
</template>
