<?php

namespace App\Http\Controllers;

use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::firstOrCreate(['id_pengguna' => Auth::id()]);
        $item = $keranjang->item()->with('produk')->get();

        // Harga ditampilkan dari varian_harga, bukan dari input pengguna
        $item->each(fn ($i) => $i->harga = self::hargaSatuan($i));
        $total = $item->sum(fn ($i) => $i->harga * $i->jumlah);

        return view('keranjang.index', compact('item', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'ukuran' => ['nullable', 'string', 'max:50'],
            'rasa' => ['nullable', 'string', 'max:50'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $keranjang = Keranjang::firstOrCreate(['id_pengguna' => Auth::id()]);

        $item = $keranjang->item()
            ->where('id_produk', $data['id_produk'])
            ->where('ukuran', $data['ukuran'] ?? null)
            ->where('rasa', $data['rasa'] ?? null)
            ->first();

        if ($item) {
            $item->increment('jumlah', $data['jumlah']);
        } else {
            $keranjang->item()->create($data);
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, ItemKeranjang $itemKeranjang)
    {
        $this->pastikanMilikSendiri($itemKeranjang);
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);
        $itemKeranjang->update($data);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(ItemKeranjang $itemKeranjang)
    {
        $this->pastikanMilikSendiri($itemKeranjang);
        $itemKeranjang->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    private function pastikanMilikSendiri(ItemKeranjang $item): void
    {
        abort_unless($item->keranjang->id_pengguna === Auth::id(), 403);
    }

    // Dipakai juga oleh PesananController
    public static function hargaSatuan(ItemKeranjang $item): float
    {
        $query = DB::table('varian_harga')->where('id_produk', $item->id_produk);
        if ($item->ukuran) $query->where('ukuran', $item->ukuran);
        if ($item->rasa) $query->where('rasa', $item->rasa);

        $varian = $query->first();

        return $varian ? (float) $varian->harga + (float) $varian->tambahan_harga : 0.0;
    }
}