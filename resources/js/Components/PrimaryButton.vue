<template>
    <button
        class="inline-flex items-center rounded-md border border-transparent px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2"
        style="background-color: var(--primary-color); box-shadow: 0 2px 4px 0 rgba(var(--primary-color-rgb), 0.3);"
        :style="{
            '--primary-color-rgb': getRgbFromHex(getCurrentThemeColor())
        }"
        @mouseenter="handleHover"
        @mouseleave="handleLeave"
    >
        <slot />
    </button>
</template>

<script setup>
// Helper function to convert hex to RGB
const getRgbFromHex = (hex) => {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '59, 130, 246';
};

// Get current theme color from CSS variables or localStorage
const getCurrentThemeColor = () => {
    const cssVar = getComputedStyle(document.documentElement).getPropertyValue('--primary-color');
    if (cssVar && cssVar.trim()) return cssVar.trim();
    
    const stored = localStorage.getItem('theme-primary-color');
    return stored || '#8B5CF6';
};

// Hover effects
const handleHover = (event) => {
    const color = getCurrentThemeColor();
    const rgb = getRgbFromHex(color);
    event.target.style.backgroundColor = `rgba(${rgb}, 0.8)`;
};

const handleLeave = (event) => {
    const color = getCurrentThemeColor();
    event.target.style.backgroundColor = color;
};
</script>
