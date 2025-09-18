<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
  email: '',
})

const submit = () => {
  form.post(route('password.email'))
}
</script>

<template>
  <div class="min-h-screen relative" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
    <!-- Simple Background Pattern -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center p-4">
      <div class="w-full max-w-md">
        <!-- Header Section -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl mb-4 shadow-2xl transform hover:scale-105 transition-transform duration-300" 
               style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
          </div>
          <h1 class="text-3xl font-bold text-gray-800 mb-2">Forgot Password</h1>
          <p class="text-gray-600">Enter your email to receive a reset link</p>
        </div>

        <!-- Forgot Password Form -->
        <div class="bg-white rounded-3xl shadow-2xl border-0 overflow-hidden">
          <!-- Form Header Bar -->
          <div class="px-6 py-4" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
            <h2 class="text-xl font-bold text-white text-center">Reset Password</h2>
          </div>

          <div class="p-6">
            <form @submit.prevent="submit" class="space-y-5">
              <!-- Email Field -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--primary-color)">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                  </div>
                  <input
                    v-model="form.email"
                    type="email"
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none focus:bg-white transition-all duration-300 hover:border-gray-300 form-input-primary"
                    placeholder="Enter your email address"
                    required
                  />
                </div>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="form.processing"
                class="w-full text-white py-3 px-6 rounded-xl font-bold text-lg focus:outline-none focus:ring-4 transform transition-all duration-300 hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none shadow-xl"
                style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark)); focus:ring-color: var(--primary-color-20)"
              >
                <div class="flex items-center justify-center space-x-2">
                  <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  <span>{{ form.processing ? 'Sending...' : 'Send Reset Link' }}</span>
                </div>
              </button>
            </form>

            <!-- Divider -->
            <div class="mt-6">
              <div class="relative">
                <div class="absolute inset-y-0 flex items-center">
                  <div class="w-full border-t-2 border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                  <span class="px-3 bg-white text-gray-500 font-medium">Remember your password?</span>
                </div>
              </div>
            </div>

            <!-- Login Link -->
            <div class="mt-6 text-center">
              <Link
                :href="route('login')"
                class="inline-flex items-center px-6 py-3 border-2 rounded-xl focus:outline-none focus:ring-4 transition-all duration-300 hover:scale-105 font-semibold"
                style="border-color: var(--primary-color-20); color: var(--primary-color); background-color: var(--primary-color-10); hover:background-color: var(--primary-color-20); focus:ring-color: var(--primary-color-20)"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Back to Sign In
              </Link>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="mt-6 text-center">
          <p class="text-gray-500 text-sm">We'll send you a secure link to reset your password</p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.animation-delay-1000 {
  animation-delay: 1s;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-3000 {
  animation-delay: 3s;
}
</style>