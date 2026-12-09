# CLAUDE.md

Sistem Pemasaran dan Pemesanan Produk BBPTUHPT Baturraden. Aturan di bawah wajib dipatuhi pada setiap perubahan. Jika ragu, tanya user dulu.

## 1. Tech Stack

- Laravel 13 + Blade, server-rendered. PHP 8.3, MySQL.
- DILARANG mengubah arsitektur menjadi SPA (React/Vue/Inertia) tanpa izin eksplisit dari user.
- Detail lengkap dan catatan konfigurasi ada di `@docs/tech-stack.md`.

## 2. Kebijakan Database

- Skema acuan ada di `@docs/db-schema.md` (20 tabel, dari ERD). WAJIB dibaca sebelum menulis Model, Query, atau Form Request.
- Pakai nama tabel dan kolom persis seperti di skema (mis. `id_pengguna`, `id_pesanan`), termasuk primary key kustom dan nama tabel di Model (`$table`, `$primaryKey`).
- Migrasi awal 20 tabel SUDAH ADA di `database/migrations`. Jangan menulis ulang atau mengubah berkas migrasi yang sudah pernah dijalankan anggota lain. Perubahan skema dibuat lewat migrasi BARU.
- DILARANG mengubah, me-rename, atau menghapus tabel/kolom existing tanpa konfirmasi user.
- Autentikasi memakai tabel `pengguna` (kolom kata sandi `kata_sandi`), bukan tabel `users` bawaan. Migrasi bawaan Laravel tetap dibiarkan karena dipakai tabel sesi dan antrean.

## 3. Source of Truth Dokumentasi

Selalu ikuti dokumen berikut. Jika kode dan dokumen bertentangan, dokumen menang. Jika antar dokumen bertentangan, tanya user.

- `@docs/PRD.md` - aktor, ruang lingkup, kebutuhan fungsional berkode FR
- `@docs/db-schema.md` - skema 20 tabel
- `@docs/tech-stack.md` - teknologi dan konfigurasi
- `@docs/user-flow.md` - alur layar per peran
- `@docs/DESAIN.md` - peta 68 halaman wireframe ke route dan view
- `@docs/implementation-plan.md` - fase, pembagian tugas, kepemilikan berkas

## 4. Standar ECC

Terapkan skill berikut pada setiap perubahan kode:

- `laravel-patterns`
- `laravel-security`
- `laravel-tdd`
- `laravel-verification`

Alur: tulis tes dulu (TDD), implementasi, lalu jalankan verifikasi sebelum menyatakan selesai.

Skill ini dipasang di `.claude/skills/`. Kalau foldernya belum ada, laporkan ke user, jangan berpura-pura sudah menerapkannya.

## 5. Security dan Kualitas

- Semua form Blade wajib memakai `@csrf` (dan `@method` untuk PUT/PATCH/DELETE).
- Output data user wajib di-escape dengan `{{ }}`. Hindari `{!! !!}` kecuali isi sudah disanitasi.
- Validasi selalu lewat Form Request, bukan langsung di controller.
- Cegah N+1 query: gunakan eager loading (`with()`), jangan query di dalam loop atau view.
- Otorisasi lewat Policy atau Gate. Pisahkan akses pelanggan, admin, dan petugas.
- Unggahan berkas divalidasi tipe dan ukuran. Berkas sensitif (berkas permohonan, kontrak, bukti bayar) disimpan di disk `local`, bukan di direktori publik.

## 6. Aturan Bisnis (jangan dilanggar)

- Pembayaran hanya Transfer atau COD untuk semua produk. Tidak ada e-billing.
- Chat hanya untuk pelanggan yang sudah login.
- Pengunjung tamu hanya boleh melihat beranda, katalog, dan detail produk. Aksi chat, pesan, atau permohonan diarahkan ke registrasi.
- Stok dipotong saat pesanan dibuat dan dikembalikan jika ditolak atau dibatalkan. Setiap perubahan stok dicatat di `riwayat_stok` (jenis: masuk, keluar, kembali). Jangan ubah kolom `stok` langsung, semua lewat `App\Services\Produk\StokService`.
- Susu dan yogurt memakai keranjang. Bibit (sapi, kambing) dan hijauan (rumput) memakai alur permohonan. Alur bibit dan alur hijauan TERPISAH, jangan digabung, termasuk route, view, dan syarat berkasnya.
- Status pesanan: Diproses, Disetujui, Dibayar, Disiapkan, Dikirim, Selesai, serta Ditolak dan Dibatalkan.
- Tahap permohonan: pengajuan, surat balasan, koordinasi, kontrak, pembayaran, serah terima, selesai.
- Pelanggan nonaktif tidak bisa masuk, tetapi riwayat pesanannya tetap tersimpan.

## 7. Kepemilikan Berkas dan Kerja Tim

Proyek dikerjakan 4 anggota, 1 anggota = 1 modul CRUD. Daftar pemilik tiap berkas ada di `@docs/implementation-plan.md` bagian 5.

- Modul 1 Pengguna: `pengguna`, `percakapan`, `pesan_chat`
- Modul 2 Produk: `kategori`, `produk`, `foto_produk`, `varian_harga`, `riwayat_stok`
- Modul 3 Pesanan: `keranjang`, `item_keranjang`, `pesanan`, `item_pesanan`, `ekspedisi`, `pembayaran`
- Modul 4 Permohonan: `permohonan`, `berkas_permohonan`, `surat_balasan`, `koordinasi_petugas`, `kontrak`, `serah_terima`

Berkas bersama (`routes/web.php`, `config/*`, `composer.json`, `package.json`, `.env.example`, berkas ini, dan `resources/views/layouts/*`) hanya diubah oleh Ketua teknis.

## 8. Cakupan Perubahan

- Ubah hanya file yang diminta. Jangan refactor atau mengubah file lain tanpa izin.
- Perubahan yang berisiko (skema, dependensi, konfigurasi, penghapusan data) wajib dikonfirmasi dulu.
- DILARANG menjalankan `git commit`, `git push`, atau membuat Pull Request tanpa diminta user secara eksplisit.
