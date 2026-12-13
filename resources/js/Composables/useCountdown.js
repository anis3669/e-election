import { computed, onBeforeUnmount, onMounted, ref, toValue } from 'vue';

/** Live countdown to an ISO date. Returns reactive d/h/m/s plus `done` and a compact label. */
export function useCountdown(target) {
    const now = ref(Date.now());
    let timer;
    onMounted(() => (timer = setInterval(() => (now.value = Date.now()), 1000)));
    onBeforeUnmount(() => clearInterval(timer));

    return computed(() => {
        const ms = Math.max(0, new Date(toValue(target)).getTime() - now.value);
        const s = Math.floor(ms / 1000);
        const d = Math.floor(s / 86400), h = Math.floor((s % 86400) / 3600), m = Math.floor((s % 3600) / 60), sec = s % 60;
        const pad = (n) => String(n).padStart(2, '0');
        return { d, h, m, s: sec, done: ms === 0, label: d ? `${d}d ${pad(h)}h ${pad(m)}m` : `${pad(h)}:${pad(m)}:${pad(sec)}` };
    });
}
