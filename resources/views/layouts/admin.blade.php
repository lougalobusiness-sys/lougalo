<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - LougaLo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
            min-width: 320px;
        }

        html {
            overflow-x: hidden;
        }

        /* Global link styles - No underline unless specified */
        a {
            text-decoration: none;
        }

        /* Override for specific cases where underline is wanted */
        a.underline {
            text-decoration: underline;
        }

        /* Navbar */
        .navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Logo */
        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-img {
            width: 36px;
            height: 36px;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 700;
            white-space: nowrap;
        }

        .logo-text .louga {
            color: #2563EB;
        }

        .logo-text .lo {
            color: #F97316;
        }

        .admin-badge {
            background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Navigation */
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
            min-width: 0;
            flex-wrap: nowrap;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .navbar-nav::-webkit-scrollbar {
            display: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            color: #64748b;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: #2563EB;
        }

        .nav-link.active {
            background: #2563EB;
            color: #fff;
        }

        .nav-link i {
            font-size: 16px;
        }

        /* Icon-only links for better space */
        .nav-link.icon-only {
            padding: 8px 10px;
            position: relative;
        }

        .nav-link.icon-only span {
            display: none;
        }

        .nav-link.icon-only:hover::after {
            content: attr(title);
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 8px;
            padding: 6px 12px;
            background: #1e293b;
            color: #fff;
            font-size: 12px;
            border-radius: 6px;
            white-space: nowrap;
            z-index: 1000;
            pointer-events: none;
        }

        /* Right Menu */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
        }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: #1e293b;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 8px 10px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .logout-btn span {
            display: none;
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
            width: 100%;
            box-sizing: border-box;
            overflow-x: hidden;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Mobile Menu */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .mobile-menu.open {
            display: block;
        }

        .mobile-menu .nav-link {
            width: 100%;
            margin-bottom: 4px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .nav-link span {
                display: none;
            }
            
            .nav-link {
                padding: 8px 12px;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 12px;
                gap: 12px;
            }

            .navbar-nav {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            .main-content {
                padding: 12px;
            }

            .page-title {
                font-size: 22px;
            }

            .user-name {
                display: none;
            }

            .logout-btn span {
                display: none;
            }

            .admin-badge {
                display: none;
            }

            .logo-img {
                width: 32px;
                height: 32px;
            }

            .logo-text {
                font-size: 18px;
            }
        }

        /* Toast Notifications */
        .toast-notification {
            position: fixed;
            top: 80px;
            right: 24px;
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 320px;
            max-width: 450px;
            z-index: 9999;
            animation: slideInRight 0.3s ease-out;
            border-left: 4px solid;
        }

        .toast-notification.success {
            border-left-color: #10b981;
        }

        .toast-notification.error {
            border-left-color: #ef4444;
        }

        .toast-notification.warning {
            border-left-color: #f59e0b;
        }

        .toast-notification.info {
            border-left-color: #3b82f6;
        }

        .toast-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .toast-notification.success .toast-icon {
            background: #d1fae5;
            color: #10b981;
        }

        .toast-notification.error .toast-icon {
            background: #fee2e2;
            color: #ef4444;
        }

        .toast-notification.warning .toast-icon {
            background: #fef3c7;
            color: #f59e0b;
        }

        .toast-notification.info .toast-icon {
            background: #dbeafe;
            color: #3b82f6;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .toast-message {
            font-size: 13px;
            color: #64748b;
            line-height: 1.4;
        }

        .toast-close {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #f1f5f9;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 14px;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .toast-close:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .toast-notification.hiding {
            animation: slideOutRight 0.3s ease-in forwards;
        }

        @media (max-width: 768px) {
            .toast-notification {
                right: 16px;
                left: 16px;
                min-width: auto;
                max-width: none;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <a href="{{ route('admin.dashboard') }}" class="navbar-logo">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="logo-img">
                <span class="logo-text">
                    <span class="louga">Louga</span><span class="lo">Lo</span>
                </span>
                <span class="admin-badge">Admin</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="navbar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Dashboard</span>
                </a>
                
                {{-- Lien Utilisateurs : uniquement pour Admin --}}
                @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                @endif
                
                <a href="{{ route('admin.publications.index') }}" class="nav-link {{ request()->is('admin/publications*') ? 'active' : '' }}">
                    <i class="fa-solid fa-rectangle-ad"></i>
                    <span>Publications</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->is('admin/payments*') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Paiements</span>
                </a>
                <a href="{{ route('admin.advertisements.index') }}" class="nav-link {{ request()->is('admin/advertisements*') || request()->is('admin/advertisement-prices*') ? 'active' : '' }}">
                    <i class="fa-solid fa-megaphone"></i>
                    <span>Publicités</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->is('admin/categories*') || request()->is('admin/subcategories*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Catégories</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="nav-link icon-only {{ request()->is('profile*') ? 'active' : '' }}" title="Mon Profil">
                    <i class="fa-solid fa-user-circle"></i>
                    <span>Profil</span>
                </a>
                <a href="{{ route('accueil') }}" class="nav-link icon-only" target="_blank" title="Voir le site">
                    <i class="fa-solid fa-globe"></i>
                    <span>Site</span>
                </a>
            </div>

            <!-- Right Menu -->
            <div class="navbar-right">
                <div class="user-menu">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn" title="Déconnexion">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
                <button class="mobile-toggle" onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge"></i>
            <span>Dashboard</span>
        </a>
        @if(Auth::user()->isAdmin())
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            <span>Utilisateurs</span>
        </a>
        @endif
        <a href="{{ route('admin.publications.index') }}" class="nav-link {{ request()->is('admin/publications*') ? 'active' : '' }}">
            <i class="fa-solid fa-rectangle-ad"></i>
            <span>Publications</span>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->is('admin/payments*') ? 'active' : '' }}">
            <i class="fa-solid fa-credit-card"></i>
            <span>Paiements</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->is('admin/categories*') || request()->is('admin/subcategories*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i>
            <span>Catégories</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->is('profile*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-circle"></i>
            <span>Mon Profil</span>
        </a>
        <a href="{{ route('accueil') }}" class="nav-link" target="_blank">
            <i class="fa-solid fa-globe"></i>
            <span>Voir le site</span>
        </a>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Toast Notifications -->
    @if(session('success'))
    <div class="toast-notification success" id="toast">
        <div class="toast-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Succès</div>
            <div class="toast-message">{{ session('success') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="toast-notification error" id="toast">
        <div class="toast-icon">
            <i class="fa-solid fa-exclamation-circle"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Erreur</div>
            <div class="toast-message">{{ session('error') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('warning'))
    <div class="toast-notification warning" id="toast">
        <div class="toast-icon">
            <i class="fa-solid fa-exclamation-triangle"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Attention</div>
            <div class="toast-message">{{ session('warning') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('info'))
    <div class="toast-notification info" id="toast">
        <div class="toast-icon">
            <i class="fa-solid fa-info-circle"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Information</div>
            <div class="toast-message">{{ session('info') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    @endif

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('open');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const toggle = document.querySelector('.mobile-toggle');
            
            if (mobileMenu.classList.contains('open') && 
                !mobileMenu.contains(event.target) && 
                !toggle.contains(event.target)) {
                mobileMenu.classList.remove('open');
            }
        });

        // Toast notification auto-hide
        function closeToast() {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.add('hiding');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }

        // Auto-hide toast after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('toast');
            if (toast) {
                setTimeout(() => {
                    closeToast();
                }, 5000);
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
