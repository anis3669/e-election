<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';
import PasswordInput from '../../Components/PasswordInput.vue';
import { btnCls, inputCls } from '../../Components/ui';

const props = defineProps({ email: String, token: String });
const form = useForm({ token: props.token, email: props.email, password: '', password_confirmation: '' });
const submit = () => form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Reset password" />
    <h1 class="mb-5 text-xl font-bold text-slate-900">Choose a new password</h1>
    <form class="space-y-4" @submit.prevent="submit">
        <Field label="Email" :error="form.errors.email"><input v-model="form.email" type="email" :class="inputCls" required /></Field>
        <Field label="New password" :error="form.errors.password"><PasswordInput v-model="form.password" required autocomplete="new-password" /></Field>
        <Field label="Confirm password" :error="form.errors.password_confirmation"><PasswordInput v-model="form.password_confirmation" required autocomplete="new-password" /></Field>
        <button :class="[btnCls, 'w-full']" :disabled="form.processing">Reset password</button>
    </form>
</template>
