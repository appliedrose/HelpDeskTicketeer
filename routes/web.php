<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name("home");

Route::get('/test', function(){
    return "this is a test!";
})->name("testpage");

Route::prefix("test")->group(function(){

    Route::get('/flame', function(){
        return "this is the first test!";
    })->name("test1");

    Route::get('/cinder', function(){
        return "this is a second test!";
    })->name("test2");
});

Route::get('/formulaire', function(){
    return view('formulaire');
})->name("formulaire");

Route::post('/formsubmitted',  function(Request $request){
    $request->validate([
        'fullname' => 'required|min:3|max:30',
        'number'   => 'min:3|max:30',
        'email'    => 'min:3|max:30|email'
    ]);
    $fullname = $request->input("fullname");
    $number   = $request->input("number");
    $email    = $request->input("email");
    $type     = $request->input("ticktype");
    return("your fullname is " . $fullname . ".<br> your number is " . $number .
    "<br>email: ". $email . "<br>the problem youre facing is of the type: " . $type);
})->name("formsubmitted");

Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class);});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
