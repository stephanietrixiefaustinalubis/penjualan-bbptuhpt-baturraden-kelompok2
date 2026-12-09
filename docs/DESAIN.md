# DESAIN

Acuan tampilan. Sumber kebenarannya adalah 68 berkas wireframe HTML. Kalau kode dan wireframe berbeda, wireframe yang menang, kecuali untuk dua tombol yang memang belum ada (lihat bagian 5).

## 1. Struktur Halaman

Semua halaman memakai dua layout:

| Layout | Dipakai untuk | Isi |
| :--- | :--- | :--- |
| `layouts/app.blade.php` | Semua halaman pelanggan dan tamu | Header, navigasi, slot pesan sukses dan galat, footer |
| `layouts/admin.blade.php` | Semua halaman admin | Sidebar menu admin, header dengan nama petugas |

Header pelanggan punya dua keadaan. Tamu melihat tombol Masuk dan Daftar. Pelanggan login melihat keranjang, chat, dan menu profil.

## 2. Konvensi Penamaan

- Nama view memakai huruf kecil dan garis bawah: `pesanan/status.blade.php`.
- Potongan yang dipakai ulang diawali garis bawah: `_form.blade.php`, `_kartu_produk.blade.php`.
- Nama route memakai titik: `pesanan.status`, `admin.produk.index`.
- Teks antarmuka berbahasa Indonesia, tanpa singkatan yang tidak umum.

## 3. Komponen yang Dipakai Ulang

Buat sekali, pakai di banyak halaman. Pemiliknya Ketua teknis, perubahan dibahas dulu.

| Komponen | Dipakai di |
| :--- | :--- |
| Kartu produk | 02-katalog, beranda |
| Lencana status | 08-status-*, 15-riwayat, 22-admin-pesanan, 14-permohonan-* |
| Stepper 4 langkah | 12-permohonan-*, 12h-permohonan-* |
| Garis waktu status | 08-status-pesanan, 14-permohonan-* |
| Tabel admin + pagination | seluruh halaman daftar admin |
| Modal konfirmasi | keluar, batal pesanan, hapus data |
| Kotak unggah berkas | 07-pembayaran, 12-3, 12h-3 |

## 4. Peta Halaman ke Route dan View

Tabel ini adalah target implementasi. Route bawaan `Route::resource` yang sekarang ada di `routes/*.php` hanya kerangka awal dan akan diganti mengikuti tabel ini.

| Halaman wireframe | Modul | Route tujuan | View tujuan | Catatan |
| :--- | :--- | :--- | :--- | :--- |
| `00-masuk` | 1 | `GET /masuk` | `auth/masuk.blade.php` | Form masuk dan daftar dalam satu halaman |
| `00-masuk-setelah-keluar` | 1 | `GET /masuk?keluar=1` | `auth/masuk.blade.php` | Varian dengan pesan berhasil keluar |
| `00-keluar-konfirmasi` | 1 | `-` | `layouts/partials/keluar.blade.php` | Modal konfirmasi di layout |
| `01-beranda` | 1 | `GET /` | `beranda/index.blade.php` | Versi pelanggan login |
| `01-beranda-tamu` | 1 | `GET /` | `beranda/index.blade.php` | Varian tamu, header berisi Masuk dan Daftar |
| `02-katalog` | 2 | `GET /katalog` | `produk/katalog.blade.php` | Daftar produk aktif |
| `02-katalog-pilih` | 2 | `GET /katalog?kategori=` | `produk/katalog.blade.php` | Varian dengan kategori terpilih |
| `detail-susu-milky` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Olahan, cara_jual = pesan |
| `detail-susu-milky-pilih` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Varian ukuran atau rasa terpilih |
| `detail-yogurt-raden` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Olahan |
| `detail-yogurt-raden-pilih` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Varian terpilih |
| `detail-sapi-perah` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Bibit, cara_jual = permohonan |
| `detail-kambing-pe` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Bibit |
| `detail-kambing-saanen` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Bibit |
| `detail-rumput-odot` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Hijauan, cara_jual = permohonan |
| `detail-rumput-raja` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Hijauan |
| `detail-rumput-indigofera` | 2 | `GET /produk/{produk}` | `produk/detail.blade.php` | Hijauan |
| `04-keranjang` | 3 | `GET /keranjang` | `keranjang/index.blade.php` | Berisi item |
| `04-keranjang-kosong` | 3 | `GET /keranjang` | `keranjang/index.blade.php` | Keadaan kosong |
| `05-checkout` | 3 | `GET /checkout` | `pesanan/checkout.blade.php` | Form pengiriman dan ekspedisi |
| `05-checkout-error` | 3 | `POST /checkout` | `pesanan/checkout.blade.php` | Varian galat validasi atau stok kurang |
| `06-pesanan-dibuat` | 3 | `GET /pesanan/{pesanan}/dibuat` | `pesanan/dibuat.blade.php` | Nomor pesanan dan batas bayar |
| `07-pembayaran` | 3 | `GET /pesanan/{pesanan}/pembayaran` | `pembayaran/form.blade.php` | Transfer, unggah bukti |
| `07-pembayaran-bukti-terkirim` | 3 | `POST /pesanan/{pesanan}/pembayaran` | `pembayaran/terkirim.blade.php` | Menunggu verifikasi |
| `07-pembayaran-bayar-ditempat` | 3 | `GET /pesanan/{pesanan}/pembayaran` | `pembayaran/cod.blade.php` | Metode COD |
| `07-pembayaran-waktu-habis` | 3 | `GET /pesanan/{pesanan}/pembayaran` | `pembayaran/kedaluwarsa.blade.php` | Pesanan dibatalkan, stok kembali |
| `08-status-pesanan` | 3 | `GET /pesanan/{pesanan}` | `pesanan/status.blade.php` | Status Diproses |
| `08-status-2-disetujui` | 3 | `GET /pesanan/{pesanan}` | `pesanan/status.blade.php` | Status Disetujui |
| `08-status-3-ditolak` | 3 | `GET /pesanan/{pesanan}` | `pesanan/status.blade.php` | Status Ditolak + alasan |
| `08-status-3a-pickup` | 3 | `GET /pesanan/{pesanan}` | `pesanan/status.blade.php` | Ambil sendiri, nomor antrean |
| `08-status-3b-dikirim` | 3 | `GET /pesanan/{pesanan}` | `pesanan/status.blade.php` | Dikirim, nomor resi |
| `08-status-batal-konfirmasi` | 3 | `-` | `pesanan/partials/batal.blade.php` | Modal konfirmasi pembatalan |
| `15-riwayat-pesanan` | 3 | `GET /pesanan` | `pesanan/index.blade.php` | Daftar pesanan pelanggan |
| `09-chat-admin` | 1 | `GET /chat` | `chat/index.blade.php` | Hanya pelanggan login |
| `10-bantuan` | 1 | `GET /bantuan` | `bantuan/index.blade.php` | Boleh dibuka tamu |
| `16-profil` | 1 | `GET /profil` | `profil/edit.blade.php` | Lihat dan ubah profil serta alamat |
| `12-permohonan-1-syarat` | 4 | `GET /permohonan/bibit/syarat` | `permohonan/bibit/syarat.blade.php` | Alur bibit langkah 1 |
| `12-permohonan-2-data-diri` | 4 | `GET /permohonan/bibit/data-diri` | `permohonan/bibit/data_diri.blade.php` | Langkah 2 |
| `12-permohonan-3-kelengkapan` | 4 | `GET /permohonan/bibit/kelengkapan` | `permohonan/bibit/kelengkapan.blade.php` | Langkah 3, unggah berkas |
| `12-permohonan-4-pengajuan` | 4 | `GET /permohonan/bibit/pengajuan` | `permohonan/bibit/pengajuan.blade.php` | Langkah 4, ringkasan |
| `12h-permohonan-1-syarat` | 4 | `GET /permohonan/hijauan/syarat` | `permohonan/hijauan/syarat.blade.php` | Alur hijauan, terpisah dari bibit |
| `12h-permohonan-2-data-diri` | 4 | `GET /permohonan/hijauan/data-diri` | `permohonan/hijauan/data_diri.blade.php` | Langkah 2 |
| `12h-permohonan-3-kelengkapan` | 4 | `GET /permohonan/hijauan/kelengkapan` | `permohonan/hijauan/kelengkapan.blade.php` | Langkah 3 |
| `12h-permohonan-4-pengajuan` | 4 | `GET /permohonan/hijauan/pengajuan` | `permohonan/hijauan/pengajuan.blade.php` | Langkah 4 |
| `13-permohonan-terkirim` | 4 | `GET /permohonan/{permohonan}/terkirim` | `permohonan/terkirim.blade.php` | Nomor permohonan |
| `14-permohonan-1-menunggu` | 4 | `GET /permohonan/{permohonan}` | `permohonan/status.blade.php` | Tahap pengajuan |
| `14-permohonan-2-disetujui` | 4 | `GET /permohonan/{permohonan}` | `permohonan/status.blade.php` | Surat balasan disetujui |
| `14-permohonan-2-ditolak` | 4 | `GET /permohonan/{permohonan}` | `permohonan/status.blade.php` | Surat balasan ditolak |
| `14-permohonan-3-kontrak` | 4 | `GET /permohonan/{permohonan}` | `permohonan/status.blade.php` | Tahap kontrak dan pembayaran |
| `14-permohonan-4-serah-terima` | 4 | `GET /permohonan/{permohonan}` | `permohonan/status.blade.php` | Tahap serah terima |
| `20-admin-login` | 1 | `GET /admin/masuk` | `admin/auth/masuk.blade.php` | Masuk panel admin |
| `20-admin-login-setelah-keluar` | 1 | `GET /admin/masuk?keluar=1` | `admin/auth/masuk.blade.php` | Varian setelah keluar |
| `20-admin-keluar-konfirmasi` | 1 | `-` | `admin/partials/keluar.blade.php` | Modal konfirmasi |
| `21-admin-ringkasan` | 1 | `GET /admin` | `admin/ringkasan.blade.php` | Dashboard, dikerjakan paling akhir |
| `22-admin-pesanan` | 3 | `GET /admin/pesanan` | `admin/pesanan/index.blade.php` | Daftar pesanan |
| `23-admin-pesanan-detail` | 3 | `GET /admin/pesanan/{pesanan}` | `admin/pesanan/show.blade.php` | Setujui, tolak, isi resi |
| `26-admin-transaksi` | 3 | `GET /admin/transaksi` | `admin/transaksi/index.blade.php` | Verifikasi bukti bayar |
| `36-admin-ekspedisi` | 3 | `GET /admin/ekspedisi` | `admin/ekspedisi/index.blade.php` | CRUD ekspedisi |
| `24-admin-permohonan` | 4 | `GET /admin/permohonan` | `admin/permohonan/index.blade.php` | Daftar permohonan |
| `25-admin-permohonan-detail` | 4 | `GET /admin/permohonan/{permohonan}` | `admin/permohonan/show.blade.php` | Surat balasan, koordinasi, kontrak |
| `27-admin-produk` | 2 | `GET /admin/produk` | `admin/produk/index.blade.php` | Daftar produk |
| `28-admin-produk-edit` | 2 | `GET /admin/produk/{produk}/edit` | `admin/produk/edit.blade.php` | Ubah produk dan foto |
| `29-admin-stok` | 2 | `GET /admin/stok` | `admin/stok/index.blade.php` | Tambah stok dan riwayat |
| `30-admin-harga` | 2 | `GET /admin/harga` | `admin/harga/index.blade.php` | CRUD varian harga |
| `35-admin-kategori` | 2 | `GET /admin/kategori` | `admin/kategori/index.blade.php` | CRUD kategori |
| `31-admin-pelanggan` | 1 | `GET /admin/pelanggan` | `admin/pelanggan/index.blade.php` | Daftar pelanggan |
| `32-admin-pelanggan-detail` | 1 | `GET /admin/pelanggan/{pengguna}` | `admin/pelanggan/show.blade.php` | Nonaktifkan atau hapus |
| `33-admin-chat` | 1 | `GET /admin/chat` | `admin/chat/index.blade.php` | Balas chat |

## 5. Yang Belum Ada di Wireframe

Dua tombol berikut wajib ditambah waktu implementasi, lalu wireframe menyusul:

1. Tombol nonaktifkan atau hapus pelanggan di `32-admin-pelanggan-detail`.
2. Tombol batalkan permohonan di `14-permohonan-1-menunggu`.

## 6. Catatan Tampilan

- Tailwind CSS 4 sudah terpasang tetapi layout saat ini masih memakai CSS biasa. Tim memilih satu cara, lihat `tech-stack.md` bagian 2.
- Font wireframe memakai Plus Jakarta Sans. Kalau dipakai, muat lewat Vite, bukan lewat tautan Google Fonts di tiap halaman.
- Semua daftar memakai pagination, bukan gulir tanpa batas.
- Setiap halaman daftar wajib punya keadaan kosong yang jelas, contohnya `04-keranjang-kosong`.
