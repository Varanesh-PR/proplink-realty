<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ContactMessageController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

    Route::post('/favorites/{property}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/my-favorites', [FavoriteController::class, 'index'])->name('favorites.index');

    Route::post('/properties/{property}/contact', [ContactMessageController::class, 'store'])->name('contact.store');

    Route::get('/buy-properties', function () {
        return redirect()->route('properties.index', ['listing_type' => 'Sale']);
    })->name('buy.properties');

    Route::get('/rent-properties', function () {
        return redirect()->route('properties.index', ['listing_type' => 'Rent']);
    })->name('rent.properties');

    Route::get('/my-profile', function () {
        return view('profile', ['user' => auth()->user()]);
    })->name('profile');
});
