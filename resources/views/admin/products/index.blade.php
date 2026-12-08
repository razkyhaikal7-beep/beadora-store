<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk & Stok - Admin Beadora</title>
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
        .table-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            background: #fff;
            overflow: hidden;
            padding: 20px;
        }
        @media (min-width: 768px) {
            .table-card {
                padding: 30px;
            }
        }
        .product-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- NAVBAR MOBILE / TOMBOL TOGGLER KHUSUS HP -->
            <nav class="navbar navbar-light bg-white border-bottom d-md-none px-3 py-2">
                <div class="d-flex align-items-center">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora <span class="badge bg-dark fs-6">Admin</span></h4>
                </div>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </nav>

            <!-- SIDEBAR KIRI (Collapse di HP, Tampil Permanen di Laptop/Desktop) -->
            <div id="adminSidebar" class="col-md-3 col-lg-2 sidebar collapse d-md-block p-3">
                <div class="d-none d-md-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora <span class="badge bg-dark fs-6">Admin</span></h4>
                </div>

                <div class="text-center mb-4 p-3 rounded-4 bg-light">
                    <div class="bg-pink text-white rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-5 mb-2 shadow-sm" style="width: 50px; height: 50px; background-color: #d63384; color: #fff;">
                        AD
                    </div>
                    <h6 class="fw-bold mb-0">Admin Beadora</h6>
                    <small class="text-muted">admin@beadora.com</small>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}" class="nav-link-custom active">
                            <i class="bi bi-box-seam"></i> Kelola Produk & Stok
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.create') }}" class="nav-link-custom">
                            <i class="bi bi-plus-circle"></i> Tambah Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.orders.index') }}" class="nav-link-custom">
                            <i class="bi bi-receipt"></i> Daftar Pesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link-custom">
                            <i class="bi bi-people"></i> Data Pelanggan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KONTEN UTAMA KANAN -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                
                <!-- Top Bar Nav -->
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">✨ Daftar & Kelola Produk</h5>
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-shop"></i> <span class="d-none d-sm-inline">Lihat Toko</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</button>
                        </form>
                    </div>
                </div>

                <!-- Notifikasi Sukses -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Tabel Kelola Produk -->
                <div class="table-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1 fs-5">Semua Produk Beadora</h5>
                            <p class="text-muted small mb-0">Kelola harga, stok, serta lakukan perubahan atau penghapusan data produk di sini.</p>
                        </div>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-pink shadow-sm px-4">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="text-center">Aksi (Edit / Hapus)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/50' }}" 
                                                 alt="{{ $product->name }}" class="product-thumbnail shadow-sm">
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $product->name }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $product->category->name ?? 'Tanpa Kategori' }}</span>
                                        </td>
                                        <td class="fw-bold brand-pink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge {{ $product->stock < 10 ? 'bg-danger' : 'bg-success' }}">
                                                {{ $product->stock }} Pcs
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Tombol Edit / Update -->
                                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                
                                                <!-- Tombol Hapus / Delete -->
                                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }} ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                            Belum ada produk yang ditambahkan. Silakan klik tombol "Tambah Produk".
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>