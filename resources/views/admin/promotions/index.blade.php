@extends('layouts.app')

@section('title', 'Kenaikan Kelas & Kelulusan')

@section('content')
    <section class="container-fluid" aria-labelledby="title-promotions">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-promotions" class="h3">Proses Kenaikan Kelas & Kelulusan</h1>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <article class="card h-100">
                    <div class="card-header bg-light fw-semibold">Kenaikan Kelas Massal</div>
                    <div class="card-body">
                        <form action="{{ route('admin.promotions.promote') }}" method="POST" id="promotionForm" novalidate>
                            @csrf
                            <fieldset>
                                <legend class="visually-hidden">Kenaikan Kelas</legend>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="from_academic_year_id" class="form-label">Tahun Ajaran Asal</label>
                                        <select id="from_academic_year_id" name="from_academic_year_id"
                                            class="form-select @error('from_academic_year_id', 'promotion') is-invalid @enderror"
                                            required>
                                            <option value="">Pilih</option>
                                            @foreach ($years as $y)
                                                <option value="{{ $y->id }}" @selected(old('from_academic_year_id') == $y->id)>
                                                    {{ $y->year }} - {{ $y->semester }}</option>
                                            @endforeach
                                        </select>
                                        @error('from_academic_year_id', 'promotion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="from_classroom_id" class="form-label">Kelas Asal</label>
                                        <select id="from_classroom_id" name="from_classroom_id"
                                            class="form-select @error('from_classroom_id', 'promotion') is-invalid @enderror"
                                            required data-old="{{ old('from_classroom_id') }}">
                                            <option value="">Pilih tahun ajaran dulu</option>
                                        </select>
                                        @error('from_classroom_id', 'promotion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="to_academic_year_id" class="form-label">Tahun Ajaran Tujuan</label>
                                        <select id="to_academic_year_id" name="to_academic_year_id"
                                            class="form-select @error('to_academic_year_id', 'promotion') is-invalid @enderror"
                                            required>
                                            <option value="">Pilih</option>
                                            @foreach ($years as $y)
                                                <option value="{{ $y->id }}" @selected(old('to_academic_year_id') == $y->id)>
                                                    {{ $y->year }} - {{ $y->semester }}</option>
                                            @endforeach
                                        </select>
                                        @error('to_academic_year_id', 'promotion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="to_classroom_id" class="form-label">Kelas Tujuan</label>
                                        <select id="to_classroom_id" name="to_classroom_id"
                                            class="form-select @error('to_classroom_id', 'promotion') is-invalid @enderror"
                                            required data-old="{{ old('to_classroom_id') }}">
                                            <option value="">Pilih tahun ajaran dulu</option>
                                        </select>
                                        @error('to_classroom_id', 'promotion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="promotion_student_ids" class="form-label">Siswa yang Naik</label>
                                        <select id="promotion_student_ids" name="student_ids[]"
                                            class="form-select @error('student_ids', 'promotion') is-invalid @enderror"
                                            multiple size="10" aria-describedby="promoHelp"
                                            data-old='@json(old('student_ids', []))'>
                                        </select>
                                        @error('student_ids', 'promotion')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mt-3 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-up-right"></i>
                                        Proses
                                        Kenaikan</button>
                                    <button type="reset" class="btn btn-light">Reset</button>
                                </div>
                        </form>
                    </div>
                </article>
            </div>
            <div class="col-12 col-xl-6">
                <article class="card h-100">
                    <div class="card-header bg-light fw-semibold">Kelulusan</div>
                    <div class="card-body">
                        <form action="{{ route('admin.promotions.graduate') }}" method="POST" id="graduationForm"
                            novalidate>
                            @csrf
                            <fieldset>
                                <legend class="visually-hidden">Kelulusan</legend>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="graduation_year_id" class="form-label">Tahun Ajaran</label>
                                        <select id="graduation_year_id" name="academic_year_id"
                                            class="form-select @error('academic_year_id', 'graduation') is-invalid @enderror"
                                            required>
                                            <option value="">Pilih</option>
                                            @foreach ($years as $y)
                                                <option value="{{ $y->id }}" @selected(old('academic_year_id') == $y->id)>
                                                    {{ $y->year }} - {{ $y->semester }}</option>
                                            @endforeach
                                        </select>
                                        @error('academic_year_id', 'graduation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="graduation_classroom_id" class="form-label">Kelas</label>
                                        <select id="graduation_classroom_id" name="classroom_id"
                                            class="form-select @error('classroom_id', 'graduation') is-invalid @enderror"
                                            required data-old="{{ old('classroom_id') }}">
                                            <option value="">Pilih tahun ajaran dulu</option>
                                        </select>
                                        @error('classroom_id', 'graduation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="graduation_student_ids" class="form-label">Siswa yang Lulus</label>
                                        <select id="graduation_student_ids" name="student_ids[]"
                                            class="form-select @error('student_ids', 'graduation') is-invalid @enderror"
                                            multiple size="10" aria-describedby="gradHelp" required
                                            data-old='@json(old('student_ids', []))'>
                                        </select>
                                        <div id="gradHelp" class="form-text">Pilih siswa yang akan diluluskan (status
                                            akan
                                            menjadi Alumni).</div>
                                        @error('student_ids', 'graduation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>
                            <div class="mt-3 d-flex gap-2">
                                <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle"></i> Proses
                                    Kelulusan</button>
                                <button type="reset" class="btn btn-light">Reset</button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        $(function() {
            const classesUrl = '{{ route('admin.promotions.classes') }}';
            const studentsUrl = '{{ route('admin.promotions.students') }}';

            function loadClasses(selectYearId, targetSelect) {
                const yearId = $(selectYearId).val();
                if (!yearId) {
                    $(targetSelect).html('<option value="">Pilih tahun ajaran dulu</option>');
                    return;
                }
                $.getJSON(classesUrl, {
                    academic_year_id: yearId
                }).done(function(data) {
                    const opts = ['<option value="">Pilih</option>'];
                    data.forEach(c => opts.push(`<option value="${c.id}">${c.name}</option>`));
                    $(targetSelect).html(opts.join(''));
                });
            }

            function loadStudents(yearSelect, classSelect, targetSelect, extraParams = {}) {
                const yearId = $(yearSelect).val();
                const classId = $(classSelect).val();
                if (!yearId || !classId) {
                    $(targetSelect).empty();
                    return;
                }
                const params = Object.assign({
                    academic_year_id: yearId,
                    classroom_id: classId
                }, extraParams);
                $.getJSON(studentsUrl, params).done(function(data) {
                    const opts = [];
                    data.forEach(s => opts.push(
                        `<option value="${s.id}">${s.name} - NISN: ${s.nisn ?? '-'}</option>`));
                    $(targetSelect).html(opts.join(''));
                });
            }

            function loadPromotionStudents() {
                const excludeYearId = $('#to_academic_year_id').val();
                const extra = excludeYearId ? {
                    exclude_year_id: excludeYearId
                } : {};
                loadStudents('#from_academic_year_id', '#from_classroom_id', '#promotion_student_ids', extra);
            }

            // Promotions form bindings
            $('#from_academic_year_id').on('change', function() {
                loadClasses('#from_academic_year_id', '#from_classroom_id');
                $('#promotion_student_ids').empty();
            });
            $('#to_academic_year_id').on('change', function() {
                loadClasses('#to_academic_year_id', '#to_classroom_id');
                // when target year changes, refresh the source students to exclude already-registered in the new target year
                loadPromotionStudents();
            });
            $('#from_classroom_id').on('change', function() {
                loadPromotionStudents();
            });

            // Graduation form bindings
            $('#graduation_year_id').on('change', function() {
                loadClasses('#graduation_year_id', '#graduation_classroom_id');
                $('#graduation_student_ids').empty();
            });
            $('#graduation_classroom_id').on('change', function() {
                loadStudents('#graduation_year_id', '#graduation_classroom_id', '#graduation_student_ids');
            });
            // Rehydrate old selections on page load after validation errors
            (function rehydrate() {
                const oldFromYear = '{{ old('from_academic_year_id') }}';
                const oldFromClass = $('#from_classroom_id').data('old');
                const oldToYear = '{{ old('to_academic_year_id') }}';
                const oldToClass = $('#to_classroom_id').data('old');
                const oldPromoStudents = $('#promotion_student_ids').data('old') || [];

                if (oldFromYear) {
                    $('#from_academic_year_id').val(oldFromYear);
                    $.getJSON(classesUrl, {
                        academic_year_id: oldFromYear
                    }).done(function(data) {
                        const opts = ['<option value="">Pilih</option>'];
                        data.forEach(c => opts.push(
                            `<option value="${c.id}" ${oldFromClass==c.id? 'selected':''}>${c.name}</option>`
                        ));
                        $('#from_classroom_id').html(opts.join(''));
                        if (oldFromClass) {
                            const excludeYearId = oldToYear || '';
                            const params = {
                                academic_year_id: oldFromYear,
                                classroom_id: oldFromClass
                            };
                            if (excludeYearId) params.exclude_year_id = excludeYearId;
                            $.getJSON(studentsUrl, params).done(function(sts) {
                                const sOpts = [];
                                sts.forEach(s => sOpts.push(
                                    `<option value="${s.id}" ${oldPromoStudents.includes(s.id)?'selected':''}>${s.name} - NISN: ${s.nisn ?? '-'}</option>`
                                ));
                                $('#promotion_student_ids').html(sOpts.join(''));
                            });
                        }
                    });
                }
                if (oldToYear) {
                    $('#to_academic_year_id').val(oldToYear);
                    $.getJSON(classesUrl, {
                        academic_year_id: oldToYear
                    }).done(function(data) {
                        const opts = ['<option value="">Pilih</option>'];
                        data.forEach(c => opts.push(
                            `<option value="${c.id}" ${oldToClass==c.id? 'selected':''}>${c.name}</option>`
                        ));
                        $('#to_classroom_id').html(opts.join(''));
                    });
                }

                const oldGradYear = '{{ old('academic_year_id') }}';
                const oldGradClass = $('#graduation_classroom_id').data('old');
                const oldGradStudents = $('#graduation_student_ids').data('old') || [];
                if (oldGradYear) {
                    $('#graduation_year_id').val(oldGradYear);
                    $.getJSON(classesUrl, {
                        academic_year_id: oldGradYear
                    }).done(function(data) {
                        const opts = ['<option value="">Pilih</option>'];
                        data.forEach(c => opts.push(
                            `<option value="${c.id}" ${oldGradClass==c.id? 'selected':''}>${c.name}</option>`
                        ));
                        $('#graduation_classroom_id').html(opts.join(''));
                        if (oldGradClass) {
                            $.getJSON(studentsUrl, {
                                academic_year_id: oldGradYear,
                                classroom_id: oldGradClass
                            }).done(function(sts) {
                                const sOpts = [];
                                sts.forEach(s => sOpts.push(
                                    `<option value="${s.id}" ${oldGradStudents.includes(s.id)?'selected':''}>${s.name} - NISN: ${s.nisn ?? '-'}</option>`
                                ));
                                $('#graduation_student_ids').html(sOpts.join(''));
                            });
                        }
                    });
                }
            })();
        });
    </script>
@endpush
