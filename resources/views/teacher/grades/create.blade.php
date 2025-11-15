@extends('layouts.app')

@section('title', 'Input Nilai')

@section('content')
    <section class="container-fluid" aria-labelledby="title-create-grade">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-create-grade" class="h3">Input Nilai Siswa</h1>
            <a href="{{ route('teacher.grades.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <article class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('teacher.grades.store') }}" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                            <select class="form-select @error('academic_year_id') is-invalid @enderror"
                                id="academic_year_id" name="academic_year_id" required>
                                <option value="">Pilih...</option>
                                @foreach ($years as $y)
                                    <option value="{{ $y->id }}"
                                        {{ old('academic_year_id', $activeYear->id ?? '') == $y->id ? 'selected' : '' }}>
                                        {{ $y->year }} - {{ $y->semester }}</option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="subject_id" class="form-label">Mata Pelajaran</label>
                            <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id"
                                name="subject_id" required>
                                <option value="">Pilih...</option>
                                @foreach ($subjects as $s)
                                    <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="student_id" class="form-label">Siswa</label>
                            <select class="form-select @error('student_id') is-invalid @enderror" id="student_id"
                                name="student_id" required>
                                <option value="">Pilih...</option>
                                @foreach ($classrooms as $c)
                                    <optgroup label="{{ $c->name }}">
                                        @foreach ($c->students as $st)
                                            <option value="{{ $st->id }}"
                                                {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                                {{ $st->user?->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="type" class="form-label">Jenis Nilai</label>
                            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror"
                                required>
                                <option value="">Pilih...</option>
                                @foreach (['Tugas', 'Ulangan Harian', 'UTS', 'UAS'] as $t)
                                    <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>
                                        {{ $t }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="score" class="form-label">Nilai</label>
                            <input type="number" step="0.01" min="0" max="100" id="score" name="score"
                                value="{{ old('score') }}" class="form-control @error('score') is-invalid @enderror"
                                required />
                            @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('teacher.grades.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </article>
    </section>
@endsection
