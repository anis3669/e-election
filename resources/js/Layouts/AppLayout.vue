<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut, Menu, ShieldCheck, User, Vote, X } from 'lucide-vue-next';
import Avatar from '../Components/Avatar.vue';
import ThemeToggle from '../Components/ThemeToggle.vue';
import Toasts from '../Components/Toasts.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const url = computed(() => page.url);
const open = ref(false);
const menu = ref(false);
const scrolled = ref(false);
const onScroll = () => (scrolled.value = window.scrollY > 8);
const onClick = (e) => { if (!e.target.closest('[data-menu]')) menu.value = false; };
onMounted(() => { onScroll(); window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('click', onClick); });
onBeforeUnmount(() => { window.removeEventListener('scroll', onScroll); window.removeEventListener('click', onClick); });

const links = computed(() => [
    ...(user.value ? [{ href: '/elections', label: 'Elections' }] : []),
    { href: '/verify-receipt', label: 'Verify receipt' },
    ...(user.value?.role === 'admin' ? [{ href: '/admin/elections', label: 'Admin' }] : []),
]);
const active = (href) => url.value === href || url.value.startsWith(href + '/') || url.value.startsWith(href + '?');
</script>

<template>
    <div class="relative min-h-screen overflow-x-clip">
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px] bg-linear-to-b from-indigo-500/10 via-violet-500/5 to-transparent" />
        <Toasts />

        <header :class="['sticky top-0 z-40 border-b backdrop-blur-xl transition', scrolled ? 'border-slate-200 bg-slate-50/80 shadow-sm' : 'border-transparent bg-transparent']">
            <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
                <Link href="/" class="flex items-center gap-2.5 font-extrabold tracking-tight text-slate-900">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-linear-to-br from-indigo-500 to-violet-600 text-white shadow-md shadow-indigo-500/30"><Vote class="h-5 w-5" /></span>
                    E-Election
                </Link>

                <div class="hidden items-center gap-1 md:flex">
                    <Link v-for="l in links" :key="l.href" :href="l.href" :class="['rounded-lg px-3 py-2 text-sm font-medium transition', active(l.href) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900']">{{ l.label }}</Link>
                </div>

                <div class="flex items-center gap-1">
                    <ThemeToggle />
                    <template v-if="user">
                        <div class="relative hidden md:block" data-menu>
                            <button class="flex items-center gap-2 rounded-xl p-1.5 pr-2.5 hover:bg-slate-100" @click.stop="menu = !menu">
                                <Avatar :name="user.name" size="h-8 w-8 text-xs" />
                                <span class="max-w-28 truncate text-sm font-medium text-slate-700">{{ user.name }}</span>
                                <ChevronDown class="h-4 w-4 text-slate-400" />
                            </button>
                            <Transition enter-active-class="transition duration-150" enter-from-class="scale-95 opacity-0" leave-active-class="transition duration-100" leave-to-class="opacity-0">
                                <div v-if="menu" class="card absolute right-0 mt-2 w-56 origin-top-right p-1.5">
                                    <div class="px-3 py-2"><p class="truncate text-sm font-semibold text-slate-900">{{ user.name }}</p><p class="truncate text-xs text-slate-500">{{ user.email }}</p>
                                        <p v-if="user.role === 'admin'" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600"><ShieldCheck class="h-3.5 w-3.5" /> Administrator</p></div>
                                    <Link href="/profile" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100"><User class="h-4 w-4" /> Profile</Link>
                                    <Link href="/logout" method="post" as="button" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-rose-600 hover:bg-rose-50"><LogOut class="h-4 w-4" /> Log out</Link>
                                </div>
                            </Transition>
                        </div>
                    </template>
                    <template v-else>
                        <Link href="/login" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 md:block">Log in</Link>
                        <Link href="/register" class="btn hidden md:inline-flex">Get started</Link>
                    </template>
                    <button class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Menu" @click="open = !open"><X v-if="open" class="h-5 w-5" /><Menu v-else class="h-5 w-5" /></button>
                </div>
            </nav>

            <div v-if="open" class="border-t border-slate-200 bg-slate-50/95 px-4 py-3 md:hidden">
                <Link v-for="l in links" :key="l.href" :href="l.href" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">{{ l.label }}</Link>
                <template v-if="user">
                    <Link href="/profile" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Profile</Link>
                    <Link href="/logout" method="post" as="button" class="block w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Log out</Link>
                </template>
                <template v-else>
                    <Link href="/login" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">Log in</Link>
                    <Link href="/register" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Get started</Link>
                </template>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 pb-16 pt-6"><slot /></main>

        <footer class="border-t border-slate-200 px-4 py-8 text-center text-xs text-slate-500">
            E-Election demonstration · not independently audited for binding elections
        </footer>
    </div>
</template>
