@extends('layouts.app')

@section('title', 'Lihat Absensi')

@section('content')
    <section aria-labelledby="title-student-attendance" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-student-attendance" class="h3">Rekap Absensi Saya</h1>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3 mb-3" role="search" aria-label="Filter Absensi">
                    <div class="col-md-3">
                        <label class="form-label" for="academic_year_id">Tahun Ajaran</label>
                        <select id="academic_year_id" name="academic_year_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($years as $y)
                                <option value="{{ $y->id }}"
                                    {{ $activeYear && $activeYear->id === $y->id ? 'selected' : '' }}>
                                    {{ $y->year }} - {{ $y->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="subject_id">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Dari Tanggal</label>
                        <input type="date" id="date_from" name="date_from" class="form-control" />
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Sampai Tanggal</label>
                        <input type="date" id="date_to" name="date_to" class="form-control" />
                    </div>
                    <div class="col-12 d-flex justify-content-end align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary me-2"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-striped w-100"
                        aria-describedby="title-student-attendance">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Tahun Ajaran</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Status</th>
                                <th>Keterangan</th>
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
                    url: '{{ route('student.attendance') }}',
                    data: function(d) {
                        d.academic_year_id = $('#academic_year_id').val();
                        d.subject_id = $('#subject_id').val();
                        d.status = $('#status').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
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
                        data: 'academic_year',
                        name: 'academic_year',
                        orderable: false
                    },
                    {
                        data: 'subject',
                        name: 'subject',
                        orderable: false
                    },
                    {
                        data: 'teacher',
                        name: 'teacher',
                        orderable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'notes',
                        name: 'notes',
                        orderable: false
                    },
                ],
                order: [
                    [1, 'desc']
                ],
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
