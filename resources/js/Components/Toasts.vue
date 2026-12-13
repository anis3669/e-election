<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle2 } from 'lucide-vue-next';

const page = usePage();
const toasts = ref([]);
let id = 0;

const push = (type, text) => {
    const t = { id: ++id, type, text };
    toasts.value.push(t);
    setTimeout(() => (toasts.value = toasts.value.filter((x) => x.id !== t.id)), 5000);
};

watch(() => page.props.flash, (f) => {
    if (f?.success) push('success', f.success);
    if (f?.error) push('error', f.error);
}, { immediate: true });
</script>

<template>
    <div class="pointer-events-none fixed right-4 top-4 z-[60] flex w-80 max-w-[calc(100vw-2rem)] flex-col gap-2">
        <TransitionGroup enter-active-class="transition duration-300" enter-from-class="translate-x-6 opacity-0" leave-active-class="transition duration-200" leave-to-class="opacity-0">
            <div
                v-for="t in toasts" :key="t.id"
                class="pointer-events-auto flex items-start gap-3 rounded-xl border p-3.5 text-sm shadow-lg backdrop-blur"
                :class="t.type === 'success' ? 'border-emerald-200 bg-emerald-50/95 text-emerald-800' : 'border-rose-200 bg-rose-50/95 text-rose-800'"
            >
                <CheckCircle2 v-if="t.type === 'success'" class="mt-0.5 h-5 w-5 shrink-0" />
                <AlertCircle v-else class="mt-0.5 h-5 w-5 shrink-0" />
                <p>{{ t.text }}</p>
            </div>
        </TransitionGroup>
    </div>
</template>
