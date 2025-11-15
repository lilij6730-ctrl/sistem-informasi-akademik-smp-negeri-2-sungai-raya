@extends('layouts.app')

@section('title', 'Pantau Nilai')

@section('content')
    <section aria-labelledby="title-monitoring-grades" class="container-fluid">
        <header class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h1 id="title-monitoring-grades" class="h3">Pantau Nilai</h1>
        </header>

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3" aria-label="Filter Nilai">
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
                        <label for="type" class="form-label">Jenis Penilaian</label>
                        <select id="type" name="type" class="form-select">
                            <option value="">Semua</option>
                            <option value="Tugas">Tugas</option>
                            <option value="Ulangan Harian">Ulangan Harian</option>
                            <option value="UTS">UTS</option>
                            <option value="UAS">UAS</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex gap-2 align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive mt-4">
                    <table id="gradesTable" class="table table-striped w-100" aria-describedby="title-monitoring-grades">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>NISN</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Tahun Ajaran</th>
                                <th>Jenis</th>
                                <th>Nilai</th>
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
            const table = $('#gradesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('admin.monitoring.grades') }}',
                    data: function(d) {
                        const formData = new FormData(document.getElementById('filterForm'));
                        formData.forEach((v, k) => d[k] = v);
                    }
                },
                language: {
                    url: '{{ asset('assets/vendor/id.json') }}'
                },
                columns: [{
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
                    {
                        data: 'type',
                        name: 'grades.type'
                    },
                    {
                        data: 'score',
                        name: 'grades.score'
                    },
                ],
                order: [
                    [0, 'asc']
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
