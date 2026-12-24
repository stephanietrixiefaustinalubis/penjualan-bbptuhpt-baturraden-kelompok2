<?php

namespace App\Services\Pesanan;

use App\Models\Pesanan;
use App\Services\Produk\StokService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Batal dan tolak sama-sama mengembalikan stok, jadi logikanya disatukan di sini. */
class BatalPesanan
{
    public function __construct(private StokService $stok) {}

    public function jalankan(Pesanan $pesanan, string $statusBaru, array $dariStatus, ?string $alasan = null): void
    {
        DB::transaction(function () use ($pesanan, $statusBaru, $dariStatus, $alasan) {
            // Baca ulang sambil dikunci, supaya klik dua kali tidak mengembalikan stok dua kali.
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();

            if (! in_array($p->status, $dariStatus, true)) {
                throw new RuntimeException("Pesanan berstatus {$p->status} tidak bisa diubah.");
            }

            foreach ($p->itemPesanan as $item) {
                $this->stok->kembalikanStok($item->id_produk, $item->jumlah, $p->no_pesanan);
            }

            $p->update(['status' => $statusBaru, 'alasan_penolakan' => $alasan]);
            $p->pembayaran()->where('status', 'menunggu')->update(['status' => 'ditolak', 'keterangan' => "Pesanan {$statusBaru}."]);
        });
    }
}