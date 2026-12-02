<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Member — Smarsto</title>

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
                <a href="{{ route('login') }}" class="auth-tab">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk Akun</span>
                </a>
                <a href="{{ route('register') }}" class="auth-tab active">
                    <i class="bi bi-person-plus"></i>
                    <span>Daftar Baru</span>
                </a>
            </div>

            <form action="{{ route('register') }}" method="POST" class="auth-form" novalidate>
                @csrf

                <div class="auth-field">
                    <label for="full_name" class="auth-label">Nama Lengkap</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('full_name')])>
                        <i class="bi bi-person"></i>
                        <input
                            id="full_name"
                            type="text"
                            name="full_name"
                            value="{{ old('full_name') }}"
                            placeholder="Contoh: Budi Santoso"
                            required
                            autofocus
                        >
                    </div>
                    @error('full_name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="auth-field">
                            <label for="identifier" class="auth-label">NISN / NIP</label>
                            <div @class(['auth-input-group', 'is-invalid' => $errors->has('identifier')])>
                                <i class="bi bi-hash"></i>
                                <input
                                    id="identifier"
                                    type="text"
                                    name="identifier"
                                    value="{{ old('identifier') }}"
                                    placeholder="Masukkan NISN/NIP"
                                    required
                                >
                            </div>
                            @error('identifier')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="auth-field">
                            <label for="department_or_class" class="auth-label">Kelas / Unit</label>
                            <div @class(['auth-input-group', 'is-invalid' => $errors->has('department_or_class')])>
                                <i class="bi bi-mortarboard"></i>
                                <input
                                    id="department_or_class"
                                    type="text"
                                    name="department_or_class"
                                    value="{{ old('department_or_class') }}"
                                    placeholder="XII RPL 2"
                                    required
                                >
                            </div>
                            @error('department_or_class')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="member_type" class="auth-label">Status Member Sekolah</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('member_type')])>
                        <i class="bi bi-person-badge"></i>
                        <select id="member_type" name="member_type" required>
                            <option value="SISWA" @selected(old('member_type', 'SISWA') === 'SISWA')>Siswa</option>
                            <option value="GURU" @selected(old('member_type') === 'GURU')>Guru</option>
                            <option value="STAF" @selected(old('member_type') === 'STAF')>Staf / Tenaga Kependidikan</option>
                        </select>
                    </div>
                    @error('member_type')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password" class="auth-label">Buat Kata Sandi</label>
                    <div @class(['auth-input-group', 'is-invalid' => $errors->has('password')])>
                        <i class="bi bi-lock"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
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
                    <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi</label>
                    <div class="auth-input-group">
                        <i class="bi bi-patch-check"></i>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ketik ulang sandi"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <span>Buat Akun Sekarang</span>
                    <i class="bi bi-check-circle"></i>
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
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>
