<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/products', function () {
        return Inertia::render('Products');
    });

    // Endpoint data
    Route::get('/products-data', [ProductController::class, 'index']);
    Route::post('/products-data', [ProductController::class, 'store']);
    Route::put('/products-data/{product}', [ProductController::class, 'update']);
    Route::delete('/products-data/{product}', [ProductController::class, 'destroy']);
});


Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
