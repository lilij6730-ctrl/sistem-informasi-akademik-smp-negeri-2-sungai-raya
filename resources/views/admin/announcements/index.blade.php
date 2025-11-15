@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <section aria-labelledby="title-announcements" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-announcements" class="h3">Kelola Pengumuman</h1>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>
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
                    <table id="announcementsTable" class="table table-striped w-100" aria-describedby="title-announcements">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Target</th>
                                <th>Penulis</th>
                                <th>Dibuat</th>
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
            const table = $('#announcementsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.announcements.index') }}',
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
                        name: 'target_role'
                    },
                    {
                        data: 'author',
                        name: 'author',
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
                    [4, 'desc']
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
