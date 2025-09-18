<template>
    <span :class="badgeClasses">
        {{ status }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: String
});

const badgeClasses = computed(() => {
    const baseClasses = 'px-3 py-1 rounded-full text-xs font-semibold';
    const statusClasses = {
        active: 'bg-green-100 text-green-800',
        trial: 'bg-orange-100 text-orange-800',
        inactive: 'bg-red-100 text-red-800',
        pending: 'bg-yellow-100 text-yellow-800'
    };
    return `${baseClasses} ${statusClasses[props.status] || statusClasses.inactive}`;
});
</script>
