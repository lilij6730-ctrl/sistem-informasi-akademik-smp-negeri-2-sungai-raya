@extends('layouts.app')

@section('title', 'Catat Kehadiran')

@section('content')
    <section aria-labelledby="title-attendance" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-attendance" class="h3">Catat Kehadiran Siswa</h1>
            <a href="{{ route('teacher.attendance.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Input
                Absensi</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3 mb-3" role="search">
                    <div class="col-md-4">
                        <label class="form-label" for="schedule_id">Jadwal</label>
                        <select id="schedule_id" name="schedule_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($schedules as $sc)
                                <option value="{{ $sc->id }}">{{ $sc->classroom?->name }} - {{ $sc->subject?->name }}
                                    ({{ $sc->day_of_week }},
                                    {{ substr($sc->start_time, 0, 5) }}-{{ substr($sc->end_time, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="date">Tanggal</label>
                        <input type="date" id="date" name="date" class="form-control"
                            value="{{ now()->toDateString() }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary me-2"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-striped w-100" aria-describedby="title-attendance">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Siswa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </article>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        $(function() {
            const table = $('#attendanceTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('teacher.attendance.index') }}',
                    data: function(d) {
                        d.schedule_id = $('#schedule_id').val();
                        d.date = $('#date').val();
                    }
                },
                language: {
                    url: '{{ asset('assets/vendor/id.json') }}'
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'classroom',
                        name: 'classroom',
                        orderable: false
                    },
                    {
                        data: 'subject',
                        name: 'subject',
                        orderable: false
                    },
                    {
                        data: 'student',
                        name: 'student',
                        orderable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [],
                responsive: true,
            });

            $('#btnFilter').on('click', function() {
                table.ajax.reload();
            });
            $('#btnReset').on('click', function() {
                $('#filterForm')[0].reset();
                table.ajax.reload();
            });
        });
    </script>
@endpush
