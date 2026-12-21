# Forstaff

Website company profile dan Back Office Forstaff yang dikembangkan
selama kegiatan magang di PT Guna Teknologi Nusantara (Red System).

## Teknologi

- Laravel 13
- PHP 8.4
- Filament 5
- Livewire 4
- Bootstrap 5
- MySQL
- Vite

## Instalasi

1. Ekstrak ZIP project dan buka folder Forstaff.
2. Buat database MySQL baru.
3. Instal dependensi Composer.

   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database pada `.env`.

   ```env
   APP_NAME=Forstaff
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=forstaff_handover
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan username dan password dengan konfigurasi lokal.

6. Jalankan perintah berikut:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   npm ci
   npm run build
   ```

## Pemulihan Data Konten

Backup data tersedia pada:

`database/forstaff-content.sql`

Import backup menggunakan MySQL atau phpMyAdmin pada database baru
setelah migration selesai.

Khusus tabel `home_statistics`, kosongkan data default hasil migration
pada database baru tersebut sebelum import untuk mencegah duplikasi.

Jangan melakukan import pada database yang sedang digunakan tanpa
membuat backup terlebih dahulu.

## Membuat Akun Admin

```bash
php artisan make:filament-user
```

## Menjalankan Project

```bash
php artisan serve
```

- Landing Page: http://localhost:8000
- Back Office: http://localhost:8000/admin

## Repository

https://github.com/meizaluna1805-debug/forstaff

## Catatan

File `.env` asli, akun admin pribadi, vendor, node_modules,
dan riwayat Git tidak disertakan dalam ZIP penyerahan.