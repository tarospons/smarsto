@php
    $user = auth()->user()?->loadMissing('member');
    $ordersActiveUrl = Route::has('orders.active') ? route('orders.active') : '#';
    $ordersHistoryUrl = Route::has('orders.history') ? route('orders.history') : '#';
    $cartUrl = Route::has('cart.index') ? route('cart.index') : '#';
    $loginUrl = Route::has('login') ? route('login') : '#';
@endphp

<header class="app-navbar">
    <nav class="container-xxl d-flex align-items-center gap-3">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" class="brand-logo" width="40" height="40">
            <span class="brand-text">
                <span class="brand-name">Smarsto</span>
                <span class="brand-tagline">Resto Pintar Sekolah</span>
            </span>
        </a>

        <ul class="nav-menu d-none d-lg-flex">
            <li>
                <a href="{{ route('home') }}" @class(['nav-menu-link', 'active' => request()->routeIs('home')])>Beranda Menu</a>
            </li>
            @if ($user?->isCashier())
                <li>
                    <a href="{{ route('cashier.dashboard') }}" class="nav-menu-link">Panel Kasir</a>
                </li>
                <li>
                    <a href="{{ route('pos.index') }}" class="nav-menu-link">Terminal POS</a>
                </li>
            @else
                <li>
                    <a href="{{ $ordersActiveUrl }}" @class(['nav-menu-link', 'active' => request()->routeIs('orders.active')])>Pesanan Saya</a>
                </li>
                <li>
                    <a href="{{ $ordersHistoryUrl }}" @class(['nav-menu-link', 'active' => request()->routeIs('orders.history', 'orders.show')])>Riwayat Pesanan</a>
                </li>
            @endif
        </ul>

        <div class="nav-actions ms-auto">
            @unless ($user?->isCashier())
                <a href="{{ $cartUrl }}" class="btn-cart" aria-label="Keranjang">
                    <i class="bi bi-basket2"></i>
                    <span class="d-none d-sm-inline">Keranjang</span>
                    <span class="cart-count" data-cart-count>0</span>
                </a>
            @endunless

            @auth
                <div class="dropdown">
                    <button
                        type="button"
                        class="user-chip dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <span class="user-avatar"><i class="bi bi-person-fill"></i></span>
                        <span class="user-info d-none d-md-flex text-start">
                            <span class="user-name">{{ $user->displayName() }}</span>
                            <span class="user-meta">
                                @if ($user->isCashier())
                                    Kasir Kantin
                                @else
                                    {{ $user->member?->department_or_class ?? 'Member Aktif' }}
                                @endif
                            </span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                        @if ($user->isCashier())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('cashier.dashboard') }}">
                                    <i class="bi bi-speedometer2 text-success"></i> Dashboard Kasir
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('pos.index') }}">
                                    <i class="bi bi-calculator text-success"></i> Terminal POS
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @else
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $ordersActiveUrl }}">
                                    <i class="bi bi-receipt text-success"></i> Pesanan Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $ordersHistoryUrl }}">
                                    <i class="bi bi-clock-history text-success"></i> Riwayat Pesanan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ $loginUrl }}" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </nav>

    <ul class="nav-menu nav-menu-mobile d-flex d-lg-none container-xxl">
        <li><a href="{{ route('home') }}" @class(['nav-menu-link', 'active' => request()->routeIs('home')])>Beranda</a></li>
        @if ($user?->isCashier())
            <li><a href="{{ route('cashier.dashboard') }}" class="nav-menu-link">Dashboard Kasir</a></li>
            <li><a href="{{ route('pos.index') }}" class="nav-menu-link">POS</a></li>
        @else
            <li><a href="{{ $ordersActiveUrl }}" @class(['nav-menu-link', 'active' => request()->routeIs('orders.active')])>Pesanan Saya</a></li>
            <li><a href="{{ $ordersHistoryUrl }}" @class(['nav-menu-link', 'active' => request()->routeIs('orders.history')])>Riwayat</a></li>
        @endif
    </ul>
</header>
