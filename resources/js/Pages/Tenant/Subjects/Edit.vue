<template>
  <TenantLayout :currentDomain="currentDomain">
    <template #header>
      <div class="flex items-center space-x-4">
        <Link
          :href="route('tenant.subjects.show', { domain: currentDomain, subject: subject.id })"
          class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
        >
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
          <h1 class="text-2xl font-bold text-slate-700">Edit Subject</h1>
          <p class="text-slate-500">Update subject information</p>
        </div>
      </div>
    </template>

    <div class="max-w-4xl mx-auto px-6">
      <form @submit.prevent="submit" class="space-y-8">
        <!-- Subject Information Directory -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200">
          <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: var(--primary-color-10)">
                <svg class="w-5 h-5" style="color: var(--primary-color)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
              <h2 class="text-lg font-semibold text-slate-800">Subject Information</h2>
            </div>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Subject Name <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.name }"
                  style="focus:ring-color: var(--primary-color);"
                  placeholder="e.g., Mathematics"
                />
                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                  {{ form.errors.name }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Subject Code <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.code"
                  type="text"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.code }"
                  style="focus:ring-color: var(--primary-color);"
                  placeholder="e.g., MATH101"
                />
                <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">
                  {{ form.errors.code }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Credits <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.credits"
                  type="number"
                  min="1"
                  max="10"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  :class="{ 'border-red-500 focus:ring-red-500': form.errors.credits }"
                  style="focus:ring-color: var(--primary-color);"
                  placeholder="e.g., 3"
                />
                <div v-if="form.errors.credits" class="mt-1 text-sm text-red-600">
                  {{ form.errors.credits }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                  Status
                </label>
                <select
                  v-model="form.is_active"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                  style="focus:ring-color: var(--primary-color);"
                >
                  <option :value="true">Active</option>
                  <option :value="false">Inactive</option>
                </select>
              </div>
            </div>

            <div class="mt-6">
              <label class="block text-sm font-medium text-slate-700 mb-2">
                Description
              </label>
              <textarea
                v-model="form.description"
                rows="4"
                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                :class="{ 'border-red-500 focus:ring-red-500': form.errors.description }"
                style="focus:ring-color: var(--primary-color);"
                placeholder="Enter subject description..."
              ></textarea>
              <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                {{ form.errors.description }}
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4">
          <Link
            :href="route('tenant.subjects.show', { domain: currentDomain, subject: subject.id })"
            class="px-6 py-3 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg font-medium transition-all duration-200"
          >
            Cancel
          </Link>
          <button
            type="submit"
            :disabled="form.processing"
            class="px-6 py-3 text-white rounded-lg font-medium transition-all duration-200 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: var(--primary-color);"
          >
            <span v-if="form.processing">Updating...</span>
            <span v-else>Update Subject</span>
          </button>
        </div>
      </form>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  subject: Object,
  currentDomain: String,
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

const form = useForm({
  name: props.subject.name || '',
  code: props.subject.code || '',
  description: props.subject.description || '',
  credits: props.subject.credits || 1,
  is_active: props.subject.is_active !== false,
})

const submit = () => {
  form.put(route('tenant.subjects.update', { domain: currentDomain.value, subject: props.subject.id }), {
    onSuccess: () => {
      // Success handled by Inertia
    },
    onError: () => {
      // Error handled by Inertia
    }
  })
}
</script>



