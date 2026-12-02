@extends('layouts.cashier')

@section('title', 'Riwayat Penjualan')
@section('page_title', 'Riwayat Penjualan Kantin')

@section('content')
    <div class="cashier-card mb-3">
        <form action="{{ route('sales.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari No. TRX, Antrean, atau Nama Member...">
            </div>
            <div class="col-md-3">
                <select name="method" class="form-select form-select-sm">
                    <option value="all" @selected($method === 'all')>Semua Metode Pembayaran</option>
                    <option value="TUNAI" @selected($method === 'TUNAI')>Tunai</option>
                    <option value="QRIS" @selected($method === 'QRIS')>QRIS</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-brand btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('sales.index') }}" class="btn btn-light btn-sm border">Reset</a>
            </div>
        </form>
    </div>

    <div class="cashier-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Transaksi</th>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Item</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <div class="fw-bold">#{{ $order->order_number }}</div>
                                <div class="text-brand fw-semibold" style="font-size: 0.72rem;">Antrean #{{ $order->queue_number }}</div>
                            </td>
                            <td>{{ $order->created_at?->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->member?->full_name ?? 'Walk-in' }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $order->order_source }}</div>
                            </td>
                            <td>
                                {{ $order->items->map(fn ($item): string => "{$item->quantity}x {$item->menu_name}")->implode(', ') }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $order->payment?->payment_method ?? '-' }}</span>
                                <div class="text-muted" style="font-size: 0.7rem;">{{ $order->payment?->payment_status ?? '-' }}</div>
                            </td>
                            <td class="fw-bold">{{ $order->formatted_total }}</td>
                            <td>
                                <span class="badge bg-success-subtle text-success rounded-pill">{{ $order->status_label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
