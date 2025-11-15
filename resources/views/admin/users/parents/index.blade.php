@extends('layouts.app')

@section('title', 'Kelola Orang Tua')

@push('css')
    <link href="{{ asset('assets/vendor/datatables.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <section aria-labelledby="title-parents" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-parents" class="h3">Kelola Akun Orang Tua</h1>
            <a href="{{ route('admin.parents.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Orang
                Tua</a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="parentsTable" class="table table-striped w-100" aria-describedby="title-parents">
                        <thead>
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Username</th>
                                <th scope="col">No. HP</th>
                                <th scope="col">Pekerjaan</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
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
            $('#parentsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.parents.index') }}',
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
                        data: 'phone_number',
                        name: 'phone_number',
                        searchable: false
                    },
                    {
                        data: 'occupation',
                        name: 'occupation'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [3, 'asc']
                ],
                responsive: true,
            });
        });
    </script>
@endpush
