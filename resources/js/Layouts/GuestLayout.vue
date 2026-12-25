<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { EyeOff, ReceiptText, ShieldCheck, Vote } from 'lucide-vue-next';
import ThemeToggle from '../Components/ThemeToggle.vue';
import Toasts from '../Components/Toasts.vue';

const flash = usePage().props.flash;
const points = [
    [EyeOff, 'Separated voting records', 'Ballot records do not contain a voter ID.'],
    [ReceiptText, 'Private receipt checks', 'Check for a ballot record without revealing the selected candidate.'],
    [ShieldCheck, 'One person, one vote', 'Enforced by the database, not just the UI.'],
];
</script>

<template>
    <div class="grid min-h-screen lg:grid-cols-2">
        <Toasts />
        <aside class="relative hidden overflow-hidden bg-linear-to-br from-indigo-600 via-violet-600 to-fuchsia-600 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -left-24 top-1/3 h-80 w-80 rounded-full bg-white/10 blur-2xl" />
            <div class="absolute -right-16 bottom-10 h-72 w-72 rounded-full bg-fuchsia-300/20 blur-3xl" />
            <Link href="/" class="relative flex items-center gap-2.5 text-xl font-extrabold">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/20 backdrop-blur"><Vote class="h-6 w-6" /></span> E-Election
            </Link>
            <div class="relative">
                <h2 class="text-4xl font-extrabold leading-tight">Democracy,<br />engineered for trust.</h2>
                <ul class="mt-8 space-y-5">
                    <li v-for="[Icon, title, text] in points" :key="title" class="flex gap-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><component :is="Icon" class="h-5 w-5" /></span>
                        <div><p class="font-semibold">{{ title }}</p><p class="text-sm text-indigo-100">{{ text }}</p></div>
                    </li>
                </ul>
            </div>
            <p class="relative text-xs text-indigo-100">Demonstration project · Laravel 12 · Vue 3 · Inertia</p>
        </aside>

        <section class="relative flex items-center justify-center px-4 py-10">
            <div class="absolute right-4 top-4"><ThemeToggle /></div>
            <div class="w-full max-w-md animate-rise">
                <Link href="/" class="mb-8 flex items-center gap-2 text-lg font-extrabold text-slate-900 lg:hidden"><Vote class="h-6 w-6 text-indigo-600" /> E-Election</Link>
                <div v-if="flash.status" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ flash.status === 'verification-link-sent' ? 'A new verification link has been sent to your email.' : flash.status }}
                </div>
                <slot />
            </div>
        </section>
    </div>
</template>
