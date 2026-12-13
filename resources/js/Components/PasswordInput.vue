<script setup>
import { ref } from 'vue';
import { Eye, EyeOff } from 'lucide-vue-next';

defineProps({ modelValue: String, autocomplete: String, required: Boolean });
defineEmits(['update:modelValue']);
const show = ref(false);
</script>

<template>
    <div class="relative">
        <input
            :value="modelValue" :type="show ? 'text' : 'password'" :autocomplete="autocomplete" :required="required"
            class="input pr-11" @input="$emit('update:modelValue', $event.target.value)"
        />
        <button type="button" class="absolute right-2 top-1/2 mt-0.5 -translate-y-1/2 rounded-lg p-1.5 text-slate-400 hover:text-slate-700" :aria-label="show ? 'Hide password' : 'Show password'" @click="show = !show">
            <EyeOff v-if="show" class="h-4 w-4" /><Eye v-else class="h-4 w-4" />
        </button>
    </div>
</template>
