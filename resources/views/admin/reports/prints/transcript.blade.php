@extends('layouts.print')

@section('title', 'Transkrip Nilai')

@section('content')
    <article aria-labelledby="title-transcript" class="print-transcript">
        <header class="mb-3">
            <h2 id="title-transcript" class="h4">Transkrip Nilai</h2>
            <p class="mb-0">Nama: <strong>{{ $student['name'] ?? '-' }}</strong></p>
            <p class="mb-0">NISN: <strong>{{ $student['nisn'] ?? '-' }}</strong></p>
            <p class="mb-0">Rata-rata Keseluruhan: <strong>{{ number_format($overall_average ?? 0, 2) }}</strong></p>
        </header>

        <section class="d-flex flex-column gap-3">
            @forelse ($records as $rec)
                <div class="year-section">
                    <h3 class="h6">Tahun Ajaran: {{ $rec['academic_year']['year'] }} -
                        {{ $rec['academic_year']['semester'] }}</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered w-100 align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th>Rata-rata</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rec['subjects'] as $s)
                                    <tr>
                                        <td>{{ $s['subject']['name'] }}</td>
                                        <td>{{ number_format($s['average'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <p>Tidak ada catatan nilai.</p>
            @endforelse
        </section>
    </article>
@endsection

@push('css')
    <style>
        .print-transcript header p {
            line-height: 1.4;
        }

        .print-transcript .year-section {
            break-inside: avoid;
            page-break-inside: avoid;
            border: 1px solid #e9ecef;
            border-radius: .5rem;
            padding: .75rem;
        }

        .print-transcript .year-section+.year-section {
            margin-top: .75rem;
        }

        .print-transcript table th,
        .print-transcript table td {
            padding: .5rem .6rem;
        }

        .print-transcript table td:last-child {
            width: 120px;
            text-align: right;
        }

        @media print {
            .print-transcript {
                font-size: 12px;
            }

            .print-transcript h2 {
                font-size: 16px;
                margin-bottom: .25rem;
            }

            .print-transcript h3 {
                font-size: 13px;
                margin-bottom: .5rem;
            }
        }
    </style>
@endpush
