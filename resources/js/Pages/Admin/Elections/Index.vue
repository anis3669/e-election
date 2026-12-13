<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CalendarCheck, ChevronRight, ListChecks, Plus, Radio, Users } from 'lucide-vue-next';
import Field from '../../../Components/Field.vue';
import Modal from '../../../Components/Modal.vue';
import StatCard from '../../../Components/StatCard.vue';
import StatusBadge from '../../../Components/StatusBadge.vue';

const props = defineProps({ elections: Array, tz: String });

const creating = ref(false);
const form = useForm({ title: '', description: '', starts_at: '', ends_at: '', is_published: true });
const create = () => form.post('/admin/elections', { onSuccess: () => { form.reset(); creating.value = false; } });

const open = computed(() => props.elections.filter((e) => e.status === 'open').length);
const upcoming = computed(() => props.elections.filter((e) => e.status === 'upcoming').length);
const voters = computed(() => props.elections.reduce((a, e) => a + e.participations_count, 0));
const fmtDt = (s) => s?.replace('T', ' ').slice(0, 16);
</script>

<template>
    <Head title="Admin · Elections" />
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Admin console</h1><p class="mt-1 text-slate-500">Create and monitor elections.</p></div>
        <button class="btn" @click="creating = true"><Plus class="h-4 w-4" /> New election</button>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Elections" :value="elections.length" hint="all time"><template #icon><ListChecks class="h-4 w-4" /></template></StatCard>
        <StatCard label="Open now" :value="open" hint="accepting votes"><template #icon><Radio class="h-4 w-4 text-emerald-500" /></template></StatCard>
        <StatCard label="Upcoming" :value="upcoming" hint="scheduled"><template #icon><CalendarCheck class="h-4 w-4 text-amber-500" /></template></StatCard>
        <StatCard label="Total votes cast" :value="voters" hint="across all elections"><template #icon><Users class="h-4 w-4 text-indigo-500" /></template></StatCard>
    </div>

    <div class="card mt-6 overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500" style="background: var(--surface-2)">
                    <tr><th class="px-5 py-3">Election</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Schedule ({{ tz }})</th><th class="px-5 py-3 text-right">Candidates</th><th class="px-5 py-3 text-right">Votes</th><th class="px-5 py-3" /></tr>
                </thead>
                <tbody>
                    <tr v-for="e in elections" :key="e.id" class="group border-b border-slate-100 transition last:border-0 hover:bg-slate-50">
                        <td class="px-5 py-4"><Link :href="`/admin/elections/${e.slug}`" class="font-semibold text-slate-900 group-hover:text-indigo-700">{{ e.title }}</Link><p v-if="!e.is_published" class="text-xs font-medium text-amber-600">Draft — not visible to voters</p></td>
                        <td class="px-5 py-4"><StatusBadge :status="e.status" /></td>
                        <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ fmtDt(e.starts_at) }}<br />→ {{ fmtDt(e.ends_at) }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ e.candidates_count }}</td>
                        <td class="px-5 py-4 text-right font-semibold tabular-nums">{{ e.participations_count }}</td>
                        <td class="px-5 py-4 text-right"><Link :href="`/admin/elections/${e.slug}`" class="text-slate-400 group-hover:text-indigo-600"><ChevronRight class="h-5 w-5" /></Link></td>
                    </tr>
                    <tr v-if="!elections.length"><td colspan="6" class="px-5 py-14 text-center text-slate-500">No elections yet — create your first one.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-model="creating" title="New election" max-width="max-w-xl">
        <form id="create-election" class="space-y-4" @submit.prevent="create">
            <Field label="Title" :error="form.errors.title"><input v-model="form.title" class="input" required /></Field>
            <Field label="Description" :error="form.errors.description"><textarea v-model="form.description" rows="2" class="input" /></Field>
            <div class="grid gap-4 sm:grid-cols-2">
                <Field :label="`Opens (${tz})`" :error="form.errors.starts_at"><input v-model="form.starts_at" type="datetime-local" class="input" required /></Field>
                <Field :label="`Closes (${tz})`" :error="form.errors.ends_at"><input v-model="form.ends_at" type="datetime-local" class="input" required /></Field>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700"><input v-model="form.is_published" type="checkbox" class="h-4 w-4 accent-indigo-600" /> Publish immediately</label>
        </form>
        <template #footer>
            <button class="btn-ghost" @click="creating = false">Cancel</button>
            <button class="btn" form="create-election" :disabled="form.processing">Create election</button>
        </template>
    </Modal>
</template>
