<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('signup.login');
});

Route::middleware('guest')->group(function () {

Route::get('signup/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('signup/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('signup/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('signup/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::get('/dashboard',[AuthController::class,'dashboard'])->middleware('auth')->name('dashboard.show');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/signup/login')->with('success', 'Logged out successfully!');
})->middleware('auth')->name('logout');

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('password/reset/{token}',  [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


//makeing group middleware + prefix//
Route::middleware('auth')->prefix('student')->group(function () {
    Route::get('/create',[StudentController::class,'create'])->name('student.create');
    Route::post('/store',[StudentController::class,'store'])->name('student.store');
    Route::get('/search', [StudentController::class, 'search'])->name('students.search');

    //edit//
    Route::get('/edit/{id}',[StudentController::class,'edit'])->name('student.edit');
    Route::put('/update/{id}',[StudentController::class,'update'])->name('student.update');
    //delete//
    Route::delete('/delete/{id}',[StudentController::class,'delete'])->name('student.delete');
});