<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UnggahBuktiRequest;
use App\Models\Pesanan;
use App\Services\Pesanan\PembayaranService;

class PembayaranController extends Controller
{
    public function show(Pesanan $pesanan)
    {
        $this->pastikanMilikSendiri($pesanan);

        // Sudah ada pembayaran yang menunggu atau lunas: tampilkan keadaannya, jangan minta bayar lagi.
        $bayar = $pesanan->pembayaran()->whereIn('status', ['menunggu', 'lunas'])->latest('id_pembayaran')->first();
        if ($bayar) {
            return view($bayar->metode === 'cod' ? 'pembayaran.cod' : 'pembayaran.terkirim', ['item' => $pesanan, 'bayar' => $bayar]);
        }
        if ($pesanan->status !== 'Disetujui') {
            return redirect()->route('pesanan.show', $pesanan)->with('galat', 'Pesanan belum bisa dibayar.');
        }
        if ($pesanan->batas_bayar && $pesanan->batas_bayar->isPast()) {
            return view('pembayaran.kedaluwarsa', ['item' => $pesanan]);
        }

        $ditolak = $pesanan->pembayaran()->where('status', 'ditolak')->latest('id_pembayaran')->first();

        return view('pembayaran.form', ['item' => $pesanan->load('itemPesanan.produk'), 'ditolak' => $ditolak]);
    }

    public function store(UnggahBuktiRequest $request, Pesanan $pesanan, PembayaranService $service)
    {
        $this->pastikanMilikSendiri($pesanan);

        $sudahAda = $pesanan->pembayaran()->whereIn('status', ['menunggu', 'lunas'])->exists();
        $lewat = $pesanan->batas_bayar && $pesanan->batas_bayar->isPast();
        if ($pesanan->status !== 'Disetujui' || $sudahAda || $lewat) {
            return redirect()->route('pembayaran.show', $pesanan)->with('galat', 'Pembayaran tidak bisa dikirim.');
        }

        $data = $request->validated();
        $service->buatPembayaran([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pengguna' => auth()->id(),
            'jenis' => 'pesanan',
            'metode' => $data['metode'],
            'jumlah' => $pesanan->total,
            // Disk local tidak bisa dibuka lewat URL publik; hanya admin yang bisa mengunduh.
            'file_bukti' => $data['metode'] === 'transfer' ? $request->file('file_bukti')->store('bukti', 'local') : null,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return redirect()->route('pembayaran.show', $pesanan)->with('sukses', 'Pembayaran tercatat.');
    }

    private function pastikanMilikSendiri(Pesanan $pesanan): void
    {
        abort_unless($pesanan->id_pengguna === auth()->id(), 403);
    }
}