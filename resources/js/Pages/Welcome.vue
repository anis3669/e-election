<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ArrowRight, BarChart3, CalendarClock, Check, EyeOff, Fingerprint, Lock, ReceiptText, ScrollText, ShieldCheck, Sparkles } from 'lucide-vue-next';
import Avatar from '../Components/Avatar.vue';

defineProps({ demo: Boolean });
const user = computed(() => usePage().props.auth.user);

const steps = [
    ['Create an account', 'Register and verify your email. Each verified account gets exactly one ballot per election.'],
    ['Cast your ballot', 'Pick a candidate and confirm. The ballot stores no voter ID; participation is recorded separately.'],
    ['Verify & see results', 'Keep your receipt code to prove it was counted. Results unlock only when polls close.'],
];
const features = [
    [EyeOff, 'Separated voting records', 'Ballots contain no voter ID; participation is recorded separately. This reduces direct identity links but is not cryptographic anonymity.'],
    [Fingerprint, 'One person, one vote', 'A composite unique index in the database makes double voting impossible, even under concurrent requests.'],
    [ReceiptText, 'Private receipt checks', 'Receipt codes confirm a ballot record exists without revealing the selected candidate.'],
    [CalendarClock, 'Scheduled & locked', 'Polls open and close on the clock. Schedules and candidate lists lock the moment voting begins.'],
    [BarChart3, 'Sealed until close', 'Live tallies can sway voters, so results stay hidden until polls close. Ties are reported honestly.'],
    [ScrollText, 'Audit trail', 'Every admin action is logged. Vote events record that a vote happened, never for whom.'],
];
const stack = ['Laravel 12', 'PHP 8.2+', 'Vue 3', 'Inertia.js 2', 'Tailwind CSS 4', 'SQLite · MySQL · PostgreSQL', 'Pest', 'Vite'];
</script>

<template>
    <Head title="Online election demonstration" />

    <!-- Hero -->
    <section class="grid items-center gap-12 py-12 lg:grid-cols-2 lg:py-20">
        <div class="animate-rise">
            <span class="chip"><Sparkles class="h-3.5 w-3.5 text-indigo-500" /> Online voting · demonstration project</span>
            <h1 class="mt-5 text-5xl font-extrabold leading-[1.05] tracking-tight text-slate-900 sm:text-6xl">
                A clearer way to
                <span class="bg-linear-to-r from-indigo-600 via-violet-600 to-fuchsia-600 bg-clip-text text-transparent">run elections</span>
            </h1>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                Set up scheduled polls, cast a ballot, and check that it was recorded. Explore a full-stack demonstration of the workflows behind online elections.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <Link :href="user ? '/elections' : '/register'" class="btn px-6 py-3 text-base">{{ user ? 'View elections' : 'Get started' }} <ArrowRight class="h-4 w-4" /></Link>
                <Link v-if="!user" href="/login" class="btn-ghost px-6 py-3 text-base">Log in</Link>
                <Link href="/verify-receipt" class="btn-ghost px-6 py-3 text-base">Verify a receipt</Link>
            </div>
        </div>

        <!-- Ballot mock -->
        <div class="relative animate-rise [animation-delay:150ms]">
            <div class="absolute -inset-4 -z-10 rounded-[2rem] bg-linear-to-tr from-indigo-500/25 via-violet-500/15 to-fuchsia-500/25 blur-2xl" />
            <div class="card p-0">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div><p class="font-semibold text-slate-900">Student Council President</p><p class="text-xs text-slate-500">Closes in 5d 12h</p></div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500" /> Open</span>
                </div>
                <div class="space-y-2.5 p-5">
                    <div v-for="(c, i) in [['Aarav Sharma', 'Unity'], ['Mira Thapa', 'Progress'], ['Sanjay Rai', 'Independent']]" :key="c[0]"
                        :class="['flex items-center gap-3 rounded-xl border p-3 transition', i === 1 ? 'border-indigo-500 bg-indigo-50 ring-4 ring-indigo-500/10' : 'border-slate-200']">
                        <Avatar :name="c[0]" />
                        <div class="flex-1"><p class="text-sm font-semibold text-slate-900">{{ c[0] }}</p><p class="text-xs text-slate-500">{{ c[1] }}</p></div>
                        <span v-if="i === 1" class="grid h-6 w-6 place-items-center rounded-full bg-indigo-600 text-white"><Check class="h-4 w-4" /></span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-dashed border-emerald-400/60 bg-emerald-50 p-3">
                        <ShieldCheck class="h-5 w-5 text-emerald-600" />
                        <div class="text-xs text-emerald-800"><p class="font-semibold">Ballot stored without voter ID</p><p class="font-mono tracking-widest">RECEIPT · 7KQ2M9XPD4LA</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="py-10">
        <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900">How it works</h2>
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            <div v-for="(s, i) in steps" :key="s[0]" class="card relative">
                <span class="mb-4 grid h-10 w-10 place-items-center rounded-xl bg-linear-to-br from-indigo-500 to-violet-600 font-bold text-white shadow-md shadow-indigo-500/30">{{ i + 1 }}</span>
                <h3 class="font-semibold text-slate-900">{{ s[0] }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ s[1] }}</p>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-10">
        <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900">Security is the feature</h2>
        <p class="mx-auto mt-3 max-w-2xl text-center text-slate-600">Core voting rules are enforced by the backend and database, not only by the interface.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="[Icon, title, text] in features" :key="title" class="card group transition hover:-translate-y-1 hover:border-indigo-300">
                <span class="mb-4 grid h-11 w-11 place-items-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white"><component :is="Icon" class="h-5 w-5" /></span>
                <h3 class="font-semibold text-slate-900">{{ title }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ text }}</p>
            </div>
        </div>
    </section>

    <!-- Demo credentials -->
    <section v-if="demo" class="py-6">
        <div class="card flex flex-col gap-5 border-indigo-200 bg-indigo-50 md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="flex items-center gap-2 font-semibold text-indigo-900"><Lock class="h-4 w-4" /> Try the live demo</h3>
                <p class="mt-1 text-sm text-indigo-800">Demo password for both accounts: <code class="rounded bg-indigo-100 px-1.5 py-0.5 font-semibold">password</code>. Demo only; never reuse in production.</p>
            </div>
            <div class="grid gap-3 text-sm sm:grid-cols-2">
                <div class="rounded-xl border border-indigo-200 px-4 py-3" style="background: var(--surface)"><p class="font-semibold text-slate-900">Voter</p><p class="font-mono text-xs text-slate-600">voter@demo.test</p></div>
                <div class="rounded-xl border border-indigo-200 px-4 py-3" style="background: var(--surface)"><p class="font-semibold text-slate-900">Admin</p><p class="font-mono text-xs text-slate-600">admin@demo.test</p></div>
            </div>
        </div>
    </section>

    <!-- Stack -->
    <section class="py-10 text-center">
        <p class="text-sm font-medium uppercase tracking-wide text-slate-500">Built with</p>
        <div class="mt-4 flex flex-wrap justify-center gap-2"><span v-for="t in stack" :key="t" class="chip">{{ t }}</span></div>
    </section>
</template>
