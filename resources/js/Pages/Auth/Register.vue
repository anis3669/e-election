<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import PasswordInput from '../../Components/PasswordInput.vue';
import { btnCls, inputCls } from '../../Components/ui';

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
const submit = () => form.post('/register', { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Register" />
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Create your account</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">One verified account = one vote per election.</p>
    <form class="space-y-4" @submit.prevent="submit">
        <Field label="Name" :error="form.errors.name"><input v-model="form.name" :class="inputCls" required autofocus autocomplete="name" /></Field>
        <Field label="Email" :error="form.errors.email"><input v-model="form.email" type="email" :class="inputCls" required autocomplete="username" /></Field>
        <Field label="Password" :error="form.errors.password"><PasswordInput v-model="form.password" required autocomplete="new-password" /></Field>
        <Field label="Confirm password" :error="form.errors.password_confirmation"><PasswordInput v-model="form.password_confirmation" required autocomplete="new-password" /></Field>
        <button :class="[btnCls, 'w-full']" :disabled="form.processing">Register</button>
        <p class="text-center text-sm text-slate-600">Already registered? <Link href="/login" class="font-medium text-indigo-700 hover:underline">Log in</Link></p>
    </form>
</template>
