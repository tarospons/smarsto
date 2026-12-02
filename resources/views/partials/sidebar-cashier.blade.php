@php
    $navItems = [
        ['route' => 'cashier.dashboard', 'pattern' => 'cashier.dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
        ['route' => 'pos.index', 'pattern' => 'pos.index', 'icon' => 'bi-calculator', 'label' => 'Terminal POS'],
        ['route' => 'kitchen.index', 'pattern' => 'kitchen.*', 'icon' => 'bi-fire', 'label' => 'Antrean Dapur (KDS)'],
        ['route' => 'manage.menu.index', 'pattern' => 'manage.menu.*', 'icon' => 'bi-journal-richtext', 'label' => 'Kelola Menu'],
        ['route' => 'manage.stock.index', 'pattern' => 'manage.stock.*', 'icon' => 'bi-box-seam', 'label' => 'Kelola Stok'],
        ['route' => 'pos.shifts.index', 'pattern' => 'pos.shifts.*', 'icon' => 'bi-clock-history', 'label' => 'Shift Kasir'],
        ['route' => 'sales.index', 'pattern' => 'sales.*', 'icon' => 'bi-receipt-cutoff', 'label' => 'Riwayat Penjualan'],
        ['route' => 'reports.sales', 'pattern' => 'reports.*', 'icon' => 'bi-bar-chart-line', 'label' => 'Laporan Penjualan'],
    ];
@endphp

<aside class="cashier-sidebar d-none d-lg-flex flex-column d-print-none">
    <a href="{{ route('cashier.dashboard') }}" class="brand px-3 py-3 border-bottom">
        <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" class="brand-logo" width="38" height="38">
        <span class="brand-text">
            <span class="brand-name">Smarsto POS</span>
            <span class="brand-tagline">Operasional Kantin</span>
        </span>
    </a>

    <nav class="cashier-nav flex-grow-1 p-2">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @class(['cashier-nav-link', 'active' => request()->routeIs($item['pattern'])])
            >
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-3 border-top d-flex flex-column gap-2">
        <a href="{{ route('home') }}" class="cashier-nav-link">
            <i class="bi bi-globe"></i>
            <span>Lihat Beranda Publik</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="cashier-nav-link text-danger w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- Mobile Offcanvas Sidebar --}}
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="cashierSidebarOffcanvas">
    <div class="offcanvas-header border-bottom">
        <a href="{{ route('cashier.dashboard') }}" class="brand">
            <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" class="brand-logo" width="36" height="36">
            <span class="brand-text">
                <span class="brand-name">Smarsto POS</span>
                <span class="brand-tagline">Operasional Kantin</span>
            </span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-2">
        <nav class="cashier-nav flex-grow-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class(['cashier-nav-link', 'active' => request()->routeIs($item['pattern'])])
                >
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
        <div class="pt-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="cashier-nav-link text-danger w-100 border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>
