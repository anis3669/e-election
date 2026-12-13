<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { CheckCircle2, ReceiptText, SearchX, ShieldCheck } from 'lucide-vue-next';

const props = defineProps({ code: String, result: Object });
const form = useForm({ code: props.code });
const check = () => form.get('/verify-receipt', { preserveState: true });
</script>

<template>
    <Head title="Verify receipt" />
    <div class="mx-auto max-w-xl py-8">
        <div class="text-center">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-linear-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/30"><ReceiptText class="h-7 w-7" /></span>
            <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">Verify your ballot</h1>
            <p class="mt-2 text-slate-600">Enter the receipt code you received after voting to confirm your ballot was counted.</p>
        </div>

        <form class="card mt-8 flex flex-col gap-3 sm:flex-row" @submit.prevent="check">
            <input v-model="form.code" class="input mt-0 text-center font-mono text-lg uppercase tracking-[0.3em]" placeholder="XXXXXXXXXXXX" maxlength="32" />
            <button class="btn px-6" :disabled="!form.code || form.processing">Verify</button>
        </form>

        <Transition enter-active-class="transition duration-300" enter-from-class="translate-y-2 opacity-0">
            <div v-if="result" class="mt-5">
                <div v-if="result.counted" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                    <div class="flex items-center gap-3"><CheckCircle2 class="h-8 w-8 text-emerald-600" /><div><p class="text-lg font-bold text-emerald-900">Ballot counted</p><p class="text-sm text-emerald-800">{{ result.election }} · cast on {{ result.cast_on }}</p></div></div>
                </div>
                <div v-else class="rounded-2xl border border-rose-200 bg-rose-50 p-6">
                    <div class="flex items-center gap-3"><SearchX class="h-8 w-8 text-rose-600" /><div><p class="text-lg font-bold text-rose-800">No ballot found</p><p class="text-sm text-rose-700">Check the code and try again.</p></div></div>
                </div>
            </div>
        </Transition>

        <p class="mt-6 flex items-start gap-2 text-xs text-slate-500"><ShieldCheck class="mt-0.5 h-4 w-4 shrink-0 text-indigo-500" /> Receipts confirm that a ballot exists, never who it was for. This makes them useless for vote-buying.</p>
    </div>
</template>
