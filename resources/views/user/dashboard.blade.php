<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Beadora E-Commerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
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
        @media (max-width: 767.98px) {
            .sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }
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
        .btn-pink {
            background-color: #d63384;
            border-color: #d63384;
            color: #fff;
            border-radius: 20px;
            font-weight: 600;
        }
        .btn-pink:hover {
            background-color: #b02a6e;
            border-color: #b02a6e;
            color: #fff;
        }
        .content-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            background: #fff;
            padding: 20px;
        }
        @media (min-width: 768px) {
            .content-card {
                padding: 30px;
            }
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
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- NAVBAR MOBILE / TOMBOL TOGGLER KHUSUS HP -->
            <nav class="navbar navbar-light bg-white border-bottom d-md-none px-3 py-2">
                <div class="d-flex align-items-center">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora</h4>
                </div>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#userSidebar" aria-controls="userSidebar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </nav>

            <!-- SIDEBAR KIRI (Collapse di HP, Tampil Permanen di Laptop/Desktop) -->
            <div id="userSidebar" class="col-md-3 col-lg-2 sidebar collapse d-md-block p-3">
                <div class="d-none d-md-flex align-items-center mb-4 px-2">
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
                        <a href="{{ route('dashboard') }}" class="nav-link-custom active">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.orders') }}" class="nav-link-custom">
                            <i class="bi bi-receipt"></i> Pesanan Saya
                        </a>
                    </li>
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
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <a href="{{ route('home') }}" class="text-decoration-none text-dark fw-semibold small">Home</a>
                        <span class="text-muted">/</span>
                        <span class="brand-pink fw-semibold small">Dashboard</span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 position-relative">
                            <i class="bi bi-cart3"></i> <span class="d-none d-sm-inline">Keranjang</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</button>
                        </form>
                    </div>
                </div>

                <!-- Konten Utama Dashboard -->
                <div class="content-card">
                    <h3 class="fw-bold text-dark mb-1 fs-4">Selamat Datang, {{ explode(' ', trim($name))[0] }}! 👋</h3>
                    <p class="text-muted mb-4 small">Ini dashboard kamu. Dari sini kamu bisa lihat riwayat pesanan dan pengaturan akun.</p>
                    
                    <!-- Kartu Statistik Dinamis -->
                    <div class="row g-3 g-md-4 mb-4">
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                                <span class="small uppercase fw-bold">Total Pesanan</span>
                                <h2 class="fw-bold display-6 mt-2 mb-0">{{ $totalOrders ?? 0 }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #157347 100%);">
                                <span class="small uppercase fw-bold">Pesanan Aktif</span>
                                <h2 class="fw-bold display-6 mt-2 mb-0">{{ $activeOrders ?? 0 }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-dark shadow-sm" style="background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%);">
                                <span class="small uppercase fw-bold">Total Belanja</span>
                                <h2 class="fw-bold fs-4 mt-3 mb-0">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Pesanan Terakhir -->
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-bag-check fs-5 text-pink" style="color: #d63384;"></i>
                            <h5 class="fw-bold mb-0 text-dark fs-5">Pesanan Terakhir</h5>
                        </div>

                        @if(isset($recentOrders) && $recentOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID Order</th>
                                            <th>Tanggal</th>
                                            <th>Total Harga</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td class="fw-bold">#ORD-{{ $order->id }}</td>
                                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                                <td>
                                                    @php
                                                        $status = $order->status ?? 'pending';
                                                        
                                                        switch ($status) {
                                                            case 'pending':
                                                                $badgeClass = 'bg-warning text-dark';
                                                                break;
                                                            case 'processing':
                                                                $badgeClass = 'bg-info text-dark';
                                                                break;
                                                            case 'shipping':
                                                                $badgeClass = 'bg-primary';
                                                                break;
                                                            case 'completed':
                                                                $badgeClass = 'bg-success';
                                                                break;
                                                            case 'cancelled':
                                                                $badgeClass = 'bg-danger';
                                                                break;
                                                            default:
                                                                $badgeClass = 'bg-secondary';
                                                                break;
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                                <i class="bi bi-cart-x fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-3 small">Belum ada pesanan. Yuk mulai belanja buket bunga spesialmu!</p>
                                <a href="{{ route('home') }}" class="btn btn-pink px-4 shadow-sm">
                                    <i class="bi bi-shop me-1"></i> Mulai Belanja
                                </a>
                            </div>
                        @endif
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>