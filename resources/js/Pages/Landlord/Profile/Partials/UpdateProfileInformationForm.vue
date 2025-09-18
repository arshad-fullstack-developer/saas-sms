<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
      <input
        v-model="form.name"
        type="text"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.name }"
        placeholder="Enter your full name"
        required
      />
      <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
      <input
        v-model="form.email"
        type="email"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.email }"
        placeholder="Enter your email address"
        required
      />
      <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
      <input
        v-model="form.phone"
        type="tel"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.phone }"
        placeholder="Enter your phone number"
      />
      <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
      <textarea
        v-model="form.bio"
        rows="4"
        class="form-input-primary w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
        :class="{ 'border-red-500': form.errors.bio }"
        placeholder="Tell us about yourself..."
      ></textarea>
      <p v-if="form.errors.bio" class="mt-1 text-sm text-red-600">{{ form.errors.bio }}</p>
    </div>

    <div class="flex justify-end">
      <button
        type="submit"
        :disabled="form.processing"
        class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-lg hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        {{ form.processing ? 'Saving...' : 'Save Profile' }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  user: Object
})

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  phone: props.user.phone || '',
  bio: props.user.bio || ''
})

const submit = () => {
  form.put(route('landlord.profile.update'), {
    onSuccess: () => {
      // Show success message
    }
  })
}
</script>









