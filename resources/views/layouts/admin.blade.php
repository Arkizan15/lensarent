<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | LensaRent</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    @stack('styles')
</head>
<body class="bg-light">
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        <aside class="col-12 col-md-3 col-xl-2 bg-dark text-white d-flex flex-column p-3">
            <a class="navbar-brand fw-bold text-white text-decoration-none mb-1" href="{{ route('admin.dashboard') }}">LensaRent</a>
            <div class="small text-white-50 mb-4">Panel Administrator</div>

            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link link-light {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link link-light {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}">Kelola Barang</a>
                <a class="nav-link link-light {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">Semua Transaksi</a>
            </nav>

            <div class="mt-auto pt-4">
                <div class="text-white small mb-2">{{ auth()->user()->name }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm w-100" type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <div class="col-12 col-md-9 col-xl-10">
            <header class="bg-white border-bottom px-4 py-3">
                <span class="fw-semibold">@yield('title', 'Admin')</span>
            </header>

            @if (session('success') || session('error'))
                <div class="container-fluid pt-3">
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
        </div>
    </div>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
