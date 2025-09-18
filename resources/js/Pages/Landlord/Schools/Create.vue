<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <Link :href="route('landlord.schools.index')" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-700">Create New School</h1>
                    <p class="text-slate-500">Add a new school to your platform</p>
                </div>
            </div>
        </template>

        <div class="max-w-5xl mx-auto px-6">
            <form @submit.prevent="createSchool" class="space-y-8">
                <!-- School Information Section -->
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-8">
                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                                <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800">School Information</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-3">School Name *</label>
                                <input 
                                    v-model="form.name" 
                                    type="text" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.name }"
                                    placeholder="Enter school name"
                                    required
                                >
                                <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Domain *</label>
                                <div class="relative">
                                    <input 
                                        v-model="form.domain" 
                                        type="text" 
                                        class="w-full px-4 py-3 pr-32 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                        :class="{ 'border-red-500': form.errors.domain }"
                                        placeholder="school-domain"
                                        required
                                    >
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <span class="text-slate-500 text-sm">.schoolsaas.com</span>
                                    </div>
                                </div>
                                <p v-if="form.errors.domain" class="mt-2 text-sm text-red-600">{{ form.errors.domain }}</p>
                                <p class="mt-2 text-xs text-slate-500">Must be unique and contain only lowercase letters, numbers, and hyphens</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Email *</label>
                                <input 
                                    v-model="form.email" 
                                    type="email" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.email }"
                                    placeholder="contact@school.com"
                                    required
                                >
                                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Phone</label>
                                <input 
                                    v-model="form.phone" 
                                    type="tel" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.phone }"
                                    placeholder="+1 (555) 123-4567"
                                >
                                <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">{{ form.errors.phone }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Status *</label>
                                <select 
                                    v-model="form.subscription_status" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.subscription_status }"
                                    required
                                >
                                    <option value="trial">Trial</option>
                                    <option value="active">Active</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                                <p v-if="form.errors.subscription_status" class="mt-2 text-sm text-red-600">{{ form.errors.subscription_status }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Plan</label>
                                <select 
                                    v-model="form.plan" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.plan }"
                                >
                                    <option value="Free Plan">Free Plan</option>
                                    <option value="Basic Plan">Basic Plan</option>
                                    <option value="Pro Plan">Pro Plan</option>
                                    <option value="Enterprise Plan">Enterprise Plan</option>
                                </select>
                                <p v-if="form.errors.plan" class="mt-2 text-sm text-red-600">{{ form.errors.plan }}</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Address</label>
                            <textarea 
                                v-model="form.address" 
                                rows="3"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                :class="{ 'border-red-500': form.errors.address }"
                                placeholder="Enter school address..."
                            ></textarea>
                            <p v-if="form.errors.address" class="mt-2 text-sm text-red-600">{{ form.errors.address }}</p>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Description</label>
                            <textarea 
                                v-model="form.description" 
                                rows="4"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                :class="{ 'border-red-500': form.errors.description }"
                                placeholder="Enter school description..."
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Admin User Section -->
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-8">
                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-green-100">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800">Admin User</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Admin Name *</label>
                                <input 
                                    v-model="form.admin_name" 
                                    type="text" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.admin_name }"
                                    placeholder="John Doe"
                                    required
                                >
                                <p v-if="form.errors.admin_name" class="mt-2 text-sm text-red-600">{{ form.errors.admin_name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Admin Email *</label>
                                <input 
                                    v-model="form.admin_email" 
                                    type="email" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.admin_email }"
                                    placeholder="admin@school.com"
                                    required
                                >
                                <p v-if="form.errors.admin_email" class="mt-2 text-sm text-red-600">{{ form.errors.admin_email }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Password *</label>
                                <input 
                                    v-model="form.admin_password" 
                                    type="password" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.admin_password }"
                                    placeholder="Enter password"
                                    required
                                >
                                <p v-if="form.errors.admin_password" class="mt-2 text-sm text-red-600">{{ form.errors.admin_password }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Confirm Password *</label>
                                <input 
                                    v-model="form.admin_password_confirmation" 
                                    type="password" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.admin_password_confirmation }"
                                    placeholder="Confirm password"
                                    required
                                >
                                <p v-if="form.errors.admin_password_confirmation" class="mt-2 text-sm text-red-600">{{ form.errors.admin_password_confirmation }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pb-8">
                    <Link 
                        :href="route('landlord.schools.index')"
                        class="px-8 py-3 text-slate-600 hover:bg-slate-100 rounded-xl transition-colors font-medium"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit" 
                        class="px-8 py-3 text-white rounded-xl transition-colors font-medium"
                        style="background-color: var(--primary-color)"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Creating School...' : 'Create School' }}
                    </button>
                </div>
            </form>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const form = useForm({
    name: '',
    domain: '',
    email: '',
    phone: '',
    address: '',
    description: '',
    subscription_status: 'trial',
    plan: 'Free Plan',
    admin_name: '',
    admin_email: '',
    admin_password: '',
    admin_password_confirmation: '',
});

const createSchool = () => {
    form.post(route('landlord.schools.store'), {
        onSuccess: () => {
            // Success handled by Inertia
        }
    });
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
