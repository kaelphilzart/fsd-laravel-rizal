import { computed, onMounted, onUnmounted, type Ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { formatDateTime } from '@/lib/format-date';
import type { DiskSummary, MetricRow } from '@/types';

const GB = 1024 ** 3;

export function formatGB(bytes: number): string {
    return `${(bytes / GB).toFixed(2)} GB`;
}

export function formatChartTime(dt: string): string {
    return formatDateTime(dt, {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    });
}

export function formatFullWib(dt: string): string {
    return `${formatDateTime(dt, {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    })} WIB`;
}

export function useMetrics(
    metrics: Ref<MetricRow[]>,
    intervalMs = 20_000,
) {
    const chron = computed(() => metrics.value);

    const latest = computed<MetricRow | null>(() =>
        chron.value.length > 0 ? chron.value[chron.value.length - 1] : null,
    );

    const tableRows = computed(() => [...chron.value].reverse());

    const diskSummary = computed<DiskSummary>(() => {
        const current = latest.value;
        if (!current) {
            return {
                totalGB: 0,
                usedGB: 0,
                freeGB: 0,
                usedPct: 0,
                freePct: 0,
            };
        }

        const totalBytes = Math.max(Number(current.disk_total_bytes) || 0, 0);
        const usedBytes = Math.min(
            Math.max(Number(current.disk_used_bytes) || 0, 0),
            totalBytes,
        );
        const freeBytes = Math.max(totalBytes - usedBytes, 0);

        const usedPct =
            Number(current.disk_used_pct) ||
            (totalBytes > 0 ? (usedBytes / totalBytes) * 100 : 0);
        const freePct = Math.max(100 - Math.min(usedPct, 100), 0);

        return {
            totalGB: totalBytes / GB,
            usedGB: usedBytes / GB,
            freeGB: freeBytes / GB,
            usedPct: Math.min(usedPct, 100),
            freePct,
        };
    });

    const refresh = () => {
        router.reload({
            only: ['metrics'],
        });
    };

    let pollTimer: ReturnType<typeof setInterval> | null = null;

    onMounted(() => {
        pollTimer = setInterval(() => {
            if (document.hidden) return;
            refresh();
        }, intervalMs);
    });

    onUnmounted(() => {
        if (pollTimer) clearInterval(pollTimer);
    });

    return {
        chron,
        latest,
        tableRows,
        diskSummary,
        refresh,
        formatGB,
        formatChartTime,
        formatFullWib,
    };
}