<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Officer Management Routes
    Route::resource('officers', \App\Http\Controllers\OfficerController::class);

    // Branch Management Routes
    Route::resource('branches', \App\Http\Controllers\BranchController::class);

    // SB Units Management Routes
    Route::resource('sb-units', \App\Http\Controllers\SBUnitController::class);
});

require __DIR__.'/auth.php';
