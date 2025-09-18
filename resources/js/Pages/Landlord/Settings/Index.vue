<template>
  <LandlordLayout>
    <template #header>
      <div class="flex items-center space-x-4">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg bg-gradient-to-br from-purple-500 to-blue-600">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <div>
          <h1 class="text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">System Settings</h1>
          <p class="text-slate-500 mt-1">Configure global system settings and preferences</p>
        </div>
      </div>
    </template>

    <div class="max-w-7xl mx-auto px-6 space-y-8">

      <!-- Settings Directory -->
      <div class="space-y-6">
        <!-- Directory Header -->
        <div class="flex items-center justify-between">
          <h3 class="text-xl font-semibold text-slate-800">Configuration Settings</h3>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
          <!-- General Settings -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200">
              <h2 class="text-lg font-semibold text-slate-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                General Settings
              </h2>
            </div>
            <div class="p-6">
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">System Name</label>
                  <input
                    v-model="form.system_name"
                    type="text"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="Enter system name"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">System Email</label>
                  <input
                    v-model="form.system_email"
                    type="email"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="Enter system email"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">Default Timezone</label>
                  <select
                    v-model="form.timezone"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                  >
                    <option value="UTC">UTC</option>
                    <option value="America/New_York">Eastern Time</option>
                    <option value="America/Chicago">Central Time</option>
                    <option value="America/Denver">Mountain Time</option>
                    <option value="America/Los_Angeles">Pacific Time</option>
                  </select>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">Default Currency</label>
                  <select
                    v-model="form.currency"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                  >
                    <option value="USD">USD - US Dollar</option>
                    <option value="EUR">EUR - Euro</option>
                    <option value="GBP">GBP - British Pound</option>
                    <option value="CAD">CAD - Canadian Dollar</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Email Settings -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200">
              <h2 class="text-lg font-semibold text-slate-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                Email Settings
              </h2>
            </div>
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">SMTP Host</label>
                  <input
                    v-model="form.smtp_host"
                    type="text"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="smtp.example.com"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">SMTP Port</label>
                  <input
                    v-model="form.smtp_port"
                    type="number"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="587"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">SMTP Username</label>
                  <input
                    v-model="form.smtp_username"
                    type="text"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="Enter SMTP username"
                  />
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-2">SMTP Password</label>
                  <input
                    v-model="form.smtp_password"
                    type="password"
                    class="form-input-primary w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    placeholder="Enter SMTP password"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Security Settings -->
          <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-4 border-b border-slate-200">
              <h2 class="text-lg font-semibold text-slate-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Security Settings
              </h2>
            </div>
            <div class="p-6">
              <div class="space-y-6">
                <div class="flex items-center p-4 bg-slate-50 rounded-xl">
                  <input
                    v-model="form.enable_2fa"
                    type="checkbox"
                    class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-slate-300 rounded"
                  />
                  <div class="ml-3">
                    <label class="block text-sm font-medium text-slate-800">Enable Two-Factor Authentication</label>
                    <p class="text-xs text-slate-500">Add an extra layer of security to user accounts</p>
                  </div>
                </div>

                <div class="flex items-center p-4 bg-slate-50 rounded-xl">
                  <input
                    v-model="form.enable_registration"
                    type="checkbox"
                    class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-slate-300 rounded"
                  />
                  <div class="ml-3">
                    <label class="block text-sm font-medium text-slate-800">Allow Public Registration</label>
                    <p class="text-xs text-slate-500">Let new users create accounts without invitation</p>
                  </div>
                </div>

                <div class="flex items-center p-4 bg-slate-50 rounded-xl">
                  <input
                    v-model="form.require_email_verification"
                    type="checkbox"
                    class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-slate-300 rounded"
                  />
                  <div class="ml-3">
                    <label class="block text-sm font-medium text-slate-800">Require Email Verification</label>
                    <p class="text-xs text-slate-500">Users must verify their email before accessing the system</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end">
            <button
              type="submit"
              :disabled="form.processing"
              class="px-8 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
            >
              {{ form.processing ? 'Saving...' : 'Save Settings' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </LandlordLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import LandlordLayout from '@/Layouts/LandlordLayout.vue'

const form = useForm({
  system_name: '',
  system_email: '',
  timezone: 'UTC',
  currency: 'USD',
  smtp_host: '',
  smtp_port: 587,
  smtp_username: '',
  smtp_password: '',
  enable_2fa: false,
  enable_registration: true,
  require_email_verification: true
})

const submit = () => {
  form.post(route('landlord.update-system-settings'), {
    onSuccess: () => {
      // Show success message
    }
  })
}
</script>
