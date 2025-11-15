@extends('layouts.app')

@section('title', 'Pantau Absensi')

@section('content')
    <section aria-labelledby="title-monitoring-attendance" class="container-fluid">
        <header class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h1 id="title-monitoring-attendance" class="h3">Pantau Absensi</h1>
        </header>

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3" aria-label="Filter Absensi">
                    <div class="col-12 col-md-3">
                        <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                        <select id="academic_year_id" name="academic_year_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($academicYears as $ay)
                                <option value="{{ $ay->id }}">{{ $ay->year }} - {{ $ay->semester }}@if ($ay->is_active)
                                        (Aktif)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="classroom_id" class="form-label">Kelas</label>
                        <select id="classroom_id" name="classroom_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($classrooms as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="subject_id" class="form-label">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="teacher_id" class="form-label">Guru</label>
                        <select id="teacher_id" name="teacher_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($teachers as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                            <option value="Alfa">Alfa</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="date_from" class="form-label">Tanggal Mulai</label>
                        <input type="date" id="date_from" name="date_from" class="form-control" />
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="date_to" class="form-label">Tanggal Akhir</label>
                        <input type="date" id="date_to" name="date_to" class="form-control" />
                    </div>
                    <div class="col-12 d-flex gap-2 align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive mt-4">
                    <table id="attendanceTable" class="table table-striped w-100"
                        aria-describedby="title-monitoring-attendance">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Siswa</th>
                                <th>NISN</th>
                                <th>Kelas</th>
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
                    url: '{{ route('admin.monitoring.attendance') }}',
                    data: function(d) {
                        const formData = new FormData(document.getElementById('filterForm'));
                        formData.forEach((v, k) => d[k] = v);
                    }
                },
                language: {
                    url: '{{ asset('assets/vendor/id.json') }}'
                },
                columns: [{
                        data: 'date',
                        name: 'attendances.date'
                    },
                    {
                        data: 'status',
                        name: 'attendances.status'
                    },
                    {
                        data: 'notes',
                        name: 'attendances.notes',
                        orderable: false
                    },
                    {
                        data: 'student_name',
                        name: 'student_name',
                        orderable: false
                    },
                    {
                        data: 'nisn',
                        name: 'students.nisn'
                    },
                    {
                        data: 'classroom_name',
                        name: 'classroom_name'
                    },
                    {
                        data: 'subject_name',
                        name: 'subject_name'
                    },
                    {
                        data: 'teacher_name',
                        name: 'teacher_name'
                    },
                    {
                        data: 'academic_year',
                        name: 'academic_year',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [0, 'desc']
                ],
                responsive: true,
            });

            $('#btnFilter').on('click', () => table.ajax.reload());
            $('#btnReset').on('click', () => {
                document.getElementById('filterForm').reset();
                table.ajax.reload();
            });
        });
    </script>
@endpush
