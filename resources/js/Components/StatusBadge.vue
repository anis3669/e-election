<script setup>
defineProps({ status: String });
const styles = {
    open: 'bg-emerald-100 text-emerald-700',
    upcoming: 'bg-amber-100 text-amber-700',
    closed: 'bg-slate-200 text-slate-600',
};
const dots = { open: 'bg-emerald-500', upcoming: 'bg-amber-500', closed: 'bg-slate-400' };
</script>

<template>
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize" :class="styles[status]">
        <span class="relative flex h-2 w-2">
            <span v-if="status === 'open'" class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75" />
            <span class="relative inline-flex h-2 w-2 rounded-full" :class="dots[status]" />
        </span>
        {{ status }}
    </span>
</template>
