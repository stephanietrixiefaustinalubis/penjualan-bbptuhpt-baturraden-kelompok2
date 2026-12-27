@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('hero')
    <div class="page-title">
        <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a><span>/</span><b>Katalog</b></div>
        <h1>Katalog</h1>
        <p>Pilih bibit ternak dan hijauan pakan.</p>
    </div>
@endsection

@section('isi')
<form method="GET" action="{{ route('katalog') }}" class="card search">
    <label class="field">@include('partials.ikon', ['n' => 'cari'])<input type="search" name="cari" value="{{ $cari }}" placeholder="Cari bibit atau pakan"></label>
    @if ($idKategori)<input type="hidden" name="kategori" value="{{ $idKategori }}">@endif
    <select class="select" name="urut" onchange="this.form.submit()" aria-label="Urutkan">
        @foreach (['kategori' => 'Urutkan: Kategori', 'terbaru' => 'Urutkan: Terbaru', 'nama' => 'Urutkan: Nama A–Z'] as $nilai => $label)
            <option value="{{ $nilai }}" @selected($urut === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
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
        @include('produk.partials.kartu')
    @empty
        <p class="sub">Belum ada produk yang cocok.</p>
    @endforelse
</div>

{{ $items->links('partials.halaman') }}

@auth
    @if ($jumlahKeranjang)
        <div class="banner" style="background-color:#1F2D13;background-image:none;padding:22px 28px">
            <div style="font-size:16px;font-weight:700">Keranjang kamu: {{ $jumlahKeranjang }} item</div>
            <a class="btn btn-light btn-s" href="{{ route('keranjang.index') }}">Lihat Keranjang</a>
        </div>
    @endif
    @foreach ($items as $p)
        @if ($p->cara_jual === 'pesan') @include('produk.partials.popup') @endif
    @endforeach
    @include('produk.partials.popup_js')
@endauth
@endsection