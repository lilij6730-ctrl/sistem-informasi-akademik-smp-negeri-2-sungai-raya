@extends('layouts.print')

@section('title', 'Rapor Siswa')

@section('content')
    <article aria-labelledby="title-report-card">
        <header class="mb-3">
            <h2 id="title-report-card" class="h4">Rapor Siswa</h2>
            <p class="mb-0">Nama: <strong>{{ $student['name'] ?? '-' }}</strong></p>
            <p class="mb-0">NISN: <strong>{{ $student['nisn'] ?? '-' }}</strong></p>
            <p class="mb-0">Kelas: <strong>{{ $classroom['name'] ?? '-' }}</strong></p>
            <p class="mb-0">Tahun Ajaran:
                <strong>{{ ($academic_year['year'] ?? '-') . ' - ' . ($academic_year['semester'] ?? '-') }}</strong></p>
        </header>

        <section>
            <div class="table-responsive">
                <table class="table table-bordered w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Nilai per Jenis</th>
                            <th>Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $row)
                            <tr>
                                <td>{{ $row['subject']['name'] }}</td>
                                <td>
                                    @php $types = $row['types']; @endphp
                                    @if (count($types))
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($types as $type => $score)
                                                <li>{{ $type }}: <strong>{{ number_format($score, 2) }}</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><strong>{{ number_format($row['average'], 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data nilai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </article>
@endsection
