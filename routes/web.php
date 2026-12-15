<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// PÁGINA INICIAL
Route::get('/', [EquipmentController::class, 'home'])->name('home');

// ROTAS DE ADMINISTRADOR
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/equipments/create', [EquipmentController::class, 'create'])->name('equipments.create');
    Route::post('/equipments', [EquipmentController::class, 'store'])->name('equipments.store');
    Route::get('/equipments/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipments.edit');
    Route::put('/equipments/{equipment}', [EquipmentController::class, 'update'])->name('equipments.update');
    Route::delete('/equipments/{equipment}', [EquipmentController::class, 'destroy'])->name('equipments.destroy');

    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::put('/loans/{loan}', [LoanController::class, 'update'])->name('loans.update');

    // Dashboard de Gestão
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ROTAS DE UTILIZADOR COM LOGIN
Route::middleware(['auth'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
});

// ROTAS PÚBLICAS
Route::get('/equipments', [EquipmentController::class, 'index'])->name('equipments.index');
Route::get('/equipments/{equipment}', [EquipmentController::class, 'show'])->name('equipments.show');

// ROTAS LOGIN / REGISTER
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rota para exportar o PDF
Route::get('/emprestimos/pdf', [LoanController::class, 'exportPdf'])->name('loans.pdf');
