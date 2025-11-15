@extends('layouts.app')

@section('title', 'Input Absensi')

@section('content')
    <section class="container-fluid" aria-labelledby="title-create-attendance">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-create-attendance" class="h3">Input Absensi</h1>
            <a href="{{ route('teacher.attendance.index') }}" class="btn btn-outline-secondary"><i
                    class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <article class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                <form method="GET" action="{{ route('teacher.attendance.create') }}" class="row g-3 mb-4" role="search">
                    <div class="col-md-6">
                        <label for="schedule_id" class="form-label">Jadwal</label>
                        <select class="form-select" id="schedule_id" name="schedule_id" required>
                            <option value="">Pilih...</option>
                            @foreach ($schedules as $sc)
                                <option value="{{ $sc->id }}" {{ (int) $scheduleId === $sc->id ? 'selected' : '' }}>
                                    {{ $sc->classroom?->name }} - {{ $sc->subject?->name }}
                                    ({{ $sc->day_of_week }},
                                    {{ substr($sc->start_time, 0, 5) }}-{{ substr($sc->end_time, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="date" class="form-label">Tanggal</label>
                        <input type="date" id="date" name="date" value="{{ $date }}"
                            class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Tampilkan</button>
                    </div>
                </form>

                @if ($scheduleId)
                    <form method="POST" action="{{ route('teacher.attendance.store') }}" novalidate>
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $scheduleId }}">
                        <input type="hidden" name="date" value="{{ $date }}">

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 40%">Siswa</th>
                                        <th>Hadir</th>
                                        <th>Sakit</th>
                                        <th>Izin</th>
                                        <th>Alfa</th>
                                        <th style="width: 25%">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($students as $idx => $s)
                                        @php $val = $attendanceMap[$s['id']] ?? null; @endphp
                                        <tr>
                                            <td>{{ $s['name'] }}</td>
                                            @foreach (['Hadir', 'Sakit', 'Izin', 'Alfa'] as $st)
                                                <td class="text-center">
                                                    <input type="radio" class="form-check-input"
                                                        id="st-{{ $idx }}-{{ $st }}"
                                                        name="attendances[{{ $idx }}][status]"
                                                        value="{{ $st }}"
                                                        {{ ($val['status'] ?? '') === $st ? 'checked' : '' }} required>
                                                </td>
                                            @endforeach
                                            <td>
                                                <input type="hidden" name="attendances[{{ $idx }}][student_id]"
                                                    value="{{ $s['id'] }}">
                                                <input type="text" name="attendances[{{ $idx }}][notes]"
                                                    class="form-control" value="{{ $val['notes'] ?? '' }}" maxlength="500"
                                                    placeholder="Opsional">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Tidak ada siswa untuk
                                                ditampilkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                            <a href="{{ route('teacher.attendance.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                @else
                    <p class="text-muted mb-0">Pilih jadwal dan tanggal untuk mulai mencatat kehadiran.</p>
                @endif
            </div>
        </article>
    </section>
@endsection
