<script setup>
import { ref } from 'vue';
import { Moon, Sun } from 'lucide-vue-next';

const dark = ref(document.documentElement.classList.contains('dark'));
const toggle = () => {
    dark.value = !dark.value;
    document.documentElement.classList.toggle('dark', dark.value);
    try { localStorage.setItem('theme', dark.value ? 'dark' : 'light'); } catch (e) { /* storage unavailable */ }
};
</script>

<template>
    <button class="rounded-xl p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800" :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'" @click="toggle">
        <Sun v-if="dark" class="h-5 w-5" />
        <Moon v-else class="h-5 w-5" />
    </button>
</template>
