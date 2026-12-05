# Zu's Salvatore Car — Aplikasi Rental Kendaraan (Laravel)

Aplikasi web manajemen penyewaan kendaraan berbasis **Laravel 12** dengan tema antarmuka *Midnight Obsidian & Gold*. Mendukung pemisahan hak akses (Admin & Pelanggan), perhitungan denda keterlambatan bertingkat secara otomatis, serta ekspor laporan transaksi ke format PDF.

## Fitur Utama
- **Autentikasi & Hak Akses:** Login, Register Pelanggan, Logout, dan proteksi rute berbasis *Role Middleware* (`admin` & `pelanggan`).
- **Manajemen Armada (Admin):** CRUD data kendaraan lengkap dengan *upload* foto dan status ketersediaan otomatis.
- **Pemesanan & Riwayat (Pelanggan):** Katalog armada tersedia, kalkulasi biaya sewa otomatis berdasarkan durasi hari, dan pemantauan riwayat sewa.
- **Pengembalian & Denda Bertingkat (Admin):**
  - Harga sewa `< Rp 500.000` → Denda `Rp 100.000 / hari`
  - Harga sewa `Rp 500.000 – Rp 4.999.999` → Denda `Rp 500.000 / hari`
  - Harga sewa `Rp 5.000.000 – Rp 10.000.000` → Denda `Rp 1.000.000 / hari`
  - Harga sewa `> Rp 10.000.000` → Denda `Rp 4.000.000 / hari`
- **Dashboard & Laporan PDF:** Statistik armada/pendapatan, filter transaksi per periode tanggal, dan cetak laporan PDF menggunakan **DomPDF**.

## Teknologi yang Digunakan
- PHP 8.2+ & Laravel 12
- MySQL (`db_rental`)
- Bootstrap 5, Bootstrap Icons, Google Fonts (*Playfair Display* & *Plus Jakarta Sans*)
- `barryvdh/laravel-dompdf`

## Cara Instalasi
1. Clone repositori ini:
   ```bash
   git clone [https://github.com/zoemars10/zus-salvatore-car.git](https://github.com/zoemars10/zus-salvatore-car.git)
   cd zus-salvatore-car