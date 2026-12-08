<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .sidebar { background: #ffffff; min-height: 100vh; border-right: 1px solid #dee2e6; padding: 20px; }
        .nav-link-custom { color: #495057; padding: 10px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #fdf2f7; color: #d63384; }
        .btn-pink { background-color: #d63384; border-color: #d63384; color: #fff; border-radius: 20px; font-weight: 600; }
        .btn-pink:hover { background-color: #b02a6e; color: #fff; }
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
                    <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link-custom active"><i class="bi bi-box-seam"></i> Kelola Produk & Stok</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.create') }}" class="nav-link-custom"><i class="bi bi-plus-circle"></i> Tambah Produk</a></li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link-custom"><i class="bi bi-receipt"></i> Daftar Pesanan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link-custom"><i class="bi bi-people"></i> Data Pelanggan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">Edit Produk</h3>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                
                <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stok</label>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Produk</label>
                            <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Gambar Produk (Opsional)</label>
                            @if($product->image)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="120" class="rounded shadow-sm">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar produk.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                            <button type="submit" class="btn btn-pink rounded-pill px-4 text-white">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>