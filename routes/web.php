<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MachineController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/machines');
    Route::resource('machines', MachineController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::patch('/alerts/{alert}', [AlertController::class, 'resolve'])->name('alerts.resolve');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});