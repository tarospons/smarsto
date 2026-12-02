<footer class="app-footer">
    <div class="container-xxl d-flex flex-column flex-md-row align-items-center gap-3">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('assets/img/logo/smarsto-logo.png') }}" alt="Logo Smarsto" class="brand-logo" width="40" height="40">
            <span class="brand-name footer-brand-name">Smarsto</span>
        </a>

        <p class="footer-copyright mb-0 mx-md-auto">
            &copy; {{ now()->year }} Smarsto School Culinary Platform. Sistem Pemesanan Resto Cerdas &amp; Sehat.
        </p>
    </div>
</footer>
