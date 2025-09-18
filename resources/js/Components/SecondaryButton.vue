<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});

// Helper function to convert hex to RGB
const getRgbFromHex = (hex) => {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '139, 92, 246';
};

// Get current theme color from CSS variables or localStorage
const getCurrentThemeColor = () => {
    const cssVar = getComputedStyle(document.documentElement).getPropertyValue('--secondary-color');
    if (cssVar && cssVar.trim()) return cssVar.trim();
    
    const stored = localStorage.getItem('theme-secondary-color');
    return stored || '#8B5CF6';
};

// Hover effects
const handleHover = (event) => {
    const color = getCurrentThemeColor();
    const rgb = getRgbFromHex(color);
    event.target.style.backgroundColor = `rgba(${rgb}, 0.2)`;
};

const handleLeave = (event) => {
    const color = getCurrentThemeColor();
    const rgb = getRgbFromHex(color);
    event.target.style.backgroundColor = `rgba(${rgb}, 0.1)`;
};
</script>

<template>
    <button
        :type="type"
        class="inline-flex items-center rounded-md border px-4 py-2 text-xs font-semibold uppercase tracking-widest shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-25"
        style="border-color: var(--secondary-color); color: var(--secondary-color); background-color: rgba(var(--secondary-color-rgb), 0.1);"
        :style="{
            '--secondary-color-rgb': getRgbFromHex(getCurrentThemeColor())
        }"
        @mouseenter="handleHover"
        @mouseleave="handleLeave"
    >
        <slot />
    </button>
</template>