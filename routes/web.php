<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SubAdminController;
use App\Http\Controllers\AlumniController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('alumni.login');
Route::post('/login', [AuthController::class, 'login'])->name('alumni.login.submit');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('alumni.register');
Route::post('/register', [AuthController::class, 'register'])->name('alumni.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{id}/deactivate', [AdminController::class, 'deactivateUser'])->name('users.deactivate');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Sub-Admin Management
    Route::get('/subadmins', [AdminController::class, 'subAdmins'])->name('subadmins');
    Route::post('/subadmins', [AdminController::class, 'createSubAdmin'])->name('subadmins.create');
    
    // Organization Management
    Route::get('/organizations', [AdminController::class, 'organizations'])->name('organizations');
    Route::post('/organizations/{id}/approve', [AdminController::class, 'approveOrganization'])->name('organizations.approve');
    Route::post('/organizations/{id}/suspend', [AdminController::class, 'suspendOrganization'])->name('organizations.suspend');
    
    // Event Management
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events', [AdminController::class, 'createEvent'])->name('events.create');
    Route::post('/events/{id}/approve', [AdminController::class, 'approveEvent'])->name('events.approve');
    Route::post('/events/{id}/reject', [AdminController::class, 'rejectEvent'])->name('events.reject');
    
    // Announcements
    Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [AdminController::class, 'createAnnouncement'])->name('announcements.create');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    
    // Activity Logs
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity_logs');
});

// Sub-Admin routes
Route::middleware(['role:sub_admin'])->prefix('subadmin')->name('subadmin.')->group(function () {
    Route::get('/dashboard', [SubAdminController::class, 'dashboard'])->name('dashboard');
    
    // Organization Profile
    Route::get('/profile', [SubAdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [SubAdminController::class, 'updateProfile'])->name('profile.update');
    
    // Member Management
    Route::get('/members', [SubAdminController::class, 'members'])->name('members');
    
    // Events
    Route::get('/events', [SubAdminController::class, 'events'])->name('events');
    Route::post('/events', [SubAdminController::class, 'createEvent'])->name('events.create');
    
    // University Events
    Route::get('/university-events', [SubAdminController::class, 'universityEvents'])->name('university_events');
    Route::post('/university-events', [SubAdminController::class, 'submitUniversityEvent'])->name('university_events.submit');
    
    // Attendance
    Route::get('/attendance', [SubAdminController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/{event}/{participant}', [SubAdminController::class, 'markAttendance'])->name('attendance.mark');
    
    // Announcements
    Route::get('/announcements', [SubAdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [SubAdminController::class, 'createAnnouncement'])->name('announcements.create');
    
    // Reports
    Route::get('/reports', [SubAdminController::class, 'reports'])->name('reports');
});

// Alumni routes
Route::middleware(['role:alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniController::class, 'dashboard'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [AlumniController::class, 'profile'])->name('profile');
    Route::post('/profile', [AlumniController::class, 'updateProfile'])->name('profile.update');
    
    // Events
    Route::get('/my-events', [AlumniController::class, 'myEvents'])->name('my_events');
    Route::get('/event-history', [AlumniController::class, 'eventHistory'])->name('event_history');
    Route::get('/browse-events', [AlumniController::class, 'browseEvents'])->name('browse_events');
    Route::post('/events/{id}/register', [AlumniController::class, 'registerForEvent'])->name('events.register');
    Route::post('/events/{id}/cancel', [AlumniController::class, 'cancelRegistration'])->name('events.cancel');
    
    // Announcements
    Route::get('/announcements', [AlumniController::class, 'announcements'])->name('announcements');
});
