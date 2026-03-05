<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
//home page redirect to login page
Route::get('/', function () {
  return redirect()->route('login');
});


// Route::get('/dashboard/user', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard.user');


//profile routes for authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//logout route for authenticated users
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('user.logout');
   


//Authentication routes for sociallite and breeze
require __DIR__.'/auth.php';

require __DIR__.'/user.php';
require __DIR__.'/admin.php';
require __DIR__.'/super-admin.php';
