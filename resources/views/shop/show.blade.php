<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Beadora</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .brand-pink {
            color: #d63384 !important;
            font-weight: 800;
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
            border-color: #b02a6e;
            color: #fff;
        }
        .btn-consult {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-consult:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: #fff;
        }
        .product-main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
            background: #fff;
        }
        .product-img {
            border-radius: 15px;
            object-fit: cover;
            width: 100%;
            height: 420px;
        }
        .wishlist-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            color: #d63384;
            font-size: 1.2rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .wishlist-btn:hover {
            transform: scale(1.1);
        }
        /* Footer Footer Beadora ala Referensi */
        .footer-banner {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            border-top: 1px solid #f3e5f5;
            padding: 40px 0 20px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<!-- NAVBAR ESTETIK BARU -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3 bg-white border-bottom">
    <div class="container d-flex align-items-center justify-content-between">
        
        <!-- BAGIAN KIRI: Logo & Search Bar -->
        <div class="d-flex align-items-center gap-4">
            <!-- Brand / Logo -->
            <a class="navbar-brand text-decoration-none p-0" href="{{ route('home') }}">
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4" style="font-family: 'Georgia', serif; color: #b02a6e; letter-spacing: -0.5px;">Beadora.Store</span>
                    <span class="text-muted text-uppercase" style="font-size: 0.55rem; letter-spacing: 1px;">Art | Bouquet | Accessories</span>
                </div>
            </a>

            <!-- Search Bar (Hanya tampil di layar Desktop/MD ke atas) 
            <div class="d-none d-md-flex align-items-center position-relative">
                <input type="text" class="form-control rounded-pill ps-4 pe-3 py-1 text-muted border" placeholder="Cari..." style="background-color: #f8f9fa; font-size: 0.85rem; width: 220px; border-color: #eee !important;">
                <i class="bi bi-search position-absolute end-0 me-3 text-danger small" style="pointer-events: none;"></i>
            </div> -->
        </div>

        <!-- Tombol Toggler untuk HP (Mobile) -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- BAGIAN TENGAH & KANAN: Menu & Ikon Aksi -->
        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            
            <!-- Menu Navigasi Tengah -->
            <ul class="navbar-nav align-items-center gap-3 my-3 my-lg-0 mx-lg-auto">
                <li class="nav-item">
                    <a class="nav-link active text-dark fw-bold px-3" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-semibold px-3" href="{{ route('catalog') }}">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-semibold px-3" href="#kontak">Kontak</a>
                </li>
            </ul>

            <!-- Bagian Kanan: Notifikasi, Keranjang, & Profil -->
            <div class="d-flex align-items-center gap-3 justify-content-center mt-3 mt-lg-0">
                
                <!-- Ikon Notifikasi (Lonceng dengan Badge 0) -->
                <a href="{{ route('user.notifications') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Notifikasi">
                    <i class="bi bi-bell-fill" style="color: #eab308;"></i>
                    @php 
                        $unreadCount = Auth::user()->notifications()->where('is_read', false)->count(); 
                        @endphp
                        @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.6rem; border: 1.5px solid #fff;">
                        {{ $unreadCount }}
                    </span>
                    @endif
                </a>

                <!-- Ikon Keranjang Belanja -->
                <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Keranjang">
                    <i class="bi bi-handbag-fill" style="color: #db2777;"></i>
                    @auth
                        @php 
                            $cartCount = auth()->user()->carts()->sum('quantity'); 
                        @endphp
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">
                                0
                            </span>
                        @endif
                    @else
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">
                            0
                        </span>
                    @endauth
                </a>

                <!-- Foto Profil / Akun Auth -->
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

    <!-- ========== KONTEN UTAMA DETAIL PRODUK (Gaya Referensi) ========== -->
    <div class="container py-5">
        <div class="card product-main-card p-4 p-md-5">
            <div class="row g-5 align-items-start">
                
                <!-- KOLOM KIRI: FOTO, WISHLIST, KUANTITAS, & TOMBOL AKSI -->
                <div class="col-md-5 position-relative">
                    <div class="position-relative">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img shadow-sm">
                        @else
                            <img src="https://via.placeholder.com/400x420?text=Beadora+Product" alt="Placeholder" class="product-img shadow-sm">
                        @endif

                        <!-- Tombol Wishlist Bulat di Pojok Kanan Atas Foto -->
                        <button class="wishlist-btn" title="Wishlist">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <!-- Kontrol Kuantitas & Tombol Add to Cart -->
                    <div class="d-flex align-items-center gap-2 mt-4">
                        <div class="input-group" style="width: 120px;">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="decrementQty()">-</button>
                            <input type="text" id="quantity" class="form-control text-center fw-bold form-control-sm" value="1" readonly>
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="incrementQty()">+</button>
                        </div>
                        <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1 m-0">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" id="cart_quantity" value="1">
                            <button type="submit" class="btn btn-pink w-100 py-2 shadow-sm">
                                <i class="bi bi-bag-plus me-1"></i> Add to Cart
                            </button>
                        </form>
                    </div>

                    <!-- Tombol Buy Now & Konsultasi Desain -->
                    <div class="d-grid gap-2 mt-3">
                        <!-- Form untuk Tombol Buy Now -->
                        <form action="{{ route('cart.buy-now', $product->id) }}" method="POST">
                            @csrf
                            <!-- Input quantity tersembunyi atau terikat dengan tombol plus-minus jumlah produk -->
                            <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
                            
                            <button type="submit" class="btn w-100 py-2.5 rounded-pill fw-bold text-white shadow-sm" style="background-color: #d63384;">
                                <i class="bi bi-bag-check-fill me-2"></i> Buy Now &rarr;
                            </button>
                        </form>
                        <a href="https://wa.me/6283821728279?text=Halo%2C%20saya%20ingin%20konsultasi%20desain%20untuk%20produk%20{{ urlencode($product->name) }}" target="_blank" class="btn btn-consult py-2 shadow-sm">
                            <i class="bi bi-whatsapp me-1"></i> Konsultasi Desain
                        </a>
                    </div>
                </div>

                <!-- KOLOM KANAN: INFORMASI DETAIL PRODUK (Persis Referensi) -->
                <div class="col-md-7">
                    <span class="text-uppercase text-muted small fw-bold tracking-wider">
                        {{ $product->category->name ?? 'Accessories' }}
                    </span>
                    <h1 class="fw-bold fs-2 text-dark mt-1">{{ $product->name }}</h1>
                    
                    <!-- Rating Bintang -->
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <span class="text-dark fw-bold ms-1">5.0</span>
                    </div>

                    <!-- Harga -->
                    <h2 class="fw-bold brand-pink mb-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h2>

                    <!-- Deskripsi Produk -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark">✨ Deskripsi Produk ✨</h6>
                        <p class="text-muted" style="line-height: 1.6;">
                            {{ $product->description ?? 'Produk handmade eksklusif ini dibuat dengan bahan berkualitas dan desain eksklusif. Nyaman dipakai sehari-hari, desainnya unik dan elegan, cocok untuk berbagai gaya, mulai dari kasual hingga formal.' }}
                        </p>
                    </div>

                    <!-- Keunggulan -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark">✨ Keunggulan:</h6>
                        <ul class="list-unstyled text-muted mb-0" style="line-height: 1.8;">
                            <li>✔ Handmade & Desain Eksklusif</li>
                            <li>✔ Material Premium Pilihan</li>
                            <li>✔ Fleksibel & Nyaman Dipakai, cocok untuk berbagai ukuran</li>
                            <li>✔ Cocok untuk hadiah atau koleksi pribadi</li>
                        </ul>
                    </div>

                    <!-- Spesifikasi -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark">✨ Spesifikasi:</h6>
                        <p class="text-muted mb-0">
                            Bahan: Material Premium (Manik-manik pilihan, tali elastis kuat, dll)<br>
                            Stok Tersedia: {{ $product->stock }} Pcs
                        </p>
                    </div>

                    <p class="text-muted fst-italic small mt-4">
                        Tambahkan produk cantik ini ke koleksi aksesorismu dan tampil lebih *stylish* setiap hari! ✨💖
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- ========== FOOTER BAWAH (Estetik ala Referensi) ========== -->
    <footer class="footer-banner text-dark">
        <div class="container text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0">
                    <h5 class="brand-pink fw-bold">Beadora Store</h5>
                    <p class="text-muted small mb-0">
                        Spesialis aksesoris manik, buket bunga, snack buket perayaan, money bouquet elegan dan kado kerajinan tangan custom penuh cinta.
                    </p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 text-md-center">
                    <h6 class="fw-bold mb-2">Hubungi Kami:</h6>
                    <p class="text-muted small mb-1"><i class="bi bi-whatsapp"></i> WhatsApp: +62 838-2172-8279</p>
                    <p class="text-muted small mb-0"><i class="bi bi-instagram"></i> Instagram: @beadora.art</p>
                </div>
                <div class="col-md-3 text-md-end">
                    <h6 class="fw-bold mb-2">We Accept:</h6>
                    <div class="d-flex justify-content-center justify-content-md-end gap-1 flex-wrap">
                        <span class="badge bg-secondary">QRIS</span>
                        <span class="badge bg-primary">DANA</span>
                        <span class="badge bg-info text-dark">OVO</span>
                        <span class="badge bg-dark">ShopeePay</span>
                    </div>
                </div>
            </div>
            <hr class="my-4 text-muted">
            <div class="text-center text-muted small">
                &copy; 2026 Beadora. All rights reserved. Handcrafted Keepsakes.
            </div>
        </div>
    </footer>

    <!-- Script Kuantitas -->
    <script>
        function incrementQty() {
            let input = document.getElementById('quantity');
            let cartInput = document.getElementById('cart_quantity');
            let value = parseInt(input.value);
            input.value = value + 1;
            cartInput.value = input.value;
        }
        function decrementQty() {
            let input = document.getElementById('quantity');
            let cartInput = document.getElementById('cart_quantity');
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                cartInput.value = input.value;
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>