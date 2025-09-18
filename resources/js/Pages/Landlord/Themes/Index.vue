<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-700">Theme Management</h1>
                    <p class="text-slate-500">Manage tenant themes and colors</p>
                </div>
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Total Themes</p>
                            <p class="text-3xl font-bold text-slate-800">{{ themes.length }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                            <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Active Themes</p>
                            <p class="text-3xl font-bold text-green-600">{{ activeThemesCount }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-green-50">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Inactive Themes</p>
                            <p class="text-3xl font-bold text-slate-400">{{ inactiveThemesCount }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-slate-50">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-600">Default Theme</p>
                            <p class="text-lg font-bold text-slate-800">Purple</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #8B5CF6, #A78BFA)">
                            <div class="w-6 h-6 rounded-full bg-white"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Themes Directory -->
            <div class="space-y-6">
                <!-- Add Button and View Controls -->
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-800">Theme Management</h3>
                    <div class="flex items-center space-x-3">
                        <!-- Add New Theme Button -->
                        <Link 
                            :href="route('landlord.themes.create')"
                            class="p-3 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                            style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color))"
                            title="Add New Theme"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </Link>
                    </div>
                </div>

                <!-- Themes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div 
                    v-for="theme in themes" 
                    :key="theme.id"
                    class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                >
                    <!-- Theme Preview -->
                    <div class="h-32 relative" :style="{ background: `linear-gradient(135deg, ${theme.primary_color}, ${theme.secondary_color})` }">
                        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        <div class="absolute top-4 right-4">
                            <span 
                                :class="[
                                    'px-3 py-1 text-xs font-semibold rounded-full',
                                    theme.is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600'
                                ]"
                            >
                                {{ theme.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-bold text-lg">{{ theme.tenant_name || 'Global Theme' }}</h3>
                            <p class="text-sm opacity-90">{{ theme.tenant_domain || 'app-admin' }}.schoolsaas.com</p>
                        </div>
                    </div>

                    <!-- Theme Details -->
                    <div class="p-6">
                        <div class="space-y-4">
                            <!-- Color Palette -->
                            <div>
                                <h4 class="text-sm font-semibold text-slate-700 mb-3">Color Palette</h4>
                                <div class="flex space-x-2">
                                    <div 
                                        class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                        :style="{ backgroundColor: theme.primary_color }"
                                        :title="`Primary: ${theme.primary_color}`"
                                    ></div>
                                    <div 
                                        class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                        :style="{ backgroundColor: theme.secondary_color }"
                                        :title="`Secondary: ${theme.secondary_color}`"
                                    ></div>
                                    <div 
                                        class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                        :style="{ backgroundColor: theme.accent_color }"
                                        :title="`Accent: ${theme.accent_color}`"
                                    ></div>
                                    <div 
                                        class="w-8 h-8 rounded-lg border-2 border-white shadow-sm" 
                                        :style="{ backgroundColor: theme.background_color }"
                                        :title="`Background: ${theme.background_color}`"
                                    ></div>
                                </div>
                            </div>

                            <!-- Theme Info -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Created:</span>
                                    <span class="text-slate-800">{{ formatDate(theme.created_at) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Updated:</span>
                                    <span class="text-slate-800">{{ formatDate(theme.updated_at) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-6 flex space-x-2">
                            <Link 
                                :href="route('landlord.themes.edit', theme.id)"
                                class="flex-1 px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors text-center"
                            >
                                Edit
                            </Link>
                            
                            <button 
                                v-if="!theme.is_active"
                                @click="activateTheme(theme.id)"
                                class="flex-1 px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors"
                                style="background-color: var(--primary-color)"
                            >
                                Activate
                            </button>
                            
                            <button 
                                @click="deleteTheme(theme.id)"
                                class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="themes.length === 0" class="text-center py-12">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center" style="background-color: var(--primary-color-10)">
                    <svg class="w-12 h-12" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-slate-700 mb-2">No Themes Found</h3>
                <p class="text-slate-500 mb-6">Create your first theme to customize tenant appearances.</p>
                <Link 
                    :href="route('landlord.themes.create')"
                    class="inline-flex items-center px-6 py-3 text-white rounded-xl transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                    style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color))"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create Theme
                </Link>
            </div>
        </div>
    </LandlordLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const props = defineProps({
    themes: Array,
});

const activeThemesCount = computed(() => {
    return props.themes.filter(theme => theme.is_active).length;
});

const inactiveThemesCount = computed(() => {
    return props.themes.filter(theme => !theme.is_active).length;
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const activateTheme = (themeId) => {
    if (confirm('Are you sure you want to activate this theme? This will deactivate the current active theme for this tenant.')) {
        router.post(route('landlord.themes.activate', themeId));
    }
};

const deleteTheme = (themeId) => {
    if (confirm('Are you sure you want to delete this theme? This action cannot be undone.')) {
        router.delete(route('landlord.themes.destroy', themeId));
    }
};
</script>

