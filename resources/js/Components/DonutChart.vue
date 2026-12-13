<script setup>
import { computed, onMounted, ref } from 'vue';
import { chartColors } from './ui';

const props = defineProps({ items: Array, centerLabel: String });
const ready = ref(false);
onMounted(() => requestAnimationFrame(() => (ready.value = true)));

const total = computed(() => props.items.reduce((a, i) => a + i.votes, 0));
const segments = computed(() => {
    let offset = 0;
    return props.items.map((i, idx) => {
        const pct = total.value ? (i.votes / total.value) * 100 : 0;
        const seg = { pct, offset, color: chartColors[idx % chartColors.length] };
        offset += pct;
        return seg;
    });
});
</script>

<template>
    <div class="relative mx-auto h-48 w-48">
        <svg viewBox="0 0 36 36" class="h-full w-full -rotate-90">
            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="currentColor" class="text-slate-100" stroke-width="4" />
            <circle
                v-for="(s, i) in segments" :key="i" cx="18" cy="18" r="15.9155" fill="none" stroke-width="4" stroke-linecap="butt"
                :stroke="s.color" :stroke-dasharray="`${ready ? Math.max(s.pct - 0.6, 0) : 0} 100`" :stroke-dashoffset="-s.offset"
                style="transition: stroke-dasharray 900ms cubic-bezier(0.2, 0.8, 0.2, 1)"
            />
        </svg>
        <div class="absolute inset-0 grid place-items-center text-center">
            <div><p class="text-3xl font-extrabold text-slate-900">{{ total }}</p><p class="text-xs uppercase tracking-wide text-slate-500">{{ centerLabel }}</p></div>
        </div>
    </div>
</template>
