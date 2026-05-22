<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import OwnerDashboard from '@/Pages/Dashboard/OwnerDashboard.vue'
import SuperAdminDashboard from '@/Pages/Dashboard/SuperAdminDashboard.vue'
import { Head, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const isSuperAdmin = computed(() =>
    page.props.auth?.user?.roles?.some(r => r.name === 'super_admin')
)

defineProps({
    stats: Object,
    recentPayments: Array,
    chartData: Object,
})
</script>

<template>
    <Head title="Dashboard — FinanceKos" />
    <AppLayout>
        <SuperAdminDashboard v-if="isSuperAdmin" :stats="stats" :chart-data="chartData" />
        <OwnerDashboard v-else :stats="stats" :recent-payments="recentPayments" :chart-data="chartData" />
    </AppLayout>
</template>
