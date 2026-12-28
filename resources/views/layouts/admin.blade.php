<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin BBPTUHPT')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="app">
<aside class="sb">
    <div class="brand"><img src="{{ asset('img/logo.png') }}" alt="Logo"><span>BBPTUHPT<br><small>Panel Admin</small></span></div>
    <nav>
        <div class="sub">Ruang Pengelola</div>
        <a href="{{ route('admin.ringkasan') }}" @class(['on' => request()->routeIs('admin.ringkasan')])>Ringkasan</a>
        <div class="sub">Pesanan</div>
        <a href="{{ route('admin.pesanan.index') }}" @class(['on' => request()->routeIs('admin.pesanan.*')])>Pesanan</a>
        <a href="{{ route('admin.transaksi.index') }}" @class(['on' => request()->routeIs('admin.transaksi.*')])>Transaksi</a>
        <a href="{{ route('admin.permohonan.index') }}" @class(['on' => request()->routeIs('admin.permohonan.*')])>Permohonan</a>
        <div class="sub">Katalog</div>
        <a href="{{ route('admin.produk.index') }}" @class(['on' => request()->routeIs('admin.produk.*')])>Produk</a>
        <a href="{{ route('admin.kategori.index') }}" @class(['on' => request()->routeIs('admin.kategori.*')])>Kategori</a>
        <a href="{{ route('admin.harga.index') }}" @class(['on' => request()->routeIs('admin.harga.*')])>Varian Harga</a>
        <a href="{{ route('admin.stok.index') }}" @class(['on' => request()->routeIs('admin.stok.*')])>Stok</a>
        <div class="sub">Pengiriman</div>
        <a href="{{ route('admin.ekspedisi.index') }}" @class(['on' => request()->routeIs('admin.ekspedisi.*')])>Ekspedisi</a>
        <div class="sub">Pelanggan</div>
        <a href="{{ route('admin.pelanggan.index') }}" @class(['on' => request()->routeIs('admin.pelanggan.*')])>Pelanggan</a>
        <a href="{{ route('admin.chat.index') }}" @class(['on' => request()->routeIs('admin.chat.*')])>Chat</a>
    </nav>
    <div class="foot">
        <a href="{{ route('beranda') }}">Lihat Toko</a>
        @include('admin.partials.keluar')
    </div>
</aside>
<div class="mn">
<div class="tb"><span>Administrasi / <b>@yield('judul')</b></span></div>
<div class="ct isi isi-admin">
    @if (session('sukses'))<div class="sukses">{{ session('sukses') }}</div>@endif
    @if (session('galat'))<div class="galat">{{ session('galat') }}</div>@endif
    @if ($errors->any())
        <div class="galat"><ul>@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>
    @endif
    @yield('isi')
</div>
</div>
</div>
@include('partials.konfirmasi')
</body>
</html>
