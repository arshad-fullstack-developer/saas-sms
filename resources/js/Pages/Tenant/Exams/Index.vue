<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Exams</h1>
        <div class="space-x-3">
          <Link :href="route('tenant.exams.create', { domain: currentDomain })" class="px-3 py-2 rounded-lg text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">Create</Link>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Code</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Class</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Dates</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
              <tr v-for="e in exams.data" :key="e.id" class="hover:bg-slate-50">
                <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-800">{{ e.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ e.code }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ e.class?.name || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ e.start_date || '-' }} → {{ e.end_date || '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ e.status || 'scheduled' }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between text-sm text-slate-600">
          <div>Showing {{ exams.from }}-{{ exams.to }} of {{ exams.total }}</div>
          <div class="space-x-2">
            <button class="btn btn-sm" :disabled="!exams.prev_page_url" @click="go(exams.current_page - 1)">Prev</button>
            <button class="btn btn-sm" :disabled="!exams.next_page_url" @click="go(exams.current_page + 1)">Next</button>
          </div>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  currentDomain: String,
  exams: Object,
})

const currentDomain = computed(() => props.currentDomain)
const exams = computed(() => props.exams)

const go = (page) => {
  router.get(route('tenant.exams.index', { domain: currentDomain.value }), { page }, { preserveState: true, replace: true })
}
</script>

<style scoped>
.btn { border-color: #e2e8f0; }
</style>

<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center space-x-4">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-700">Exams Management</h1>
          <p class="text-slate-500">Manage school examinations and assessments</p>
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto px-6 space-y-8">
      <!-- Coming Soon Section -->
      <div class="text-center py-16">
        <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 bg-gradient-to-br from-purple-100 to-blue-100">
          <svg class="w-12 h-12 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-slate-800 mb-2">Exams Management</h3>
        <p class="text-slate-500 mb-6">This module is coming soon. You'll be able to manage school examinations and assessments here.</p>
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









