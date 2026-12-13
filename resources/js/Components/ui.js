export const inputCls = 'input';
export const btnCls = 'btn';
export const btnGhostCls = 'btn-ghost';
export const btnDangerCls = 'btn-danger';
export const cardCls = 'card';

export const fmt = (iso) =>
    iso ? new Date(iso).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' }) : '';

export const palette = [
    ['#6366f1', '#8b5cf6'], ['#0ea5e9', '#6366f1'], ['#10b981', '#0ea5e9'],
    ['#f59e0b', '#ef4444'], ['#ec4899', '#8b5cf6'], ['#14b8a6', '#22c55e'],
];
export const hashIndex = (s = '') => [...s].reduce((a, c) => a + c.charCodeAt(0), 0) % palette.length;
export const chartColors = ['#6366f1', '#10b981', '#f59e0b', '#ec4899', '#0ea5e9', '#8b5cf6', '#ef4444', '#14b8a6'];
