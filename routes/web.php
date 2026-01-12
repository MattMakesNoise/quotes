<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuoteController;
use App\Models\Quote;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $quote = Quote::inRandomOrder()->first();

    return view('welcome', ['quote' => $quote]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('quotes', QuoteController::class)->names('quotes');
});

require __DIR__.'/auth.php';
