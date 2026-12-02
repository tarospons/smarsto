@extends('layouts.public')

@section('title', 'Beranda Menu')

@php
    /**
     * Pick a Bootstrap Icon that matches the category name.
     */
    $categoryIcon = function (string $categoryName): string {
        $name = strtolower($categoryName);

        return match (true) {
            str_contains($name, 'minuman') => 'bi-cup-straw',
            str_contains($name, 'camilan'), str_contains($name, 'snack') => 'bi-basket',
            str_contains($name, 'paket') => 'bi-tag',
            str_contains($name, 'makanan') => 'bi-egg-fried',
            default => 'bi-grid',
        };
    };
@endphp

@section('content')
    <div class="container-xxl">
        {{-- Info bar --}}
        <section class="info-bar" aria-label="Informasi operasional">
            <div class="info-bar-status">
                <span @class(['status-dot', 'is-closed' => ! $isRestoOpen])></span>
                <strong>
                    @if ($isRestoOpen)
                        Resto Buka
                        @if ($latestShiftEnd)
                            <span class="fw-normal text-muted">(s/d {{ $latestShiftEnd->format('H:i') }} WIB)</span>
                        @endif
                    @else
                        Resto Tutup
                    @endif
                </strong>
                <span class="info-bar-divider"></span>
                <i class="bi bi-clock"></i>
                <span>
                    Jam Operasional:
                    <strong>{{ $operationalHours['open'] }} – {{ $operationalHours['close'] }} WIB</strong>
                </span>
                <span class="info-bar-divider d-none d-md-inline"></span>
                <span class="info-bar-muted d-none d-md-inline">
                    {{ $isRestoOpen ? 'Layanan Ambil Sendiri (Self-Pickup)' : 'Menunggu Kasir Membuka Shift' }}
                </span>
            </div>

            <div
                class="break-countdown"
                data-break-countdown
                data-break-slots='@json(array_values($breakSlots))'
            >
                <i class="bi bi-alarm"></i>
                <span data-break-countdown-label>Menuju Istirahat</span>:
                <span class="break-countdown-timer" data-break-countdown-timer>--:--:--</span>
            </div>
        </section>

        {{-- Hero --}}
        <section class="hero">
            <div class="row align-items-center g-4">
                <div @class(['col-lg-7' => $featuredMenu, 'col-12' => ! $featuredMenu])>
                    <span class="hero-badge">
                        <i class="bi bi-shield-check"></i>
                        Resto Higienis &amp; Sehat
                    </span>

                    <h1 class="hero-title">Selamat Datang di <span class="text-brand">Smarsto!</span></h1>
                    <p class="hero-subtitle">
                        Pesan santapan lezat tanpa perlu antre saat jam istirahat. Klik, bayar, dan
                        ambil pesananmu dalam kondisi hangat dan segar.
                    </p>

                    <form action="{{ route('home') }}#katalog" method="GET" class="hero-search" role="search">
                        <i class="bi bi-search"></i>
                        <input
                            type="search"
                            name="search"
                            value="{{ $searchKeyword }}"
                            class="hero-search-input"
                            placeholder="Cari makanan lezat, jus segar, atau menu bento..."
                            aria-label="Cari menu"
                        >
                        <button type="submit" class="hero-search-button">Cari</button>
                    </form>

                    @if ($popularMenus->isNotEmpty())
                        <div class="popular-tags">
                            <span class="popular-tags-label">Populer:</span>
                            @foreach ($popularMenus as $popularMenu)
                                <a href="{{ route('home', ['search' => $popularMenu->name]) }}#katalog" class="popular-tag">
                                    {{ $popularMenu->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($featuredMenu)
                    <div class="col-lg-5">
                        <article class="featured-card">
                            <div class="featured-card-media">
                                @if ($featuredMenu->image_source)
                                    <img src="{{ $featuredMenu->image_source }}" alt="{{ $featuredMenu->name }}" class="featured-card-image">
                                @else
                                    <div class="menu-card-placeholder" aria-hidden="true">
                                        <i class="bi bi-egg-fried"></i>
                                    </div>
                                @endif
                                <span class="featured-badge">
                                    <i class="bi bi-star"></i>
                                    Menu Terfavorit
                                </span>
                            </div>
                            <div class="featured-card-body">
                                <div class="min-w-0">
                                    <h2 class="featured-card-title">{{ $featuredMenu->name }}</h2>
                                    <p class="featured-card-description">{{ $featuredMenu->description }}</p>
                                </div>
                                <span class="featured-card-price">{{ $featuredMenu->formatted_price }}</span>
                            </div>
                        </article>
                    </div>
                @endif
            </div>
        </section>

        {{-- Catalog --}}
        <section id="katalog" class="catalog" data-catalog>
            <div class="catalog-header">
                <h2 class="section-title">
                    <i class="bi bi-scissors"></i>
                    Katalog Pilihan
                </h2>
                <span class="catalog-count">
                    Menampilkan <span data-catalog-count>{{ $menus->count() }}</span> Menu
                </span>
            </div>

            @if ($searchKeyword !== '')
                <div class="search-result-info">
                    Hasil pencarian untuk <strong>"{{ $searchKeyword }}"</strong>
                    <a href="{{ route('home') }}#katalog" class="search-result-reset">
                        <i class="bi bi-x-lg"></i> Hapus pencarian
                    </a>
                </div>
            @endif

            <div class="category-filter" role="tablist" aria-label="Filter kategori">
                <button type="button" class="category-pill active" data-category-filter="all" role="tab" aria-selected="true">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    Semua Menu
                </button>
                @foreach ($categories as $category)
                    <button type="button" class="category-pill" data-category-filter="{{ $category->id }}" role="tab" aria-selected="false">
                        <i class="bi {{ $categoryIcon($category->name) }}"></i>
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">
                @foreach ($menus as $menu)
                    <div class="col" data-menu-column data-category-id="{{ $menu->category_id }}">
                        <x-cards.menu :menu="$menu" />
                    </div>
                @endforeach
            </div>

            <div @class(['catalog-empty', 'd-none' => $menus->isNotEmpty()]) data-catalog-empty>
                <i class="bi bi-inbox"></i>
                <p class="mb-0">Menu belum tersedia untuk pilihan ini.</p>
            </div>
        </section>

        {{-- Steps --}}
        <section class="steps">
            <div class="steps-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="steps-icon"><i class="bi bi-hand-index-thumb"></i></span>
                    <div>
                        <h2 class="steps-title">3 Langkah Mudah Ambil Makanan</h2>
                        <p class="steps-subtitle">Tanpa repot mengantre, waktu istirahat jadi lebih optimal</p>
                    </div>
                </div>
                <span class="steps-badge">
                    <i class="bi bi-patch-check"></i>
                    Pembayaran Digital Bebas Ribet
                </span>
            </div>

            <div class="row g-3">
                @foreach ([
                    ['title' => 'Pilih & Pesan', 'description' => 'Pilih menu favoritmu sebelum jam istirahat tiba dari smartphone atau tablet.'],
                    ['title' => 'Pantau Notifikasi', 'description' => 'Dapur kantin memproses dan mengemas makanan hangat untuk siap diambil.'],
                    ['title' => 'Ambil Cepat di Stan', 'description' => 'Tunjukkan nomor antrean digital di aplikasi saat pesananmu dipanggil di loket stan.'],
                ] as $step)
                    <div class="col-md-4">
                        <div class="step-card">
                            <span class="step-number">{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="step-title">{{ $step['title'] }}</h3>
                                <p class="step-description">{{ $step['description'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Cart toast --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast app-toast align-items-center border-0" role="status" aria-live="polite" aria-atomic="true" data-cart-toast>
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill"></i>
                    <span data-cart-toast-message>Menu ditambahkan ke keranjang.</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/member/catalog.js') }}"></script>
@endpush
