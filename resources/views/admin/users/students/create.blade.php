@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <section aria-labelledby="title-create-student" class="container-fluid">
        <header class="mb-3">
            <h1 id="title-create-student" class="h3">Tambah Siswa</h1>
        </header>
        <article class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.students.store') }}" novalidate>
                    @csrf
                    <fieldset class="row g-3">
                        <legend class="col-12 h6">Akun Pengguna</legend>
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                class="form-control @error('username') is-invalid @enderror" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" required>
                        </div>
                    </fieldset>
                    <fieldset class="row g-3 mt-2">
                        <legend class="col-12 h6">Profil Siswa</legend>
                        <div class="col-md-4">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}"
                                class="form-control @error('nisn') is-invalid @enderror" required>
                            @error('nisn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror"
                                required>
                                <option value="">Pilih...</option>
                                <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>Laki-laki</option>
                                <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="birth_date" class="form-label">Tanggal Lahir</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                                class="form-control @error('birth_date') is-invalid @enderror">
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror"
                                required>
                                <option value="Aktif" @selected(old('status') === 'Aktif')>Aktif</option>
                                <option value="Alumni" @selected(old('status') === 'Alumni')>Alumni</option>
                                <option value="Pindah" @selected(old('status') === 'Pindah')>Pindah</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="parent_id" class="form-label">Orang Tua</label>
                            <select id="parent_id" name="parent_id"
                                class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">-- Tidak Ditautkan --</option>
                                @foreach ($parents as $p)
                                    <option value="{{ $p->id }}" @selected(old('parent_id') == $p->id)>{{ $p->user->name }}
                                        ({{ $p->user->username }})</option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </article>
    </section>
@endsection
