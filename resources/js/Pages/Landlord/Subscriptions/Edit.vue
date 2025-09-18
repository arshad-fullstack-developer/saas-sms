<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link 
                        :href="route('landlord.subscriptions.show', plan.id)"
                        class="w-10 h-10 rounded-xl flex items-center justify-center hover:bg-slate-100 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Edit {{ plan.name }}</h1>
                        <p class="text-slate-500 mt-1">Update subscription plan details</p>
                    </div>
                </div>
            </div>
        </template>

        <div class="max-w-4xl mx-auto px-6">
            <form @submit.prevent="submitForm" class="space-y-8">
                <!-- Basic Information -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Basic Information</span>
                        </h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Plan Name -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Plan Name *</label>
                                <input 
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="e.g., Basic Plan"
                                    required
                                />
                                <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
                            </div>

                            <!-- Slug -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Slug *</label>
                                <input 
                                    v-model="form.slug"
                                    type="text"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="e.g., basic-plan"
                                    required
                                />
                                <p v-if="errors.slug" class="text-red-500 text-sm mt-1">{{ errors.slug }}</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                            <textarea 
                                v-model="form.description"
                                rows="3"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                placeholder="Describe what this plan includes..."
                            ></textarea>
                            <p v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                            <span>Pricing</span>
                        </h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Price ($) *</label>
                                <input 
                                    v-model="form.price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="29.99"
                                    required
                                />
                                <p v-if="errors.price" class="text-red-500 text-sm mt-1">{{ errors.price }}</p>
                            </div>

                            <!-- Billing Cycle -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Billing Cycle *</label>
                                <select 
                                    v-model="form.billing_cycle"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    required
                                >
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                                <p v-if="errors.billing_cycle" class="text-red-500 text-sm mt-1">{{ errors.billing_cycle }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Features</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div v-for="(feature, index) in form.features" :key="index" class="flex items-center space-x-3">
                                <input 
                                    v-model="form.features[index]"
                                    type="text"
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    :placeholder="`Feature ${index + 1}`"
                                />
                                <button 
                                    type="button"
                                    @click="removeFeature(index)"
                                    :disabled="form.features.length === 1"
                                    class="w-10 h-10 rounded-xl flex items-center justify-center text-red-600 hover:bg-red-50 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                            <button 
                                type="button"
                                @click="addFeature"
                                class="w-full py-3 border-2 border-dashed border-slate-300 rounded-xl text-slate-500 hover:border-slate-400 hover:text-slate-600 transition-colors duration-200 flex items-center justify-center space-x-2"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                <span>Add Feature</span>
                            </button>
                        </div>
                        <p v-if="errors.features" class="text-red-500 text-sm mt-2">{{ errors.features }}</p>
                    </div>
                </div>

                <!-- Limits -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Plan Limits</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Max Users</label>
                                <input 
                                    v-model="form.max_users"
                                    type="number"
                                    min="-1"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="-1 for unlimited"
                                />
                                <p class="text-slate-500 text-xs mt-1">Use -1 for unlimited</p>
                                <p v-if="errors.max_users" class="text-red-500 text-sm mt-1">{{ errors.max_users }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Max Storage (MB)</label>
                                <input 
                                    v-model="form.max_storage_mb"
                                    type="number"
                                    min="-1"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="-1 for unlimited"
                                />
                                <p class="text-slate-500 text-xs mt-1">Use -1 for unlimited</p>
                                <p v-if="errors.max_storage_mb" class="text-red-500 text-sm mt-1">{{ errors.max_storage_mb }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Max API Calls</label>
                                <input 
                                    v-model="form.max_api_calls"
                                    type="number"
                                    min="-1"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-transparent form-input-primary"
                                    placeholder="-1 for unlimited"
                                />
                                <p class="text-slate-500 text-xs mt-1">Use -1 for unlimited</p>
                                <p v-if="errors.max_api_calls" class="text-red-500 text-sm mt-1">{{ errors.max_api_calls }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Options -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Plan Options</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center space-x-8">
                            <label class="flex items-center space-x-3">
                                <input 
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="w-5 h-5 text-purple-600 border-slate-300 rounded focus:ring-purple-500"
                                />
                                <div>
                                    <span class="text-sm font-semibold text-slate-700">Active Plan</span>
                                    <p class="text-xs text-slate-500">Make this plan available for selection</p>
                                </div>
                            </label>

                            <label class="flex items-center space-x-3">
                                <input 
                                    v-model="form.is_popular"
                                    type="checkbox"
                                    class="w-5 h-5 text-purple-600 border-slate-300 rounded focus:ring-purple-500"
                                />
                                <div>
                                    <span class="text-sm font-semibold text-slate-700">Popular Plan</span>
                                    <p class="text-xs text-slate-500">Highlight this plan as most popular</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pb-8">
                    <Link 
                        :href="route('landlord.subscriptions.show', plan.id)"
                        class="px-6 py-3 border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition-colors duration-200 font-medium"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit"
                        :disabled="isSubmitting"
                        class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all duration-300 font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2"
                    >
                        <svg v-if="isSubmitting" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>{{ isSubmitting ? 'Updating...' : 'Update Plan' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    plan: {
        type: Object,
        required: true
    }
});

// Reactive state
const isSubmitting = ref(false);
const errors = ref({});

// Form data
const form = reactive({
    name: '',
    slug: '',
    description: '',
    price: '',
    billing_cycle: 'monthly',
    features: [''],
    max_users: -1,
    max_storage_mb: -1,
    max_api_calls: -1,
    is_active: true,
    is_popular: false
});

// Initialize form with plan data
onMounted(() => {
    form.name = props.plan.name || '';
    form.slug = props.plan.slug || '';
    form.description = props.plan.description || '';
    form.price = props.plan.price || '';
    form.billing_cycle = props.plan.billing_cycle || 'monthly';
    form.features = props.plan.features && props.plan.features.length > 0 ? [...props.plan.features] : [''];
    form.max_users = props.plan.max_users || -1;
    form.max_storage_mb = props.plan.max_storage_mb || -1;
    form.max_api_calls = props.plan.max_api_calls || -1;
    form.is_active = props.plan.is_active || false;
    form.is_popular = props.plan.is_popular || false;
});

// Methods
const addFeature = () => {
    form.features.push('');
};

const removeFeature = (index) => {
    if (form.features.length > 1) {
        form.features.splice(index, 1);
    }
};

const submitForm = () => {
    isSubmitting.value = true;
    errors.value = {};
    
    // Filter out empty features
    const filteredFeatures = form.features.filter(feature => feature.trim() !== '');
    
    const formData = {
        ...form,
        features: filteredFeatures
    };
    
    router.put(route('landlord.update-subscription-plan', props.plan.id), formData, {
        onSuccess: () => {
            router.visit(route('landlord.subscriptions.show', props.plan.id));
        },
        onError: (error) => {
            errors.value = error;
            isSubmitting.value = false;
        }
    });
};
</script>

