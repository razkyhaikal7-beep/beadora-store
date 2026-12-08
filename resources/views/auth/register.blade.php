<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Beadora E-Commerce</title>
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
            padding: 30px 0;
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
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1"><span class="brand-pink">Be</span>adora</h2>
                    <p class="text-muted small">Buat akun baru untuk mulai memesan buket bunga impianmu</p>
                </div>

                <div class="card auth-card p-4 p-md-5">
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-person text-muted"></i></span>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control border-start-0 rounded-end-4 @error('name') is-invalid @enderror" placeholder="Nama Kamu">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-muted">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="form-control border-start-0 rounded-end-4 @error('email') is-invalid @enderror" placeholder="nama@email.com">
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
                                <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control border-start-0 rounded-end-4 @error('password') is-invalid @enderror" placeholder="••••••••">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label small fw-bold text-muted">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control border-start-0 rounded-end-4 @error('password_confirmation') is-invalid @enderror" placeholder="••••••••">
                            </div>
                            @error('password_confirmation')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-pink w-100 shadow-sm mb-3">
                            Daftar Sekarang <i class="bi bi-person-plus ms-1"></i>
                        </button>

                        <div class="text-center small text-muted">
                            Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #d63384;">Masuk di sini</a>
                        </div>
                    </form>
                </div>

                <div class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') ?> Beadora Store. All rights reserved.
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>