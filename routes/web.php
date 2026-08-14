<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketReplyController;
use App\Http\Controllers\TicketReportController;
use App\Http\Controllers\TicketDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name("home");

Route::middleware(['auth', 'role:staff,admin'])->group(function () {
    //admin & staff actions
    Route::patch('/tickets/{ticket}/take-charge', [TicketController::class, 'takeCharge'])->name('tickets.takeCharge');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'markStatus'])->name('tickets.markStatus');
    Route::patch('/tickets/{ticket}/release', [TicketController::class, 'release'])->name('tickets.release');
    //stats
    Route::get('/tickets/dashboard', [TicketDashboardController::class, 'index'])->name('tickets.dashboard');
    Route::get('/tickets/dashboard/stats', [TicketDashboardController::class, 'stats'])->name('tickets.dashboard.stats');

});
// admin-only routes!
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/tickets/reports', [TicketReportController::class, 'index'])->name('tickets.reports');
    Route::get('/tickets/reports/data', [TicketReportController::class, 'data'])->name('tickets.reports.data');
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
