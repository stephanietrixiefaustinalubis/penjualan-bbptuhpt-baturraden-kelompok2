@extends('layouts.app')
@section('judul', 'Keranjang')
@section('subjudul', 'Cek lagi pesananmu sebelum checkout.')
@section('isi')
@php($rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'))

@if ($items->isEmpty())
    <div class="card" style="text-align:center;padding:32px">
        <p>Keranjangmu masih kosong.</p>
        <a class="btn btn-p" href="{{ route('katalog') }}">Lihat Katalog</a>
    </div>
@else
    <div class="row">
        <div class="col-main" style="display:flex;flex-direction:column;gap:14px">
            @foreach ($items as $i)
                <div class="card item">
                    <div class="info">
                        <b class="nm">{{ $i->produk->nama_produk }}</b>
                        <span class="sub">{{ collect([$i->ukuran, $i->rasa])->filter()->implode(' · ') }}</span>
                        <span class="price">{{ $rp($i->harga) }}</span>
                    </div>
                    <form method="POST" action="{{ route('keranjang.update', $i) }}" style="display:flex;gap:8px">
                        @csrf
                        @method('PATCH')
                        <input class="input" type="number" name="jumlah" value="{{ $i->jumlah }}" min="1" max="{{ $i->produk->stok }}" style="width:90px">
                        <button class="btn btn-o btn-s" type="submit">Ubah</button>
                    </form>
                    <form method="POST" action="{{ route('keranjang.destroy', $i) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-del btn-s" type="submit">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
        <aside class="card col-side">
            <h3>Ringkasan</h3>
            <div class="sum total"><span>Subtotal</span><b>{{ $rp($subtotal) }}</b></div>
            <p class="sub">Ongkos kirim dikonfirmasi admin.</p>
            <a class="btn btn-p" href="{{ route('checkout.index') }}">Checkout</a>
        </aside>
    </div>
@endif
@endsection