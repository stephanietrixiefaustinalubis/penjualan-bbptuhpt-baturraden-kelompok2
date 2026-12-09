# Tech Stack

Daftar teknologi yang dipakai proyek ini. Menambah atau mengganti salah satunya wajib dibahas tim dulu (aturan `CLAUDE.md` bagian 7).

## 1. Inti

| Bagian | Pilihan | Catatan |
| :--- | :--- | :--- |
| Bahasa | PHP 8.3 | `composer.json` menetapkan `^8.3` |
| Framework | Laravel 13 | `laravel/framework: ^13.17` |
| Tampilan | Blade, server-rendered | Dilarang pindah ke SPA (React, Vue, Inertia) tanpa izin |
| Database | MySQL 8 lewat Laragon | `.env` memakai `DB_DATABASE=tubes_paw` |
| Server lokal | Laragon (Apache + MySQL) | Atau `php artisan serve` |
| Aset | Vite 8 + Tailwind CSS 4 | Sudah terpasang di `package.json` |
| Format kode | Laravel Pint | `vendor/bin/pint` |
| Tes | PHPUnit 12 | `php artisan test` |

## 2. Catatan Penting Konfigurasi

1. **`.env.example` masih `DB_CONNECTION=sqlite`**, sedangkan `.env` yang dipakai memakai `mysql`. Anggota baru yang menyalin `.env.example` akan terhubung ke SQLite dan migrasinya tidak masuk ke `tubes_paw`. Ketua perlu memperbaiki `.env.example` menjadi `mysql` dengan `DB_DATABASE=tubes_paw`.
2. **Tailwind sudah terpasang tetapi belum dipakai.** Layout `resources/views/layouts/app.blade.php` saat ini memakai CSS biasa di dalam tag `style`. Tim memilih salah satu: pakai Tailwind lewat `@vite(['resources/css/app.css'])`, atau lepas Tailwind dan tulis satu berkas CSS sendiri. Jangan dicampur setengah-setengah.
3. **`SESSION_DRIVER=database`.** Tabel sesi dibuat oleh migrasi bawaan Laravel (`0001_01_01_000000_create_users_table.php` dan kawan-kawan). Jangan hapus migrasi bawaan itu meskipun tabel `users` tidak dipakai.
4. **Autentikasi memakai tabel `pengguna`, bukan `users`.** `config/auth.php` perlu diarahkan ke model `App\Models\Pengguna`, dan kolom kata sandinya `kata_sandi` (sudah ditangani lewat `getAuthPassword()` di model).
5. **Penyimpanan berkas** memakai disk `local` untuk berkas sensitif (berkas permohonan, kontrak, bukti bayar) dan `public` untuk foto produk. Jalankan `php artisan storage:link` sekali.

## 3. Paket yang Boleh Ditambah

Tanpa perlu rapat: paket resmi Laravel (`laravel/*`) untuk kebutuhan yang jelas.

Perlu persetujuan tim: paket pihak ketiga apa pun, karena menambah `composer.json` berarti semua anggota harus `composer install` ulang dan berisiko konflik.

## 4. Perintah yang Sering Dipakai

```bash
composer install
npm install
php artisan migrate
php artisan db:seed
php artisan serve
npm run dev
php artisan test
vendor/bin/pint
```

## 5. Standar Kode

- Ikuti skill ECC: `laravel-patterns`, `laravel-security`, `laravel-tdd`, `laravel-verification`.
- Controller tipis. Logika yang dipakai lebih dari satu tempat masuk ke `app/Services`.
- Validasi di Form Request, bukan di controller.
- Nama tabel, kolom, dan primary key mengikuti `docs/db-schema.md` persis.
