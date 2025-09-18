<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link 
                        :href="route('landlord.subscription-plans')"
                        class="w-10 h-10 rounded-xl flex items-center justify-center hover:bg-slate-100 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">{{ plan.name }}</h1>
                        <p class="text-slate-500 mt-1">Subscription Plan Details</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <Link 
                        :href="route('landlord.subscriptions.edit', plan.id)"
                        class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition-colors duration-200 font-medium flex items-center space-x-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit Plan</span>
                    </Link>
                    <button 
                        @click="deletePlan"
                        class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 font-medium flex items-center space-x-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Delete Plan</span>
                    </button>
                </div>
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6 space-y-8">
            <!-- Plan Overview Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-slate-800">{{ plan.name }}</h2>
                                <p class="text-slate-500">{{ plan.description || 'No description provided' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span 
                                class="px-3 py-1 rounded-full text-sm font-semibold"
                                :class="plan.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                            >
                                {{ plan.is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span 
                                v-if="plan.is_popular"
                                class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800"
                            >
                                Popular
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Pricing -->
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--primary-color-10)">
                                <svg class="w-8 h-8" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">Pricing</h3>
                            <div class="text-3xl font-bold text-slate-800 mb-1">${{ plan.price }}</div>
                            <p class="text-slate-500 text-sm">per {{ plan.billing_cycle }}</p>
                            <div class="mt-2 text-xs text-slate-400">
                                Slug: <code class="bg-slate-100 px-2 py-1 rounded">{{ plan.slug }}</code>
                            </div>
                        </div>

                        <!-- Subscribers -->
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4 bg-blue-100">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">Subscribers</h3>
                            <div class="text-3xl font-bold text-slate-800 mb-1">{{ plan.tenants_count || 0 }}</div>
                            <p class="text-slate-500 text-sm">active schools</p>
                        </div>

                        <!-- Revenue -->
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4 bg-green-100">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">Monthly Revenue</h3>
                            <div class="text-3xl font-bold text-slate-800 mb-1">${{ monthlyRevenue }}</div>
                            <p class="text-slate-500 text-sm">estimated</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features and Limits -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Features -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Plan Features</span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <div v-if="plan.features && plan.features.length > 0" class="space-y-3">
                            <div v-for="feature in plan.features" :key="feature" class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-slate-700">{{ feature }}</span>
                            </div>
                        </div>
                        <div v-else class="text-center py-8">
                            <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-slate-500">No features defined</p>
                        </div>
                    </div>
                </div>

                <!-- Limits -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Plan Limits</span>
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-slate-700">Max Users</span>
                            </div>
                            <span class="font-semibold text-slate-800">
                                {{ plan.max_users === -1 ? 'Unlimited' : plan.max_users.toLocaleString() }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                                    </svg>
                                </div>
                                <span class="font-medium text-slate-700">Storage</span>
                            </div>
                            <span class="font-semibold text-slate-800">
                                {{ plan.max_storage_mb === -1 ? 'Unlimited' : (plan.max_storage_mb / 1024).toFixed(1) + ' GB' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-slate-700">API Calls</span>
                            </div>
                            <span class="font-semibold text-slate-800">
                                {{ plan.max_api_calls === -1 ? 'Unlimited' : plan.max_api_calls.toLocaleString() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscribers List -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Schools Using This Plan</span>
                        <span class="text-sm font-normal text-slate-500">({{ plan.tenants_count || 0 }} schools)</span>
                    </h3>
                </div>
                <div class="p-6">
                    <div v-if="plan.tenants && plan.tenants.length > 0" class="space-y-4">
                        <div v-for="tenant in plan.tenants" :key="tenant.id" class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">{{ tenant.name.charAt(0).toUpperCase() }}</span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-800">{{ tenant.name }}</h4>
                                    <p class="text-sm text-slate-500">{{ tenant.domain }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span 
                                    class="px-2 py-1 rounded-full text-xs font-semibold"
                                    :class="{
                                        'bg-green-100 text-green-800': tenant.subscription_status === 'active',
                                        'bg-yellow-100 text-yellow-800': tenant.subscription_status === 'inactive',
                                        'bg-red-100 text-red-800': tenant.subscription_status === 'cancelled'
                                    }"
                                >
                                    {{ tenant.subscription_status }}
                                </span>
                                <Link 
                                    :href="route('landlord.schools.show', tenant.id)"
                                    class="text-purple-600 hover:text-purple-700 text-sm font-medium"
                                >
                                    View Details
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8">
                        <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <p class="text-slate-500">No schools are currently using this plan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">Delete Plan</h3>
                            <p class="text-slate-500 text-sm">This action cannot be undone</p>
                        </div>
                    </div>
                    
                    <p class="text-slate-600 mb-6">
                        Are you sure you want to delete <strong>{{ plan.name }}</strong>? 
                        This will affect all schools using this plan.
                    </p>

                    <div class="flex justify-end space-x-4">
                        <button 
                            @click="showDeleteModal = false"
                            class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors duration-200"
                        >
                            Cancel
                        </button>
                        <button 
                            @click="confirmDelete"
                            :disabled="isDeleting"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2"
                        >
                            <svg v-if="isDeleting" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>{{ isDeleting ? 'Deleting...' : 'Delete Plan' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    plan: {
        type: Object,
        required: true
    }
});

// Reactive state
const showDeleteModal = ref(false);
const isDeleting = ref(false);

// Computed properties
const monthlyRevenue = computed(() => {
    const subscribers = props.plan.tenants_count || 0;
    const price = parseFloat(props.plan.price);
    const cycle = props.plan.billing_cycle;
    
    if (cycle === 'yearly') {
        return (subscribers * price / 12).toFixed(2);
    }
    
    return (subscribers * price).toFixed(2);
});

// Methods
const deletePlan = () => {
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    
    router.delete(route('landlord.delete-subscription-plan', props.plan.id), {
        onSuccess: () => {
            router.visit(route('landlord.subscription-plans'));
        },
        onError: () => {
            isDeleting.value = false;
        }
    });
};
</script>

