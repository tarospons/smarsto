<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pemulihan Kata Sandi — Smarsto</title>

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
        <section class="auth-card auth-card-recovery">
            <div class="d-flex flex-column align-items-center mb-2">
                <a href="{{ route('home') }}" class="auth-logo-square" title="Kembali ke Beranda">
                    <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" width="38" height="38">
                </a>

                <span class="auth-pill">
                    <span class="auth-pill-dot"></span>
                    Smarsto Authentication Portal
                </span>
            </div>

            <h1 class="auth-title">Pemulihan Kata Sandi</h1>
            <p class="auth-subtitle">
                Perbarui kata sandi akun Smarsto Anda secara langsung dengan memverifikasi data identitas sekolah.
            </p>

            @include('partials.flash-message')

            <form action="{{ route('password.update') }}" method="POST" class="auth-form" novalidate>
                @csrf

                <div class="auth-field">
                    <label for="identifier" class="auth-label">NISN / NIP Terdaftar</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('identifier')])>
                        <i class="bi bi-person-vcard"></i>
                        <input
                            id="identifier"
                            type="text"
                            name="identifier"
                            value="{{ old('identifier') }}"
                            placeholder="Contoh: 0071234567"
                            required
                            autofocus
                        >
                    </div>
                    @error('identifier')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="department_or_class" class="auth-label">Verifikasi Kelas / Unit Terdaftar</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('department_or_class')])>
                        <i class="bi bi-mortarboard"></i>
                        <input
                            id="department_or_class"
                            type="text"
                            name="department_or_class"
                            value="{{ old('department_or_class') }}"
                            placeholder="Contoh: Kelas XII RPL 2"
                            required
                        >
                    </div>
                    @error('department_or_class')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password" class="auth-label">Kata Sandi Baru</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('password')])>
                        <i class="bi bi-lock"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter unik"
                            autocomplete="new-password"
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

                <div class="auth-field">
                    <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi Baru</label>
                    <div class="auth-input-group">
                        <i class="bi bi-arrow-repeat"></i>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi baru"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <span>Simpan Kata Sandi Baru</span>
                    <i class="bi bi-check-circle"></i>
                </button>
            </form>

            <div class="auth-footer">
                <a href="{{ route('login') }}" class="auth-back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Halaman Masuk
                </a>
                <p class="auth-caption mt-3 mb-0">
                    &copy; {{ now()->year }} Smarsto Canteen &bull; Sistem Pemesanan &amp; Antrean Kantin Sekolah Pintar
                </p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>
