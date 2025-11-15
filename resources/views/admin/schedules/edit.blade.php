@extends('layouts.app')

@section('title', 'Ubah Jadwal')

@section('content')
    <section class="container-fluid" aria-labelledby="title-edit-schedule">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-edit-schedule" class="h3">Ubah Jadwal Pelajaran</h1>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <fieldset>
                        <legend class="visually-hidden">Form Jadwal</legend>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                                <select id="academic_year_id" name="academic_year_id"
                                    class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                    @foreach ($years as $y)
                                        <option value="{{ $y->id }}" @selected(old('academic_year_id', $schedule->academic_year_id) == $y->id)>{{ $y->year }}
                                            - {{ $y->semester }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="classroom_id" class="form-label">Kelas</label>
                                <select id="classroom_id" name="classroom_id"
                                    class="form-select @error('classroom_id') is-invalid @enderror" required>
                                    @foreach ($classrooms as $c)
                                        <option value="{{ $c->id }}" @selected(old('classroom_id', $schedule->classroom_id) == $c->id)>{{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('classroom_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                                <select id="subject_id" name="subject_id"
                                    class="form-select @error('subject_id') is-invalid @enderror" required>
                                    @foreach ($subjects as $s)
                                        <option value="{{ $s->id }}" @selected(old('subject_id', $schedule->subject_id) == $s->id)>
                                            {{ $s->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="teacher_id" class="form-label">Guru Pengampu</label>
                                <select id="teacher_id" name="teacher_id"
                                    class="form-select @error('teacher_id') is-invalid @enderror" required>
                                    @foreach ($teachers as $t)
                                        <option value="{{ $t->id }}" @selected(old('teacher_id', $schedule->teacher_id) == $t->id)>
                                            {{ $t->user?->name }} - {{ $t->nip }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="day_of_week" class="form-label">Hari</label>
                                <select id="day_of_week" name="day_of_week"
                                    class="form-select @error('day_of_week') is-invalid @enderror" required>
                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                                        <option value="{{ $day }}" @selected(old('day_of_week', $schedule->day_of_week) == $day)>
                                            {{ $day }}</option>
                                    @endforeach
                                </select>
                                @error('day_of_week')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="start_time" class="form-label">Jam Mulai</label>
                                <input type="time" id="start_time" name="start_time"
                                    value="{{ old('start_time', $schedule->start_time) }}"
                                    class="form-control @error('start_time') is-invalid @enderror" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="end_time" class="form-label">Jam Selesai</label>
                                <input type="time" id="end_time" name="end_time"
                                    value="{{ old('end_time', $schedule->end_time) }}"
                                    class="form-control @error('end_time') is-invalid @enderror" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
