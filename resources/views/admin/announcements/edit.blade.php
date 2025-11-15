@extends('layouts.app')

@section('title', 'Ubah Pengumuman')

@section('content')
    <section class="container-fluid" aria-labelledby="title-edit-announcement">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-edit-announcement" class="h3">Ubah Pengumuman</h1>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary"><i
                    class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <fieldset>
                        <legend class="visually-hidden">Form Pengumuman</legend>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="title" class="form-label">Judul</label>
                                <input type="text" id="title" name="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Judul pengumuman"
                                    value="{{ old('title', $announcement->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="target_role" class="form-label">Target</label>
                                <select id="target_role" name="target_role"
                                    class="form-select @error('target_role') is-invalid @enderror" required>
                                    @php
                                        $targets = [
                                            \App\Models\Announcement::TARGET_ALL => 'Semua Pengguna',
                                            \App\Models\Announcement::TARGET_TEACHER => 'Guru',
                                            \App\Models\Announcement::TARGET_STUDENT => 'Siswa',
                                            \App\Models\Announcement::TARGET_PARENT => 'Orang Tua',
                                        ];
                                    @endphp
                                    @foreach ($targets as $value => $label)
                                        <option value="{{ $value }}" @selected(old('target_role', $announcement->target_role) === $value)>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('target_role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3">
                                <label for="academic_year_id" class="form-label">Tahun Ajaran (opsional)</label>
                                <select id="academic_year_id" name="academic_year_id"
                                    class="form-select @error('academic_year_id') is-invalid @enderror">
                                    <option value="">- Semua -</option>
                                    @foreach ($academicYears as $ay)
                                        <option value="{{ $ay->id }}" @selected(old('academic_year_id', $announcement->academic_year_id) == $ay->id)>
                                            {{ $ay->year }} ({{ $ay->semester }})
                                            {{ $ay->is_active ? ' - Aktif' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3">
                                <label for="classroom_id" class="form-label">Kelas (opsional)</label>
                                <select id="classroom_id" name="classroom_id"
                                    class="form-select @error('classroom_id') is-invalid @enderror">
                                    <option value="">- Semua -</option>
                                    @foreach ($classrooms as $c)
                                        <option value="{{ $c->id }}" @selected(old('classroom_id', $announcement->classroom_id) == $c->id)>
                                            {{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('classroom_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="content" class="form-label">Isi Pengumuman</label>
                                <textarea id="content" name="content" rows="8" class="form-control @error('content') is-invalid @enderror"
                                    placeholder="Tulis isi pengumuman..." required>{{ old('content', $announcement->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                        <a href="{{ route('admin.announcements.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
