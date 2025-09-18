<template>
    <div class="min-h-screen flex items-center justify-center" style="background-color: var(--background-color-light)">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
        </div>

        <div class="relative w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-800">App Admin Login</h1>
                <p class="text-slate-500 mt-2">Sign in to manage your SaaS platform</p>
            </div>

            <!-- Login Form -->
            <div class="card bg-white border border-slate-200 shadow-xl rounded-2xl">
                <div class="card-body p-8">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                            <input 
                                v-model="form.email" 
                                type="email" 
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': form.errors.email }"
                                placeholder="admin@schoolsaas.com"
                                required
                            >
                            <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                            <input 
                                v-model="form.password" 
                                type="password" 
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': form.errors.password }"
                                placeholder="Enter your password"
                                required
                            >
                            <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input 
                                    v-model="form.remember" 
                                    type="checkbox" 
                                    class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500"
                                >
                                <span class="ml-2 text-sm text-slate-600">Remember me</span>
                            </label>
                        </div>

                        <button 
                            type="submit" 
                            class="w-full py-3 px-4 text-white rounded-xl font-semibold transition-colors"
                            style="background-color: var(--primary-color)"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Signing in...' : 'Sign In' }}
                        </button>
                    </form>

                    <!-- Demo Credentials -->
                    <div class="mt-6 p-4 bg-slate-50 rounded-xl">
                        <h4 class="text-sm font-semibold text-slate-700 mb-2">Demo Credentials:</h4>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><strong>Email:</strong> admin@schoolsaas.com</p>
                            <p><strong>Password:</strong> admin123</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('landlord.login.post'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<style scoped>
.card {
    transition: all 0.3s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}
</style>