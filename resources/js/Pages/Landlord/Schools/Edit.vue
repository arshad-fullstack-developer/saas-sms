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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-700">Edit School</h1>
                        <p class="text-slate-500">{{ school.name }}</p>
                    </div>
                </div>
                
            </div>
        </template>

        <div class="max-w-5xl mx-auto px-6">
            <form @submit.prevent="updateSchool" class="space-y-8">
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
                                    <option value="cancelled">Cancelled</option>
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
                                    <option value="free">Free Plan</option>
                                    <option value="basic">Basic Plan</option>
                                    <option value="pro">Pro Plan</option>
                                    <option value="enterprise">Enterprise Plan</option>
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

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pb-8">
                    <Link 
                        :href="route('landlord.schools.show', school.id)"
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
                        {{ form.processing ? 'Saving Changes...' : 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { Link, router } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    school: Object,
});

const form = useForm({
    name: props.school.name,
    domain: props.school.domain,
    email: props.school.email,
    phone: props.school.phone,
    address: props.school.address,
    description: props.school.description,
    subscription_status: props.school.subscription_status || 'trial',
    plan: props.school.plan,
});

// Helper functions
const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const updateSchool = () => {
    form.put(route('landlord.schools.update', props.school.id), {
        onSuccess: () => {
            // Success handled by Inertia
        }
    });
};

const deleteSchool = () => {
    if (confirm('Are you sure you want to delete this school? This action cannot be undone and will remove all associated data.')) {
        router.delete(route('landlord.schools.destroy', props.school.id), {
            onSuccess: () => {
                router.visit(route('landlord.schools.index'));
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
