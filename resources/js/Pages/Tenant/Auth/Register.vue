<template>
  <div class="min-h-screen relative" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
    <!-- Simple Background Pattern -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center p-4">
      <div class="w-full max-w-md">
        <!-- Simple Header -->
        <div class="text-center mb-6">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-4 shadow-lg" 
               style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-slate-700 mb-2">Create Your School</h1>
          <p class="text-slate-600 text-sm">Start your digital transformation journey</p>
        </div>

        <!-- Simple Form -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl border border-slate-200 shadow-xl">
          <div class="p-6">
            <form @submit.prevent="submit" class="space-y-4">
              <!-- School Name Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">School Name</label>
                <div class="relative">
                  <input
                    v-model="form.tenant_name"
                    type="text"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Your School Name"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                  </svg>
                </div>
              </div>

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

              <!-- Plan Selection -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Subscription Plan</label>
                <div class="relative">
                  <select
                    v-model="form.plan_slug"
                    class="w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 appearance-none form-input-primary"
                    required
                  >
                    <option value="" class="bg-white text-slate-700">Select a plan</option>
                    <option v-for="plan in plans" :key="plan.slug" :value="plan.slug" class="bg-white text-slate-700">
                      {{ plan.name }} - ${{ plan.price }}/{{ plan.billing_cycle }}
                    </option>
                  </select>
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </div>
              </div>

              <!-- Admin Name Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Admin Name</label>
                <div class="relative">
                  <input
                    v-model="form.admin_name"
                    type="text"
                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Your Full Name"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                </div>
              </div>

              <!-- Admin Email Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Admin Email</label>
                <div class="relative">
                  <input
                    v-model="form.admin_email"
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

              <!-- Admin Password Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Admin Password</label>
                <div class="relative">
                  <input
                    v-model="form.admin_password"
                    :type="showPassword ? 'text' : 'password'"
                    class="w-full pl-10 pr-12 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Create a secure password"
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

              <!-- Admin Password Confirmation Field -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                <div class="relative">
                  <input
                    v-model="form.admin_password_confirmation"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    class="w-full pl-10 pr-12 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-700 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 transition-all duration-200 form-input-primary"
                    placeholder="Confirm your password"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  <button
                    type="button"
                    @click="showConfirmPassword = !showConfirmPassword"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors duration-200"
                  >
                    <svg v-if="showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268 2.943-9.542-7z"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Terms and Conditions -->
              <div class="flex items-start">
                <input
                  v-model="form.terms"
                  type="checkbox"
                  class="w-4 h-4 mt-1 bg-slate-50 border-slate-300 rounded focus:ring-2"
                  style="color: var(--primary-color); --tw-ring-color: var(--primary-color)"
                  required
                />
                <label class="ml-2 text-sm text-slate-600">
                  I agree to the 
                  <a href="#" class="font-medium transition-colors duration-200" style="color: var(--primary-color)">Terms of Service</a>
                  and
                  <a href="#" class="font-medium transition-colors duration-200" style="color: var(--primary-color)">Privacy Policy</a>
                </label>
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
                  <span>{{ form.processing ? 'Creating Account...' : 'Create Account' }}</span>
                </div>
              </button>
            </form>

            <!-- Simple Divider -->
            <div class="mt-6 pt-6 border-t border-slate-200">
              <div class="text-center">
                <span class="text-sm text-slate-500">Already have an account?</span>
              </div>
            </div>

            <!-- Login Link -->
            <div class="mt-4 text-center">
              <Link
                :href="route('login')"
                class="inline-flex items-center px-6 py-3 border border-slate-300 text-slate-700 bg-white rounded-xl hover:bg-slate-50 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 transition-all duration-200 font-medium text-sm shadow-sm"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Sign In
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

const props = defineProps({
  plans: {
    type: Array,
    default: () => []
  }
})

const showPassword = ref(false)
const showConfirmPassword = ref(false)

const form = useForm({
  tenant_name: '',
  domain: '',
  plan_slug: '',
  admin_name: '',
  admin_email: '',
  admin_password: '',
  admin_password_confirmation: '',
  terms: false,
})

const submit = () => {
  form.post(route('register.post'))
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
