<script setup>
import { computed } from 'vue';
import { hashIndex, palette } from './ui';

const props = defineProps({ name: { type: String, default: '' }, size: { type: String, default: 'h-11 w-11 text-sm' } });
const initials = computed(() => props.name.split(' ').filter(Boolean).slice(0, 2).map((w) => w[0]).join('').toUpperCase());
const bg = computed(() => { const [a, b] = palette[hashIndex(props.name)]; return `linear-gradient(135deg, ${a}, ${b})`; });
</script>

<template>
    <span :class="[size, 'inline-grid shrink-0 place-items-center rounded-full font-bold text-white shadow-inner']" :style="{ background: bg }">{{ initials }}</span>
</template>
