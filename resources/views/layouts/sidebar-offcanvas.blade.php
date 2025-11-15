@php
    $user = auth()->user();
@endphp

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarOffcanvas"
    aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="pt-2 pb-4" role="navigation">
            @include('layouts.sidebar-menu')
        </nav>
    </div>
</div>
