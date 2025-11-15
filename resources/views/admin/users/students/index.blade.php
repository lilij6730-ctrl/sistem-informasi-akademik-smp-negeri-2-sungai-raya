@extends('layouts.app')

@section('title', 'Kelola Siswa')

@push('css')
    <link href="{{ asset('assets/vendor/datatables.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <section aria-labelledby="title-students" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-students" class="h3">Kelola Akun Siswa</h1>
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah
                Siswa</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="studentsTable" class="table table-striped w-100" aria-describedby="title-students">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>NISN</th>
                                <th>Orang Tua</th>
                                <th>Status</th>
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
            $('#studentsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.students.index') }}',
                language: {
                    url: '{{ asset('assets/vendor/id.json') }}'
                },
                columns: [{
                        data: 'name',
                        name: 'name',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'username',
                        name: 'username',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'nisn',
                        name: 'nisn'
                    },
                    {
                        data: 'parent_name',
                        name: 'parent_name',
                        defaultContent: '-',
                        orderable: false,
                        searchable: true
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
                order: [
                    [2, 'asc']
                ],
                responsive: true,
            });
        });
    </script>
@endpush
