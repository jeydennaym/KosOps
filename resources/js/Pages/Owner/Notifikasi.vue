<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Bell, CheckCheck, Receipt, Wrench, AlertCircle, Info } from 'lucide-vue-next'
import { ref } from 'vue'

defineProps({ notifikasi: { type: Array, default: () => [] } })

const iconMap = {
    tagihan:     Receipt,
    maintenance: Wrench,
    peringatan:  AlertCircle,
    info:        Info,
}

const colorMap = {
    tagihan:     'bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400',
    maintenance: 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400',
    peringatan:  'bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400',
    info:        'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400',
}
</script>

<template>
    <Head title="Notifikasi — FinanceKos" />
    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Notifikasi</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pengingat dan pemberitahuan sistem</p>
            </div>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <CheckCheck class="w-4 h-4" /> Tandai Semua Dibaca
            </button>
        </div>

        <!-- Empty State -->
        <div v-if="!notifikasi.length" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center mx-auto mb-4">
                <Bell class="w-8 h-8 text-violet-500" />
            </div>
            <h3 class="font-bold text-gray-900 dark:text-white mb-2">Tidak ada notifikasi</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Semua notifikasi akan muncul di sini</p>
        </div>

        <!-- Notification List -->
        <div v-else class="space-y-3">
            <div v-for="n in notifikasi" :key="n.id"
                :class="['bg-white dark:bg-gray-900 rounded-2xl border transition-all duration-200 p-4 flex items-start gap-4',
                    n.dibaca ? 'border-gray-100 dark:border-gray-800' : 'border-violet-100 dark:border-violet-500/20 shadow-sm']">
                <div :class="[colorMap[n.tipe] ?? 'bg-gray-100 text-gray-600', 'w-10 h-10 rounded-xl flex items-center justify-center shrink-0']">
                    <component :is="iconMap[n.tipe] ?? Bell" class="w-5 h-5" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p :class="['text-sm font-semibold', n.dibaca ? 'text-gray-700 dark:text-gray-300' : 'text-gray-900 dark:text-white']">
                            {{ n.judul }}
                        </p>
                        <div class="flex items-center gap-2 shrink-0">
                            <span v-if="!n.dibaca" class="w-2 h-2 rounded-full bg-violet-500"></span>
                            <span class="text-xs text-gray-400 dark:text-gray-500 whitespace-nowrap">{{ n.waktu }}</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ n.pesan }}</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
