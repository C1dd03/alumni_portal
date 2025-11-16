<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Alumni Portal</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

    <!-- Optional: Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-light fade-page">

    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm p-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/portalLogo.png') }}" alt="Portal Logo" 
                     style="height: 40px; width: auto; margin-right: 10px;">
                Alumni Portal
            </a>
            <div>
                <a href="{{ route('alumni.login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ route('alumni.register') }}" class="btn btn-primary">Register</a>

            </div>
        </div>
    </nav>

    <!-- ✅ Main Content -->
    <main class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <!-- 🖼️ Left Image Section -->
                <div class="col-md-6 text-center mb-4 mb-md-0">
                    <img src="{{ asset('images/csuccLogo.png') }}" 
                         alt="Alumni Image" 
                         class="img-fluid" 
                         style="max-width: 80%;">
                    <h3 class="mt-3 fw-bold text-success">Welcome to CSU Cabadbaran Alumni Portal</h3>
                    <p class="text-muted">Connecting graduates, fostering opportunities, and celebrating success together.</p>
                </div>

                <!-- 🧾 Right Content (Forms/Pages) -->
                <div class="col-md-6">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <!-- ✅ Footer -->
    <footer class="bg-black text-light pt-4 pb-3 border-top border-secondary">
        <div class="container text-center">
            &copy; 2025 Caraga State University – Cabadbaran Campus<br>
            T. Curato Street, Cabadbaran City, Agusan del Norte, Philippines 8605
        </div>
    </footer>

    <!-- ✅ Fade-in/out effect for page transitions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const body = document.querySelector('body');
            body.classList.add('show'); // fade in immediately

            document.querySelectorAll('a').forEach(link => {
                if(link.target !== '_blank' && !link.href.includes('#')) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const href = this.href;
                        body.classList.remove('show'); // fade out
                        setTimeout(() => {
                            window.location.href = href;
                        }, 10); // almost zero delay
                    });
                }
            });
        });
    </script>

    <!-- ✅ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Page-specific scripts -->
    @yield('scripts')
</body>
</html>
