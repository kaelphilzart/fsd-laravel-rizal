<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('metrics', function (Blueprint $table) {
            $table->id();
            $table->string('node_id', 120);
            $table->timestamp('collected_at');
            $table->decimal('cpu_usage_pct', 5, 2);
            $table->unsignedBigInteger('ram_total_bytes');
            $table->unsignedBigInteger('ram_used_bytes');
            $table->decimal('ram_used_pct', 5, 2);
            $table->string('disk_path', 120)->default('/');
            $table->unsignedBigInteger('disk_total_bytes');
            $table->unsignedBigInteger('disk_used_bytes');
            $table->decimal('disk_used_pct', 5, 2);
            $table->timestamps();

            $table->unique(['node_id', 'disk_path', 'collected_at'], 'server_metrics_node_disk_time_unique');
            $table->index(['node_id', 'collected_at'], 'server_metrics_node_time_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_metrics');
    }
};
