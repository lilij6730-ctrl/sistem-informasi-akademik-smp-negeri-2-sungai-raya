@php
    $user = auth()->user();
@endphp

<ul class="nav flex-column px-2 gap-1">
    <li class="nav-item">
        @php $isActive = request()->routeIs(['home','dashboard.*']); @endphp
        <a class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
            href="{{ route('home') }}" {{ $isActive ? 'aria-current=page' : '' }}>
            <i class="bi bi-house"></i>
            <span>Beranda</span>
        </a>
    </li>

    @if ($user?->isAdmin())
        <li class="mt-3 px-2 text-uppercase small text-secondary">Pengguna</li>
        <li class="nav-item">
            @php $isActive = request()->routeIs(['admin.admins.*']); @endphp
            <a class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.admins.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-shield-lock"></i>
                <span>Admin</span>
            </a>
        </li>
        <li class="nav-item">
            @php $isActive = request()->routeIs(['admin.teachers.*']); @endphp
            <a class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.teachers.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-person-badge"></i>
                <span>Guru</span>
            </a>
        </li>
        <li class="nav-item">
            @php $isActive = request()->routeIs(['admin.students.*']); @endphp
            <a class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.students.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-people"></i>
                <span>Siswa</span>
            </a>
        </li>
        <li class="nav-item">
            @php $isActive = request()->routeIs(['admin.parents.*']); @endphp
            <a class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.parents.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-person-heart"></i>
                <span>Orang Tua</span>
            </a>
        </li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Data Akademik</li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.academic-years.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.academic-years.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-calendar3"></i><span>Tahun Ajaran</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.subjects.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.subjects.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-journal-text"></i><span>Mata Pelajaran</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.classrooms.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.classrooms.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-door-open"></i><span>Kelas</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.promotions.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.promotions.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-arrow-up-right"></i><span>Kenaikan & Kelulusan</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.schedules.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.schedules.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-clock-history"></i><span>Jadwal Pelajaran</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Pemantauan & Laporan</li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.monitoring.grades'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.monitoring.grades') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-bar-chart"></i><span>Nilai</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.monitoring.attendance'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.monitoring.attendance') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-check2-square"></i><span>Absensi</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.reports.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.reports.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-printer"></i><span>Cetak Laporan</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Pengumuman</li>
        <li class="nav-item">@php $isActive = request()->routeIs('admin.announcements.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('admin.announcements.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-megaphone"></i><span>Kelola Pengumuman</span></a></li>
    @endif

    @if ($user?->isTeacher())
        <li class="mt-3 px-2 text-uppercase small text-secondary">Nilai</li>
        <li class="nav-item">@php $isActive = request()->routeIs('teacher.grades.*') && !request()->routeIs('teacher.grades.recap'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('teacher.grades.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-pencil-square"></i><span>Input & Ubah Nilai</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('teacher.grades.recap'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('teacher.grades.recap') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-collection"></i><span>Rekap Nilai</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Absensi</li>
        <li class="nav-item">@php $isActive = request()->routeIs('teacher.attendance.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('teacher.attendance.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-clipboard-check"></i><span>Catat Kehadiran</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Pengumuman</li>
        <li class="nav-item">@php $isActive = request()->routeIs('teacher.announcements.*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('teacher.announcements.index') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-megaphone"></i><span>Pengumuman Kelas</span></a></li>
    @endif

    @if ($user?->isStudent())
        <li class="mt-3 px-2 text-uppercase small text-secondary">Akademik</li>
        <li class="nav-item">@php $isActive = request()->routeIs('student.grades'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('student.grades') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-journal-check"></i><span>Lihat Nilai</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('student.attendance'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('student.attendance') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-clipboard-data"></i><span>Lihat Absensi</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Informasi</li>
        <li class="nav-item">@php $isActive = request()->routeIs('student.announcements*'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('student.announcements') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-megaphone"></i><span>Pengumuman</span></a></li>
    @endif

    @if ($user?->isParent())
        <li class="mt-3 px-2 text-uppercase small text-secondary">Akademik Anak</li>
        <li class="nav-item">@php $isActive = request()->routeIs('parent.grades'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('parent.grades') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-graph-up"></i><span>Pantau Nilai</span></a></li>
        <li class="nav-item">@php $isActive = request()->routeIs('parent.attendance'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('parent.attendance') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-clipboard"></i><span>Pantau Absensi</span></a></li>

        <li class="mt-3 px-2 text-uppercase small text-secondary">Informasi</li>
        <li class="nav-item">@php $isActive = request()->routeIs('parent.announcements'); @endphp <a
                class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
                href="{{ route('parent.announcements') }}" {{ $isActive ? 'aria-current=page' : '' }}>
                <i class="bi bi-megaphone"></i><span>Pengumuman</span></a></li>
    @endif
</ul>
