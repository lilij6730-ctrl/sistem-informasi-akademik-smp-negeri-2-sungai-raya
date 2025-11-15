@extends('layouts.app')

@section('title', 'Pantau Nilai Anak')

@section('content')
    <section aria-labelledby="title-parent-grades" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-parent-grades" class="h3">Pantau Nilai Anak</h1>
        </header>

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3 mb-3" role="search" aria-label="Filter Nilai Anak">
                    <div class="col-md-4">
                        <label class="form-label" for="student_id">Pilih Anak</label>
                        <select id="student_id" name="student_id" class="form-select">
                            <option value="">Semua Anak</option>
                            @foreach ($children as $c)
                                <option value="{{ $c->id }}">{{ $c->user?->name }} ({{ $c->nisn }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label class="form-label" for="subject_id">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="gradesTable" class="table table-striped w-100" aria-describedby="title-parent-grades">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anak</th>
                                <th>Tahun Ajaran</th>
                                <th>Mata Pelajaran</th>
                                <th>Jenis</th>
                                <th>Nilai</th>
                                <th>Guru</th>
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
                    url: '{{ route('parent.grades') }}',
                    data: function(d) {
                        d.student_id = $('#student_id').val();
                        d.academic_year_id = $('#academic_year_id').val();
                        d.subject_id = $('#subject_id').val();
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
                        data: 'student',
                        name: 'student',
                        orderable: false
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
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'score',
                        name: 'score'
                    },
                    {
                        data: 'teacher',
                        name: 'teacher',
                        orderable: false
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
