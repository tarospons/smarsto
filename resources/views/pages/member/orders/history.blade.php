@extends('layouts.member')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="container-xxl pb-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted">KANTIN SMARSTO</a></li>
                <li class="breadcrumb-item active text-brand fw-semibold" aria-current="page">Riwayat Pesanan</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="page-heading mb-1">Riwayat Pesanan Saya</h1>
                <p class="text-muted small mb-0">Daftar seluruh transaksi pemesanan makanan dan minuman Anda di Kantin Smarsto.</p>
            </div>
            <div class="bg-white rounded-3 px-3 py-2 shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-receipt text-brand fs-5"></i>
                <div>
                    <div class="text-muted" style="font-size: 0.68rem;">Total Transaksi</div>
                    <div class="fw-bold small">{{ $totalCount }} Pesanan</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Left: Order History List --}}
            <div class="col-lg-8">
                <div class="member-card py-2 px-3 mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('orders.history', ['status' => 'all', 'search' => $search]) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $statusFilter === 'all', 'btn-light text-muted' => $statusFilter !== 'all'])>
                                Semua ({{ $totalCount }})
                            </a>
                            <a href="{{ route('orders.history', ['status' => 'completed', 'search' => $search]) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $statusFilter === 'completed', 'btn-light text-muted' => $statusFilter !== 'completed'])>
                                Selesai ({{ $completedCount }})
                            </a>
                            <a href="{{ route('orders.history', ['status' => 'cancelled', 'search' => $search]) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $statusFilter === 'cancelled', 'btn-light text-muted' => $statusFilter !== 'cancelled'])>
                                Dibatalkan ({{ $cancelledCount }})
                            </a>
                        </div>

                        <form action="{{ route('orders.history') }}" method="GET" class="d-flex gap-1">
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="search" name="search" value="{{ $search }}" class="form-control bg-light border-0" placeholder="Cari TRX / menu...">
                            </div>
                        </form>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($orders as $order)
                        @php
                            $isCancelled = $order->fulfillment_status === \App\Models\Order::STATUS_DIBATALKAN;
                            $firstItem = $order->items->first();
                            $otherItemsCount = max(0, $order->items->count() - 1);
                            $reorderItems = $order->items->map(fn ($item): array => [
                                'menuId' => $item->menu_id,
                                'name' => $item->menu_name,
                                'price' => (int) $item->price,
                                'quantity' => $item->quantity,
                            ])->values()->all();
                        @endphp
                        <article @class(['member-card', 'border-start border-danger border-4' => $isCancelled])>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2 flex-wrap small">
                                    <span class="fw-bold text-dark">#{{ $order->order_number }}</span>
                                    <span class="text-muted">&bull; <i class="bi bi-clock"></i> {{ $order->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                                    @if ($order->pickup_time)
                                        <span class="badge-soft-blue">{{ $order->pickup_label }}</span>
                                    @endif
                                </div>
                                <span @class([
                                    'badge rounded-pill px-2 py-1',
                                    'bg-danger-subtle text-danger' => $isCancelled,
                                    'bg-success-subtle text-success' => ! $isCancelled,
                                ])>
                                    &bull; {{ strtoupper($order->status_label) }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="history-thumb">
                                        @if ($firstItem?->menu?->image_source)
                                            <img src="{{ $firstItem->menu->image_source }}" alt="{{ $firstItem->menu_name }}">
                                        @else
                                            <i class="bi bi-egg-fried"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $firstItem ? "{$firstItem->quantity}x {$firstItem->menu_name}" : 'Pesanan Kantin' }}</div>
                                        @if ($otherItemsCount > 0)
                                            <div class="small text-muted">+ {{ $otherItemsCount }} menu lainnya</div>
                                        @endif
                                        <div class="small text-muted"><i class="bi bi-shop"></i> Konter Utama Smarsto</div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <div class="small text-muted">
                                        {{ $order->payment?->payment_method === 'QRIS' ? 'QRIS' : 'Bayar Tunai di Kasir' }}
                                        ({{ $order->payment?->isPaid() ? 'Lunas' : $order->payment?->payment_status }})
                                    </div>
                                    <div @class(['fs-5 fw-bold', 'text-decoration-line-through text-muted' => $isCancelled])>
                                        {{ $order->formatted_total }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top">
                                <span class="small text-muted">Kode Ambil: <strong class="text-dark">#{{ $order->queue_number }}</strong></span>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-soft btn-sm rounded-3 px-3">
                                        <i class="bi bi-receipt"></i> Lihat Struk Digital
                                    </a>
                                    <a href="{{ route('orders.pdf', $order) }}" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                        <i class="bi bi-file-earmark-pdf"></i> Struk PDF
                                    </a>
                                    @unless ($isCancelled)
                                        <button
                                            type="button"
                                            class="btn btn-brand btn-sm rounded-3 px-3"
                                            data-reorder-items='@json($reorderItems)'
                                            data-cart-url="{{ route('cart.index') }}"
                                        >
                                            <i class="bi bi-arrow-repeat"></i> Pesan Lagi
                                        </button>
                                    @endunless
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="member-card text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                            <p class="mb-0">Belum ada riwayat pesanan ditemukan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-3">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>

            {{-- Right: Monthly Spending & Favorite Menu --}}
            <div class="col-lg-4 d-flex flex-column gap-4">
                <aside class="member-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="h6 fw-bold mb-0">Pengeluaran Bulan Ini</h2>
                        <span class="badge-soft-green">{{ now()->translatedFormat('F Y') }}</span>
                    </div>

                    <div class="p-3 rounded-3 bg-light d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="small text-muted" style="font-size: 0.68rem;">TOTAL BELANJA</div>
                            <div class="fs-4 fw-bold">Rp {{ number_format($monthlyTotal, 0, ',', '.') }}</div>
                        </div>
                        <span class="steps-icon"><i class="bi bi-wallet2"></i></span>
                    </div>

                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="bi bi-circle-fill text-success me-1" style="font-size: 0.5rem;"></i> Makanan &amp; Camilan</span>
                            <span class="fw-bold">Rp {{ number_format($monthlyFoodTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="bi bi-circle-fill text-warning me-1" style="font-size: 0.5rem;"></i> Minuman</span>
                            <span class="fw-bold">Rp {{ number_format($monthlyDrinkTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top">
                            <span class="text-muted">Jumlah Transaksi Bulan Ini</span>
                            <span class="fw-bold">{{ $monthlyOrderCount }} Order</span>
                        </div>
                    </div>
                </aside>

                @if ($favoriteItem && $favoriteItem->menu)
                    <aside class="member-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-trophy text-warning"></i> Menu Favorit Anda</h2>
                            <span class="small text-muted">Paling Sering</span>
                        </div>
                        <div class="p-3 rounded-3 bg-light d-flex align-items-center gap-3">
                            <div class="history-thumb">
                                @if ($favoriteItem->menu->image_source)
                                    <img src="{{ $favoriteItem->menu->image_source }}" alt="{{ $favoriteItem->menu->name }}">
                                @else
                                    <i class="bi bi-egg-fried"></i>
                                @endif
                            </div>
                            <div>
                                <div class="small text-warning-emphasis fw-semibold" style="font-size: 0.7rem;">
                                    Dipesan {{ $favoriteItem->total_qty }}x
                                </div>
                                <div class="fw-bold small">{{ $favoriteItem->menu->name }}</div>
                                <div class="small text-muted">{{ $favoriteItem->menu->formatted_price }}</div>
                                <a href="{{ route('home', ['search' => $favoriteItem->menu->name]) }}#katalog" class="small text-brand fw-semibold">
                                    Pesan Sekarang <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </aside>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/member/orders.js') }}"></script>
@endpush
