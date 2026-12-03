@extends('layouts.member')

@section('title', 'Struk Digital #' . $order->order_number)

@section('content')
    <div class="container-xxl pb-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
                    <a href="{{ route('orders.history') }}" class="btn btn-soft btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
                    </a>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('orders.pdf', ['order' => $order, 'preview' => 1]) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                            <i class="bi bi-printer"></i> Cetak Struk PDF
                        </a>
                        <a href="{{ route('orders.pdf', $order) }}" class="btn btn-brand btn-sm rounded-pill px-3">
                            <i class="bi bi-file-earmark-pdf"></i> Unduh Struk PDF
                        </a>
                    </div>
                </div>

                <article class="member-card receipt-card">
                    <div class="text-center pb-3 mb-3 border-bottom">
                        <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" width="44" height="44" class="mb-2">
                        <h1 class="h5 fw-bold mb-0">SMARSTO CANTEEN</h1>
                        <p class="small text-muted mb-1">Konter Utama Resto Pintar Sekolah</p>
                        <span class="badge-soft-green">{{ $order->status_label }}</span>
                    </div>

                    <div class="small d-flex flex-column gap-1 pb-3 mb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">No. Transaksi</span>
                            <span class="fw-bold">#{{ $order->order_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nomor Antrean</span>
                            <span class="fw-bold text-brand">#{{ $order->queue_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Tanggal &amp; Waktu</span>
                            <span>{{ $order->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Pemesan</span>
                            <span>{{ $order->member?->full_name ?? 'Walk-in' }} ({{ $order->member?->department_or_class ?? '-' }})</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Slot Pengambilan</span>
                            <span>{{ $order->pickup_label }}</span>
                        </div>
                    </div>

                    <div class="pb-3 mb-3 border-bottom">
                        <div class="small fw-bold mb-2">Rincian Pesanan</div>
                        @foreach ($order->items as $item)
                            <div class="d-flex justify-content-between small mb-2">
                                <div>
                                    <div class="fw-semibold">{{ $item->quantity }}x {{ $item->menu_name }}</div>
                                    @if ($item->item_notes)
                                        <div class="text-muted fst-italic" style="font-size: 0.72rem;">Catatan: {{ $item->item_notes }}</div>
                                    @endif
                                </div>
                                <span class="fw-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="small d-flex flex-column gap-1">
                        <div class="d-flex justify-content-between fs-6 fw-bold">
                            <span>Total Pembayaran</span>
                            <span class="text-brand">{{ $order->formatted_total }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Metode Pembayaran</span>
                            <span>{{ $order->payment?->payment_method ?? '-' }} ({{ $order->payment?->payment_status ?? '-' }})</span>
                        </div>
                        @if ($order->payment?->cash_received !== null)
                            <div class="d-flex justify-content-between text-muted">
                                <span>Tunai Diterima</span>
                                <span>Rp {{ number_format((float) $order->payment->cash_received, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-muted">
                                <span>Kembalian</span>
                                <span>Rp {{ number_format((float) $order->payment->cash_change, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <p class="text-center text-muted small mt-4 mb-0">
                        Terima kasih telah memesan di Smarsto!<br>
                        Tunjukkan struk atau nomor antrean ini di Konter Utama.
                    </p>
                </article>
            </div>
        </div>
    </div>
@endsection
