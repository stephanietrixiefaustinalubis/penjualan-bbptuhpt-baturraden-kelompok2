<?php

namespace App\Services\Pesanan;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PembayaranService
{
    public function buatPembayaran(array $data): Pembayaran
    {
        return Pembayaran::create($data + [
            'kode_transaksi' => 'TRX-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'status' => 'menunggu',
            'waktu_bayar' => now(),
        ]);
    }

    public function konfirmasi(int $idPembayaran, int $idPetugas): Pembayaran
    {
        return DB::transaction(function () use ($idPembayaran, $idPetugas) {
            $bayar = $this->yangMasihMenunggu($idPembayaran);
            $bayar->update(['status' => 'lunas', 'id_petugas' => $idPetugas]);

            // Pesanan yang menunggu uang transfer naik ke Dibayar. COD tidak mengubah status.
            if ($bayar->jenis === 'pesanan' && $bayar->pesanan->status === 'Disetujui' && $bayar->metode === 'transfer') {
                $bayar->pesanan->update(['status' => 'Dibayar']);
            }

            return $bayar;
        });
    }

    public function tolak(int $idPembayaran, int $idPetugas, string $alasan): Pembayaran
    {
        return DB::transaction(function () use ($idPembayaran, $idPetugas, $alasan) {
            $bayar = $this->yangMasihMenunggu($idPembayaran);
            $bayar->update(['status' => 'ditolak', 'id_petugas' => $idPetugas, 'keterangan' => $alasan]);

            return $bayar;
        });
    }

    private function yangMasihMenunggu(int $id): Pembayaran
    {
        $bayar = Pembayaran::whereKey($id)->lockForUpdate()->firstOrFail();

        if ($bayar->status !== 'menunggu') {
            throw new RuntimeException('Pembayaran ini sudah diproses.');
        }

        return $bayar;
    }
}