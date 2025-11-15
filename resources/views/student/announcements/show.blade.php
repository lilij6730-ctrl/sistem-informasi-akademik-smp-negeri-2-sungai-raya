@extends('layouts.app')

@section('title', 'Detail Pengumuman')

@section('content')
    <section class="container-fluid" aria-labelledby="title-announcement-show">
        <header class="d-flex justify-content-between align-items-center mb-3">
            <h1 id="title-announcement-show" class="h3">{{ $announcement->title }}</h1>
            <a href="{{ route('student.announcements') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i>
                Kembali</a>
        </header>

        <article class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <dl class="row mb-0">
                            <dt class="col-5">Target</dt>
                            <dd class="col-7">{{ $announcement->target_role }}</dd>
                            <dt class="col-5">Kelas</dt>
                            <dd class="col-7">{{ $announcement->classroom->name ?? '-' }}</dd>
                            <dt class="col-5">Tahun Ajaran</dt>
                            <dd class="col-7">
                                {{ $announcement->academicYear ? $announcement->academicYear->year . ' - ' . $announcement->academicYear->semester : '-' }}
                            </dd>
                            <dt class="col-5">Diterbitkan</dt>
                            <dd class="col-7">{{ optional($announcement->created_at)->format('d/m/Y H:i') }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-8">
                        <section>
                            <h2 class="h6">Isi Pengumuman</h2>
                            <hr>
                            <div class="fs-6">{!! nl2br(e($announcement->content)) !!}</div>
                        </section>
                    </div>
                </div>
            </div>
        </article>
    </section>
@endsection
