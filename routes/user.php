<?php

use Illuminate\Support\Facades\Route;

// User dashboard route
Route::get('/dashboard/user', function () {
    return view('dashboard.user-views.home');
})->middleware(['auth', 'verified'])->name('dashboard.user');

