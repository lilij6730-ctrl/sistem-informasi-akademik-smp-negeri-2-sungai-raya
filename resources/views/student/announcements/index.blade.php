@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <section aria-labelledby="title-student-announcements" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-student-announcements" class="h3">Pengumuman</h1>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <article class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3 mb-3" role="search" aria-label="Filter Pengumuman">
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
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" id="btnFilter" class="btn btn-primary me-2"><i class="bi bi-funnel"></i>
                            Terapkan</button>
                        <button type="button" id="btnReset" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="announcementsTable" class="table table-striped w-100"
                        aria-describedby="title-student-announcements">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Target</th>
                                <th>Kelas</th>
                                <th>Tahun Ajaran</th>
                                <th>Diterbitkan</th>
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
            const table = $('#announcementsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('student.announcements') }}',
                    data: function(d) {
                        d.academic_year_id = $('#academic_year_id').val();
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
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'target_role',
                        name: 'target_role',
                        orderable: false
                    },
                    {
                        data: 'classroom',
                        name: 'classroom',
                        orderable: false
                    },
                    {
                        data: 'academic_year',
                        name: 'academic_year',
                        orderable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [5, 'desc']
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
