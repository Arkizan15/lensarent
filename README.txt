LENSARENT
=========

Persyaratan
-----------
- PHP 8.2 atau lebih baru
- Composer
- MySQL/MariaDB
- Database kosong bernama db_lensarent

Menjalankan aplikasi
--------------------
1. Pastikan MySQL/MariaDB berjalan dan buat database kosong db_lensarent.
2. Jalankan composer install.
3. Salin .env.example menjadi .env.
4. Jalankan php artisan key:generate.
5. Jalankan php artisan migrate:fresh --seed.
6. Jalankan php artisan storage:link.
7. Jalankan php artisan serve dan buka alamat yang ditampilkan.

Akun demo
---------
Administrator: admin@lensarent.test / password
Petugas:       petugas@lensarent.test / password

Fitur
-----
- Katalog publik dengan pencarian nama/kode dan filter kategori.
- Admin: CRUD barang, dashboard tabel transaksi, dan riwayat transaksi.
- Petugas: membuat peminjaman, mengisi tanggal kembali rencana, memproses pengembalian, dan melihat/cetak nota miliknya.
- Transaksi dilengkapi validasi stok dan estimasi biaya.
- Durasi menentukan biaya; tanggal kembali rencana diisi manual oleh petugas.
- Riwayat admin mendukung filter dan total pendapatan.
- Bonus: filter kategori katalog.

Ekspor database hasil seeder tersedia di db_lensarent.sql.

Foto Starter Pack tidak tersedia saat proyek disiapkan; data awal menggunakan
placeholder foto. Letakkan foto lokal di storage/app/public/barang/ dan isi
kolom foto barang dengan path relatif barang/<nama-file>.
