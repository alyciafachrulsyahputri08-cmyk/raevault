<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - RAEVAULT')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #0f172a;
            --primary-dark: #1e293b;
            --secondary: #475569;
            --success: #059669;
            --danger: #dc2626;
            --warning: #d97706;
            --background: #f8fafc;
        }
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: var(--background);
        }
        .navbar-admin {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
        }
        .sidebar {
            min-height: calc(100vh - 72px);
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 1.5rem;
        }
        .nav-link {
            color: var(--secondary);
            font-weight: 500;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary);
            background: rgba(15, 23, 42, 0.05);
        }
        .nav-link.active {
            font-weight: 700;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        }
    </style>
    @yield('styles')
</head>
<body>

    <nav class="navbar-admin sticky-top">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <!-- Burger Icon for Mobile Admin -->
                <button class="btn border-0 p-1 d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminMenu" aria-controls="mobileAdminMenu">
                    <i class="bi bi-list fs-2" style="color: var(--primary);"></i>
                </button>
                <a class="navbar-brand fw-bold text-primary fs-4 m-0" href="{{ route('admin.dashboard') }}">
                    RAEVAULT <span class="badge bg-primary bg-opacity-10 text-primary fs-6 ms-1">Admin</span>
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="/" class="btn btn-outline-secondary btn-sm rounded-pill px-3 d-none d-md-inline-block"><i class="bi bi-shop me-1"></i> Ke Toko</a>
                <div class="dropdown d-none d-md-block">
                    <a href="#" class="text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" class="rounded-circle" style="width: 32px; height: 32px;">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3">
                        <li><form action="{{ route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger">Keluar</button></form></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 d-none d-md-block sidebar">
                <div class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-box-seam me-2"></i> Produk
                    </a>
                    <a class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        <i class="bi bi-tags me-2"></i> Kategori
                    </a>
                    <a class="nav-link {{ request()->is('admin/transactions*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                        <i class="bi bi-receipt me-2"></i> Transaksi
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-10 py-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Mobile Admin Offcanvas Menu -->
    <div class="offcanvas offcanvas-start border-0 shadow-lg" tabindex="-1" id="mobileAdminMenu" aria-labelledby="mobileAdminMenuLabel" style="width: 280px;">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="mobileAdminMenuLabel">RAEVAULT Admin</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
            <div>
                <!-- User Profile info on mobile drawer -->
                <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-4 bg-light">
                    <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" alt="Avatar" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name }}</div>
                        <span class="badge bg-primary bg-opacity-10 text-primary small">Administrator</span>
                    </div>
                </div>

                <!-- Admin Sidebar Navigation items inside drawer -->
                <div class="nav flex-column gap-2">
                    <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->routeIs('admin.dashboard') ? 'bg-light fw-bold text-primary' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 fs-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->is('admin/products*') ? 'bg-light fw-bold text-primary' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-box-seam fs-5"></i>
                        <span>Produk</span>
                    </a>
                    <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->is('admin/categories*') ? 'bg-light fw-bold text-primary' : '' }}" href="{{ route('categories.index') }}">
                        <i class="bi bi-tags fs-5"></i>
                        <span>Kategori</span>
                    </a>
                    <a class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 text-decoration-none text-dark hover-bg-light {{ request()->is('admin/transactions*') ? 'bg-light fw-bold text-primary' : '' }}" href="{{ route('transactions.index') }}">
                        <i class="bi bi-receipt fs-5"></i>
                        <span>Transaksi</span>
                    </a>
                </div>
            </div>

            <!-- Bottom Action Buttons inside Drawer -->
            <div class="pt-4 border-top mt-auto d-flex flex-column gap-2">
                <a href="/" class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-bold">
                    <i class="bi bi-shop me-2"></i> Ke Toko
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold text-white">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
