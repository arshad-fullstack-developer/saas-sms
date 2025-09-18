<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-700">App Admin Dashboard</h1>
                    <p class="text-slate-500">Manage your SaaS platform and schools</p>
                </div>
            </div>
        </template>

        <div class="space-y-8 max-w-7xl mx-auto px-6">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl hover:shadow-xl transition-all duration-300">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Total Schools</p>
                                <p class="text-3xl font-bold text-slate-800">{{ stats?.total_schools || 0 }}</p>
                                <p class="text-xs text-green-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ stats?.growth_rate || 0 }}% this month
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color-10)">
                                <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl hover:shadow-xl transition-all duration-300">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Active Schools</p>
                                <p class="text-3xl font-bold text-slate-800">{{ stats?.active_schools || 0 }}</p>
                                <p class="text-xs text-blue-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ stats?.trial_schools || 0 }} on trial
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-green-100">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl hover:shadow-xl transition-all duration-300">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Total Revenue</p>
                                <p class="text-3xl font-bold text-slate-800">${{ stats?.total_revenue || '0.00' }}</p>
                                <p class="text-xs text-green-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    ${{ stats?.monthly_revenue || '0.00' }} this month
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-blue-100">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl hover:shadow-xl transition-all duration-300">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Total Users</p>
                                <p class="text-3xl font-bold text-slate-800">{{ stats?.total_users || 0 }}</p>
                                <p class="text-xs text-purple-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ stats?.active_users || 0 }} active
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-purple-100">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Trial Schools</p>
                                <p class="text-2xl font-bold text-slate-800">{{ stats?.trial_schools || 0 }}</p>
                                <p class="text-xs text-yellow-600 mt-1">Currently on trial</p>
                            </div>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-yellow-100">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Suspended Schools</p>
                                <p class="text-2xl font-bold text-slate-800">{{ stats?.suspended_schools || 0 }}</p>
                                <p class="text-xs text-red-600 mt-1">Need attention</p>
                            </div>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-red-100">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Active Subscriptions</p>
                                <p class="text-2xl font-bold text-slate-800">{{ stats?.active_subscriptions || 0 }}</p>
                                <p class="text-xs text-green-600 mt-1">Currently active</p>
                            </div>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-green-100">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plan Distribution Chart -->
            <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                <div class="card-body p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">Subscription Plan Distribution</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div v-for="(count, plan) in stats?.plan_distribution" :key="plan" class="text-center">
                            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" :class="getPlanColor(plan)">
                                <span class="text-2xl font-bold text-white">{{ count }}</span>
                            </div>
                            <h4 class="text-lg font-semibold text-slate-800 capitalize">{{ plan }} Plan</h4>
                            <p class="text-sm text-slate-600">{{ count }} schools</p>
                        </div>
                        
                        <!-- Empty state if no plan data -->
                        <div v-if="!stats?.plan_distribution || Object.keys(stats.plan_distribution).length === 0" class="col-span-full text-center py-8">
                            <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <p class="text-slate-500 text-sm">No subscription data available</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <Link 
                                :href="route('landlord.schools.index')"
                                class="p-4 text-center rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition-colors"
                            >
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2" style="background-color: var(--primary-color-10)">
                                    <svg class="w-4 h-4" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-slate-700">Manage Schools</span>
                            </Link>

                            <Link 
                                href="#"
                                class="p-4 text-center rounded-xl border border-slate-200 hover:border-green-300 hover:bg-green-50 transition-colors"
                            >
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2 bg-green-100">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-slate-700">Billing</span>
                            </Link>

                            <Link 
                                href="#"
                                class="p-4 text-center rounded-xl border border-slate-200 hover:border-purple-300 hover:bg-purple-50 transition-colors"
                            >
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2 bg-purple-100">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-slate-700">Settings</span>
                            </Link>

                            <Link 
                                href="#"
                                class="p-4 text-center rounded-xl border border-slate-200 hover:border-orange-300 hover:bg-orange-50 transition-colors"
                            >
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2 bg-orange-100">
                                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-slate-700">Analytics</span>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Recent Activity</h3>
                        <div class="space-y-4">
                            <!-- Recent Schools -->
                            <div v-for="school in recentSchools?.slice(0, 3)" :key="'school-' + school.id" class="flex items-center space-x-3 p-3 rounded-lg bg-slate-50">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center bg-green-100">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-700">{{ school.name }} registered</p>
                                    <p class="text-xs text-slate-500">{{ formatTimeAgo(school.created_at) }}</p>
                                </div>
                                <span :class="[
                                    'px-2 py-1 text-xs font-semibold rounded-full',
                                    getStatusClass(school.subscription_status)
                                ]">
                                    {{ school.subscription_status }}
                                </span>
                            </div>

                            <!-- Recent Invoices -->
                            <div v-for="invoice in recentInvoices?.slice(0, 2)" :key="'invoice-' + invoice.id" class="flex items-center space-x-3 p-3 rounded-lg bg-slate-50">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center bg-blue-100">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-700">Payment {{ invoice.status === 'paid' ? 'received' : 'pending' }} - ${{ invoice.amount }}</p>
                                    <p class="text-xs text-slate-500">{{ invoice.tenant?.name || 'Unknown School' }} • {{ formatTimeAgo(invoice.created_at) }}</p>
                                </div>
                                <span :class="[
                                    'px-2 py-1 text-xs font-semibold rounded-full',
                                    invoice.status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                                ]">
                                    {{ invoice.status }}
                                </span>
                            </div>

                            <!-- Empty state if no recent activity -->
                            <div v-if="(!recentSchools || recentSchools.length === 0) && (!recentInvoices || recentInvoices.length === 0)" class="text-center py-8">
                                <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <p class="text-slate-500 text-sm">No recent activity</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_schools: 0,
            active_schools: 0,
            total_revenue: 0,
            growth_rate: 0,
            trial_schools: 0,
            suspended_schools: 0,
            total_users: 0,
            active_users: 0,
            monthly_revenue: 0,
            active_subscriptions: 0,
        })
    },
    recentSchools: {
        type: Array,
        default: () => []
    },
    recentInvoices: {
        type: Array,
        default: () => []
    },
    subscriptionPlans: {
        type: Array,
        default: () => []
    }
});

// Helper functions
const formatTimeAgo = (date) => {
    if (!date) return 'Unknown';
    
    const now = new Date();
    const past = new Date(date);
    const diffInSeconds = Math.floor((now - past) / 1000);
    
    if (diffInSeconds < 60) return 'Just now';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
    if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)} days ago`;
    if (diffInSeconds < 31536000) return `${Math.floor(diffInSeconds / 2592000)} months ago`;
    return `${Math.floor(diffInSeconds / 31536000)} years ago`;
};

const getStatusClass = (status) => {
    switch (status) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'inactive':
            return 'bg-yellow-100 text-yellow-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        case 'past_due':
            return 'bg-orange-100 text-orange-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const getPlanColor = (plan) => {
    switch (plan) {
        case 'basic':
            return 'bg-blue-500';
        case 'pro':
            return 'bg-purple-500';
        case 'enterprise':
            return 'bg-green-500';
        default:
            return 'bg-gray-500';
    }
};
</script>

<style scoped>
.card {
    transition: all 0.3s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}
</style>
