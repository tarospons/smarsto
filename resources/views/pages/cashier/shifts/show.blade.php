@extends('layouts.cashier')

@section('title', 'Detail Shift ' . $shift->shift_name)
@section('page_title', 'Detail & Rekonsiliasi Shift Kasir')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pos.shifts.index') }}" class="btn btn-light btn-sm border rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Shift
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="cashier-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">{{ $shift->shift_name }}</h2>
                    <span @class(['badge rounded-pill', 'bg-success' => $shift->isActive(), 'bg-secondary' => ! $shift->isActive()])>
                        {{ $shift->status }}
                    </span>
                </div>

                <div class="small d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Petugas Kasir</span>
                        <strong>{{ $shift->cashier?->identifier }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Waktu Buka</span>
                        <span>{{ $shift->start_time?->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Waktu Tutup</span>
                        <span>{{ $shift->end_time ? $shift->end_time->format('d M Y, H:i') . ' WIB' : 'Masih berjalan' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Modal Awal Kas</span>
                        <strong>Rp {{ number_format((float) $shift->initial_cash, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Total Penjualan Tunai</span>
                        <strong>Rp {{ number_format((float) $shift->total_cash_sales, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Total Penjualan QRIS</span>
                        <strong class="text-success">Rp {{ number_format((float) $shift->total_qris_sales, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Total Omzet Shift (Tunai + QRIS)</span>
                        <strong class="text-brand fs-6">Rp {{ number_format($shift->total_sales, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="fw-bold">Ekspektasi Kas Fisik (Modal + Tunai)</span>
                        <strong>Rp {{ number_format($shift->expected_cash_end, 0, ',', '.') }}</strong>
                    </div>
                    @if ($shift->actual_cash_end !== null)
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="fw-bold">Kas Fisik Aktual Dilaporkan</span>
                            <strong>Rp {{ number_format((float) $shift->actual_cash_end, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="fw-bold">Selisih Kas (Discrepancy)</span>
                            <strong @class([
                                'text-success' => $shift->cash_discrepancy === 0.0,
                                'text-danger' => $shift->cash_discrepancy < 0,
                                'text-primary' => $shift->cash_discrepancy > 0,
                            ])>
                                {{ $shift->cash_discrepancy >= 0 ? '+' : '' }}Rp {{ number_format($shift->cash_discrepancy, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            @if ($shift->cashier_user_id === auth()->id() && ($shift->isActive() || $shift->actual_cash_end === null))
                <section class="cashier-card">
                    <h2 class="h6 fw-bold mb-2">
                        {{ $shift->isActive() ? 'Tutup Shift & Rekonsiliasi' : 'Rekonsiliasi Kas Shift (Otomatis Ditutup)' }}
                    </h2>
                    <p class="small text-muted mb-3">
                        Hitung uang tunai fisik yang ada di laci kasir lalu masukkan nominalnya untuk menyelesaikan rekonsiliasi kas.
                    </p>
                    <form action="{{ route('pos.shifts.close', $shift) }}" method="POST" onsubmit="return confirm('Simpan rekonsiliasi dan tutup shift ini?')">
                        @csrf
                        <div class="mb-3">
                            <label for="actual_cash_end" class="form-label small fw-semibold">Nominal Kas Fisik Akhir (Rp)</label>
                            <input
                                type="number"
                                id="actual_cash_end"
                                name="actual_cash_end"
                                value="{{ old('actual_cash_end', (int) $shift->expected_cash_end) }}"
                                min="0"
                                step="500"
                                class="form-control"
                                required
                            >
                        </div>
                        <button type="submit" @class(['btn w-100 rounded-pill fw-semibold', 'btn-danger' => $shift->isActive(), 'btn-brand' => ! $shift->isActive()])>
                            <i class="bi bi-check-circle"></i>
                            {{ $shift->isActive() ? 'Tutup Shift Sekarang' : 'Simpan Rekonsiliasi Kas' }}
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
