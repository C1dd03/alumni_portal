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

// Authentication routes with rate limiting
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('alumni.login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1') // 5 attempts per minute
    ->name('alumni.login.submit');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('alumni.register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1') // 3 attempts per minute
    ->name('alumni.store');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{id}/activate', [AdminController::class, 'activateUser'])->name('users.activate');
    Route::post('/users/{id}/deactivate', [AdminController::class, 'deactivateUser'])->name('users.deactivate');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{id}/reset-password', [AdminController::class, 'resetUserPassword'])->name('users.reset_password');
    Route::post('/users/{id}/update-role', [AdminController::class, 'updateUserRole'])->name('users.update_role');
    
    // Sub-Admin Management
    Route::get('/subadmins', [AdminController::class, 'subAdmins'])->name('subadmins');
    Route::post('/subadmins', [AdminController::class, 'createSubAdmin'])->name('subadmins.create');
    Route::put('/subadmins/{id}', [AdminController::class, 'editSubAdmin'])->name('subadmins.edit');
    Route::delete('/subadmins/{id}', [AdminController::class, 'deleteSubAdmin'])->name('subadmins.delete');
    
    // Organization Management
    Route::get('/organizations', [AdminController::class, 'organizations'])->name('organizations');
    Route::post('/organizations', [AdminController::class, 'createOrganization'])->name('organizations.create');
    Route::post('/organizations/{id}/approve', [AdminController::class, 'approveOrganization'])->name('organizations.approve');
    Route::post('/organizations/{id}/reject', [AdminController::class, 'rejectOrganization'])->name('organizations.reject');
    Route::post('/organizations/{id}/suspend', [AdminController::class, 'suspendOrganization'])->name('organizations.suspend');
    Route::post('/organizations/{id}/deactivate', [AdminController::class, 'deactivateOrganization'])->name('organizations.deactivate');
    Route::put('/organizations/{id}', [AdminController::class, 'editOrganization'])->name('organizations.edit');
    Route::delete('/organizations/{id}', [AdminController::class, 'deleteOrganization'])->name('organizations.delete');
    Route::post('/organizations/{id}/assign-subadmin', [AdminController::class, 'assignSubAdmin'])->name('organizations.assign_subadmin');
    Route::post('/organizations/{id}/unassign-subadmin', [AdminController::class, 'unassignSubAdmin'])->name('organizations.unassign_subadmin');
    Route::get('/organizations/{id}/activity', [AdminController::class, 'viewOrganizationActivity'])->name('organizations.activity');
    
    // Event Management
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events', [AdminController::class, 'createEvent'])->name('events.create');
    Route::put('/events/{id}', [AdminController::class, 'editEvent'])->name('events.edit');
    Route::delete('/events/{id}', [AdminController::class, 'deleteEvent'])->name('events.delete');
    Route::post('/events/{id}/approve', [AdminController::class, 'approveEvent'])->name('events.approve');
    Route::post('/events/{id}/reject', [AdminController::class, 'rejectEvent'])->name('events.reject');
    Route::get('/events/{id}/participants', [AdminController::class, 'viewEventParticipants'])->name('events.participants');
    
    // Announcements
    Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [AdminController::class, 'createAnnouncement'])->name('announcements.create');
    Route::put('/announcements/{id}', [AdminController::class, 'editAnnouncement'])->name('announcements.edit');
    Route::delete('/announcements/{id}', [AdminController::class, 'deleteAnnouncement'])->name('announcements.delete');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/export', [AdminController::class, 'exportReport'])->name('reports.export');
    
    // Sponsorships
    Route::get('/sponsorships', [AdminController::class, 'sponsorships'])->name('sponsorships');
    Route::get('/sponsorships/{id}', [AdminController::class, 'viewSponsorship'])->name('sponsorships.view');
    
    // Organization Performance Reports
    Route::get('/organization-reports', [AdminController::class, 'organizationReports'])->name('organization_reports');
    Route::post('/organization-reports/export', [AdminController::class, 'exportOrganizationReports'])->name('organization_reports.export');
    Route::get('/organization-reports/{id}', [AdminController::class, 'organizationReportDetail'])->name('organization_reports.detail');
    Route::post('/organization-reports/{id}/export', [AdminController::class, 'exportOrganizationDetailReport'])->name('organization_reports.detail.export');
    
    // Analytics
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::post('/analytics/export', [AdminController::class, 'exportAnalytics'])->name('analytics.export');
    
    // Activity Logs
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity_logs');
    Route::get('/users/{id}/activity', [AdminController::class, 'viewUserActivity'])->name('users.activity');
    
    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/backup', [AdminController::class, 'backupSystem'])->name('backup');
    
    // Change Password
    Route::post('/change-password', [AdminController::class, 'changePassword'])->name('change_password');
    
    // Trash Management (Soft Deletes)
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/users', [AdminController::class, 'trashedUsers'])->name('users');
        Route::post('/users/{id}/restore', [AdminController::class, 'restoreUser'])->name('users.restore');
        Route::delete('/users/{id}/force', [AdminController::class, 'forceDeleteUser'])->name('users.force_delete');
        
        Route::get('/organizations', [AdminController::class, 'trashedOrganizations'])->name('organizations');
        Route::post('/organizations/{id}/restore', [AdminController::class, 'restoreOrganization'])->name('organizations.restore');
        Route::delete('/organizations/{id}/force', [AdminController::class, 'forceDeleteOrganization'])->name('organizations.force_delete');
        
        Route::get('/events', [AdminController::class, 'trashedEvents'])->name('events');
        Route::post('/events/{id}/restore', [AdminController::class, 'restoreEvent'])->name('events.restore');
        Route::delete('/events/{id}/force', [AdminController::class, 'forceDeleteEvent'])->name('events.force_delete');
    });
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
    Route::put('/events/{id}', [SubAdminController::class, 'editEvent'])->name('events.edit');
    Route::delete('/events/{id}', [SubAdminController::class, 'deleteEvent'])->name('events.delete');
    Route::get('/events/{id}/registrants', [SubAdminController::class, 'viewEventRegistrants'])->name('events.registrants');
    Route::post('/events/{id}/update-qr', [SubAdminController::class, 'updateOrganizationEventQr'])->name('events.update_qr');
    
    // University Events
    Route::get('/university-events', [SubAdminController::class, 'universityEvents'])->name('university_events');
    Route::post('/university-events', [SubAdminController::class, 'submitUniversityEvent'])->name('university_events.submit');
    Route::put('/university-events/{id}', [SubAdminController::class, 'editUniversityEvent'])->name('university_events.edit');
    Route::post('/university-events/{id}/update-qr', [SubAdminController::class, 'updateUniversityEventQr'])->name('university_events.update_qr');
    
    // Attendance
    Route::get('/attendance', [SubAdminController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/{event}/{participant}', [SubAdminController::class, 'markAttendance'])->name('attendance.mark');
    
    // Announcements
    Route::get('/announcements', [SubAdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [SubAdminController::class, 'createAnnouncement'])->name('announcements.create');
    Route::put('/announcements/{id}', [SubAdminController::class, 'editAnnouncement'])->name('announcements.edit');
    Route::delete('/announcements/{id}', [SubAdminController::class, 'deleteAnnouncement'])->name('announcements.delete');
    
    // Reports & Analytics
    Route::get('/reports', [SubAdminController::class, 'reports'])->name('reports');
    Route::get('/reports/attendance', [SubAdminController::class, 'attendanceReports'])->name('reports.attendance');
    Route::get('/reports/participation', [SubAdminController::class, 'participationAnalytics'])->name('reports.participation');
    Route::get('/reports/sponsorships', [SubAdminController::class, 'sponsorshipReports'])->name('reports.sponsorships');
    Route::post('/reports/export', [SubAdminController::class, 'exportReport'])->name('reports.export');
    
    // Sponsorships
    Route::get('/sponsorships', [SubAdminController::class, 'sponsorships'])->name('sponsorships');
    Route::get('/events/{id}/sponsorships', [SubAdminController::class, 'viewEventSponsorships'])->name('events.sponsorships');
    Route::post('/sponsorships/{id}/confirm', [SubAdminController::class, 'confirmSponsorship'])->name('sponsorships.confirm');
    Route::post('/sponsorships/{id}/reject', [SubAdminController::class, 'rejectSponsorship'])->name('sponsorships.reject');
    Route::post('/sponsorships/{id}/cancel', [SubAdminController::class, 'cancelSponsorship'])->name('sponsorships.cancel');
    
    // Change Password
    Route::post('/change-password', [SubAdminController::class, 'changePassword'])->name('change_password');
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
    
    // Sponsorships
    Route::get('/sponsorships', [AlumniController::class, 'sponsorships'])->name('sponsorships');
    Route::post('/sponsorships/{event}', [AlumniController::class, 'storeSponsorship'])->name('sponsorships.store');
    
    // Change Password
    Route::post('/change-password', [AlumniController::class, 'changePassword'])->name('change_password');
});
