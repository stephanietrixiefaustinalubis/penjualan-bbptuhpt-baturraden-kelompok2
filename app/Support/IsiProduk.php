<?php

namespace App\Support;

use App\Models\Produk;

/** Teks tetap per produk dari wireframe (resources/data/produk.json), dicocokkan lewat SKU. */
class IsiProduk
{
    private static ?array $data = null;

    public static function untuk(Produk $produk): array
    {
        self::$data ??= json_decode(file_get_contents(resource_path('data/produk.json')), true);

        return self::$data[$produk->sku] ?? [];
    }

    public static function minimal(Produk $produk): int
    {
        return max(1, (int) (self::untuk($produk)['min'] ?? 1));
    }

    /** Teks "/250 ml" untuk olahan (ukuran terkecil), selain itu "/satuan". */
    public static function perSatuan(Produk $produk): string
    {
        $termurah = $produk->varianHarga->sortBy(fn ($v) => $v->harga + $v->tambahan_harga)->first();

        return '/'.($produk->cara_jual === 'pesan' && $termurah?->ukuran ? $termurah->ukuran : $produk->satuan);
    }
}