<template>
    <div class="min-h-screen relative" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
        <!-- Simple Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
        </div>

        <div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8">
                <!-- Header -->
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg" 
                         style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Two-Factor Authentication</h2>
                    <p class="text-gray-600">Please confirm access to your account by entering the authentication code provided by your authenticator application.</p>
                </div>

                <!-- Two Factor Challenge Form -->
                <form @submit.prevent="submit" class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 border border-slate-200 shadow-xl">
                    <!-- Recovery Code Toggle -->
                    <div class="mb-6">
                        <button
                            type="button"
                            @click="recovery = !recovery"
                            class="font-medium transition-colors"
                            style="color: var(--primary-color)"
                        >
                            {{ recovery ? 'Use authentication code' : 'Use a recovery code' }}
                        </button>
                    </div>

                    <!-- Authentication Code -->
                    <div v-if="!recovery" class="mb-6">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Authentication Code
                        </label>
                        <input
                            id="code"
                            v-model="form.code"
                            type="text"
                            required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-300 form-input-primary"
                            placeholder="Enter your authentication code"
                            autocomplete="one-time-code"
                        />
                        <div v-if="form.errors.code" class="text-red-500 text-sm mt-1">
                            {{ form.errors.code }}
                        </div>
                    </div>

                    <!-- Recovery Code -->
                    <div v-if="recovery" class="mb-6">
                        <label for="recovery_code" class="block text-sm font-medium text-gray-700 mb-2">
                            Recovery Code
                        </label>
                        <input
                            id="recovery_code"
                            v-model="form.recovery_code"
                            type="text"
                            required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-300 form-input-primary"
                            placeholder="Enter your recovery code"
                        />
                        <div v-if="form.errors.recovery_code" class="text-red-500 text-sm mt-1">
                            {{ form.errors.recovery_code }}
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                    >
                        <span v-if="form.processing" class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Verifying...
                        </span>
                        <span v-else>Verify</span>
                    </button>

                    <!-- Back to Login -->
                    <div class="text-center mt-6">
                        <p class="text-gray-600">
                            <Link :href="route('login')" class="font-medium transition-colors" style="color: var(--primary-color)">
                                Back to login
                            </Link>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'

const recovery = ref(false)

const form = useForm({
    code: '',
    recovery_code: ''
})

const submit = () => {
    form.post(route('two-factor.login'))
}
</script>

