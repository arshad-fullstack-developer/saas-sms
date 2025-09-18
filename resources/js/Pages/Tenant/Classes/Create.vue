<template>
  <TenantLayout :current-domain="currentDomain">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Create New Class</h1>
          <p class="mt-1 text-sm text-gray-500">Add a new class to your school</p>
        </div>
        <Link
          :href="route('tenant.classes.index', { domain: currentDomain })"
          class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          Back to Classes
        </Link>
      </div>

      <!-- Form -->
      <div class="bg-white shadow rounded-lg">
        <form @submit.prevent="submit">
          <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <!-- Class Name -->
              <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700">
                  Class Name <span class="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  id="name"
                  v-model="form.name"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.name ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., Grade 10A, Class 5B"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>

              <!-- Class Code -->
              <div>
                <label for="code" class="block text-sm font-medium text-gray-700">
                  Class Code <span class="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  id="code"
                  v-model="form.code"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.code ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., 10A, 5B"
                />
                <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
              </div>

              <!-- Section -->
              <div>
                <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
                <input
                  type="text"
                  id="section"
                  v-model="form.section"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.section ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., A, B, Science, Arts"
                />
                <p v-if="form.errors.section" class="mt-1 text-sm text-red-600">{{ form.errors.section }}</p>
              </div>

              <!-- Capacity -->
              <div>
                <label for="capacity" class="block text-sm font-medium text-gray-700">
                  Capacity <span class="text-red-500">*</span>
                </label>
                <input
                  type="number"
                  id="capacity"
                  v-model="form.capacity"
                  min="1"
                  max="100"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.capacity ? 'border-red-300' : ''
                  ]"
                  placeholder="30"
                />
                <p v-if="form.errors.capacity" class="mt-1 text-sm text-red-600">{{ form.errors.capacity }}</p>
              </div>

              <!-- Room -->
              <div>
                <label for="room" class="block text-sm font-medium text-gray-700">Room</label>
                <input
                  type="text"
                  id="room"
                  v-model="form.room"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.room ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., Room 101, Lab 2"
                />
                <p v-if="form.errors.room" class="mt-1 text-sm text-red-600">{{ form.errors.room }}</p>
              </div>

              <!-- Start Time -->
              <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700">Start Time</label>
                <input
                  type="time"
                  id="start_time"
                  v-model="form.start_time"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.start_time ? 'border-red-300' : ''
                  ]"
                />
                <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">{{ form.errors.start_time }}</p>
              </div>

              <!-- End Time -->
              <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700">End Time</label>
                <input
                  type="time"
                  id="end_time"
                  v-model="form.end_time"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.end_time ? 'border-red-300' : ''
                  ]"
                />
                <p v-if="form.errors.end_time" class="mt-1 text-sm text-red-600">{{ form.errors.end_time }}</p>
              </div>

              <!-- Description -->
              <div class="sm:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea
                  id="description"
                  v-model="form.description"
                  rows="3"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.description ? 'border-red-300' : ''
                  ]"
                  placeholder="Optional description for this class..."
                />
                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
              </div>

              <!-- Schedule -->
              <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-3">Weekly Schedule</label>
                <div class="grid grid-cols-7 gap-2">
                  <div
                    v-for="day in daysOfWeek"
                    :key="day.value"
                    class="text-center"
                  >
                    <label class="block text-xs font-medium text-gray-700 mb-1">{{ day.label }}</label>
                    <input
                      type="checkbox"
                      :id="`schedule_${day.value}`"
                      v-model="form.schedule"
                      :value="day.value"
                      class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    />
                  </div>
                </div>
                <p v-if="form.errors.schedule" class="mt-1 text-sm text-red-600">{{ form.errors.schedule }}</p>
              </div>

              <!-- Subjects Selection -->
              <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-3">
                  Select Subjects for this Class
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 max-h-48 overflow-y-auto border border-gray-200 rounded-lg p-4">
                  <div
                    v-for="subject in subjects"
                    :key="subject.id"
                    class="flex items-center"
                  >
                    <input
                      :id="`subject_${subject.id}`"
                      type="checkbox"
                      v-model="form.subject_ids"
                      :value="subject.id"
                      class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    />
                    <label :for="`subject_${subject.id}`" class="ml-2 block text-sm text-gray-900">
                      {{ subject.name }} ({{ subject.code }})
                    </label>
                  </div>
                </div>
                <p v-if="form.errors.subject_ids" class="mt-1 text-sm text-red-600">{{ form.errors.subject_ids }}</p>
                <p class="mt-1 text-xs text-gray-500">Select the subjects that will be taught in this class</p>
              </div>

              <!-- Status -->
              <div class="sm:col-span-2">
                <div class="flex items-center">
                  <input
                    type="checkbox"
                    id="is_active"
                    v-model="form.is_active"
                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                  />
                  <label for="is_active" class="ml-2 block text-sm text-gray-900">
                    Active (uncheck to create as inactive)
                  </label>
                </div>
                <p v-if="form.errors.is_active" class="mt-1 text-sm text-red-600">{{ form.errors.is_active }}</p>
              </div>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
            <div class="flex justify-end space-x-3">
              <Link
                :href="route('tenant.classes.index', { domain: currentDomain })"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                Cancel
              </Link>
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg
                  v-if="form.processing"
                  class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                  />
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                  />
                </svg>
                {{ form.processing ? 'Creating...' : 'Create Class' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { reactive, computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  currentDomain: String,
  subjects: Array,
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

const daysOfWeek = [
  { value: 'monday', label: 'Mon' },
  { value: 'tuesday', label: 'Tue' },
  { value: 'wednesday', label: 'Wed' },
  { value: 'thursday', label: 'Thu' },
  { value: 'friday', label: 'Fri' },
  { value: 'saturday', label: 'Sat' },
  { value: 'sunday', label: 'Sun' },
]

const form = useForm({
  name: '',
  code: '',
  section: '',
  capacity: 30,
  room: '',
  start_time: '',
  end_time: '',
  description: '',
  schedule: [],
  subject_ids: [],
  is_active: true,
})

const submit = () => {
  form.post(route('tenant.classes.store', { domain: currentDomain.value }), {
    onSuccess: () => {
      // Success handled by Inertia redirect
    },
    onError: (errors) => {
      console.error('Form submission failed:', errors)
    }
  })
}
</script>

