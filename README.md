# APLIKASI BANK SAMPAH BERBASIS WEB

## Deskripsi
Aplikasi Bank Sampah merupakan sistem informasi berbasis web yang digunakan untuk membantu pengelolaan data nasabah, jenis sampah, transaksi setoran, saldo nasabah, penarikan saldo, dan laporan transaksi.

## Fitur Aplikasi

### Admin
- Dashboard admin
- Mengelola data nasabah
- Mengelola jenis sampah
- Mengelola transaksi setoran
- Mengelola penarikan saldo
- Melihat dan mencetak laporan

### Petugas
- Dashboard petugas
- Mengelola transaksi setoran
- Menyetujui atau menolak penarikan
- Melihat laporan transaksi

### Nasabah
- Dashboard nasabah
- Melihat saldo
- Melihat riwayat setoran
- Mengajukan penarikan saldo
- Melihat riwayat penarikan

## Teknologi
- PHP 8.5
- Laravel 13
- MySQL
- HTML, CSS, JavaScript
- Tailwind CSS

## Persyaratan
- PHP 8.3 atau lebih baru
- Composer
- Node.js dan NPM
- MySQL atau MariaDB
- Git (opsional)

## Cara Instalasi

1. Clone atau ekstrak source code proyek.
2. Masuk ke folder proyek.
3. Jalankan:

```bash
composer install
npm install
```

4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database pada `.env`.
6. Buat database dengan nama `db_bank_sampah`.
7. Jalankan:

```bash
php artisan key:generate
```

8. Impor database dari file SQL yang disediakan.
9. Jalankan:

```bash
php artisan serve
```

10. Jalankan Vite jika diperlukan untuk asset frontend:

```bash
npm run dev
```

11. Buka aplikasi melalui `http://127.0.0.1:8000`.

## Database
Nama database: `db_bank_sampah`

File database tersedia di folder `database/`.

## Catatan
Jangan membagikan file `.env` asli karena dapat berisi informasi konfigurasi pribadi dan kredensial.
