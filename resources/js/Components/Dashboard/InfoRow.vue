<template>
    <div class="flex justify-between items-center">
        <span class="text-gray-600 font-medium">{{ label }}:</span>
        <slot>
            <span class="text-gray-900 font-semibold">{{ value }}</span>
        </slot>
    </div>
</template>

<script setup>
defineProps({
    label: String,
    value: String
});
</script>
