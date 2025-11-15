<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Masuk - {{ config('app.name', 'SIAKAD SMPN 2 Sungai Raya') }}</title>
    <meta name="description" content="Halaman masuk Sistem Informasi Akademik" />
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/logo.webp') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/custom-css.css') }}" rel="stylesheet" />
</head>

<body class="bg-light d-flex min-vh-100 align-items-center">
    <main class="container">
        <section class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <article class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <header class="text-center mb-4">
                            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" width="64"
                                height="64" class="mb-2">
                            <h1 class="h4 mb-0">Masuk ke {{ config('app.name', 'SIAKAD') }}</h1>
                        </header>

                        @if (session('status'))
                            <div class="alert alert-success" role="status">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label">Nama Pengguna</label>
                                <input type="text" name="username" id="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="{{ old('username') }}" required autocomplete="username" autofocus
                                    placeholder="Masukkan nama pengguna" />
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror" required
                                        autocomplete="current-password" placeholder="Masukkan kata sandi" />
                                    <button class="btn btn-outline-secondary" type="button"
                                        aria-label="Tampilkan/Sembunyikan kata sandi"
                                        onclick="const i = document.getElementById('password'); i.type = i.type === 'password' ? 'text' : 'password'; this.classList.toggle('active');">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="remember"
                                        name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </article>

                <footer class="text-center mt-4 text-muted small">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name', 'SIAKAD SMPN 2 Sungai Raya') }}
                    </p>
                </footer>
            </div>
        </section>
    </main>

    <script src="{{ asset('assets/vendor/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom-js.js') }}"></script>
</body>

</html>
