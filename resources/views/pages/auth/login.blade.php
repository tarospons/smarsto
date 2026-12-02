<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Akun — Smarsto</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/smarsto-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/auth.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-card">
            <a href="{{ route('home') }}" class="auth-logo-circle" title="Kembali ke Beranda">
                <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" width="38" height="38">
            </a>

            <h1 class="auth-title">Smarsto Canteen</h1>
            <p class="auth-subtitle">Sistem Pemesanan &amp; Antrean Kantin Sekolah Pintar</p>

            <div class="auth-tabs" role="tablist">
                <a href="{{ route('login') }}" class="auth-tab active">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk Akun</span>
                </a>
                <a href="{{ route('register') }}" class="auth-tab">
                    <i class="bi bi-person-plus"></i>
                    <span>Daftar Baru</span>
                </a>
            </div>

            @include('partials.flash-message')

            <form action="{{ route('login') }}" method="POST" class="auth-form" novalidate>
                @csrf
                @if (! empty($redirect))
                    <input type="hidden" name="redirect" value="{{ $redirect }}">
                @endif

                <div class="auth-field">
                    <label for="identifier" class="auth-label">NISN / NIP / ID Kasir</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('identifier')])>
                        <i class="bi bi-person-vcard"></i>
                        <input
                            id="identifier"
                            type="text"
                            name="identifier"
                            value="{{ old('identifier') }}"
                            placeholder="Masukkan NISN/NIP atau ID Kasir"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                    @error('identifier')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <label for="password" class="auth-label mb-0">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="auth-link">Lupa Sandi?</a>
                    </div>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('password')])>
                        <i class="bi bi-lock"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="auth-toggle-password" data-toggle-password="password" aria-label="Tampilkan sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">
                    <span>Masuk ke Smarsto</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="auth-footer">
                <span class="auth-pill">
                    <span class="auth-pill-dot"></span>
                    Sistem Pemesanan Cepat &amp; Bebas Antre
                </span>
                <p class="auth-caption">
                    Mengurangi antrean kantin sekolah, nikmati jam istirahat lebih efisien.<br>
                    &copy; {{ now()->year }} Smarsto. Hak Cipta Dilindungi.
                </p>
                <a href="{{ route('home') }}" class="auth-back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda Menu
                </a>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>
