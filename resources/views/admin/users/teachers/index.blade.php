@extends('layouts.app')

@section('title', 'Kelola Guru')

@push('css')
    <link href="{{ asset('assets/vendor/datatables.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <section aria-labelledby="title-teachers" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-teachers" class="h3">Kelola Akun Guru</h1>
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah
                Guru</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="teachersTable" class="table table-striped w-100" aria-describedby="title-teachers">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>NIP</th>
                                <th>Jenis Kelamin</th>
                                <th>No. HP</th>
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
            $('#teachersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.teachers.index') }}',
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
                        data: 'nip',
                        name: 'nip'
                    },
                    {
                        data: 'gender',
                        name: 'gender'
                    },
                    {
                        data: 'phone_number',
                        name: 'phone_number',
                        searchable: false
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
