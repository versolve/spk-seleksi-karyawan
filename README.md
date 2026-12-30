# SPK Seleksi Calon Karyawan (Metode SAW)

Laravel 13, PHP 8.3 ke atas, MySQL.

## Cara menjalankan (Laragon)

1. Ekstrak folder ini ke `C:\laragon\www\spk-seleksi-karyawan`.
2. Nyalakan MySQL di Laragon.
3. Buka terminal Laragon di folder proyek. Cek `php -v`, harus 8.3 atau lebih baru.
4. Jalankan (perlu internet):

       composer run setup

   Perintah ini memasang library, membuat `.env`, membuat database `spk_seleksi`, dan mengisi data contoh. Jalankan sekali saja.
5. Jalankan `php artisan serve`, lalu buka http://localhost:8000

Password MySQL tidak kosong? Salin `.env.example` menjadi `.env` dan isi `DB_PASSWORD` sebelum langkah 4.

Ingin mengulang dari data awal: `php artisan migrate:fresh --seed` (semua data terhapus).

## Akun demo

| Peran | Email | Password |
|---|---|---|
| HRD | hrd@spk.test | password |
| Pimpinan | pimpinan@spk.test | password |

HRD mengelola semua data. Pimpinan melihat perhitungan dan laporan, serta menentukan keputusan.

## Letak kode penting

| Bagian | File |
|---|---|
| Rumus SAW | `app/Services/SawService.php` |
| Analisis (sensitivitas, simulasi, optimasi) | `app/Services/AnalisisService.php` |
| Struktur tabel | `database/migrations/2026_12_24_000001_create_spk_tables.php` |
| Data contoh dan akun | `database/seeders/DatabaseSeeder.php` |
| Alamat halaman dan hak akses | `routes/web.php` |
| Tampilan | `resources/views`, `public/css/app.css` |

Bobot, kriteria, dan kandidat bawaan adalah data contoh, bukan hasil penelitian.
