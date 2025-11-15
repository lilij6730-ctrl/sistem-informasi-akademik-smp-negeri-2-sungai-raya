@extends('layouts.app')

@section('title', 'Pantau Absensi Anak')

@section('content')
    <section aria-labelledby="title-parent-attendance" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-parent-attendance" class="h3">Pantau Absensi Anak</h1>
        </header>

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3 mb-3" role="search" aria-label="Filter Absensi Anak">
                    <div class="col-md-3">
                        <label class="form-label" for="student_id">Pilih Anak</label>
                        <select id="student_id" name="student_id" class="form-select">
                            <option value="">Semua Anak</option>
                            @foreach ($children as $c)
                                <option value="{{ $c->id }}">{{ $c->user?->name }} ({{ $c->nisn }})</option>
                            @endforeach
                        </select>
                    </div>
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
                    <div class="col-md-3">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date_from">Dari Tanggal</label>
                        <input type="date" id="date_from" name="date_from" class="form-control" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date_to">Sampai Tanggal</label>
                        <input type="date" id="date_to" name="date_to" class="form-control" />
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-striped w-100"
                        aria-describedby="title-parent-attendance">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Anak</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Tahun Ajaran</th>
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
                    url: '{{ route('parent.attendance') }}',
                    data: function(d) {
                        d.student_id = $('#student_id').val();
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
                        data: 'student',
                        name: 'student',
                        orderable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'notes',
                        name: 'notes'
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
                        data: 'academic_year',
                        name: 'academic_year',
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
