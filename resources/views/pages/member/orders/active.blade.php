@extends('layouts.member')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="container-xxl pb-4">
        <div class="small text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.72rem;">
            <i class="bi bi-shop text-brand"></i> Pelacakan Pesanan Resto
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="page-heading mb-1">Status Pesanan Langsung</h1>
                <p class="text-muted small mb-0">Pantau antrean dapur sekolah &amp; siapkan nomor antrean untuk verifikasi pengambilan makanan.</p>
            </div>

            <div class="segmented-toggle" role="tablist">
                <a href="{{ route('orders.active', ['tab' => 'active']) }}" @class(['segmented-btn', 'active' => $activeTab !== 'completed'])>
                    Pesanan Aktif
                    <span class="segmented-count">{{ $activeOrders->count() }}</span>
                </a>
                <a href="{{ route('orders.active', ['tab' => 'completed']) }}" @class(['segmented-btn', 'active' => $activeTab === 'completed'])>
                    Pesanan Selesai
                    <span class="small opacity-75">({{ $completedOrders->count() }})</span>
                </a>
            </div>
        </div>

        @if ($activeTab === 'completed')
            {{-- Completed Orders Tab (matches pesanan selesai.png) --}}
            <section class="member-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0">Riwayat Pesanan Terakhir</h2>
                        <p class="text-muted small mb-0">Daftar transaksi pemesanan yang telah berhasil kamu ambil di kantin.</p>
                    </div>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2">{{ $completedOrders->count() }} Pesanan</span>
                </div>

                @forelse ($completedOrders as $order)
                    <div class="completed-order-row">
                        <div class="d-flex align-items-center gap-3">
                            <span class="completed-check-icon"><i class="bi bi-check-circle"></i></span>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold">#{{ $order->order_number }}</span>
                                    <span class="badge-soft-green">Selesai Diambil</span>
                                </div>
                                <div class="small text-muted">
                                    {{ $order->items->map(fn ($item): string => "{$item->quantity}x {$item->menu_name}")->implode(', ') }}
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    {{ $order->created_at?->translatedFormat('d M Y, H:i') }} WIB &bull; Konter Utama Smarsto
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold mb-1">{{ $order->formatted_total }}</div>
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                    <i class="bi bi-receipt"></i> Nota Digital
                                </a>
                                <a href="{{ route('orders.pdf', $order) }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bag-check fs-1 d-block mb-2"></i>
                        <p class="mb-0">Belum ada pesanan yang selesai.</p>
                    </div>
                @endforelse
            </section>
        @else
            {{-- Active Orders Tab (matches pesanan-saya.png) --}}
            @if ($selectedOrder)
                @php
                    $statusStep = match ($selectedOrder->fulfillment_status) {
                        \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN => 0,
                        \App\Models\Order::STATUS_MENUNGGU_ANTREAN => 1,
                        \App\Models\Order::STATUS_SEDANG_DISIAPKAN => 2,
                        \App\Models\Order::STATUS_SIAP_DIAMBIL => 3,
                        default => 3,
                    };
                @endphp

                <div class="callout-banner mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="callout-icon"><i class="bi bi-megaphone"></i></span>
                        <div>
                            <div class="fw-bold">Ambil Pesanan Saat Nomor Dipanggil</div>
                            <div class="small text-muted">
                                Cukup sebutkan Nomor Antrean <strong class="text-brand">#{{ $selectedOrder->queue_number }}</strong> di konter utama ketika nomor antrean dipanggil oleh petugas.
                            </div>
                        </div>
                    </div>
                    <span class="badge bg-white text-dark border rounded-pill px-3 py-2 small fw-semibold">
                        <i class="bi bi-patch-check text-warning"></i> Bebas Antre Kasir
                    </span>
                </div>

                @if ($activeOrders->count() > 1)
                    <div class="d-flex gap-2 flex-wrap mb-3">
                        @foreach ($activeOrders as $activeOrder)
                            <a
                                href="{{ route('orders.active', ['order_id' => $activeOrder->id]) }}"
                                @class(['btn btn-sm rounded-pill', 'btn-brand' => $activeOrder->id === $selectedOrder->id, 'btn-outline-secondary' => $activeOrder->id !== $selectedOrder->id])
                            >
                                #{{ $activeOrder->queue_number }} &bull; {{ $activeOrder->status_label }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="row g-4" data-order-tracker data-status-url="{{ route('orders.status', $selectedOrder) }}">
                    {{-- Left: Status Tracker --}}
                    <div class="col-lg-7">
                        <section class="member-card h-100">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h2 class="h3 fw-bold mb-0">#{{ $selectedOrder->order_number }}</h2>
                                        <span class="badge-soft-green" data-tracker-status-label>{{ $selectedOrder->status_label }}</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted" style="font-size: 0.68rem;">WAKTU PESAN</div>
                                    <div class="small fw-bold">{{ $selectedOrder->created_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                                </div>
                            </div>

                            <div class="pickup-highlight-box mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="pickup-timer-icon"><i class="bi bi-stopwatch"></i></span>
                                    <div>
                                        <div class="fw-bold">{{ $selectedOrder->pickup_label }}</div>
                                        <div class="small text-muted">
                                            @if ($selectedOrder->fulfillment_status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN)
                                                Selesaikan pembayaran agar pesanan segera diproses dapur.
                                            @elseif ($selectedOrder->fulfillment_status === \App\Models\Order::STATUS_SIAP_DIAMBIL)
                                                Pesananmu sudah siap diambil sekarang!
                                            @else
                                                Pesanan sedang dipantau langsung oleh tim dapur Smarsto.
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="pickup-location-chip">
                                    <i class="bi bi-shop text-brand"></i>
                                    <div>
                                        <div style="font-size: 0.66rem;" class="text-muted">Lokasi Pengambilan</div>
                                        <div class="fw-bold small">Konter Utama Smarsto</div>
                                    </div>
                                </div>
                            </div>

                            <h3 class="h6 fw-bold mb-3">Tahapan Pengerjaan Pesanan</h3>

                            <div class="tracker-steps">
                                <div @class(['tracker-step', 'is-done' => $statusStep >= 1, 'is-active' => $statusStep === 1])>
                                    <span class="tracker-dot"><i class="bi bi-check-lg"></i></span>
                                    <div class="tracker-content">
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-bold">1. Menunggu Diproses</span>
                                            <span class="small text-muted">{{ $selectedOrder->created_at?->format('H:i') }} WIB</span>
                                        </div>
                                        <p class="small text-muted mb-0">Pesanan tercatat di sistem POS dan antrean dapur.</p>
                                    </div>
                                </div>

                                <div @class(['tracker-step', 'is-done' => $statusStep >= 3, 'is-active' => $statusStep === 2])>
                                    <span class="tracker-dot"><i class="bi bi-fire"></i></span>
                                    <div class="tracker-content">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold">2. Sedang Disiapkan di Dapur</span>
                                            @if ($statusStep === 2)
                                                <span class="badge bg-success-subtle text-success small">AKTIF</span>
                                            @endif
                                        </div>
                                        <p class="small text-muted mb-0">Koki kantin sedang memasak dan mengemas pesananmu dalam kondisi hangat.</p>
                                    </div>
                                </div>

                                <div @class(['tracker-step', 'is-done' => $statusStep >= 3, 'is-active' => $statusStep === 3])>
                                    <span class="tracker-dot"><i class="bi bi-bag-check"></i></span>
                                    <div class="tracker-content">
                                        <span class="fw-bold">3. Siap Diambil di Konter</span>
                                        <p class="small text-muted mb-0">Pesanan ditaruh di rak saji Konter Utama Smarsto. Segera ambil saat dipanggil!</p>
                                    </div>
                                </div>
                            </div>

                            @if ($selectedOrder->payment?->payment_status === \App\Models\Payment::STATUS_PENDING && $selectedOrder->payment?->payment_method === \App\Models\Payment::METHOD_QRIS)
                                <div class="mt-4 p-3 rounded-3 bg-warning-subtle d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="small">
                                        <strong>Pembayaran QRIS Belum Dikonfirmasi.</strong> Klik tombol di samping jika kamu sudah membayar.
                                    </div>
                                    <form action="{{ route('orders.confirm-qris', $selectedOrder) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-brand btn-sm fw-bold rounded-pill px-3">
                                            <i class="bi bi-check-circle"></i> Konfirmasi Sudah Bayar QRIS
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <div class="mt-4 p-3 rounded-3 bg-light small text-muted d-flex align-items-center gap-2">
                                <i class="bi bi-bell text-brand"></i>
                                <span>Petugas resto akan memanggil nomor antrean <strong>#{{ $selectedOrder->queue_number }}</strong> melalui pengeras suara saat pesanan selesai disiapkan.</span>
                            </div>
                        </section>
                    </div>

                    {{-- Right: Queue Ticket & Menu Breakdown --}}
                    <div class="col-lg-5 d-flex flex-column gap-4">
                        <section class="member-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h2 class="h6 fw-bold mb-0"><i class="bi bi-ticket-perforated text-brand"></i> Kupon Antrean &amp; Verifikasi</h2>
                                <span class="badge-soft-green">&bull; Terhubung POS</span>
                            </div>

                            <div class="queue-ticket-box text-center mb-3">
                                <div class="small text-muted fw-semibold text-uppercase" style="font-size: 0.7rem;">Nomor Antrean Utama</div>
                                <div class="queue-ticket-number">#{{ $selectedOrder->queue_number }}</div>
                                <span class="badge bg-white text-dark border rounded-pill px-3 py-1 small">
                                    <i class="bi bi-volume-up text-brand"></i>
                                    {{ $selectedOrder->fulfillment_status === \App\Models\Order::STATUS_SIAP_DIAMBIL ? 'Silakan Ambil di Konter Utama!' : 'Menunggu Panggilan Petugas Konter' }}
                                </span>

                                <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top small">
                                    <span class="text-muted text-start">
                                        <strong class="d-block text-dark">Antrean Dapur</strong>
                                        {{ $queuesAhead }} antrean sebelum nomor Anda
                                    </span>
                                    <span class="badge bg-warning text-dark rounded-pill">Live Dapur</span>
                                </div>
                            </div>

                            <div class="small mb-3 d-flex flex-column gap-1">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">ID Transaksi POS</span>
                                    <span class="fw-bold">#{{ $selectedOrder->order_number }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Konter Pengambilan</span>
                                    <span class="fw-semibold">Konter Utama Smarsto</span>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-soft flex-grow-1 btn-sm fw-semibold py-2 rounded-3" data-refresh-status>
                                    <i class="bi bi-arrow-clockwise"></i> Perbarui Status
                                </button>
                                <a href="{{ route('orders.show', $selectedOrder) }}" class="btn btn-soft flex-grow-1 btn-sm fw-semibold py-2 rounded-3">
                                    <i class="bi bi-receipt"></i> Nota Digital
                                </a>
                                <a href="{{ route('orders.pdf', $selectedOrder) }}" class="btn btn-outline-danger btn-sm fw-semibold py-2 px-3 rounded-3">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                            </div>
                        </section>

                        <section class="member-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h2 class="h6 fw-bold mb-0"><i class="bi bi-utensils text-brand"></i> Rincian Menu</h2>
                                <span class="badge bg-light text-dark border rounded-pill">{{ $selectedOrder->items->sum('quantity') }} Barang</span>
                            </div>

                            <div class="d-flex flex-column gap-2 mb-3">
                                @foreach ($selectedOrder->items as $item)
                                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                        <div>
                                            <div class="fw-bold small">{{ $item->menu_name }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ $item->quantity }}x @ Rp {{ number_format((float) $item->price, 0, ',', '.') }}
                                                @if ($item->item_notes)
                                                    &bull; <em>{{ $item->item_notes }}</em>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="fw-bold small">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-3 border-top">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-bold">Total Pembayaran</span>
                                    <span class="fs-5 fw-bold text-brand">{{ $selectedOrder->formatted_total }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between small text-muted">
                                    <span>Metode: {{ $selectedOrder->payment?->payment_method ?? '-' }}</span>
                                    <span @class([
                                        'badge rounded-pill',
                                        'bg-success-subtle text-success' => $selectedOrder->payment?->isPaid(),
                                        'bg-warning-subtle text-warning-emphasis' => ! $selectedOrder->payment?->isPaid(),
                                    ])>
                                        {{ $selectedOrder->payment?->isPaid() ? 'LUNAS' : 'BELUM BAYAR' }}
                                    </span>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            @else
                <section class="member-card text-center py-5">
                    <i class="bi bi-ticket-perforated fs-1 text-muted d-block mb-2"></i>
                    <h2 class="h5 fw-bold mb-1">Belum Ada Pesanan Aktif</h2>
                    <p class="text-muted small mb-3">Kamu belum memiliki pesanan yang sedang berjalan. Yuk pesan menu favoritmu sekarang!</p>
                    <a href="{{ route('home') }}#katalog" class="btn btn-brand rounded-pill px-4">
                        <i class="bi bi-basket2"></i> Pesan Menu Sekarang
                    </a>
                </section>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/member/orders.js') }}"></script>
@endpush
