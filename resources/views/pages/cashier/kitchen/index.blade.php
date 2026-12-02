@extends('layouts.cashier')

@section('title', 'Antrean Dapur (KDS)')
@section('page_title', 'Antrean Dapur & Panggilan Konter (KDS)')

@section('content')
    @if ($activeShift === null)
        <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="small">
                <i class="bi bi-lock-fill me-1"></i>
                <strong>Antrean Dapur Terkunci:</strong> Anda belum membuka shift kasir atau jam shift Anda sudah selesai. Buka shift terlebih dahulu untuk memproses pesanan.
            </div>
            <a href="{{ route('pos.shifts.index') }}" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-play-circle"></i> Buka Shift Kasir
            </a>
        </div>
    @endif

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex gap-1 flex-wrap">
            <a href="{{ route('kitchen.index', ['slot' => 'all']) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $slotFilter === 'all', 'btn-light' => $slotFilter !== 'all'])>
                Semua Antrean ({{ $orders->count() }})
            </a>
            <a href="{{ route('kitchen.index', ['slot' => 'ISTIRAHAT_1']) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $slotFilter === 'ISTIRAHAT_1', 'btn-light' => $slotFilter !== 'ISTIRAHAT_1'])>
                Istirahat 1 (10:00)
            </a>
            <a href="{{ route('kitchen.index', ['slot' => 'ISTIRAHAT_2']) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $slotFilter === 'ISTIRAHAT_2', 'btn-light' => $slotFilter !== 'ISTIRAHAT_2'])>
                Istirahat 2 (12:30)
            </a>
            <a href="{{ route('kitchen.index', ['slot' => 'POS']) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $slotFilter === 'POS', 'btn-light' => $slotFilter !== 'POS'])>
                POS Langsung
            </a>
        </div>

        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="window.location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Muat Ulang Antrean
        </button>
    </div>

    <div class="row g-3">
        @forelse ($orders as $order)
            @php
                $cardClass = match ($order->fulfillment_status) {
                    \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN => 'status-waiting-pay',
                    \App\Models\Order::STATUS_SEDANG_DISIAPKAN => 'status-cooking',
                    \App\Models\Order::STATUS_SIAP_DIAMBIL => 'status-ready',
                    default => '',
                };
            @endphp
            <div class="col-md-6 col-xl-4">
                <article class="kds-card {{ $cardClass }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="kds-queue-badge">#{{ $order->queue_number }}</div>
                            <div class="small text-muted">{{ $order->order_number }} &bull; {{ $order->created_at?->format('H:i') }} WIB</div>
                        </div>
                        <span @class([
                            'badge rounded-pill',
                            'bg-warning-subtle text-warning-emphasis' => $order->fulfillment_status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN,
                            'bg-secondary-subtle text-dark' => $order->fulfillment_status === \App\Models\Order::STATUS_MENUNGGU_ANTREAN,
                            'bg-primary-subtle text-primary' => $order->fulfillment_status === \App\Models\Order::STATUS_SEDANG_DISIAPKAN,
                            'bg-success text-white' => $order->fulfillment_status === \App\Models\Order::STATUS_SIAP_DIAMBIL,
                        ])>
                            {{ $order->status_label }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center small bg-light rounded-3 px-2 py-1 mb-3">
                        <span>
                            <strong>{{ $order->member?->full_name ?? 'Walk-in' }}</strong>
                            @if ($order->member)
                                <span class="text-muted">({{ $order->member->department_or_class }})</span>
                            @endif
                        </span>
                        <span class="badge bg-white text-dark border">{{ $order->pickup_label }}</span>
                    </div>

                    <ul class="list-unstyled small mb-3 flex-grow-1">
                        @foreach ($order->items as $item)
                            <li class="d-flex justify-content-between py-1 border-bottom">
                                <div>
                                    <span class="fw-bold">{{ $item->quantity }}x</span> {{ $item->menu_name }}
                                    @if ($item->item_notes)
                                        <div class="text-danger fst-italic" style="font-size: 0.72rem;">Catatan: {{ $item->item_notes }}</div>
                                    @endif
                                </div>
                                <span class="text-muted">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between align-items-center small mb-3">
                        <span>
                            Pembayaran: <strong>{{ $order->payment?->payment_method }}</strong>
                            <span @class(['badge ms-1', 'bg-success-subtle text-success' => $order->payment?->isPaid(), 'bg-warning-subtle text-warning-emphasis' => ! $order->payment?->isPaid()])>
                                {{ $order->payment?->isPaid() ? 'LUNAS' : 'PENDING' }}
                            </span>
                        </span>
                        <strong class="text-brand">{{ $order->formatted_total }}</strong>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        @if ($activeShift === null)
                            <span class="badge bg-light text-muted border w-100 py-2">
                                <i class="bi bi-lock"></i> Buka shift untuk memproses pesanan
                            </span>
                        @else
                            @if (! $order->payment?->isPaid())
                                <form action="{{ route('kitchen.confirm-payment', $order) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">
                                        <i class="bi bi-cash-coin"></i> Terima Bayar
                                    </button>
                                </form>
                            @endif

                            @if ($order->fulfillment_status === \App\Models\Order::STATUS_MENUNGGU_ANTREAN)
                                <form action="{{ route('kitchen.update-status', $order) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="fulfillment_status" value="SEDANG_DISIAPKAN">
                                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                                        <i class="bi bi-fire"></i> Mulai Masak
                                    </button>
                                </form>
                            @elseif ($order->fulfillment_status === \App\Models\Order::STATUS_SEDANG_DISIAPKAN)
                                <form action="{{ route('kitchen.update-status', $order) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="fulfillment_status" value="SIAP_DIAMBIL">
                                    <button type="submit" class="btn btn-brand btn-sm w-100 fw-bold">
                                        <i class="bi bi-bell"></i> Siap Diambil
                                    </button>
                                </form>
                            @elseif ($order->fulfillment_status === \App\Models\Order::STATUS_SIAP_DIAMBIL)
                                <button
                                    type="button"
                                    class="btn btn-outline-success btn-sm fw-bold"
                                    data-call-queue="{{ $order->queue_number }}"
                                    data-customer-name="{{ $order->member?->full_name ?? '' }}"
                                >
                                    <i class="bi bi-volume-up-fill"></i> Panggil
                                </button>
                                <form action="{{ route('kitchen.update-status', $order) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="fulfillment_status" value="SELESAI">
                                    <button type="submit" class="btn btn-brand btn-sm w-100 fw-bold">
                                        <i class="bi bi-check2-all"></i> Selesai
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('kitchen.update-status', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan #{{ $order->queue_number }} dan kembalikan stok?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="fulfillment_status" value="DIBATALKAN">
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Batalkan pesanan">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="cashier-card text-center py-5 text-muted">
                    <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                    <h2 class="h6 fw-bold mb-1">Tidak Ada Antrean Aktif</h2>
                    <p class="small mb-0">Semua pesanan dapur telah diselesaikan.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/cashier/kitchen.js') }}"></script>
@endpush
