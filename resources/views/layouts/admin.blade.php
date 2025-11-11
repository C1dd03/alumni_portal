<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') | Admin Panel</title>

  <!-- ✅ Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- ✅ Custom Admin Styles -->
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
  <div class="d-flex" id="wrapper">
    <!-- 🟩 Sidebar -->
    <div class="bg-dark text-light p-3" id="sidebar">
      <h4 class="text-center mb-4">🎓 Admin Panel</h4>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a href="{{ route('admin.dashboard') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.dashboard') ? 'active bg-success' : '' }}">
             <i class="bi bi-house"></i> Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.users.index') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.users*') ? 'active bg-success' : '' }}">
             <i class="bi bi-people"></i> Users
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.organizations.index') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.organizations*') ? 'active bg-success' : '' }}">
             <i class="bi bi-building"></i> Organizations
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.events.index') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.events*') ? 'active bg-success' : '' }}">
             <i class="bi bi-calendar-event"></i> Events
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.announcements.index') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.announcements*') ? 'active bg-success' : '' }}">
             <i class="bi bi-megaphone"></i> Announcements
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.reports.index') }}" 
             class="nav-link text-light {{ request()->routeIs('admin.reports*') ? 'active bg-success' : '' }}">
             <i class="bi bi-bar-chart"></i> Reports
          </a>
        </li>

        <li class="nav-item mt-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100">
              <i class="bi bi-box-arrow-right"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </div>

    <!-- 🟦 Page Content -->
    <div class="flex-grow-1 p-4 bg-light">
      <!-- Page Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>@yield('page-title')</h3>
        <span class="text-muted small">{{ now()->format('F d, Y') }}</span>
      </div>

      <!-- Flash Messages -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <!-- Main Content -->
      @yield('content')
    </div>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
