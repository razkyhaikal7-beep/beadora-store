<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --pink:#ec4899; --pink-dark:#db2777; }
        body { background:#fafafa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-brand { font-weight:800; color:var(--pink)!important; }
        
        /* Perbaikan styling card cart agar rapi di HP */
        .cart-item { background:#fff; border-radius:12px; padding:15px; margin-bottom:15px; box-shadow:0 2px 8px rgba(0,0,0,.05); }
        .cart-item img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
        .qty-input { width:70px; text-align:center; }
        .btn-pink { background:var(--pink); color:#fff; border:none; border-radius: 25px; font-weight: 600; }
        .btn-pink:hover { background:var(--pink-dark); color:#fff; }
        .text-pink { color: var(--pink-dark) !important; }

        .header-gradient {
            background: linear-gradient(135deg, #fdf2f7 0%, #f3e5f5 100%);
            border-bottom: 1px solid #dee2e6;
        }
        .step-pill {
            background: #fff;
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.75rem;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR ESTETIK -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3 bg-white border-bottom">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-4">
            <a class="navbar-brand text-decoration-none p-0" href="{{ route('home') }}">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4" style="font-family: 'Georgia', serif; color: #b02a6e; letter-spacing: -0.5px;">Beadora.Store</span>
                    <span class="text-muted text-uppercase" style="font-size: 0.55rem; letter-spacing: 1px;">Art | Bouquet | Accessories</span>
                </div>
            </a>
        </div>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            <ul class="navbar-nav align-items-center gap-3 my-3 my-lg-0 mx-lg-auto">
                <li class="nav-item"><a class="nav-link text-dark fw-bold px-3" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark fw-semibold px-3" href="{{ route('catalog') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link text-dark fw-semibold px-3" href="#kontak">Kontak</a></li>
            </ul>

            <div class="d-flex align-items-center gap-3 justify-content-center mt-3 mt-lg-0">
                <a href="{{ route('user.notifications') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Notifikasi">
                    <i class="bi bi-bell-fill" style="color: #eab308;"></i>
                    @php $unreadCount = Auth::user()->notifications()->where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.6rem; border: 1.5px solid #fff;">{{ $unreadCount }}</span>
                    @endif
                </a>

                <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Keranjang">
                    <i class="bi bi-handbag-fill" style="color: #db2777;"></i>
                    @auth
                        @php $cartCount = auth()->user()->carts()->sum('quantity'); @endphp
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">{{ $cartCount }}</span>
                    @else
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">0</span>
                    @endauth
                </a>

                @auth
                    <a href="{{ auth()->user()->role==='admin'?route('admin.dashboard'):route('dashboard') }}" class="text-decoration-none d-flex align-items-center" title="Dashboard Akun">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; background-color: #831843; font-weight: 700; font-size: 0.9rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </a>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-pink px-3 py-1 rounded-pill fw-bold">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-pink px-3 py-1 rounded-pill fw-bold">Daftar</a>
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
                <small class="text-success fw-bold text-uppercase" style="letter-spacing: 1px;">Pemesanan Product Beadora</small>
                <h2 class="fw-bold text-dark mt-1 mb-1">Formulir Pemesanan & Rincian Pembayaran</h2>
                <p class="text-muted small mb-0">Lengkapi detail karyamu agar setiap pesanan handmade dapat kami wujudkan dengan teliti.</p>
            </div>
            <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm mt-2 mt-md-0">
                <span class="text-success">●</span> Slot Produksi Hari Ini: Tersedia (5/10)
            </span>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <div class="step-pill border border-primary">
                <span class="step-number" style="background-color: #9e4770;">1</span>
                <div>
                    <div class="fw-bold lh-1">Shopping Cart</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Detail product yang dipilih</small>
                </div>
            </div>
            <div class="step-pill opacity-75">
                <span class="step-number" style="background-color: #5e60ce;">2</span>
                <div>
                    <div class="fw-bold lh-1">Checkout</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Identitas & Kontak Pembeli</small>
                </div>
            </div>
            <div class="step-pill opacity-75">
                <span class="step-number" style="background-color: #2d6a4f;">3</span>
                <div>
                    <div class="fw-bold lh-1">Order Complete</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Pesanan diproses</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($carts->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size:4rem; color:#ccc;"></i>
            <p class="text-muted mt-3">Keranjangmu masih kosong.</p>
            <a href="{{ route('home') }}" class="btn btn-pink px-4">Mulai Belanja</a>
        </div>
    @else
        <div class="row g-4">
            <!-- DAFTAR ITEM KERANJANG -->
            <div class="col-lg-8">
                @foreach($carts as $cart)
                    <div class="cart-item">
                        <!-- Menggunakan Flex Column di HP, dan Row ke samping di MD ke atas -->
                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3">
                            
                            <!-- Bagian Gambar & Nama Produk -->
                            <div class="d-flex align-items-center gap-3 w-100">
                                <img src="{{ $cart->product->image ? asset('storage/'.$cart->product->image) : 'https://picsum.photos/seed/'.$cart->product->id.'/100' }}" alt="{{ $cart->product->name }}">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold text-dark">{{ $cart->product->name }}</h6>
                                    <p class="text-pink mb-0 fw-bold">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Bagian Tombol Qty & Hapus (Akan turun ke bawah di HP agar tidak sempit) -->
                            <div class="d-flex align-items-center justify-content-between justify-content-md-end w-100 w-md-auto gap-2 border-top border-md-top-0 pt-2 pt-md-0 mt-1 mt-md-0">
                                <form method="POST" action="{{ route('cart.update', $cart->id) }}" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}" class="form-control form-control-sm qty-input">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Update Qty">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('cart.destroy', $cart->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Item">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('cart.clear') }}" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-trash3 me-1"></i> Kosongkan Keranjang
                    </button>
                </form>
            </div>

            <!-- RINGKASAN BELANJA -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2 text-muted">
                            <span>Total Item</span>
                            <span class="fw-semibold text-dark">{{ $carts->sum('quantity') }} pcs</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold text-dark">Total Harga</span>
                            <strong class="text-pink fs-5">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-pink w-100 py-2 shadow-sm">Lanjut ke Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>