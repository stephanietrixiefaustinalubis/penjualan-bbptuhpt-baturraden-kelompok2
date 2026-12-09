# Skema Database (db-schema)

Sumber: ERD Pembagian Modul 4 Anggota. 20 tabel, 4 modul. File ini wajib dibaca sebelum menulis Model, Query, atau Form Request (aturan CLAUDE.md).

**Catatan:** nilai ENUM pada migration adalah usulan awal (ditandai `SESUAIKAN` di kodenya). Statuses pesanan, jenis riwayat stok, dan metode pembayaran mengikuti aturan bisnis; sisanya konfirmasikan ke tim sebelum dipakai.


## Modul 1: CRUD Pengguna (+ Chat) (Anggota 1)


### `pengguna`  (PK: `id_pengguna`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pengguna` | INT | PK |
| `nama_lengkap` | VARCHAR |  |
| `no_hp` | VARCHAR |  |
| `email` | VARCHAR |  |
| `kota_kabupaten` | VARCHAR |  |
| `alamat` | TEXT |  |
| `kata_sandi` | VARCHAR |  |
| `peran` | ENUM | nilai: pelanggan, admin, petugas |
| `bagian` | VARCHAR |  |
| `status_akun` | ENUM | nilai: aktif, nonaktif |
| `tanggal_daftar` | DATETIME |  |

### `percakapan`  (PK: `id_percakapan`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_percakapan` | INT | PK |
| `id_pengguna` | INT | FK → `pengguna.id_pengguna` |
| `id_pesanan` | INT | FK → `pesanan.id_pesanan` |
| `terakhir_diperbarui` | DATETIME |  |

### `pesan_chat`  (PK: `id_pesan`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesan` | INT | PK |
| `id_percakapan` | INT | FK → `percakapan.id_percakapan` |
| `id_pengirim` | INT | FK → `pengguna.id_pengguna` |
| `isi` | TEXT |  |
| `waktu` | DATETIME |  |
| `dibaca` | BOOL |  |

## Modul 2: CRUD Produk (+ Kategori, Stok) (Anggota 2)


### `kategori`  (PK: `id_kategori`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_kategori` | INT | PK |
| `nama_kategori` | VARCHAR |  |

### `produk`  (PK: `id_produk`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_produk` | INT | PK |
| `id_kategori` | INT | FK → `kategori.id_kategori` |
| `sku` | VARCHAR |  |
| `nama_produk` | VARCHAR |  |
| `deskripsi` | TEXT |  |
| `jenis_ras` | VARCHAR |  |
| `satuan` | VARCHAR |  |
| `stok` | INT |  |
| `cara_jual` | ENUM | nilai: pesan, permohonan |
| `status_aktif` | BOOL |  |

### `foto_produk`  (PK: `id_foto`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_foto` | INT | PK |
| `id_produk` | INT | FK → `produk.id_produk` |
| `nama_file` | VARCHAR |  |
| `urutan` | INT |  |

### `varian_harga`  (PK: `id_varian`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_varian` | INT | PK |
| `id_produk` | INT | FK → `produk.id_produk` |
| `jenis_kelamin` | ENUM | nilai: jantan, betina |
| `rentang_umur` | VARCHAR |  |
| `rentang_berat` | VARCHAR |  |
| `ukuran` | VARCHAR |  |
| `rasa` | VARCHAR |  |
| `harga` | DECIMAL |  |
| `tambahan_harga` | DECIMAL |  |

### `riwayat_stok`  (PK: `id_riwayat`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_riwayat` | INT | PK |
| `id_produk` | INT | FK → `produk.id_produk` |
| `id_petugas` | INT | FK → `pengguna.id_pengguna` |
| `jenis` | ENUM | nilai: masuk, keluar, kembali |
| `jumlah` | INT |  |
| `tanggal` | DATE |  |
| `referensi` | VARCHAR |  |
| `keterangan` | TEXT |  |

## Modul 3: CRUD Pesanan (+ Keranjang, Bayar) (Anggota 3)


### `keranjang`  (PK: `id_keranjang`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_keranjang` | INT | PK |
| `id_pengguna` | INT | FK → `pengguna.id_pengguna` |

### `item_keranjang`  (PK: `id_item`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_item` | INT | PK |
| `id_keranjang` | INT | FK → `keranjang.id_keranjang` |
| `id_produk` | INT | FK → `produk.id_produk` |
| `ukuran` | VARCHAR |  |
| `rasa` | VARCHAR |  |
| `jumlah` | INT |  |

### `pesanan`  (PK: `id_pesanan`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesanan` | INT | PK |
| `no_pesanan` | VARCHAR |  |
| `id_pengguna` | INT | FK → `pengguna.id_pengguna` |
| `id_ekspedisi` | INT | FK → `ekspedisi.id_ekspedisi` |
| `nama_penerima` | VARCHAR |  |
| `no_hp` | VARCHAR |  |
| `alamat_kirim` | TEXT |  |
| `catatan` | TEXT |  |
| `metode_pengiriman` | ENUM | nilai: ekspedisi, ambil_sendiri |
| `ongkos_kirim` | DECIMAL |  |
| `total` | DECIMAL |  |
| `status` | ENUM | nilai: Diproses, Disetujui, Dibayar, Disiapkan, Dikirim, Selesai, Ditolak, Dibatalkan |
| `alasan_penolakan` | TEXT |  |
| `no_antrean` | VARCHAR |  |
| `no_resi` | VARCHAR |  |
| `estimasi_tanggal` | DATE |  |
| `jenis_estimasi` | ENUM | nilai: kirim, ambil |
| `tanggal_pesan` | DATETIME |  |
| `batas_bayar` | DATETIME |  |

### `item_pesanan`  (PK: `id_item`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_item` | INT | PK |
| `id_pesanan` | INT | FK → `pesanan.id_pesanan` |
| `id_produk` | INT | FK → `produk.id_produk` |
| `ukuran` | VARCHAR |  |
| `rasa` | VARCHAR |  |
| `jumlah` | INT |  |
| `harga_satuan` | DECIMAL |  |
| `subtotal` | DECIMAL |  |

### `ekspedisi`  (PK: `id_ekspedisi`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_ekspedisi` | INT | PK |
| `kurir` | VARCHAR |  |
| `layanan` | VARCHAR |  |
| `estimasi` | VARCHAR |  |
| `biaya` | DECIMAL |  |
| `status_aktif` | BOOL |  |

### `pembayaran`  (PK: `id_pembayaran`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pembayaran` | INT | PK |
| `kode_transaksi` | VARCHAR |  |
| `id_pesanan` | INT | FK → `pesanan.id_pesanan` |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `id_pengguna` | INT | FK → `pengguna.id_pengguna` |
| `id_petugas` | INT | FK → `pengguna.id_pengguna` |
| `jenis` | ENUM | nilai: pesanan, permohonan |
| `metode` | ENUM | nilai: transfer, cod |
| `jumlah` | DECIMAL |  |
| `file_bukti` | VARCHAR |  |
| `status` | ENUM | nilai: menunggu, lunas, ditolak |
| `waktu_bayar` | DATETIME |  |
| `keterangan` | TEXT |  |

## Modul 4: CRUD Permohonan (Bibit, Hijauan) (Anggota 4)


### `permohonan`  (PK: `id_permohonan`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_permohonan` | INT | PK |
| `no_permohonan` | VARCHAR |  |
| `id_pengguna` | INT | FK → `pengguna.id_pengguna` |
| `id_produk` | INT | FK → `produk.id_produk` |
| `jenis` | ENUM | nilai: bibit, hijauan |
| `jumlah` | INT |  |
| `satuan` | ENUM | nilai: ekor, kg |
| `jenis_kelamin` | ENUM | nilai: jantan, betina |
| `umur` | VARCHAR |  |
| `catatan` | TEXT |  |
| `tahap` | ENUM | nilai: pengajuan, surat_balasan, koordinasi, kontrak, pembayaran, serah_terima, selesai |
| `status` | ENUM | nilai: diproses, disetujui, ditolak, dibatalkan, selesai |
| `tanggal_kirim` | DATETIME |  |
| `batas_surat_balasan` | DATE |  |

### `berkas_permohonan`  (PK: `id_berkas`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_berkas` | INT | PK |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `jenis_berkas` | ENUM | nilai: surat_permohonan, identitas, lainnya |
| `nama_file` | VARCHAR |  |

### `surat_balasan`  (PK: `id_surat`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_surat` | INT | PK |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `id_petugas` | INT | FK → `pengguna.id_pengguna` |
| `keputusan` | ENUM | nilai: disetujui, ditolak |
| `alasan` | TEXT |  |
| `nama_file` | VARCHAR |  |
| `tanggal_terbit` | DATE |  |

### `koordinasi_petugas`  (PK: `id_koordinasi`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_koordinasi` | INT | PK |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `id_petugas` | INT | FK → `pengguna.id_pengguna` |
| `stok_tersedia` | INT |  |
| `tanggal_pengambilan` | DATE |  |
| `waktu_dihubungi` | DATETIME |  |
| `catatan` | TEXT |  |

### `kontrak`  (PK: `id_kontrak`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_kontrak` | INT | PK |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `nilai_kontrak` | DECIMAL |  |
| `nama_file` | VARCHAR |  |
| `disetujui` | BOOL |  |
| `tanggal_tanda_tangan` | DATE |  |

### `serah_terima`  (PK: `id_serah_terima`)

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_serah_terima` | INT | PK |
| `id_permohonan` | INT | FK → `permohonan.id_permohonan` |
| `jadwal` | DATETIME |  |
| `lokasi` | VARCHAR |  |
| `dokumen_diterima` | TEXT |  |
| `dikonfirmasi` | BOOL |  |
| `tanggal_selesai` | DATE |  |
