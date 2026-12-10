# APLIKASI BANK SAMPAH BERBASIS WEB

## 1. Nama Aplikasi
Aplikasi Bank Sampah Berbasis Web.

## 2. Deskripsi Aplikasi
Aplikasi Bank Sampah merupakan sistem informasi berbasis web yang dikembangkan untuk membantu proses pengelolaan bank sampah secara terkomputerisasi. Aplikasi ini digunakan untuk mengelola data nasabah, jenis sampah, transaksi setoran, saldo nasabah, penarikan saldo, serta laporan transaksi.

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

## 4. Teknologi yang Digunakan
- PHP 8.5
- Laravel 13
- MySQL
- HTML
- CSS
- JavaScript
- Tailwind CSS

## 5. Persyaratan Instalasi
- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL atau MariaDB.
- Git.

## 6. Cara Instalasi

1. Clone repositori GitHub atau ekstrak source code aplikasi.
2. Masuk ke direktori proyek.
3. Instal dependency Laravel:

```bash
composer install
```

4. Instal dependency frontend:

```bash
npm install
```

5. Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Pada Windows, file tersebut juga dapat disalin secara manual.

6. Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_bank_sampah
DB_USERNAME=root
DB_PASSWORD=
```

7. Buat database dengan nama `db_bank_sampah` melalui MySQL atau phpMyAdmin.
8. Impor file database SQL yang tersedia pada folder `database/`.
9. Buat application key:

```bash
php artisan key:generate
```

10. Jalankan aplikasi:

```bash
php artisan serve
```

11. Jika asset frontend diperlukan, jalankan pada terminal terpisah:

```bash
npm run dev
```

12. Buka aplikasi melalui browser:

`http://127.0.0.1:8000`

## 7. Akun Login Demo

Berikut akun demo yang telah disediakan dan diuji untuk masing-masing role:

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | AdminBankSampah123! |
| Petugas | petugas@banksampah.test | PetugasBankSampah123! |
| Nasabah | nasabah@banksampah.test | NasabahBankSampah123! |

Akun tersebut digunakan untuk keperluan pengujian aplikasi.

## 8. Database
Nama database: `db_bank_sampah`.

File database tersedia pada folder `database/sql/` dengan nama `db_bank_sampah.sql`.

## 9. Catatan
- Jangan membagikan file `.env` asli karena dapat berisi informasi konfigurasi dan kredensial pribadi.
- Gunakan file `.env.example` sebagai contoh konfigurasi.
- Akun demo disediakan untuk keperluan pengujian aplikasi.

