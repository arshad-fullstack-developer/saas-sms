<template>
    <TenantLayout :currentDomain="currentDomain">
        <template #header>
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path v-if="isSuperAdmin" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-700">
                        {{ isSuperAdmin ? 'Super Admin Dashboard' : 'School Dashboard' }}
                    </h1>
                    <p class="text-slate-500">
                        {{ isSuperAdmin ? 'Manage all schools, subscriptions, and system settings' : 'Manage your school operations and settings' }}
                    </p>
                </div>
            </div>
        </template>

        <div class="space-y-8 max-w-7xl mx-auto px-6">
            <!-- Role-Based Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Super Admin Stats -->
                <template v-if="isSuperAdmin">
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--primary-color-10)">
                                <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ superAdminStats?.total_schools || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Schools</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-green-100">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ superAdminStats?.active_schools || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Active Schools</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-blue-100">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">${{ superAdminStats?.total_revenue || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Revenue</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-yellow-100">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ superAdminStats?.total_users || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Users</p>
                        </div>
                    </div>
                </template>

                <!-- Tenant Admin Stats -->
                <template v-else>
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--primary-color-10)">
                                <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ tenantStats?.total_students || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Students</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--secondary-color-10)">
                                <svg class="w-6 h-6" style="color: var(--secondary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ tenantStats?.total_teachers || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Teachers</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--accent-color-10)">
                                <svg class="w-6 h-6" style="color: var(--accent-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ tenantStats?.total_classes || 0 }}</h3>
                            <p class="text-slate-600 text-sm">Total Classes</p>
                        </div>
                    </div>

                    <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                        <div class="card-body p-6 text-center">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--primary-color-20)">
                                <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ tenantStats?.subscription_status || 'N/A' }}</h3>
                            <p class="text-slate-600 text-sm">Subscription</p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Role-Based Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Super Admin Quick Actions -->
                <div v-if="isSuperAdmin" class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <Link :href="route('super-admin.schools')" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Manage Schools
                            </Link>
                            <Link :href="route('super-admin.subscription-plans')" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                Subscription Plans
                            </Link>
                            <Link :href="route('super-admin.billing-overview')" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                                Billing Overview
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Tenant Admin Quick Actions -->
                <div v-else class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <Link :href="`/${currentDomain}/students`" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Manage Students
                            </Link>
                            <Link :href="`/${currentDomain}/teachers`" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Manage Teachers
                            </Link>
                            <Link :href="`/${currentDomain}/billing`" class="btn w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-3">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Billing & Subscription
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Role-Based Content Area -->
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl lg:col-span-2">
                    <div class="card-body p-6">
                        <!-- Super Admin Content -->
                        <div v-if="isSuperAdmin">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-slate-800">Recent Schools</h3>
                                <Link :href="route('super-admin.schools')" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    View All
                                </Link>
                            </div>
                            <div class="space-y-4">
                                <div v-for="school in recentSchools" :key="school.id" class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-blue-600 font-bold text-sm">{{ school.name.charAt(0) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-slate-800">{{ school.name }}</h4>
                                            <p class="text-sm text-slate-500">{{ school.domain }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span :class="[
                                            'px-3 py-1 text-xs font-semibold rounded-full',
                                            school.subscription_status === 'active' ? 'bg-green-100 text-green-800' : 
                                            school.subscription_status === 'trial' ? 'bg-yellow-100 text-yellow-800' : 
                                            'bg-red-100 text-red-800'
                                        ]">
                                            {{ school.subscription_status }}
                                        </span>
                                        <p class="text-sm text-slate-500 mt-1">{{ school.users_count }} users</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tenant Admin Content -->
                        <div v-else>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-slate-800">Recent Activities</h3>
                                <Link :href="`/${currentDomain}/dashboard`" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    View All
                                </Link>
                            </div>
                            <div class="space-y-4">
                                <div v-for="activity in recentActivities" :key="activity.id" class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: var(--primary-color-10)">
                                            <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-slate-800">{{ activity.title }}</h4>
                                            <p class="text-sm text-slate-500">{{ activity.description }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm text-slate-500">{{ formatDate(activity.created_at) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role-Based Additional Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Super Admin: Recent Invoices -->
                <div v-if="isSuperAdmin" class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Invoices</h3>
                        <div class="space-y-4">
                            <div v-for="invoice in recentInvoices" :key="invoice.id" class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <div>
                                    <p class="font-medium text-slate-800">{{ invoice.tenant?.name }}</p>
                                    <p class="text-sm text-slate-500">{{ invoice.invoice_number }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-slate-800">${{ invoice.amount }}</p>
                                    <span :class="[
                                        'px-2 py-1 text-xs font-medium rounded-full',
                                        invoice.status === 'paid' ? 'bg-green-100 text-green-800' : 
                                        invoice.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                        'bg-red-100 text-red-800'
                                    ]">
                                        {{ invoice.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Super Admin: Subscription Plans -->
                <div v-if="isSuperAdmin" class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Subscription Plans</h3>
                        <div class="space-y-4">
                            <div v-for="plan in subscriptionPlans" :key="plan.id" class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <div>
                                    <p class="font-medium text-slate-800">{{ plan.name }}</p>
                                    <p class="text-sm text-slate-500">${{ plan.price }}/{{ plan.billing_cycle }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-slate-800">{{ plan.tenants_count }}</p>
                                    <p class="text-sm text-slate-500">schools</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tenant Admin: Quick Stats -->
                <div v-else class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Quick Stats</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--secondary-color-10)">
                                        <svg class="w-4 h-4" style="color: var(--secondary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="font-medium text-slate-800">Attendance Today</span>
                                </div>
                                <span class="font-semibold text-slate-800">{{ tenantStats?.attendance_today || 0 }}%</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--accent-color-10)">
                                        <svg class="w-4 h-4" style="color: var(--accent-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <span class="font-medium text-slate-800">Active Classes</span>
                                </div>
                                <span class="font-semibold text-slate-800">{{ tenantStats?.active_classes || 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tenant Admin: Recent Notifications -->
                <div v-if="!isSuperAdmin" class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Notifications</h3>
                        <div class="space-y-4">
                            <div v-for="notification in recentNotifications" :key="notification.id" class="flex items-center space-x-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="w-2 h-2 rounded-full" style="background-color: var(--primary-color)"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-800">{{ notification.title }}</p>
                                    <p class="text-xs text-slate-500">{{ notification.message }}</p>
                                </div>
                                <span class="text-xs text-slate-400">{{ formatDate(notification.created_at) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </TenantLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import TenantLayout from '@/Layouts/TenantLayout.vue';

const props = defineProps({
    // Super Admin props
    superAdminStats: Object,
    recentSchools: Array,
    recentInvoices: Array,
    subscriptionPlans: Array,
    
    // Tenant Admin props
    tenantStats: Object,
    recentActivities: Array,
    recentNotifications: Array,
    
    // Common props
    currentDomain: String,
});

// Computed properties for role detection
const isSuperAdmin = computed(() => {
    return props.superAdminStats && props.recentSchools;
});

const isTenantAdmin = computed(() => {
    return props.tenantStats && props.currentDomain;
});

// Helper function for date formatting
const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString();
};
</script>

<style scoped>
.card {
    transition: all 0.3s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.btn {
    transition: all 0.2s ease-in-out;
}

.btn:hover {
    transform: translateY(-1px);
}
</style>



