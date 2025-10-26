<!-- Navigation Header Unifiée -->
<header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-100">
    <nav class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20">
            <!-- Logo -->
            <a href="{{ route('accueil') }}" class="flex items-center space-x-2 sm:space-x-3 group cursor-pointer">
                <img src="{{ asset('logo.svg') }}" alt="LougaLo Logo" class="h-10 w-10 sm:h-12 sm:w-12 transition-transform group-hover:scale-110">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold">
                        <span class="text-primary">Louga</span><span class="text-accent">Lo</span>
                    </h1>
                    <p class="text-xs font-semibold text-gray-500 hidden sm:block">Marketplace Locale</p>
                </div>
            </a>
            
            <!-- Navigation Links - Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('accueil') }}" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1 {{ request()->routeIs('accueil') ? 'text-primary font-bold' : '' }}">
                    <i class="fas fa-home mr-2"></i>Accueil
                </a>
                <a href="{{ route('catalogue') }}" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1 {{ request()->routeIs('catalogue*') ? 'text-primary font-bold' : '' }}">
                    <i class="fas fa-th-large mr-2"></i>Catalogue
                </a>
                <a href="{{ route('accueil') }}#services" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                    <i class="fas fa-concierge-bell mr-2"></i>Services
                </a>
                <a href="{{ route('accueil') }}#apropos" class="nav-link text-gray-700 hover:text-primary font-medium transition-all duration-300 relative pb-1">
                    <i class="fas fa-info-circle mr-2"></i>À Propos
                </a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-gradient-to-r from-primary to-blue-600 hover:from-blue-600 hover:to-primary text-white px-3 py-2 sm:px-6 sm:py-2.5 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all text-sm sm:text-base">
                            <i class="fas fa-tachometer-alt mr-1 sm:mr-2"></i><span class="hidden sm:inline">Tableau de Bord</span><span class="sm:hidden">Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:inline-flex items-center bg-white text-primary hover:bg-primary hover:text-white border-2 border-primary px-4 py-2 rounded-full font-bold transition-all shadow-md hover:shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center bg-gradient-to-r from-accent to-orange-600 hover:from-orange-600 hover:to-accent text-white px-3 py-2 sm:px-6 sm:py-2.5 rounded-full font-bold shadow-lg hover:shadow-xl transition-all text-sm sm:text-base">
                                <i class="fas fa-user-plus mr-1 sm:mr-2"></i><span class="hidden sm:inline">S'inscrire</span><span class="sm:hidden">Inscription</span>
                            </a>
                        @endif
                    @endauth
                @endif
                
                <!-- Mobile Menu Button -->
                <button class="lg:hidden text-gray-700 hover:text-primary transition-colors p-2" id="mobile-menu-btn" aria-label="Toggle menu">
                    <i class="fas fa-bars text-xl sm:text-2xl" id="menu-icon"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden overflow-hidden transition-all duration-300 ease-in-out">
            <div class="flex flex-col space-y-1 py-4 border-t border-gray-200">
                <a href="{{ route('accueil') }}" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg {{ request()->routeIs('accueil') ? 'text-primary bg-blue-50 font-bold' : '' }}">
                    <i class="fas fa-home mr-3 text-primary"></i>Accueil
                </a>
                <a href="{{ route('catalogue') }}" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg {{ request()->routeIs('catalogue*') ? 'text-primary bg-blue-50 font-bold' : '' }}">
                    <i class="fas fa-th-large mr-3 text-primary"></i>Catalogue
                </a>
                <a href="{{ route('accueil') }}#services" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                    <i class="fas fa-concierge-bell mr-3 text-primary"></i>Services
                </a>
                <a href="{{ route('accueil') }}#apropos" class="mobile-nav-link text-gray-700 hover:text-primary hover:bg-blue-50 font-medium transition-all duration-200 px-4 py-3 rounded-lg">
                    <i class="fas fa-info-circle mr-3 text-primary"></i>À Propos
                </a>
                
                <!-- Mobile Auth Buttons -->
                <div class="pt-4 mt-2 border-t border-gray-200 space-y-2">
                    @guest
                        <a href="{{ route('login') }}" class="block text-center text-primary hover:text-primary-dark font-semibold transition-colors px-4 py-3 border-2 border-primary rounded-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                        </a>
                        <a href="{{ route('register') }}" class="block text-center bg-gradient-to-r from-accent to-orange-600 text-white font-semibold px-4 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Script pour le menu mobile -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        
        if (mobileMenuBtn && mobileMenu && menuIcon) {
            mobileMenuBtn.addEventListener('click', function() {
                const isHidden = mobileMenu.classList.contains('hidden');
                
                if (isHidden) {
                    mobileMenu.classList.remove('hidden');
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                    setTimeout(() => {
                        mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                    }, 10);
                } else {
                    mobileMenu.style.maxHeight = '0';
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                    }, 300);
                }
            });
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInside = mobileMenuBtn.contains(event.target) || mobileMenu.contains(event.target);
                
                if (!isClickInside && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.style.maxHeight = '0';
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                    }, 300);
                }
            });
        }
    });
</script>
