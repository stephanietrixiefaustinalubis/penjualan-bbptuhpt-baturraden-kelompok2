@extends('layouts.app')

@section('judul', 'Keranjang')

@section('hero')
    <div class="page-title">
        <h1>Keranjang Belanja Anda</h1>
        <p>Periksa kembali produk pilihan Anda sebelum melanjutkan pesanan.</p>
    </div>
@endsection

@section('isi')
@php($rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'))

@include('partials.tahapan', ['aktif' => 1])

@if ($items->isEmpty())
    <div class="card ok">
        <div class="big-ok" style="background:#E4E5CF;color:#384929">@include('partials.ikon', ['n' => 'kosong'])</div>
        <h2 class="h2" style="margin:0;font-size:26px">Keranjang masih kosong</h2>
        <p class="sub" style="margin:0;max-width:420px">Pilih produk olahan dari katalog, lalu tambahkan ke keranjang. Bibit sapi, kambing, dan hijauan pakan dibeli lewat permohonan.</p>
        <div style="display:flex;gap:12px;margin-top:8px"><a class="btn btn-p" href="{{ route('katalog') }}">Lihat Katalog</a><a class="btn btn-o" href="{{ route('chat.index') }}">Tanya Admin</a></div>
    </div>
@else
    <div class="row">
        <div class="col-main">
            @foreach ($items as $i)
                @php($foto = $i->produk->fotoProduk->first())
                <div class="card item">
                    <div class="pic {{ $foto ? '' : 'phold' }}" @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif></div>
                    <div class="info">
                        <span class="badge sage" style="align-self:flex-start">{{ $i->produk->kategori->nama_kategori }}</span>
                        <b class="nm">{{ $i->produk->nama_produk }}</b>
                        <span class="sub" style="font-size:13px;margin:0">{{ collect([$i->ukuran, $i->rasa ? 'rasa '.$i->rasa : null])->filter()->implode(' · ') }}</span>
                        <span class="price" style="font-size:16px">{{ $rp($i->harga) }}<small>/{{ $i->produk->satuan }}</small></span>
                    </div>
                    <div class="qty">
                        <form method="POST" action="{{ route('keranjang.update', $i) }}">
                            @csrf @method('PATCH')
                            <button type="submit" name="jumlah" value="{{ $i->jumlah - 1 }}" aria-label="Kurangi" @disabled($i->jumlah <= 1)>−</button>
                        </form>
                        <span>{{ $i->jumlah }}</span>
                        <form method="POST" action="{{ route('keranjang.update', $i) }}">
                            @csrf @method('PATCH')
                            <button type="submit" name="jumlah" value="{{ $i->jumlah + 1 }}" aria-label="Tambah" @disabled($i->jumlah >= $i->produk->stok)>+</button>
                        </form>
                    </div>
                    <form method="POST" action="{{ route('keranjang.destroy', $i) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-del btn-s" type="submit">Hapus</button>
                    </form>
                </div>
            @endforeach
            <a class="btn btn-o" href="{{ route('katalog') }}" style="border-style:dashed;background:transparent">+ Tambah Jenis Lain</a>
        </div>
        <aside class="card col-side">
            <h3 class="h2" style="font-size:20px">Ringkasan</h3>
            @foreach ($items as $i)
                <div class="sum"><span>{{ $i->produk->nama_produk }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->harga * $i->jumlah) }}</b></div>
            @endforeach
            <div class="total"><span>Total</span><span>{{ $rp($subtotal) }}</span></div>
            <div class="note g">@include('partials.ikon', ['n' => 'truk_s'])<span>Belum termasuk ongkos kirim. Ongkir dihitung &amp; dikonfirmasi admin lewat Chat Admin.</span></div>
            <a class="btn btn-p" href="{{ route('checkout.index') }}">Checkout</a>
        </aside>
    </div>
@endif
@endsection