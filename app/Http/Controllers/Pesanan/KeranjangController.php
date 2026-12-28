<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\TambahKeranjangRequest;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Services\Pesanan\HargaProduk;
use App\Support\IsiProduk;
use Illuminate\Http\Request;

// Modul 3. Keranjang (wireframe 04, FR-3.1).
class KeranjangController extends Controller
{
    public function index(HargaProduk $harga)
    {
        $items = $this->keranjang()->itemKeranjang()->with('produk.varianHarga', 'produk.fotoProduk')->get()
            ->each(fn ($i) => $i->harga = $harga->untuk($i->produk, $i->ukuran, $i->rasa) ?? 0);
        $subtotal = $items->sum(fn ($i) => $i->harga * $i->jumlah);

        return view('keranjang.index', compact('items', 'subtotal'));
    }

    public function store(TambahKeranjangRequest $request, HargaProduk $harga)
    {
        $data = $request->validated();
        $produk = Produk::with('varianHarga')->findOrFail($data['id_produk']);
        $ukuran = $data['ukuran'] ?? null;
        $rasa = $data['rasa'] ?? null;

        if ($produk->cara_jual !== 'pesan' || ! $produk->status_aktif) {
            return back()->with('galat', 'Produk ini tidak bisa dipesan lewat keranjang.');
        }
        if ($harga->untuk($produk, $ukuran, $rasa) === null) {
            return back()->with('galat', 'Varian yang dipilih tidak tersedia.');
        }

        // Varian yang sama digabung jumlahnya, bukan dibuat baris baru.
        $item = $this->keranjang()->itemKeranjang()->firstOrNew([
            'id_produk' => $produk->id_produk, 'ukuran' => $ukuran, 'rasa' => $rasa,
        ]);
        $jumlah = (int) $item->jumlah + (int) $data['jumlah'];

        if ($jumlah < $this->minimal($produk)) {
            return back()->with('galat', "Minimal order {$produk->nama_produk} ".$this->minimal($produk)." {$produk->satuan}.");
        }

        if ($jumlah > $produk->stok) {
            return back()->with('galat', "Stok {$produk->nama_produk} tinggal {$produk->stok}.");
        }

        $item->jumlah = $jumlah;
        $item->save();

        return redirect()->route('keranjang.index')->with('sukses', 'Masuk ke keranjang.');
    }

    public function update(Request $request, ItemKeranjang $item)
    {
        $this->pastikanMilikSendiri($item);
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);

        if ($data['jumlah'] < $this->minimal($item->produk)) {
            return back()->with('galat', "Minimal order {$item->produk->nama_produk} ".$this->minimal($item->produk)." {$item->produk->satuan}.");
        }

        if ($data['jumlah'] > $item->produk->stok) {
            return back()->with('galat', "Stok {$item->produk->nama_produk} tinggal {$item->produk->stok}.");
        }

        $item->update($data);

        return back()->with('sukses', 'Jumlah diperbarui.');
    }

    public function destroy(ItemKeranjang $item)
    {
        $this->pastikanMilikSendiri($item);
        $item->delete();

        return back()->with('sukses', 'Item dihapus.');
    }

    /** Minimal order diatur Modul 2 (IsiProduk). Selama file itu belum ada, minimalnya 1. */
    private function minimal(Produk $produk): int
    {
        return class_exists(IsiProduk::class) ? IsiProduk::minimal($produk) : 1;
    }

    private function keranjang(): Keranjang
    {
        return Keranjang::firstOrCreate(['id_pengguna' => auth()->id()]);
    }

    private function pastikanMilikSendiri(ItemKeranjang $item): void
    {
        abort_unless($item->keranjang->id_pengguna === auth()->id(), 403);
    }
}