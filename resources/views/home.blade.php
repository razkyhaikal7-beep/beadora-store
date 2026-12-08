<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beadora Store - Handmade Beads Accessories &amp; Bouquets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --pink:#ec4899; --pink-dark:#db2777; --pink-soft:#fce7f3; }
        body { font-family:'Segoe UI',sans-serif; background:#fafafa; color:#333; overflow-x: hidden; }
        
        .navbar { background:#fff; }
        .navbar-brand { font-weight:800; font-size:1.6rem; color:var(--pink)!important; }
        .nav-link { color:#555; font-weight:500; }
        .nav-link.active,.nav-link:hover { color:var(--pink); }

        /* HERO SECTION RESPONSIF */
        .hero-container { background: linear-gradient(135deg, #fdf2f7 0%, #fae1ef 100%); border: 1px solid #f8d7da; border-radius: 20px; padding: 30px 20px; margin-top: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        @media (min-width: 768px) {
            .hero-container { padding: 45px 35px; border-radius: 24px; }
        }
        
        .hero-title { font-family: 'Georgia', serif; font-weight: 800; font-size: 1.8rem; line-height: 1.25; color: #2d2d2d; }
        @media (min-width: 768px) {
            .hero-title { font-size: 2.5rem; }
        }

        .btn-custom-pink { background-color: #8b3259; color: #fff; border: none; border-radius: 25px; padding: 10px 24px; font-weight: 600; font-size: 0.9rem; transition: 0.2s; }
        .btn-custom-outline { background-color: #fff; color: #333; border: 1px solid #ddd; border-radius: 25px; padding: 10px 24px; font-weight: 600; font-size: 0.9rem; transition: 0.2s; }
        .btn-pink { background: var(--pink); color: #fff; border: none; border-radius: 25px; padding: 10px 28px; font-weight: 600; text-decoration: none; display: inline-block; }
        
        .sec-title { text-align:center; margin:40px 0 20px; }
        .sec-title h2 { font-weight:800; }

        /* PRODUCT CARD HOME */
        .p-card { background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 3px 12px rgba(0,0,0,.06); transition:.3s; height:100%; position:relative; }
        .p-card img { width:100%; height:150px; object-fit:cover; }
        @media (min-width: 768px) {
            .p-card img { height: 190px; }
        }
        .p-card .body { padding:12px; }
        .p-card .name { font-weight:600; font-size:0.85rem; height:36px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
        .p-card .price { color:var(--pink); font-weight:700; font-size:0.9rem; }
        .wish { position:absolute; top:8px; right:8px; width:28px; height:28px; border-radius:50%; background:#fff; border:none; color:var(--pink); display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,.1); }
        .stock-badge { display:inline-block; background:var(--pink-soft); color:var(--pink-dark); font-size:0.7rem; padding:2px 8px; border-radius:10px; margin:4px 0; }
        .btn-beli { background:var(--pink); color:#fff; border:none; border-radius:16px; padding:6px 0; font-size:0.8rem; width:100%; }

        .footer { background:linear-gradient(135deg,#fce7f3,#fbcfe8); padding:40px 0 20px; margin-top:40px; }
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
                <li class="nav-item"><a class="nav-link active text-dark fw-bold px-3" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark px-3" href="{{ route('catalog') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link text-dark px-3" href="#kontak">Kontak</a></li>
            </ul>

            <div class="d-flex align-items-center gap-3 justify-content-center mt-3 mt-lg-0">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.orders.index') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Pesanan Masuk">
                            <i class="bi bi-bell-fill" style="color: #eab308;"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; border: 1.5px solid #fff;">!</span>
                        </a>
                    @else
                        <a href="{{ route('user.notifications') }}" class="text-decoration-none text-dark position-relative fs-5 p-1" title="Notifikasi">
                            <i class="bi bi-bell-fill" style="color: #eab308;"></i>
                            @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 0.6rem; border: 1.5px solid #fff;">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-decoration-none text-dark position-relative fs-5 p-1">
                        <i class="bi bi-bell-fill" style="color: #eab308;"></i>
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
                        <a href="{{ route('login') }}" class="btn btn-sm px-3 py-1 rounded-pill fw-bold" style="background:#d63384; color:#fff;">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm px-3 py-1 rounded-pill fw-bold" style="border: 2px solid #d63384; color: #d63384;">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<div class="container">
    <div class="hero-container">
        <div class="text-center mb-3">
            <span class="badge rounded-pill px-3 py-2 text-dark shadow-sm bg-white" style="font-weight: 500; font-size: 0.75rem;">
                <i class="bi bi-stars text-danger me-1"></i> Free 1 kartu ucapan untuk setiap pemesanan buket.
            </span>
        </div>

        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-1 mb-2 text-dark" style="background-color: #f1d3e2; font-weight: 600; font-size: 0.7rem; letter-spacing: 0.5px;">
                    ● FASHION, GIFT, DECORATION &amp; COLLECTION
                </span>
                
                <h1 class="hero-title mb-3">
                    Handmade Beads Accessories <br>
                    <span style="color: #b02a6e;">&amp; Bouquet's</span> for Every Occasion
                </h1>
                
                <p class="text-muted mb-4 small" style="line-height: 1.6;">
                    Aneka Aksesori Manik serta Rangkaian Buket Bunga, Snack, dan Money Bouquet buatan tangan penuh ketelitian untuk momen terindah Anda.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <a href="#p-unggulan" class="btn btn-custom-pink shadow-sm">
                        Eksplor Katalog <i class="bi bi-chevron-down ms-1 small"></i>
                    </a>
                    <a href="https://wa.me/6283821728279" target="_blank" class="btn btn-custom-outline shadow-sm">
                        <i class="bi bi-chat-dots text-success me-1"></i> Konsultasi Custom
                    </a>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="position-relative d-inline-block p-2 bg-white rounded-4 shadow-sm" style="max-width: 320px;">
                    <img src="https://bucketfullofroses.com/wp-content/uploads/2025/02/SoPinkFlowerBouquet1.jpg" alt="Beadora Signature" class="img-fluid rounded-4 shadow-sm w-100" style="height: 240px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PRODUK UNGGULAN (2 Kolom di HP, 4 Kolom di Desktop) -->
<section id="p-unggulan" class="container">
    <div class="sec-title"><h2>Produk Unggulan</h2><p class="text-muted small">Pilihan terbaik dari koleksi kami</p></div>

    <div class="row g-3 g-md-4">
        @forelse($featuredProducts as $p)
            <div class="col-6 col-md-3">
                <div class="p-card">
                    <button class="wish"><i class="bi bi-heart"></i></button>
                    <a href="{{ route('product.show', $p->id) }}">
                        <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://picsum.photos/seed/'.$p->id.'/300/220' }}" alt="{{ $p->name }}">
                    </a>
                    <div class="body">
                        <a href="{{ route('product.show', $p->id) }}" class="text-decoration-none text-dark">
                            <div class="name">{{ $p->name }}</div>
                        </a>
                        <div class="price">Rp {{ number_format($p->price,0,',','.') }}</div>
                        <span class="stock-badge">{{ $p->stock }} Tersedia</span>
                        @auth
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-beli">Add to Cart</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-beli text-decoration-none text-center d-block mt-2">Beli</a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada produk unggulan.</div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        @auth
            <a href="{{ route('catalog') }}" class="btn btn-pink px-4">Lihat Semua Produk <i class="bi bi-arrow-right"></i></a>
        @else
            <a href="{{ route('login') }}" class="btn btn-pink px-4">Login untuk Lihat Katalog Lengkap</a>
        @endauth
    </div>
</section>

<!-- MENGAPA BEADORA -->
<section class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="font-family: 'Georgia', serif; font-size: 1.8rem;">Mengapa Beadora?</h2>
    </div>
    <div class="p-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #fdf2f7 0%, #fae1ef 100%); border: 1px solid #f8d7da;">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold small" style="color: #b02a6e;">Personalized Touch</span>
                <h4 class="fw-bold text-dark mt-1 mb-2" style="font-family: 'Georgia', serif; font-size: 1.2rem;">
                    Custom Aksesoris, Kartu Ucapan &amp; Wrap
                </h4>
                <p class="text-muted small mb-0">
                    Setiap produk dapat disesuaikan mulai dari warna pita, kertas wrap, hingga pesan kartu ucapan khusus untuk momen istimewa Anda.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 text-center text-sm-start">
                        <strong class="d-block text-dark small fw-bold">🚀 Layanan Responsif</strong>
                        <span class="text-muted" style="font-size: 0.75rem;">Konsultasi ramah &amp; pengerjaan teliti.</span>
                    </div>
                    <div class="col-6 text-center text-sm-start">
                        <strong class="d-block text-dark small fw-bold">✨ Best Quality</strong>
                        <span class="text-muted" style="font-size: 0.75rem;">Bahan baku berkualitas tinggi &amp; awet.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer id="kontak" class="footer text-dark py-4 border-top">
    <div class="container text-center">
        <h5 class="fw-bold mb-2" style="color: #b02a6e;">Beadora.Store</h5>
        <p class="text-muted small mb-3">Spesialis Aksesoris Manik, Buket Bunga, &amp; Kado Kerajinan Tangan Custom.</p>
        <div class="d-flex justify-content-center gap-3 small mb-3">
            <a href="https://wa.me/6283821728279" target="_blank" class="text-decoration-none text-dark"><i class="bi bi-whatsapp text-success"></i> WhatsApp</a>
            <a href="https://www.instagram.com/zhilfiaart" target="_blank" class="text-decoration-none text-dark"><i class="bi bi-instagram text-danger"></i> Instagram</a>
        </div>
        <div class="text-muted" style="font-size: 0.75rem;">
            &copy; 2026 Zhilfiaart. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>