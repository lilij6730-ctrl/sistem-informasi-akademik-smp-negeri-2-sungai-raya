@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
    <section aria-labelledby="title-schedules" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-schedules" class="h3">Kelola Jadwal Pelajaran</h1>
            <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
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
                    <table id="schedulesTable" class="table table-striped w-100" aria-describedby="title-schedules">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Guru</th>
                                <th>Waktu</th>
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
            const table = $('#schedulesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.schedules.index') }}',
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
                        orderable: false
                    },
                    {
                        data: 'classroom',
                        name: 'classroom',
                        orderable: false
                    },
                    {
                        data: 'subject',
                        name: 'subject',
                        orderable: false
                    },
                    {
                        data: 'teacher',
                        name: 'teacher',
                        orderable: false
                    },
                    {
                        data: 'time',
                        name: 'time',
                        orderable: false
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [],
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
