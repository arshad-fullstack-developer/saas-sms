<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="closeModal"></div>
        
        <!-- Modal -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white shadow-2xl transition-all">
                <!-- Header -->
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex items-center space-x-3">
                        <div :class="[
                            'w-10 h-10 rounded-xl flex items-center justify-center',
                            getIconBgClass()
                        ]">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getIconPath()" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">{{ title }}</h3>
                            <p class="text-sm text-slate-500">{{ subtitle }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="px-6 py-4">
                    <p class="text-slate-600">{{ message }}</p>
                    
                    <!-- Additional Info -->
                    <div v-if="additionalInfo" class="mt-4 p-3 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-600">{{ additionalInfo }}</p>
                    </div>
                    
                    <!-- Input Field for Confirmation -->
                    <div v-if="requireInput" class="mt-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Type "{{ confirmationText }}" to confirm:
                        </label>
                        <input 
                            v-model="inputValue"
                            type="text" 
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            :placeholder="`Type ${confirmationText} to confirm`"
                        />
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="px-6 py-4 bg-slate-50 flex items-center justify-end space-x-3">
                    <button 
                        @click="closeModal"
                        class="px-4 py-2 text-slate-600 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors font-medium"
                    >
                        Cancel
                    </button>
                    <button 
                        @click="confirmAction"
                        :disabled="isLoading || (requireInput && inputValue !== confirmationText)"
                        :class="[
                            'px-6 py-2 text-white rounded-lg font-medium transition-all duration-200 flex items-center space-x-2',
                            getButtonClass(),
                            (isLoading || (requireInput && inputValue !== confirmationText)) 
                                ? 'opacity-50 cursor-not-allowed' 
                                : 'hover:shadow-lg transform hover:-translate-y-0.5'
                        ]"
                    >
                        <svg v-if="isLoading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>{{ isLoading ? 'Processing...' : confirmButtonText }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    type: {
        type: String,
        default: 'delete', // 'delete', 'suspend', 'activate', 'custom'
        validator: (value) => ['delete', 'suspend', 'activate', 'custom'].includes(value)
    },
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String,
        default: ''
    },
    message: {
        type: String,
        required: true
    },
    additionalInfo: {
        type: String,
        default: ''
    },
    confirmButtonText: {
        type: String,
        default: ''
    },
    requireInput: {
        type: Boolean,
        default: false
    },
    confirmationText: {
        type: String,
        default: 'DELETE'
    },
    isLoading: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close', 'confirm']);

const inputValue = ref('');

// Watch for modal close to reset input
watch(() => props.isOpen, (newValue) => {
    if (!newValue) {
        inputValue.value = '';
    }
});

const closeModal = () => {
    emit('close');
};

const confirmAction = () => {
    if (props.requireInput && inputValue.value !== props.confirmationText) {
        return;
    }
    emit('confirm');
};

const getIconBgClass = () => {
    switch (props.type) {
        case 'delete':
            return 'bg-gradient-to-r from-red-500 to-red-600';
        case 'suspend':
            return 'bg-gradient-to-r from-yellow-500 to-orange-500';
        case 'activate':
            return 'bg-gradient-to-r from-green-500 to-emerald-500';
        default:
            return 'bg-gradient-to-r from-blue-500 to-blue-600';
    }
};

const getButtonClass = () => {
    switch (props.type) {
        case 'delete':
            return 'bg-gradient-to-r from-red-500 to-red-600';
        case 'suspend':
            return 'bg-gradient-to-r from-yellow-500 to-orange-500';
        case 'activate':
            return 'bg-gradient-to-r from-green-500 to-emerald-500';
        default:
            return 'bg-gradient-to-r from-blue-500 to-blue-600';
    }
};

const getIconPath = () => {
    switch (props.type) {
        case 'delete':
            return 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16';
        case 'suspend':
            return 'M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z';
        case 'activate':
            return 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z';
        default:
            return 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
    }
};
</script>

<style scoped>
/* Custom animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.fixed.inset-0.z-50 {
    animation: fadeIn 0.2s ease-out;
}
</style>

