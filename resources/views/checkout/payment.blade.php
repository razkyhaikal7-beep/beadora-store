<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran - Beadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-pink { color: #d63384 !important; font-weight: 800; }
        .payment-card { border: none; border-radius: 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: #fff; padding: 30px; }
        .btn-pink { background-color: #d63384; border-color: #d63384; color: #fff; border-radius: 25px; font-weight: 600; }
        .btn-pink:hover { background-color: #b02a6e; color: #fff; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="payment-card text-center">
                    
                    <!-- Header Sukses -->
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success display-4"></i>
                        <h3 class="fw-bold text-dark mt-2">Pesanan Berhasil Dibuat!</h3>
                        <p class="text-muted small">Silakan selesaikan pembayaran agar pesanan kamu dapat segera diproses oleh tim Beadora.</p>
                    </div>

                    <!-- Informasi Invoice & Tagihan -->
                    <div class="bg-light p-3 rounded-4 mb-4 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">No. Invoice:</span>
                            <span class="fw-bold">{{ $order->invoice_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Tagihan:</span>
                            <span class="fw-bold brand-pink fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Metode Pembayaran:</span>
                            <span class="fw-bold text-uppercase text-dark">{{ $order->payment_method ?? 'QRIS' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status Pembayaran:</span>
                            @if($order->payment_status == 'paid')
                                <span class="badge bg-success px-3 py-1">Lunas (Paid) / Diproses</span>
                            @elseif($order->payment_status == 'waiting_verification')
                                <span class="badge bg-info text-dark px-3 py-1">Menunggu Verifikasi Admin</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-1">Menunggu Pembayaran</span>
                            @endif
                        </div>
                    </div>

                    <!-- KOTAK INSTRUKSI PEMBAYARAN DINAMIS -->
                    @php
                        $method = strtolower($order->payment_method ?? '');
                    @endphp

                    @if(str_contains($method, 'transfer') || str_contains($method, 'bca') || str_contains($method, 'bri') || str_contains($method, 'mandiri') || str_contains($method, 'dana'))
                        <!-- JIKA PILIH TRANSFER / DANA -->
                        <div class="card border bg-white p-3 shadow-sm rounded-4 mb-4 text-start">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-wallet2 text-danger me-1"></i> Instruksi Transfer Pembayaran</h6>
                            <p class="small text-muted mb-3">Silakan lakukan transfer sesuai total tagihan ke rekening/akun berikut:</p>
                            
                            <div class="p-3 bg-light rounded-3 border mb-2">
                                <span class="text-muted small d-block">Bank BCA / Transfer Manual</span>
                                <strong class="text-dark fs-6">1234-5678-9012</strong> <small class="text-muted">(a.n. Beadora Store)</small>
                            </div>
                            <div class="p-3 bg-light rounded-3 border">
                                <span class="text-muted small d-block">Akun DANA / E-Wallet</span>
                                <strong class="text-dark fs-6">0838-2172-8279</strong> <small class="text-muted">(a.n. Beadora Store)</small>
                            </div>
                        </div>
                    @else
                        <!-- JIKA PILIH QRIS -->
                        <div class="card border bg-white p-3 shadow-sm rounded-4 mb-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-qr-code-scan text-danger me-1"></i> Instruksi Pembayaran QRIS</h6>
                            <p class="small text-muted mb-3">Scan QR Code di bawah ini menggunakan aplikasi GoPay, OVO, DANA, BCA Mobile, atau ShopeePay:</p>
                            
                            <!-- Gambar QRIS yang Bersih & Rapi -->
                            <div class="bg-white p-3 d-inline-block border rounded-3 shadow-sm mb-3">
                                <img src="{{ asset('storage/qris/Qris.jpeg') }}" alt="QRIS Beadora" class="img-fluid rounded" style="max-width: 200px; height: auto;">
                            </div>
                        </div>
                    @endif

                    <!-- KONFIRMASI PEMBAYARAN VIA WHATSAPP ADMIN -->
                    <div class="p-4 bg-white rounded-3 shadow-sm border mb-4">
                        <h6 class="fw-bold text-dark mb-1">Sudah Melakukan Pembayaran?</h6>
                        <p class="text-muted small mb-3">Klik tombol di bawah untuk kirim bukti transfer secara langsung ke WhatsApp Admin Beadora.</p>
                        
                        @php
                            $adminPhone = '6283821728279'; 
                            $invoiceNo = $order->invoice_number ?? 'INV-' . $order->id;
                            $totalBayar = number_format($order->total_price, 0, ',', '.');
                            $message = "Halo Kak, saya ingin konfirmasi pembayaran untuk pesanan:\n\n* No. Invoice: {$invoiceNo}\n* Total Transfer: Rp {$totalBayar}\n\nBerikut saya lampirkan bukti transfernya ya Kak. Terima kasih! ✨";
                            $whatsappUrl = "https://wa.me/{$adminPhone}?text=" . urlencode($message);
                        @endphp

                        <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success w-100 py-2.5 fw-bold rounded-pill shadow-sm">
                            <i class="bi bi-whatsapp me-2"></i> Konfirmasi via WhatsApp
                        </a>
                    </div>

                    <!-- Tombol Navigasi Dashboard -->
                    <div class="d-grid">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary py-2 rounded-pill">
                            <i class="bi bi-speedometer2 me-1"></i> Cek Status di Dashboard
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>