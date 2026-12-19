<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MetricController;  

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [MetricController::class, 'index'])->name('dashboard');
});

require __DIR__.'/settings.php';
