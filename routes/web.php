<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlockchainController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\FuelController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MileageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleTransferController;
use Illuminate\Support\Facades\Route;

// ── Publiques (guest) ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect('/login'));
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Audit public (sans login)
Route::get('/audit',       [AuditController::class, 'search'])->name('audit.search');
Route::get('/audit/{vin}', [AuditController::class, 'show'])->name('audit.show');

// Signature acheteur (sans login)
Route::get('/transfer/{transfer}/sign',  [VehicleTransferController::class, 'publicSign'])->name('transfers.public-sign');
Route::post('/transfer/{transfer}/sign', [VehicleTransferController::class, 'buyerSign'])->name('transfers.buyer-sign');

// ── Authentifiées ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [VehicleController::class, 'index'])->name('dashboard');

    // Blockchain
    Route::get('/blockchain/registre',       [BlockchainController::class, 'registre'])->name('blockchain.registre');
    Route::get('/blockchain/certifications', [BlockchainController::class, 'certifications'])->name('blockchain.certifications');

    // ── VÉHICULES : routes fixes d'abord, PUIS paramètres ──
    Route::get('/vehicles',        [VehicleController::class, 'list'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles',       [VehicleController::class, 'store'])->name('vehicles.store');
    // Paramètres après
    Route::get('/vehicles/{vehicle}',             [VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/vehicles/{vehicle}/edit',        [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}',             [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}',          [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::get('/vehicles/{vehicle}/transfer',    [VehicleTransferController::class, 'create'])->name('transfers.create');
    Route::post('/vehicles/{vehicle}/transfer',   [VehicleTransferController::class, 'store'])->name('transfers.store');

    // ── MAINTENANCES : routes fixes d'abord, PUIS paramètres ──
    Route::get('/maintenances',        [MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/create', [MaintenanceController::class, 'create'])->name('maintenances.create');
    Route::post('/maintenances',       [MaintenanceController::class, 'store'])->name('maintenances.store');
    // Paramètres après
    Route::get('/maintenances/{maintenance}',    [MaintenanceController::class, 'show'])->name('maintenances.show');
    Route::delete('/maintenances/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

    // Relevés kilométriques
    Route::post('/mileage', [MileageController::class, 'store'])->name('mileage.store');

    // Carburant
    Route::get('/fuel',              [FuelController::class, 'index'])->name('fuel.index');
    Route::post('/fuel',             [FuelController::class, 'store'])->name('fuel.store');
    Route::delete('/fuel/{fuelLog}', [FuelController::class, 'destroy'])->name('fuel.destroy');

    // Documents
    Route::get('/documents',                     [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents',                    [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/verify',   [DocumentController::class, 'verify'])->name('documents.verify');
    Route::delete('/documents/{document}',       [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Alertes
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');

    // Chauffeurs
    Route::get('/drivers',                     [DriverController::class, 'index'])->name('drivers.index');
    Route::post('/drivers/assign',             [DriverController::class, 'assign'])->name('drivers.assign');
    Route::post('/drivers/{vehicle}/unassign', [DriverController::class, 'unassign'])->name('drivers.unassign');

    // Transferts
    Route::get('/transfers',                     [VehicleTransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers/{transfer}/approve', [VehicleTransferController::class, 'adminApprove'])->name('transfers.approve');
    Route::post('/transfers/{transfer}/reject',  [VehicleTransferController::class, 'reject'])->name('transfers.reject');

    // Utilisateurs
    Route::get('/users',             [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',   [UserController::class, 'destroy'])->name('users.destroy');
});
