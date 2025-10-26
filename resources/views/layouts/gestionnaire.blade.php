<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestionnaire') - LougaLo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @yield('styles')
    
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

        /* Global link styles */
        a {
            text-decoration: none;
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

        .gestionnaire-badge {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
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
            color: #6366F1;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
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
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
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
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        /* Toast Notifications */
        .toast {
            position: fixed;
            top: 80px;
            right: 20px;
            background: white;
            padding: 16px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            max-width: 500px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .toast.success {
            border-left: 4px solid #10B981;
        }

        .toast.error {
            border-left: 4px solid #EF4444;
        }

        .toast.warning {
            border-left: 4px solid #F59E0B;
        }

        .toast.info {
            border-left: 4px solid #3B82F6;
        }

        .toast-icon {
            font-size: 20px;
        }

        .toast.success .toast-icon {
            color: #10B981;
        }

        .toast.error .toast-icon {
            color: #EF4444;
        }

        .toast.warning .toast-icon {
            color: #F59E0B;
        }

        .toast.info .toast-icon {
            color: #3B82F6;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .toast-message {
            font-size: 14px;
            color: #64748b;
        }

        .toast-close {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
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

            .gestionnaire-badge {
                display: none;
            }

            .logo-img {
                width: 32px;
                height: 32px;
            }

            .logo-text {
                font-size: 18px;
            }

            .toast {
                top: 70px;
                right: 10px;
                left: 10px;
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <a href="{{ route('gestionnaire.dashboard') }}" class="navbar-logo">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo" class="logo-img">
                <span class="logo-text">
                    <span class="louga">Louga</span><span class="lo">Lo</span>
                </span>
                <span class="gestionnaire-badge">Gestionnaire</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="navbar-nav">
                <a href="{{ route('gestionnaire.dashboard') }}" class="nav-link {{ request()->routeIs('gestionnaire.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('gestionnaire.publications.index') }}" class="nav-link {{ request()->routeIs('gestionnaire.publications.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-rectangle-ad"></i>
                    <span>Publications</span>
                </a>
                <a href="{{ route('gestionnaire.payments.index') }}" class="nav-link {{ request()->routeIs('gestionnaire.payments.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Paiements</span>
                </a>
                <a href="{{ route('gestionnaire.advertisements.index') }}" class="nav-link {{ request()->routeIs('gestionnaire.advertisements.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-megaphone"></i>
                    <span>Publicités</span>
                </a>
                @php
                    // Vérifier si le gestionnaire a des publications payantes en attente
                    $hasOwnPayments = \App\Models\Publication::where('user_id', auth()->id())
                        ->where('is_free', false)
                        ->whereHas('payments', function($q) {
                            $q->where('status', 'en_attente');
                        })
                        ->exists();
                @endphp
                @if($hasOwnPayments)
                    <a href="{{ route('vendeur.payments.index') }}" class="nav-link icon-only {{ request()->routeIs('vendeur.payments.*') ? 'active' : '' }}" title="Mes Paiements">
                        <i class="fa-solid fa-wallet"></i>
                        <span>Mes Paiements <span class="badge badge-warning">!</span></span>
                    </a>
                @endif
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
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn" title="Déconnexion">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>

            <!-- Mobile Toggle -->
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('gestionnaire.dashboard') }}" class="nav-link {{ request()->routeIs('gestionnaire.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('gestionnaire.publications.index') }}" class="nav-link {{ request()->routeIs('gestionnaire.publications.*') ? 'active' : '' }}">
            <i class="fa-solid fa-rectangle-ad"></i>
            <span>Publications</span>
        </a>
        <a href="{{ route('gestionnaire.payments.index') }}" class="nav-link {{ request()->routeIs('gestionnaire.payments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-credit-card"></i>
            <span>Paiements (Plateforme)</span>
        </a>
        @php
            // Vérifier si le gestionnaire a des publications payantes en attente
            $hasOwnPaymentsMobile = \App\Models\Publication::where('user_id', auth()->id())
                ->where('is_free', false)
                ->whereHas('payments', function($q) {
                    $q->where('status', 'en_attente');
                })
                ->exists();
        @endphp
        @if($hasOwnPaymentsMobile)
            <a href="{{ route('vendeur.payments.index') }}" class="nav-link {{ request()->routeIs('vendeur.payments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                <span>Mes Paiements <span class="badge badge-warning">!</span></span>
            </a>
        @endif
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
    <div class="toast success" id="toast">
        <i class="fa-solid fa-circle-check toast-icon"></i>
        <div class="toast-content">
            <div class="toast-title">Succès</div>
            <div class="toast-message">{{ session('success') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="toast error" id="toast">
        <i class="fa-solid fa-circle-xmark toast-icon"></i>
        <div class="toast-content">
            <div class="toast-title">Erreur</div>
            <div class="toast-message">{{ session('error') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    @if(session('warning'))
    <div class="toast warning" id="toast">
        <i class="fa-solid fa-triangle-exclamation toast-icon"></i>
        <div class="toast-content">
            <div class="toast-title">Attention</div>
            <div class="toast-message">{{ session('warning') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    @if(session('info'))
    <div class="toast info" id="toast">
        <i class="fa-solid fa-circle-info toast-icon"></i>
        <div class="toast-content">
            <div class="toast-title">Information</div>
            <div class="toast-message">{{ session('info') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileToggle) {
            mobileToggle.addEventListener('click', function() {
                mobileMenu.classList.toggle('open');
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            });
        }

        // Auto-hide toast after 5 seconds
        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => {
                toast.style.animation = 'slideIn 0.3s ease reverse';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        }

        function closeToast() {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.style.animation = 'slideIn 0.3s ease reverse';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }
    </script>
    
    @yield('scripts')
</body>
</html>
