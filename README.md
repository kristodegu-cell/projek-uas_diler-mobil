# Sistem Informasi Dealer Mobil (Mutiara Auto)

Aplikasi web berbasis **CodeIgniter 4** + **MySQL** untuk mengelola dealer mobil:
stok mobil dan sparepart, penjualan tunai/kredit, servis & booking, serta laporan Excel dan dashboard.
Nama dealer "Mutiara Auto" adalah nama fiktif untuk keperluan tugas.

## Fitur
- Login dengan 3 peran: **admin**, **owner** (hak akses penuh), **sales** (dashboard, pelanggan, penjualan, servis).
- Master data: pelanggan, mobil, sparepart, mekanik, pengguna.
- Penjualan mobil tunai atau kredit (DP minimal 20%, tenor 12/24/36/48/60 bulan, bunga flat 8% per tahun), stok mobil berkurang otomatis, faktur cetak.
- Servis & booking: pilih mekanik, sparepart otomatis mengurangi stok, status proses/selesai, pembayaran (cash/QRIS/debit) dan nota cetak.
- Dashboard ringkasan dan ekspor laporan Excel (harian, mingguan, bulanan, tahunan) untuk penjualan dan servis.

## Persyaratan
PHP 8.2+ (ekstensi intl, mbstring, mysqlnd, gd/zip untuk PhpSpreadsheet), MySQL/MariaDB, Composer (folder `vendor` sudah disertakan).

## Instalasi
1. Impor `dealer_mobil.sql` ke MySQL (phpMyAdmin atau `mysql -u root -p < dealer_mobil.sql`).
2. Salin `.env.example` menjadi `.env`, isi username dan password MySQL Anda.
3. Jalankan `php spark serve`, buka `http://localhost:8080`.

## Akun awal
| Username | Role  |
|----------|-------|
| admin    | admin |
| sales    | sales |
| owner    | owner |

Kata sandi awal ketiga akun: `Mobil#2026`. **Segera ganti** lewat menu Pengaturan setelah login pertama.
