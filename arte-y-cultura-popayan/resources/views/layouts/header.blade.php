<header class="header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="welcome-text">
                🏛️ Bienvenidos a la ciudad blanca de Colombia - Popayán
            </div>
            <div class="header-actions">
                @auth
                    <a href="{{ route('profile') }}" class="auth-link">Mi Perfil</a>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="auth-link">Cerrar Sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="auth-link">Ingresar</a>
                    <a href="{{ route('register') }}" class="auth-link">Registrarse</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
           
            <!-- Logo CORREGIDO - Solo una vez -->
            <div class="logo">
                <a href="{{ route('home') }}" class="logo-link">
                    <!-- Tu logo personalizado -->
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo - Arte y Cultura Popayán" class="logo-image">
                    <span class="logo-text">
                        
                    </span>
                </a>
            </div>

            <!-- Menu Principal -->
            <ul class="nav-menu">
                <li><a href="{{ route('home') }}" class="nav-link active">Inicio</a></li>
                <li class="nav-dropdown">
                    <a href="{{ route('events.index') }}" class="nav-link">
                        Eventos 🎭
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('events.index') }}?type=presencial">Presenciales</a>
                        <a href="{{ route('events.index') }}?type=online">En Línea</a>
                        <a href="{{ route('events.index') }}?category=musica">Música</a>
                        <a href="{{ route('events.index') }}?category=teatro">Teatro</a>
                    </div>
                </li>
                <li class="nav-dropdown">
                    <a href="{{ route('products.index') }}" class="nav-link">
                        Artesanías 🛍️
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('products.index') }}?category=textiles">Textiles</a>
                        <a href="{{ route('products.index') }}?category=ceramica">Cerámica</a>
                        <a href="{{ route('products.index') }}?category=joyeria">Joyería</a>
                        <a href="{{ route('products.index') }}?category=madera">Madera</a>
                    </div>
                </li>
                <li><a href="{{ route('posts.index') }}" class="nav-link">Blog ✍️</a></li>
                <li><a href="{{ route('about') }}" class="nav-link">Nosotros</a></li>
                <li><a href="{{ route('contact') }}" class="nav-link">Contacto</a></li>
            </ul>

            <!-- Actions -->
            <div class="nav-actions">
                <button class="search-btn" aria-label="Buscar" id="searchToggle">
                    <span class="search-icon">🔍</span>
                </button>
                
                @auth
                    <div class="user-menu">
                        <button class="user-btn" aria-label="Mi cuenta">
                            <span class="user-avatar">
                                @if(auth()->check() && auth()->user()->profile_image)
                                    <img src="{{ auth()->user()->profile_image }}" alt="Avatar">
                                @else
                                    👤
                                @endif
                            </span>
                        </button>
                        <div class="user-dropdown">
                            <a href="{{ route('profile') }}">Mi Perfil</a>
                            <a href="{{ route('orders.index') }}">Mis Pedidos</a>
                            <a href="{{ route('saved.items') }}">Guardados</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('cart') }}" class="cart-btn" aria-label="Carrito">
                        <span class="cart-icon">🛒</span>
                        <span class="cart-count">0</span>
                    </a>
                @endauth

                <button class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Search Bar -->
    <div class="search-bar" id="searchBar">
        <div class="container">
            <form action="{{ route('search') }}" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Buscar eventos, productos, artículos..." required>
                <button type="submit">🔍</button>
                <button type="button" class="close-search" id="closeSearch">✕</button>
            </form>
        </div>
    </div>
</header>