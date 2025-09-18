<template>
  <div class="min-h-screen flex items-center justify-center" style="background-color: var(--background-color-light)">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
    </div>

    <div class="relative w-full max-w-md">
      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-light))">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Verify Your Email</h1>
        <p class="text-gray-600 mt-2">Please verify your email address to continue</p>
      </div>

      <!-- Content -->
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center">
          <div class="mb-6">
            <div class="mx-auto w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Email Verification Required</h3>
            <p class="text-gray-600 text-sm">
              We've sent a verification link to your email address. Please check your inbox and click the link to verify your email.
            </p>
          </div>

          <div class="space-y-4">
            <button
              @click="resendVerification"
              :disabled="form.processing"
              class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-2 px-4 rounded-md hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200"
            >
              {{ form.processing ? 'Sending...' : 'Resend Verification Email' }}
            </button>

            <Link
              :href="route('landlord.logout')"
              method="post"
              class="block w-full text-center text-gray-600 hover:text-gray-800 py-2 px-4 rounded-md hover:bg-gray-50 transition duration-200"
            >
              Sign Out
            </Link>
          </div>
        </div>
      </div>

      <!-- Status Message -->
      <div v-if="status" class="mt-4 p-4 bg-green-50 border border-green-200 rounded-md">
        <p class="text-sm text-green-800">{{ status }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps({
  status: String
})

const form = useForm({})

const resendVerification = () => {
  form.post(route('verification.send'))
}
</script>









