@extends('layouts.app')

@section('title', 'Ubah Orang Tua')

@section('content')
    <section aria-labelledby="title-edit-parent" class="container-fluid">
        <header class="mb-3">
            <h1 id="title-edit-parent" class="h3">Ubah Orang Tua</h1>
        </header>
        <article class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.parents.update', $parent->id) }}" novalidate>
                    @csrf
                    @method('PUT')
                    <fieldset class="row g-3">
                        <legend class="col-12 h6">Akun Pengguna</legend>
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $parent->user->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username"
                                value="{{ old('username', $parent->user->username) }}"
                                class="form-control @error('username') is-invalid @enderror" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Kata Sandi (Opsional)</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control">
                        </div>
                    </fieldset>
                    <fieldset class="row g-3 mt-2">
                        <legend class="col-12 h6">Profil Orang Tua</legend>
                        <div class="col-md-4">
                            <label for="phone_number" class="form-label">No. HP</label>
                            <input type="text" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $parent->phone_number) }}"
                                class="form-control @error('phone_number') is-invalid @enderror">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="occupation" class="form-label">Pekerjaan</label>
                            <input type="text" id="occupation" name="occupation"
                                value="{{ old('occupation', $parent->occupation) }}"
                                class="form-control @error('occupation') is-invalid @enderror">
                            @error('occupation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $parent->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </fieldset>
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </article>
    </section>
@endsection
