<?php

namespace Tests\Feature\Pesanan;

use App\Models\Pesanan;
use App\Models\Produk;

/** Langkah-langkah yang dipakai berulang oleh tes Modul 3. */
trait BuatPesanan
{
    protected function susu(int $stok = 10): Produk
    {
        $produk = $this->produk(['stok' => $stok]);
        $produk->varianHarga()->create(['ukuran' => '250 ml', 'rasa' => 'Coklat', 'harga' => 6000]);

        return $produk;
    }

    protected function tambahKeKeranjang(Produk $produk, int $jumlah)
    {
        return $this->post(route('keranjang.store'), [
            'id_produk' => $produk->id_produk, 'jumlah' => $jumlah, 'ukuran' => '250 ml', 'rasa' => 'Coklat',
        ]);
    }

    protected function pesan(Produk $produk, int $jumlah = 3, string $metode = 'ekspedisi'): Pesanan
    {
        $this->actingAs($this->akun('pelanggan'));
        $this->tambahKeKeranjang($produk, $jumlah);
        $this->post(route('checkout.store'), [
            'nama_penerima' => 'Budi', 'no_hp' => '08123', 'metode_pengiriman' => $metode,
            'alamat_kirim' => 'Jl. Raya 1',
        ]);

        return Pesanan::latest('id_pesanan')->firstOrFail();
    }

    protected function setujui(Pesanan $pesanan): void
    {
        // Meniru hasil validasi admin, supaya tes ini tidak bergantung pada controller admin.
        $ongkir = $pesanan->metode_pengiriman === 'ekspedisi' ? 25000 : 0;
        $pesanan->update([
            'status' => 'Disetujui', 'ongkos_kirim' => $ongkir,
            'total' => (float) $pesanan->total + $ongkir, 'batas_bayar' => now()->addDay(),
        ]);
    }
}