<?php

namespace App\Services\Produk;

use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/**
 * Milik Modul 2 (Produk). Dipakai Modul 3 (Pesanan) dan Modul 4 (Permohonan).
 * Aturan: stok dipotong saat pesanan dibuat, dikembalikan saat ditolak/dibatalkan,
 * setiap perubahan dicatat di riwayat_stok (masuk, keluar, kembali).
 */
class StokService
{
    public function cekStok(int $idProduk, int $jumlah): bool
    {
        return (int) Produk::whereKey($idProduk)->value('stok') >= $jumlah;
    }

    public function potongStok(int $idProduk, int $jumlah, ?string $referensi = null, ?int $idPetugas = null): void
    {
        $this->ubah($idProduk, -$jumlah, 'keluar', $referensi, $idPetugas);
    }

    public function kembalikanStok(int $idProduk, int $jumlah, ?string $referensi = null, ?int $idPetugas = null): void
    {
        $this->ubah($idProduk, $jumlah, 'kembali', $referensi, $idPetugas);
    }

    public function tambahStok(int $idProduk, int $jumlah, ?string $referensi = null, ?int $idPetugas = null): void
    {
        $this->ubah($idProduk, $jumlah, 'masuk', $referensi, $idPetugas);
    }

    private function ubah(int $idProduk, int $selisih, string $jenis, ?string $referensi, ?int $idPetugas): void
    {
        if ($selisih === 0) {
            throw new InvalidArgumentException('Jumlah tidak boleh nol.');
        }

        DB::transaction(function () use ($idProduk, $selisih, $jenis, $referensi, $idPetugas) {
            $produk = Produk::whereKey($idProduk)->lockForUpdate()->firstOrFail();

            if ($produk->stok + $selisih < 0) {
                throw new RuntimeException('Stok tidak mencukupi.');
            }

            $produk->update(['stok' => $produk->stok + $selisih]);

            RiwayatStok::create([
                'id_produk' => $idProduk,
                'id_petugas' => $idPetugas,
                'jenis' => $jenis,
                'jumlah' => abs($selisih),
                'tanggal' => now()->toDateString(),
                'referensi' => $referensi,
            ]);
        });
    }
}
