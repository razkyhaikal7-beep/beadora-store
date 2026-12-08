<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Admin Beadora</title>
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
        
        .content-card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.04); 
            background: #fff; 
            padding: 20px; 
        }
        @media (min-width: 768px) {
            .content-card { padding: 30px; }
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

            <!-- SIDEBAR (Collapse di HP, Tampil Permanen di Laptop/Desktop) -->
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
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link-custom"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link-custom"><i class="bi bi-box-seam"></i> Kelola Produk & Stok</a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.create') }}" class="nav-link-custom"><i class="bi bi-plus-circle"></i> Tambah Produk</a></li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link-custom active"><i class="bi bi-receipt"></i> Daftar Pesanan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link-custom"><i class="bi bi-people"></i> Data Pelanggan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">📦 Daftar Pesanan Masuk</h5>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Dashboard</a>
                </div>

                <div class="content-card">
                    {{-- Notifikasi Berhasil --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table align-middle" style="min-width: 750px;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 10%;">ID Order</th>
                                    <th style="width: 18%;">Invoice</th>
                                    <th style="width: 15%;">Nama Pemesan</th>
                                    <th style="width: 15%;">Total Harga</th>
                                    <th style="width: 12%;">Status</th>
                                    <th style="width: 30%;">Aksi & Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($orders) && count($orders) > 0)
                                    @foreach($orders as $order)
                                        <tr>
                                            <td class="fw-bold">#ORD-{{ $order->id ?? '' }}</td>
                                            <td><small class="text-muted">{{ $order->invoice_number ?? '-' }}</small></td>
                                            <td>{{ $order->customer_name ?? ($order->user->name ?? 'Tamu') }}</td>
                                            <td class="fw-bold text-dark">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</td>
                                            <td>
                                                @php
                                                    $currentStatus = $order->status ?? 'pending';
                                                    if ($currentStatus == 'pending') {
                                                        $statusClass = 'bg-warning text-dark';
                                                    } elseif ($currentStatus == 'processing') {
                                                        $statusClass = 'bg-info text-dark';
                                                    } elseif ($currentStatus == 'shipping') {
                                                        $statusClass = 'bg-primary';
                                                    } elseif ($currentStatus == 'completed') {
                                                        $statusClass = 'bg-success';
                                                    } elseif ($currentStatus == 'cancelled') {
                                                        $statusClass = 'bg-danger';
                                                    } else {
                                                        $statusClass = 'bg-secondary';
                                                    }
                                                @endphp
                                                <span class="badge {{ $statusClass }}">
                                                    {{ ucfirst($currentStatus) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-2" style="width: 100%; max-width: 210px;">
                                                    <!-- Form Ubah Status -->
                                                    <form action="{{ route('admin.orders.index') }}" method="GET" class="input-group input-group-sm">
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <select name="status" class="form-select form-select-sm rounded-start-pill ps-2" style="font-size: 0.78rem;">
                                                            <option value="pending" {{ $currentStatus == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="processing" {{ $currentStatus == 'processing' ? 'selected' : '' }}>Diproses</option>
                                                            <option value="shipping" {{ $currentStatus == 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                                            <option value="completed" {{ $currentStatus == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                            <option value="cancelled" {{ $currentStatus == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-dark btn-sm rounded-end-pill px-2" style="font-size: 0.75rem;">Simpan</button>
                                                    </form>

                                                    <!-- Tombol Verifikasi Pembayaran -->
                                                    @if($order->payment_status !== 'paid')
                                                        <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST" class="m-0">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-success btn-sm rounded-pill w-100 fw-bold py-1 shadow-sm" style="font-size: 0.72rem;">
                                                                <i class="bi bi-whatsapp me-1"></i> Verifikasi Pembayaran
                                                            </button>
                                                        </form>
                                                    @else
                                                        <div class="text-success fw-bold text-center py-1 bg-light rounded-pill border border-success-subtle" style="font-size: 0.72rem;">
                                                            <i class="bi bi-check-circle-fill me-1"></i> Lunas (Paid)
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>   
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                            Belum ada pesanan masuk dari user.
                                        </td>
                                    </tr>
                                @endif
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