<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import PasswordInput from '../../Components/PasswordInput.vue';
import { btnCls, inputCls } from '../../Components/ui';

const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.post('/login', { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Log in" />
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Log in to view elections and cast your vote.</p>
    <form class="space-y-4" @submit.prevent="submit">
        <Field label="Email" :error="form.errors.email"><input v-model="form.email" type="email" :class="inputCls" required autofocus autocomplete="username" /></Field>
        <Field label="Password" :error="form.errors.password"><PasswordInput v-model="form.password" required autocomplete="current-password" /></Field>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2"><input v-model="form.remember" type="checkbox" class="accent-indigo-600" /> Remember me</label>
            <Link href="/forgot-password" class="text-indigo-700 hover:underline">Forgot password?</Link>
        </div>
        <button :class="[btnCls, 'w-full']" :disabled="form.processing">Log in</button>
        <p class="text-center text-sm text-slate-600">No account? <Link href="/register" class="font-medium text-indigo-700 hover:underline">Register</Link></p>
    </form>
</template>
