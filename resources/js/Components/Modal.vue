<script setup>
import { onBeforeUnmount, onMounted } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({ modelValue: Boolean, title: String, maxWidth: { type: String, default: 'max-w-md' } });
const emit = defineEmits(['update:modelValue']);
const close = () => emit('update:modelValue', false);
const onKey = (e) => e.key === 'Escape' && props.modelValue && close();
onMounted(() => window.addEventListener('keydown', onKey));
onBeforeUnmount(() => window.removeEventListener('keydown', onKey));
</script>

<template>
    <Teleport to="body">
        <Transition enter-active-class="transition duration-150" enter-from-class="opacity-0" leave-active-class="transition duration-100" leave-to-class="opacity-0">
            <div v-if="modelValue" class="fixed inset-0 z-50 grid place-items-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm" @mousedown.self="close">
                <div :class="['card w-full animate-pop p-0', maxWidth]" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                        <h3 class="text-base font-semibold text-slate-900">{{ title }}</h3>
                        <button class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close" @click="close"><X class="h-5 w-5" /></button>
                    </div>
                    <div class="px-6 py-5"><slot /></div>
                    <div v-if="$slots.footer" class="flex justify-end gap-2 border-t border-slate-200 px-6 py-4"><slot name="footer" /></div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
