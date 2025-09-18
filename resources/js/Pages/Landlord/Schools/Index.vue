<template>
    <LandlordLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Schools Management</h1>
                        <p class="text-slate-500 mt-1">Comprehensive overview and management of all schools</p>
                    </div>
                </div>
                
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6 space-y-8">
            <!-- Enhanced Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Total Schools</p>
                                <p class="text-3xl font-bold text-slate-800">{{ totalSchools }}</p>
                                <p class="text-xs text-blue-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    All registered schools
                                </p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-emerald-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Active Schools</p>
                                <p class="text-3xl font-bold text-slate-800">{{ activeSchools }}</p>
                                <p class="text-xs text-green-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Currently active
                                </p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50 to-amber-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Trial Schools</p>
                                <p class="text-3xl font-bold text-slate-800">{{ trialSchools }}</p>
                                <p class="text-xs text-yellow-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    On trial period
                                </p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-yellow-500 to-amber-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-50 to-rose-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-600 mb-1">Suspended</p>
                                <p class="text-3xl font-bold text-slate-800">{{ suspendedSchools }}</p>
                                <p class="text-xs text-red-600 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Need attention
                                </p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                            </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Advanced Search and Filter Section -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Search & Filter Schools
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                        <!-- Search Input -->
                        <div class="lg:col-span-4">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Search Schools</label>
                            <div class="relative">
                            <input 
                                v-model="searchQuery" 
                                type="text" 
                                    placeholder="Search by name, domain, or email..." 
                                    class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 bg-white"
                            >
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                            <select v-model="statusFilter" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 bg-white">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            <option value="cancelled">Cancelled</option>
                                <option value="past_due">Past Due</option>
                        </select>
                        </div>
                        
                        <!-- Plan Filter -->
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Plan</label>
                            <select v-model="planFilter" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 bg-white">
                            <option value="">All Plans</option>
                                <option value="basic">Basic</option>
                                <option value="pro">Pro</option>
                                <option value="enterprise">Enterprise</option>
                        </select>
                        </div>
                        
                        <!-- Date Filter -->
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Created</label>
                            <select v-model="dateFilter" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 bg-white">
                            <option value="">All Time</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                            <option value="quarter">This Quarter</option>
                            <option value="year">This Year</option>
                        </select>
                        </div>
                        
                        <!-- Clear Filters Button -->
                        <div class="lg:col-span-2">
                            <button 
                                @click="clearFilters"
                                class="w-full px-4 py-3 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all duration-200 font-medium flex items-center justify-center space-x-2"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Clear</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Results Summary -->
                    <div class="mt-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-slate-600">
                                Showing <span class="font-semibold text-slate-800">{{ filteredSchools.length }}</span> of 
                                <span class="font-semibold text-slate-800">{{ totalSchools }}</span> schools
                            </span>
                            <div v-if="hasActiveFilters" class="flex items-center space-x-2">
                                <span class="text-xs text-slate-500">Active filters:</span>
                                <span v-if="searchQuery" class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Search</span>
                                <span v-if="statusFilter" class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Status</span>
                                <span v-if="planFilter" class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Plan</span>
                                <span v-if="dateFilter" class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Date</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button 
                                @click="exportSchools"
                                class="px-4 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-all duration-200 text-sm font-medium flex items-center space-x-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                                <span>Export</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schools Grid -->
            <div class="space-y-6">
                <!-- View Toggle and Add Button -->
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-800">Schools Directory</h3>
                    <div class="flex items-center space-x-3">
                        <!-- Add New School Button -->
                        <Link 
                            :href="route('landlord.schools.create')"
                            class="p-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                            title="Add New School"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </Link>
                        
                        <!-- View Toggle Buttons -->
                        <div class="flex items-center space-x-2">
                            <button 
                                @click="viewMode = 'grid'"
                                :class="[
                                    'p-2 rounded-lg transition-all duration-200',
                                    viewMode === 'grid' ? 'bg-purple-100 text-purple-600' : 'text-slate-400 hover:text-slate-600'
                                ]"
                                title="Grid View"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                            <button 
                                @click="viewMode = 'table'"
                                :class="[
                                    'p-2 rounded-lg transition-all duration-200',
                                    viewMode === 'table' ? 'bg-purple-100 text-purple-600' : 'text-slate-400 hover:text-slate-600'
                                ]"
                                title="Table View"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0V4a1 1 0 011-1h16a1 1 0 011 1v16a1 1 0 01-1 1H4a1 1 0 01-1-1z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid View -->
                <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div 
                        v-for="school in filteredSchools" 
                        :key="school.id" 
                        class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100 overflow-hidden"
                    >
                        <div class="p-6">
                            <!-- School Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center">
                                        <span class="text-white font-bold text-lg">{{ school.name.charAt(0) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-800 text-lg">{{ school.name }}</h4>
                                        <p class="text-sm text-slate-500">{{ school.email || 'No email' }}</p>
                                    </div>
                                </div>
                                <span :class="[
                                    'px-3 py-1 text-xs font-semibold rounded-full',
                                    getStatusClass(school.subscription_status)
                                ]">
                                    {{ school.subscription_status || 'inactive' }}
                                </span>
                            </div>

                            <!-- School Details -->
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Domain</span>
                                    <span class="text-sm font-mono text-slate-800">{{ school.domain }}.schoolsaas.com</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Users</span>
                                    <span class="text-sm font-semibold text-slate-800">
                                        {{ school.users_count || 0 }} {{ (school.users_count || 0) === 1 ? 'user' : 'users' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Plan</span>
                                    <span class="text-sm font-semibold text-slate-800 capitalize">{{ school.plan || 'basic' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-600">Created</span>
                                    <span 
                                        class="text-sm text-slate-800 cursor-help" 
                                        :title="new Date(school.created_at).toLocaleDateString('en-US', { 
                                            year: 'numeric', 
                                            month: 'long', 
                                            day: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })"
                                    >
                                        {{ formatDate(school.created_at) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-center space-x-2">
                                <!-- View Button -->
                                <Link 
                                    :href="route('landlord.schools.show', school.id)" 
                                    class="p-3 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 group"
                                    title="View Details"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </Link>
                                
                                <!-- Edit Button -->
                                <Link 
                                    :href="route('landlord.schools.edit', school.id)" 
                                    class="p-3 text-green-600 bg-green-50 hover:bg-green-100 rounded-xl transition-all duration-200 group"
                                    title="Edit School"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </Link>
                                
                                <!-- Suspend/Activate Button -->
                                <button 
                                    v-if="school.subscription_status === 'active'"
                                    @click="handleSuspendSchool(school.id, school.name)"
                                    class="p-3 text-yellow-600 bg-yellow-50 hover:bg-yellow-100 rounded-xl transition-all duration-200 group"
                                    title="Suspend School"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                                    </svg>
                                </button>
                                
                                <button 
                                    v-if="school.subscription_status === 'cancelled'"
                                    @click="handleActivateSchool(school.id, school.name)"
                                    class="p-3 text-green-600 bg-green-50 hover:bg-green-100 rounded-xl transition-all duration-200 group"
                                    title="Activate School"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                                
                                <!-- Delete Button -->
                                <button 
                                    @click="handleDeleteSchool(school.id, school.name)"
                                    class="p-3 text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all duration-200 group"
                                    title="Delete School"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                    </div>
                </div>
            </div>

                <!-- Table View -->
                <div v-else class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">School</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Domain</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Users</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Status</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Plan</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Created</th>
                                    <th class="text-left py-4 px-6 font-semibold text-slate-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="school in filteredSchools" :key="school.id" class="border-b border-slate-100 hover:bg-slate-50 transition-colors duration-200">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center">
                                                <span class="text-white font-bold text-sm">{{ school.name.charAt(0) }}</span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-slate-800">{{ school.name }}</h4>
                                                <p class="text-sm text-slate-500">{{ school.email || 'No email' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm font-mono text-slate-600">{{ school.domain }}.schoolsaas.com</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-600">
                                            {{ school.users_count || 0 }} {{ (school.users_count || 0) === 1 ? 'user' : 'users' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span :class="[
                                            'px-3 py-1 text-xs font-semibold rounded-full',
                                            getStatusClass(school.subscription_status)
                                        ]">
                                            {{ school.subscription_status || 'inactive' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-600 capitalize">{{ school.plan || 'basic' }}</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span 
                                            class="text-sm text-slate-500 cursor-help" 
                                            :title="new Date(school.created_at).toLocaleDateString('en-US', { 
                                                year: 'numeric', 
                                                month: 'long', 
                                                day: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            })"
                                        >
                                            {{ formatDate(school.created_at) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-2">
                                            <!-- View Button -->
                                            <Link 
                                                :href="route('landlord.schools.show', school.id)" 
                                                class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200"
                                                title="View Details"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </Link>
                                            
                                            <!-- Edit Button -->
                                            <Link 
                                                :href="route('landlord.schools.edit', school.id)" 
                                                class="p-2 text-green-600 bg-green-50 hover:bg-green-100 rounded-lg transition-all duration-200"
                                                title="Edit School"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </Link>
                                            
                                            <!-- Suspend Button -->
                                            <button 
                                                v-if="school.subscription_status === 'active'"
                                                @click="handleSuspendSchool(school.id, school.name)"
                                                class="p-2 text-yellow-600 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-all duration-200"
                                                title="Suspend School"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                                                </svg>
                                            </button>
                                            
                                            <!-- Activate Button -->
                                            <button 
                                                v-if="school.subscription_status === 'cancelled'"
                                                @click="handleActivateSchool(school.id, school.name)"
                                                class="p-2 text-green-600 bg-green-50 hover:bg-green-100 rounded-lg transition-all duration-200"
                                                title="Activate School"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>
                                            
                                            <!-- Delete Button -->
                                            <button 
                                                @click="handleDeleteSchool(school.id, school.name)"
                                                class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-all duration-200"
                                                title="Delete School"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                        </div>

                <!-- Empty State -->
                <div v-if="filteredSchools.length === 0" class="text-center py-12">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-slate-100 flex items-center justify-center">
                        <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        </div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-2">No schools found</h3>
                    <p class="text-slate-500 mb-6">Try adjusting your search criteria or filters</p>
                    <button 
                        @click="clearFilters"
                        class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-200"
                    >
                        Clear Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <ConfirmationModal
            :is-open="isModalOpen"
            :type="modalConfig.type"
            :title="modalConfig.title"
            :subtitle="modalConfig.subtitle"
            :message="modalConfig.message"
            :additional-info="modalConfig.additionalInfo"
            :confirm-button-text="modalConfig.confirmButtonText"
            :require-input="modalConfig.requireInput"
            :confirmation-text="modalConfig.confirmationText"
            :is-loading="isLoading"
            @close="closeModal"
            @confirm="confirmAction"
        />
    </LandlordLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import { useConfirmationModal } from '@/Composables/useConfirmationModal.js';

const props = defineProps({
    schools: Object,
});

const searchQuery = ref('');
const statusFilter = ref('');
const planFilter = ref('');
const dateFilter = ref('');
const viewMode = ref('grid');

// Modal composable
const {
    isModalOpen,
    modalConfig,
    isLoading,
    closeModal,
    confirmAction,
    deleteSchool,
    suspendSchool,
    activateSchool
} = useConfirmationModal();

// Computed properties for stats
const totalSchools = computed(() => props.schools?.total || 0);
const activeSchools = computed(() => props.schools?.data?.filter(s => s.subscription_status === 'active').length || 0);
const trialSchools = computed(() => props.schools?.data?.filter(s => s.subscription_status === 'inactive').length || 0);
const suspendedSchools = computed(() => props.schools?.data?.filter(s => s.subscription_status === 'cancelled').length || 0);

// Check if any filters are active
const hasActiveFilters = computed(() => {
    return searchQuery.value || statusFilter.value || planFilter.value || dateFilter.value;
});

// Filtered schools based on search and filters
const filteredSchools = computed(() => {
    let filtered = props.schools?.data || [];
    
    // Search filter
    if (searchQuery.value) {
        filtered = filtered.filter(school => 
            school.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            school.domain.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            (school.email && school.email.toLowerCase().includes(searchQuery.value.toLowerCase()))
        );
    }
    
    // Status filter
    if (statusFilter.value) {
        filtered = filtered.filter(school => school.subscription_status === statusFilter.value);
    }
    
    // Plan filter
    if (planFilter.value) {
        filtered = filtered.filter(school => school.plan === planFilter.value);
    }
    
    // Date filter
    if (dateFilter.value) {
        const now = new Date();
        const schoolDate = new Date(filtered[0]?.created_at);
        
        filtered = filtered.filter(school => {
            const createdDate = new Date(school.created_at);
            
            switch (dateFilter.value) {
                case 'today':
                    return createdDate.toDateString() === now.toDateString();
                case 'week':
                    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                    return createdDate >= weekAgo;
                case 'month':
                    const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
                    return createdDate >= monthAgo;
                case 'quarter':
                    const quarterAgo = new Date(now.getFullYear(), now.getMonth() - 3, now.getDate());
                    return createdDate >= quarterAgo;
                case 'year':
                    const yearAgo = new Date(now.getFullYear() - 1, now.getMonth(), now.getDate());
                    return createdDate >= yearAgo;
                default:
                    return true;
            }
        });
    }
    
    return filtered;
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
    if (!date) return 'N/A';
    
    const now = new Date();
    const targetDate = new Date(date);
    const diffTime = Math.abs(now - targetDate);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // If it's today
    if (diffDays === 1 && now.toDateString() === targetDate.toDateString()) {
        return 'Today';
    }
    
    // If it's yesterday
    if (diffDays === 2 && now.toDateString() !== targetDate.toDateString()) {
        return 'Yesterday';
    }
    
    // If it's within the last week
    if (diffDays <= 7) {
        return `${diffDays - 1} day${diffDays - 1 === 1 ? '' : 's'} ago`;
    }
    
    // If it's within the last month
    if (diffDays <= 30) {
        const weeks = Math.floor((diffDays - 1) / 7);
        return `${weeks} week${weeks === 1 ? '' : 's'} ago`;
    }
    
    // If it's within the last year
    if (diffDays <= 365) {
        const months = Math.floor((diffDays - 1) / 30);
        return `${months} month${months === 1 ? '' : 's'} ago`;
    }
    
    // For older dates, show the actual date
    return targetDate.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

// Action handlers using the modal system
const handleSuspendSchool = (schoolId, schoolName) => {
    suspendSchool(schoolId, schoolName);
};

const handleActivateSchool = (schoolId, schoolName) => {
    activateSchool(schoolId, schoolName);
};

const handleDeleteSchool = (schoolId, schoolName) => {
    deleteSchool(schoolId, schoolName);
};

// New methods for enhanced functionality
const clearFilters = () => {
    searchQuery.value = '';
    statusFilter.value = '';
    planFilter.value = '';
    dateFilter.value = '';
};

const exportSchools = () => {
    // TODO: Implement export functionality
    alert('Export functionality will be implemented soon!');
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

/* Custom scrollbar for better UX */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Smooth transitions for all interactive elements */
button, input, select {
    transition: all 0.2s ease-in-out;
}

/* Focus states for accessibility */
input:focus, select:focus, button:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgb(147 51 234 / 0.5);
}

/* Hover effects for cards */
.group:hover .group-hover\:opacity-100 {
    opacity: 1;
}

/* Icon button hover effects */
.group:hover svg {
    transform: scale(1.1);
}

/* Smooth icon transitions */
svg {
    transition: transform 0.2s ease-in-out;
}

/* Button hover effects */
button:hover, a:hover {
    transform: translateY(-1px);
}

/* Animation for dropdown */
.absolute {
    animation: fadeIn 0.2s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
