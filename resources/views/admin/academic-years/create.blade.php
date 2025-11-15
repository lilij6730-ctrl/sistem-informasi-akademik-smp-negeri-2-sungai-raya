@extends('layouts.app')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
    <section class="container-fluid" aria-labelledby="title-create-academic-year">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-create-academic-year" class="h3">Tambah Tahun Ajaran</h1>
            <a href="{{ route('admin.academic-years.index') }}" class="btn btn-outline-secondary"><i
                    class="bi bi-arrow-left"></i> Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.academic-years.store') }}" method="POST" novalidate>
                    @csrf
                    <fieldset>
                        <legend class="visually-hidden">Form Tahun Ajaran</legend>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="year" class="form-label">Tahun Ajaran</label>
                                <input type="text" id="year" name="year"
                                    class="form-control @error('year') is-invalid @enderror" placeholder="Contoh: 2025/2026"
                                    value="{{ old('year') }}" required>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Gunakan format 4 digit/4 digit, misal 2025/2026.</div>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="semester" class="form-label">Semester</label>
                                <select id="semester" name="semester"
                                    class="form-select @error('semester') is-invalid @enderror" required>
                                    <option value="">Pilih</option>
                                    <option value="Ganjil" @selected(old('semester') === 'Ganjil')>Ganjil</option>
                                    <option value="Genap" @selected(old('semester') === 'Genap')>Genap</option>
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="is_active"
                                        name="is_active" @checked(old('is_active', false))>
                                    <label class="form-check-label" for="is_active">
                                        Jadikan Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('admin.academic-years.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
