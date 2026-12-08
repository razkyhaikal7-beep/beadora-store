<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Beadora Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* NAVBAR */
        .navbar { background:#fff; }
        .navbar-brand { font-weight:800; font-size:1.6rem; color:#b02a6e!important; }
        .nav-link { color:#555; font-weight:500; }
        .nav-link.active,.nav-link:hover { color:#b02a6e; }

        .filter-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .category-pill {
            background: white;
            border: 1px solid #ddd;
            border-radius: 20px;
            padding: 5px 14px;
            margin-right: 5px;
            margin-bottom: 8px;
            display: inline-block;
            text-decoration: none;
            color: #555;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        .category-pill:hover, .category-pill.active {
            background: #d63384;
            color: white;
            border-color: #d63384;
        }
        .product-card-catalog {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            position: relative;
            height: 100%;
        }
        .product-card-catalog:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        /* Responsif Tinggi Gambar Kartu Produk */
        .product-card-catalog img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        @media (min-width: 768px) {
            .product-card-catalog img {
                height: 220px;
            }
        }
        .wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            cursor: pointer;
            color: #d63384;
        }
        .product-card-catalog .card-body {
            padding: 12px;
        }
        .product-card-catalog .product-name {
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 6px;
            height: 36px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .price-original {
            text-decoration: line-through;
            color: #999;
            font-size: 0.78rem;
        }
        .price-discount {
            color: #d63384;
            font-weight: bold;
            font-size: 1rem;
        }
        .badge-discount {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #d63384;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body class="bg-light">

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
                <li class="nav-item"><a class="nav-link active text-dark fw-bold px-3" href="{{ route('catalog') }}">Produk</a></li>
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
                        <a href="{{ route('login') }}" class="btn btn-sm btn-pink px-3 py-1 rounded-pill fw-bold" style="background:#d63384; color:#fff;">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm px-3 py-1 rounded-pill fw-bold" style="border: 2px solid #d63384; color: #d63384;">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- ========== FILTER BAR ========== -->
<div class="container my-4">
    <div class="filter-bar">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <h6 class="fw-bold mb-2 text-dark">Kategori Produk</h6>
                <div class="d-flex flex-wrap">
                    <a href="{{ route('catalog') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">Semua</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog', ['category' => $cat->id]) }}" class="category-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <form method="GET" action="{{ route('catalog') }}" class="row g-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="col-6">
                        <select name="sort" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                            <option value="">Urutan</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Paling Popular</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="price_range" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                            <option value="">Semua Harga</option>
                            <option value="low" {{ request('price_range') == 'low' ? 'selected' : '' }}>< Rp 50.000</option>
                            <option value="medium" {{ request('price_range') == 'medium' ? 'selected' : '' }}>Rp 50k - 150k</option>
                            <option value="high" {{ request('price_range') == 'high' ? 'selected' : '' }}>Rp 150.000+</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========== GRID PRODUK (2 Kolom di HP, 4 Kolom di Desktop) ========== -->
    <div class="row g-3 g-md-4">
        @forelse($products as $product)
            <div class="col-6 col-md-3">
                <div class="product-card-catalog">
                    <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                    
                    @if($product->stock < 10 && $product->stock > 0)
                        <span class="badge-discount">Sisa {{ $product->stock }}</span>
                    @endif

                    <a href="{{ route('product.show', $product->id) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x220?text=No+Image' }}" alt="{{ $product->name }}">
                    </a>
                    
                    <div class="card-body">
                        <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                            <h6 class="product-name">{{ $product->name }}</h6>
                        </a>

                        <div class="mb-1">
                            <span class="price-original">Rp {{ number_format($product->price * 1.2, 0, ',', '.') }}</span>
                            <div class="price-discount">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted">Tidak ada produk yang ditemukan dalam kategori ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links() }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
