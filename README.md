# Project POS Laravel

## Deskripsi

Project ini dibuat menggunakan Laravel 13 sebagai latihan setup project pada Modul 1.

## Struktur Folder Laravel

### app/Models

Berisi Model Eloquent yang merepresentasikan tabel pada database.

### app/Http/Controllers

Berisi Controller yang menangani request dari pengguna dan mengatur logika aplikasi.

### app/Http/Requests

Berisi Form Request untuk memisahkan validasi input dari Controller.

### database/migrations

Berisi file migration sebagai version control struktur database.

### resources/views

Berisi file tampilan menggunakan Blade Template.

### routes/web.php

Berisi daftar route atau URL yang menghubungkan request ke Controller.

### public

Berisi file yang dapat diakses langsung oleh browser, seperti `index.php`.

### storage

Berisi log, cache, dan file penyimpanan aplikasi.

### config

Berisi file konfigurasi Laravel.

## Teknologi

- Laravel 13
- PHP
- MySQL
- Composer
- Git
- GitHub

## Testing

Project ini menggunakan automated testing untuk memastikan fitur berjalan sesuai kebutuhan.

### Hasil Automated Test

- Test transaksi berhasil mengurangi stok: PASS
- Test transaksi ditolak jika stok tidak mencukupi: PASS
- Seluruh automated test: **27 passed (67 assertions)**

## Checklist Sebelum Deployment

- [x] APP_ENV=production dan APP_DEBUG=false pada file `.env` server.
  Catatan: Sudah diuji pada environment lokal dengan `APP_ENV=production` dan `APP_DEBUG=false`. Saat mengakses URL yang tidak tersedia, aplikasi menampilkan `404 Not Found` tanpa stack trace teknis.

- [x] APP_KEY sudah di-generate.
  Catatan: APP_KEY sudah tersedia dan berhasil digunakan pada environment project.

- [x] Menjalankan `php artisan config:cache`.
  Catatan: Berhasil dijalankan dengan pesan `Configuration cached successfully.`

- [x] Menjalankan `php artisan route:cache`.
  Catatan: Berhasil dijalankan dengan pesan `Routes cached successfully.`

- [x] Menjalankan `php artisan view:cache`.
  Catatan: Berhasil dijalankan dengan pesan `Blade templates cached successfully.`

- [x] Folder `storage` dan `bootstrap/cache` memiliki izin tulis yang benar.
  Catatan: Kedua folder sudah diverifikasi dan dapat ditulis pada environment lokal.

- [x] Password akun default sudah diganti.
  Catatan: Password akun Administrator dan Kasir sudah berhasil diganti.

- [x] Backup database sudah dipersiapkan.
  Catatan: Backup database manual sudah dipersiapkan sebelum aplikasi digunakan secara live.

- [ ] HTTPS aktif jika aplikasi di-deploy ke domain publik.
  Catatan: Belum diterapkan karena project masih berjalan pada environment lokal Laragon. HTTPS akan digunakan ketika aplikasi di-deploy ke domain publik.

## Demo Production

Aplikasi telah diuji menggunakan konfigurasi:

```env
APP_ENV=production
APP_DEBUG=false