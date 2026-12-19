<script setup lang="ts">
import { computed } from 'vue';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    ArcElement,
    type ChartOptions,
} from 'chart.js';
import { Doughnut } from 'vue-chartjs';
import type { DiskSummary } from '@/types';

ChartJS.register(Title, Tooltip, Legend, ArcElement);

const props = defineProps<{
    summary: DiskSummary;
}>();

const chartData = computed(() => ({
    labels: ['Terpakai', 'Tersedia'],
    datasets: [
        {
            data: [
                Number(props.summary.usedGB.toFixed(2)),
                Number(props.summary.freeGB.toFixed(2)),
            ],
            backgroundColor: ['#f59e0b', 'rgba(148, 163, 184, 0.25)'],
            borderWidth: 0,
        },
    ],
}));

const chartOptions: ChartOptions<'doughnut'> = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
        legend: { position: 'bottom' },
        tooltip: {
            callbacks: {
                label: (ctx) => {
                    const gb = Number(ctx.parsed ?? 0).toFixed(2);
                    const total = props.summary.totalGB;
                    const pct = total > 0 ? ((Number(ctx.parsed ?? 0) / total) * 100).toFixed(1) : '0.0';
                    return `${ctx.label}: ${gb} GB (${pct}%)`;
                },
            },
        },
    },
};
</script>

<template>
    <div class="flex flex-col rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border">
        <div class="mb-3 flex items-center justify-between gap-2">
            <h2 class="text-base font-semibold">Kapasitas Disk (GB)</h2>
            <span class="font-mono text-xs text-muted-foreground">
                Total {{ summary.totalGB.toFixed(2) }} GB
            </span>
        </div>

        <div class="relative h-56">
            <Doughnut :data="chartData" :options="chartOptions" />
            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center pb-6">
                <span class="text-2xl font-bold">{{ summary.usedPct.toFixed(1) }}%</span>
                <span class="text-[11px] text-muted-foreground">Terpakai</span>
            </div>
        </div>

        <div class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-muted/40 p-3 text-xs">
            <div>
                <p class="text-muted-foreground">Terpakai</p>
                <p class="font-mono font-semibold text-amber-600 dark:text-amber-400">
                    {{ summary.usedGB.toFixed(2) }} GB ({{ summary.usedPct.toFixed(1) }}%)
                </p>
            </div>
            <div>
                <p class="text-muted-foreground">Tersedia</p>
                <p class="font-mono font-semibold text-foreground">
                    {{ summary.freeGB.toFixed(2) }} GB ({{ summary.freePct.toFixed(1) }}%)
                </p>
            </div>
        </div>
    </div>
</template>