@extends('layouts.cashier')

@section('title', 'Shift Kasir')
@section('page_title', 'Manajemen Shift & Rekonsiliasi Kas')

@section('content')
    @php
        $defaultStartTime = now()->format('H:i');
        $defaultEndTime = now()->hour < 13 ? '13:00' : now()->addHours(2)->format('H:i');
    @endphp

    @if ($allActiveShifts->isNotEmpty())
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div class="small">
                <i class="bi bi-shop me-1"></i>
                <strong>Status Resto: BUKA</strong> —
                {{ $allActiveShifts->count() }} shift kasir sedang aktif
                (tutup otomatis setelah pukul <strong>{{ $allActiveShifts->pluck('end_time')->filter()->sortDesc()->first()?->format('H:i') }} WIB</strong> jika tidak ada shift lain).
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 shadow-sm rounded-3 small mb-4">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Status Resto: TUTUP</strong> — Belum ada shift kasir yang sedang aktif. Buka shift untuk membuka resto dan mengaktifkan Terminal POS &amp; Antrean Dapur.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            @if ($activeShift)
                <section class="cashier-card border-start border-success border-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">Shift Aktif Anda Saat Ini</h2>
                        <span class="badge bg-success rounded-pill">
                            {{ $activeShift->isServingNow() ? 'ACTIVE' : 'TERJADWAL' }}
                        </span>
                    </div>
                    <div class="small d-flex flex-column gap-2 mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nama Shift</span>
                            <strong>{{ $activeShift->shift_name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Petugas Kasir</span>
                            <strong>{{ $activeShift->cashier?->identifier }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Jam Shift</span>
                            <strong class="text-brand">
                                {{ $activeShift->start_time?->format('H:i') }} – {{ $activeShift->end_time?->format('H:i') }} WIB
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Modal Awal Kas</span>
                            <strong>Rp {{ number_format((float) $activeShift->initial_cash, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Penjualan Tunai</span>
                            <strong class="text-dark">Rp {{ number_format((float) $activeShift->total_cash_sales, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Penjualan QRIS</span>
                            <strong class="text-success">Rp {{ number_format((float) $activeShift->total_qris_sales, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top">
                            <span class="fw-bold">Estimasi Kas Laci</span>
                            <strong class="text-brand">Rp {{ number_format($activeShift->expected_cash_end, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <a href="{{ route('pos.shifts.show', $activeShift) }}" class="btn btn-brand w-100 rounded-pill fw-semibold">
                        Tutup &amp; Rekonsiliasi Shift
                    </a>
                </section>
            @else
                <section class="cashier-card">
                    <h2 class="h6 fw-bold mb-1">Buka Shift Kasir Baru</h2>
                    <p class="small text-muted mb-3">
                        Shift akan otomatis ditutup ketika jam selesai shift tercapai.
                    </p>
                    <form action="{{ route('pos.shifts.open') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="shift_name" class="form-label small fw-semibold">Nama Shift</label>
                            <input
                                type="text"
                                id="shift_name"
                                name="shift_name"
                                value="{{ old('shift_name', 'Shift Pagi') }}"
                                placeholder="Contoh: Shift Pagi"
                                class="form-control @error('shift_name') is-invalid @enderror"
                                required
                            >
                            @error('shift_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="start_time" class="form-label small fw-semibold">Jam Shift Mulai</label>
                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    value="{{ old('start_time', $defaultStartTime) }}"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    required
                                >
                                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label for="end_time" class="form-label small fw-semibold">Jam Shift Selesai</label>
                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    value="{{ old('end_time', $defaultEndTime) }}"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    required
                                >
                                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="initial_cash" class="form-label small fw-semibold">Modal Awal Kas Laci (Rp)</label>
                            <input
                                type="number"
                                id="initial_cash"
                                name="initial_cash"
                                value="{{ old('initial_cash', 200000) }}"
                                min="0"
                                step="1000"
                                class="form-control @error('initial_cash') is-invalid @enderror"
                                required
                            >
                            @error('initial_cash')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-brand w-100 rounded-pill fw-semibold">
                            <i class="bi bi-play-circle"></i> Buka Shift Sekarang
                        </button>
                    </form>
                </section>
            @endif
        </div>

        <div class="col-lg-7">
            <section class="cashier-card">
                <h2 class="h6 fw-bold mb-3">Riwayat &amp; Daftar Shift Kasir</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Shift &amp; Jam</th>
                                <th>Petugas</th>
                                <th>Tunai / QRIS</th>
                                <th>Status</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($shifts as $shift)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $shift->shift_name }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            {{ $shift->start_time?->format('d M Y') }} &bull;
                                            {{ $shift->start_time?->format('H:i') }} – {{ $shift->end_time?->format('H:i') ?? '-' }} WIB
                                        </div>
                                    </td>
                                    <td>{{ $shift->cashier?->identifier }}</td>
                                    <td>
                                        <div>Tunai: Rp {{ number_format((float) $shift->total_cash_sales, 0, ',', '.') }}</div>
                                        <div class="text-success">QRIS: Rp {{ number_format((float) $shift->total_qris_sales, 0, ',', '.') }}</div>
                                    </td>
                                    <td>
                                        <span @class(['badge rounded-pill', 'bg-success' => $shift->isActive(), 'bg-secondary' => ! $shift->isActive()])>
                                            {{ $shift->status }}
                                        </span>
                                        @if (! $shift->isActive() && $shift->actual_cash_end === null)
                                            <div class="text-warning-emphasis" style="font-size: 0.68rem;">Belum rekonsiliasi</div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('pos.shifts.show', $shift) }}" class="btn btn-light btn-sm border">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data shift kasir.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $shifts->links('pagination::bootstrap-5') }}</div>
            </section>
        </div>
    </div>
@endsection
