@extends('layouts.print')

@section('title', 'Rekap Absensi Bulanan')

@section('content')
    <article aria-labelledby="title-attendance-recap">
        <header class="mb-3">
            <h2 id="title-attendance-recap" class="h4">Rekap Absensi Bulanan</h2>
            <p class="mb-0">Kelas: <strong>{{ $classroom['name'] ?? '-' }}</strong></p>
            <p class="mb-0">Tahun Ajaran:
                <strong>{{ ($academic_year['year'] ?? '-') . ' - ' . ($academic_year['semester'] ?? '-') }}</strong></p>
            <p class="mb-0">Periode:
                <strong>{{ str_pad((string) $month, 2, '0', STR_PAD_LEFT) }}/{{ $year }}</strong></p>
        </header>

        <section>
            <div class="table-responsive">
                <table class="table table-bordered w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td>{{ $row['student']['name'] }}</td>
                                <td>{{ $row['student']['nisn'] }}</td>
                                <td>{{ $row['hadir'] }}</td>
                                <td>{{ $row['izin'] }}</td>
                                <td>{{ $row['sakit'] }}</td>
                                <td>{{ $row['alpha'] }}</td>
                                <td>{{ $row['total'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </article>
@endsection
