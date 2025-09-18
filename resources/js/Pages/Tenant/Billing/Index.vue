<template>
    <TenantLayout :currentDomain="currentDomain">
        <template #header>
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-700">Billing & Subscription</h1>
                    <p class="text-slate-500">Manage your subscription and billing information</p>
                </div>
            </div>
        </template>

        <div class="space-y-8 max-w-7xl mx-auto px-6">
            <!-- Current Plan Status -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                <div class="xl:col-span-2">
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-2xl overflow-hidden">
                        <div class="card-body p-10">
                            <div class="flex items-center justify-between mb-10">
                                <h2 class="card-title text-slate-800 text-2xl font-bold">Current Plan</h2>
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color)">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="group relative">
                                    <div class="absolute inset-0 rounded-2xl blur opacity-25 transition duration-300" style="background-color: var(--primary-color-20)"></div>
                                    <div class="relative rounded-2xl p-8 shadow-xl" style="background-color: var(--primary-color)">
                                        <div class="flex items-center justify-between mb-6">
                                            <h3 class="text-white text-xl font-bold capitalize">{{ tenant.plan }}</h3>
                                            <span :class="[
                                                'badge badge-lg font-semibold',
                                                tenant.subscription_status === 'active' ? 'badge-success' : 
                                                tenant.subscription_status === 'trial' ? 'badge-warning' : 'badge-error'
                                            ]">
                                                {{ tenant.subscription_status }}
                                            </span>
                                        </div>
                                        <div class="space-y-4 text-white">
                                            <div class="flex justify-between items-center p-4 rounded-xl" style="background-color: rgba(255, 255, 255, 0.1)">
                                                <span class="font-medium" style="color: var(--primary-color-light)">Plan Type:</span>
                                                <span class="font-bold capitalize">{{ tenant.plan }}</span>
                                            </div>
                                            <div class="flex justify-between items-center p-4 rounded-xl" style="background-color: rgba(255, 255, 255, 0.1)">
                                                <span class="font-medium" style="color: var(--primary-color-light)">Status:</span>
                                                <span class="font-bold capitalize">{{ tenant.subscription_status }}</span>
                                            </div>
                                            <div v-if="tenant.trial_ends_at" class="flex justify-between items-center p-4 rounded-xl" style="background-color: rgba(255, 255, 255, 0.1)">
                                                <span class="font-medium" style="color: var(--primary-color-light)">Trial Ends:</span>
                                                <span class="font-bold">{{ formatDate(tenant.trial_ends_at) }}</span>
                                            </div>
                                            <div v-if="tenant.subscription_ends_at" class="flex justify-between items-center p-4 rounded-xl" style="background-color: rgba(255, 255, 255, 0.1)">
                                                <span class="font-medium" style="color: var(--primary-color-light)">Next Billing:</span>
                                                <span class="font-bold">{{ formatDate(tenant.subscription_ends_at) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="card bg-slate-50 border border-slate-200 rounded-xl">
                                        <div class="card-body p-8">
                                            <h4 class="text-slate-800 font-semibold mb-6">Billing Actions</h4>
                                            <div class="space-y-4">
                                                <button class="btn w-full shadow-lg hover:shadow-xl transition-all duration-200 rounded-xl font-semibold flex items-center justify-center py-4" style="background-color: var(--primary-color); color: white;">
                                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                    </svg>
                                                    Update Payment Method
                                                </button>
                                                <button class="btn btn-outline w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-4">
                                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    Download Invoice
                                                </button>
                                                <button class="btn btn-outline w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-4">
                                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    View Billing History
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Available Plans -->
                <div class="space-y-6">
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-2xl overflow-hidden">
                        <div class="card-body p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="card-title text-slate-800 text-xl font-bold">Available Plans</h3>
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color)">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-slate-800 font-semibold">Basic</h4>
                                        <span class="font-bold" style="color: var(--primary-color)">$29/month</span>
                                    </div>
                                    <p class="text-slate-600 text-sm mb-3">Perfect for small schools</p>
                                    <ul class="text-slate-600 text-sm space-y-1">
                                        <li>• Up to 100 students</li>
                                        <li>• Basic reporting</li>
                                        <li>• Email support</li>
                                    </ul>
                                </div>
                                
                                <div class="p-4 rounded-xl border-2" style="background-color: var(--primary-color-10); border-color: var(--primary-color-30)">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-slate-800 font-semibold">Professional</h4>
                                        <span class="font-bold" style="color: var(--primary-color)">$79/month</span>
                                    </div>
                                    <p class="text-slate-600 text-sm mb-3">Ideal for growing schools</p>
                                    <ul class="text-slate-600 text-sm space-y-1">
                                        <li>• Up to 500 students</li>
                                        <li>• Advanced reporting</li>
                                        <li>• Priority support</li>
                                    </ul>
                                </div>
                                
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-slate-800 font-semibold">Enterprise</h4>
                                        <span class="font-bold" style="color: var(--primary-color)">$199/month</span>
                                    </div>
                                    <p class="text-slate-600 text-sm mb-3">For large institutions</p>
                                    <ul class="text-slate-600 text-sm space-y-1">
                                        <li>• Unlimited students</li>
                                        <li>• Custom integrations</li>
                                        <li>• Dedicated support</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Support -->
                    <div class="card bg-white border border-slate-200 shadow-lg rounded-2xl overflow-hidden">
                        <div class="card-body p-8">
                            <div class="flex items-center justify-between mb-8">
                                <h3 class="card-title text-slate-800 text-xl font-bold">Need Help?</h3>
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color)">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <button class="btn btn-outline w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-4">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    Contact Support
                                </button>
                                <button class="btn btn-outline w-full border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl font-medium transition-all duration-200 flex items-center py-4">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Documentation
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billing Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6 text-center">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background-color: var(--primary-color-10)">
                            <svg class="w-6 h-6" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ billingStats?.totalInvoices || 0 }}</h3>
                        <p class="text-slate-600 text-sm">Total Invoices</p>
                    </div>
                </div>
                
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6 text-center">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-green-100">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ billingStats?.paidInvoices || 0 }}</h3>
                        <p class="text-slate-600 text-sm">Paid</p>
                    </div>
                </div>
                
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6 text-center">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-yellow-100">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ billingStats?.pendingInvoices || 0 }}</h3>
                        <p class="text-slate-600 text-sm">Pending</p>
                    </div>
                </div>
                
                <div class="card bg-white border border-slate-200 shadow-lg rounded-xl">
                    <div class="card-body p-6 text-center">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 bg-red-100">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ billingStats?.overdueInvoices || 0 }}</h3>
                        <p class="text-slate-600 text-sm">Overdue</p>
                    </div>
                </div>
            </div>

            <!-- Billing History -->
            <div class="card bg-white border border-slate-200 shadow-lg rounded-2xl overflow-hidden">
                <div class="card-body p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="card-title text-slate-800 text-2xl font-bold">Billing History</h2>
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: var(--primary-color)">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                    
                    <div v-if="billingHistory.length === 0" class="text-center py-16">
                        <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-600 mb-3">No invoices yet</h3>
                        <p class="text-slate-500 text-lg">Your billing history will appear here once you have invoices.</p>
                    </div>
                    
                    <div v-else class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr class="border-b-2 border-slate-200">
                                    <th class="text-slate-600 font-semibold text-left py-4 px-6">Invoice #</th>
                                    <th class="text-slate-600 font-semibold text-left py-4 px-6">Date</th>
                                    <th class="text-slate-600 font-semibold text-left py-4 px-6">Amount</th>
                                    <th class="text-slate-600 font-semibold text-left py-4 px-6">Status</th>
                                    <th class="text-slate-600 font-semibold text-left py-4 px-6">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="invoice in billingHistory" :key="invoice.id" class="hover:bg-slate-50 transition-colors duration-200 border-b border-slate-100">
                                    <td class="font-medium text-slate-800 py-4 px-6">{{ invoice.invoice_number }}</td>
                                    <td class="text-slate-600 py-4 px-6">{{ formatDate(invoice.created_at) }}</td>
                                    <td class="font-semibold py-4 px-6" style="color: var(--primary-color)">{{ invoice.formatted_amount }}</td>
                                    <td class="py-4 px-6">
                                        <span :class="[
                                            'badge badge-sm font-medium',
                                            invoice.status === 'paid' ? 'badge-success' : 
                                            invoice.status === 'pending' ? 'badge-warning' : 
                                            invoice.status === 'overdue' ? 'badge-error' : 'badge-neutral'
                                        ]">
                                            {{ invoice.status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <button class="btn btn-sm btn-outline border-slate-300 text-slate-700 hover:bg-slate-100 transition-all duration-200">
                                            Download
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </TenantLayout>
</template>

<script setup>
import { computed } from 'vue';
import TenantLayout from '@/Layouts/TenantLayout.vue';

const props = defineProps({
    tenant: Object,
    currentDomain: String,
    invoices: Array,
    paymentMethods: Array,
    availablePlans: Array,
    billingStats: Object,
});

// Use real data from backend
const billingHistory = computed(() => props.invoices || []);
const currentPlan = computed(() => props.tenant?.currentPlan);
const hasPaymentMethods = computed(() => props.paymentMethods && props.paymentMethods.length > 0);

const formatDate = (dateString) => {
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

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 1rem;
    border-radius: 0.75rem;
}

.table th {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
}
</style>
