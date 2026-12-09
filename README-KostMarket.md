# KostMarket

Aplikasi manajemen dan pencarian kos berbasis Laravel.

## Alur role
- **Admin**: mengelola semua akun, kos, kamar, pelanggan, fasilitas, pemesanan, pembayaran, ulasan, dan laporan.
- **Pemilik**: membuat kos, menambah kamar pada kos miliknya, serta melihat pemesanan dan pembayaran yang terkait dengan kos miliknya.
- **Pelanggan**: melihat katalog kos, membuka detail kos, memilih kamar tersedia, membuat pemesanan, dan melihat transaksi miliknya.

## Instalasi lokal (Laragon)
1. Ekstrak folder `KostMarket` ke `C:\laragon\www\KostMarket`.
2. Buat database MySQL bernama `kostmarket`.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
4. Jalankan `composer install`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan storage:link`.
8. Buka `http://kostmarket.test` atau jalankan `php artisan serve`.

## Akun admin awal
- Email: `admin@kostmarket.test`
- Password: `Admin12345!`

Ganti password admin setelah login. Akun admin dibuat dengan `firstOrCreate`, sehingga seeder tidak menimpa password akun yang sudah ada.

## Catatan database
Jika database lama sudah memiliki tabel dan migration telah dijalankan, jangan menjalankan `migrate:fresh` karena perintah itu menghapus seluruh data. Jalankan `php artisan migrate` saja untuk migration yang masih pending.
