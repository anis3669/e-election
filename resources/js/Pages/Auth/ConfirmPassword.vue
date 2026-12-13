<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import { btnCls, inputCls } from '../../Components/ui';

const form = useForm({ password: '' });
const submit = () => form.post('/confirm-password', { onFinish: () => form.reset() });
</script>

<template>
    <Head title="Confirm password" />
    <h1 class="mb-2 text-xl font-bold text-slate-900">Confirm your password</h1>
    <p class="mb-5 text-sm text-slate-600">This is a secure area. Please confirm your password to continue.</p>
    <form class="space-y-4" @submit.prevent="submit">
        <Field label="Password" :error="form.errors.password"><input v-model="form.password" type="password" :class="inputCls" required autofocus /></Field>
        <button :class="[btnCls, 'w-full']" :disabled="form.processing">Confirm</button>
    </form>
</template>
