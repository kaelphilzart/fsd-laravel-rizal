<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $node_id
 * @property Carbon $collected_at
 * @property float $cpu_usage_pct
 * @property int $ram_total_bytes
 * @property int $ram_used_bytes
 * @property float $ram_used_pct
 * @property string $disk_path
 * @property int $disk_total_bytes
 * @property int $disk_used_bytes
 * @property float $disk_used_pct
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'node_id',
    'collected_at',
    'cpu_usage_pct',
    'ram_total_bytes',
    'ram_used_bytes',
    'ram_used_pct',
    'disk_path',
    'disk_total_bytes',
    'disk_used_bytes',
    'disk_used_pct',
])]
class Metric extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'collected_at' => 'datetime',
            'cpu_usage_pct' => 'float',
            'ram_total_bytes' => 'integer',
            'ram_used_bytes' => 'integer',
            'ram_used_pct' => 'float',
            'disk_total_bytes' => 'integer',
            'disk_used_bytes' => 'integer',
            'disk_used_pct' => 'float',
        ];
    }
}