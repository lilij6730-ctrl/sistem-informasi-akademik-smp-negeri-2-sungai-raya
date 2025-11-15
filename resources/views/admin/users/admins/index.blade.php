@extends('layouts.app')

@section('title', 'Kelola Admin')

@push('css')
    <link href="{{ asset('assets/vendor/datatables.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <section aria-labelledby="title-admins" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-admins" class="h3">Kelola Akun Admin</h1>
            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Admin</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="adminsTable" class="table table-striped w-100" aria-describedby="title-admins">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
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
            $('#adminsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.admins.index') }}',
                language: {
                    url: '{{ asset('assets/vendor/id.json') }}'
                },
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'username',
                        name: 'username'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [0, 'asc']
                ],
                responsive: true,
            });
        });
    </script>
@endpush
