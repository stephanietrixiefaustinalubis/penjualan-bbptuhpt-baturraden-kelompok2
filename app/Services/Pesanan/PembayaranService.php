<?php

namespace App\Services\Pesanan;

/**
 * Milik Modul 3 (Pesanan). Dipakai juga oleh Modul 4 (Permohonan) untuk pembayaran kontrak.
 * Metode pembayaran hanya transfer atau cod untuk semua produk.
 * TODO (Anggota 3): isi sesuai docs/PRD.md dan docs/user-flow.md.
 */
class PembayaranService
{
    public function buatPembayaran(array $data): void
    {
        // TODO: simpan ke tabel pembayaran (jenis: pesanan | permohonan), buat kode_transaksi unik
    }

    public function konfirmasi(int $idPembayaran, int $idPetugas): void
    {
        // TODO: ubah status menjadi lunas, lalu perbarui status pesanan menjadi Dibayar
    }

    public function tolak(int $idPembayaran, int $idPetugas, string $alasan): void
    {
        // TODO
    }
}
