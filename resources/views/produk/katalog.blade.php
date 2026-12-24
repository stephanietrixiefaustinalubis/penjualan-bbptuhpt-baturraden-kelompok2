@extends('layouts.app')

@section('judul', 'Katalog Produk')
@section('subjudul', 'Bibit ternak, hijauan pakan, dan produk olahan BBPTUHPT Baturraden.')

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
    <h2 class="h2" style="font-size:22px">Daftar Produk</h2>
    <span class="sub">Menampilkan {{ $items->total() }} produk</span>
</div>

<div class="pgrid">
    @forelse ($items as $p)
        @php($foto = $p->fotoProduk->first())
        <article class="card pcard">
            <a class="pimg" href="{{ route('produk.detail', $p) }}" aria-label="Foto {{ $p->nama_produk }}"
               @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif>
                <span class="badge light">{{ $p->kategori->nama_kategori }}</span>
            </a>
            <div class="pbody">
                <a class="pname" href="{{ route('produk.detail', $p) }}">{{ $p->nama_produk }}</a>
                <p class="pdesc">{{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</p>
                <div class="stock"><i class="dot"></i>Stok {{ $p->stok }} {{ $p->satuan }}</div>
                @if ($p->varianHarga->isNotEmpty())
                    <div class="price">Rp {{ number_format((float) $p->varianHarga->min('harga'), 0, ',', '.') }}<small>/{{ $p->satuan }}</small></div>
                @endif
                <div class="prow"><a class="btn btn-p btn-s" href="{{ route('produk.detail', $p) }}">Detail</a></div>
            </div>
        </article>
    @empty
        <p class="sub">Belum ada produk yang cocok.</p>
    @endforelse
</div>

<div style="margin-top:20px">{{ $items->links() }}</div>
@endsection