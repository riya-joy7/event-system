<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;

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
});



Route::middleware(['auth'])->group(function(){
    Route::get('/events',[EventController::class, 'index']);
    Route::post('/register/{id}',[RegistrationController::class,'register']);

    Route::middleware(['admin'])->group(function(){

    //Create
    Route::get('/events/create',[EventController::class,'create']);
    Route::post('/events',[EventController::class,'store']);

    //edit and update
    Route::get('/events/{id}/edit',[EventController::class,'edit']);
    Route::post('/events/{id}/update',[EventController::class,'update']);

    //delete
    Route::get('/events/{id}/delete',[EventController::class,'destroy']);

    });

    Route::get('/events/{id}/registrations',[EventController::class,'registrations']);
});
require __DIR__.'/auth.php';
