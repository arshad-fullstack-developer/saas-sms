<template>
    <div class="bg-white rounded-2xl p-6 border border-blue-200 shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">{{ title }}</p>
                <p class="text-3xl font-bold text-gray-900 capitalize">{{ value }}</p>
                <p class="text-sm font-medium" :class="subtitleColor">{{ subtitle }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg" :class="iconBgColor">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icon" />
                </svg>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: String,
    value: [String, Number],
    subtitle: String,
    icon: String,
    color: {
        type: String,
        default: 'blue'
    }
});

const iconBgColor = computed(() => {
    const colors = {
        blue: 'bg-gradient-to-r from-blue-500 to-indigo-600',
        indigo: 'bg-gradient-to-r from-indigo-500 to-purple-600',
        orange: 'bg-gradient-to-r from-orange-500 to-red-500',
        green: 'bg-gradient-to-r from-green-500 to-emerald-600',
        purple: 'bg-gradient-to-r from-purple-500 to-pink-600',
        red: 'bg-gradient-to-r from-red-500 to-pink-600'
    };
    return colors[props.color] || colors.blue;
});

const subtitleColor = computed(() => {
    const colors = {
        blue: 'text-blue-600',
        indigo: 'text-indigo-600',
        orange: 'text-orange-600',
        green: 'text-green-600',
        purple: 'text-purple-600',
        red: 'text-red-600'
    };
    return colors[props.color] || colors.blue;
});
</script>
