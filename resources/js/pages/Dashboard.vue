<script setup lang="ts">
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { useMetrics } from '@/composables/useMetrics';
import type { MetricRow, MetricFilters } from '@/types';
import MetricSummaryCards from '@/components/monitoring/MetricSummaryCards.vue';
import CpuRamHistoryChart from '@/components/monitoring/CpuRamHistoryChart.vue';
import DiskUsageCard from '@/components/monitoring/DiskUsageCard.vue';
import MetricsHistoryTable from '@/components/monitoring/MetricsHistoryTable.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Utama',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    metrics: MetricRow[];
    filters?: MetricFilters;
}>();

const metricsRef = computed(() => props.metrics);

const {
    chron,
    latest,
    tableRows,
    diskSummary,
    refresh,
} = useMetrics(metricsRef);
</script>

<template>
    <Head title="Utama - Server Monitoring" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div v-if="latest" class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
            <span>
                Node: <strong class="font-mono text-foreground">{{ latest.node_id }}</strong>
                · Mount: <strong class="font-mono text-foreground">{{ latest.disk_path }}</strong>
                · Sampel: <strong class="font-mono text-foreground">{{ chron.length }}</strong>
            </span>
            <button type="button" class="underline" @click="refresh">
                Auto-refresh tiap 20 detik · Zona WIB
            </button>
        </div>

        <MetricSummaryCards :latest="latest" />

        <div class="grid gap-4 lg:grid-cols-3">
            <CpuRamHistoryChart :metrics="chron" />
            <DiskUsageCard :summary="diskSummary" />
        </div>

        <MetricsHistoryTable :rows="tableRows" />
    </div>
</template>