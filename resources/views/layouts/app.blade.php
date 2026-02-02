<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS Aurora - Sistem Kasir Modern')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Aurora Theme CSS -->
    <style>
        :root {
            --aurora-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --aurora-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --aurora-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --aurora-success: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --aurora-warning: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --aurora-dark: #0f0f23;
            --aurora-light: #f8f9ff;
            --sidebar-width: 280px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #16213e 100%);
            color: var(--aurora-light);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Aurora Background Animation */
        .aurora-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #16213e 100%);
            z-index: -2;
        }
        
        .aurora-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float-particle 20s infinite linear;
        }
        
        @keyframes float-particle {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: rgba(15, 15, 35, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: var(--aurora-primary);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: aurora-shine 3s infinite;
        }
        
        @keyframes aurora-shine {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .sidebar-menu {
            padding: 1.5rem 0;
        }
        
        .sidebar-menu .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            margin: 0.25rem 0.75rem;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-menu .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--aurora-primary);
            transition: left 0.3s ease;
            z-index: -1;
        }
        
        .sidebar-menu .nav-link:hover::before,
        .sidebar-menu .nav-link.active::before {
            left: 0;
        }
        
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            position: relative;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: rgba(15, 15, 35, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        /* Cards */
        .aurora-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .aurora-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--aurora-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .aurora-card:hover::before {
            transform: scaleX(1);
        }
        
        .aurora-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        /* Stats Cards */
        .stats-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            animation: aurora-rotate 4s linear infinite;
        }
        
        @keyframes aurora-rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .stats-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
            position: relative;
            z-index: 1;
        }
        
        .stats-icon.primary { background: var(--aurora-primary); }
        .stats-icon.success { background: var(--aurora-success); }
        .stats-icon.warning { background: var(--aurora-warning); }
        .stats-icon.accent { background: var(--aurora-accent); }
        
        /* Buttons */
        .btn-aurora {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            color: white;
        }
        
        .btn-aurora::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.3s ease;
            z-index: -1;
        }
        
        .btn-aurora:hover::before {
            left: 0;
        }
        
        .btn-aurora:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .btn-aurora.primary { background: var(--aurora-primary); }
        .btn-aurora.success { background: var(--aurora-success); }
        .btn-aurora.warning { background: var(--aurora-warning); }
        .btn-aurora.accent { background: var(--aurora-accent); }
        
        /* Tables */
        .aurora-table {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .aurora-table thead {
            background: rgba(102, 126, 234, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .aurora-table th {
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .aurora-table td {
            color: rgba(255, 255, 255, 0.8);
            border: none;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .aurora-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        
        /* Forms */
        .aurora-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px 20px;
            color: white;
            transition: all 0.3s ease;
        }
        
        .aurora-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
            outline: none;
            color: white;
        }
        
        .aurora-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        /* Mobile Responsive */
        .mobile-toggle {
            display: none;
            background: var(--aurora-primary);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-toggle:hover {
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .top-navbar {
                padding: 1rem;
            }
        }
        
        /* Page Header */
        .page-header {
            background: var(--aurora-primary);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: aurora-pulse 4s ease-in-out infinite;
        }
        
        @keyframes aurora-pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .page-header h1 {
            position: relative;
            z-index: 1;
        }
        
        /* Badge Role */
        .badge-role {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }
        
        /* Alerts */
        .alert-aurora {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .alert-aurora.success {
            background: rgba(67, 233, 123, 0.1);
            color: #43e97b;
            border-color: rgba(67, 233, 123, 0.3);
        }
        
        .alert-aurora.danger {
            background: rgba(245, 87, 108, 0.1);
            color: #f5576c;
            border-color: rgba(245, 87, 108, 0.3);
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Aurora Background -->
    <div class="aurora-bg"></div>
    <div class="aurora-particles" id="auroraParticles"></div>
    
    @auth
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <i class="bi bi-layers me-2"></i>
                POS Aurora
            </a>
        </div>
        <div class="sidebar-menu">
            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                @if(in_array(auth()->user()->role, ['leader_kasir', 'kasir']))
                <a href="{{ route('transaction.index') }}" class="nav-link {{ request()->routeIs('transaction.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    Kasir
                </a>
                @endif

                @if(auth()->user()->canAccess('view_reports') || auth()->user()->role === 'superadmin')
                <a href="{{ route('report.index') }}" class="nav-link {{ request()->routeIs('report.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    Laporan
                </a>
                @endif

                @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                <div class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-database-gear"></i>
                        Master Data
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('product.index') }}">
                            <i class="bi bi-box me-2"></i>Barang
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('category.index') }}">
                            <i class="bi bi-tags me-2"></i>Kategori
                        </a></li>
                    </ul>
                </div>
                @endif

                @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    User
                </a>
                @endif

                @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                <a href="{{ route('setting.index') }}" class="nav-link {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-wide-connected"></i>
                    Setting
                </a>
                @endif

                @if(auth()->user()->role === 'superadmin')
                <a href="{{ route('backup.index') }}" class="nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}">
                    <i class="bi bi-cloud-download"></i>
                    Backup
                </a>
                @endif

                @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                <a href="{{ route('permission.index') }}" class="nav-link {{ request()->routeIs('permission.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i>
                    Hak Akses
                </a>
                @endif

                <hr class="border-white border-opacity-25 my-3 mx-3">

                <div class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                        <span class="badge-role ms-2">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('profile.pin.edit') }}" class="dropdown-item">
                                <i class="bi bi-key me-2"></i>Ubah PIN
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <button class="mobile-toggle" id="mobileToggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="d-flex align-items-center">
                <span class="text-white-50 me-3">
                    <i class="bi bi-clock me-1"></i>
                    {{ now()->format('d M Y H:i') }}
                </span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Notifikasi</h6></li>
                        <li><a class="dropdown-item" href="#">Tidak ada notifikasi baru</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        @if(session('success'))
        <div class="alert alert-aurora success alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-aurora danger alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
    @else
    <!-- Guest Content (Login/Register) -->
    @yield('content')
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Generate Aurora Particles
        function generateParticles() {
            const container = document.getElementById('auroraParticles');
            if (!container) return;
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 20 + 's';
                particle.style.animationDuration = (15 + Math.random() * 10) + 's';
                container.appendChild(particle);
            }
        }

        // Mobile sidebar toggle
        document.getElementById('mobileToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('mobileToggle');
            
            if (window.innerWidth <= 768 && 
                sidebar && toggle &&
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', generateParticles);
    </script>

    @stack('scripts')
</body>
</html>