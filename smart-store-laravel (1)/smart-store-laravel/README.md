# SMART STORE - Laravel Project Files

Folder `smart-store-laravel` ini berisi file-file aplikasi **SMART STORE** (Katalog, Detail Produk, Keranjang Belanja + Kode Promo `SMARTHEMAT`, Checkout, Lacak Pesanan, Login, dan Riwayat Pesanan).

## Cara Pakai di Project Laravel Kamu
1. Ekstrak file ZIP ini.
2. Salin isi folder `app/`, `database/`, `resources/`, dan `routes/` ke dalam folder project Laravel kamu (`smart-store-laravel/smart-store/`).
3. Pastikan file `.env` sudah terhubung ke database MySQL kamu, lalu jalankan di terminal (di dalam folder `smart-store`):
   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```
4. Akun demo bawaan seeder:
   - Email: `raka.pratama@smartstore.id`
   - Password: `password123`
