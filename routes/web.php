<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketReplyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name("home");

Route::middleware(['auth', 'role:staff,admin'])->group(function () {
    Route::patch('/tickets/{ticket}/take-charge', [TicketController::class, 'takeCharge'])->name('tickets.takeCharge');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'markStatus'])->name('tickets.markStatus');
    Route::patch('/tickets/{ticket}/release', [TicketController::class, 'release'])->name('tickets.release');
});

Route::middleware('auth')->group(function () {
    
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tickets', TicketController::class);

    Route::post('/tickets/{ticket}/reply', 
        [TicketReplyController::class, 'store'])->name('tickets.reply');
    Route::patch('/tickets/{ticket}/cancel', 
        [TicketController::class, 'cancel'])->name('tickets.cancel');
});

require __DIR__.'/auth.php';
