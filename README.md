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

Pendaftaran publik dinonaktifkan. Administrator membuat akun dan memilih role melalui menu Pengelolaan User. Employee dapat mengajukan permintaan perbaikan; pengelolaan gedung, lokasi, aset, teknisi, work order, dan suku cadang dibatasi untuk Administrator/Facility Manager; teknisi dapat melihat dan memperbarui work order yang ditugaskan kepadanya.

Pada environment `local` atau `testing`, `php artisan db:seed` juga membuat akun demo dan data contoh agar pilihan lokasi/aset serta halaman Workspace dan Manajemen terisi. Data contoh memakai kode `DEMO-` dan seeder dapat dijalankan ulang tanpa menggandakan record. Akun demo:

| Role | Email |
| --- | --- |
| Administrator | `admin@fixora.test` |
| Facility Manager | `manager@fixora.test` |
| Technician | `technician@fixora.test` |
| Employee | `employee@fixora.test` |

Password seluruh akun demo: `FixoraDemo2026!`. Untuk berganti role, logout lalu login menggunakan email akun demo role yang ingin dicoba. Akun demo hanya dibuat di `local`/`testing`; jangan gunakan kredensial ini di production.

## Deploy ke EthioDeploy

1. Tambahkan database MySQL di EthioDeploy dan atur environment aplikasi:

   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY` (opsional: EthioDeploy membuat dan menyimpan key bila belum diatur; jangan menggantinya setelah aplikasi mulai digunakan)
   - `APP_URL` dengan URL HTTPS aplikasi
   - `DB_CONNECTION=mysql`
   - Tambahkan addon MySQL; EthioDeploy otomatis memasok `DATABASE_URL`
   - `SESSION_SECURE_COOKIE=true`
   - Variabel SMTP (`MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS`) agar email dapat dikirim

2. Tandai `APP_KEY`, `MAIL_PASSWORD`, dan password bootstrap sebagai sensitif/runtime-only; variabel bootstrap nama/email cukup runtime-only. `DATABASE_URL` dari addon otomatis disuntikkan—perlakukan sebagai password dan jangan dibagikan atau disalin manual. Jangan menyalin `.env` lokal atau mengirim secret melalui chat.
3. Untuk deploy pertama, tambahkan variabel runtime-only `FIXORA_BOOTSTRAP_ADMIN_NAME`, `FIXORA_BOOTSTRAP_ADMIN_EMAIL`, dan `FIXORA_BOOTSTRAP_ADMIN_PASSWORD`. Atur sementara Start command menjadi:

   ```bash
   php artisan migrate --force && php artisan db:seed --force && php artisan fixora:create-admin --from-env && ethiodeploy-start
   ```

   Seeder production hanya membuat role dan kategori; akun demo tidak dibuat. Perintah bootstrap menolak duplikasi Admin dan menggunakan password dari environment tanpa menampilkannya.
4. Setelah deploy pertama sehat, hapus ketiga variabel `FIXORA_BOOTSTRAP_ADMIN_*` lalu kembalikan Start command menjadi `php artisan migrate --force && ethiodeploy-start`. Lakukan deploy ulang dan uji login Admin, pembuatan user, serta alur work order.

EthioDeploy menyediakan database melalui `DATABASE_URL`; konfigurasi database FIXORA menggunakan nilai itu sebagai fallback bila `DB_URL` tidak ditetapkan.

## Frontend

Frontend menggunakan Blade dan Vanilla JavaScript, Tailwind CSS v4 melalui plugin Vite, Chart.js untuk grafik dashboard, dan Lucide untuk ikon. Layout aplikasi FIXORA memakai sidebar responsif sendiri dan tidak menggunakan navigasi Breeze.

## Pengujian

```bash
php artisan test
npm run build
```
