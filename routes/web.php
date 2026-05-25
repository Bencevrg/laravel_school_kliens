<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return view('home');
});
Route::get('/', [ClientController::class, 'home'])->name('home');
Route::get('/listak', [ClientController::class, 'students'])->name('students.index');
Route::get('/kereses', [ClientController::class, 'search'])->name('classes.index');
Route::delete('/kereses/{id}', [ClientController::class, 'deleteClass'])->name('classes.destroy');