<template>
    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors">
        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-gray-900 font-semibold text-sm">{{ activity.title }}</p>
            <p class="text-gray-600 text-sm">{{ activity.description }}</p>
        </div>
        <span class="text-gray-500 text-xs font-medium bg-white px-3 py-1 rounded-lg border">{{ activity.time }}</span>
    </div>
</template>

<script setup>
defineProps({
    activity: Object
});
</script>
