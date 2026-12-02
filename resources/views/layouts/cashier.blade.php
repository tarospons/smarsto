<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Kasir') — Smarsto POS</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/smarsto-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/cashier.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="cashier-body">
    <div class="cashier-shell">
        @include('partials.sidebar-cashier')

        <div class="cashier-main-wrap">
            <header class="cashier-topbar d-print-none">
                <div class="d-flex align-items-center gap-2">
                    <button
                        type="button"
                        class="btn btn-light btn-sm d-lg-none"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#cashierSidebarOffcanvas"
                        aria-label="Buka menu navigasi"
                    >
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h6 fw-bold mb-0">@yield('page_title', 'Operasional Kasir')</h1>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ now()->translatedFormat('l, d F Y') }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('pos.index') }}" class="btn btn-brand btn-sm rounded-pill px-3 d-none sm-inline-flex d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-calculator"></i> Buka POS
                    </a>
                    <div class="user-chip">
                        <span class="user-avatar"><i class="bi bi-person-badge-fill"></i></span>
                        <span class="user-info d-none d-sm-flex">
                            <span class="user-name">{{ auth()->user()->identifier }}</span>
                            <span class="user-meta">Petugas Kasir</span>
                        </span>
                    </div>
                </div>
            </header>

            <main class="cashier-content">
                @include('partials.flash-message')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
