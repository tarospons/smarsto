@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Operasional Kantin')

@section('content')
    {{-- Shift Banner --}}
    <div class="cashier-card mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span @class(['stat-icon', 'bg-success-subtle text-success' => $activeShift !== null, 'bg-warning-subtle text-warning-emphasis' => $activeShift === null])>
                <i class="bi bi-clock-history"></i>
            </span>
            <div>
                @if ($activeShift)
                    <div class="fw-bold">{{ $activeShift->shift_name }} &bull; <span class="text-success">AKTIF</span></div>
                    <div class="small text-muted">
                        Dibuka pukul {{ $activeShift->start_time?->format('H:i') }} WIB oleh {{ $activeShift->cashier?->identifier }}
                        &bull; Modal Awal: Rp {{ number_format((float) $activeShift->initial_cash, 0, ',', '.') }}
                    </div>
                @else
                    <div class="fw-bold">Belum Ada Shift Kasir Aktif</div>
                    <div class="small text-muted">Buka shift kasir terlebih dahulu untuk pencatatan kas dan rekonsiliasi harian.</div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            @if ($activeShift)
                <a href="{{ route('pos.shifts.show', $activeShift) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Detail Shift</a>
            @else
                <a href="{{ route('pos.shifts.index') }}" class="btn btn-brand btn-sm rounded-pill px-3">Buka Shift Baru</a>
            @endif
            <a href="{{ route('pos.index') }}" class="btn btn-brand btn-sm rounded-pill px-3"><i class="bi bi-calculator"></i> Terminal POS</a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Omzet Hari Ini</span>
                    <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-cash-coin"></i></span>
                </div>
                <div class="fs-4 fw-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">{{ $todayOrderCount }} transaksi masuk</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Tunai vs QRIS</span>
                    <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-qr-code"></i></span>
                </div>
                <div class="small d-flex justify-content-between">
                    <span class="text-muted">Tunai:</span>
                    <strong class="text-dark">Rp {{ number_format($todayCashRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="small d-flex justify-content-between mt-1">
                    <span class="text-muted">QRIS:</span>
                    <strong class="text-success">Rp {{ number_format($todayQrisRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Antrean Dapur Aktif</span>
                    <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-fire"></i></span>
                </div>
                <div class="fs-4 fw-bold">{{ $activeQueueCount }} Pesanan</div>
                <a href="{{ route('kitchen.index') }}" class="small text-brand fw-semibold">Buka Antrean Dapur &rarr;</a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Stok Menipis / Habis</span>
                    <span class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
                <div class="fs-4 fw-bold">{{ $lowStockMenus->count() }} Menu</div>
                <a href="{{ route('manage.stock.index') }}" class="small text-brand fw-semibold">Kelola Stok Sekarang &rarr;</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent Orders --}}
        <div class="col-lg-8">
            <section class="cashier-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
                    <a href="{{ route('sales.index') }}" class="small text-brand fw-semibold">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Antrean / TRX</th>
                                <th>Pelanggan</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-brand">#{{ $order->queue_number }}</span>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $order->order_number }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->member?->full_name ?? 'Walk-in' }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $order->pickup_label }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $order->payment?->payment_method ?? '-' }}</span>
                                    </td>
                                    <td class="fw-bold">{{ $order->formatted_total }}</td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill">{{ $order->status_label }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Low Stock Watchlist --}}
        <div class="col-lg-4">
            <section class="cashier-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Peringatan Stok</h2>
                    <a href="{{ route('manage.stock.index') }}" class="small text-brand fw-semibold">Update</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @forelse ($lowStockMenus as $menu)
                        <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                            <div>
                                <div class="fw-semibold small">{{ $menu->name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $menu->category?->name }}</div>
                            </div>
                            <span @class([
                                'badge rounded-pill',
                                'bg-danger-subtle text-danger' => $menu->isSoldOut(),
                                'bg-warning-subtle text-warning-emphasis' => ! $menu->isSoldOut(),
                            ])>
                                {{ $menu->isSoldOut() ? 'Habis' : "{$menu->current_stock} tersisa" }}
                            </span>
                        </div>
                    @empty
                        <p class="small text-muted text-center py-4 mb-0">Semua stok menu dalam kondisi aman.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
