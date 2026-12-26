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
    <div class="card tengah">
        <h2 class="h2">Keranjang masih kosong</h2>
        <p class="sub">Pilih produk olahan dari katalog. Bibit dan hijauan pakan dibeli lewat permohonan.</p>
        <div class="btns"><a class="btn btn-p" href="{{ route('katalog') }}">Lihat Katalog</a></div>
    </div>
@else
    <div class="row">
        <div class="col-main">
            @foreach ($items as $i)
                @php($foto = $i->produk->fotoProduk->first())
                <div class="card item">
                    <div class="pic {{ $foto ? '' : 'phold' }}" @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif></div>
                    <div class="info">
                        <b class="nm">{{ $i->produk->nama_produk }}</b>
                        <span class="sub" style="font-size:13px;margin:0">{{ collect([$i->ukuran, $i->rasa])->filter()->implode(' · ') }}</span>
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
            <div class="total"><span>Subtotal</span><span>{{ $rp($subtotal) }}</span></div>
            <div class="note g"><span>Belum termasuk ongkos kirim. Ongkir dikonfirmasi admin.</span></div>
            <a class="btn btn-p" href="{{ route('checkout.index') }}">Checkout</a>
        </aside>
    </div>
@endif
@endsection
