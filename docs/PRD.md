# PRD: Sistem Pemasaran dan Pemesanan Produk BBPTUHPT Baturraden

Dokumen kebutuhan produk. Kalau kode dan dokumen ini bertentangan, dokumen yang menang (aturan `CLAUDE.md` bagian 3).

Versi 1.0 - 10 Desember 2026. Disusun dari use case, ERD 20 tabel, dan 68 halaman wireframe.

## 1. Latar Belakang dan Tujuan

BBPTUHPT Baturraden menjual dua kelompok produk dengan cara yang berbeda. Produk olahan (susu dan yogurt) dijual langsung, sedangkan bibit ternak dan hijauan pakan ternak memakai permohonan resmi bersurat. Saat ini keduanya dilayani manual.

Tujuan sistem:

1. Pelanggan bisa melihat katalog, memesan produk olahan, dan mengajukan permohonan bibit atau hijauan secara daring.
2. Petugas bisa memproses pesanan dan permohonan dari satu panel admin.
3. Stok dan pembayaran tercatat rapi, tidak lagi di buku atau pesan pribadi.

## 2. Aktor

| Aktor | Keterangan | Hak akses |
| :--- | :--- | :--- |
| Tamu | Pengunjung belum login | Beranda, katalog, detail produk. Aksi lain dialihkan ke registrasi |
| Pelanggan | Pengguna terdaftar, `peran = pelanggan` | Semua hak tamu, ditambah keranjang, pesanan, permohonan, pembayaran, chat, profil, riwayat |
| Admin | `peran = admin` | Seluruh panel admin |
| Petugas | `peran = petugas` | Panel admin terbatas sesuai tugas (stok, koordinasi permohonan). Dibedakan lewat kolom `bagian` |

Tamu bukan baris di tabel `pengguna`. Tamu adalah keadaan belum login.

## 3. Ruang Lingkup

### 3.1 Di dalam lingkup

**Sisi pelanggan (50 halaman wireframe)**

- Registrasi, masuk, keluar, ubah profil dan alamat.
- Beranda (versi tamu dan versi login), katalog dengan penyaringan kategori, detail produk.
- Keranjang, checkout, pembayaran (transfer dengan unggah bukti, atau bayar di tempat), halaman batas waktu bayar.
- Lacak status pesanan sampai selesai, batalkan pesanan, riwayat pesanan.
- Permohonan bibit (4 langkah) dan permohonan hijauan (4 langkah) sebagai dua alur terpisah.
- Lacak tahap permohonan: menunggu, disetujui atau ditolak, kontrak, serah terima.
- Chat ke admin (hanya setelah login) dan pusat bantuan.

**Sisi admin (18 halaman wireframe)**

- Masuk admin, ringkasan dashboard.
- Kelola pesanan dan detailnya, kelola transaksi pembayaran.
- Kelola permohonan dan detailnya (surat balasan, koordinasi, kontrak, serah terima).
- Kelola produk, kategori, stok, dan varian harga.
- Kelola pelanggan dan detailnya, balas chat.
- Kelola ekspedisi.

### 3.2 Di luar lingkup

- E-billing dan payment gateway daring. Pembayaran hanya transfer manual dan bayar di tempat.
- Aplikasi mobile dan SPA (React, Vue, Inertia).
- Integrasi ongkir otomatis dari kurir. Biaya ekspedisi diisi manual di tabel `ekspedisi`.
- Notifikasi surel dan WhatsApp otomatis.
- Laporan keuangan dan akuntansi.

## 4. Kebutuhan Fungsional

Kode FR dipakai sebagai acuan di `implementation-plan.md`. Kolom Modul mengacu pembagian 1 anggota = 1 CRUD.

### 4.1 Modul 1: Pengguna

| Kode | Kebutuhan | Halaman |
| :--- | :--- | :--- |
| FR-1.1 | Pelanggan dapat mendaftar akun dengan nama, no HP, surel, kota, alamat, kata sandi | 00-masuk |
| FR-1.2 | Pengguna dapat masuk dan keluar. Akun nonaktif ditolak saat masuk | 00-masuk, 00-keluar-konfirmasi |
| FR-1.3 | Tamu dapat melihat beranda dan katalog. Aksi chat, pesan, dan permohonan dialihkan ke registrasi | 01-beranda-tamu |
| FR-1.4 | Pelanggan dapat melihat dan mengubah profil serta alamat | 16-profil |
| FR-1.5 | Pelanggan yang sudah login dapat mengirim chat ke admin dan membaca balasan | 09-chat-admin |
| FR-1.6 | Admin dapat membalas chat pelanggan | 33-admin-chat |
| FR-1.7 | Admin dapat melihat daftar dan detail pelanggan | 31, 32 |
| FR-1.8 | Admin dapat menonaktifkan atau menghapus pelanggan. Riwayat pesanannya tetap tersimpan | 32 |
| FR-1.9 | Admin dapat masuk ke panel admin lewat halaman terpisah | 20-admin-login |
| FR-1.10 | Dashboard menampilkan ringkasan pesanan, permohonan, stok, dan pendapatan | 21-admin-ringkasan |
| FR-1.11 | Halaman pusat bantuan berisi panduan dan kontak | 10-bantuan |

### 4.2 Modul 2: Produk

| Kode | Kebutuhan | Halaman |
| :--- | :--- | :--- |
| FR-2.1 | Katalog menampilkan produk aktif, dapat disaring per kategori | 02-katalog, 02-katalog-pilih |
| FR-2.2 | Detail produk menampilkan foto, deskripsi, satuan, stok, dan harga | detail-* |
| FR-2.3 | Produk olahan dengan varian menampilkan pilihan ukuran atau rasa beserta harganya | detail-susu-milky-pilih, detail-yogurt-raden-pilih |
| FR-2.4 | Produk bibit menampilkan jenis ras, jenis kelamin, umur, dan berat dari varian harga | detail-sapi-perah, detail-kambing-* |
| FR-2.5 | Admin dapat menambah, mengubah, menonaktifkan, dan menghapus produk beserta fotonya | 27, 28 |
| FR-2.6 | Admin dapat mengelola kategori | 35-admin-kategori |
| FR-2.7 | Admin dapat mengelola varian harga per produk | 30-admin-harga |
| FR-2.8 | Admin dapat menambah stok masuk dan melihat riwayat stok | 29-admin-stok |
| FR-2.9 | Setiap perubahan stok tercatat di `riwayat_stok` dengan jenis masuk, keluar, atau kembali | - |
| FR-2.10 | Kolom `cara_jual` menentukan produk masuk alur keranjang atau alur permohonan | - |

### 4.3 Modul 3: Pesanan

| Kode | Kebutuhan | Halaman |
| :--- | :--- | :--- |
| FR-3.1 | Pelanggan dapat menambah produk olahan ke keranjang, mengubah jumlah, dan menghapus item | 04-keranjang, 04-keranjang-kosong |
| FR-3.2 | Checkout meminta nama penerima, no HP, alamat kirim, metode pengiriman, dan ekspedisi | 05-checkout |
| FR-3.3 | Checkout ditolak bila stok tidak cukup atau data belum lengkap, dengan pesan yang jelas | 05-checkout-error |
| FR-3.4 | Saat pesanan dibuat, stok dipotong dan nomor pesanan dibuat | 06-pesanan-dibuat |
| FR-3.5 | Pelanggan membayar dengan transfer (unggah bukti) atau bayar di tempat | 07-pembayaran, 07-pembayaran-bayar-ditempat |
| FR-3.6 | Pembayaran punya batas waktu. Lewat batas, pesanan dibatalkan dan stok dikembalikan | 07-pembayaran-waktu-habis |
| FR-3.7 | Pelanggan dapat melacak status pesanan sampai selesai | 08-status-pesanan dan variannya |
| FR-3.8 | Pelanggan dapat membatalkan pesanan selama belum disiapkan. Stok dikembalikan | 08-status-batal-konfirmasi |
| FR-3.9 | Pelanggan dapat melihat riwayat pesanan | 15-riwayat-pesanan |
| FR-3.10 | Admin dapat menyetujui atau menolak pesanan disertai alasan. Penolakan mengembalikan stok | 22, 23 |
| FR-3.11 | Admin dapat mengisi nomor resi, nomor antrean, dan estimasi tanggal | 23 |
| FR-3.12 | Admin dapat memverifikasi atau menolak bukti pembayaran | 26-admin-transaksi |
| FR-3.13 | Admin dapat mengelola layanan ekspedisi dan biayanya | 36-admin-ekspedisi |

### 4.4 Modul 4: Permohonan

| Kode | Kebutuhan | Halaman |
| :--- | :--- | :--- |
| FR-4.1 | Pelanggan mengajukan permohonan bibit dalam 4 langkah: syarat, data diri, kelengkapan berkas, pengajuan | 12-permohonan-1 sampai 4 |
| FR-4.2 | Pelanggan mengajukan permohonan hijauan dalam 4 langkah terpisah dengan syarat dan berkas sendiri | 12h-permohonan-1 sampai 4 |
| FR-4.3 | Berkas permohonan diunggah dan divalidasi tipe serta ukurannya | 12-3, 12h-3 |
| FR-4.4 | Setelah terkirim, pelanggan melihat nomor permohonan dan perkiraan waktu balasan | 13-permohonan-terkirim |
| FR-4.5 | Pelanggan dapat melacak tahap permohonan | 14-permohonan-1 sampai 4 |
| FR-4.6 | Admin menerbitkan surat balasan berisi keputusan disetujui atau ditolak beserta alasan | 25 |
| FR-4.7 | Petugas mencatat koordinasi: stok tersedia, tanggal pengambilan, waktu dihubungi | 25 |
| FR-4.8 | Admin mengunggah kontrak, pelanggan menyetujuinya | 14-permohonan-3-kontrak |
| FR-4.9 | Pembayaran kontrak memakai mekanisme pembayaran yang sama dengan pesanan | 26 |
| FR-4.10 | Serah terima dijadwalkan dan dikonfirmasi kedua pihak | 14-permohonan-4-serah-terima |
| FR-4.11 | Pelanggan dapat membatalkan permohonan selama belum kontrak | 14-permohonan-1-menunggu (tombol belum ada di wireframe) |

## 5. Aturan Bisnis

Aturan ini mengikat semua modul dan tidak boleh dilanggar tanpa izin.

1. **Pembayaran** hanya transfer atau bayar di tempat (COD), untuk semua produk. Tidak ada e-billing.
2. **Chat** hanya untuk pelanggan yang sudah login.
3. **Tamu** hanya boleh melihat beranda, katalog, dan detail produk. Aksi lain dialihkan ke registrasi.
4. **Stok** dipotong saat pesanan dibuat, dikembalikan saat pesanan ditolak atau dibatalkan. Semua perubahan lewat satu service, tidak boleh `update` kolom `stok` langsung.
5. **Alur produk:** susu dan yogurt memakai keranjang. Bibit (sapi, kambing) dan hijauan (rumput) memakai permohonan. Alur bibit dan alur hijauan terpisah, tidak boleh digabung.
6. **Status pesanan:** Diproses, Disetujui, Dibayar, Disiapkan, Dikirim, Selesai, Ditolak, Dibatalkan.
7. **Tahap permohonan:** pengajuan, surat balasan, koordinasi, kontrak, pembayaran, serah terima, selesai.
8. **Pelanggan nonaktif** tidak bisa masuk, tetapi riwayat pesanannya tetap tersimpan.

## 6. Kebutuhan Non Fungsional

| Aspek | Ketentuan |
| :--- | :--- |
| Keamanan | Semua form memakai `@csrf`. Output pengguna di-escape. Validasi lewat Form Request. Otorisasi lewat Policy atau Gate |
| Unggahan | Bukti bayar, berkas permohonan, dan kontrak divalidasi tipe dan ukuran. Berkas sensitif tidak disimpan di direktori publik |
| Kinerja | Daftar memakai pagination. Query memakai eager loading, tidak ada query di dalam loop atau view |
| Kata sandi | Disimpan dengan hash, tidak pernah ditampilkan atau dikirim balik |
| Bahasa | Seluruh antarmuka dan pesan galat berbahasa Indonesia |

## 7. Kriteria Selesai

Proyek dianggap selesai bila:

1. Seluruh FR di bagian 4 berjalan dan dapat diperagakan.
2. Satu alur penuh berhasil: daftar, pesan susu, bayar transfer, admin verifikasi, status sampai Selesai.
3. Satu alur permohonan bibit dan satu alur permohonan hijauan berhasil sampai serah terima.
4. Tidak ada galat saat `php artisan test` dijalankan.
5. Seluruh 68 halaman wireframe punya halaman nyata yang bisa dibuka.
