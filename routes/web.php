<?php

use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/', \App\Livewire\Dashboard::class)
        ->name('dashboard');

    Route::get('/import', \App\Livewire\Import::class)
        ->name('import');

    Route::get('/transactions', \App\Livewire\Transactions::class)
        ->name('transactions');
});



