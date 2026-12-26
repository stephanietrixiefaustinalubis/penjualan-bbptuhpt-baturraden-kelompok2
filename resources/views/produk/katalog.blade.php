@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('hero')
    <div class="page-title">
        <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><b>Katalog</b></div>
        <h1>Katalog</h1>
        <p>Pilih bibit ternak, hijauan pakan, dan produk olahan.</p>
    </div>
@endsection

@section('isi')
<form method="GET" action="{{ route('katalog') }}" class="card search">
    <input class="input" type="search" name="cari" value="{{ $cari }}" placeholder="Cari bibit atau pakan">
    @if ($idKategori)<input type="hidden" name="kategori" value="{{ $idKategori }}">@endif
    <button type="submit" class="btn btn-p btn-s">Cari</button>
</form>

<div class="chips">
    <a class="chip {{ $idKategori ? '' : 'on' }}" href="{{ route('katalog') }}">Semua</a>
    @foreach ($kategori as $k)
        <a class="chip {{ $idKategori === $k->id_kategori ? 'on' : '' }}" href="{{ route('katalog', ['kategori' => $k->id_kategori]) }}">{{ $k->nama_kategori }}</a>
    @endforeach
</div>

<div class="sec-head">
    <h2 class="h2" style="font-size:22px;margin:0">Daftar Produk</h2>
    <span class="sub">Menampilkan {{ $items->total() }} produk</span>
</div>

<div class="pgrid">
    @forelse ($items as $p)
        @php
            $foto = $p->fotoProduk->first();
            $v = $p->varianHarga->first();
            $ciri = $v ? array_filter([$v->rentang_umur, $v->rentang_berat, $v->jenis_kelamin]) : [];
        @endphp
        <article class="card pcard">
            <a class="pimg {{ $foto ? '' : 'phold' }}" href="{{ route('produk.detail', $p) }}" aria-label="Foto {{ $p->nama_produk }}"
               @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif>
                <span class="badge light">{{ $p->kategori->nama_kategori }}</span>
                @unless ($foto)<span>Belum ada foto</span>@endunless
            </a>
            <div class="pbody">
                <a class="pname" href="{{ route('produk.detail', $p) }}">{{ $p->nama_produk }}</a>
                <p class="pdesc">{{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</p>
                @if ($p->cara_jual === 'pesan' && $p->varianHarga->isNotEmpty())
                    <div class="price">Rp {{ number_format((float) $p->varianHarga->min('harga'), 0, ',', '.') }}<small>/{{ $p->satuan }}</small></div>
                @endif
                @if ($ciri)
                    <div class="specs">@foreach ($ciri as $c)<span class="sp">{{ $c }}</span>@endforeach</div>
                @endif
                <div class="stock"><i class="dot"></i>Stok {{ $p->stok }} {{ $p->satuan }}</div>
                <div class="prow">
                    @if ($p->cara_jual === 'pesan')
                        <a class="btn btn-o btn-s" href="{{ route('produk.detail', $p) }}">Detail</a>
                        <a class="btn btn-p btn-s" href="{{ route('produk.detail', $p) }}#beli">Pesan</a>
                    @else
                        <a class="btn btn-p btn-s" href="{{ route('produk.detail', $p) }}">Detail</a>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <p class="sub">Belum ada produk yang cocok.</p>
    @endforelse
</div>

{{ $items->links('partials.halaman') }}
@endsection
