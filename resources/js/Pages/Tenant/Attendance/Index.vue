<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Today's Attendance</h1>
        <div class="space-x-3">
          <Link :href="route('tenant.attendance.scan', { domain: currentDomain })" class="px-3 py-2 rounded-lg text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">Scan</Link>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
          <div class="text-slate-700">Date: <b>{{ today }}</b></div>
          <div class="text-slate-700">Total: <b>{{ attendances.total }}</b></div>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Scanned At</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
              <tr v-for="row in attendances.data" :key="row.id" class="hover:bg-slate-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center space-x-3">
                    <img v-if="row.student.photo" :src="`/storage/${row.student.photo}`" class="w-8 h-8 rounded-full object-cover" />
                    <div>
                      <div class="text-slate-800 font-medium">{{ row.student.full_name }}</div>
                      <div class="text-slate-500 text-xs">{{ row.student.student_id }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="['px-2.5 py-1 rounded-full text-xs font-semibold', statusClass(row.status)]">{{ row.status }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-slate-600">{{ row.scanned_at || '-' }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between text-sm text-slate-600">
          <div>Showing {{ attendances.from }}-{{ attendances.to }} of {{ attendances.total }}</div>
          <div class="space-x-2">
            <button class="btn btn-sm" :disabled="!attendances.prev_page_url" @click="go(attendances.current_page - 1)">Prev</button>
            <button class="btn btn-sm" :disabled="!attendances.next_page_url" @click="go(attendances.current_page + 1)">Next</button>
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
  attendances: Object,
  today: String,
})

const currentDomain = computed(() => props.currentDomain)
const attendances = computed(() => props.attendances)
const today = computed(() => props.today)

const statusClass = (status) => {
  switch (status) {
    case 'present': return 'bg-green-100 text-green-700'
    case 'late': return 'bg-yellow-100 text-yellow-800'
    case 'excused': return 'bg-blue-100 text-blue-700'
    default: return 'bg-red-100 text-red-700'
  }
}

const go = (page) => {
  router.get(route('tenant.attendance.index', { domain: currentDomain.value }), { page }, { preserveState: true, replace: true })
}
</script>

<style scoped>
.btn { border-color: #e2e8f0; }
</style>


