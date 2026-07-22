<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', fn () => redirect()->route(Auth::check() ? 'panel' : 'login'));

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

Route::middleware('auth')->group(function (): void {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');
    Route::get('/operacion-demo', [PanelController::class, 'operationalDemo'])->name('operational.demo');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
