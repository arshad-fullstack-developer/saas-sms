<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Delete Account</h3>
          <div class="mt-2 text-sm text-red-700">
            <p>Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
          </div>
        </div>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
      <input
        v-model="form.password"
        type="password"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.password }"
        placeholder="Enter your password to confirm"
        required
      />
      <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
    </div>

    <div class="flex items-center">
      <input
        v-model="form.confirm_delete"
        type="checkbox"
        class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
        required
      />
      <label class="ml-2 block text-sm text-gray-900">
        I understand that this action cannot be undone and will permanently delete my account and all associated data.
      </label>
    </div>

    <div class="flex justify-end">
      <button
        type="submit"
        :disabled="form.processing || !form.confirm_delete"
        class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        {{ form.processing ? 'Deleting...' : 'Delete Account' }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  password: '',
  confirm_delete: false
})

const submit = () => {
  if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
    form.delete(route('landlord.profile.destroy'), {
      onSuccess: () => {
        // Redirect to login or home page
      }
    })
  }
}
</script>









