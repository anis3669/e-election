<script setup>
import { computed } from 'vue';
import { useCountdown } from '../Composables/useCountdown';

const props = defineProps({ status: String, starts: String, ends: String, bare: Boolean });
const c = useCountdown(computed(() => (props.status === 'upcoming' ? props.starts : props.ends)));
</script>

<template>
    <span v-if="status === 'closed'">Ended</span>
    <span v-else class="font-mono tabular-nums">{{ bare ? '' : (status === 'upcoming' ? 'Opens in ' : 'Closes in ') }}{{ c.label }}</span>
</template>
