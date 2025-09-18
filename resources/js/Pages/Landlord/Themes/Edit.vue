<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link :href="route('landlord.themes.index')" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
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
                        <h1 class="text-2xl font-bold text-slate-700">Edit Theme</h1>
                        <p class="text-slate-500">Update theme for {{ theme.tenant_name || 'tenant' }}</p>
                    </div>
                </div>
            </div>
        </template>

        <div class="max-w-4xl mx-auto px-6">
            <form @submit.prevent="updateTheme" class="space-y-8">
                <!-- Theme Preview -->
                <div class="bg-white rounded-xl p-8 shadow-lg border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-700 mb-6">Theme Preview</h3>
                    <div class="h-48 rounded-xl relative overflow-hidden" :style="{ background: `linear-gradient(135deg, ${form.primary_color}, ${form.secondary_color})` }">
                        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        <div class="absolute top-6 left-6 text-white">
                            <h4 class="text-xl font-bold">Theme Preview</h4>
                            <p class="text-sm opacity-90">Live preview of your theme colors</p>
                        </div>
                        <div class="absolute bottom-6 right-6">
                            <div class="flex space-x-2">
                                <div 
                                    class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                    :style="{ backgroundColor: form.primary_color }"
                                ></div>
                                <div 
                                    class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                    :style="{ backgroundColor: form.secondary_color }"
                                ></div>
                                <div 
                                    class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                    :style="{ backgroundColor: form.accent_color }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Theme Settings -->
                <div class="bg-white rounded-xl p-8 shadow-lg border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-700 mb-6">Theme Settings</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tenant Selection -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Select Tenant *</label>
                            <select 
                                v-model="form.tenant_id" 
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                :class="{ 'border-red-500': form.errors.tenant_id }"
                                required
                            >
                                <option value="">Choose a tenant...</option>
                                <option v-for="tenant in tenants" :key="tenant.id" :value="tenant.id">
                                    {{ tenant.name }} ({{ tenant.domain }}.schoolsaas.com)
                                </option>
                            </select>
                            <p v-if="form.errors.tenant_id" class="mt-2 text-sm text-red-600">{{ form.errors.tenant_id }}</p>
                        </div>

                        <!-- Primary Color -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Primary Color *</label>
                            <div class="flex space-x-3">
                                <input 
                                    v-model="form.primary_color" 
                                    type="color" 
                                    class="w-16 h-12 border border-slate-300 rounded-lg cursor-pointer"
                                    :class="{ 'border-red-500': form.errors.primary_color }"
                                >
                                <input 
                                    v-model="form.primary_color" 
                                    type="text" 
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.primary_color }"
                                    placeholder="#8B5CF6"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.primary_color" class="mt-2 text-sm text-red-600">{{ form.errors.primary_color }}</p>
                        </div>

                        <!-- Secondary Color -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Secondary Color *</label>
                            <div class="flex space-x-3">
                                <input 
                                    v-model="form.secondary_color" 
                                    type="color" 
                                    class="w-16 h-12 border border-slate-300 rounded-lg cursor-pointer"
                                    :class="{ 'border-red-500': form.errors.secondary_color }"
                                >
                                <input 
                                    v-model="form.secondary_color" 
                                    type="text" 
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.secondary_color }"
                                    placeholder="#A78BFA"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.secondary_color" class="mt-2 text-sm text-red-600">{{ form.errors.secondary_color }}</p>
                        </div>

                        <!-- Accent Color -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Accent Color *</label>
                            <div class="flex space-x-3">
                                <input 
                                    v-model="form.accent_color" 
                                    type="color" 
                                    class="w-16 h-12 border border-slate-300 rounded-lg cursor-pointer"
                                    :class="{ 'border-red-500': form.errors.accent_color }"
                                >
                                <input 
                                    v-model="form.accent_color" 
                                    type="text" 
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.accent_color }"
                                    placeholder="#C4B5FD"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.accent_color" class="mt-2 text-sm text-red-600">{{ form.errors.accent_color }}</p>
                        </div>

                        <!-- Background Color -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Background Color *</label>
                            <div class="flex space-x-3">
                                <input 
                                    v-model="form.background_color" 
                                    type="color" 
                                    class="w-16 h-12 border border-slate-300 rounded-lg cursor-pointer"
                                    :class="{ 'border-red-500': form.errors.background_color }"
                                >
                                <input 
                                    v-model="form.background_color" 
                                    type="text" 
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.background_color }"
                                    placeholder="#F8FAFC"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.background_color" class="mt-2 text-sm text-red-600">{{ form.errors.background_color }}</p>
                        </div>

                        <!-- Text Color -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Text Color *</label>
                            <div class="flex space-x-3">
                                <input 
                                    v-model="form.text_color" 
                                    type="color" 
                                    class="w-16 h-12 border border-slate-300 rounded-lg cursor-pointer"
                                    :class="{ 'border-red-500': form.errors.text_color }"
                                >
                                <input 
                                    v-model="form.text_color" 
                                    type="text" 
                                    class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-800"
                                    :class="{ 'border-red-500': form.errors.text_color }"
                                    placeholder="#1E293B"
                                    required
                                >
                            </div>
                            <p v-if="form.errors.text_color" class="mt-2 text-sm text-red-600">{{ form.errors.text_color }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pb-8">
                    <Link 
                        :href="route('landlord.themes.index')"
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
                        {{ form.processing ? 'Updating Theme...' : 'Update Theme' }}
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

const props = defineProps({
    theme: Object,
    tenants: Array,
});

const form = useForm({
    tenant_id: props.theme.tenant_id,
    primary_color: props.theme.primary_color,
    secondary_color: props.theme.secondary_color,
    accent_color: props.theme.accent_color,
    background_color: props.theme.background_color,
    text_color: props.theme.text_color,
});

const updateTheme = () => {
    form.put(route('landlord.themes.update', props.theme.id), {
        onSuccess: () => {
            // Success handled by Inertia
        }
    });
};
</script>

