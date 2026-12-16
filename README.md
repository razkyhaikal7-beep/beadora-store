# Beadora — Flower Bouquet E-Commerce Web Application

**Beadora** merupakan aplikasi web *e-commerce* berbasis **Laravel** untuk katalog dan pemesanan buket bunga (*flower bouquets*). Aplikasi ini dirancang dengan antarmuka responsif menggunakan **Bootstrap 5**, dukungan autentikasi berbasis peran (*customer* dan *admin*), alur pemesanan hingga simulasi metode pembayaran serta konfirmasi pesanan, dan penjagaan konsistensi data transaksi pada basis data.

---

## Fitur Utama

### 1. Pelanggan (*Customer*)
* **Registrasi & Login**: Pembuatan akun dan autentikasi pengguna dengan validasi email (`@gmail.com`) serta fitur *show/hide password* (*eye toggle*).
* **Katalog & Pencarian/Filter Produk**: Menjelajahi pilihan buket bunga beserta kategori dan detail produk.
* **Keranjang Belanja (*Cart*)**: Menambah produk, mengubah jumlah item, dan menghapus item sebelum *checkout*.
* **Checkout & Simulasi Pembayaran**: Mengisi data pesanan, memilih metode pembayaran (`payment_method` seperti Transfer/QRIS), melihat ringkasan/instruksi pembayaran, serta melanjutkan konfirmasi pesanan (termasuk alur konfirmasi via WhatsApp).
* **Riwayat / Bukti Pesanan**: Melihat status dan ringkasan pesanan yang telah dibuat.

### 2. Admin (*Administrator*)
* **Akses Terproteksi**: Pengalihan halaman dan pembatasan hak akses rute khusus admin melalui *middleware*.
* **Manajemen Produk (CRUD)**: Menambah, melihat, memperbarui, dan menghapus data produk buket bunga termasuk unggah gambar.
* **Manajemen Pesanan & Status**: Memantau pesanan masuk serta memperbarui status pembayaran/pesanan.

### 3. Keamanan & Integritas Data
* **Proteksi Form & Akses**: Penggunaan token `@csrf`, autentikasi sesi, serta pembatasan *role* di sisi *server*.
* **Validasi Berlapis**: Validasi input di sisi antarmuka maupun *server* (termasuk aturan format email saat registrasi).
* **Transaksi Basis Data**: Penggunaan transaksi database (`DB::beginTransaction()`) saat proses pemesanan agar penyimpanan data pesanan dan detailnya berjalan konsisten.

---

## Teknologi yang Digunakan

* **Backend Framework**: Laravel (PHP)
* **Frontend & UI**: Blade Template, HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons
* **Basis Data**: MySQL
* **Local Development & Deployment**: Laragon / PHP & Composer (dengan opsi *tunneling* lokal seperti Ngrok saat pengujian/demo)
* **Version Control**: Git & GitHub

---

## Persyaratan Sistem (*System Requirements*)

Untuk menjalankan proyek ini di lingkungan lokal:
* **PHP**: Versi sesuai kebutuhan Laravel yang digunakan (disarankan PHP 8.1+ / sesuai konfigurasi lokal)
* **Composer**: Untuk mengelola *dependency* PHP/Laravel
* **Basis Data**: MySQL / MariaDB
* **Web Server / Local Stack**: Laragon (atau Apache/Nginx + PHP CLI via `php artisan serve`)
* **Browser**: Google Chrome, Microsoft Edge, atau browser modern lainnya

---

## Panduan Instalasi Projek
Ikuti langkah-langkah untuk menjalankan
1. **Clone repositori**
   
   ```bash
   git clone https://github.com/razkyhaikal7-beep/beadora-store/
   cd beadora-store

2. **Install dependensi PHP**
   
   ```bash
   composer install

3. **Konfigurasi environment**
   
   Salin file .env.example menjadi .env, lalu sesuaikan kredensial basis data (DB_DATABASE, DB_USERNAME, DB_PASSWORD):
   ```bash
   cp .env.example .env
   php artisan key:generate

5. **Migrasi & seeding basis data**
   
   Buat basis data kosong di MySQL, lalu jalankan migrasi (dan seeder bila tersedia):
   ```bash
   php artisan migrate
   # php artisan db:seed

7. **Tautan penyimpanan file (storage link)**
   
   Jika gambar produk disimpan di storage/app/public:
   ```bash
   php artisan storage:link

9. **Jalankan aplikasi**
    
   Jalankan melalui Laragon atau perintah:
   ```bash
   php artisan serve

---

## Catatan Ruang Lingkup Proyek
* Aplikasi dikembangkan sebagai prototype web e-commerce untuk keperluan akademik/pengembangan lokal dan menggunakan simulasi metode pembayaran serta alur konfirmasi pesanan (belum terhubung ke payment gateway produksi).

* Pengujian berfokus pada fungsionalitas utama, alur transaksi, validasi, dan kesesuaian antarmuka/basis data.

---

## Tim Pengembang / Developer

- **Repository**: [razkyhaikal7-beep/beadora-store](https://github.com/razkyhaikal7-beep/beadora-store)
- **Projek**: Beadora — Flower Bouquet E-Commerce Web Application
- **Framework**: Laravel (PHP)
- **Frontend & Styling**: Blade Template, HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons
- **Database**: MySQL

---

## Lisensi
Project ini dibuat untuk keperluan akademik dan pembelajaran.
