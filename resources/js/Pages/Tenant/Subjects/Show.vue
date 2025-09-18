<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <Link
            :href="route('tenant.subjects.index', { domain: currentDomain })"
            class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </Link>
          <div class="relative">
            <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-xl">
              <span class="text-white font-bold text-xl">{{ getInitials(subject.name) }}</span>
            </div>
            <div :class="[
              'absolute -bottom-2 -right-2 w-6 h-6 rounded-full border-4 border-white',
              getStatusIndicator(subject.is_active)
            ]"></div>
          </div>
          <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
              {{ subject.name }}
            </h1>
            <p class="text-slate-500 mt-1">Subject Code: {{ subject.code }}</p>
          </div>
        </div>
        
        <div class="flex items-center space-x-3">
          <span :class="[
            'px-4 py-2 text-sm font-semibold rounded-2xl',
            getStatusClass(subject.is_active)
          ]">
            {{ subject.is_active ? 'Active' : 'Inactive' }}
          </span>
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto px-6 space-y-8">
      <!-- Quick Stats Row -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-pink-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Credits</p>
                <p class="text-3xl font-bold text-slate-800">{{ subject.credits || 0 }}</p>
                <p class="text-xs text-purple-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Credit hours
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-slate-100">
          <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Classes</p>
                <p class="text-3xl font-bold text-slate-800">{{ subject.classes?.length || 0 }}</p>
                <p class="text-xs text-blue-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Using this subject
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
                <p class="text-sm font-medium text-slate-600 mb-1">Status</p>
                <p class="text-3xl font-bold text-slate-800">{{ subject.is_active ? 'Active' : 'Inactive' }}</p>
                <p class="text-xs text-green-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Current status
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
          <div class="absolute inset-0 bg-gradient-to-br from-orange-50 to-red-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-slate-600 mb-1">Created</p>
                <p class="text-3xl font-bold text-slate-800">{{ formatDate(subject.created_at) }}</p>
                <p class="text-xs text-orange-600 mt-2 flex items-center">
                  <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                  Days ago
                </p>
              </div>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Subject Details -->
        <div class="lg:col-span-2 space-y-8">
          <!-- Subject Information -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                  <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Subject Information</h2>
              </div>
            </div>
            <div class="p-6">
              <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                  <dt class="text-sm font-medium text-slate-500">Subject Name</dt>
                  <dd class="mt-1 text-sm text-slate-900">{{ subject.name }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-slate-500">Subject Code</dt>
                  <dd class="mt-1 text-sm text-slate-900">{{ subject.code }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-slate-500">Credits</dt>
                  <dd class="mt-1 text-sm text-slate-900">{{ subject.credits }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-slate-500">Status</dt>
                  <dd class="mt-1">
                    <span :class="getStatusBadgeClass(subject.is_active)">
                      {{ subject.is_active ? 'Active' : 'Inactive' }}
                    </span>
                  </dd>
                </div>
                <div class="sm:col-span-2">
                  <dt class="text-sm font-medium text-slate-500">Description</dt>
                  <dd class="mt-1 text-sm text-slate-900">{{ subject.description || 'No description provided' }}</dd>
                </div>
              </dl>
            </div>
          </div>

          <!-- Classes Using This Subject -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                  <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800">Classes Using This Subject</h2>
              </div>
            </div>
            <div class="p-6">
              <div v-if="subject.classes && subject.classes.length > 0" class="space-y-4">
                <div
                  v-for="classItem in subject.classes"
                  :key="classItem.id"
                  class="flex items-center justify-between p-4 bg-slate-50 rounded-lg"
                >
                  <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                      <span class="text-white font-semibold text-sm">{{ getInitials(classItem.name) }}</span>
                    </div>
                    <div>
                      <h3 class="text-sm font-medium text-slate-900">{{ classItem.name }}</h3>
                      <p class="text-sm text-slate-500">{{ classItem.code }}</p>
                    </div>
                  </div>
                  <Link
                    :href="route('tenant.classes.show', { domain: currentDomain, class: classItem.id })"
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                  >
                    View Class
                  </Link>
                </div>
              </div>
              <div v-else class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900">No classes found</h3>
                <p class="mt-1 text-sm text-slate-500">This subject is not being used by any classes yet.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
          <!-- Quick Actions -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <h2 class="text-lg font-semibold text-slate-800">Quick Actions</h2>
            </div>
            <div class="p-6 space-y-3">
              <Link
                :href="route('tenant.subjects.edit', { domain: currentDomain, subject: subject.id })"
                class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 hover:shadow-lg"
                style="background-color: var(--primary-color);"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Subject
              </Link>
              
              <Link
                :href="route('tenant.subjects.index', { domain: currentDomain })"
                class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-all duration-200"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Subjects
              </Link>
            </div>
          </div>

          <!-- Subject Stats -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
              <h2 class="text-lg font-semibold text-slate-800">Subject Stats</h2>
            </div>
            <div class="p-6 space-y-4">
              <div class="flex items-center justify-between">
                <span class="text-sm text-slate-600">Total Classes</span>
                <span class="text-sm font-medium text-slate-900">{{ subject.classes?.length || 0 }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-slate-600">Credits</span>
                <span class="text-sm font-medium text-slate-900">{{ subject.credits }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-slate-600">Created</span>
                <span class="text-sm font-medium text-slate-900">{{ formatDate(subject.created_at) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-slate-600">Last Updated</span>
                <span class="text-sm font-medium text-slate-900">{{ formatDate(subject.updated_at) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  subject: Object,
  currentDomain: String,
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

// Helper functions
const getInitials = (name) => {
  if (!name) return '??'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}

const getStatusIndicator = (isActive) => {
  return isActive 
    ? 'bg-green-500' 
    : 'bg-gray-400'
}

const getStatusClass = (isActive) => {
  return isActive 
    ? 'bg-green-100 text-green-800' 
    : 'bg-gray-100 text-gray-800'
}

const getStatusBadgeClass = (isActive) => {
  return isActive 
    ? 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800'
    : 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800'
}

const formatDate = (date) => {
  if (!date) return 'N/A'
  const createdDate = new Date(date)
  const now = new Date()
  const diffTime = Math.abs(now - createdDate)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  return diffDays === 1 ? '1 day ago' : `${diffDays} days ago`
}
</script>



