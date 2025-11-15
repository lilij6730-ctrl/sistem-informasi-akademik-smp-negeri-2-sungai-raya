@php
    $user = auth()->user();
@endphp

<aside class="bg-light border-end d-lg-block h-100" aria-label="Menu samping">
    <nav class="pt-3 pb-5" role="navigation">
        @include('layouts.sidebar-menu')
    </nav>
</aside>
