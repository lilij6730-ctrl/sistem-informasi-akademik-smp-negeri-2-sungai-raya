@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
    <section class="container-fluid" aria-labelledby="title-create-classroom">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-create-classroom" class="h3">Tambah Kelas</h1>
            <a href="{{ route('admin.classrooms.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.classrooms.store') }}" method="POST" novalidate>
                    @csrf
                    <fieldset>
                        <legend class="visually-hidden">Form Kelas</legend>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label for="academic_year_id" class="form-label">Tahun Ajaran</label>
                                <select id="academic_year_id" name="academic_year_id"
                                    class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                    <option value="">Pilih</option>
                                    @foreach ($years as $y)
                                        <option value="{{ $y->id }}" @selected(old('academic_year_id') == $y->id)>{{ $y->year }}
                                            - {{ $y->semester }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="name" class="form-label">Nama Kelas</label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Misal: VII-A"
                                    value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="teacher_id" class="form-label">Wali Kelas</label>
                                <select id="teacher_id" name="teacher_id"
                                    class="form-select @error('teacher_id') is-invalid @enderror">
                                    <option value="">Belum ditetapkan</option>
                                    @foreach ($teachers as $t)
                                        <option value="{{ $t->id }}" @selected(old('teacher_id') == $t->id)>
                                            {{ $t->user?->name }} (NIP: {{ $t->nip ?? '-' }})</option>
                                    @endforeach
                                </select>
                                @error('teacher_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="student_ids" class="form-label">Siswa</label>
                                <select id="student_ids" name="student_ids[]"
                                    class="form-select @error('student_ids') is-invalid @enderror" multiple size="10"
                                    aria-describedby="studentHelp">
                                    @foreach ($students as $s)
                                        <option value="{{ $s->id }}" @selected(collect(old('student_ids', []))->contains($s->id))>
                                            {{ $s->user?->name }} - NISN: {{ $s->nisn }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="studentHelp" class="form-text">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih
                                    lebih dari satu siswa.</div>
                                @error('student_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        (function() {
            const yearSelect = document.getElementById('academic_year_id');
            const studentsSelect = document.getElementById('student_ids');

            async function loadStudents() {
                const yearId = yearSelect.value;
                if (!yearId) {
                    studentsSelect.innerHTML = '';
                    return;
                }
                try {
                    const url = new URL(@json(route('admin.classrooms.available-students')));
                    url.searchParams.set('academic_year_id', yearId);
                    const res = await fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const json = await res.json();
                    studentsSelect.innerHTML = '';
                    (json.data || []).forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = `${item.name} - NISN: ${item.nisn}`;
                        studentsSelect.appendChild(opt);
                    });
                } catch (e) {
                    console.error(e);
                }
            }

            yearSelect.addEventListener('change', loadStudents);
            // initial
            loadStudents();
        })();
    </script>
@endpush
