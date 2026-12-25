<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Download, Lock, Pencil, Plus, Trash2, Users, Vote } from 'lucide-vue-next';
import Avatar from '../../../Components/Avatar.vue';
import DonutChart from '../../../Components/DonutChart.vue';
import Field from '../../../Components/Field.vue';
import Modal from '../../../Components/Modal.vue';
import StatCard from '../../../Components/StatCard.vue';
import StatusBadge from '../../../Components/StatusBadge.vue';
import { chartColors, fmt } from '../../../Components/ui';

const props = defineProps({ election: Object, candidates: Array, tally: Object, locked: Boolean, audit: Array, tz: String });
const base = `/admin/elections/${props.election.slug}`;
const tab = ref('overview');
const tabs = [['overview', 'Overview'], ['candidates', 'Candidates'], ['audit', 'Audit trail']];

const details = useForm({
    title: props.election.title,
    description: props.election.description ?? '',
    starts_at: props.election.starts_at,
    ends_at: props.election.ends_at,
    is_published: props.election.is_published,
});
const save = () => details.put(base, { preserveScroll: true });

const blank = { name: '', party: '', description: '', manifesto: '', photo_url: '' };
const cand = useForm({ ...blank });
const modal = ref(false);
const editingId = ref(null);
const openAdd = () => { editingId.value = null; cand.defaults({ ...blank }).reset(); modal.value = true; };
const openEdit = (c) => {
    editingId.value = c.id;
    cand.defaults({ name: c.name, party: c.party ?? '', description: c.description ?? '', manifesto: c.manifesto ?? '', photo_url: c.photo_url ?? '' }).reset();
    modal.value = true;
};
const saveCandidate = () => {
    const opts = { preserveScroll: true, onSuccess: () => (modal.value = false) };
    editingId.value ? cand.put(`${base}/candidates/${editingId.value}`, opts) : cand.post(`${base}/candidates`, opts);
};

const removing = ref(null);
const confirmRemove = () => router.delete(`${base}/candidates/${removing.value.id}`, { preserveScroll: true, onFinish: () => (removing.value = null) });
const deleting = ref(false);
const destroy = () => router.delete(base);
const label = (a) => a.replace('.', ' · ');
</script>

<template>
    <Head :title="election.title" />
    <Link href="/admin/elections" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600"><ArrowLeft class="h-4 w-4" /> All elections</Link>

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ election.title }}</h1>
        <StatusBadge :status="election.status" />
        <span v-if="!election.is_published" class="chip">Draft</span>
        <div class="ml-auto flex gap-2">
            <a v-if="election.status === 'closed'" :href="`${base}/export`" class="btn-ghost"><Download class="h-4 w-4" /> Export CSV</a>
            <Link :href="`/elections/${election.slug}`" class="btn-ghost">Voter view</Link>
        </div>
    </div>

    <div class="mt-6 inline-flex rounded-xl border border-slate-200 p-1" style="background: var(--surface)">
        <button v-for="[key, text] in tabs" :key="key" :class="['rounded-lg px-4 py-1.5 text-sm font-medium transition', tab === key ? 'bg-indigo-600 text-white shadow' : 'text-slate-600 hover:text-slate-900']" :aria-pressed="tab === key" @click="tab = key">{{ text }}</button>
    </div>

    <!-- Overview -->
    <div v-show="tab === 'overview'" class="mt-6 space-y-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard label="Voters (turnout)" :value="tally.turnout"><template #icon><Users class="h-4 w-4 text-indigo-500" /></template></StatCard>
            <StatCard label="Ballots counted" :value="tally.total"><template #icon><Vote class="h-4 w-4 text-emerald-500" /></template></StatCard>
            <StatCard label="Candidates" :value="candidates.length" />
        </div>

        <div class="grid gap-6 lg:grid-cols-5">
            <form class="card space-y-4 lg:col-span-3" @submit.prevent="save">
                <h2 class="font-semibold text-slate-900">Election details</h2>
                <Field label="Title" :error="details.errors.title"><input v-model="details.title" class="input" /></Field>
                <Field label="Description" :error="details.errors.description"><textarea v-model="details.description" rows="2" class="input" /></Field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <Field :label="`Opens (${tz})`" :error="details.errors.starts_at"><input v-model="details.starts_at" type="datetime-local" class="input" :disabled="locked" /></Field>
                    <Field :label="`Closes (${tz})`" :error="details.errors.ends_at"><input v-model="details.ends_at" type="datetime-local" class="input" :disabled="locked" /></Field>
                </div>
                <p v-if="locked" class="flex items-center gap-2 rounded-lg bg-amber-100 px-3 py-2 text-xs text-amber-700"><Lock class="h-4 w-4" /> Schedule and candidates are locked because voting has started.</p>
                <label class="flex items-center gap-2 text-sm text-slate-700"><input v-model="details.is_published" type="checkbox" class="h-4 w-4 accent-indigo-600" /> Published</label>
                <div class="flex flex-wrap gap-2"><button class="btn" :disabled="details.processing">Save changes</button><button type="button" class="btn-danger" @click="deleting = true"><Trash2 class="h-4 w-4" /> Delete</button></div>
            </form>

            <div class="card lg:col-span-2">
                <h2 class="mb-4 font-semibold text-slate-900">Live tally <span class="text-xs font-normal text-slate-500">(admin only)</span></h2>
                <DonutChart v-if="tally.total" :items="tally.candidates" center-label="ballots" />
                <p v-else class="py-10 text-center text-sm text-slate-500">No ballots yet.</p>
                <ul class="mt-4 space-y-1.5 text-sm">
                    <li v-for="(r, i) in tally.candidates" :key="r.id" class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" :style="{ background: chartColors[i % chartColors.length] }" />{{ r.name }}</span><span class="tabular-nums text-slate-600">{{ r.votes }}</span></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Candidates -->
    <div v-show="tab === 'candidates'" class="mt-6">
        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-slate-500">{{ candidates.length }} on the ballot</p>
            <button v-if="!locked" class="btn" @click="openAdd"><Plus class="h-4 w-4" /> Add candidate</button>
            <span v-else class="chip"><Lock class="h-3.5 w-3.5" /> Locked</span>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div v-for="c in candidates" :key="c.id" class="card flex items-start gap-4 p-5">
                <Avatar :name="c.name" size="h-12 w-12" />
                <div class="min-w-0 flex-1"><p class="font-semibold text-slate-900">{{ c.name }}</p><p v-if="c.party" class="text-xs font-semibold text-indigo-600">{{ c.party }}</p><p class="mt-1 text-sm text-slate-600">{{ c.description }}</p></div>
                <div v-if="!locked" class="flex gap-1">
                    <button class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-indigo-600" aria-label="Edit" @click="openEdit(c)"><Pencil class="h-4 w-4" /></button>
                    <button class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600" aria-label="Remove" @click="removing = c"><Trash2 class="h-4 w-4" /></button>
                </div>
            </div>
            <p v-if="!candidates.length" class="card col-span-full py-12 text-center text-slate-500">No candidates yet.</p>
        </div>
    </div>

    <!-- Audit -->
    <div v-show="tab === 'audit'" class="mt-6">
        <div class="card p-0">
            <ul class="divide-y divide-slate-100 text-sm">
                <li v-for="(a, i) in audit" :key="i" class="flex items-center justify-between px-5 py-3"><span class="font-mono text-slate-700">{{ label(a.action) }}</span><span class="text-xs text-slate-500">{{ fmt(a.created_at) }}</span></li>
                <li v-if="!audit.length" class="px-5 py-10 text-center text-slate-500">No events yet.</li>
            </ul>
        </div>
        <p class="mt-3 text-xs text-slate-500">Vote events record that a vote happened — never for whom.</p>
    </div>

    <Modal v-model="modal" :title="editingId ? 'Edit candidate' : 'Add candidate'" max-width="max-w-xl">
        <form id="candidate-form" class="space-y-4" @submit.prevent="saveCandidate">
            <div class="grid gap-4 sm:grid-cols-2">
                <Field label="Name" :error="cand.errors.name"><input v-model="cand.name" class="input" required /></Field>
                <Field label="Party" :error="cand.errors.party"><input v-model="cand.party" class="input" /></Field>
            </div>
            <Field label="Short description" :error="cand.errors.description"><input v-model="cand.description" class="input" /></Field>
            <Field label="Manifesto" :error="cand.errors.manifesto"><textarea v-model="cand.manifesto" rows="4" class="input" /></Field>
        </form>
        <template #footer><button class="btn-ghost" @click="modal = false">Cancel</button><button class="btn" form="candidate-form" :disabled="cand.processing">Save</button></template>
    </Modal>

    <Modal :model-value="!!removing" title="Remove candidate" @update:model-value="removing = null">
        <p class="text-sm text-slate-600">Remove <strong class="text-slate-900">{{ removing?.name }}</strong> from the ballot?</p>
        <template #footer><button class="btn-ghost" @click="removing = null">Cancel</button><button class="btn-danger" @click="confirmRemove">Remove</button></template>
    </Modal>

    <Modal v-model="deleting" title="Delete election">
        <p class="text-sm text-slate-600">This permanently deletes <strong class="text-slate-900">{{ election.title }}</strong> and its candidates. Elections that already have ballots cannot be deleted.</p>
        <template #footer><button class="btn-ghost" @click="deleting = false">Cancel</button><button class="btn-danger" @click="destroy">Delete election</button></template>
    </Modal>
</template>
