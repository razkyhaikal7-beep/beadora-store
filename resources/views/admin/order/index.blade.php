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
        .nav-link-custom:hover,
        .nav-link-custom.active {
            background-color: #fdf2f7;
            color: #d63384;
        }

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

        .status-select {
            min-width: 145px;
            border-radius: 10px;
            font-size: 0.82rem;
        }
        .status-select:focus {
            border-color: #d63384;
            box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.15);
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

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="min-width: 780px;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 11%;">ID Order</th>
                                    <th style="width: 18%;">Invoice</th>
                                    <th style="width: 17%;">Nama Pemesan</th>
                                    <th style="width: 15%;">Total Harga</th>
                                    <th style="width: 16%;">Status Saat Ini</th>
                                    <th style="width: 23%;">Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($orders) && count($orders) > 0)
                                    @foreach($orders as $order)
                                        @php
                                            $currentStatus = $order->status ?? 'pending';
                                            $statusMap = [
                                                'pending'    => ['label' => 'Pending',  'class' => 'bg-warning text-dark'],
                                                'processing' => ['label' => 'Diproses', 'class' => 'bg-info text-dark'],
                                                'shipping'   => ['label' => 'Dikirim',  'class' => 'bg-primary'],
                                                'completed'  => ['label' => 'Selesai',  'class' => 'bg-success'],
                                                'cancelled'  => ['label' => 'Batal',    'class' => 'bg-danger'],
                                            ];
                                            $badge = $statusMap[$currentStatus] ?? ['label' => ucfirst($currentStatus), 'class' => 'bg-secondary'];
                                            $isPaid = ($order->payment_status ?? 'unpaid') === 'paid';
                                        @endphp
                                        <tr>
                                            <td class="fw-bold">#ORD-{{ $order->id ?? '' }}</td>
                                            <td><small class="text-muted">{{ $order->invoice_number ?? '-' }}</small></td>
                                            <td>{{ $order->customer_name ?? ($order->user->name ?? 'Tamu') }}</td>
                                            <td class="fw-bold text-dark">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</td>
                                            <td>
                                                <div class="d-flex flex-column align-items-start gap-1">
                                                    <span class="badge {{ $badge['class'] }} rounded-pill px-2 py-1">
                                                        {{ $badge['label'] }}
                                                    </span>
                                                    <small class="{{ $isPaid ? 'text-success fw-semibold' : 'text-muted' }}">
                                                        <i class="bi {{ $isPaid ? 'bi-check-circle-fill' : 'bi-clock' }}"></i>
                                                        {{ $isPaid ? 'Lunas' : 'Belum Lunas' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="form-select form-select-sm status-select" aria-label="Pilih status pesanan">
                                                        <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="processing" {{ $currentStatus === 'processing' ? 'selected' : '' }}>Diproses</option>
                                                        <option value="shipping" {{ $currentStatus === 'shipping' ? 'selected' : '' }}>Dikirim</option>
                                                        <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-dark btn-sm rounded-3 px-3">
                                                        Simpan
                                                    </button>
                                                </form>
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