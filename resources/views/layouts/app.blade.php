<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Models\Setting::get('app_name', config('app.name', 'SIM Keuangan')) }}</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts and Styles -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary-color: {{ \App\Models\Setting::get('app_primary_color', '#4e73df') }};
            --sidebar-bg: #1a1c23;
            --sidebar-width: 250px;
        }

        body {
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            background-color: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }

        .nav-link.active {
            color: #fff !important;
            background: var(--primary-color) !important;
            border-left-color: #fff;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1.5rem;
            background: rgba(0,0,0,0.2);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.1);
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            min-height: 100vh;
        }

        .navbar-custom {
            background: #fff;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15);
            padding: 0.75rem 1.5rem;
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            .sidebar {
                display: none; /* Hide permanent sidebar on mobile */
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    
    <!-- Mobile Sidebar (Offcanvas) -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: var(--sidebar-width);">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">SIM Keuangan</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            @include('layouts.navigation-items')
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <aside class="sidebar d-none d-md-flex">
        <div class="sidebar-header">
            <h4 class="mb-0 fw-bold"><i class="bi bi-wallet2 me-2"></i>{{ \App\Models\Setting::get('app_name', 'SIM Keuangan') }}</h4>
        </div>
        <div class="flex-grow-1 overflow-auto py-3">
            @include('layouts.navigation-items')
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4e73df&color=fff" class="user-avatar me-3" alt="User Avatar">
                <div class="overflow-hidden">
                    <h6 class="mb-0 text-white text-truncate">{{ Auth::user()->name }}</h6>
                    <span class="badge bg-primary text-uppercase" style="font-size: 0.65rem;">{{ Auth::user()->role }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand navbar-custom mb-4 sticky-top">
            <div class="container-fluid">
                <button class="btn btn-link d-md-none text-dark me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="fa fa-bars fa-lg"></i>
                </button>
                
                <h5 class="mb-0 fw-bold text-gray-800 d-none d-md-block">
                    @isset($header) {{ $header }} @endisset
                </h5>

                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown">
                        <button class="btn btn-link text-decoration-none dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid px-4">
            <!-- Mobile Header Title -->
            <div class="d-md-none mb-4">
                <h2 class="h3 mb-0 text-gray-800">@isset($header) {{ $header }} @endisset</h2>
            </div>

            <!-- Role Access Errors -->
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <!-- Page Success Messages -->
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            {{ $slot }}
        </div>
        
        <footer class="py-4 bg-white mt-5 border-top">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between small text-muted">
                    <div>Copyright &copy; SIM Keuangan {{ date('Y') }}</div>
                    <div>Built with Laravel & Bootstrap 5</div>
                </div>
            </div>
        </footer>
    </main>

    <!-- Global AJAX Setup -->
    <script>
        if (typeof jQuery !== 'undefined') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
</body>
</html>
