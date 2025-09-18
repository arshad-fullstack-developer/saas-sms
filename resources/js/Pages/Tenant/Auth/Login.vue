<template>
  <div class="min-h-screen relative" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
    <!-- Simple Background Pattern -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center p-4">
      <div class="w-full max-w-sm">
        <!-- Simple Header -->
        <div class="text-center mb-6">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-4 shadow-lg" 
               style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-slate-700 mb-2">Welcome Back</h1>
          <p class="text-slate-600 text-sm">Sign in to your account</p>
        </div>

        <!-- Simple Form -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl">
          <div class="p-6">
            <form @submit.prevent="submit" class="space-y-4">
              <!-- Domain Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">School Domain</label>
                <div class="relative">
                  <input
                    v-model="form.domain"
                    type="text"
                    class="w-full pl-10 pr-20 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="your-school"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                  </svg>
                  <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-xs text-slate-500 font-medium">.schoolsaas.com</span>
                </div>
              </div>

              <!-- Email Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <div class="relative">
                  <input
                    v-model="form.email"
                    type="email"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="admin@school.com"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                  </svg>
                </div>
              </div>

              <!-- Password Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                <div class="relative">
                  <input
                    v-model="form.password"
                    :type="showPassword ? 'text' : 'password'"
                    class="w-full pl-10 pr-12 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Enter password"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors duration-200"
                  >
                    <svg v-if="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268 2.943-9.542-7z"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Remember Me & Forgot Password -->
              <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer">
                  <input
                    v-model="form.remember"
                    type="checkbox"
                    class="w-4 h-4 bg-slate-50 border-slate-300 rounded focus:ring-2"
                    style="color: var(--primary-color); --tw-ring-color: var(--primary-color)"
                  />
                  <span class="ml-2 text-sm text-slate-600">Remember me</span>
                </label>
                <Link
                  :href="route('password.request')"
                  class="text-sm font-medium transition-colors duration-200"
                  style="color: var(--primary-color)"
                >
                  Forgot password?
                </Link>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="form.processing"
                class="w-full text-white py-3 px-4 rounded-xl font-semibold focus:outline-none focus:ring-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg"
                style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark)); box-shadow: 0 4px 14px 0 rgba(59, 130, 246, 0.3);"
              >
                <div class="flex items-center justify-center space-x-2">
                  <svg v-if="form.processing" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>{{ form.processing ? 'Signing in...' : 'Sign In' }}</span>
                </div>
              </button>
            </form>

            <!-- Simple Divider -->
            <div class="mt-6 pt-6 border-t border-slate-200">
              <div class="text-center">
                <span class="text-sm text-slate-500">New to our platform?</span>
              </div>
            </div>

            <!-- Register Link -->
            <div class="mt-4 text-center">
              <Link
                :href="route('register')"
                class="inline-flex items-center px-6 py-3 border border-slate-300 text-slate-700 bg-white rounded-xl hover:bg-slate-50 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 transition-all duration-200 font-medium text-sm shadow-sm"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                Create New Account
              </Link>
            </div>
          </div>
        </div>

        <!-- Simple Footer -->
        <div class="mt-6 text-center">
          <p class="text-slate-500 text-xs">Secure school management system</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'

const showPassword = ref(false)

const form = useForm({
  domain: '',
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post(route('login.post'))
}
</script>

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
