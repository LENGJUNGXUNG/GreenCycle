<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');

// Guest-only auth pages.
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Shared authenticated endpoints.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboardRedirect'])->name('dashboard');
});

// Resident-only features.
Route::prefix('resident')->middleware(['auth', 'role:resident'])->name('resident.')->group(function () {
    Route::get('/dashboard', [ResidentController::class, 'dashboard'])->name('dashboard');
    Route::get('/submit', [ResidentController::class, 'createPickup'])->name('submit');
    Route::post('/submit', [ResidentController::class, 'storePickup'])->name('submit.store');
    Route::get('/history', [ResidentController::class, 'history'])->name('history');
    Route::get('/points', [ResidentController::class, 'points'])->name('points');
    Route::post('/points/redeem', [ResidentController::class, 'redeemReward'])->name('points.redeem');
    Route::delete('/submit/{pickupRequest}', [ResidentController::class, 'cancelPickup'])->name('submit.cancel');
});

// Staff-only operational queue.
Route::prefix('staff')->middleware(['auth', 'role:staff'])->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/pickups', [StaffController::class, 'pickups'])->name('pickups');
    Route::post('/pickups/{pickupRequest}/collect', [StaffController::class, 'collect'])->name('pickups.collect');
});

// Admin-only management and reporting.
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    Route::get('/zones', [AdminController::class, 'zones'])->name('zones');
    Route::post('/zones', [AdminController::class, 'storeZone'])->name('zones.store');
    Route::put('/zones/{zone}', [AdminController::class, 'updateZone'])->name('zones.update');
    Route::delete('/zones/{zone}', [AdminController::class, 'deleteZone'])->name('zones.delete');
    
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

    Route::get('/pickups', [AdminController::class, 'pickups'])->name('pickups');
    Route::post('/pickups/{pickupRequest}/approve', [AdminController::class, 'approve'])->name('pickups.approve');
    Route::post('/pickups/{pickupRequest}/collect', [AdminController::class, 'collect'])->name('pickups.collect');
});

