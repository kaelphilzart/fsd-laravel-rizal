<?php 
use App\Http\Controllers\MetricController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureAgentToken;
use Illuminate\Support\Facades\Route;


Route::get('/ping', function () {
    return response()->json([
        'ok' => true,
        'service' => 'sysmon-api',
        'ts' => now()->toIso8601String(),
    ]);
});

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/metrics', [MetricController::class, 'metricIndex'])->name('api.metrics.index');
});

Route::middleware(EnsureAgentToken::class)->post('/metrics', [MetricController::class, 'store'])->name('api.metrics.store');;