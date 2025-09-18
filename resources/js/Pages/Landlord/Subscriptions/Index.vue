<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Subscription Plans</h1>
                    <p class="text-slate-500 mt-1">Manage pricing plans and subscription features</p>
                </div>
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6 space-y-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Total Plans</p>
                            <p class="text-2xl font-bold text-slate-800">{{ plans.length }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color-10)">
                            <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Active Plans</p>
                            <p class="text-2xl font-bold text-slate-800">{{ activePlansCount }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-green-100">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Popular Plans</p>
                            <p class="text-2xl font-bold text-slate-800">{{ popularPlansCount }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-yellow-100">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium">Total Subscribers</p>
                            <p class="text-2xl font-bold text-slate-800">{{ totalSubscribers }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-blue-100">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plans Directory -->
            <div class="space-y-6">
                <!-- Add Button and View Controls -->
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-800">Subscription Plans</h3>
                    <div class="flex items-center space-x-3">
                        <!-- Add New Plan Button -->
                        <Link 
                            :href="route('landlord.subscriptions.create')"
                            class="p-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                            title="Add New Plan"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </Link>
                    </div>
                </div>

                <!-- Plans Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                <div 
                    v-for="plan in plans" 
                    :key="plan.id"
                    class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300"
                    :class="{ 'ring-2 ring-yellow-400': plan.is_popular }"
                >
                    <!-- Popular Badge -->
                    <div v-if="plan.is_popular" class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-center py-2 text-sm font-semibold">
                        Most Popular
                    </div>

                    <div class="p-8">
                        <!-- Plan Header -->
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ plan.name }}</h3>
                            <p class="text-slate-500 text-sm mb-4">{{ plan.description }}</p>
                            <div class="flex items-center justify-center space-x-2">
                                <span class="text-4xl font-bold text-slate-800">${{ plan.price }}</span>
                                <span class="text-slate-500">/{{ plan.billing_cycle }}</span>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="space-y-4 mb-8">
                            <div v-for="feature in plan.features" :key="feature" class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-slate-600 text-sm">{{ feature }}</span>
                            </div>
                        </div>

                        <!-- Limits -->
                        <div class="space-y-3 mb-8 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Max Users:</span>
                                <span class="font-semibold text-slate-700">{{ plan.max_users === -1 ? 'Unlimited' : plan.max_users }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Storage:</span>
                                <span class="font-semibold text-slate-700">{{ plan.max_storage_mb === -1 ? 'Unlimited' : plan.max_storage_mb + ' MB' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">API Calls:</span>
                                <span class="font-semibold text-slate-700">{{ plan.max_api_calls === -1 ? 'Unlimited' : plan.max_api_calls.toLocaleString() }}</span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="flex items-center justify-center mb-6">
                            <span 
                                class="px-3 py-1 rounded-full text-xs font-semibold"
                                :class="plan.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                            >
                                {{ plan.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <!-- Subscribers Count -->
                        <div class="text-center mb-6">
                            <p class="text-slate-500 text-sm">{{ plan.tenants_count }} subscribers</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex space-x-3">
                            <Link 
                                :href="route('landlord.subscriptions.show', plan.id)"
                                class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors duration-200 text-sm font-medium text-center"
                            >
                                View
                            </Link>
                            <Link 
                                :href="route('landlord.subscriptions.edit', plan.id)"
                                class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors duration-200 text-sm font-medium text-center"
                            >
                                Edit
                            </Link>
                            <button 
                                @click="deletePlan(plan)"
                                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 text-sm font-medium"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="plans.length === 0" class="text-center py-16">
                <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: var(--primary-color-10)">
                    <svg class="w-12 h-12" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">No subscription plans yet</h3>
                <p class="text-slate-500 mb-6">Create your first subscription plan to start managing pricing</p>
                <Link 
                    :href="route('landlord.subscriptions.create')"
                    class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl"
                >
                    Create First Plan
                </Link>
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
                        Are you sure you want to delete <strong>{{ planToDelete?.name }}</strong>? 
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
    plans: {
        type: Array,
        default: () => []
    }
});

// Reactive state
const showDeleteModal = ref(false);
const isDeleting = ref(false);
const planToDelete = ref(null);

// Computed properties
const activePlansCount = computed(() => props.plans.filter(plan => plan.is_active).length);
const popularPlansCount = computed(() => props.plans.filter(plan => plan.is_popular).length);
const totalSubscribers = computed(() => props.plans.reduce((total, plan) => total + (plan.tenants_count || 0), 0));

// Methods
const deletePlan = (plan) => {
    planToDelete.value = plan;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (!planToDelete.value) return;
    
    isDeleting.value = true;
    
    router.delete(route('landlord.delete-subscription-plan', planToDelete.value.id), {
        onSuccess: () => {
            showDeleteModal.value = false;
            planToDelete.value = null;
            isDeleting.value = false;
        },
        onError: () => {
            isDeleting.value = false;
        }
    });
};
</script>
