<?php

namespace App\Http\Controllers;

use App\Models\Metric;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class MetricController extends Controller
{
    public function index(Request $request): Response|JsonResponse
    {
        $limit = min(max((int) $request->query('limit', 60), 1), 1440);
        $nodeId = $request->query('node_id');
        $diskPath = $request->query('disk_path');

        $query = Metric::query()->orderByDesc('collected_at');

        if ($nodeId) {
            $query->where('node_id', $nodeId);
        }

        if ($diskPath) {
            $query->where('disk_path', $diskPath);
        }

        $metrics = $query->limit($limit)->get()->reverse()->values();

        if ($request->wantsJson()) {
            return response()->json(['data' => $metrics]);
        }

        return Inertia::render('Dashboard', [
            'metrics' => $metrics,
            'filters' => [
                'node_id' => $nodeId,
                'disk_path' => $diskPath,
                'limit' => $limit,
            ],
        ]);
    }

    public function metricIndex(Request $request): JsonResponse
    {
        $limit = min(max((int) $request->integer('limit', 60), 1), 500);

        $query = Metric::query()
            ->when($request->filled('node_id'), fn ($q) => $q->where('node_id', $request->string('node_id')))
            ->when($request->filled('disk_path'), fn ($q) => $q->where('disk_path', $request->string('disk_path')))
            ->orderByDesc('collected_at')
            ->limit($limit);

        $metrics = $query->get()->reverse()->values();

        return response()->json([
            'metrics' => $metrics,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'node_id' => ['required', 'string', 'max:120'],
            'collected_at' => ['required', 'date'],
            'cpu_usage_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'ram_total_bytes' => ['required', 'integer', 'min:0'],
            'ram_used_bytes' => ['required', 'integer', 'min:0'],
            'ram_used_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'disk_path' => ['required', 'string', 'max:120'],
            'disk_total_bytes' => ['required', 'integer', 'min:0'],
            'disk_used_bytes' => ['required', 'integer', 'min:0'],
            'disk_used_pct' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $collectedAt = Carbon::parse($validated['collected_at'])->utc()->toDateTimeString();

        Metric::query()->upsert(
            [[
                'node_id' => $validated['node_id'],
                'collected_at' => $collectedAt,
                'cpu_usage_pct' => $validated['cpu_usage_pct'],
                'ram_total_bytes' => $validated['ram_total_bytes'],
                'ram_used_bytes' => $validated['ram_used_bytes'],
                'ram_used_pct' => $validated['ram_used_pct'],
                'disk_path' => $validated['disk_path'],
                'disk_total_bytes' => $validated['disk_total_bytes'],
                'disk_used_bytes' => $validated['disk_used_bytes'],
                'disk_used_pct' => $validated['disk_used_pct'],
            ]],
            ['node_id', 'disk_path', 'collected_at'],
            [
                'cpu_usage_pct',
                'ram_total_bytes',
                'ram_used_bytes',
                'ram_used_pct',
                'disk_total_bytes',
                'disk_used_bytes',
                'disk_used_pct',
                'updated_at',
            ]
        );

        return response()->json(['status' => 'ok'], 201);
    }
}