<template>
  <TenantLayout :currentDomain="currentDomain">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Add New Teacher</h1>
          <p class="mt-1 text-sm text-gray-500">Create a new teacher account for your school</p>
        </div>
        <div class="flex items-center space-x-3">
          <Link
            :href="route('tenant.teachers.index', { domain: currentDomain })"
            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Teachers
          </Link>
        </div>
      </div>

      <!-- Form -->
      <div class="bg-white shadow rounded-lg">
        <form @submit.prevent="submit">
          <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
              <!-- Full Name -->
              <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700">
                  Full Name <span class="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  id="name"
                  v-model="form.name"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.name ? 'border-red-300' : ''
                  ]"
                  placeholder="Enter teacher's full name"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>

              <!-- Email -->
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                  Email Address <span class="text-red-500">*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  v-model="form.email"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.email ? 'border-red-300' : ''
                  ]"
                  placeholder="teacher@school.com"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
              </div>

              <!-- Phone -->
              <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input
                  type="tel"
                  id="phone"
                  v-model="form.phone"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.phone ? 'border-red-300' : ''
                  ]"
                  placeholder="+1 (555) 123-4567"
                />
                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
              </div>

              <!-- Password -->
              <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                  Password <span class="text-red-500">*</span>
                </label>
                <input
                  type="password"
                  id="password"
                  v-model="form.password"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.password ? 'border-red-300' : ''
                  ]"
                  placeholder="Enter password"
                />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
              </div>

              <!-- Confirm Password -->
              <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                  Confirm Password <span class="text-red-500">*</span>
                </label>
                <input
                  type="password"
                  id="password_confirmation"
                  v-model="form.password_confirmation"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.password_confirmation ? 'border-red-300' : ''
                  ]"
                  placeholder="Confirm password"
                />
                <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
              </div>

              <!-- Subjects -->
              <div class="sm:col-span-2">
                <label for="subjects" class="block text-sm font-medium text-gray-700">Subjects</label>
                <input
                  type="text"
                  id="subjects"
                  v-model="form.subjects"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.subjects ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., Mathematics, Physics, Chemistry (comma-separated)"
                />
                <p class="mt-1 text-sm text-gray-500">Enter subjects separated by commas</p>
                <p v-if="form.errors.subjects" class="mt-1 text-sm text-red-600">{{ form.errors.subjects }}</p>
              </div>

              <!-- Department -->
              <div>
                <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                <select
                  id="department"
                  v-model="form.department"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.department ? 'border-red-300' : ''
                  ]"
                >
                  <option value="">Select Department</option>
                  <option value="Mathematics">Mathematics</option>
                  <option value="Science">Science</option>
                  <option value="English">English</option>
                  <option value="Social Studies">Social Studies</option>
                  <option value="Physical Education">Physical Education</option>
                  <option value="Arts">Arts</option>
                  <option value="Computer Science">Computer Science</option>
                  <option value="Languages">Languages</option>
                </select>
                <p v-if="form.errors.department" class="mt-1 text-sm text-red-600">{{ form.errors.department }}</p>
              </div>

              <!-- Experience -->
              <div>
                <label for="experience" class="block text-sm font-medium text-gray-700">Years of Experience</label>
                <input
                  type="number"
                  id="experience"
                  v-model="form.experience"
                  min="0"
                  max="50"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.experience ? 'border-red-300' : ''
                  ]"
                  placeholder="0"
                />
                <p v-if="form.errors.experience" class="mt-1 text-sm text-red-600">{{ form.errors.experience }}</p>
              </div>

              <!-- Qualification -->
              <div class="sm:col-span-2">
                <label for="qualification" class="block text-sm font-medium text-gray-700">Qualification</label>
                <input
                  type="text"
                  id="qualification"
                  v-model="form.qualification"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.qualification ? 'border-red-300' : ''
                  ]"
                  placeholder="e.g., B.Ed, M.A Mathematics, Ph.D Physics"
                />
                <p v-if="form.errors.qualification" class="mt-1 text-sm text-red-600">{{ form.errors.qualification }}</p>
              </div>

              <!-- Address -->
              <div class="sm:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea
                  id="address"
                  v-model="form.address"
                  rows="3"
                  :class="[
                    'mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                    form.errors.address ? 'border-red-300' : ''
                  ]"
                  placeholder="Enter teacher's address..."
                />
                <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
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
                    Active (uncheck to make inactive)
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
                :href="route('tenant.teachers.index', { domain: currentDomain })"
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
                {{ form.processing ? 'Creating...' : 'Create Teacher' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  currentDomain: String,
})

// Extract currentDomain from props
const currentDomain = computed(() => props.currentDomain)

const form = useForm({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
  subjects: '',
  department: '',
  experience: '',
  qualification: '',
  address: '',
  is_active: true,
})

const submit = () => {
  form.post(route('tenant.teachers.store', { domain: currentDomain.value }), {
    onSuccess: () => {
      // Success handled by Inertia redirect
    },
    onError: (errors) => {
      console.error('Form submission failed:', errors)
    }
  })
}
</script>


