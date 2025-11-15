@extends('layouts.app')

@section('title', 'Ubah Tahun Ajaran')

@section('content')
    <section class="container-fluid" aria-labelledby="title-edit-academic-year">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-edit-academic-year" class="h3">Ubah Tahun Ajaran</h1>
            <a href="{{ route('admin.academic-years.index') }}" class="btn btn-outline-secondary"><i
                    class="bi bi-arrow-left"></i> Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.academic-years.update', $academicYear) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <fieldset>
                        <legend class="visually-hidden">Form Tahun Ajaran</legend>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="year" class="form-label">Tahun Ajaran</label>
                                <input type="text" id="year" name="year"
                                    class="form-control @error('year') is-invalid @enderror" placeholder="Contoh: 2025/2026"
                                    value="{{ old('year', $academicYear->year) }}" required>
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
                                    <option value="Ganjil" @selected(old('semester', $academicYear->semester) === 'Ganjil')>Ganjil</option>
                                    <option value="Genap" @selected(old('semester', $academicYear->semester) === 'Genap')>Genap</option>
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="is_active"
                                        name="is_active" @checked(old('is_active', $academicYear->is_active))>
                                    <label class="form-check-label" for="is_active">
                                        Jadikan Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                        <a href="{{ route('admin.academic-years.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
