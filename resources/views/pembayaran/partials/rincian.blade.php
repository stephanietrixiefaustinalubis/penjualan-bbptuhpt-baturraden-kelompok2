@php($rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'))
<aside class="card col-side">
    <h3 class="h2" style="font-size:20px">Rincian</h3>
    @foreach ($item->itemPesanan as $i)
        <div class="sum"><span>{{ $i->produk->nama_produk }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->subtotal) }}</b></div>
    @endforeach
    <div class="sum"><span>Ongkos kirim</span><b>{{ $rp($item->ongkos_kirim) }}</b></div>
    <div class="sum total"><span>Total bayar</span><b>{{ $rp($item->total) }}</b></div>
    <p class="sub">Pesanan {{ $item->no_pesanan }} · sudah disetujui admin</p>
</aside>