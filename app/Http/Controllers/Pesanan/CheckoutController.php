<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\CheckoutRequest;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Services\Pesanan\HargaProduk;
use App\Services\Produk\StokService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

// Modul 3. Checkout (wireframe 05, FR-3.2 sampai FR-3.4).
class CheckoutController extends Controller
{
    public function index(HargaProduk $harga)
    {
        $items = $this->isiKeranjang()
            ->each(fn ($i) => $i->harga = $harga->untuk($i->produk, $i->ukuran, $i->rasa) ?? 0);

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('galat', 'Keranjangmu masih kosong.');
        }

        return view('pesanan.checkout', [
            'items' => $items,
            'subtotal' => $items->sum(fn ($i) => $i->harga * $i->jumlah),
            'pengguna' => auth()->user(),
        ]);
    }

    public function store(CheckoutRequest $request, StokService $stok, HargaProduk $harga)
    {
        $data = $request->validated();

        try {
            $pesanan = DB::transaction(function () use ($data, $stok, $harga) {
                $items = $this->isiKeranjang();
                if ($items->isEmpty()) {
                    throw new RuntimeException('Keranjangmu masih kosong.');
                }

                $pesanan = Pesanan::create([
                    'no_pesanan' => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(4)),
                    'id_pengguna' => auth()->id(),
                    'nama_penerima' => $data['nama_penerima'],
                    'no_hp' => $data['no_hp'],
                    'metode_pengiriman' => $data['metode_pengiriman'],
                    'alamat_kirim' => $data['metode_pengiriman'] === 'ekspedisi' ? $data['alamat_kirim'] : null,
                    'catatan' => $data['catatan'] ?? null,
                    'status' => 'Diproses',
                ]);

                $total = 0;
                foreach ($items as $item) {
                    $satuan = $harga->untuk($item->produk, $item->ukuran, $item->rasa);
                    if ($satuan === null || ! $item->produk->status_aktif) {
                        throw new RuntimeException("{$item->produk->nama_produk} sudah tidak dijual.");
                    }

                    // Gagal di sini membatalkan seluruh transaction, termasuk pesanannya.
                    $stok->potongStok($item->id_produk, $item->jumlah, $pesanan->no_pesanan);
                    $pesanan->itemPesanan()->create([
                        'id_produk' => $item->id_produk,
                        'ukuran' => $item->ukuran,
                        'rasa' => $item->rasa,
                        'jumlah' => $item->jumlah,
                        'harga_satuan' => $satuan,
                        'subtotal' => $satuan * $item->jumlah,
                    ]);
                    $total += $satuan * $item->jumlah;
                    $item->delete();
                }

                $pesanan->update(['total' => $total]);

                return $pesanan;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('keranjang.index')->with('galat', $e->getMessage());
        }

        return redirect()->route('pesanan.dibuat', $pesanan);
    }

    private function isiKeranjang()
    {
        $keranjang = Keranjang::firstOrCreate(['id_pengguna' => auth()->id()]);

        return $keranjang->itemKeranjang()->with('produk.varianHarga')->get();
    }
}