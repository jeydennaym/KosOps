<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import {
    Building2, Plus, MapPin, BedDouble, Users, Wrench,
    MoreVertical, Pencil, Trash2, Eye, Search, LayoutGrid, List
} from 'lucide-vue-next'
import { ref, computed } from 'vue'

const props = defineProps({
    kosList: { type: Array, default: () => [] },
})

const search     = ref('')
const viewMode   = ref('grid') // 'grid' | 'table'
const openMenuId = ref(null)

const filtered = computed(() =>
    props.kosList.filter(k =>
        k.nama.toLowerCase().includes(search.value.toLowerCase()) ||
        k.alamat.toLowerCase().includes(search.value.toLowerCase())
    )
)

function toggleMenu(id) {
    openMenuId.value = openMenuId.value === id ? null : id
}

function closeMenu() {
    openMenuId.value = null
}

function statusColor(status) {
    return {
        terisi:      'bg-blue-100 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400',
        kosong:      'bg-emerald-100 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400',
        maintenance: 'bg-amber-100 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400',
    }[status] ?? 'bg-gray-100 text-gray-600'
}

const totalStats = computed(() => ({
    totalKos:    filtered.value.length,
    totalKamar:  filtered.value.reduce((s, k) => s + k.jumlah_kamar, 0),
    totalTerisi: filtered.value.reduce((s, k) => s + k.terisi, 0),
    totalKosong: filtered.value.reduce((s, k) => s + k.kosong, 0),
}))
</script>

<template>
    <Head title="Data Kos — KosOps" />
    <AppLayout @click="closeMenu">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Data Kos</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kelola semua properti kos yang Anda miliki
                </p>
            </div>
            <button
                id="btn-tambah-kos"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:from-violet-700 hover:to-indigo-700 active:scale-95 transition-all duration-200"
            >
                <Plus class="w-4 h-4" />
                Tambah Kos
            </button>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 shadow-sm">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ totalStats.totalKos }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Total Kos</p>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 shadow-sm">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ totalStats.totalKamar }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Total Kamar</p>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 shadow-sm">
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ totalStats.totalTerisi }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Kamar Terisi</p>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 shadow-sm">
                <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ totalStats.totalKosong }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Kamar Tersedia</p>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-5">
            <div class="relative flex-1 max-w-xs">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    id="input-search-kos"
                    type="text"
                    placeholder="Cari nama atau alamat kos..."
                    class="w-full pl-9 pr-4 py-2.5 text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-violet-500 transition"
                />
            </div>
            <!-- View Toggle -->
            <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl">
                <button
                    @click="viewMode = 'grid'"
                    :class="['p-2 rounded-lg transition-colors', viewMode === 'grid' ? 'bg-white dark:bg-gray-700 text-violet-600 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700']"
                    title="Grid view"
                >
                    <LayoutGrid class="w-4 h-4" />
                </button>
                <button
                    @click="viewMode = 'table'"
                    :class="['p-2 rounded-lg transition-colors', viewMode === 'table' ? 'bg-white dark:bg-gray-700 text-violet-600 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700']"
                    title="Table view"
                >
                    <List class="w-4 h-4" />
                </button>
            </div>
        </div>

        <!-- ── GRID VIEW ─────────────────────────────────────────────────────── -->
        <div v-if="viewMode === 'grid'">
            <div v-if="filtered.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="kos in filtered"
                    :key="kos.id"
                    class="relative bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5 hover:shadow-lg dark:hover:shadow-gray-900/60 transition-all duration-200 group"
                >
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-500 flex items-center justify-center shadow-md shadow-violet-500/30 flex-shrink-0">
                            <Building2 class="w-6 h-6 text-white" />
                        </div>
                        <!-- Action Menu -->
                        <div class="relative">
                            <button
                                @click.stop="toggleMenu(kos.id)"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
                            >
                                <MoreVertical class="w-4 h-4" />
                            </button>
                            <div
                                v-if="openMenuId === kos.id"
                                class="absolute right-0 top-8 z-30 w-40 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-xl py-1"
                            >
                                <button class="flex items-center gap-2 w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <Eye class="w-3.5 h-3.5 text-blue-500" /> Detail
                                </button>
                                <button class="flex items-center gap-2 w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <Pencil class="w-3.5 h-3.5 text-amber-500" /> Edit
                                </button>
                                <button class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                                    <Trash2 class="w-3.5 h-3.5" /> Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <h3 class="font-bold text-gray-900 dark:text-white mb-1 truncate">{{ kos.nama }}</h3>
                    <p class="flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 mb-4 truncate">
                        <MapPin class="w-3.5 h-3.5 flex-shrink-0" /> {{ kos.alamat }}
                    </p>

                    <!-- Room Stats -->
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800 flex-wrap">
                        <div class="flex items-center gap-1.5 text-sm">
                            <BedDouble class="w-4 h-4 text-violet-500 flex-shrink-0" />
                            <span class="font-semibold text-gray-700 dark:text-gray-300">{{ kos.jumlah_kamar }}</span>
                            <span class="text-gray-400">total</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-sm">
                            <Users class="w-4 h-4 text-blue-500 flex-shrink-0" />
                            <span class="font-semibold text-gray-700 dark:text-gray-300">{{ kos.terisi }}</span>
                            <span class="text-gray-400">terisi</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-sm" v-if="kos.maintenance > 0">
                            <Wrench class="w-4 h-4 text-amber-500 flex-shrink-0" />
                            <span class="font-semibold text-amber-600 dark:text-amber-400">{{ kos.maintenance }}</span>
                        </div>
                    </div>

                    <!-- Occupancy bar -->
                    <div class="mt-3">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Okupansi</span>
                            <span class="text-xs font-bold text-violet-600 dark:text-violet-400">{{ kos.okupansi }}%</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                            <div
                                class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full transition-all duration-700"
                                :style="{ width: kos.okupansi + '%' }"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty state (grid) -->
            <div v-else class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 py-20 text-center">
                <div class="w-16 h-16 rounded-2xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center mx-auto mb-4">
                    <Building2 class="w-8 h-8 text-violet-500" />
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-2">
                    {{ search ? 'Kos tidak ditemukan' : 'Belum ada data kos' }}
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                    {{ search ? 'Coba kata kunci lain' : 'Tambahkan kos pertama Anda untuk memulai' }}
                </p>
                <button v-if="!search" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-violet-500/30 hover:from-violet-700 hover:to-indigo-700 transition-all">
                    <Plus class="w-4 h-4" /> Tambah Kos Pertama
                </button>
            </div>
        </div>

        <!-- ── TABLE VIEW ────────────────────────────────────────────────────── -->
        <div v-else class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3.5 text-left font-semibold">Nama Kos</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Alamat</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Kamar</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Terisi</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Tersedia</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Okupansi</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <tr
                            v-for="kos in filtered"
                            :key="kos.id"
                            class="hover:bg-gray-50 dark:hover:bg-gray-800/40 transition-colors"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-indigo-500 flex items-center justify-center flex-shrink-0">
                                        <Building2 class="w-4 h-4 text-white" />
                                    </div>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ kos.nama }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 max-w-[200px] truncate">
                                <div class="flex items-center gap-1">
                                    <MapPin class="w-3.5 h-3.5 flex-shrink-0" />
                                    {{ kos.alamat }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-gray-700 dark:text-gray-300">
                                {{ kos.jumlah_kamar }}
                            </td>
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
                                <div class="flex items-center gap-2 min-w-[100px]">
                                    <div class="flex-1 h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-gradient-to-r from-violet-500 to-indigo-500 rounded-full transition-all duration-700"
                                            :style="{ width: kos.okupansi + '%' }"
                                        />
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 dark:text-gray-300 min-w-[36px] text-right">
                                        {{ kos.okupansi }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button class="p-1.5 text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10 rounded-lg transition-colors" title="Detail">
                                        <Eye class="w-4 h-4" />
                                    </button>
                                    <button class="p-1.5 text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 rounded-lg transition-colors" title="Edit">
                                        <Pencil class="w-4 h-4" />
                                    </button>
                                    <button class="p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors" title="Hapus">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty row -->
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="px-6 py-16 text-center">
                                <Building2 class="w-10 h-10 mx-auto mb-3 text-gray-300 dark:text-gray-600" />
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ search ? 'Tidak ada kos yang cocok dengan pencarian' : 'Belum ada data kos' }}
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </AppLayout>
</template>
