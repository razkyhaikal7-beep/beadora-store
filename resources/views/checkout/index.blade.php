<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Checkout & Pembayaran - Beadora Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --pink:#ec4899; --pink-dark:#db2777; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; overflow-x: hidden; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .navbar-brand { font-weight:800; color:var(--pink)!important; }
        
        .header-gradient {
            background: linear-gradient(135deg, #fdf2f7 0%, #f3e5f5 100%);
            border-bottom: 1px solid #dee2e6;
        }

        /* Stepper Progress Bar */
        .step-pill {
            background: #fff;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .step-number {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.7rem;
            color: #fff;
        }

        /* Checkout Card Styling */
        .checkout-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
        }
        @media (min-width: 768px) {
            .checkout-card { padding: 30px; }
        }

        .form-control-custom, .form-select-custom {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
        }
        .form-control-custom:focus, .form-select-custom:focus {
            background-color: #fff;
            border-color: #d63384;
            box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.15);
        }
        .payment-method-box {
            border: 1.5px solid #dee2e6;
            border-radius: 12px;
            padding: 15px;
            transition: all 0.2s;
            cursor: pointer;
        }
        .payment-method-box:hover {
            border-color: #d63384;
            background-color: #fdf2f7;
        }
        .btn-pink {
            background-color: #d63384;
            border-color: #d63384;
            color: #fff;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-pink:hover {
            background-color: #b02a6e;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR ESTETIK -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3 bg-white border-bottom">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand text-decoration-none p-0" href="{{ route('home') }}">
            <div class="d-flex flex-column">
                <span class="fw-bold fs-4" style="font-family: 'Georgia', serif; color: #b02a6e; letter-spacing: -0.5px;">Beadora.Store</span>
                <span class="text-muted text-uppercase" style="font-size: 0.5rem; letter-spacing: 1px;">Art | Bouquet | Accessories</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            <ul class="navbar-nav align-items-center gap-2 gap-lg-3 my-3 my-lg-0 mx-lg-auto">
                <li class="nav-item"><a class="nav-link text-dark px-3" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark px-3" href="{{ route('catalog') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link text-dark px-3" href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>

            <div class="d-flex align-items-center gap-3 justify-content-center mt-3 mt-lg-0">
                @auth
                    @php $unreadCount = Auth::user()->notifications()->where('is_read', false)->count(); @endphp
                    <a href="{{ route('user.notifications') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Notifikasi">
                        <i class="bi bi-bell-fill" style="color: #eab308;"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.6rem; border: 1.5px solid #fff;">{{ $unreadCount }}</span>
                        @endif
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Keranjang">
                    <i class="bi bi-handbag-fill" style="color: #db2777;"></i>
                    @auth
                        @php $cartCount = auth()->user()->carts()->sum('quantity'); @endphp
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">{{ $cartCount > 0 ? $cartCount : 0 }}</span>
                    @else
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">0</span>
                    @endauth
                </a>

                @auth
                    <a href="{{ auth()->user()->role==='admin'?route('admin.dashboard'):route('dashboard') }}" class="text-decoration-none d-flex align-items-center">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px; background-color: #831843; font-weight: 700; font-size: 0.85rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </a>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-pink px-3 py-1 rounded-pill fw-bold">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm px-3 py-1 rounded-pill fw-bold" style="border: 2px solid #d63384; color: #d63384;">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- HEADER BANNER & PROGRESS STEPS -->
<div class="header-gradient py-4 mb-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
            <div>
                <small class="text-success fw-bold text-uppercase" style="letter-spacing: 1px;">Pemesanan Produk Beadora</small>
                <h2 class="fw-bold text-dark mt-1 mb-1 fs-4 fs-md-3">Formulir Checkout & Pembayaran</h2>
                <p class="text-muted small mb-0">Lengkapi detail pengiriman dan metode pembayaran pilihanmu.</p>
            </div>
            <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm mt-2 mt-md-0 small">
                <span class="text-success">●</span> Slot Produksi: Tersedia
            </span>
        </div>

        <!-- 3 Tahapan Checkout -->
        <div class="d-flex flex-wrap gap-2 mt-3">
            <div class="step-pill opacity-75">
                <span class="step-number" style="background-color: #9e4770;">1</span>
                <div>
                    <div class="fw-bold lh-1" style="font-size: 0.78rem;">Shopping Cart</div>
                    <small class="text-muted" style="font-size: 0.65rem;">Detail produk</small>
                </div>
            </div>
            <div class="step-pill border border-primary">
                <span class="step-number" style="background-color: #5e60ce;">2</span>
                <div>
                    <div class="fw-bold lh-1" style="font-size: 0.78rem;">Checkout</div>
                    <small class="text-muted" style="font-size: 0.65rem;">Identitas & Pembayaran</small>
                </div>
            </div>
            <div class="step-pill opacity-75">
                <span class="step-number" style="background-color: #2d6a4f;">3</span>
                <div>
                    <div class="fw-bold lh-1" style="font-size: 0.78rem;">Payment</div>
                    <small class="text-muted" style="font-size: 0.65rem;">Selesaikan pembayaran</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <!-- Kolom Kiri: Informasi Pengiriman & Metode Pembayaran -->
        <div class="col-lg-8">
            
            <!-- Card 1: Data Penerima -->
            <div class="checkout-card">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-person-lines-fill text-pink me-2"></i>1. Informasi Penerima & Alamat</h5>
                <hr class="text-muted opacity-25 mb-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Nama Lengkap Penerima</label>
                    <input type="text" name="customer_name" class="form-control form-control-custom" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required placeholder="Nama lengkap sesuai identitas">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold small text-dark">Nomor WhatsApp / Telepon</label>
                        <input type="text" name="customer_phone" class="form-control form-control-custom" value="{{ old('customer_phone') }}" required placeholder="Contoh: 0838xxxxxxxx">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold small text-dark">Kota / Kabupaten</label>
                        <input type="text" name="city" class="form-control form-control-custom" value="{{ old('city') }}" required placeholder="Contoh: Sukabumi / Bandung">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Alamat Lengkap Pengiriman</label>
                    <textarea name="address" rows="2" class="form-control form-control-custom" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan...">{{ old('address') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Catatan Pesanan (Opsional)</label>
                    <input type="text" name="notes" class="form-control form-control-custom" value="{{ old('notes') }}" placeholder="Contoh: Warna pita pink, kartu ucapan: Happy Birthday">
                </div>
            </div>

            <!-- Card 2: Pengiriman & Pembayaran -->
            <div class="checkout-card">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-truck text-pink me-2"></i>2. Pengiriman & Pembayaran</h5>
                <hr class="text-muted opacity-25 mb-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Metode Pengiriman (Kurir)</label>
                    <select name="shipping_method" class="form-select form-select-custom" required>
                        <option value="">-- Pilih Kurir Pengiriman --</option>
                        <option value="Reguler (JNE/J&T - 2-3 Hari)">Reguler (JNE / J&T - 2-3 Hari)</option>
                        <option value="Same Day (Gosend/Grab Instant)">Same Day (Gosend / Grab Instant)</option>
                        <option value="Ambil ke Toko / COD">Ambil ke Toko Langsung</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-dark">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select form-select-custom" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="QRIS (All E-Wallet)">QRIS (GoPay, OVO, DANA, SeaBank, ShopeePay)</option>
                        <option value="Transfer Bank / DANA">Transfer Manual (M-Banking)</option>
                    </select>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Ringkasan Pesanan -->
        <div class="col-lg-4">
            <div class="checkout-card sticky-top" style="top: 90px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-receipt text-pink me-2"></i>Ringkasan Pesanan</h5>
                <hr class="text-muted opacity-25 mb-3">

                <div class="d-flex justify-content-between mb-2 small text-muted">
                    <span>Total Jenis Produk</span>
                    <strong class="text-dark">{{ $carts->count() }} Produk</strong>
                </div>
                <div class="d-flex justify-content-between mb-2 small text-muted">
                    <span>Total Kuantitas</span>
                    <strong class="text-dark">{{ $carts->sum('quantity') }} Pcs</strong>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold text-dark">Total Pembayaran</span>
                    <strong class="text-pink fs-5">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                </div>

                <button type="submit" class="btn btn-pink w-100 py-2.5 fw-bold shadow-sm">
                    Buat Pesanan & Bayar <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>