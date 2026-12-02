@extends('layouts.member')

@section('title', 'Keranjang Belanja')

@section('content')
    <div
        class="container-xxl pb-4"
        data-cart-page
        data-sync-url="{{ route('cart.sync') }}"
        data-checkout-url="{{ route('checkout.store') }}"
        data-login-url="{{ route('login', ['redirect' => '/cart']) }}"
        data-is-member="{{ auth()->check() && auth()->user()->isMember() ? '1' : '0' }}"
    >
        {{-- Breadcrumb & Header --}}
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted"><i class="bi bi-house-door"></i> Beranda</a></li>
                <li class="breadcrumb-item active text-brand fw-semibold" aria-current="page">Keranjang Belanja</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <span class="page-icon-badge"><i class="bi bi-bag"></i></span>
                <div>
                    <h1 class="page-heading mb-0">Keranjang Belanja Kamu</h1>
                    <p class="text-muted small mb-0">Periksa kembali hidangan favoritmu sebelum melanjutkan pesanan istirahat sekolah.</p>
                </div>
            </div>
            <span class="status-pill-soft">
                <span @class(['status-pill-dot', 'bg-danger' => ! ($isRestoOpen ?? false)])></span>
                @if ($isRestoOpen ?? false)
                    Resto Smarsto Buka &bull; Penyiapan Higienis
                @else
                    Resto Smarsto Tutup &bull; Menunggu Shift Kasir
                @endif
            </span>
        </div>

        <div class="alert alert-danger d-none rounded-3 border-0 shadow-sm mb-3" role="alert" data-cart-error></div>

        <div class="row g-4">
            {{-- Left Column: Cart Items --}}
            <div class="col-lg-8">
                <section class="member-card mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <h2 class="h5 fw-bold mb-0">Daftar Menu Pilihan</h2>
                            <span class="badge-soft-green" data-cart-item-badge>0 Menu Terpilih</span>
                        </div>
                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none p-0" data-reset-notes>
                            <i class="bi bi-eraser"></i> Reset Catatan
                        </button>
                    </div>

                    <div data-cart-list class="d-flex flex-column gap-3"></div>

                    <div class="text-center py-5 d-none" data-cart-empty>
                        <i class="bi bi-basket2 fs-1 text-muted d-block mb-2"></i>
                        <h3 class="h6 fw-bold mb-1">Keranjang Belanja Masih Kosong</h3>
                        <p class="text-muted small mb-3">Pilih makanan dan minuman favoritmu dari katalog beranda.</p>
                        <a href="{{ route('home') }}#katalog" class="btn btn-brand rounded-pill px-4">
                            <i class="bi bi-grid"></i> Lihat Katalog Menu
                        </a>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top">
                        <a href="{{ route('home') }}#katalog" class="btn btn-soft rounded-pill btn-sm px-3">
                            <i class="bi bi-plus-circle"></i> Tambah Menu Lainnya
                        </a>
                        <span class="text-muted small">
                            <i class="bi bi-leaf text-brand"></i> Makanan dimasak segar setiap pagi di resto sekolah
                        </span>
                    </div>
                </section>

                {{-- Ketentuan Pengambilan --}}
                <section class="member-info-box">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="info-circle-icon"><i class="bi bi-info-circle"></i></span>
                            <h3 class="h6 fw-bold mb-0">Ketentuan Pengambilan Makanan di Kantin</h3>
                        </div>
                        <span class="badge-soft-blue">Antrean Digital</span>
                    </div>
                    <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                        <li class="d-flex gap-2">
                            <i class="bi bi-123 text-brand mt-1"></i>
                            <span><strong class="text-dark">Pengambilan Pesanan:</strong> Tunjukkan nomor antrean digital di aplikasi pada layar ponselmu saat nomor dipanggil di konter utama resto.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-clock text-brand mt-1"></i>
                            <span><strong class="text-dark">Waktu Pengambilan:</strong> Makanan disiapkan hangat mendekati jam istirahat sekolah yang kamu pilih (Istirahat Pertama / Istirahat Kedua).</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-wallet2 text-brand mt-1"></i>
                            <span><strong class="text-dark">Metode Pembayaran:</strong> Bagi pembayaran Tunai, selesaikan pembayaran di kasir sentral sebelum mengambil pesanan. Bagi QRIS, pesanan otomatis masuk antrean dapur setelah konfirmasi.</span>
                        </li>
                    </ul>
                </section>
            </div>

            {{-- Right Column: Pickup & Payment Sidebar --}}
            <div class="col-lg-4">
                <aside class="member-card sticky-summary">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="h5 fw-bold mb-0">Detail Pengambilan</h2>
                        <i class="bi bi-stopwatch text-brand fs-5"></i>
                    </div>

                    @if ($member)
                        <div class="member-identity-box mb-3">
                            <span class="member-identity-icon"><i class="bi bi-person-vcard"></i></span>
                            <div>
                                <div class="small text-muted" style="font-size: 0.7rem;">Nama Pemesan &amp; Kelas</div>
                                <div class="fw-bold">{{ $member->full_name }}</div>
                                <div class="small text-brand fw-semibold">{{ $member->department_or_class }}</div>
                            </div>
                        </div>
                    @else
                        <div class="member-identity-box mb-3">
                            <span class="member-identity-icon"><i class="bi bi-person-lock"></i></span>
                            <div>
                                <div class="fw-bold small">Pengunjung (Belum Masuk)</div>
                                <div class="small text-muted">Silakan masuk akun Member saat konfirmasi pesanan. Keranjang tidak akan hilang.</div>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold">Pilih Waktu Pengambilan:</span>
                            <span class="small text-brand fw-semibold" style="font-size: 0.72rem;">Wajib dipilih</span>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($breakSlots as $slotKey => $slot)
                                <label class="radio-card">
                                    <input type="radio" name="pickup_time" value="{{ $slotKey }}" @checked($loop->first)>
                                    <span class="radio-card-body">
                                        <span class="fw-bold d-block small">{{ $slot['label'] }}</span>
                                        <span class="text-muted" style="font-size: 0.74rem;">
                                            <i class="bi bi-clock"></i> {{ $slot['start'] }} – {{ $slot['end'] }} WIB
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <span class="small fw-semibold d-block mb-2">Metode Pembayaran:</span>
                        <div class="d-flex flex-column gap-2">
                            <label class="radio-card">
                                <input type="radio" name="payment_method" value="QRIS" checked>
                                <span class="radio-card-body d-flex align-items-center justify-content-between gap-2">
                                    <span>
                                        <span class="fw-bold d-block small">QRIS / E-Wallet Instan</span>
                                        <span class="text-muted" style="font-size: 0.72rem;">GoPay, OVO, Dana, ShopeePay, BCA</span>
                                    </span>
                                    <i class="bi bi-qr-code-scan fs-5 text-brand"></i>
                                </span>
                            </label>

                            <label class="radio-card">
                                <input type="radio" name="payment_method" value="TUNAI">
                                <span class="radio-card-body d-flex align-items-center justify-content-between gap-2">
                                    <span>
                                        <span class="fw-bold d-block small">Bayar Tunai di Kasir</span>
                                        <span class="text-muted" style="font-size: 0.72rem;">Bayar langsung di kasir resto saat ambil makanan</span>
                                    </span>
                                    <i class="bi bi-cash-stack fs-5 text-muted"></i>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="total-summary-box mb-3">
                        <div>
                            <div class="small text-muted" style="font-size: 0.72rem;">Total Pembayaran</div>
                            <div class="fs-4 fw-bold text-brand" data-cart-total>Rp 0</div>
                        </div>
                        <span class="badge bg-white text-dark border fw-semibold" data-cart-total-items>0 Menu</span>
                    </div>

                    <button type="button" class="btn btn-brand w-100 py-2.5 fw-bold rounded-3" data-checkout-submit>
                        <span>Konfirmasi Pesanan Sekarang</span>
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                    <p class="text-center text-muted mt-2 mb-0" style="font-size: 0.7rem;">
                        <i class="bi bi-lock"></i> Transaksi Terenkripsi &amp; Terintegrasi dengan Akun Sekolah
                    </p>
                </aside>
            </div>
        </div>
    </div>

    {{-- Dynamic QRIS Payment Modal --}}
    <div class="modal fade" id="qrisModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h2 class="modal-title h5 fw-bold mb-0" id="qrisModalLabel">Pembayaran QRIS Dinamis</h2>
                            <span class="badge-soft-warning">Menunggu Pembayaran</span>
                        </div>
                        <p class="text-muted small mb-0">Scan untuk menyelesaikan pesanan di Resto Smarsto</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="qris-amount-box mb-3">
                        <div>
                            <div class="small text-muted fw-semibold" style="font-size: 0.68rem;">TOTAL TAGIHAN</div>
                            <div class="fs-4 fw-bold text-brand" data-qris-amount>Rp 0</div>
                            <div class="small text-muted" data-qris-order-number>ID: #SM-...</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted" style="font-size: 0.68rem;">Batas Waktu Bayar</div>
                            <span class="qris-timer-badge" data-qris-timer><i class="bi bi-stopwatch"></i> 05:00</span>
                        </div>
                    </div>

                    <div class="qris-frame text-center mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-danger small">QRIS</span>
                            <span class="small text-muted fw-semibold" style="font-size: 0.68rem;">GPN &bull; STANDAR NASIONAL</span>
                        </div>
                        <div class="qris-code-box mx-auto my-2">
                            <i class="bi bi-qr-code" style="font-size: 8.5rem; line-height: 1; color: #0f172a;"></i>
                        </div>
                        <div class="fw-bold small">Smarsto Resto Sekolah</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Mendukung: GoPay, OVO, Dana, ShopeePay, BCA, Mandiri &amp; Semua Mobile Banking</div>
                    </div>

                    <div class="qris-guide small text-muted mb-3">
                        <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle text-brand"></i> Petunjuk Pembayaran Cepat:</div>
                        <ol class="ps-3 mb-0">
                            <li>Buka aplikasi e-wallet atau mobile banking favoritmu di smartphone.</li>
                            <li>Pilih menu <strong>Scan QR / Bayar</strong> dan arahkan kamera ke kode QR di atas.</li>
                            <li>Pastikan nama merchant tertera <strong>Smarsto Resto Sekolah</strong> sesuai nominal tagihan lalu selesaikan pembayaran.</li>
                        </ol>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-brand flex-grow-1 fw-bold py-2 rounded-3" data-qris-confirm>
                            <i class="bi bi-check-circle"></i> Saya Sudah Membayar
                        </button>
                        <button type="button" class="btn btn-outline-secondary py-2 rounded-3" data-bs-dismiss="modal">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/member/cart.js') }}"></script>
@endpush
