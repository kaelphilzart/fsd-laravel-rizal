<script setup lang="ts">
import { formatFullWib, formatGB } from '@/composables/useMetrics';
import type { MetricRow } from '@/types';

defineProps<{
    rows: MetricRow[];
}>();
</script>

<template>
    <div class="rounded-xl border border-sidebar-border/70 p-5 dark:border-sidebar-border">
        <h2 class="mb-4 text-base font-semibold">Riwayat Metrik Server</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-sidebar-border/70 text-xs uppercase text-muted-foreground">
                    <tr>
                        <th class="px-3 py-2">Waktu</th>
                        <th class="px-3 py-2">Node</th>
                        <th class="px-3 py-2">CPU (%)</th>
                        <th class="px-3 py-2">RAM Used / Total</th>
                        <th class="px-3 py-2">RAM (%)</th>
                        <th class="px-3 py-2">Disk Used / Total</th>
                        <th class="px-3 py-2">Disk (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/50">
                    <tr v-for="row in rows" :key="row.id" class="hover:bg-muted/40">
                        <td class="px-3 py-2.5 whitespace-nowrap font-mono text-xs">
                            {{ formatFullWib(row.collected_at) }}
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap font-mono text-xs">
                            {{ row.node_id }}
                        </td>
                        <td class="px-3 py-2.5">{{ Number(row.cpu_usage_pct).toFixed(1) }}%</td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            {{ formatGB(row.ram_used_bytes) }} / {{ formatGB(row.ram_total_bytes) }}
                        </td>
                        <td class="px-3 py-2.5">{{ Number(row.ram_used_pct).toFixed(1) }}%</td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            {{ formatGB(row.disk_used_bytes) }} / {{ formatGB(row.disk_total_bytes) }}
                        </td>
                        <td class="px-3 py-2.5">{{ Number(row.disk_used_pct).toFixed(1) }}%</td>
                    </tr>
                    <tr v-if="rows.length === 0">
                        <td colspan="7" class="px-3 py-6 text-center text-muted-foreground">
                            Belum ada data metrik masuk dari agent Golang.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>