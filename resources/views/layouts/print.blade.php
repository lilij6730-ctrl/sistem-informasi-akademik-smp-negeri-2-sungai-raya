<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Cetak Laporan') - {{ config('app.name', 'SIAKAD SMPN 2 Sungai Raya') }}</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/logo.webp') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('assets/vendor/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/custom-css.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <style>
        @page {
            size: A4;
            margin: 12mm 15mm;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            a[href]:after {
                content: "" !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }

            .table {
                font-size: 12px;
            }

            .table thead {
                display: table-header-group;
            }

            .table tfoot {
                display: table-footer-group;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table,
            tr,
            img {
                page-break-inside: avoid;
            }

            h1,
            h2,
            h3 {
                page-break-after: avoid;
            }
        }

        html,
        body {
            background: #fff;
            height: auto;
        }

        header.print-header img {
            height: 56px;
        }

        header.print-header {
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 1rem;
        }

        main[role="main"] {
            display: block;
        }

        main[role="main"]::after {
            content: "";
            display: block;
            clear: both;
        }

        footer {
            clear: both;
            border-top: 1px solid #e9ecef;
            padding-top: .5rem;
        }
    </style>
    @stack('css')
    @yield('head')
</head>

<body>
    <div class="container my-3">
        <header class="print-header d-flex align-items-center gap-3 pb-3">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" />
            <div>
                <h1 class="h5 mb-0">{{ config('app.name', 'SIAKAD SMPN 2 Sungai Raya') }}</h1>
                <small class="text-muted">Dokumen Cetak</small>
            </div>
            <div class="ms-auto no-print">
                <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i>
                    Cetak</button>
            </div>
        </header>

        <main role="main">
            @yield('content')
        </main>
        <footer class="mt-4 small text-muted">
            Dicetak pada {{ now()->format('d/m/Y H:i') }}
        </footer>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    @stack('script')
</body>

</html>
