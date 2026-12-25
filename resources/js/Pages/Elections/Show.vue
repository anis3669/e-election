<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Check, CheckCircle2, ChevronDown, Copy, Crown, EyeOff, ShieldCheck, Users } from 'lucide-vue-next';
import Avatar from '../../Components/Avatar.vue';
import CountdownLabel from '../../Components/CountdownLabel.vue';
import DonutChart from '../../Components/DonutChart.vue';
import Modal from '../../Components/Modal.vue';
import StatusBadge from '../../Components/StatusBadge.vue';
import { chartColors, fmt } from '../../Components/ui';

const props = defineProps({ election: Object, candidates: Array, hasVoted: Boolean, results: Object });

const selected = ref(null);
const confirming = ref(false);
const busy = ref(false);
const copied = ref(false);
const expanded = ref(null);
const animate = ref(false);
onMounted(() => requestAnimationFrame(() => (animate.value = true)));

const receipt = computed(() => usePage().props.flash.receipt);
const choice = computed(() => props.candidates.find((c) => c.id === selected.value));
const canVote = computed(() => props.election.status === 'open' && !props.hasVoted);

const submit = () =>
    router.post(`/elections/${props.election.slug}/vote`, { candidate_id: selected.value }, {
        preserveScroll: true,
        onStart: () => (busy.value = true),
        onFinish: () => { busy.value = false; confirming.value = false; },
    });

const copy = async () => {
    try { await navigator.clipboard.writeText(receipt.value); copied.value = true; setTimeout(() => (copied.value = false), 2000); } catch (e) { /* clipboard unavailable */ }
};
</script>

<template>
    <Head :title="election.title" />

    <Link href="/elections" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600"><ArrowLeft class="h-4 w-4" /> All elections</Link>

    <!-- Header -->
    <header class="card relative mt-4 overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-linear-to-r from-indigo-500 via-violet-500 to-fuchsia-500" />
        <div class="flex flex-wrap items-start justify-between gap-4 pt-2">
            <div class="max-w-2xl">
                <div class="flex flex-wrap items-center gap-3"><h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ election.title }}</h1><StatusBadge :status="election.status" /></div>
                <p class="mt-2 text-slate-600">{{ election.description }}</p>
            </div>
            <div v-if="election.status !== 'closed'" class="rounded-xl border border-slate-200 px-5 py-3 text-center" style="background: var(--surface-2)">
                <p class="text-xs uppercase tracking-wide text-slate-500">{{ election.status === 'upcoming' ? 'Opens in' : 'Polls close in' }}</p>
                <p class="text-2xl font-extrabold text-slate-900"><CountdownLabel :status="election.status" :starts="election.starts_at" :ends="election.ends_at" bare /></p>
                <p class="text-xs text-slate-500">{{ fmt(election.status === 'upcoming' ? election.starts_at : election.ends_at) }}</p>
            </div>
        </div>
    </header>

    <!-- Receipt ticket -->
    <div v-if="receipt" class="relative mt-6 animate-pop overflow-hidden rounded-2xl border-2 border-dashed border-emerald-400/70 bg-emerald-50 p-6">
        <div class="flex flex-wrap items-center gap-5">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-emerald-500 text-white shadow-lg shadow-emerald-500/30"><Check class="h-8 w-8" /></span>
            <div class="flex-1">
                <p class="text-lg font-bold text-emerald-900">Your vote is in. Thank you!</p>
                <p class="text-sm text-emerald-800">Save this receipt — it proves your ballot was counted, without revealing your choice.</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <code class="rounded-xl border border-emerald-200 px-4 py-2 text-xl font-bold tracking-[0.25em] text-emerald-900" style="background: var(--surface)">{{ receipt }}</code>
                    <button class="btn-ghost" @click="copy"><Check v-if="copied" class="h-4 w-4 text-emerald-600" /><Copy v-else class="h-4 w-4" /> {{ copied ? 'Copied' : 'Copy' }}</button>
                    <Link :href="`/verify-receipt?code=${receipt}`" class="text-sm font-semibold text-emerald-800 underline">Verify now</Link>
                </div>
            </div>
        </div>
    </div>
    <div v-else-if="hasVoted && election.status !== 'closed'" class="mt-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
        <CheckCircle2 class="h-5 w-5 shrink-0" /> You have already voted in this election. Results are revealed when polls close.
    </div>

    <!-- Ballot -->
    <section v-if="election.status !== 'closed'" class="mt-8 pb-24">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">{{ canVote ? 'Choose your candidate' : 'Candidates' }}</h2>
            <span class="chip"><EyeOff class="h-3.5 w-3.5 text-indigo-500" /> Secret ballot</span>
        </div>
        <p v-if="election.status === 'upcoming'" class="mb-4 rounded-xl border border-amber-200 bg-amber-100 px-4 py-3 text-sm text-amber-700">Voting has not opened yet. You can read about the candidates in the meantime.</p>

        <div class="grid gap-4 md:grid-cols-2">
            <div v-for="c in candidates" :key="c.id"
                :class="['card overflow-hidden p-0 transition', canVote ? 'hover:border-indigo-300' : '', selected === c.id ? 'border-indigo-500 ring-4 ring-indigo-500/15' : '']">
                <button type="button" class="relative flex w-full items-start gap-4 p-5 text-left disabled:cursor-default" :disabled="!canVote" :aria-pressed="selected === c.id" @click="selected = c.id">
                    <span v-if="selected === c.id" class="absolute right-4 top-4 grid h-7 w-7 animate-pop place-items-center rounded-full bg-indigo-600 text-white"><Check class="h-4 w-4" /></span>
                    <Avatar :name="c.name" size="h-14 w-14 text-lg" />
                    <span class="min-w-0 flex-1 pr-8">
                        <span class="block text-lg font-bold text-slate-900">{{ c.name }}</span>
                        <span v-if="c.party" class="mt-0.5 inline-block rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">{{ c.party }}</span>
                        <span class="mt-2 block text-sm text-slate-600">{{ c.description }}</span>
                    </span>
                </button>
                <div v-if="c.manifesto" class="px-5 pb-5">
                    <button type="button" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600" :aria-expanded="expanded === c.id" @click="expanded = expanded === c.id ? null : c.id">
                        Manifesto <ChevronDown :class="['h-4 w-4 transition', expanded === c.id ? 'rotate-180' : '']" />
                    </button>
                    <p v-if="expanded === c.id" class="mt-2 animate-rise rounded-xl bg-slate-100 p-3 text-sm leading-relaxed text-slate-600">{{ c.manifesto }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sticky vote bar -->
    <Transition enter-active-class="transition duration-300" enter-from-class="translate-y-full" leave-active-class="transition duration-200" leave-to-class="translate-y-full">
        <div v-if="canVote && selected" class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 p-4 backdrop-blur-xl" style="background: color-mix(in srgb, var(--surface) 90%, transparent)">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
                <div class="flex items-center gap-3"><Avatar :name="choice.name" size="h-10 w-10 text-sm" /><div><p class="text-xs text-slate-500">Your selection</p><p class="font-semibold text-slate-900">{{ choice.name }}</p></div></div>
                <button class="btn px-6" @click="confirming = true"><ShieldCheck class="h-4 w-4" /> Review & vote</button>
            </div>
        </div>
    </Transition>

    <!-- Results -->
    <section v-if="results" class="mt-8">
        <h2 class="text-xl font-bold text-slate-900">Final results</h2>
        <div class="mt-4 grid gap-5 lg:grid-cols-5">
            <div class="card lg:col-span-2">
                <DonutChart :items="results.candidates" center-label="ballots" />
                <div class="mt-5 flex items-center justify-center gap-2 text-sm text-slate-600"><Users class="h-4 w-4" /> {{ results.turnout }} voters took part</div>
            </div>
            <div class="card space-y-5 lg:col-span-3">
                <div v-for="(r, i) in results.candidates" :key="r.id">
                    <div class="mb-1.5 flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold text-slate-900">
                            <span class="h-3 w-3 rounded-full" :style="{ background: chartColors[i % chartColors.length] }" />
                            {{ r.name }} <span v-if="r.party" class="font-normal text-slate-400">· {{ r.party }}</span>
                            <Crown v-if="results.winners.includes(r.name)" class="h-4 w-4 text-amber-500" />
                        </span>
                        <span class="tabular-nums text-slate-600">{{ r.votes }} · {{ r.percent }}%</span>
                    </div>
                    <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full" :style="{ width: (animate ? r.percent : 0) + '%', background: chartColors[i % chartColors.length], transition: 'width 900ms cubic-bezier(.2,.8,.2,1)' }" />
                    </div>
                </div>
                <p v-if="results.winners.length > 1" class="rounded-lg bg-amber-100 px-3 py-2 text-xs text-amber-700">Tie between {{ results.winners.join(' and ') }}.</p>
                <p v-else-if="results.winners.length" class="text-xs text-slate-500">Winner: <strong class="text-slate-800">{{ results.winners[0] }}</strong></p>
            </div>
        </div>
    </section>

    <Modal v-model="confirming" title="Confirm your vote">
        <div class="flex items-center gap-4">
            <Avatar v-if="choice" :name="choice.name" size="h-14 w-14 text-lg" />
            <div><p class="text-sm text-slate-500">You are voting for</p><p class="text-lg font-bold text-slate-900">{{ choice?.name }}</p><p class="text-xs text-indigo-600">{{ choice?.party }}</p></div>
        </div>
        <p class="mt-4 flex gap-2 rounded-xl bg-slate-100 p-3 text-xs text-slate-600"><EyeOff class="h-4 w-4 shrink-0 text-indigo-500" /> Your ballot is stored anonymously. This action is final and cannot be changed.</p>
        <template #footer>
            <button class="btn-ghost" @click="confirming = false">Go back</button>
            <button class="btn" :disabled="busy" @click="submit">{{ busy ? 'Submitting…' : 'Confirm vote' }}</button>
        </template>
    </Modal>
</template>
