@extends('layouts.cashier')

@section('title', 'Terminal POS Kasir')
@section('page_title', 'Terminal POS Kasir')

@section('content')
    @if ($activeShift === null)
        <div class="cashier-card text-center py-5">
            <span class="stat-icon bg-warning-subtle text-warning-emphasis mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.6rem;">
                <i class="bi bi-lock-fill"></i>
            </span>
            <h2 class="h5 fw-bold mb-2">Terminal POS Terkunci — Shift Belum Dibuka</h2>
            <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
                Anda belum membuka shift kasir atau jam shift Anda sudah berakhir. Buka shift kasir terlebih dahulu untuk dapat melayani transaksi di Terminal POS.
            </p>
            <a href="{{ route('pos.shifts.index') }}" class="btn btn-brand rounded-pill px-4 fw-semibold">
                <i class="bi bi-play-circle"></i> Buka Shift Kasir Sekarang
            </a>
        </div>
    @else
    <div
        data-pos-terminal
        data-store-url="{{ route('pos.store') }}"
        data-member-search-url="{{ route('pos.members.search') }}"
    >
        <div class="alert alert-success d-flex align-items-center justify-content-between rounded-3 border-0 shadow-sm mb-3 py-2">
            <span class="small">
                <i class="bi bi-check-circle-fill me-1"></i>
                <strong>{{ $activeShift->shift_name }}</strong> aktif ({{ $activeShift->start_time?->format('H:i') }} – {{ $activeShift->end_time?->format('H:i') }} WIB)
            </span>
            <a href="{{ route('pos.shifts.show', $activeShift) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Detail Shift</a>
        </div>

        <div class="alert alert-danger d-none rounded-3 border-0 shadow-sm mb-3" data-pos-error></div>

        <div class="row g-3">
            {{-- Left: Menu Selection --}}
            <div class="col-lg-7 col-xl-8">
                <section class="cashier-card">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="search" class="form-control bg-light border-0" placeholder="Cari nama menu cepat..." data-pos-search>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex gap-1 overflow-x-auto pb-1">
                            <button type="button" class="btn btn-sm btn-brand rounded-pill text-nowrap" data-pos-category="all">Semua</button>
                            @foreach ($categories as $category)
                                <button type="button" class="btn btn-sm btn-light rounded-pill text-nowrap" data-pos-category="{{ $category->id }}">
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-2" data-pos-menu-grid>
                        @foreach ($menus as $menu)
                            @php $soldOut = $menu->isSoldOut(); @endphp
                            <div class="col" data-pos-menu-col data-category-id="{{ $menu->category_id }}" data-menu-name="{{ strtolower($menu->name) }}">
                                <button
                                    type="button"
                                    class="pos-menu-card"
                                    @disabled($soldOut)
                                    data-pos-add
                                    data-menu-id="{{ $menu->id }}"
                                    data-menu-title="{{ $menu->name }}"
                                    data-menu-price="{{ (int) $menu->price }}"
                                    data-menu-stock="{{ $menu->current_stock }}"
                                >
                                    <div class="pos-menu-thumb">
                                        @if ($menu->image_source)
                                            <img src="{{ $menu->image_source }}" alt="{{ $menu->name }}">
                                        @else
                                            <i class="bi bi-egg-fried"></i>
                                        @endif
                                        <span @class([
                                            'badge position-absolute top-0 end-0 m-1 rounded-pill',
                                            'bg-danger' => $soldOut,
                                            'bg-warning text-dark' => ! $soldOut && $menu->isLowStock(),
                                            'bg-success' => ! $soldOut && ! $menu->isLowStock(),
                                        ]) style="font-size: 0.65rem;">
                                            {{ $soldOut ? 'Habis' : "Stok {$menu->current_stock}" }}
                                        </span>
                                    </div>
                                    <div class="p-2">
                                        <div class="fw-bold small text-truncate">{{ $menu->name }}</div>
                                        <div class="text-brand fw-bold small">{{ $menu->formatted_price }}</div>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Right: Order Builder & Payment Calculator --}}
            <div class="col-lg-5 col-xl-4">
                <aside class="cashier-card pos-cart-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-basket2 text-brand"></i> Keranjang POS</h2>
                        <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none p-0" data-pos-clear>Kosongkan</button>
                    </div>

                    {{-- Customer Type Toggle --}}
                    <div class="btn-group w-100 mb-2" role="group">
                        <input type="radio" class="btn-check" name="pos_customer_type" id="custWalkIn" value="WALK_IN" checked>
                        <label class="btn btn-outline-success btn-sm fw-semibold" for="custWalkIn"><i class="bi bi-person"></i> Walk-in</label>

                        <input type="radio" class="btn-check" name="pos_customer_type" id="custMember" value="MEMBER">
                        <label class="btn btn-outline-success btn-sm fw-semibold" for="custMember"><i class="bi bi-person-vcard"></i> Member</label>
                    </div>

                    {{-- Selected Member Panel --}}
                    <div class="d-none p-2 rounded-3 bg-light mb-3" data-pos-member-box>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="small">
                                <div class="fw-bold" data-selected-member-name>Belum ada Member dipilih</div>
                                <div class="text-muted" style="font-size: 0.72rem;" data-selected-member-meta>Klik Cari Member untuk memilih siswa/guru</div>
                            </div>
                            <button type="button" class="btn btn-brand btn-sm rounded-pill px-3 text-nowrap" data-bs-toggle="modal" data-bs-target="#memberSearchModal">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                        <input type="hidden" value="" data-selected-member-id>
                    </div>

                    {{-- Cart Items List --}}
                    <div class="border-top border-bottom py-2 mb-3" style="max-height: 220px; overflow-y: auto;" data-pos-cart-list>
                        <p class="text-center text-muted small py-4 mb-0">Klik menu di sebelah kiri untuk menambahkan.</p>
                    </div>

                    {{-- Total --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold">Total Tagihan</span>
                        <span class="fs-4 fw-bold text-brand" data-pos-total>Rp 0</span>
                    </div>

                    {{-- Payment Method --}}
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="pos_payment_method" id="payTunai" value="TUNAI" checked>
                        <label class="btn btn-outline-dark btn-sm fw-semibold" for="payTunai"><i class="bi bi-cash-stack"></i> Tunai</label>

                        <input type="radio" class="btn-check" name="pos_payment_method" id="payQris" value="QRIS">
                        <label class="btn btn-outline-dark btn-sm fw-semibold" for="payQris"><i class="bi bi-qr-code-scan"></i> QRIS Dinamis</label>
                    </div>

                    {{-- Cash Calculator --}}
                    <div class="mb-3" data-pos-cash-box>
                        <label for="posCashReceived" class="form-label small fw-semibold mb-1">Uang Tunai Diterima (Rp)</label>
                        <input type="number" id="posCashReceived" class="form-control form-control-sm mb-2" min="0" step="500" placeholder="0" data-pos-cash-input>

                        <div class="d-flex gap-1 flex-wrap mb-2">
                            <button type="button" class="btn btn-light btn-sm border flex-grow-1" data-quick-cash="exact">Uang Pas</button>
                            <button type="button" class="btn btn-light btn-sm border" data-quick-cash="20000">20rb</button>
                            <button type="button" class="btn btn-light btn-sm border" data-quick-cash="50000">50rb</button>
                            <button type="button" class="btn btn-light btn-sm border" data-quick-cash="100000">100rb</button>
                        </div>

                        <div class="d-flex justify-content-between small p-2 rounded-3 bg-light">
                            <span class="text-muted">Kembalian</span>
                            <span class="fw-bold text-brand" data-pos-change>Rp 0</span>
                        </div>
                    </div>

                    {{-- QRIS Hint --}}
                    <div class="d-none p-3 rounded-3 bg-light text-center mb-3" data-pos-qris-box>
                        <i class="bi bi-qr-code fs-1 text-dark d-block mb-1"></i>
                        <div class="small fw-semibold">Tunjukkan QRIS Kantin ke Pelanggan</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Pastikan notifikasi masuk sebelum menyelesaikan transaksi.</div>
                    </div>

                    <button type="button" class="btn btn-brand w-100 py-2 fw-bold rounded-3" data-pos-submit disabled>
                        <i class="bi bi-printer"></i> Cetak Struk &amp; Selesaikan
                    </button>
                </aside>
            </div>
        </div>
    </div>

    {{-- Modal: Cari Member (Siswa/Guru via NISN/NIP & filter kelas) --}}
    <div class="modal fade" id="memberSearchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold">Cari Data Member Sekolah</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <input type="search" class="form-control" placeholder="Ketik Nama atau NISN / NIP..." data-member-keyword>
                        </div>
                        <div class="col-md-5 d-flex gap-1 flex-wrap">
                            @foreach (['ALL' => 'Semua', 'X ' => 'Kelas X', 'XI ' => 'Kelas XI', 'XII' => 'Kelas XII', 'GURU' => 'Guru/Staf'] as $key => $label)
                                <button type="button" @class(['btn btn-sm rounded-pill', 'btn-brand' => $key === 'ALL', 'btn-light' => $key !== 'ALL']) data-member-level="{{ $key }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="list-group" data-member-results style="max-height: 320px; overflow-y: auto;">
                        <div class="text-center text-muted small py-4">Memuat data Member...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Struk POS Selesai --}}
    <div class="modal fade" id="posReceiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-body p-4" data-pos-receipt-body></div>
                <div class="modal-footer border-0 pt-0 d-print-none">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Transaksi Baru</button>
                    <button type="button" class="btn btn-brand rounded-pill px-3" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Struk</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/cashier/pos.js') }}"></script>
@endpush
