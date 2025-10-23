<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'Login'])->name('login');
Route::get('/dashboard', [PageController::class, 'Dashboard'])->name('dashboard');
Route::get('/inventory', [PageController::class, 'Inventory'])->name('inventory');
Route::get('/profile', [PageController::class, 'Profile'])->name('profile');

Route::post('/handle-login', [PageController::class, 'handleLogin'])->name('handle.login');