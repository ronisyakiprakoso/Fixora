# FIXORA

FIXORA adalah aplikasi manajemen fasilitas berbasis Laravel 12, Blade, Tailwind CSS v4, dan MySQL. Aplikasi mencakup pengelolaan gedung/lokasi, aset, permintaan perbaikan, work order, teknisi, dan persediaan suku cadang.

## Persyaratan

- PHP 8.2+
- Composer
- Node.js dan NPM
- MySQL

Atur koneksi database di `.env` dengan nama database `fixora`, lalu jalankan:

```bash
composer install
npm install
php artisan migrate
php artisan db:seed
npm run build
```

Untuk pengembangan, jalankan `npm run dev` dan `php artisan serve` pada terminal terpisah.

## Database yang sudah berisi data

Migration penyelarasan skema menambahkan kolom kanonis dan menyalin nilai dari nama kolom lama tanpa menghapus kolom atau tabel lama. Jalankan `php artisan migrate` untuk menerapkannya.

Jangan jalankan `php artisan migrate:fresh` pada database yang datanya ingin dipertahankan karena perintah tersebut menghapus semua tabel.

## Akses dan role

Pengguna baru terdaftar sebagai Employee dan dapat mengajukan permintaan perbaikan. Pengelolaan gedung, lokasi, aset, teknisi, work order, dan suku cadang dibatasi untuk Administrator/Facility Manager; teknisi dapat melihat dan memperbarui work order yang ditugaskan kepadanya. Untuk akun pengelola awal, berikan role melalui data `roles` setelah akun dibuat.

Pada environment `local` atau `testing`, `php artisan db:seed` juga membuat akun demo dan data contoh agar pilihan lokasi/aset serta halaman Workspace dan Manajemen terisi. Data contoh memakai kode `DEMO-` dan seeder dapat dijalankan ulang tanpa menggandakan record. Akun demo:

| Role | Email |
| --- | --- |
| Administrator | `admin@fixora.test` |
| Facility Manager | `manager@fixora.test` |
| Technician | `technician@fixora.test` |
| Employee | `employee@fixora.test` |

Password seluruh akun demo: `FixoraDemo2026!`. Untuk berganti role, logout lalu login menggunakan email akun demo role yang ingin dicoba. Akun demo hanya dibuat di `local`/`testing`; jangan gunakan kredensial ini di production.

## Frontend

Frontend menggunakan Blade dan Vanilla JavaScript, Tailwind CSS v4 melalui plugin Vite, Chart.js untuk grafik dashboard, dan Lucide untuk ikon. Layout aplikasi FIXORA memakai sidebar responsif sendiri dan tidak menggunakan navigasi Breeze.

## Pengujian

```bash
php artisan test
npm run build
```
