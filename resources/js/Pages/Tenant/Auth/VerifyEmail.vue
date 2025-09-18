<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    verificationLinkSent: {
        type: Boolean,
        default: false
    }
})

const form = useForm({})

const submit = () => {
    form.post(route('verification.send'))
}

const logout = () => {
    form.post(route('logout'))
}
</script>

<template>
    <div class="min-h-screen relative flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
        <!-- Simple Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
        </div>

        <div class="relative max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg" 
                     style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Verify Your Email</h2>
                <p class="text-gray-600">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?</p>
            </div>

            <!-- Verification Form -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 border border-slate-200 shadow-xl">
                <!-- Status Message -->
                <div v-if="verificationLinkSent" class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-green-800 text-sm font-medium">
                            A new verification link has been sent to the email address you provided during registration.
                        </p>
                    </div>
                </div>

                <!-- Resend Button -->
                <button
                    @click="submit"
                    :disabled="form.processing"
                    class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                    style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                >
                    <span v-if="form.processing" class="flex items-center justify-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sending...
                    </span>
                    <span v-else>Resend Verification Email</span>
                </button>

                <!-- Links -->
                <div class="mt-6 text-center space-y-2">
                    <p class="text-gray-600">
                        <Link :href="route('login')" class="font-medium transition-colors" style="color: var(--primary-color)">
                            Back to login
                        </Link>
                    </p>
                    <form @submit.prevent="logout" class="inline">
                        <button
                            type="submit"
                            class="font-medium transition-colors hover:text-gray-800"
                            style="color: var(--primary-color)"
                        >
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
