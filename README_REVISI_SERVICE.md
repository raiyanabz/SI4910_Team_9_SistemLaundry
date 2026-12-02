# Revisi Modul Service Laundry

Folder ini merupakan revisi khusus untuk project `service`. Folder `mesin` tidak disertakan dan tidak diubah.

## Perubahan utama

- Route CRUD diarahkan ke `ServiceController` dengan prefix `service`.
- Login menggunakan form Blade pada `resources/views/welcome.blade.php`.
- Akses modul service dilindungi middleware `auth` dan `role:admin`.
- Alias middleware `role` sudah didaftarkan di `bootstrap/app.php` (konfigurasi yang sudah ada dipertahankan).
- Ditambahkan migration `role` pada tabel `users`.
- Model `User` mengizinkan atribut `role`.
- Seeder membuat akun admin.
- Layout halaman memiliki tombol logout dan pesan validasi.

## Menjalankan project

1. Pastikan PHP sesuai kebutuhan project (PHP 8.3 atau lebih baru) dan MySQL aktif.
2. Salin `.env.example` menjadi `.env`.
3. Atur koneksi database di `.env`, contoh:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_servis
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

   Sesuaikan `DB_PORT` dengan port MySQL di komputer masing-masing (project asal menggunakan port 3307).

4. Buat database bernama `db_servis` di MySQL.
5. Jalankan perintah berikut dari folder `service`:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan optimize:clear
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000/login`.

## Akun admin hasil seeder

- Email: `admin@laundry.test`
- Password: `password123`

Jalankan `php artisan db:seed` untuk membuat atau memperbarui akun admin. Password akan di-hash oleh cast model User.

## Catatan verifikasi

- `php artisan route:list --except-vendor` berhasil dan menampilkan 11 route termasuk seluruh route CRUD service.
- File PHP pada folder aplikasi, bootstrap, config, database, dan routes lolos `php -l`.
- Pengujian migration terhadap database tidak dapat dijalankan di lingkungan pemeriksaan ini karena ekstensi PDO MySQL/SQLite tidak tersedia. Jalankan migration di komputer lokal setelah konfigurasi database selesai.
- File `.env` dan database lokal tidak disertakan demi menjaga kredensial dan data lokal. Buat `.env` dari `.env.example` sebelum menjalankan aplikasi.
