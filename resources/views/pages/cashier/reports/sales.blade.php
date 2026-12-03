@extends('layouts.cashier')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan & Rekapitulasi Penjualan')

@section('content')
    <div class="cashier-card mb-4 d-print-none">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="start_date" class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4">Tampilkan Laporan</button>
                <a href="{{ route('reports.sales.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
                </a>
                <a href="{{ route('reports.sales.export', ['start_date' => $startDate, 'end_date' => $endDate, 'preview' => 1]) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </a>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="small text-muted">Total Omzet Lunas</div>
                <div class="fs-4 fw-bold text-brand mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="small text-muted">{{ $paidTransactionCount }} transaksi lunas</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="small text-muted">Total Pembayaran Tunai</div>
                <div class="fs-4 fw-bold mt-1">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="small text-muted">Total Pembayaran QRIS</div>
                <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="cashier-card h-100">
                <h2 class="h6 fw-bold mb-3">Menu Terlaris Periode Ini</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">Omzet</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topMenus as $menuRow)
                                <tr>
                                    <td class="fw-semibold">{{ $menuRow->menu_name }}</td>
                                    <td class="text-center">{{ $menuRow->total_qty }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format((float) $menuRow->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data penjualan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="cashier-card h-100">
                <h2 class="h6 fw-bold mb-3">Rincian Transaksi ({{ $startDate }} s/d {{ $endDate }})</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>TRX</th>
                                <th>Pelanggan</th>
                                <th>Metode</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold">#{{ $order->order_number }}</span>
                                        <div class="text-muted" style="font-size: 0.7rem;">{{ $order->created_at?->format('d/m H:i') }}</div>
                                    </td>
                                    <td>{{ $order->member?->full_name ?? 'Walk-in' }}</td>
                                    <td>{{ $order->payment?->payment_method ?? '-' }}</td>
                                    <td class="text-end fw-bold">{{ $order->formatted_total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
