<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Panel - {{ config('app.name', 'KOMDIGI Magang') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #006db0;
            --secondary-color: #edbb1a;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f8f9fa;
        }
        
        .navbar-brand {
            font-weight: 600;
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #005a94;
            border-color: #005a94;
        }
        
        .btn-secondary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: #000;
        }
        
        .btn-secondary:hover {
            background-color: #d4a617;
            border-color: #d4a617;
            color: #000;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
            z-index: 1000;
            height: 60px;
            padding: 0.5rem 0;
        }
        
        .navbar-brand {
            text-decoration: none;
            margin-right: 0;
            max-width: calc(100% - 200px);
        }
        
        .navbar-brand:hover {
            text-decoration: none;
        }
        
        .avatar img {
            object-fit: cover;
            border: 2px solid #e9ecef;
            transition: border-color 0.2s ease;
        }
        
        .avatar img:hover {
            border-color: var(--primary-color);
        }
        
        .dropdown-menu {
            border: none;
            border-radius: 8px;
            margin-top: 8px;
        }
        
        .dropdown-header {
            padding: 0.75rem 1rem;
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: background-color 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        
        .nav-link {
            padding: 0.5rem;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(0, 109, 176, 0.1);
        }
        
        .notification-badge {
            font-size: 0.6em;
            min-width: 18px;
            height: 18px;
            line-height: 18px;
            text-align: center;
        }
        
        .text-truncate-responsive {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .sidebar {
            background-color: #2c3e50;
            min-height: calc(100vh - 60px);
            width: var(--sidebar-width);
            position: fixed;
            top: 60px;
            left: 0;
            z-index: 999;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 60px;
            left: 0;
            width: 100%;
            height: calc(100vh - 60px);
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.8rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background-color: var(--primary-color);
        }
        
        .main-content {
            margin-left: 0;
            padding: 2rem;
            min-height: calc(100vh - 60px);
            transition: margin-left 0.3s ease;
        }
        
        .main-content.with-sidebar {
            margin-left: var(--sidebar-width);
        }
        
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.75rem;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 0.75rem 0.75rem 0 0 !important;
            font-weight: 500;
        }
        
        .alert {
            border-radius: 0.75rem;
        }
        
        .stats-card {
            transition: transform 0.2s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        @media (min-width: 992px) {
            .sidebar {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: var(--sidebar-width);
            }
            
            .navbar-brand {
                max-width: calc(100% - 250px);
            }
            
            .sidebar-overlay {
                display: none;
            }
        }
        
        @media (max-width: 991px) {
            .main-content {
                padding: 1rem;
                margin-left: 0;
            }
            
            .sidebar {
                box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            }
            
            .navbar-brand {
                max-width: calc(100% - 120px);
            }
            
            body.sidebar-open {
                overflow: hidden;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                max-width: calc(100% - 80px);
            }
            
            .main-content {
                padding: 0.5rem;
            }
            
            .dropdown-menu {
                width: 250px;
                right: 0;
                left: auto;
            }
        }
        
        @media (max-width: 420px) {
            .avatar img {
                width: 32px;
                height: 32px;
            }
            
            .navbar-brand img {
                height: 35px;
            }
            
            .navbar-brand {
                max-width: calc(100% - 70px);
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container-fluid px-3">
            <!-- Sidebar Toggle Button -->
            <button class="btn btn-outline-secondary me-3 d-lg-none" type="button" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center flex-grow-1" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('image/logo.png') }}" alt="KOMDIGI Logo" height="40" class="me-2">
                <div class="d-none d-sm-block">
                    <div class="fw-bold text-primary">KOMDIGI Admin</div>
                    <small class="text-muted">Panel Administrator</small>
                </div>
                <div class="d-block d-sm-none">
                    <div class="fw-bold text-primary">Admin</div>
                </div>
            </a>
            
            <!-- Right Side Navigation -->
            <div class="navbar-nav ms-auto">
                <!-- Notifications (Optional) -->
                {{-- <div class="nav-item dropdown me-2 d-none d-md-block">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                            3
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">Notifikasi Terbaru</li>
                        <li><a class="dropdown-item" href="#">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <small>Pengajuan baru dari John Doe</small>
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="bi bi-clock me-2"></i>
                            <small>5 pengajuan menunggu review</small>
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="#">Lihat Semua</a></li>
                    </ul>
                </div> --}}

                <!-- User Profile Dropdown -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center pe-0" href="#" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar me-2">
                            <img src="{{ Auth::user()->profile_photo_url }}" alt="Avatar" 
                                 class="rounded-circle" width="36" height="36">
                        </div>
                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold">{{ Str::limit(Auth::user()->name, 15) }}</div>
                            <small class="text-muted">Administrator</small>
                        </div>
                        <i class="bi bi-chevron-down ms-1 d-none d-sm-inline"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="dropdown-header">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i>Pengaturan
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="py-3">
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}" 
                       href="{{ route('admin.pengajuan.index') }}">
                        <i class="bi bi-file-earmark-text me-2"></i>Kelola Pengajuan
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-people me-2"></i>Data Pelamar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-graph-up me-2"></i>Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-gear me-2"></i>Pengaturan
                    </a>
                </li> --}}
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content" id="mainContent" style="margin-top: 60px;">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Sidebar toggle and responsive handling
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            
            // Toggle sidebar and overlay
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                if (window.innerWidth < 992) {
                    sidebarOverlay.classList.toggle('show');
                    document.body.classList.toggle('sidebar-open');
                }
            }
            
            // Close sidebar and overlay
            function closeSidebar() {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }
            
            // Sidebar toggle
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(event) {
                    event.stopPropagation();
                    toggleSidebar();
                });
            }
            
            // Close sidebar when clicking overlay
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    closeSidebar();
                });
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 992) {
                    const isClickInsideSidebar = sidebar.contains(event.target);
                    const isClickOnToggle = sidebarToggle && sidebarToggle.contains(event.target);
                    
                    if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('show')) {
                        closeSidebar();
                    }
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    closeSidebar();
                }
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert && alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
            
            // Initialize tooltips (if needed)
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Set CSRF token for all AJAX requests
        window.axios = window.axios || {};
        if (window.axios.defaults) {
            window.axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        }
    </script>

    @stack('scripts')
</body>
</html> 