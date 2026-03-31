<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Single Controller for all Static Pages
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/lifestyle', [PageController::class, 'lifestyle'])->name('lifestyle');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');