<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "RAE'STORE – Premium Fashion")</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Premium CSS -->
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
    @yield('styles')
</head>
<body>

    <nav class="navbar">
        <div class="d-flex align-items-center gap-2">
            <!-- Burger Icon for Mobile -->
            <button class="btn border-0 p-1 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileShopMenu" aria-controls="mobileShopMenu" style="color: var(--primary);">
                <i class="bi bi-list fs-2"></i>
            </button>
            <a class="navbar-brand m-0" href="/">
                RAEVAULT
            </a>
        </div>

        <div class="search-bar d-none d-lg-block">
            <form action="{{ route('shop.search') }}" method="GET">
                <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                <input type="text" name="q" placeholder="Cari fashion impianmu..." value="{{ request('q') }}">
            </form>
        </div>

        <div class="nav-actions">
            @if(!Auth::check() || (!Auth::user()->isAdmin() && !Auth::user()->isCourier()))
                <a href="{{ route('shop.cart') }}" class="cart-icon me-2">
                    <i class="bi bi-bag-heart fs-4"></i>
                    @php
                        $cartCount = Auth::check() ? (Auth::user()->cart ? Auth::user()->cart->items->sum('qty') : 0) : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
            @endif

            @auth
                <div class="dropdown d-none d-lg-block">
                    <a class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" alt="Avatar" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                        <span class="d-none d-sm-inline fw-semibold">{{ explode(' ', Auth::user()->name)[0] }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3">
                        @if(Auth::user()->isAdmin())
                            <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @elseif(Auth::user()->isCourier())
                            <li><a class="dropdown-item py-2" href="{{ route('courier.dashboard') }}"><i class="bi bi-truck me-2"></i> Dashboard Kurir</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('orders.index') }}"><i class="bi bi-receipt me-2"></i> Riwayat Pesanan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-bold d-none d-lg-block">Login</a>
            @endauth
        </div>
    </nav>

    <div class="container py-4">
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="mt-5 py-5 border-t">
        <div class="container text-center">
            <h4 class="fw-bold text-primary mb-3">RAEVAULT</h4>
            <p class="text-muted">Premium Fashion for Modern Lifestyle.</p>
            <div class="d-flex justify-content-center gap-4 mt-4">
                <a href="#" class="text-muted fs-5"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-muted fs-5"><i class="bi bi-tiktok"></i></a>
                <a href="#" class="text-muted fs-5"><i class="bi bi-twitter-x"></i></a>
            </div>
            <p class="mt-4 text-muted small">&copy; {{ date('Y') }} RAE'STORE. All rights reserved.</p>
        </div>
    </footer>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-start border-0 shadow-lg" tabindex="-1" id="mobileShopMenu" aria-labelledby="mobileShopMenuLabel" style="width: 280px;">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="mobileShopMenuLabel">RAEVAULT</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
            <div>
                <!-- User Profile info on mobile drawer -->
                @auth
                    <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-4 bg-light">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" alt="Avatar" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name }}</div>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary small">
                                @if(Auth::user()->isAdmin()) Admin @elseif(Auth::user()->isCourier()) Kurir @else Pembeli @endif
                            </span>
                        </div>
                    </div>
                @endauth

                <!-- Mobile Search Bar -->
                <div class="mb-4 d-block d-lg-none">
                    <form action="{{ route('shop.search') }}" method="GET">
                        <div class="position-relative">
                            <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                            <input type="text" name="q" class="form-control rounded-pill ps-5 py-2 border-1" placeholder="Cari fashion impian..." value="{{ request('q') }}">
                        </div>
                    </form>
                </div>

                <!-- Drawer Links -->
                <div class="nav flex-column gap-2">
                    <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->is('/') ? 'bg-light fw-bold' : '' }}" href="/">
                        <i class="bi bi-house-door fs-5 text-secondary"></i>
                        <span>Beranda</span>
                    </a>
                    
                    @if(!Auth::check() || (!Auth::user()->isAdmin() && !Auth::user()->isCourier()))
                        <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->routeIs('shop.cart') ? 'bg-light fw-bold' : '' }}" href="{{ route('shop.cart') }}">
                            <i class="bi bi-bag-heart fs-5 text-secondary"></i>
                            <span>Keranjang Belanja</span>
                        </a>
                    @endif

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 fs-5 text-secondary"></i>
                                <span>Dashboard Admin</span>
                            </a>
                        @elseif(Auth::user()->isCourier())
                            <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light" href="{{ route('courier.dashboard') }}">
                                <i class="bi bi-truck fs-5 text-secondary"></i>
                                <span>Dashboard Kurir</span>
                            </a>
                        @endif
                        
                        <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->routeIs('profile.edit') ? 'bg-light fw-bold' : '' }}" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person fs-5 text-secondary"></i>
                            <span>Profil Saya</span>
                        </a>
                        <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->routeIs('orders.index') ? 'bg-light fw-bold' : '' }}" href="{{ route('orders.index') }}">
                            <i class="bi bi-receipt fs-5 text-secondary"></i>
                            <span>Riwayat Pesanan</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Bottom Action Buttons inside Drawer -->
            <div class="pt-4 border-top mt-auto">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2 fw-bold">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </form>
                @else
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill py-2 fw-bold text-white">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-dark rounded-pill py-2 fw-bold">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
