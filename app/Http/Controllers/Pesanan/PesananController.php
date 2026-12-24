<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Pesanan\BatalPesanan;
use RuntimeException;

// Modul 3. Pesanan milik pelanggan (wireframe 06, 08, 15; FR-3.7 sampai FR-3.9).
class PesananController extends Controller
{
    public const BOLEH_BATAL = ['Diproses', 'Disetujui', 'Dibayar'];

    public function index()
    {
        $items = Pesanan::with('itemPesanan.produk')
            ->where('id_pengguna', auth()->id())
            ->orderByDesc('id_pesanan')
            ->paginate(10);

        return view('pesanan.index', compact('items'));
    }

    public function show(Pesanan $pesanan)
    {
        $this->pastikanMilikSendiri($pesanan);
        $pesanan->load('itemPesanan.produk', 'ekspedisi', 'pembayaran');

        return view('pesanan.status', [
            'item' => $pesanan,
            'bolehBatal' => in_array($pesanan->status, self::BOLEH_BATAL, true),
        ]);
    }

    public function dibuat(Pesanan $pesanan)
    {
        $this->pastikanMilikSendiri($pesanan);

        return view('pesanan.dibuat', ['item' => $pesanan->load('itemPesanan.produk')]);
    }

    public function batal(Pesanan $pesanan, BatalPesanan $batal)
    {
        $this->pastikanMilikSendiri($pesanan);

        try {
            $batal->jalankan($pesanan, 'Dibatalkan', self::BOLEH_BATAL);
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan)->with('sukses', 'Pesanan dibatalkan.');
    }

    private function pastikanMilikSendiri(Pesanan $pesanan): void
    {
        abort_unless($pesanan->id_pengguna === auth()->id(), 403);
    }
}