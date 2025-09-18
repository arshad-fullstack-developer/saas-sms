<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
      <input
        v-model="form.current_password"
        type="password"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.current_password }"
        placeholder="Enter your current password"
        required
      />
      <p v-if="form.errors.current_password" class="mt-1 text-sm text-red-600">{{ form.errors.current_password }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
      <input
        v-model="form.password"
        type="password"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.password }"
        placeholder="Enter your new password"
        required
      />
      <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
      <input
        v-model="form.password_confirmation"
        type="password"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.password_confirmation }"
        placeholder="Confirm your new password"
        required
      />
      <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
    </div>

    <div class="flex justify-end">
      <button
        type="submit"
        :disabled="form.processing"
        class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        {{ form.processing ? 'Updating...' : 'Update Password' }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: ''
})

const submit = () => {
  form.put(route('landlord.profile.password.update'), {
    onSuccess: () => {
      form.reset()
      // Show success message
    }
  })
}
</script>









