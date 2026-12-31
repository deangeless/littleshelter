<?php

use App\Http\Controllers\Admin\SpeciesController as AdminSpeciesController;
use App\Http\Controllers\Admin\PetController as AdminPetController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Support\Facades\Route;


//Public
Route::get('/', [PetController::class, 'index'])->name('pets.index');
Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');
Route::get('/especies/{species}', [SpeciesController::class, 'show'])->name('species.show');

//Admin
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('species', AdminSpeciesController::class)->except(['show']);
    Route::resource('pets', AdminPetController::class)->except(['show']);
    Route::patch('pets/{pet}/toggle-adopted', [AdminPetController::class, 'toggleAdopted'])
        ->name('pets.toggle-adopted');
});


//Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

//Logout
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


