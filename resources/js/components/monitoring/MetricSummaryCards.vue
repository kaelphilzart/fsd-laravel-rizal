<script setup lang="ts">
import { computed } from 'vue';
import { formatFullWib, formatGB } from '@/composables/useMetrics';
import type { MetricRow } from '@/types';

const props = defineProps<{
    latest: MetricRow | null;
}>();

const cpuPct = computed(() =>
    props.latest ? Math.min(Math.max(Number(props.latest.cpu_usage_pct) || 0, 0), 100) : 0,
);

const ramPct = computed(() =>
    props.latest ? Math.min(Math.max(Number(props.latest.ram_used_pct) || 0, 0), 100) : 0,
);

const diskPct = computed(() => {
    const current = props.latest;
    if (!current) return 0;
    const total = Number(current.disk_total_bytes) || 0;
    const used = Number(current.disk_used_bytes) || 0;
    if (total > 0) {
        return Math.min(Math.max((used / total) * 100, 0), 100);
    }
    return Math.min(Math.max(Number(current.disk_used_pct) || 0, 0), 100);
});
</script>

<template>
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border">
            <p class="text-sm text-muted-foreground">CPU Usage</p>
            <p class="mt-2 text-3xl font-bold">{{ cpuPct.toFixed(1) }}%</p>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-blue-500 transition-all"
                    :style="{ width: `${cpuPct}%` }"
                />
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                Update terakhir: {{ latest ? formatFullWib(latest.collected_at) : '-' }}
            </p>
        </div>

        <div class="rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border">
            <p class="text-sm text-muted-foreground">RAM Usage</p>
            <p class="mt-2 text-3xl font-bold">{{ ramPct.toFixed(1) }}%</p>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-emerald-500 transition-all"
                    :style="{ width: `${ramPct}%` }"
                />
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                {{ latest ? `${formatGB(latest.ram_used_bytes)} / ${formatGB(latest.ram_total_bytes)}` : '0.00 GB / 0.00 GB' }}
            </p>
        </div>

        <div class="rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border">
            <p class="text-sm text-muted-foreground">Kapasitas Disk</p>
            <p class="mt-2 text-3xl font-bold">{{ diskPct.toFixed(1) }}%</p>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-amber-500 transition-all"
                    :style="{ width: `${diskPct}%` }"
                />
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                {{ latest ? `${formatGB(latest.disk_used_bytes)} / ${formatGB(latest.disk_total_bytes)}` : '0.00 GB / 0.00 GB' }}
            </p>
        </div>
    </div>
</template>