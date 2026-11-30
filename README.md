# CollabSpace

Fondasi aplikasi manajemen sponsorship organisasi mahasiswa dengan Laravel 12, Blade, Tailwind CSS, dan Vite. Frontend dirender server-side; React, Inertia, dan TypeScript tidak digunakan.

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer
- Node.js dan npm
- mysql (konfigurasi bawaan) atau database Laravel lain

## Menjalankan aplikasi

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```

Untuk build aset produksi, jalankan `npm run build`. Mailer bawaan `.env.example` memakai `log`; tautan verifikasi dan reset dapat dilihat di `storage/logs/laravel.log` selama pengembangan.

## Akun demo lokal

Seeder membuat role `super_admin`, `ormawa`, dan `sponsor`, beserta akun berikut. Semua memakai kata sandi `password`.

| Role | Email | Dashboard |
| --- | --- | --- |
| Super Admin | `admin@collabspace.test` | `/admin/dashboard` |
| Ormawa | `ormawa@collabspace.test` | `/ormawa/dashboard` |
| Sponsor | `sponsor@collabspace.test` | `/sponsor/dashboard` |

Daftar akun publik saat ini membuat akun Ormawa berstatus `pending` dan mengirim verifikasi email. Akun tersuspensi tidak dapat masuk ke workspace.

## Fondasi yang tersedia

- Autentikasi session manual, verifikasi email, reset password, dan middleware role.
- Layout guest dan workspace Blade, komponen UI reusable, dashboard awal, serta contoh ekspor PDF/Excel dan pratinjau impor.
- Sponsorship request Ormawa, undangan email dengan magic link satu request, portal sponsor guest, negosiasi versi penawaran, persetujuan dua pihak, dan rekomendasi campaign terkait.
- Spatie Permission, SweetAlert, DomPDF, Laravel Excel, ApexCharts, GSAP, dan inisialisasi Lenis opsional untuk halaman `.public-smooth-scroll`.

Setelah konfigurasi database, jalankan `php artisan migrate --seed`. Atur `MAIL_MAILER` dan kredensial SMTP di `.env` untuk mengirim undangan sponsor. Saat pengembangan, mailer `log` menulis isi email dan tautan guest ke `storage/logs/laravel.log`. Magic link disimpan sebagai hash, terbatas pada satu request, dan berlaku maksimal tujuh hari atau sampai batas respons.

Ekspor dan impor dashboard adalah contoh fondasi. Impor hanya membaca file sebagai pratinjau dan tidak mengubah data modul.
# Mail configuration

For local development, set `MAIL_MAILER=log` and `QUEUE_CONNECTION=sync` in
`.env`. Messages are written to `storage/logs/laravel.log`, and notifications
are delivered synchronously without a queue worker.

For real Gmail delivery, enable 2-Step Verification on the sending Google
account and create a Google App Password. Configure the credentials only in
`.env` (never commit them):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-account@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_SCHEME=smtp
MAIL_FROM_ADDRESS=your-account@gmail.com
MAIL_FROM_NAME="CollabSpace"
QUEUE_CONNECTION=sync
```

After changing mail settings, run `php artisan config:clear`. For production,
use a managed queue worker and keep the Gmail App Password in the deployment
secret store.
