<script setup>
import { ref, onMounted } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Building2, Mail, Lock, Eye, EyeOff, ArrowRight, Moon, Sun } from 'lucide-vue-next'

defineProps({
    canResetPassword: Boolean,
    status: String,
})

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const showPassword = ref(false)
const isDark = ref(false)

onMounted(() => {
    isDark.value = localStorage.getItem('financekos-theme') === 'dark'
    document.documentElement.classList.toggle('dark', isDark.value)
})

const toggleDark = () => {
    isDark.value = !isDark.value
    localStorage.setItem('financekos-theme', isDark.value ? 'dark' : 'light')
    document.documentElement.classList.toggle('dark', isDark.value)
}

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <Head title="Login — FinanceKos" />

    <!-- Full-screen background -->
    <div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-slate-900 transition-colors duration-300 relative px-4 sm:px-6 lg:px-8">
        
        <!-- Dark mode toggle button top right -->
        <button @click="toggleDark"
            class="absolute top-6 right-6 p-2.5 rounded-xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 shadow-sm transition-all z-10">
            <Sun v-if="isDark" class="w-5 h-5" />
            <Moon v-else class="w-5 h-5" />
        </button>

        <!-- Centered Login Card -->
        <div class="w-full max-w-md bg-white dark:bg-slate-800 shadow-2xl rounded-2xl p-8 relative z-10 border border-gray-100 dark:border-slate-700/50">
            
            <div class="flex flex-col items-center mb-8">
                <img src="/images/logo_kosops.png" alt="KosOps Logo" class="h-24 w-auto mb-4 drop-shadow-md" />
                
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Kos<span class="text-indigo-600 dark:text-indigo-400">Ops</span></h1>
                
                <p class="text-sm text-gray-500 dark:text-slate-400 text-center">
                    Welcome back, please log in to your account.
                </p>
            </div>

            <!-- Status message -->
            <div v-if="status" class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-400 text-sm font-medium text-center">
                {{ status }}
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1.5">
                        Email Address
                    </label>
                    <div class="relative">
                        <Mail class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 dark:text-slate-500 pointer-events-none" />
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@gmail.com"
                            :class="[
                                'w-full pl-11 pr-4 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none',
                                'bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500',
                                form.errors.email
                                    ? 'border-red-500 dark:border-red-500 focus:ring-2 focus:ring-red-500/50'
                                    : 'border-gray-300 dark:border-slate-700 focus:border-indigo-500 dark:focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/50'
                            ]"
                        />
                    </div>
                    <p v-if="form.errors.email" class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ form.errors.email }}</p>
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-slate-300">
                            Password
                        </label>
                        <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                            Forgot password?
                        </Link>
                    </div>
                    <div class="relative">
                        <Lock class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 dark:text-slate-500 pointer-events-none" />
                        <input
                            id="password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            :class="[
                                'w-full pl-11 pr-11 py-2.5 rounded-xl border text-sm transition-all duration-200 outline-none',
                                'bg-white dark:bg-slate-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500',
                                form.errors.password
                                    ? 'border-red-500 dark:border-red-500 focus:ring-2 focus:ring-red-500/50'
                                    : 'border-gray-300 dark:border-slate-700 focus:border-indigo-500 dark:focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/50'
                            ]"
                        />
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-slate-500 hover:text-gray-600 dark:hover:text-slate-300 transition-colors">
                            <EyeOff v-if="showPassword" class="w-5 h-5" />
                            <Eye v-else class="w-5 h-5" />
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ form.errors.password }}</p>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input
                        id="remember"
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 dark:border-slate-700 text-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-500 dark:bg-slate-900 dark:checked:bg-indigo-600 transition-colors"
                    />
                    <label for="remember" class="ml-2 block text-sm text-gray-700 dark:text-slate-300 select-none cursor-pointer">
                        Remember me
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    :disabled="form.processing"
                    class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-white font-medium text-sm transition-all duration-200 bg-gradient-to-r from-indigo-600 to-purple-600 hover:opacity-90 shadow-md shadow-indigo-500/25 disabled:opacity-70 disabled:cursor-not-allowed group"
                >
                    <span v-if="form.processing" class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                    <span v-else>Sign In</span>
                    <ArrowRight v-if="!form.processing" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-gray-500 dark:text-slate-500">
                © {{ new Date().getFullYear() }} FinanceKos. All rights reserved.
            </p>
        </div>
    </div>
</template>
