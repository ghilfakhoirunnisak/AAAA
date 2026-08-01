<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page_title', 'E-OSCE UNUJA')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets3/images/unuja.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('assets3/icons/fontawesome/css/all.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --bs-body-font-family: 'Plus Jakarta Sans', sans-serif;
            --primary-color: #0d6efd;
            --primary-soft: #eef5ff;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: #f8f9fa;
            color: #334155;
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .navbar-brand-text {
            font-size: 1.15rem;
            letter-spacing: -0.3px;
        }

        .nav-link-custom {
            color: #64748b !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link-custom:hover {
            color: var(--primary-color) !important;
            background-color: var(--primary-soft);
        }

        .nav-link-custom.active {
            color: var(--primary-color) !important;
            background-color: var(--primary-soft);
            font-weight: 600;
        }

        /* Avatar Icon */
        .avatar-circle {
            width: 35px;
            height: 35px;
            background-color: var(--primary-soft);
            color: var(--primary-color);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Dropdown Styling */
        .dropdown-menu {
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
            border-radius: 12px;
            padding: 0.5rem;
        }

        .dropdown-item {
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-item:hover {
            background-color: #f1f5f9;
        }

        /* Footer */
        footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
        }
    </style>
    @yield('styles')
    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top navbar-custom shadow-sm">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center text-dark fw-bold gap-2" href="{{ url('eksternal') }}">
                <img src="{{ asset('assets3/images/unuja.png') }}" alt="UNUJA Logo" height="36"
                    class="d-inline-block align-text-top">
                <span class="navbar-brand-text">E-OSCE <span class="text-primary">UNUJA</span></span>
            </a>

            <!-- Toggler Mobile -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Nav -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto my-2 my-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->is('eksternal') ? 'active' : '' }}"
                            href="{{ url('eksternal') }}">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->is('eksternal/jadwal*') ? 'active' : '' }}"
                            href="{{ url('eksternal/jadwal') }}">
                            <i class="bi bi-calendar2-week-fill"></i>
                            <span>Jadwal</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->is('eksternal/penilaian*') ? 'active' : '' }}"
                            href="{{ url('eksternal/penilaian') }}">
                            <i class="bi bi-clipboard2-check-fill"></i>
                            <span>Penilaian</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->is('eksternal/profil*') ? 'active' : '' }}"
                            href="{{ url('eksternal/profil') }}">
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                </ul>

                <!-- User Dropdown -->
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-dark font-medium"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar-circle">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <span
                                class="fw-semibold">{{ Auth::guard('eksternal')->user()->nama_penguji_eksternal ?? 'Penguji Eksternal' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li>
                                <a class="dropdown-item" href="{{ url('eksternal/profil') }}">
                                    <i class="bi bi-person text-secondary"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </a>
                                <form id="logout-form" action="{{ route('eksternal.logout') }}" method="POST"
                                    class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="py-4 flex-grow-1">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-3 mt-auto">
        <div class="container text-center text-muted small">
            <p>Copyright © Designed &amp; Developed by <a href="https://fkes.unuja.ac.id/" target="_blank">FKes
                    UNUJA</a>
                <span class="current-year">2026</span>
            </p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>

</html>
