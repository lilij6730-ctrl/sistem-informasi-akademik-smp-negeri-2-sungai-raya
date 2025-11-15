@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="container-fluid">
        <header class="mb-4">
            <h1 class="h4">Dashboard Admin</h1>
            <p class="text-muted">Kelola data pengguna dan akademik sekolah.</p>
        </header>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-people display-6 text-primary"></i>
                        <div>
                            <h2 class="h6 mb-1">Manajemen Pengguna</h2>
                            <a href="{{ route('admin.users') }}" class="stretched-link">Buka</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-calendar3 display-6 text-success"></i>
                        <div>
                            <h2 class="h6 mb-1">Tahun Ajaran</h2>
                            <a href="{{ route('admin.academic-years.index') }}" class="stretched-link">Buka</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-journal-text display-6 text-warning"></i>
                        <div>
                            <h2 class="h6 mb-1">Mata Pelajaran</h2>
                            <a href="{{ route('admin.subjects.index') }}" class="stretched-link">Buka</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-door-open display-6 text-info"></i>
                        <div>
                            <h2 class="h6 mb-1">Kelas</h2>
                            <a href="{{ route('admin.classrooms.index') }}" class="stretched-link">Buka</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
