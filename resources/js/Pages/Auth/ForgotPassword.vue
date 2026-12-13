<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import { btnCls, inputCls } from '../../Components/ui';

const form = useForm({ email: '' });
</script>

<template>
    <Head title="Forgot password" />
    <h1 class="mb-2 text-xl font-bold text-slate-900">Forgot your password?</h1>
    <p class="mb-5 text-sm text-slate-600">Enter your email and we will send you a reset link.</p>
    <form class="space-y-4" @submit.prevent="form.post('/forgot-password')">
        <Field label="Email" :error="form.errors.email"><input v-model="form.email" type="email" :class="inputCls" required autofocus /></Field>
        <button :class="[btnCls, 'w-full']" :disabled="form.processing">Email reset link</button>
        <p class="text-center text-sm"><Link href="/login" class="text-indigo-700 hover:underline">Back to log in</Link></p>
    </form>
</template>
