<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { btnCls } from '../../Components/ui';

const form = useForm({});
</script>

<template>
    <Head title="Verify email" />
    <h1 class="mb-2 text-xl font-bold text-slate-900">Verify your email</h1>
    <p class="mb-5 text-sm text-slate-600">We sent you a verification link. You need a verified email to vote. Didn’t get it? We can send another.</p>
    <div class="flex items-center justify-between">
        <button :class="btnCls" :disabled="form.processing" @click="form.post('/email/verification-notification')">Resend email</button>
        <Link href="/logout" method="post" as="button" class="text-sm text-slate-500 hover:text-rose-600">Log out</Link>
    </div>
</template>
