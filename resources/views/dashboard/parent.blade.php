@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
<section class="container-fluid">
    <header class="mb-4">
        <h1 class="h4">Dashboard Orang Tua</h1>
        <p class="text-muted">Pantau nilai dan absensi anak Anda.</p>
    </header>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-graph-up display-6 text-primary"></i>
                    <div>
                        <h2 class="h6 mb-1">Nilai Anak</h2>
                        <a href="{{ route('parent.grades') }}" class="stretched-link">Lihat</a>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-clipboard display-6 text-success"></i>
                    <div>
                        <h2 class="h6 mb-1">Absensi Anak</h2>
                        <a href="{{ route('parent.attendance') }}" class="stretched-link">Lihat</a>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-megaphone display-6 text-warning"></i>
                    <div>
                        <h2 class="h6 mb-1">Pengumuman</h2>
                        <a href="{{ route('parent.announcements') }}" class="stretched-link">Buka</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
