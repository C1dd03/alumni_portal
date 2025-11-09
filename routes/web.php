<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => redirect()->route('alumni.login'));

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('alumni.login');
Route::post('/login', [AuthController::class, 'login'])->name('alumni.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('alumni.register');
Route::post('/register', [AuthController::class, 'register'])->name('alumni.store');

// Admin Routes (protected by role middleware)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    // Sub-Admin creation
    Route::get('/users/create-subadmin', [AdminController::class, 'createSubAdmin'])->name('users.subadmin.create');
    Route::post('/users/subadmin', [AdminController::class, 'storeSubAdmin'])->name('users.subadmin.store');
    Route::put('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::put('/users/{user}/deactivate', [AdminController::class, 'deactivateUser'])->name('users.deactivate');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Organization Management
    Route::get('/organizations', [AdminController::class, 'organizations'])->name('organizations');
    Route::get('/organizations/create', [AdminController::class, 'createOrganization'])->name('organizations.create');
    Route::post('/organizations', [AdminController::class, 'storeOrganization'])->name('organizations.store');
    Route::get('/organizations/{organization}/edit', [AdminController::class, 'editOrganization'])->name('organizations.edit');
    Route::put('/organizations/{organization}', [AdminController::class, 'updateOrganization'])->name('organizations.update');
    Route::put('/organizations/{organization}/approve', [AdminController::class, 'approveOrganization'])->name('organizations.approve');
    Route::put('/organizations/{organization}/deactivate', [AdminController::class, 'deactivateOrganization'])->name('organizations.deactivate');
    Route::delete('/organizations/{organization}', [AdminController::class, 'deleteOrganization'])->name('organizations.delete');
});

// Dashboard placeholders for other roles
Route::get('/subadmin/dashboard', fn() => 'Welcome Sub-admin Dashboard')->name('subadmin.dashboard');
Route::get('/alumni/dashboard', fn() => 'Welcome Alumni Dashboard')->name('alumni.dashboard');

