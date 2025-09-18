<template>
    <div class="bg-white rounded-2xl border border-blue-200 shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">{{ title }}</h3>
                <button v-if="action" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                    {{ action }}
                </button>
            </div>
        </div>
        <div class="p-6">
            <slot />
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: String,
    action: String
});
</script>
