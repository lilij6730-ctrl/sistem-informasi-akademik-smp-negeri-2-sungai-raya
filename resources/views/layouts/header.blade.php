<header class="navbar navbar-expand-lg bg-white border-bottom sticky-top" role="banner"
    style="backdrop-filter:saturate(180%) blur(6px);">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary me-2 d-lg-none" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <button class="btn btn-outline-secondary me-2 d-none d-lg-inline-flex btn-sidebar-toggle" type="button"
            aria-label="Kecilkan/perbesar sidebar" onclick="window.SIAKAD && window.SIAKAD.toggleSidebar()">
            <i class="bi bi-chevron-left icon-expanded"></i>
            <i class="bi bi-chevron-right icon-collapsed"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}" aria-label="Beranda">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" width="32" height="32">
            <strong>{{ config('app.name', 'SIAKAD SMPN 2 Sungai Raya') }}</strong>
        </a>

        <div class="d-flex align-items-center ms-auto">
            @auth
                <div class="me-3 small" aria-live="polite">
                    <span class="text-muted">Halo,</span>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span
                        class="badge text-bg-light border ms-1">{{ __(ucfirst(str_replace('_', ' ', auth()->user()->role))) }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0" aria-label="Form keluar">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Keluar</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>
