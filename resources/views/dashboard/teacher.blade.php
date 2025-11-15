@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
    <section class="container-fluid">
        <header class="mb-4">
            <h1 class="h4">Dashboard Guru</h1>
            <p class="text-muted">Kelola nilai, absensi, dan pengumuman kelas Anda.</p>
        </header>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-pencil-square display-6 text-primary"></i>
                        <div>
                            <h2 class="h6 mb-1">Input Nilai</h2>
                            <a href="{{ route('teacher.grades.index') }}" class="stretched-link">Mulai</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-collection display-6 text-success"></i>
                        <div>
                            <h2 class="h6 mb-1">Rekap Nilai</h2>
                            <a href="{{ route('teacher.grades.recap') }}" class="stretched-link">Lihat</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-clipboard-check display-6 text-warning"></i>
                        <div>
                            <h2 class="h6 mb-1">Absensi</h2>
                            <a href="{{ route('teacher.attendance.index') }}" class="stretched-link">Catat</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-megaphone display-6 text-info"></i>
                        <div>
                            <h2 class="h6 mb-1">Pengumuman</h2>
                            <a href="{{ route('teacher.announcements.index') }}" class="stretched-link">Kelola</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
