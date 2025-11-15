@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
    <section aria-labelledby="title-subjects" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-subjects" class="h3">Kelola Mata Pelajaran</h1>
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>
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
                    <table id="subjectsTable" class="table table-striped w-100" aria-describedby="title-subjects">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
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
            const table = $('#subjectsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.subjects.index') }}',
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
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [1, 'asc']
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
