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
        .toggle-password-btn {
            border: 1px solid #dee2e6;
            border-left: 0;
            background-color: #fafbfc;
            color: #6c757d;
            transition: color 0.2s ease, background-color 0.2s ease;
        }
        .toggle-password-btn:hover,
        .toggle-password-btn:focus {
            background-color: #f8f9fa;
            color: #d63384;
            box-shadow: none;
        }
        .input-group .form-control.is-invalid,
        .input-group .form-control.is-valid {
            z-index: 2;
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
                    
                    <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-person text-muted"></i></span>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control border-start-0 rounded-end-4 @error('name') is-invalid @enderror" placeholder="Nama Kamu">
                            </div>
                            <div id="nameClientError" class="text-danger small mt-1 d-none">Nama lengkap wajib diisi.</div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-muted">Email (@gmail.com)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                    pattern="^[a-zA-Z0-9._%+\-]+@gmail\.com$"
                                    class="form-control border-start-0 rounded-end-4 @error('email') is-invalid @enderror"
                                    placeholder="nama@gmail.com"
                                >
                            </div>
                            <div id="emailClientError" class="text-danger small mt-1 d-none">Email wajib menggunakan @gmail.com (contoh: nama@gmail.com).</div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-muted">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-4 ps-3"><i class="bi bi-lock text-muted"></i></span>
                                <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror" placeholder="••••••••">
                                <button class="btn toggle-password-btn rounded-end-4 pe-3" type="button" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                                    <i class="bi bi-eye"></i>
                                </button>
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
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control border-start-0 border-end-0 @error('password_confirmation') is-invalid @enderror" placeholder="••••••••">
                                <button class="btn toggle-password-btn rounded-end-4 pe-3" type="button" data-target="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                    <i class="bi bi-eye"></i>
                                </button>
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
                    &copy; {{ date('Y') }} Beadora Store. All rights reserved.
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle show/hide password
            const toggleButtons = document.querySelectorAll('.toggle-password-btn');
            toggleButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = button.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = button.querySelector('i');

                    if (!input || !icon) return;

                    const showText = input.getAttribute('type') === 'password';
                    input.setAttribute('type', showText ? 'text' : 'password');

                    icon.classList.toggle('bi-eye', !showText);
                    icon.classList.toggle('bi-eye-slash', showText);
                });
            });

            // Validasi email wajib @gmail.com
            const form = document.getElementById('registerForm');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const nameError = document.getElementById('nameClientError');
            const emailError = document.getElementById('emailClientError');
            const gmailRegex = /^[a-zA-Z0-9._%+\-]+@gmail\.com$/i;

            function validateEmailField() {
                const value = emailInput.value.trim();
                const isValid = gmailRegex.test(value);

                if (!isValid) {
                    emailInput.classList.add('is-invalid');
                    emailError.classList.remove('d-none');
                    return false;
                } else {
                    emailInput.classList.remove('is-invalid');
                    emailError.classList.add('d-none');
                    return true;
                }
            }

            function validateNameField() {
                const isValid = nameInput.value.trim().length > 0;
                if (!isValid) {
                    nameInput.classList.add('is-invalid');
                    nameError.classList.remove('d-none');
                    return false;
                } else {
                    nameInput.classList.remove('is-invalid');
                    nameError.classList.add('d-none');
                    return true;
                }
            }

            emailInput.addEventListener('input', function () {
                if (emailInput.classList.contains('is-invalid')) {
                    validateEmailField();
                }
            });

            nameInput.addEventListener('input', function () {
                if (nameInput.classList.contains('is-invalid')) {
                    validateNameField();
                }
            });

            form.addEventListener('submit', function (e) {
                const nameOk = validateNameField();
                const emailOk = validateEmailField();

                if (!nameOk || !emailOk) {
                    e.preventDefault();
                    if (!nameOk) {
                        nameInput.focus();
                    } else if (!emailOk) {
                        emailInput.focus();
                    }
                }
            });
        });
    </script>
</body>
</html>