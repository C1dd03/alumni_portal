<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\Admin\EventApprovalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\SubAdmin\EventController as SubAdminEventController;
use App\Http\Controllers\Alumni\ProfileController;
use App\Http\Controllers\Alumni\DashboardController;
use App\Http\Controllers\Alumni\EventController as AlumniEventController;
use App\Http\Controllers\AnnouncementController;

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
    
    // User Management Routes
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::put('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
    Route::put('/users/{user}/reject', [AdminUserController::class, 'reject'])->name('users.reject');
    Route::get('/users/pending/approval', [AdminUserController::class, 'pending'])->name('users.pending');
    Route::post('/users/{user}/assign-organization', [AdminUserController::class, 'assignToOrganization'])->name('users.assign-organization');
    
    // Organization Management Routes
    Route::get('/organizations', [AdminOrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/create', [AdminOrganizationController::class, 'create'])->name('organizations.create');
    Route::post('/organizations', [AdminOrganizationController::class, 'store'])->name('organizations.store');
    Route::get('/organizations/{organization}', [AdminOrganizationController::class, 'show'])->name('organizations.show');
    Route::get('/organizations/{organization}/edit', [AdminOrganizationController::class, 'edit'])->name('organizations.edit');
    Route::put('/organizations/{organization}', [AdminOrganizationController::class, 'update'])->name('organizations.update');
    Route::delete('/organizations/{organization}', [AdminOrganizationController::class, 'destroy'])->name('organizations.destroy');
    Route::put('/organizations/{organization}/approve', [AdminOrganizationController::class, 'approve'])->name('organizations.approve');
    Route::put('/organizations/{organization}/reject', [AdminOrganizationController::class, 'reject'])->name('organizations.reject');
    Route::get('/organizations/pending/approval', [AdminOrganizationController::class, 'pending'])->name('organizations.pending');
    
    // Event Management Routes
    Route::get('/events', [EventApprovalController::class, 'allEvents'])->name('events.index');
    Route::get('/events/pending', [EventApprovalController::class, 'index'])->name('events.pending');
    Route::get('/events/approved', [EventApprovalController::class, 'approvedEvents'])->name('events.approved');
    Route::get('/events/rejected', [EventApprovalController::class, 'rejectedEvents'])->name('events.rejected');
    Route::get('/events/{event}', [EventApprovalController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/edit', [EventApprovalController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventApprovalController::class, 'update'])->name('events.update');
    Route::put('/events/{event}/approve', [EventApprovalController::class, 'approve'])->name('events.approve');
    Route::put('/events/{event}/reject', [EventApprovalController::class, 'reject'])->name('events.reject');
    Route::delete('/events/{event}', [EventApprovalController::class, 'destroy'])->name('events.destroy');
    
    // Announcement Management Routes
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    
    // Reports Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/alumni-by-course', [ReportController::class, 'alumniByCourse'])->name('reports.alumni-by-course');
    Route::get('/reports/alumni-by-batch', [ReportController::class, 'alumniByBatch'])->name('reports.alumni-by-batch');
    Route::get('/reports/event-participation', [ReportController::class, 'eventParticipation'])->name('reports.event-participation');
});

// Sub-admin Routes (protected by role middleware)
Route::middleware(['auth', 'role:sub_admin'])->prefix('subadmin')->name('subadmin.')->group(function () {
    Route::get('/dashboard', [SubAdminEventController::class, 'dashboard'])->name('dashboard');
    
    // Event Management Routes
    Route::get('/events', [SubAdminEventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [SubAdminEventController::class, 'create'])->name('events.create');
    Route::post('/events', [SubAdminEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [SubAdminEventController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/edit', [SubAdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [SubAdminEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [SubAdminEventController::class, 'destroy'])->name('events.destroy');
    
    // Announcement Routes
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

// Alumni Routes (protected by role middleware)
Route::middleware(['auth', 'role:alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/create', [ProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    
    // Event Routes
    Route::get('/events', [AlumniEventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [AlumniEventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/register', [AlumniEventController::class, 'register'])->name('events.register');
    Route::post('/events/{event}/unregister', [AlumniEventController::class, 'unregister'])->name('events.unregister');
    
    // Announcement Routes
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
});

