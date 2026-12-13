<script setup>
defineProps({ label: String, value: [Number, String], hint: String });
</script>

<template>
    <div class="card relative overflow-hidden">
        <div class="absolute -right-6 -top-6 h-20 w-20 rounded-full bg-indigo-500/10" />
        <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-wide text-slate-500">
            <slot name="icon" /> {{ label }}
        </div>
        <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ value }}</p>
        <p v-if="hint" class="mt-1 text-xs text-slate-500">{{ hint }}</p>
    </div>
</template>
