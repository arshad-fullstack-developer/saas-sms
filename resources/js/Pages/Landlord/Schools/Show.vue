<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link :href="route('landlord.schools.index')" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-700">{{ school.name }}</h1>
                        <p class="text-slate-500">{{ school.domain }}.schoolsaas.com</p>
                    </div>
                </div>
          
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- School Information -->
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-slate-800">School Information</h3>
                                <button 
                                    @click="editing = !editing"
                                    class="px-4 py-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors"
                                >
                                    {{ editing ? 'Cancel' : 'Edit' }}
                                </button>
                            </div>

                            <form v-if="editing" @submit.prevent="updateSchool" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">School Name</label>
                                        <input 
                                            v-model="form.name" 
                                            type="text" 
                                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:border-transparent transition-all duration-200"
                                            style="focus:ring-color: var(--primary-color-20);"
                                            required
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Domain</label>
                                        <input 
                                            v-model="form.domain" 
                                            type="text" 
                                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:border-transparent transition-all duration-200"
                                            style="focus:ring-color: var(--primary-color-20);"
                                            required
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                                        <input 
                                            v-model="form.email" 
                                            type="email" 
                                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-transparent focus:border-transparent transition-all duration-200"
style="focus:ring-color: var(--primary-color-20); focus:border-color: var(--primary-color);"
                                        >
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                        <select 
                                            v-model="form.subscription_status" 
                                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-transparent focus:border-transparent transition-all duration-200"
style="focus:ring-color: var(--primary-color-20); focus:border-color: var(--primary-color);"
                                        >
                                            <option value="trial">Trial</option>
                                            <option value="active">Active</option>
                                            <option value="suspended">Suspended</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Plan</label>
                                        <input 
                                            v-model="form.plan" 
                                            type="text" 
                                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-transparent focus:border-transparent transition-all duration-200"
style="focus:ring-color: var(--primary-color-20); focus:border-color: var(--primary-color);"
                                        >
                                    </div>
                                </div>
                                
                                <div class="flex justify-end space-x-3">
                                    <button 
                                        type="button" 
                                        @click="editing = false"
                                        class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
                                    >
                                        Cancel
                                    </button>
                                    <button 
                                        type="submit" 
                                        class="px-4 py-2 text-white rounded-lg transition-colors"
                                        style="background-color: var(--primary-color)"
                                        :disabled="processing"
                                    >
                                        {{ processing ? 'Saving...' : 'Save Changes' }}
                                    </button>
                                </div>
                            </form>

                            <div v-else class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">School Name</label>
                                        <p class="text-slate-800 font-medium">{{ school.name }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Domain</label>
                                        <p class="text-slate-800 font-medium">{{ school.domain }}.schoolsaas.com</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Email</label>
                                        <p class="text-slate-800 font-medium">{{ school.email || 'Not provided' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Status</label>
                                        <span :class="[
                                            'px-3 py-1 text-xs font-semibold rounded-full',
                                            getStatusClass(school.subscription_status)
                                        ]">
                                            {{ school.subscription_status || 'trial' }}
                                        </span>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Plan</label>
                                        <p class="text-slate-800 font-medium">{{ school.plan || 'Free Plan' }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Created</label>
                                        <p class="text-slate-800 font-medium">{{ formatDate(school.created_at) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users -->
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6">
                            <h3 class="text-lg font-bold text-slate-800 mb-6">Users ({{ school.users?.length || 0 }})</h3>
                            
                            <div v-if="school.users && school.users.length > 0" class="space-y-4">
                                <div v-for="user in school.users" :key="user.id" class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-blue-600 font-bold text-sm">{{ user.name.charAt(0) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-slate-800">{{ user.name }}</h4>
                                            <p class="text-sm text-slate-500">{{ user.email }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm text-slate-500">{{ formatDate(user.created_at) }}</span>
                                        <p class="text-xs text-slate-400">{{ user.roles?.map(r => r.name).join(', ') || 'User' }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div v-else class="text-center py-8">
                                <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <p class="text-slate-500">No users found</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Quick Stats -->
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6">
                            <h3 class="text-lg font-bold text-slate-800 mb-6">Quick Stats</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600">Total Users</span>
                                    <span class="font-semibold text-slate-800">{{ school.users?.length || 0 }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600">Billing Invoices</span>
                                    <span class="font-semibold text-slate-800">{{ school.billing_invoices?.length || 0 }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600">Payment Methods</span>
                                    <span class="font-semibold text-slate-800">{{ school.payment_methods?.length || 0 }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600">Last Login</span>
                                    <span class="font-semibold text-slate-800">{{ school.updated_at ? formatDate(school.updated_at) : 'Never' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6">
                            <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Activity</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                                    <div>
                                        <p class="text-sm text-slate-800">School created</p>
                                        <p class="text-xs text-slate-500">{{ formatDate(school.created_at) }}</p>
                                    </div>
                                </div>
                                
                                <div v-if="school.updated_at !== school.created_at" class="flex items-start space-x-3">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                    <div>
                                        <p class="text-sm text-slate-800">Last updated</p>
                                        <p class="text-xs text-slate-500">{{ formatDate(school.updated_at) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    school: Object,
});

const editing = ref(false);
const processing = ref(false);

const form = useForm({
    name: props.school.name,
    domain: props.school.domain,
    email: props.school.email,
    subscription_status: props.school.subscription_status || 'trial',
    plan: props.school.plan,
});

// Helper functions
const getStatusClass = (status) => {
    switch (status) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'trial':
            return 'bg-yellow-100 text-yellow-800';
        case 'suspended':
            return 'bg-red-100 text-red-800';
        case 'cancelled':
            return 'bg-gray-100 text-gray-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const updateSchool = () => {
    processing.value = true;
    form.put(route('landlord.schools.update', props.school.id), {
        onSuccess: () => {
            editing.value = false;
            processing.value = false;
        },
        onError: () => {
            processing.value = false;
        }
    });
};

const suspendSchool = () => {
    if (confirm('Are you sure you want to suspend this school?')) {
        router.post(route('landlord.schools.suspend', props.school.id), {}, {
            onSuccess: () => {
                // Success handled by Inertia
            }
        });
    }
};

const activateSchool = () => {
    if (confirm('Are you sure you want to activate this school?')) {
        router.post(route('landlord.schools.activate', props.school.id), {}, {
            onSuccess: () => {
                // Success handled by Inertia
            }
        });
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

