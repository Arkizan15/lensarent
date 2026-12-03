<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LensaRent') | LensaRent</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body { min-height: 100vh; background: #f5f7fb; }
        .navbar-brand { letter-spacing: .04em; }
        .product-photo { height: 210px; object-fit: cover; }
        .photo-placeholder { height: 210px; background: #e9ecef; color: #6c757d; }
        .table td, .table th { vertical-align: middle; }
        @media print {
            body { background: #fff; }
            .no-print, nav, .alert { display: none !important; }
            main.container { max-width: 100%; padding: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm no-print">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('katalog') }}">LensaRent</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('katalog') }}">Katalog</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a class="nav-link" href="{{ route('admin.barang.index') }}">Barang</a>
                    @else
                        <a class="nav-link" href="{{ route('petugas.transaksi.index') }}">Pengembalian</a>
                    @endif
                    <a class="nav-link" href="{{ route('transaksi.create') }}">Sewa Baru</a>
                    @if (auth()->user()->role === 'admin')
                        <a class="nav-link" href="{{ route('admin.transaksi.index') }}">Riwayat Transaksi</a>
                    @endif
                @endauth
            </div>
            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="navbar-text text-white">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                    </form>
                @else
                    <a class="btn btn-light btn-sm" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@if (session('success') || session('error'))
    <div class="container pt-3 no-print">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    </div>
@endif

<main>
    @yield('content')
</main>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
