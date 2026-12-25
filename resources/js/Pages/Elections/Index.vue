<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { CalendarClock, CheckCircle2, Search, Vote } from 'lucide-vue-next';
import StatusBadge from '../../Components/StatusBadge.vue';
import CountdownLabel from '../../Components/CountdownLabel.vue';
import { fmt } from '../../Components/ui';

const props = defineProps({ elections: Array });
const tab = ref('all');
const q = ref('');
const tabs = ['all', 'open', 'upcoming', 'closed'];

const counts = computed(() => Object.fromEntries(tabs.map((t) => [t, t === 'all' ? props.elections.length : props.elections.filter((e) => e.status === t).length])));
const list = computed(() => props.elections.filter((e) => (tab.value === 'all' || e.status === tab.value) && e.title.toLowerCase().includes(q.value.toLowerCase())));

const progress = (e) => {
    const s = new Date(e.starts_at).getTime(), n = new Date(e.ends_at).getTime();
    return Math.min(100, Math.max(0, ((Date.now() - s) / (n - s)) * 100));
};
</script>

<template>
    <Head title="Elections" />
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Elections</h1><p class="mt-1 text-slate-500">Find an election and make your voice count.</p></div>
        <div class="relative w-full sm:w-72"><Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input v-model="q" class="input mt-0 pl-9" placeholder="Search elections…" aria-label="Search elections by title" /></div>
    </div>

    <div class="mt-6 inline-flex rounded-xl border border-slate-200 p-1" style="background: var(--surface)">
        <button v-for="t in tabs" :key="t" :class="['rounded-lg px-4 py-1.5 text-sm font-medium capitalize transition', tab === t ? 'bg-indigo-600 text-white shadow' : 'text-slate-600 hover:text-slate-900']" :aria-pressed="tab === t" @click="tab = t">
            {{ t }} <span :class="['ml-1 text-xs', tab === t ? 'text-indigo-100' : 'text-slate-400']">{{ counts[t] }}</span>
        </button>
    </div>

    <div v-if="!list.length" class="card mt-8 py-16 text-center">
        <Vote class="mx-auto h-10 w-10 text-slate-300" />
        <p class="mt-3 font-semibold text-slate-700">No elections found</p>
        <p class="text-sm text-slate-500">Try another filter or check back soon.</p>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <Link v-for="e in list" :key="e.slug" :href="`/elections/${e.slug}`" class="card group flex flex-col transition hover:-translate-y-1 hover:border-indigo-300">
            <div class="flex items-start justify-between gap-3">
                <h2 class="font-semibold leading-snug text-slate-900 group-hover:text-indigo-700">{{ e.title }}</h2>
                <StatusBadge :status="e.status" />
            </div>
            <p class="mt-2 line-clamp-2 flex-1 text-sm text-slate-600">{{ e.description }}</p>
            <div v-if="e.status === 'open'" class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-linear-to-r from-indigo-500 to-violet-500" :style="{ width: progress(e) + '%' }" /></div>
            <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><CalendarClock class="h-3.5 w-3.5" /> <CountdownLabel :status="e.status" :starts="e.starts_at" :ends="e.ends_at" /></span>
                <span v-if="e.has_voted" class="inline-flex items-center gap-1 font-semibold text-emerald-600"><CheckCircle2 class="h-3.5 w-3.5" /> Voted</span>
                <span v-else>{{ fmt(e.ends_at) }}</span>
            </div>
        </Link>
    </div>
</template>
