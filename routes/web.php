<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\PingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/machines');
    Route::resource('machines', MachineController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('/machines/{machine}/ping', PingController::class)->name('machines.ping');
    Route::get('/machines/{machine}/pdf', ReportController::class)->name('machines.pdf');
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::patch('/alerts/{alert}', [AlertController::class, 'resolve'])->name('alerts.resolve');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});