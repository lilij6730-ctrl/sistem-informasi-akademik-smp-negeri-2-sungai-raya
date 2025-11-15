@extends('layouts.app')

@section('title', 'Cetak Laporan Akademik')

@section('content')
    <section aria-labelledby="title-reports" class="container-fluid reports-index">
        <header class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <h1 id="title-reports" class="h3 mb-0">Cetak Laporan Akademik</h1>
        </header>

        <div class="row g-3 align-items-stretch">
            <!-- Rapor Siswa per Semester -->
            <div class="col-12 col-xl-12 order-xl-2">
                <article class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-journal-check"></i>
                        <span>Rapor Siswa per Semester</span>
                    </div>
                    <div class="card-body">
                        <form id="formReportCard" class="row g-3" method="POST"
                            action="{{ route('admin.reports.report-card') }}" target="_blank">
                            @csrf
                            <div class="col-12">
                                <label class="form-label">Pilih Siswa</label>
                                <div class="table-responsive border rounded">
                                    <table id="studentsTable" class="table table-striped w-100" aria-label="Daftar Siswa">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>NISN</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <input type="hidden" name="student_id" id="student_id_rc" />
                                <div class="small text-muted mt-1" id="hint_rc">Belum ada siswa dipilih.</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="academic_year_id_rc" class="form-label">Tahun Ajaran</label>
                                <select id="academic_year_id_rc" name="academic_year_id" class="form-select" required>
                                    <option value="">Pilih</option>
                                    @foreach ($academicYears as $ay)
                                        <option value="{{ $ay->id }}">{{ $ay->year }} - {{ $ay->semester }}
                                            @if ($ay->is_active)
                                                (Aktif)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary" id="btnPrintReportCard" disabled>
                                    <i class="bi bi-printer"></i> Cetak
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="btnResetRC">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>

            <!-- Rekap Absensi Bulanan per Kelas -->
            <div class="col-12 col-xl-12 order-xl-1">
                <article class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-clipboard-data"></i>
                        <span>Rekap Absensi Bulanan per Kelas</span>
                    </div>
                    <div class="card-body">
                        <form id="formAttendanceRecap" class="row g-3" method="POST"
                            action="{{ route('admin.reports.attendance-recap') }}" target="_blank">
                            @csrf
                            <div class="col-12 col-md-6">
                                <label for="classroom_id_ar" class="form-label">Kelas</label>
                                <select id="classroom_id_ar" name="classroom_id" class="form-select" required>
                                    <option value="">Pilih</option>
                                    @foreach ($classrooms as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="academic_year_id_ar" class="form-label">Tahun Ajaran</label>
                                <select id="academic_year_id_ar" name="academic_year_id" class="form-select" required>
                                    <option value="">Pilih</option>
                                    @foreach ($academicYears as $ay)
                                        <option value="{{ $ay->id }}">{{ $ay->year }} - {{ $ay->semester }}
                                            @if ($ay->is_active)
                                                (Aktif)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="month_ar" class="form-label">Bulan</label>
                                <select id="month_ar" name="month" class="form-select" required>
                                    <option value="">Pilih</option>
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}">{{ $m }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="year_ar" class="form-label">Tahun</label>
                                <input type="number" id="year_ar" name="year" class="form-control"
                                    value="{{ now()->year }}" required />
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-printer"></i> Cetak
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>

            <!-- Transkrip Nilai Siswa -->
            <div class="col-12">
                <article class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Transkrip Nilai Siswa</span>
                    </div>
                    <div class="card-body">
                        <form id="formTranscript" class="row g-3" method="POST"
                            action="{{ route('admin.reports.transcript') }}" target="_blank">
                            @csrf
                            <div class="col-12">
                                <label class="form-label">Pilih Siswa</label>
                                <div class="table-responsive border rounded">
                                    <table id="studentsTable2" class="table table-striped w-100"
                                        aria-label="Daftar Siswa">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>NISN</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <input type="hidden" name="student_id" id="student_id_t" />
                                <div class="small text-muted mt-1" id="hint_t">Belum ada siswa dipilih.</div>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary" id="btnPrintTranscript" disabled>
                                    <i class="bi bi-printer"></i> Cetak
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="btnResetT">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

@push('css')
    <style>
        .reports-index #title-reports {
            line-height: 1.2;
        }

        .reports-index .card {
            overflow: hidden;
            border: 1px solid #e9eef3;
        }

        .reports-index .card-header {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #fff;
        }

        .reports-index .card-header i {
            color: #0d6efd;
        }

        .reports-index .table-responsive {
            max-height: 380px;
            overflow: auto;
        }

        .reports-index .dt-container {
            width: 100%;
        }

        .reports-index .dt-container .row {
            align-items: center;
        }

        .reports-index .dt-container .row .col-sm-auto {
            white-space: nowrap;
        }

        .reports-index .dt-container .row .col-md-6,
        .reports-index .dt-container .row .col-sm-12 {
            flex: 1 1 auto;
        }

        #studentsTable th:last-child,
        #studentsTable2 th:last-child,
        #studentsTable td:last-child,
        #studentsTable2 td:last-child {
            width: 120px;
        }

        @media (max-width: 575.98px) {
            .reports-index .table-responsive {
                max-height: 300px;
            }
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        $(function() {
            function renderSelectButton(idField, printBtnId, hintId, tableSelector) {
                return function(_, type, row) {
                    if (type !== 'display') return '';
                    const btn =
                        `<button type="button" class="btn btn-sm btn-outline-primary select-student" data-id="${row.id}" data-target="${idField}" data-printbtn="${printBtnId}" data-hint="${hintId}" data-table="${tableSelector}"><i class="bi bi-check2-circle"></i> Pilih</button>`;
                    return btn;
                }
            }

            const table1 = $('#studentsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.reports.students-data') }}",
                language: {
                    url: "{{ asset('assets/vendor/id.json') }}"
                },
                columns: [{
                        data: 'name',
                        name: 'u.name'
                    },
                    {
                        data: 'nisn',
                        name: 'students.nisn'
                    },
                    {
                        data: null,
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: renderSelectButton('#student_id_rc', '#btnPrintReportCard', '#hint_rc',
                            '#studentsTable')
                    },
                ],
                order: [
                    [0, 'asc']
                ],
                responsive: true,
            });

            const table2 = $('#studentsTable2').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.reports.students-data') }}",
                language: {
                    url: "{{ asset('assets/vendor/id.json') }}"
                },
                columns: [{
                        data: 'name',
                        name: 'u.name'
                    },
                    {
                        data: 'nisn',
                        name: 'students.nisn'
                    },
                    {
                        data: null,
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: renderSelectButton('#student_id_t', '#btnPrintTranscript', '#hint_t',
                            '#studentsTable2')
                    },
                ],
                order: [
                    [0, 'asc']
                ],
                responsive: true,
            });

            $(document).on('click', '.select-student', function() {
                const id = $(this).data('id');
                const target = $(this).data('target');
                const printBtn = $(this).data('printbtn');
                const hint = $(this).data('hint');
                const tableSel = $(this).data('table');
                $(target).val(id);
                $(printBtn).prop('disabled', false);
                const table = $(tableSel).DataTable();
                table.rows().nodes().to$().removeClass('table-active');
                const tr = $(this).closest('tr');
                tr.addClass('table-active');
                $(hint).text(
                    `Siswa terpilih: ${tr.find('td').eq(0).text()} (${tr.find('td').eq(1).text()})`);
            });

            $('#btnResetRC').on('click', function() {
                $('#student_id_rc').val('');
                $('#btnPrintReportCard').prop('disabled', true);
                $('#academic_year_id_rc').val('');
                $('#hint_rc').text('Belum ada siswa dipilih.');
                $('#studentsTable').DataTable().rows().nodes().to$().removeClass('table-active');
            });

            $('#btnResetT').on('click', function() {
                $('#student_id_t').val('');
                $('#btnPrintTranscript').prop('disabled', true);
                $('#hint_t').text('Belum ada siswa dipilih.');
                $('#studentsTable2').DataTable().rows().nodes().to$().removeClass('table-active');
            });
        });
    </script>
@endpush
