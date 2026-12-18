<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Beadora E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .sidebar { background: #ffffff; min-height: 100vh; border-right: 1px solid #dee2e6; padding: 20px; }
        .nav-link-custom { color: #495057; padding: 10px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #fdf2f7; color: #d63384; }
        .content-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); background: #fff; padding: 30px; }
        .btn-pink { background-color: #d63384; border-color: #d63384; color: #fff; border-radius: 20px; font-weight: 600; }
        .btn-pink:hover { background-color: #b02a6e; color: #fff; }
        .avatar-box { width: 55px; height: 55px; background-color: #d63384; color: #fff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem; }
        .input-group .form-control { border-right: 0; }
        .btn-toggle-pass {
            border: 1px solid #dee2e6;
            border-left: 0;
            background-color: #fff;
            color: #6c757d;
            padding: 0 12px;
        }
        .btn-toggle-pass:hover,
        .btn-toggle-pass:focus {
            color: #d63384;
            background-color: #fdf2f7;
            border-color: #dee2e6;
            box-shadow: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
                <div class="d-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora</h4>
                </div>
                <div class="text-center mb-4 p-3 rounded-4 bg-light">
                    @php
                        $name = Auth::user()->name ?? 'User';
                        $initials = collect(explode(' ', $name))->map(fn($s) => mb_substr($s, 0, 1))->take(2)->implode('');
                    @endphp
                    <div class="avatar-box mb-2">{{ strtoupper($initials) }}</div>
                    <h6 class="fw-bold mb-0 text-dark">{{ $name }}</h6>
                    <small class="text-muted">{{ Auth::user()->email ?? '' }}</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link-custom"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('user.orders') }}" class="nav-link-custom"><i class="bi bi-receipt"></i> Pesanan Saya</a></li>
                    <li class="nav-item">
                        <a href="{{ route('user.notifications') }}" class="nav-link-custom">
                            <i class="bi bi-bell"></i> Notifikasi
                            @php
                                $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item"><a href="{{ route('user.settings') }}" class="nav-link-custom active"><i class="bi bi-gear"></i> Pengaturan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark">⚙️ Pengaturan Akun</h5>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Dashboard</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4">
                    <!-- Update Profil -->
                    <div class="col-md-6">
                        <div class="content-card h-100">
                            <h5 class="fw-bold mb-3">Informasi Profil</h5>
                            <form action="{{ route('user.settings.update') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Email</label>
                                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-pink px-4 shadow-sm">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>

                    <!-- Update Password -->
                    <div class="col-md-6">
                        <div class="content-card h-100">
                            <h5 class="fw-bold mb-3">Ubah Password</h5>
                            <form action="{{ route('user.password.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Password Saat Ini</label>
                                    <div class="input-group">
                                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                        <button type="button" class="btn btn-toggle-pass toggle-password" data-target="current_password" aria-label="Lihat password saat ini">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" id="new_password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                        <button type="button" class="btn btn-toggle-pass toggle-password" data-target="new_password" aria-label="Lihat password baru">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" id="new_password_confirmation" name="password_confirmation" class="form-control" required>
                                        <button type="button" class="btn btn-toggle-pass toggle-password" data-target="new_password_confirmation" aria-label="Lihat konfirmasi password baru">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-outline-primary px-4 rounded-pill">Perbarui Password</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Hapus Akun (Danger Zone) -->
                <div class="content-card border border-danger border-opacity-25 mt-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h5 class="fw-bold text-danger mb-1">Hapus Akun</h5>
                            <p class="text-muted small mb-0">
                                Menghapus akun akan menghilangkan akses login kamu secara permanen.
                            </p>
                        </div>
                        <button type="button" class="btn btn-outline-danger rounded-pill px-4 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                            <i class="bi bi-trash3 me-1"></i> Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Akun -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <form action="{{ route('user.account.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus Akun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">
                            Masukkan password akun kamu untuk mengonfirmasi penghapusan permanen.
                        </p>
                        <label for="delete_password" class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <input type="password" name="delete_password" id="delete_password"
                                   class="form-control @error('delete_password') is-invalid @enderror"
                                   placeholder="Masukkan password saat ini" required>
                            <button type="button" class="btn btn-toggle-pass toggle-password"
                                    data-target="delete_password" aria-label="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('delete_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">Ya, Hapus Akun</button>
                    </div>
                </form>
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

        @error('delete_password')
            document.addEventListener('DOMContentLoaded', () => {
                const modalEl = document.getElementById('deleteAccountModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        @enderror
    </script>
</body>
</html>