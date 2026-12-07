# LaporBanjir – Praktikum Pekan 7 (Upload File + CRUD Resource Controller)

Lanjutan dari Pekan 6 (otentikasi manual). Aplikasi pelaporan banjir BPBD Kabupaten Bandung.

## Cara menjalankan
Salin/timpa seluruh isi zip ini ke folder project Pekan 6 Anda (atau ekstrak ke folder baru lalu jalankan `composer install`).

```bash
composer install              # hanya jika folder vendor belum ada
php artisan migrate           # menjalankan migration baru: 2026_11_14_100000_sesuaikan_kolom_laporan_modul7
php artisan db:seed           # opsional: 12 laporan dummy + akun petugas
php artisan storage:link      # WAJIB agar foto tampil (membuat public/storage)
php artisan serve
```
Akun petugas: `admin@bpbd-bandung.go.id` / `admin123`. Halaman warga: `/lapor` (tanpa login). Halaman petugas: `/laporan` (wajib login).

> Database `db_laporbanjir` harus sudah dibuat di phpMyAdmin dan `.env` sudah sesuai (DB_DATABASE=db_laporbanjir).
> Migration baru **memindahkan data lama**: `lokasi` -> `kecamatan`, `desa` -> `lokasi`, `tinggi_genangan` -> `tinggi_air`.
> Bila ingin database bersih: `php artisan migrate:fresh --seed`.

## Yang diubah/ditambah di Pekan 7
| Berkas | Keterangan |
|---|---|
| `database/migrations/2026_11_14_100000_...php` | Kolom `kecamatan`, `tinggi_air`; `lokasi` jadi detail lokasi |
| `app/Models/Laporan.php` | `$fillable` baru + accessor `foto_url` |
| `app/Http/Requests/LaporanRequest.php` | Validasi bersama: foto `image|mimes:jpg,jpeg,png|max:2048`, pesan Indonesia |
| `app/Http/Controllers/LaporanBanjirController.php` | `kirim()` menyimpan foto dengan `store('laporan','public')` |
| `app/Http/Controllers/LaporanController.php` | Resource controller petugas (index/show/edit/update/destroy), hapus foto lama saat ganti & saat hapus |
| `routes/web.php` | `Route::resource('laporan', ...)->except(['create','store'])` di dalam middleware `auth` |
| `resources/views/laporan/*` | form, daftar (thumbnail + pagination), show, edit, konfirmasi, tentang |
| `tests/Feature/LaporanCrudTest.php` | 15 tes otomatis (`php artisan test`) |

## Alasan memilih cara manual (tanpa Breeze) – bahan untuk laporan
Pekan 6 sudah memakai otentikasi manual (LoginController, RegisterController, middleware `auth`/`guest`), sehingga
melanjutkannya secara manual menjaga kode tetap konsisten, lebih mudah dijelaskan baris demi baris, dan tidak membawa
banyak file bawaan (Tailwind, Alpine, Livewire/Inertia) yang tidak dibutuhkan tugas ini.

## Galat umum
- **Gambar tidak tampil** -> jalankan `php artisan storage:link`.
- **413 Request Entity Too Large / foto > 2 MB gagal** -> naikkan `upload_max_filesize` & `post_max_size` di php.ini (XAMPP), restart Apache; validasi `max:2048` tetap membatasi 2 MB.
- **419 Page Expired** -> form belum memakai `@csrf`, atau sesi kedaluwarsa.
- **MassAssignmentException** -> kolom belum masuk `$fillable` di model.
- Form upload wajib `enctype="multipart/form-data"`.
