<?php

use App\Http\Controllers\DeferredController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', DeferredController::class)->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
