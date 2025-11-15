@extends('layouts.app')

@section('title', 'Kelas')

@section('content')
    <section aria-labelledby="title-classrooms" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-classrooms" class="h3">Kelola Kelas</h1>
            <a href="{{ route('admin.classrooms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>
                Tambah</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="classroomsTable" class="table table-striped w-100" aria-describedby="title-classrooms">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Nama Kelas</th>
                                <th>Wali Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        $(function() {
            const table = $('#classroomsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.classrooms.index') }}',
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
                        data: 'academic_year',
                        name: 'academic_year',
                        orderable: false,
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'homeroom_teacher',
                        name: 'homeroom_teacher',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [2, 'asc']
                ],
                responsive: true,
                pageLength: 10,
                lengthChange: true,
            });

            $(document).on('submit', 'form[data-confirm], button[data-confirm]', function(e) {
                const msg = $(this).data('confirm');
                if (msg && !confirm(msg)) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
