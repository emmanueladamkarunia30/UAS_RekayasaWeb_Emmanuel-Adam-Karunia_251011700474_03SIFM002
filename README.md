# UAS_RekayasaWeb_251011700474_Emmanuel_Adam_Karunia — Sport Event (UAS Rekayasa Web)

Nama   : Emmanuel Adam Karunia
NIM    : 251011700474 (digit terakhir **4**)
Kelas  : 03SIFM002
Kategori Data Entri : Data Event Olahraga
Kolom wajib : ID Event, Gambar, Nama Event, Tanggal, Tempat, Penanggung Jawab
(kolom pendukung: Cabang Olahraga, Deskripsi)

## Cara menjalankan (Laragon / XAMPP)

Folder `vendor` sudah disertakan, jadi tidak perlu `composer install`.
Jika mengambil dari GitHub (vendor tidak ikut), jalankan `composer install` terlebih dahulu.

1. Taruh folder project di `www` (Laragon) atau `htdocs` (XAMPP).
2. Nyalakan Apache + MySQL, lalu buat database kosong bernama **db_uas_251011700474**
   (phpMyAdmin > New > utf8mb4_unicode_ci).
3. Pastikan file `.env` ada (jika belum: salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`).
4. Jalankan di terminal pada folder project:
   ```
   php artisan migrate --seed
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000`

## Akun login (halaman `/login`)

| Email | Username | Password |
|-------|----------|----------|
| admin@example.com | admin | admin123 |

(Login dapat memakai email atau username.)

## Fitur

- Frontend publik (tanpa login): Beranda, Daftar Event (cari + filter cabang + pagination), Detail Event — Bootstrap 5.
- Login manual (Session Laravel) memakai kolom `username` dan `password` pada tabel `users`.
  Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager.
- Backend (wajib login): Dashboard + CRUD lengkap Data Event (index, create, show, store, edit, update, destroy)
  dengan DataTables, upload gambar, validasi input (pesan Bahasa Indonesia) dan redirect setelah operasi.
- Export laporan PDF (DomPDF): tombol **PDF** pada halaman Data Event.
- Gambar bawaan cabang olahraga ada di `public/imags`. Gambar hasil upload tersimpan di `public/uploads/events`.

## Struktur penting

- `routes/web.php`
- `app/Models/Event.php`, `app/Http/Controllers/Admin/EventController.php`
- `database/migrations/2026_12_12_000001_create_events_table.php`
- `resources/views/page/*` (publik), `resources/views/admin/*` (backend)
