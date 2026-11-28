<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');

/*
 * Dipanggil tiap hari oleh .github/workflows/supabase-keep-alive.yml.
 * Menulis ke database supaya Supabase (paket gratis) tidak menganggap project menganggur.
 * Tanpa middleware "web" agar setiap ping tidak membuat baris session baru.
 */
Route::get('/keep-alive', function () {
    Cache::store('database')->forever('keep-alive', now()->toIso8601String());

    return response()->json([
        'status' => 'ok',
        'last_write' => Cache::store('database')->get('keep-alive'),
    ])->header('Cache-Control', 'no-store');
})->withoutMiddleware('web')->middleware('throttle:10,1');
