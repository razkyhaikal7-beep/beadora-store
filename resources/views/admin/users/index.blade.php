<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Admin Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .sidebar { background: #ffffff; min-height: 100vh; border-right: 1px solid #dee2e6; padding: 20px; }
        .nav-link-custom { color: #495057; padding: 10px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #fdf2f7; color: #d63384; }
        .content-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); background: #fff; padding: 30px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
                <div class="d-flex align-items-center mb-4 px-2">
                    <h4 class="fw-bold mb-0"><span class="brand-pink">Be</span>adora <span class="badge bg-dark fs-6">Admin</span></h4>
                </div>
                <div class="text-center mb-4 p-3 rounded-4 bg-light">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-5 mb-2 shadow-sm" style="width: 50px; height: 50px; background-color: #d63384; color: #fff;">AD</div>
                    <h6 class="fw-bold mb-0">Admin Beadora</h6>
                    <small class="text-muted">admin@beadora.com</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link-custom"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link-custom"><i class="bi bi-box-seam"></i> Kelola Produk & Stok</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.create') }}" class="nav-link-custom"><i class="bi bi-plus-circle"></i> Tambah Produk</a></li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link-custom"><i class="bi bi-receipt"></i> Daftar Pesanan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link-custom active"><i class="bi bi-people"></i> Data Pelanggan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark">👥 Data Pelanggan Terdaftar</h5>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Dashboard</a>
                </div>

                <div class="content-card">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Peran (Role)</th>
                                    <th>Bergabung Sejak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }}">
                                                {{ ucfirst($user->role ?? 'user') }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>