<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Beadora E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .sidebar { background: #ffffff; min-height: 100vh; border-right: 1px solid #dee2e6; padding: 20px; }
        .nav-link-custom { color: #495057; padding: 10px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #fdf2f7; color: #d63384; }
        .content-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); background: #fff; padding: 30px; }
        .avatar-box { width: 55px; height: 55px; background-color: #d63384; color: #fff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem; }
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
                    <li class="nav-item"><a href="{{ route('user.orders') }}" class="nav-link-custom active"><i class="bi bi-receipt"></i> Pesanan Saya</a></li>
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
                    <li class="nav-item"><a href="{{ route('user.settings') }}" class="nav-link-custom"><i class="bi bi-gear"></i> Pengaturan</a></li>
                </ul>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-0 text-dark">📦 Riwayat Pesanan Saya</h5>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Dashboard</a>
                </div>

                @foreach($orders as $order)
                <div class="card content-card mb-4 border-0 shadow-sm rounded-4 p-4">
                    <!-- Header Card: Invoice & Status Badge -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <div>
                            <span class="fw-bold text-dark fs-5">{{ $order->invoice_number }}</span>
                            <small class="text-muted d-block"><i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </div>
                        <div>
                            @if($order->status == 'unpaid' || $order->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Konfirmasi</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Sedang Diproses</span>
                            @elseif($order->status == 'shipping')
                                <span class="badge bg-primary px-3 py-2 rounded-pill">Sedang Dikirim</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill">Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <!-- STEP PROGRESS BAR (Indikator Garis & Lingkaran ala Shopee) -->
                    @if($order->status != 'unpaid' && $order->status != 'cancelled')
                    <div class="px-4 py-3 my-3 bg-light rounded-3">
                        <div class="row text-center position-relative">
                            <!-- Garis Penghubung -->
                            <div class="position-absolute top-50 start-50 translate-middle w-75 d-none d-md-block" style="height: 3px; background-color: #dee2e6; z-index: 1;"></div>
                            
                            <!-- Step 1: Diproses -->
                            <div class="col-4 position-relative" style="z-index: 2;">
                                <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 35px; height: 35px; background-color: {{ in_array($order->status, ['processing', 'shipping', 'completed']) ? '#d63384' : '#6c757d' }};">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <small class="d-block mt-2 fw-semibold text-dark">Diproses</small>
                            </div>

                            <!-- Step 2: Dikirim -->
                            <div class="col-4 position-relative" style="z-index: 2;">
                                <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 35px; height: 35px; background-color: {{ in_array($order->status, ['shipping', 'completed']) ? '#d63384' : '#6c757d' }};">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <small class="d-block mt-2 fw-semibold text-dark">Dikirim</small>
                            </div>

                            <!-- Step 3: Selesai -->
                            <div class="col-4 position-relative" style="z-index: 2;">
                                <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 35px; height: 35px; background-color: {{ $order->status == 'completed' ? '#198754' : '#6c757d' }};">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <small class="d-block mt-2 fw-semibold text-dark">Selesai</small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Footer Card: Total Harga & Tombol Konfirmasi User -->
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <div>
                            <small class="text-muted">Total Pembayaran:</small>
                            <h5 class="fw-bold text-dark mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                        </div>

                        <div class="d-flex gap-2">
                            <!-- Tombol jika status sedang dikirim, user bisa klik pesanan diterima -->
                            @if($order->status == 'shipping')
                                <form action="{{ route('user.orders.complete', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-semibold" onclick="return confirm('Konfirmasi bahwa pesanan sudah kamu terima dengan baik?')">
                                        <i class="bi bi-check-circle me-1"></i> Pesanan Diterima
                                    </button>
                                </form>
                            @endif

                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#orderDetailModal-{{ $order->id }}">
                                Detail
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Pesanan -->
                <div class="modal fade" id="orderDetailModal-{{ $order->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">
                            <div class="modal-header border-0 pb-0">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0">{{ $order->invoice_number }}</h5>
                                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded-3 h-100">
                                            <small class="text-muted d-block">Metode & Status Pembayaran</small>
                                            <div class="fw-semibold text-dark">{{ $order->payment_method ?? '-' }}</div>
                                            @php $isPaid = ($order->payment_status ?? 'unpaid') === 'paid'; @endphp
                                            <span class="badge {{ $isPaid ? 'bg-success' : 'bg-warning text-dark' }} mt-1">
                                                {{ $isPaid ? 'Lunas (Paid)' : 'Belum Lunas (Unpaid)' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded-3 h-100">
                                            <small class="text-muted d-block">Alamat Pengiriman</small>
                                            <div class="small text-dark" style="white-space: pre-line;">{{ $order->shipping_address ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Produk</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($order->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? ($item->product_name ?? 'Produk') }}</td>
                                                    <td class="text-center">{{ $item->quantity ?? 1 }}</td>
                                                    <td class="text-end">
                                                        Rp {{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted py-3">Detail item tidak tersedia.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3">
                                    <span class="fw-semibold text-muted">Total Pembayaran</span>
                                    <h5 class="fw-bold text-dark mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-dark btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>