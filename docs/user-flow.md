# User Flow

Alur pemakaian sistem, mengacu pada 68 halaman wireframe. Kode dalam kurung adalah nama berkas wireframe.

## 1. Tamu

```
Buka situs
  -> Beranda tamu (01-beranda-tamu)
  -> Katalog (02-katalog) -> saring kategori (02-katalog-pilih)
  -> Detail produk (detail-*)
       |
       +-- klik Pesan / Ajukan Permohonan / Chat
             -> dialihkan ke halaman Masuk dan Daftar (00-masuk)
```

Tamu tidak pernah melihat keranjang, pesanan, permohonan, atau chat.

## 2. Registrasi dan Masuk

```
00-masuk
  -> Daftar: nama, no HP, surel, kota, alamat, kata sandi
       -> akun dibuat dengan peran pelanggan dan status aktif
       -> langsung masuk -> Beranda (01-beranda)
  -> Masuk: surel + kata sandi
       -> akun nonaktif: ditolak dengan pesan "akun dinonaktifkan"
       -> peran admin atau petugas: diarahkan ke panel admin
  -> Keluar: konfirmasi (00-keluar-konfirmasi) -> 00-masuk-setelah-keluar
```

## 3. Pesan Produk Olahan (susu dan yogurt)

```
Katalog (02) -> Detail produk (detail-susu-milky)
  -> pilih varian ukuran atau rasa (detail-susu-milky-pilih)
  -> Tambah ke keranjang
Keranjang (04-keranjang)            [kosong: 04-keranjang-kosong]
  -> ubah jumlah atau hapus item
  -> Checkout (05-checkout)
       isi nama penerima, no HP, alamat kirim, catatan
       pilih metode pengiriman: ekspedisi atau ambil sendiri
       pilih layanan ekspedisi -> ongkos kirim terisi
       |
       +-- stok kurang atau data tidak lengkap -> 05-checkout-error
       |
       -> Buat pesanan
            status = Diproses
            STOK DIPOTONG, tercatat di riwayat_stok jenis keluar
            -> 06-pesanan-dibuat (nomor pesanan + batas waktu bayar)
```

### 3.1 Pembayaran

```
07-pembayaran
  -> Transfer: tampilkan rekening -> unggah bukti -> 07-pembayaran-bukti-terkirim
  -> Bayar di tempat: 07-pembayaran-bayar-ditempat
  -> Lewat batas waktu: 07-pembayaran-waktu-habis
       pesanan menjadi Dibatalkan, STOK DIKEMBALIKAN (jenis kembali)
```

### 3.2 Status Pesanan

```
08-status-pesanan
  Diproses
    -> admin menyetujui  -> Disetujui (08-status-2-disetujui)
    -> admin menolak     -> Ditolak   (08-status-3-ditolak), STOK DIKEMBALIKAN
  Disetujui -> pembayaran diverifikasi -> Dibayar -> Disiapkan
  Disiapkan
    -> ambil sendiri -> nomor antrean (08-status-3a-pickup) -> Selesai
    -> ekspedisi     -> nomor resi     (08-status-3b-dikirim) -> Dikirim -> Selesai
  Pelanggan membatalkan selama belum Disiapkan
    -> konfirmasi (08-status-batal-konfirmasi) -> Dibatalkan, STOK DIKEMBALIKAN

Riwayat seluruh pesanan: 15-riwayat-pesanan
```

## 4. Permohonan Bibit

Alur ini terpisah penuh dari hijauan. Jangan disatukan.

```
Detail bibit (detail-sapi-perah, detail-kambing-pe, detail-kambing-saanen)
  -> Ajukan Permohonan
12-permohonan-1-syarat        baca syarat khusus bibit
12-permohonan-2-data-diri     data pemohon, jumlah, jenis kelamin, umur
12-permohonan-3-kelengkapan   unggah berkas (surat permohonan, identitas)
12-permohonan-4-pengajuan     periksa ringkasan -> Kirim
13-permohonan-terkirim        nomor permohonan + batas waktu surat balasan
```

## 5. Permohonan Hijauan

```
Detail hijauan (detail-rumput-odot, detail-rumput-raja, detail-rumput-indigofera)
  -> Ajukan Permohonan
12h-permohonan-1-syarat       syarat khusus hijauan, berbeda dari bibit
12h-permohonan-2-data-diri    data pemohon, jumlah dalam kg
12h-permohonan-3-kelengkapan  unggah berkas hijauan
12h-permohonan-4-pengajuan    periksa ringkasan -> Kirim
13-permohonan-terkirim
```

## 6. Tahap Permohonan (bibit dan hijauan sama setelah terkirim)

```
14-permohonan-1-menunggu      tahap pengajuan, menunggu surat balasan
  -> admin menolak   -> 14-permohonan-2-ditolak (alasan ditampilkan). Selesai.
  -> admin menyetujui -> 14-permohonan-2-disetujui (surat balasan dapat diunduh)
14-permohonan-3-kontrak       unduh kontrak -> setujui -> bayar (alur pembayaran bagian 3.1)
14-permohonan-4-serah-terima  jadwal dan lokasi -> konfirmasi -> selesai
```

## 7. Chat dan Bantuan

```
Pelanggan login -> 09-chat-admin -> kirim pesan
  percakapan boleh terkait satu pesanan (id_pesanan terisi) atau umum
Admin -> 33-admin-chat -> pilih percakapan -> balas
Tamu klik chat -> dialihkan ke 00-masuk
Pusat bantuan: 10-bantuan, boleh dibuka tamu
```

## 8. Alur Admin

```
20-admin-login -> 21-admin-ringkasan

Pesanan     : 22-admin-pesanan -> 23-admin-pesanan-detail
              setujui / tolak + alasan / isi resi, antrean, estimasi
Transaksi   : 26-admin-transaksi -> verifikasi atau tolak bukti bayar
Permohonan  : 24-admin-permohonan -> 25-admin-permohonan-detail
              terbitkan surat balasan, catat koordinasi, unggah kontrak,
              jadwalkan serah terima
Produk      : 27-admin-produk -> 28-admin-produk-edit
Kategori    : 35-admin-kategori
Varian harga: 30-admin-harga
Stok        : 29-admin-stok (tambah stok masuk, lihat riwayat)
Pelanggan   : 31-admin-pelanggan -> 32-admin-pelanggan-detail
              nonaktifkan atau hapus
Ekspedisi   : 36-admin-ekspedisi
Keluar      : 20-admin-keluar-konfirmasi -> 20-admin-login-setelah-keluar
```

## 9. Titik yang Belum Ada di Wireframe

Dua hal ini wajib ditambah saat implementasi:

1. Tombol nonaktifkan atau hapus pelanggan di `32-admin-pelanggan-detail`.
2. Tombol batalkan permohonan di `14-permohonan-1-menunggu`.
