@extends('layouts.app')

@section('title', 'Ubah Nilai')

@section('content')
    <section class="container-fluid" aria-labelledby="title-edit-grade">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-edit-grade" class="h3">Ubah Nilai</h1>
            <a href="{{ route('teacher.grades.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <article class="card">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Siswa</dt>
                    <dd class="col-sm-9">{{ $grade->student?->user?->name }}</dd>
                    <dt class="col-sm-3">Mata Pelajaran</dt>
                    <dd class="col-sm-9">{{ $grade->subject?->name }}</dd>
                    <dt class="col-sm-3">Jenis</dt>
                    <dd class="col-sm-9">{{ $grade->type }}</dd>
                </dl>
                <form method="POST" action="{{ route('teacher.grades.update', $grade) }}" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="score" class="form-label">Nilai</label>
                            <input type="number" step="0.01" min="0" max="100" id="score" name="score"
                                value="{{ old('score', $grade->score) }}"
                                class="form-control @error('score') is-invalid @enderror" required />
                            @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                        <a href="{{ route('teacher.grades.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </article>
    </section>
@endsection
