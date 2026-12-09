# Implementation Plan

Rencana pengerjaan 4 anggota, 1 anggota = 1 modul CRUD. Disusun ulang 10 Desember 2026 menyesuaikan kondisi project yang sebenarnya.

Acuan lain: `PRD.md` (kode FR), `db-schema.md` (nama tabel dan kolom), `DESAIN.md` (peta halaman ke route), `user-flow.md` (urutan layar).

## 1. Kondisi Saat Ini

Sudah ada di repo:

- 20 migrasi untuk 20 tabel, urut sesuai ketergantungan foreign key.
- 20 model dengan primary key kustom dan relasi lengkap.
- 4 controller CRUD kerangka (Pengguna, Produk, Pesanan, Permohonan) dan 8 Form Request.
- 21 view kerangka (index, create, edit, show, _form) dan satu layout.
- `routes/web.php` yang memuat 4 berkas route per modul.
- `StokService` yang sudah berfungsi, `PembayaranService` yang masih kerangka.
- `docs/db-schema.md`.

Belum ada:

- Autentikasi, middleware peran, dan Policy.
- Isi 68 halaman sesuai wireframe. Yang ada baru kerangka CRUD polos.
- Seeder data contoh.
- Tes.
- Folder `.claude/skills` (dua berkas zip skill belum diekstrak).

## 2. Prinsip Urutan

1. **Auth paling dulu.** Semua modul butuh `id_pengguna`. Dikerjakan anggota yang mulai paling awal, di branch `fitur-auth`, lalu PR ke `dev`. Anggota lain tidak memulai bagian yang butuh pengguna login sebelum ini masuk.
2. **Data sebelum tampilan.** Migrasi dan seeder satu modul selesai dulu, supaya modul lain punya data untuk diuji.
3. **Alur utuh lebih berharga daripada banyak halaman setengah jadi.** Target checkpoint adalah satu alur yang bisa diperagakan dari awal sampai akhir.
4. **Satu anggota satu folder.** Konflik Git dicegah lewat pemisahan folder, bukan lewat janji hati-hati.

## 3. Fase Pengerjaan

### Fase 0: Fondasi (semua anggota, 1 hari)

| No | Tugas | Pemilik |
| :--- | :--- | :--- |
| 0.1 | Perbaiki `.env.example` menjadi `mysql` dan `DB_DATABASE=tubes_paw` | Ketua |
| 0.2 | Ekstrak dua zip skill sehingga terbentuk `.claude/skills/` | Ketua |
| 0.3 | Putuskan Tailwind dipakai atau dilepas, lalu rapikan layout | Ketua |
| 0.4 | Buat repo, branch `main` dan `dev`, proteksi branch | Ketua |
| 0.5 | Semua anggota clone, `composer install`, `npm install`, `php artisan migrate` berhasil | Semua |
| 0.6 | Cek isi database `tubes_paw`. Kalau sudah ada tabel lama yang bentrok, bahas dulu sebelum migrate | Ketua |

Selesai bila: keempat anggota bisa membuka `http://localhost:8000` dan `php artisan migrate` jalan tanpa galat.

### Fase 1: Auth dan Katalog (minggu 1)

Dua pekerjaan ini berjalan paralel dan tidak saling menunggu.

**Jalur A, branch `fitur-auth`, pemegang auth**

| No | Tugas | FR |
| :--- | :--- | :--- |
| 1.1 | Arahkan `config/auth.php` ke model `Pengguna` | - |
| 1.2 | Registrasi pelanggan | FR-1.1 |
| 1.3 | Masuk, keluar, tolak akun nonaktif | FR-1.2 |
| 1.4 | Middleware `peran` untuk pelanggan, admin, petugas | - |
| 1.5 | Masuk admin lewat halaman terpisah | FR-1.9 |
| 1.6 | Seeder: 1 admin, 1 petugas, 3 pelanggan contoh | - |
| 1.7 | Tes: registrasi berhasil, masuk gagal untuk akun nonaktif | - |

Setelah PR `fitur-auth` masuk ke `dev`, umumkan ke grup. Anggota lain wajib `git pull origin dev` sebelum lanjut.

**Jalur B, branch `fitur-produk-katalog`, Anggota 2**

| No | Tugas | FR |
| :--- | :--- | :--- |
| 1.8 | Seeder kategori dan produk contoh (susu, yogurt, sapi, kambing, 3 rumput) | - |
| 1.9 | Katalog dan penyaringan kategori | FR-2.1 |
| 1.10 | Detail produk, termasuk varian harga | FR-2.2, FR-2.3, FR-2.4 |
| 1.11 | Pastikan `StokService` lolos tes | FR-2.9 |

### Fase 2: CRUD Admin per Modul (minggu 2 sampai 3)

Keempat anggota berjalan paralel, masing-masing di branch sendiri.

| Anggota | Branch | Tugas | FR |
| :--- | :--- | :--- | :--- |
| 1 | `fitur-pengguna` | Profil, daftar dan detail pelanggan, nonaktifkan atau hapus | FR-1.4, FR-1.7, FR-1.8 |
| 2 | `fitur-produk` | CRUD produk dan foto, kategori, varian harga, stok masuk | FR-2.5 sampai FR-2.8 |
| 3 | `fitur-pesanan` | CRUD ekspedisi, daftar dan detail pesanan admin | FR-3.13, FR-3.10, FR-3.11 |
| 4 | `fitur-permohonan` | Daftar dan detail permohonan admin, surat balasan | FR-4.6, FR-4.7 |

Anggota 4 boleh mulai dari sisi admin dulu karena sisi pelanggannya bergantung pada pembayaran milik Anggota 3.

### Fase 3: Alur Pelanggan Utama (minggu 3 sampai 4)

| Anggota | Tugas | FR |
| :--- | :--- | :--- |
| 3 | Keranjang, checkout, potong stok lewat `StokService` | FR-3.1 sampai FR-3.4 |
| 3 | Pembayaran transfer dan COD, batas waktu, kembalikan stok | FR-3.5, FR-3.6 |
| 3 | Status pesanan, pembatalan, riwayat | FR-3.7 sampai FR-3.9 |
| 3 | Verifikasi bukti bayar di admin | FR-3.12 |
| 1 | Chat pelanggan dan balasan admin | FR-1.5, FR-1.6 |
| 1 | Beranda tamu dan beranda login, pusat bantuan | FR-1.3, FR-1.11 |

**Checkpoint 1 (akhir minggu 4):** daftar, pesan susu, bayar transfer, admin verifikasi, status sampai Selesai. Harus bisa diperagakan.

### Fase 4: Alur Permohonan (minggu 4 sampai 5)

| Anggota | Tugas | FR |
| :--- | :--- | :--- |
| 4 | Permohonan bibit 4 langkah | FR-4.1 |
| 4 | Permohonan hijauan 4 langkah, terpisah dari bibit | FR-4.2 |
| 4 | Unggah dan validasi berkas | FR-4.3 |
| 4 | Halaman terkirim dan pelacakan tahap | FR-4.4, FR-4.5 |
| 4 | Kontrak, pembayaran kontrak, serah terima | FR-4.8 sampai FR-4.10 |
| 4 | Tombol batalkan permohonan | FR-4.11 |

**Checkpoint 2 (akhir minggu 5):** satu permohonan bibit dan satu permohonan hijauan sampai serah terima.

### Fase 5: Dashboard dan Penyempurnaan (minggu 5 sampai 6)

| Anggota | Tugas | FR |
| :--- | :--- | :--- |
| 1 | Dashboard ringkasan, memakai data dari ketiga modul lain | FR-1.10 |
| Semua | Policy dan Gate untuk tiap modul | - |
| Semua | Keadaan kosong, pesan galat, dan validasi yang rapi | - |
| Semua | Lengkapi tes modul masing-masing | - |

### Fase 6: Integrasi dan Rilis (minggu 6)

| No | Tugas |
| :--- | :--- |
| 6.1 | Semua branch sudah masuk `dev` |
| 6.2 | Uji gabungan empat alur: pesanan, permohonan bibit, permohonan hijauan, admin |
| 6.3 | `php artisan test` hijau, `vendor/bin/pint` bersih |
| 6.4 | Perbaiki bug hasil uji gabungan di branch masing-masing |
| 6.5 | PR `dev` ke `main`, beri tag `v1.0` |

## 4. Ketergantungan Antar Modul

| Butuh | Dari | Kapan tersedia | Sementara pakai apa |
| :--- | :--- | :--- | :--- |
| `auth()->id()` | Auth | Akhir minggu 1 | Jangan dikerjakan dulu |
| `StokService` | Modul 2 | Minggu 1 | Sudah ada di repo |
| `PembayaranService` | Modul 3 | Minggu 4 | Modul 4 kerjakan sisi admin dulu |
| Data produk | Modul 2 | Minggu 1 lewat seeder | Seeder |
| Angka ringkasan | Modul 2, 3, 4 | Minggu 5 | Dashboard dikerjakan terakhir |

## 5. Kepemilikan Berkas

| Berkas | Pemilik | Aturan |
| :--- | :--- | :--- |
| `routes/web.php`, `config/*`, `composer.json`, `package.json`, `.env.example`, `CLAUDE.md`, `resources/views/layouts/*` | Ketua | Anggota lain minta lewat grup, jangan ubah sendiri |
| `routes/<modul>.php`, `app/Http/Controllers/<Modul>/`, `app/Http/Requests/<Modul>/`, `resources/views/<modul>/` | Pemilik modul | Bebas |
| `app/Models/<Tabel>.php` | Pemilik tabel di `db-schema.md` | Modul lain boleh pakai, tidak boleh ubah |
| `app/Services/Produk/StokService.php` | Anggota 2 | Modul lain memanggil, tidak mengubah |
| `app/Services/Pesanan/PembayaranService.php` | Anggota 3 | Sama |
| `database/migrations/*` | Pembuat awal | Setelah `migrate` jalan di komputer anggota lain, jangan diubah. Buat migrasi baru |

## 6. Definisi Selesai per Tugas

Satu tugas dianggap selesai bila semuanya terpenuhi:

1. Halaman sesuai wireframe yang ditunjuk di `DESAIN.md`.
2. Form memakai `@csrf`, output di-escape, validasi lewat Form Request.
3. Tidak ada N+1. Daftar memakai `with()` dan pagination.
4. Ada minimal satu tes yang membuktikan jalur utamanya.
5. `php artisan test` hijau di branch itu.
6. Sudah di-review satu anggota lain, lalu merge ke `dev`.

## 7. Risiko dan Penanganannya

| Risiko | Dampak | Penanganan |
| :--- | :--- | :--- |
| Auth telat selesai | Tiga modul lain macet | Pemegang auth tidak mengerjakan hal lain sebelum auth selesai. Batas waktu akhir minggu 1 |
| Isi ENUM berubah setelah `migrate` | Perlu migrasi tambahan | Kunci nilai ENUM di rapat Fase 0, sebelum siapa pun menjalankan `migrate` |
| Alur bibit dan hijauan tanpa sadar disatukan | Melanggar aturan bisnis | Folder view dan route dipisah sejak awal: `permohonan/bibit/` dan `permohonan/hijauan/` |
| Dua orang mengubah `routes/web.php` | Konflik Git berulang | Hanya Ketua yang mengubahnya. Route modul ada di berkasnya sendiri |
| Stok diubah langsung lewat `update` | Riwayat stok tidak akurat | Semua perubahan stok lewat `StokService`. Diperiksa saat review |
| Database `tubes_paw` ternyata sudah berisi tabel lama | `migrate` gagal atau data tertimpa | Tugas 0.6 diperiksa sebelum siapa pun menjalankan `migrate` |
