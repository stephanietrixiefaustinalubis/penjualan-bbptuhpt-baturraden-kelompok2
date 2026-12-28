<?php

namespace App\Services\Pesanan;

use App\Models\Produk;

/** Harga selalu diambil dari database, tidak pernah dari isian form. */
class HargaProduk
{
    public function untuk(Produk $produk, ?string $ukuran, ?string $rasa): ?float
    {
        $varian = $produk->varianHarga->first(
            fn ($v) => ($v->ukuran ?? '') === ($ukuran ?? '') && ($v->rasa ?? '') === ($rasa ?? '')
        );

        return $varian ? (float) $varian->harga + (float) $varian->tambahan_harga : null;
    }
}