<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #fdf2f7 0%, #f8f9fa 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-pink { color: #d63384; font-weight: 800; }
        .btn-pink { background-color: #d63384; color: #fff; border: none; }
        .btn-pink:hover { background-color: #b02a6c; color: #fff; }
        .card-auth {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(214, 51, 132, 0.1);
            max-width: 440px;
            width: 100%;
        }
        .form-control {
            border-radius: 12px;
            padding: 11px 14px;
            border: 1px solid #dee2e6;
            background-color: #fafbfc;
        }
        .form-control:focus {
            border-color: #d63384;
            box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.15);
            background-color: #fff;
        }
        .input-group .form-control {
            border-right: 0;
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
<body class="p-3">
    <div class="card card-auth p-4 p-md-5 bg-white">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1"><span class="brand-pink">Be</span>adora</h3>
            <p class="text-muted small mb-0">Reset Password Akun</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-3 py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.reset.local') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Terdaftar</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email') }}" placeholder="contoh@email.com" required>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label small fw-semibold">Nama Lengkap (Verifikasi)</label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Sesuai nama di profil" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password Baru</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Minimal 6 karakter" required>
                    <button type="button" class="btn btn-toggle-pass toggle-password" data-target="password" aria-label="Lihat password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                           placeholder="Ulangi password baru" required>
                    <button type="button" class="btn btn-toggle-pass toggle-password" data-target="password_confirmation" aria-label="Lihat konfirmasi password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-pink w-100 rounded-pill py-2 fw-semibold">
                Simpan Password Baru
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="small text-muted text-decoration-none">← Kembali ke Login</a>
        </div>
    </div>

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