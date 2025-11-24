<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;
use App\Policies\SubAdminPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap views for pagination links to match existing CSS styling
        Paginator::useBootstrap();
        
        // Register Sub-Admin Policy Gates
        Gate::define('manage-organization', [SubAdminPolicy::class, 'manageOrganization']);
        Gate::define('view-members', [SubAdminPolicy::class, 'viewMembers']);
        Gate::define('manage-event', [SubAdminPolicy::class, 'manageEvent']);
        Gate::define('edit-university-event', [SubAdminPolicy::class, 'editUniversityEvent']);
        Gate::define('manage-announcement', [SubAdminPolicy::class, 'manageAnnouncement']);
        Gate::define('access-organization-data', [SubAdminPolicy::class, 'accessOrganizationData']);
        Gate::define('manage-subadmins', [SubAdminPolicy::class, 'manageSubAdmins']);
        Gate::define('access-admin-features', [SubAdminPolicy::class, 'accessAdminFeatures']);
        Gate::define('modify-user-credentials', [SubAdminPolicy::class, 'modifyUserCredentials']);
    }
}
