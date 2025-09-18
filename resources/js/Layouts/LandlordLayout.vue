<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const showingUserDropdown = ref(false);
const sidebarOpen = ref(false);

// Landlord navigation items
const landlordNavigationItems = [
    { name: 'Dashboard', href: 'landlord.dashboard', icon: 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z' },
    { name: 'Schools', href: 'landlord.schools.index', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' },
    { name: 'Subscriptions', href: 'landlord.subscription-plans', icon: 'M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
    { name: 'Themes', href: 'landlord.themes.index', icon: 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z' },
    { name: 'Billing', href: 'landlord.billing-overview', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1' },
    { name: 'Settings', href: 'landlord.system-settings', icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z' },
];

const page = usePage();
const currentRoute = computed(() => page.url);
const userName = computed(() => page.props.auth?.user?.name || 'User');
const userInitials = computed(() => {
    const name = userName.value;
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
});

const isActive = (href) => {
    if (href === 'landlord.dashboard') {
        return currentRoute.value.includes('/landlord/dashboard');
    }
    if (href === 'landlord.schools.index') {
        return currentRoute.value.includes('/landlord/schools');
    }
    if (href === 'landlord.themes.index') {
        return currentRoute.value.includes('/landlord/themes');
    }
    if (href === 'landlord.subscription-plans') {
        return currentRoute.value.includes('/landlord/subscription-plans');
    }
    if (href === 'landlord.billing-overview') {
        return currentRoute.value.includes('/landlord/billing-overview');
    }
    if (href === 'landlord.system-settings') {
        return currentRoute.value.includes('/landlord/system-settings');
    }
    if (href === 'landlord.profile.index') {
        return currentRoute.value.includes('/landlord/profile');
    }
    return currentRoute.value.includes(href.replace('.index', ''));
};

const logout = () => {
    router.post(route('landlord.logout'));
};

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

const toggleUserDropdown = () => {
    showingUserDropdown.value = !showingUserDropdown.value;
};

// Theme CSS is now loaded in HTML head, just reload on changes
onMounted(() => {
    // Force reload of dynamic theme CSS to ensure latest theme is applied
    const dynamicLink = document.getElementById('dynamic-theme-css');
    if (dynamicLink) {
        dynamicLink.href = '/css/theme.css?t=' + Date.now();
    }
});

// Close dropdowns when clicking outside
onMounted(() => {
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.user-dropdown')) {
            showingUserDropdown.value = false;
        }
    });
});
</script>

<template>
    <div class="min-h-screen" style="background-color: var(--background-color-light)">
        <!-- Simple Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
        </div>

        <div class="relative flex">
            <!-- Mobile Sidebar Overlay -->
            <div v-if="sidebarOpen" 
                 class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden" 
                 @click="sidebarOpen = false"></div>
            
            <!-- Sidebar -->
            <div :class="[
                'fixed inset-y-0 left-0 z-50 w-64 bg-white/80 backdrop-blur-sm border-r border-slate-200 shadow-lg transform transition-transform duration-300 ease-in-out lg:relative lg:translate-x-0 flex flex-col',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]">
                <!-- Logo Section -->
                <div class="p-6 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" 
                                 style="background-color: var(--primary-color)">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-lg font-bold text-slate-700">Landlord Panel</h1>
                                <p class="text-xs text-slate-500">School Management System</p>
                            </div>
                        </div>
                        <!-- Mobile Close Button -->
                        <button @click="sidebarOpen = false" class="lg:hidden p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="p-4 flex-1">
                    <div class="space-y-1">
                        <Link 
                            v-for="item in landlordNavigationItems" 
                            :key="item.href"
                            :href="route(item.href)"
                            :class="[
                                'flex items-center space-x-3 px-3 py-2 rounded-lg font-medium transition-all duration-200',
                                isActive(item.href) 
                                    ? 'border' 
                                    : 'text-slate-600 hover:text-slate-800 hover:bg-slate-50'
                            ]"
                            :style="isActive(item.href) ? {
                                color: 'var(--primary-color)',
                                backgroundColor: 'var(--primary-color-10)',
                                borderColor: 'var(--primary-color-20)'
                            } : {}"
                        >
                            <div :class="[
                                'w-6 h-6 rounded-lg flex items-center justify-center transition-all duration-200',
                                isActive(item.href) 
                                    ? 'text-white' 
                                    : 'bg-slate-100 text-slate-500'
                            ]"
                            :style="isActive(item.href) ? {
                                backgroundColor: 'var(--primary-color)'
                            } : {}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                                </svg>
                            </div>
                            <span>{{ item.name }}</span>
                        </Link>
                    </div>
                </nav>

            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-h-screen">
                <!-- Top Header -->
                <header class="bg-white/80 backdrop-blur-sm border-b border-slate-200 shadow-sm">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between items-center h-20">
                            <!-- Mobile Menu Button -->
                            <button 
                                @click="toggleSidebar"
                                class="lg:hidden p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-all duration-200"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <!-- Page Title -->
                            <div class="flex-1 lg:flex-none">
                                <h1 class="text-xl font-semibold text-slate-800">
                                    <slot name="header" />
                                </h1>
                            </div>

                            <!-- Header Actions -->
                            <div class="flex items-center space-x-4">
                                <slot name="header-actions" />
                                
                                <!-- User Profile Dropdown -->
                                <div class="relative user-dropdown">
                                    <button 
                                        @click="toggleUserDropdown"
                                        class="flex items-center space-x-3 p-2 rounded-lg hover:bg-slate-50 transition-all duration-200"
                                    >
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-medium" 
                                             style="background-color: var(--primary-color)">
                                            {{ userInitials }}
                                        </div>
                                        <div class="hidden md:block text-left">
                                            <p class="text-sm font-medium text-slate-700">{{ userName }}</p>
                                            <p class="text-xs text-slate-500">Landlord Admin</p>
                                        </div>
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <!-- User Dropdown Menu -->
                                    <div v-if="showingUserDropdown" 
                                         class="absolute right-0 top-full mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                                        <Link 
                                            :href="route('landlord.profile.index')"
                                            class="flex items-center space-x-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span>Profile</span>
                                        </Link>
                                        <button 
                                            @click="logout"
                                            class="w-full flex items-center space-x-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>Logout</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>