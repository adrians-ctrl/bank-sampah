# APLIKASI BANK SAMPAH BERBASIS WEB

## 1. Nama Aplikasi
Aplikasi Bank Sampah Berbasis Web.

## 2. Deskripsi
Aplikasi Bank Sampah merupakan sistem informasi berbasis web untuk membantu pengelolaan data nasabah, jenis sampah, transaksi setoran, saldo nasabah, penarikan saldo, dan laporan transaksi.

Aplikasi memiliki tiga hak akses pengguna, yaitu Admin, Petugas, dan Nasabah.

## 3. Fitur Aplikasi

### Admin
- Melihat dashboard admin.
- Mengelola data nasabah.
- Mengelola jenis sampah.
- Mengelola transaksi setoran.
- Mengelola penarikan saldo.
- Melihat dan mencetak laporan transaksi.

### Petugas
- Melihat dashboard petugas.
- Mengelola transaksi setoran.
- Menyetujui atau menolak pengajuan penarikan saldo.
- Melihat laporan transaksi.

### Nasabah
- Melihat dashboard nasabah.
- Melihat informasi saldo.
- Melihat riwayat setoran.
- Mengajukan penarikan saldo.
- Melihat riwayat penarikan.

## 4. Teknologi
- PHP 8.5
- Laravel 13
- MySQL
- HTML, CSS, JavaScript
- Tailwind CSS

## 5. Persyaratan
- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL atau MariaDB.
- Git dan akun GitHub.

## 6. Cara Instalasi

1. Clone repositori GitHub atau ekstrak source code.
2. Masuk ke direktori proyek.
3. Instal dependency:

```bash
composer install
npm install
```

4. Salin `.env.example` menjadi `.env`.
5. Atur konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_bank_sampah
DB_USERNAME=root
DB_PASSWORD=
```

6. Buat database `db_bank_sampah` melalui MySQL atau phpMyAdmin.
7. Impor file SQL yang tersedia pada folder `database/sql/`.
8. Buat application key:

```bash
php artisan key:generate
```

9. Jalankan aplikasi:

```bash
php artisan serve
```

10. Jika asset frontend diperlukan, jalankan:

```bash
npm run dev
```

11. Buka aplikasi melalui `http://127.0.0.1:8000`.

## 7. Akun Login Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | AdminBankSampah123! |
| Petugas | petugas@banksampah.test | PetugasBankSampah123! |
| Nasabah | nasabah@banksampah.test | NasabahBankSampah123! |

Akun tersebut telah diuji untuk keperluan demonstrasi aplikasi.

## 8. Database
Nama database: `db_bank_sampah`.

File database: `database/sql/db_bank_sampah.sql`.

## 9. Catatan
- Jangan membagikan file `.env` asli.
- Gunakan `.env.example` sebagai contoh konfigurasi.
- Akun demo disediakan untuk pengujian aplikasi.
