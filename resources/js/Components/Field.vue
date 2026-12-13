<script setup>
defineProps({ label: String, error: String });
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-slate-700">{{ label }}</span>
        <slot />
        <span v-if="error" class="mt-1 block text-sm text-rose-600">{{ error }}</span>
    </label>
</template>
