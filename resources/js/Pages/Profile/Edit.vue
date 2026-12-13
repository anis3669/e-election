<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import { btnCls, btnDangerCls, cardCls, inputCls } from '../../Components/ui';

const user = usePage().props.auth.user;
const status = usePage().props.flash.status;

const info = useForm({ name: user.name, email: user.email });
const pass = useForm({ current_password: '', password: '', password_confirmation: '' });
const del = useForm({ password: '' });

const savePassword = () => pass.put('/password', { errorBag: 'updatePassword', preserveScroll: true, onSuccess: () => pass.reset() });
const deleteAccount = () => del.delete('/profile', { errorBag: 'userDeletion', preserveScroll: true });
</script>

<template>
    <Head title="Profile" />
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Profile</h1>
    <p v-if="status === 'profile-updated'" class="mt-3 text-sm text-emerald-700">Profile saved.</p>

    <div class="mt-6 max-w-2xl space-y-6">
        <form :class="[cardCls, 'space-y-4']" @submit.prevent="info.patch('/profile', { preserveScroll: true })">
            <h2 class="font-semibold text-slate-900">Account information</h2>
            <Field label="Name" :error="info.errors.name"><input v-model="info.name" :class="inputCls" required /></Field>
            <Field label="Email" :error="info.errors.email"><input v-model="info.email" type="email" :class="inputCls" required /></Field>
            <button :class="btnCls" :disabled="info.processing">Save</button>
        </form>

        <form :class="[cardCls, 'space-y-4']" @submit.prevent="savePassword">
            <h2 class="font-semibold text-slate-900">Change password</h2>
            <Field label="Current password" :error="pass.errors.current_password"><input v-model="pass.current_password" type="password" :class="inputCls" /></Field>
            <Field label="New password" :error="pass.errors.password"><input v-model="pass.password" type="password" :class="inputCls" /></Field>
            <Field label="Confirm new password" :error="pass.errors.password_confirmation"><input v-model="pass.password_confirmation" type="password" :class="inputCls" /></Field>
            <button :class="btnCls" :disabled="pass.processing">Update password</button>
        </form>

        <form :class="[cardCls, 'space-y-4']" @submit.prevent="deleteAccount">
            <h2 class="font-semibold text-rose-700">Delete account</h2>
            <p class="text-sm text-slate-600">Accounts that have already voted cannot be deleted, to protect one-person-one-vote.</p>
            <Field label="Confirm with your password" :error="del.errors.password"><input v-model="del.password" type="password" :class="inputCls" /></Field>
            <button :class="btnDangerCls" :disabled="del.processing">Delete account</button>
        </form>
    </div>
</template>
