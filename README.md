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
