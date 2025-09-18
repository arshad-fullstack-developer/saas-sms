<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center space-x-4">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-700">Results Management</h1>
          <p class="text-slate-500">Manage student exam results and grades</p>
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto px-6 space-y-8">
      <!-- Coming Soon Section -->
      <div class="text-center py-16">
        <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 bg-gradient-to-br from-purple-100 to-blue-100">
          <svg class="w-12 h-12 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-slate-800 mb-2">Results Management</h3>
        <p class="text-slate-500 mb-6">This module is coming soon. You'll be able to manage student exam results and grades here.</p>
        <div class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-700 rounded-lg">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          Coming Soon
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import TenantLayout from '@/Layouts/TenantLayout.vue';

const props = defineProps({
  currentDomain: String,
});
</script>









