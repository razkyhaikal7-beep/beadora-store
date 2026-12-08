<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            overflow-x: hidden; 
        }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        
        /* Sidebar Styling Responsif */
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

        .nav-link-custom { color: #495057; padding: 10px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #fdf2f7; color: #d63384; }
        .btn-pink { background-color: #d63384; border-color: #d63384; color: #fff; border-radius: 20px; font-weight: 600; }
        .btn-pink:hover { background-color: #b02a6e; color: #fff; }
        .content-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); background: #fff; padding: 20px; }
        @media (min-width: 768px) {
            .content-card { padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- NAVBAR MOBILE / TOMBOL TOGGLER KHUSUS HP (Hanya muncul di layar kecil) -->
            <nav class="navbar navbar-light bg-white border-bottom d-md-none px-3 py-2">
                <div class="d-flex align-items-center">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora <span class="badge bg-dark fs-6">Admin</span></h4>
                </div>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </nav>

            <!-- SIDEBAR (Menu Asli Admin + Sistem Collapse untuk HP) -->
            <div id="adminSidebar" class="col-md-3 col-lg-2 sidebar collapse d-md-block p-3">
                <div class="d-none d-md-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora <span class="badge bg-dark fs-6">Admin</span></h4>
                </div>
                <div class="text-center mb-4 p-3 rounded-4 bg-light">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-5 mb-2 shadow-sm" style="width: 50px; height: 50px; background-color: #d63384; color: #fff;">AD</div>
                    <h6 class="fw-bold mb-0">Admin Beadora</h6>
                    <small class="text-muted">admin@beadora.com</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link-custom active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link-custom"><i class="bi bi-box-seam"></i> Kelola Produk & Stok</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.create') }}" class="nav-link-custom"><i class="bi bi-plus-circle"></i> Tambah Produk</a></li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link-custom"><i class="bi bi-receipt"></i> Daftar Pesanan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link-custom"><i class="bi bi-people"></i> Data Pelanggan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">✨ Admin Dashboard</h5>
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="bi bi-shop"></i> <span class="d-none d-sm-inline">Lihat Toko</span></a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</button>
                        </form>
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="fw-bold text-dark mb-2 fs-4">Selamat Datang, Admin Beadora! 👋</h3>
                    <p class="text-muted mb-4 small">Ini dashboard admin kamu. Dari sini kamu bisa tambah produk buket bunga, cek stok, dan pantau pesanan masuk.</p>
                    
                    <div class="row g-3 g-md-4 mb-4">
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                                <span class="small uppercase fw-bold">Total Produk</span>
                                <h2 class="fw-bold display-6 mt-2 mb-0">{{ $totalProducts ?? 0 }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #157347 100%);">
                                <span class="small uppercase fw-bold">Total Order</span>
                                <h2 class="fw-bold display-6 mt-2 mb-0">{{ $totalOrders ?? 0 }}</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 text-dark shadow-sm" style="background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%);">
                                <span class="small uppercase fw-bold">Total User</span>
                                <h2 class="fw-bold display-6 mt-2 mb-0">{{ $totalUsers ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>