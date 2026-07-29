<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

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

Route::resource('tickets', TicketController::class);