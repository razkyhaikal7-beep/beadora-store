<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Beadora E-Commerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .brand-pink {
            color: #d63384 !important;
            font-weight: 800;
        }
        .sidebar {
            background: #ffffff;
            min-height: 100vh;
            border-right: 1px solid #dee2e6;
            padding: 20px;
        }
        .nav-link-custom {
            color: #495057;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            background-color: #fdf2f7;
            color: #d63384;
        }
        .content-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            background: #fff;
            padding: 30px;
        }
        .avatar-box {
            width: 55px;
            height: 55px;
            background-color: #d63384;
            color: #fff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(214, 51, 132, 0.2);
        }
        .notif-item {
            border-left: 4px solid #d63384;
            transition: all 0.2s;
        }
        .notif-item:hover {
            background-color: #fdf2f7;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- SIDEBAR KIRI -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
                <div class="d-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora</h4>
                </div>

                <div class="text-center mb-4 p-3 rounded-4 bg-light">
                    @php
                        $name = Auth::user()->name ?? 'User';
                        $initials = collect(explode(' ', $name))->map(fn($segment) => mb_substr($segment, 0, 1))->take(2)->implode('');
                    @endphp
                    <div class="avatar-box mb-2">
                        {{ strtoupper($initials) }}
                    </div>
                    <h6 class="fw-bold mb-0 text-dark">{{ $name }}</h6>
                    <small class="text-muted">{{ Auth::user()->email ?? '' }}</small>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link-custom">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.orders') }}" class="nav-link-custom">
                            <i class="bi bi-receipt"></i> Pesanan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.notifications') }}" class="nav-link-custom active">
                            <i class="bi bi-bell"></i> Notifikasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.settings') }}" class="nav-link-custom">
                            <i class="bi bi-gear"></i> Pengaturan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KONTEN UTAMA KANAN -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                
                <!-- Top Navbar -->
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('home') }}" class="text-decoration-none text-dark fw-semibold small">Home</a>
                        <span class="text-muted">/</span>
                        <span class="brand-pink fw-semibold small">Notifikasi</span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 position-relative">
                            <i class="bi bi-cart3"></i> Keranjang
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</button>
                        </form>
                    </div>
                </div>

                <!-- Daftar Notifikasi -->
                <div class="content-card">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-bell-fill fs-4 brand-pink"></i>
                            <div>
                                <h4 class="fw-bold text-dark mb-0">Notifikasi Pesanan</h4>
                                <small class="text-muted">Update status pembayaran dan pengiriman buketmu.</small>
                            </div>
                        </div>
                    </div>

                    @if(isset($notifications) && $notifications->count() > 0)
                        <div class="d-flex flex-column gap-3">
                            @foreach($notifications as $notif)
                                <div class="p-3 bg-light rounded-3 notif-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-bold text-dark mb-0">{{ $notif->title }}</h6>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $notif->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                            <i class="bi bi-bell-slash fs-1 text-muted d-block mb-2"></i>
                            <h6 class="fw-bold text-dark">Belum Ada Notifikasi</h6>
                            <p class="text-muted small mb-0">Semua info pembaruan pesanan kamu bakal muncul di sini nanti.</p>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>