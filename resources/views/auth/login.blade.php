<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Beadora E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #fdf2f7 0%, #f8f9fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(214, 51, 132, 0.1);
            background: #ffffff;
            overflow: hidden;
        }
        .brand-pink {
            color: #d63384 !important;
            font-weight: 800;
        }
        .btn-pink {
            background-color: #d63384;
            border-color: #d63384;
            color: #fff;
            border-radius: 50px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s;
        }
        .btn-pink:hover {
            background-color: #b02a6e;
            border-color: #b02a6e;
            color: #fff;
            transform: translateY(-1px);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            background-color: #fafbfc;
        }
        .form-control:focus {
            border-color: #d63384;
            box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.15);
            background-color: #fff;
        }
        .input-group-text {
            border-color: #dee2e6;
        }
        .btn-toggle-pass {
            border: 1px solid #dee2e6;
            border-left: 0;
            background-color: #fafbfc;
            color: #6c757d;
            border-radius: 0 12px 12px 0;
            padding: 0 14px;
        }
        .btn-toggle-pass:hover,
        .btn-toggle-pass:focus {
            color: #d63384;
            background-color: #fff;
            border-color: #d63384;
            box-shadow: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1"><span class="brand-pink">Be</span>adora</h2>
                    <p class="text-muted small">Masuk untuk melanjutkan belanja buket bunga spesialmu</p>
                </div>

                <div class="card auth-card p-4 p-md-5">

                    <!-- Session Status / Success -->
                    @if (session('status'))
                        <div class="alert alert-success mb-4 rounded-4 small" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success mb-4 rounded-4 small" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-muted">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control border-start-0 rounded-end-4 @error('email') is-invalid @enderror" placeholder="nama@email.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-muted">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-lock text-muted"></i></span>
                                <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror" placeholder="••••••••">
                                <button type="button" class="btn btn-toggle-pass toggle-password" data-target="password" aria-label="Lihat password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <div class="form-check">
                                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                                <label for="remember_me" class="form-check-label text-muted">Ingat Saya</label>
                            </div>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('password.request') ? route('password.request') : url('/forgot-password') }}"
                               class="small text-decoration-none fw-semibold"
                               style="color: #d63384;">
                                Lupa password?
                            </a>
                        </div>

                        <button type="submit" class="btn btn-pink w-100 shadow-sm mb-3">
                            Masuk Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </button>

                        <div class="text-center small text-muted">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #d63384;">Daftar di sini</a>
                        </div>
                    </form>
                </div>

                <div class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} Beadora Store. All rights reserved.
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const icon = button.querySelector('i');
                if (!input || !icon) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            });
        });
    </script>
</body>
</html>