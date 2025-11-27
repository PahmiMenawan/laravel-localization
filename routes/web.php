<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('lang/{locale}', function ($locale) {
    if(in_array($locale, ['en', 'id'])){
        session(['locale' => $locale]);
    }
    return back();
})->name('locale.switch');

// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register']);
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route::get('/dashboard', function(){
//     return view('dashboard');
// })->middleware('auth')->name('dashboard');
