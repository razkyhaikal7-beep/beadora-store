<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin Beadora</title>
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
                    <li class="nav-item"><a href="{{ route('admin.products.create') }}" class="nav-link-custom active"><i class="bi bi-plus-circle"></i> Tambah Produk</a></li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link-custom"><i class="bi bi-receipt"></i> Daftar Pesanan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link-custom"><i class="bi bi-people"></i> Data Pelanggan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark">✨ Tambah Produk Baru</h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Kembali</a>
                </div>

                <div class="content-card">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Buket Mawar Pink" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach(\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" name="price" class="form-control" placeholder="100000" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stock" class="form-control" placeholder="10" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Foto Produk</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Tulis deskripsi produk..."></textarea>
                        </div>
                        <!-- Checkbox Produk Unggulan -->
                        <div class="mb-4">
                            <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} style="cursor: pointer;">
                                <label class="form-check-label fw-bold text-dark" for="is_featured" style="cursor: pointer;">
                                    Tambahkan produk di Produk Unggulan (Tampil di Home Page)
                                </label>
                                <div class="form-text text-muted small ms-4">
                                    Jika diaktifkan, produk ini akan langsung muncul di bagian Produk Unggulan pada halaman utama toko.
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-pink px-4 py-2">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>