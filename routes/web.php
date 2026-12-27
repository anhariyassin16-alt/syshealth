<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\PingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::get('/forgot-password', [\App\Http\Controllers\PasswordController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\PasswordController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\PasswordController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\PasswordController::class, 'reset'])->name('password.update');
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/machines');
    Route::resource('machines', MachineController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('/machines/{machine}/ping', PingController::class)->name('machines.ping');
    Route::get('/machines/{machine}/pdf', ReportController::class)->name('machines.pdf');
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::patch('/alerts/{alert}', [AlertController::class, 'resolve'])->name('alerts.resolve');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});