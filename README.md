# Aplikasi Kehadiran Karyawan — Laravel 12

Aplikasi web sederhana untuk mencatat kehadiran karyawan (Check In / Check Out),
dengan dua role: **Admin HR** dan **Karyawan**.

Paket ini berisi *file aplikasi* (migration, model, controller, seeder, route, view).
Karena environment pembuatan tidak memiliki akses internet untuk menjalankan
`composer create-project`, file-file ini perlu ditempelkan ke atas skeleton
Laravel 12 yang baru. Ikuti langkah di bawah — hanya perlu beberapa menit.

## 1. Buat skeleton Laravel 12 baru

```bash
composer create-project laravel/laravel kehadiran-karyawan "12.*"
cd kehadiran-karyawan
```

## 2. Salin seluruh file dari paket ini

Salin (overwrite) folder-folder berikut dari paket ini ke dalam project barumu:

```
app/Models/            -> app/Models/
app/Http/Middleware/   -> app/Http/Middleware/
app/Http/Requests/     -> app/Http/Requests/
app/Http/Controllers/  -> app/Http/Controllers/
database/migrations/   -> database/migrations/  (HAPUS migration users bawaan Laravel dulu, lalu ganti dengan punya paket ini)
database/seeders/      -> database/seeders/
database/factories/    -> database/factories/
routes/web.php         -> routes/web.php
resources/views/       -> resources/views/
bootstrap/app.php      -> bootstrap/app.php  (atau merge bagian withMiddleware saja jika sudah ada isi lain)
```

> Catatan: migration `0001_01_01_000000_create_users_table.php` di paket ini
> **menggantikan** migration users bawaan Laravel (sudah ditambah kolom `role`,
> serta menyertakan tabel `password_reset_tokens` dan `sessions` seperti bawaan
> Laravel). Hapus file migration users/sessions/cache bawaan supaya tidak duplikat.

## 3. Konfigurasi `.env`

Set koneksi database MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kehadiran_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `kehadiran_karyawan` di MySQL terlebih dahulu.

## 4. Install dependency & jalankan

```bash
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## 5. Akun demo

| Role   | Email                                         | Password |
|--------|------------------------------------------------|----------|
| Admin  | admin@gmail.com                                | password |
| Karyawan | karyawan1@gmail.com ... karyawan20@gmail.com | password |

## Ringkasan Fitur

- **Login** berbasis role (redirect otomatis ke dashboard admin/karyawan).
- **CRUD Divisi** (modal Flowbite: tambah/edit/hapus, pencarian).
- **CRUD Karyawan** (otomatis membuat akun `User` + `Karyawan`, password di-hash,
  filter per divisi, pencarian nama/NIK).
- **Check In** — karyawan pilih status Hadir/Izin/Sakit, hanya 1x per hari
  (constraint unique `karyawan_id + tanggal` di level database + validasi controller).
- **Check Out** — hanya bisa setelah check in, hanya 1x per hari.
- **Rekap Kehadiran** — filter periode tanggal, per karyawan (pencarian nama),
  per divisi, dengan pagination.
- **Cascade delete**: hapus User (lewat hapus Karyawan) otomatis menghapus
  data Karyawan & seluruh Kehadiran terkait (foreign key `cascadeOnDelete()`).

## Struktur Relasi

- `User` hasOne `Karyawan`
- `Divisi` hasMany `Karyawan`
- `Karyawan` hasMany `Kehadiran`

## Middleware Role

Route diproteksi dengan middleware `auth` + `role:admin` atau `role:karyawan`,
didaftarkan sebagai alias di `bootstrap/app.php` (cara Laravel 12, karena
`app/Http/Kernel.php` sudah tidak dipakai lagi).

## Catatan Teknis

- Tailwind CSS & Flowbite di-load lewat CDN pada `resources/views/layouts/app.blade.php`
  dan `resources/views/auth/login.blade.php`, jadi aplikasi langsung tampil rapi
  tanpa perlu konfigurasi `tailwind.config.js`. Jika kamu ingin build Tailwind
  secara lokal via Vite (sesuai skeleton Laravel 12 default), tinggal install
  `tailwindcss` + plugin Vite dan hapus tag `<script src="cdn.tailwindcss.com">`.
- Semua form pakai CSRF token (`@csrf`) dan Form Request untuk validasi.
- Password selalu disimpan dengan `Hash::make()`.
- Testing: jalankan `php artisan test` setelah menambahkan test sesuai kebutuhan
  (contoh test dasar untuk check-in/check-out bisa ditambahkan di
  `tests/Feature/AbsensiTest.php`).
