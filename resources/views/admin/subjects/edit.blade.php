@extends('layouts.app')

@section('title', 'Ubah Mata Pelajaran')

@section('content')
    <section class="container-fluid" aria-labelledby="title-edit-subject">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-edit-subject" class="h3">Ubah Mata Pelajaran</h1>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.subjects.update', $subject) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <fieldset>
                        <legend class="visually-hidden">Form Mata Pelajaran</legend>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label for="code" class="form-label">Kode</label>
                                <input type="text" id="code" name="code"
                                    class="form-control @error('code') is-invalid @enderror" placeholder="Misal: MAT"
                                    value="{{ old('code', $subject->code) }}" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="name" class="form-label">Nama Mata Pelajaran</label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Misal: Matematika"
                                    value="{{ old('name', $subject->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
