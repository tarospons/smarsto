@props(['menu'])

@php
    $isSoldOut = $menu->isSoldOut();
    $isLowStock = $menu->isLowStock();
    $stockUnit = str_contains(strtolower($menu->category?->name ?? ''), 'minuman') ? 'gelas' : 'porsi';
@endphp

<article
    @class(['menu-card', 'is-sold-out' => $isSoldOut])
    data-menu-card
    data-category-id="{{ $menu->category_id }}"
>
    <div class="menu-card-media">
        @if ($menu->image_source)
            <img src="{{ $menu->image_source }}" alt="{{ $menu->name }}" class="menu-card-image" loading="lazy">
        @else
            <div class="menu-card-placeholder" aria-hidden="true">
                <i class="bi bi-egg-fried"></i>
            </div>
        @endif

        @if ($isSoldOut)
            <span class="menu-card-overlay-label">Stok Habis</span>
        @elseif ($isLowStock)
            <span class="stock-badge stock-badge-limited">Porsi Terbatas</span>
        @else
            <span class="stock-badge stock-badge-available">Tersedia</span>
        @endif
    </div>

    <div class="menu-card-body">
        <h3 class="menu-card-title">{{ $menu->name }}</h3>
        <p class="menu-card-description">{{ $menu->description }}</p>

        @if ($isSoldOut)
            <p class="menu-card-stock text-sold-out">
                <i class="bi bi-x-circle"></i>
                Habis terjual untuk sesi ini
            </p>
        @else
            <p class="menu-card-stock">
                <i class="bi bi-archive"></i>
                Stok: <strong @class(['text-limited' => $isLowStock])>{{ $menu->current_stock }} {{ $stockUnit }}</strong> tersisa
            </p>
        @endif

        <div class="menu-card-footer">
            <div>
                <span class="menu-card-price-label">Harga Siswa</span>
                <span class="menu-card-price">{{ $menu->formatted_price }}</span>
            </div>

            @if ($isSoldOut)
                <button type="button" class="btn-add-cart" disabled>
                    <i class="bi bi-slash-circle"></i>
                    Habis
                </button>
            @else
                <button
                    type="button"
                    class="btn-add-cart"
                    data-add-to-cart
                    data-menu-id="{{ $menu->id }}"
                    data-menu-name="{{ $menu->name }}"
                    data-menu-price="{{ (int) $menu->price }}"
                    data-menu-stock="{{ $menu->current_stock }}"
                >
                    <i class="bi bi-cart-plus"></i>
                    Tambah
                </button>
            @endif
        </div>
    </div>
</article>
