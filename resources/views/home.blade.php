@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="container py-5">
        <header class="mb-4">
            <h1 class="h3">Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}</h1>
            <p class="text-muted mb-0">Anda berhasil masuk ke Sistem Informasi Akademik.</p>
        </header>

        <article class="card shadow-sm">
            <div class="card-body">
                <p class="mb-0">Gunakan menu di samping untuk mulai mengelola data.</p>
            </div>
            <footer class="card-footer bg-white">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </footer>
        </article>
    </section>
@endsection
