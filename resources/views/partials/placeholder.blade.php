@extends('layouts.app')

@section('title', $title ?? 'Dalam Pengembangan')

@section('content')
    <section class="container py-5">
        <header class="text-center mb-4">
            <h1 class="h4">{{ $title ?? 'Fitur Dalam Pengembangan' }}</h1>
            <p class="text-muted">Halaman ini masih berupa placeholder. Fungsionalitas akan segera hadir.</p>
        </header>
        <article class="card shadow-sm">
            <div class="card-body text-center">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Placeholder" style="max-width: 180px;"
                    class="mb-3 opacity-75">
                <p class="mb-0">Sementara ini, Anda dapat kembali ke dashboard atau menjelajah menu lainnya.</p>
            </div>
            <footer class="card-footer bg-white text-center">
                <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house"></i> Kembali ke Beranda</a>
            </footer>
        </article>
    </section>
@endsection
