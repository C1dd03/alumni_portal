{{-- Sub-Admin Sidebar Navigation --}}
<a href="{{ route('subadmin.dashboard') }}" class="nav-item {{ request()->routeIs('subadmin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>
</a>

<a href="{{ route('subadmin.profile') }}" class="nav-item {{ request()->routeIs('subadmin.profile*') ? 'active' : '' }}">
    <i class="bi bi-building"></i>
    <span>Organization Profile</span>
</a>

<a href="{{ route('subadmin.members') }}" class="nav-item {{ request()->routeIs('subadmin.members*') ? 'active' : '' }}">
    <i class="bi bi-people"></i>
    <span>Member Management</span>
</a>

<a href="{{ route('subadmin.events') }}" class="nav-item {{ request()->routeIs('subadmin.events') ? 'active' : '' }}">
    <i class="bi bi-calendar-event"></i>
    <span>Organization Events</span>
</a>

<a href="{{ route('subadmin.university_events') }}" class="nav-item {{ request()->routeIs('subadmin.university_events*') ? 'active' : '' }}">
    <i class="bi bi-calendar-check"></i>
    <span>University Proposals</span>
</a>

<a href="{{ route('subadmin.attendance') }}" class="nav-item {{ request()->routeIs('subadmin.attendance*') ? 'active' : '' }}">
    <i class="bi bi-clipboard-check"></i>
    <span>Attendance Tracking</span>
</a>

<a href="{{ route('subadmin.sponsorships') }}" class="nav-item {{ request()->routeIs('subadmin.sponsorships*') ? 'active' : '' }}">
    <i class="bi bi-cash-coin"></i>
    <span>Sponsorships & Donations</span>
</a>

<a href="{{ route('subadmin.announcements') }}" class="nav-item {{ request()->routeIs('subadmin.announcements*') ? 'active' : '' }}">
    <i class="bi bi-megaphone"></i>
    <span>Announcements</span>
</a>

<a href="{{ route('subadmin.reports') }}" class="nav-item {{ request()->routeIs('subadmin.reports*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-bar-graph"></i>
    <span>Reports & Analytics</span>
</a>

<div class="sidebar-divider"></div>

<a href="#" class="nav-item" data-logout>
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>
