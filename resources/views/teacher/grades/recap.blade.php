@extends('layouts.app')

@section('title', 'Rekap Nilai')

@section('content')
    <section aria-labelledby="title-recap" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-recap" class="h3">Rekap Nilai</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('teacher.grades.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </header>

        <article class="card">
            <div class="card-body">
                @include('teacher.grades.partials.recap_help')
                <form id="filterForm" class="row g-3 mb-3" role="search">
                    <div class="col-md-3">
                        <label class="form-label" for="academic_year_id">Tahun Ajaran</label>
                        <select id="academic_year_id" name="academic_year_id" class="form-select" required>
                            @foreach ($years as $y)
                                <option value="{{ $y->id }}"
                                    {{ $activeYear && $activeYear->id === $y->id ? 'selected' : '' }}>
                                    {{ $y->year }} - {{ $y->semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="classroom_id">Kelas</label>
                        <select id="classroom_id" name="classroom_id" class="form-select" required></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="subject_id">Mata Pelajaran</label>
                        <select id="subject_id" name="subject_id" class="form-select" required></select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btnApply" class="btn btn-primary me-2">
                            <i class="bi bi-funnel"></i> Terapkan
                        </button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="recapTable" class="table table-striped w-100" aria-describedby="title-recap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Tugas</th>
                                <th>Ulangan Harian</th>
                                <th>UTS</th>
                                <th>UAS</th>
                                <th>Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </article>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        function fillSelect($el, rows, placeholder) {
            $el.empty();
            if (placeholder) $el.append(`<option value="">${placeholder}</option>`);
            rows.forEach(r => $el.append(`<option value="${r.id}">${r.name}</option>`));
        }

        $(function() {
            const $ay = $('#academic_year_id');
            const $classroom = $('#classroom_id');
            const $subject = $('#subject_id');

            async function loadClassrooms() {
                const ay = $ay.val();
                const res = await fetch(
                    `{{ route('teacher.grades.recap.classrooms') }}?academic_year_id=${ay}`);
                const data = await res.json();
                fillSelect($classroom, data);
            }
            async function loadSubjects() {
                const ay = $ay.val();
                const cls = $classroom.val() || '';
                const url =
                    `{{ route('teacher.grades.recap.subjects') }}?academic_year_id=${ay}&classroom_id=${cls}`;
                const res = await fetch(url);
                const data = await res.json();
                fillSelect($subject, data);
            }

            $ay.on('change', async () => {
                await loadClassrooms();
                await loadSubjects();
            });
            $classroom.on('change', loadSubjects);

            let table;
            (async function initOptions() {
                await loadClassrooms();
                await loadSubjects();
                table = $('#recapTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: true,
                    ajax: {
                        url: '{{ route('teacher.grades.recap.data') }}',
                        data: function(d) {
                            d.academic_year_id = $ay.val() || '';
                            d.classroom_id = $classroom.val() || '';
                            d.subject_id = $subject.val() || '';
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
                            data: 'nisn',
                            name: 'nisn'
                        },
                        {
                            data: 'student_name',
                            name: 'student_name'
                        },
                        {
                            data: 'tugas',
                            name: 'tugas',
                            orderable: false
                        },
                        {
                            data: 'ulhar',
                            name: 'ulhar',
                            orderable: false
                        },
                        {
                            data: 'uts',
                            name: 'uts',
                            orderable: false
                        },
                        {
                            data: 'uas',
                            name: 'uas',
                            orderable: false
                        },
                        {
                            data: 'rata2',
                            name: 'rata2'
                        },
                    ],
                    order: [],
                    responsive: true,
                });
            })();

            $('#btnApply').on('click', function() {
                if (table) table.ajax.reload();
            });
            $('#btnReset').on('click', async function() {
                @if ($activeYear)
                    $ay.val('{{ $activeYear->id }}');
                @endif
                await loadClassrooms();
                await loadSubjects();
                if (table) table.ajax.reload();
            });
        });
    </script>
@endpush
