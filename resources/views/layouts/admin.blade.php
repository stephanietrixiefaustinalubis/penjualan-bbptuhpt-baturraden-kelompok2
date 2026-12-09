<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Admin BBPTUHPT')</title>
    <style>
        :root { --hijau:#384929; --hijau-muda:#EBF1DD; --garis:#d9d9d9; --teks:#222; }
        * { box-sizing:border-box }
        body { margin:0; font-family:'Plus Jakarta Sans',system-ui,sans-serif; color:var(--teks); background:#fff }
        a { color:var(--hijau) }
        .wadah { max-width:1100px; margin:0 auto; padding:20px }
        header.utama { background:var(--hijau); color:#fff; padding:12px 0 }
        header.utama a { color:#fff; text-decoration:none; margin-right:18px }
        h1 { font-size:22px; margin:0 0 4px }
        .sub { color:#666; font-size:13px; margin:0 0 18px }
        .kartu { border:1px solid var(--garis); border-radius:8px; padding:14px; margin-bottom:12px }
        table { border-collapse:collapse; width:100% }
        th,td { border:1px solid var(--garis); padding:7px 9px; text-align:left; font-size:14px }
        th { background:var(--hijau-muda) }
        .kolom { margin-bottom:12px }
        .kolom label { display:block; font-weight:600; margin-bottom:3px; font-size:14px }
        .kolom input,.kolom select,.kolom textarea { width:100%; max-width:420px; padding:7px; border:1px solid var(--garis); border-radius:5px }
        .tombol { background:var(--hijau); color:#fff; border:0; padding:8px 16px; border-radius:5px; cursor:pointer }
        .sukses { background:#e6f4ea; border-left:4px solid #2e7d32; padding:9px; margin-bottom:14px }
        .galat { background:#fdeaea; border-left:4px solid #c62828; padding:9px; margin-bottom:14px }
        .kerangka { background:#fff8e1; border:1px dashed #c8a800; padding:10px; font-size:13px; margin-bottom:16px }
        .sidebar { width:210px; background:var(--hijau); color:#fff; min-height:100vh; padding:16px 0; position:fixed }
        .sidebar a { display:block; color:#fff; text-decoration:none; padding:8px 18px; font-size:14px }
        .sidebar a.aktif,.sidebar a:hover { background:rgba(255,255,255,.14) }
        .isi-admin { margin-left:210px; padding:20px }
    </style>
</head>
<body>
<nav class="sidebar">
    <div style="padding:0 18px 14px"><strong>Panel Admin</strong></div>
    <a href="{{ route('admin.ringkasan') }}">Ringkasan</a>
    <a href="{{ route('admin.pesanan.index') }}">Pesanan</a>
    <a href="{{ route('admin.transaksi.index') }}">Transaksi</a>
    <a href="{{ route('admin.permohonan.index') }}">Permohonan</a>
    <a href="{{ route('admin.produk.index') }}">Produk</a>
    <a href="{{ route('admin.kategori.index') }}">Kategori</a>
    <a href="{{ route('admin.harga.index') }}">Varian Harga</a>
    <a href="{{ route('admin.stok.index') }}">Stok</a>
    <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
    <a href="{{ route('admin.chat.index') }}">Chat</a>
    <a href="{{ route('admin.ekspedisi.index') }}">Ekspedisi</a>
    @include('admin.partials.keluar')
</nav>

<div class="isi-admin">
    @if (session('sukses'))<div class="sukses">{{ session('sukses') }}</div>@endif
    @if (session('galat'))<div class="galat">{{ session('galat') }}</div>@endif
    @if ($errors->any())
        <div class="galat"><ul>@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>
    @endif
    @yield('isi')
</div>
</body>
</html>
