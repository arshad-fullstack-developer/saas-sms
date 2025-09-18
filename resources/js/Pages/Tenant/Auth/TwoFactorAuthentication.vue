<template>
    <div class="min-h-screen relative py-12 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, var(--background-color-light), var(--primary-color-10), var(--background-color-light))">
        <!-- Simple Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: linear-gradient(45deg, transparent 40%, var(--primary-color-20) 50%, transparent 60%); background-size: 100px 100px;"></div>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Two-Factor Authentication</h1>
                <p class="text-gray-600">Add additional security to your account using two-factor authentication.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Enable Two-Factor Authentication -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 border border-slate-200 shadow-xl">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Enable Two-Factor Authentication</h2>
                    
                    <div v-if="!enabled" class="space-y-6">
                        <p class="text-gray-600">
                            Two-factor authentication adds an additional layer of security to your account by requiring more than just a password to sign in.
                        </p>
                        
                        <button
                            @click="enableTwoFactorAuthentication"
                            :disabled="enabling"
                            class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                            style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                        >
                            <span v-if="enabling" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Enabling...
                            </span>
                            <span v-else>Enable</span>
                        </button>
                    </div>

                    <div v-else class="space-y-6">
                        <div v-if="showingQrCode" class="space-y-6">
                            <div class="text-center">
                                <p class="text-gray-600 mb-4">
                                    Two-factor authentication is now enabled. Scan the following QR code using your phone's authenticator application.
                                </p>
                                <div class="inline-block p-4 bg-white border border-gray-300 rounded-lg">
                                    <div v-html="qrCode"></div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <p class="text-gray-600">
                                    Setup Key: <code class="bg-gray-100 px-2 py-1 rounded text-sm">{{ setupKey }}</code>
                                </p>
                                
                                <p class="text-gray-600">
                                    Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                                </p>

                                <div class="grid grid-cols-2 gap-2">
                                    <div v-for="code in recoveryCodes" :key="code" class="bg-gray-100 px-3 py-2 rounded text-sm font-mono text-center">
                                        {{ code }}
                                    </div>
                                </div>
                            </div>

                            <button
                                @click="showingQrCode = false"
                                class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg"
                                style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                            >
                                Finish Setup
                            </button>
                        </div>

                        <div v-else class="space-y-6">
                            <div class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-xl">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-green-800 font-medium">Two-factor authentication is enabled.</span>
                                </div>
                            </div>

                            <button
                                @click="showRecoveryCodes"
                                class="w-full bg-gray-600 hover:bg-gray-700 text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg"
                            >
                                Regenerate Recovery Codes
                            </button>

                            <button
                                @click="disableTwoFactorAuthentication"
                                :disabled="disabling"
                                class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                            >
                                <span v-if="disabling" class="flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Disabling...
                                </span>
                                <span v-else>Disable</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recovery Codes -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 border border-slate-200 shadow-xl">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Recovery Codes</h2>
                    
                    <div v-if="showingRecoveryCodes" class="space-y-6">
                        <p class="text-gray-600">
                            Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two-factor authentication device is lost.
                        </p>

                        <div class="grid grid-cols-2 gap-2">
                            <div v-for="code in recoveryCodes" :key="code" class="bg-gray-100 px-3 py-2 rounded text-sm font-mono text-center">
                                {{ code }}
                            </div>
                        </div>

                        <button
                            @click="showingRecoveryCodes = false"
                            class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg"
                            style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                        >
                            Close
                        </button>
                    </div>

                    <div v-else class="space-y-6">
                        <p class="text-gray-600">
                            Recovery codes are used to access your account in the event you cannot receive two-factor authentication codes.
                        </p>

                        <button
                            @click="showRecoveryCodes"
                            class="w-full text-white py-3 px-4 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg"
                            style="background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark))"
                        >
                            Show Recovery Codes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

const enabled = ref(false)
const enabling = ref(false)
const disabling = ref(false)
const showingQrCode = ref(false)
const showingRecoveryCodes = ref(false)
const qrCode = ref('')
const setupKey = ref('')
const recoveryCodes = ref([])

const enableTwoFactorAuthentication = () => {
    enabling.value = true
    // Simulate API call
    setTimeout(() => {
        enabled.value = true
        showingQrCode.value = true
        enabling.value = false
        qrCode.value = '<div class="w-32 h-32 bg-gray-200 rounded"></div>'
        setupKey.value = 'ABCDEFGHIJKLMNOP'
        recoveryCodes.value = ['12345678', '87654321', '11111111', '22222222', '33333333', '44444444', '55555555', '66666666']
    }, 1000)
}

const disableTwoFactorAuthentication = () => {
    disabling.value = true
    // Simulate API call
    setTimeout(() => {
        enabled.value = false
        disabling.value = false
    }, 1000)
}

const showRecoveryCodes = () => {
    showingRecoveryCodes.value = true
}
</script>

