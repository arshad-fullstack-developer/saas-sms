<template>
    <button class="w-full text-left p-4 bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-xl transition-all duration-200 group">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" :class="iconBgColor">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="action.icon" />
                </svg>
            </div>
            <div>
                <p class="font-medium text-gray-900">{{ action.name }}</p>
                <p class="text-sm text-gray-600">{{ action.description }}</p>
            </div>
        </div>
    </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    action: Object
});

const iconBgColor = computed(() => {
    const colors = {
        blue: 'bg-gradient-to-r from-blue-500 to-indigo-600',
        green: 'bg-gradient-to-r from-green-500 to-emerald-600',
        purple: 'bg-gradient-to-r from-purple-500 to-pink-600',
        orange: 'bg-gradient-to-r from-orange-500 to-red-600',
        red: 'bg-gradient-to-r from-red-500 to-pink-600'
    };
    return colors[props.action.color] || colors.blue;
});
</script>
