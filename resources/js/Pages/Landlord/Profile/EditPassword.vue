<template>
  <LandlordLayout>
    <template #header>
      <div class="flex items-center space-x-4">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-lg" style="background-color: var(--primary-color)">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-700">Change Password</h1>
          <p class="text-slate-500">Update your account password</p>
        </div>
      </div>
    </template>

    <div class="max-w-2xl mx-auto">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="p-6">
          <form @submit.prevent="submit" class="space-y-6">
            <!-- Current Password -->
            <div>
              <label for="current_password" class="block text-sm font-medium text-slate-700 mb-2">
                Current Password
              </label>
              <input
                id="current_password"
                v-model="form.current_password"
                type="password"
                class="form-input-primary w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                :class="{ 'border-red-500 focus:ring-red-500': form.errors.current_password }"
                required
              />
              <div v-if="form.errors.current_password" class="mt-1 text-sm text-red-600">
                {{ form.errors.current_password }}
              </div>
            </div>

            <!-- New Password -->
            <div>
              <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                New Password
              </label>
              <input
                id="password"
                v-model="form.password"
                type="password"
                class="form-input-primary w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                :class="{ 'border-red-500 focus:ring-red-500': form.errors.password }"
                required
              />
              <div v-if="form.errors.password" class="mt-1 text-sm text-red-600">
                {{ form.errors.password }}
              </div>
            </div>

            <!-- Confirm Password -->
            <div>
              <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                Confirm New Password
              </label>
              <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                class="form-input-primary w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200"
                :class="{ 'border-red-500 focus:ring-red-500': form.errors.password_confirmation }"
                required
              />
              <div v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">
                {{ form.errors.password_confirmation }}
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-3 pt-4">
              <Link
                :href="route('landlord.profile.index')"
                class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition-all duration-200"
              >
                Cancel
              </Link>
              <button
                type="submit"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                style="background-color: var(--primary-color); focus:ring-color: var(--primary-color);"
              >
                <span v-if="form.processing" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Updating...
                </span>
                <span v-else>Update Password</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </LandlordLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import LandlordLayout from '@/Layouts/LandlordLayout.vue';

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.put(route('landlord.profile.password.update'), {
    onSuccess: () => {
      form.reset();
    },
  });
};
</script>









