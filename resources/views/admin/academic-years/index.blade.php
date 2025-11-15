@extends('layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
    <section aria-labelledby="title-academic-years" class="container-fluid">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-academic-years" class="h3">Kelola Tahun Ajaran</h1>
            <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>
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
                    <table id="academicYearsTable" class="table table-striped w-100"
                        aria-describedby="title-academic-years">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Semester</th>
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
            const table = $('#academicYearsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.academic-years.index') }}',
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
                        data: 'year',
                        name: 'year'
                    },
                    {
                        data: 'semester',
                        name: 'semester'
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        orderable: false,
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
                    [1, 'desc']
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
